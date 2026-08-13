<section id="form-structure">
    <h2>۱. دریافت اطلاعات ساختار فرم</h2>
    <p>برای دریافت اطلاعات فیلدهای یک فرم:</p>
    <ul>
        <li>ارسال درخواست <strong>POST</strong> به آدرس:</li>
    </ul>
    <code>https://appon.dnacomm.ir/api/FormElements</code>

    <p>پارامتر مورد نیاز:</p>
    <ul>
        <li><code>formId</code> به صورت <code>form-data</code></li>
    </ul>

    <p>نمونه پاسخ:</p>
<pre>{
  "result": 0,
  "data": {
    "formName": "ثبت شیفت پرستاران",
    "data": [
      {
        "inputtype": "date",
        "name": "27749",
        "title": "انتخاب تاریخ"
      },
      {
        "inputtype": "select",
        "name": "27747",
        "title": "انتخاب شیفت",
        "items": "[{\"id\":12696,\"text\":\"صبح (M)\"}]"
      }
    ]
  }
}</pre>
</section>

<hr>

<section id="receive-data">
    <h2>۲. دریافت اطلاعات ثبت‌شده در فرم</h2>

    <code>https://appon.dnacomm.ir/api/formData?formid={$formId}</code>

    <h3>پارامترها:</h3>
    <ul>
        <li><code>formid</code> : شناسه فرم</li>
        <li><code>withdata=true</code> : دریافت مقدار واقعی فیلد</li>
        <li><code>withdata=false</code> : دریافت ID آیتم‌ها</li>
        <li><code>condition</code> : فیلتر پیشرفته (اختیاری)</li>
    </ul>

    <h3>نمونه پاسخ:</h3>
<pre>[
  {
    "27743": "4 تا 8 سال",
    "27744": "کلیه‌ی بخش‌های بالینی",
    "27747": "عصر (E)",
    "Id": 131754
  }
]</pre>

    <h3>نمونه withdata=false</h3>
<pre>[
  {
    "27743": "12689",
    "27744": "12694",
    "27747": "12697"
  }
]</pre>
</section>

<hr>

<section id="dynamic-query">
    <h2>۳. فیلتر پیشرفته با Query داینامیک</h2>

    <p>در این سیستم امکان فیلتر داده‌ها با استفاده از شرط SQL در پارامتر <code>condition</code> وجود دارد.</p>

    <h3>جداول اصلی سیستم</h3>

    <h4>جدول اول: Tbl_FieldValueGroups (Alias: T1)</h4>
    <ul>
        <li>نگهداری رکوردهای اصلی فرم</li>
        <li>فیلدهای مهم: <code>Id</code>، <code>valuegrp_AppuserId</code>، <code>valuegrp_FormId</code>، <code>CreateDate</code></li>
    </ul>

    <h4>جدول دوم: Tbl_FormFieldValues</h4>
    <ul>
        <li>نگهداری مقادیر فیلدهای هر رکورد</li>
        <li><code>fildvalue_GroupId</code></li>
        <li><code>fildvalue_ElementId</code></li>
        <li><code>fildvalue_Value</code></li>
    </ul>

    <hr>

    <h3>✅ الگوی استاندارد فیلتر در سیستم</h3>
<pre>
(
 T1.Id in (select Id from Tbl_FieldValueGroups where valuegrp_AppuserId = USER_ID)
 and T1.CreateDate >= ''YYYY-MM-DD''
 and T1.Id in (
        select fildvalue_GroupId
        from Tbl_FormFieldValues
        where fildvalue_ElementId = FIELD_ID
        and شرط مقدار
 )
)
</pre>

    <hr>

    <h3>فیلتر بر اساس کاربر</h3>
<pre>
T1.Id in (
   select Id
   from Tbl_FieldValueGroups
   where valuegrp_AppuserId = 92597
)
</pre>

    <hr>

    <h3>فیلتر بر اساس تاریخ</h3>
<pre>
T1.CreateDate >= ''2026-05-09''
</pre>

    <p><strong>نکته:</strong> در API باید از دو کوتیشن استفاده شود.</p>

    <hr>

    <h3>فیلتر رکوردهایی که یک فیلد مقدار دارد</h3>
<pre>
T1.Id in (
    select fildvalue_GroupId
    from Tbl_FormFieldValues
    where
        fildvalue_ElementId = 30275
        and fildvalue_Value is not null
        and LEN(fildvalue_Value) > 0
)
</pre>

    <hr>

    <h3>فیلتر رکوردهایی که یک فیلد مقدار ندارد (NULL یا خالی)</h3>
<pre>
T1.Id not in (
    select fildvalue_GroupId
    from Tbl_FormFieldValues
    where
        fildvalue_ElementId = 30275
        and fildvalue_Value is not null
        and LEN(fildvalue_Value) > 0
)
</pre>

    <hr>

    <h3>فیلتر بر اساس مقدار خاص</h3>
<pre>
T1.Id in (
    select fildvalue_GroupId
    from Tbl_FormFieldValues
    where
        fildvalue_ElementId = 30275
        and fildvalue_Value = '123'
)
</pre>

    <hr>

    <h3>فیلتر چند فیلد همزمان</h3>
<pre>
T1.Id in (
   select fildvalue_GroupId
   from Tbl_FormFieldValues
   where fildvalue_ElementId = 30275
   and LEN(fildvalue_Value) > 0
)

and

T1.Id in (
   select fildvalue_GroupId
   from Tbl_FormFieldValues
   where fildvalue_ElementId = 30280
   and fildvalue_Value = '1'
)
</pre>

    <hr>

    <h3>نمونه URL کامل</h3>
<pre>
https://appon.dnacomm.ir/api/formData?formid=16025&withdata=true&condition=(
T1.Id in (select Id from Tbl_FieldValueGroups where valuegrp_AppuserId = 92597)
and T1.CreateDate >= ''2026-05-09''
and T1.Id in (
select fildvalue_GroupId
from Tbl_FormFieldValues
where fildvalue_ElementId = 30275
and LEN(fildvalue_Value) > 0
))
</pre>

</section>

<hr>

<section id="important-notes">
    <h2>۴. نکات مهم و خطاهای رایج</h2>

    <h3>❌ استفاده مستقیم از T2 در شرط</h3>
<pre>
T2.fildvalue_ElementId = 30275
</pre>
    <p>این روش توصیه نمی‌شود زیرا باعث حذف داده‌های دیگر در Join می‌شود.</p>

    <h3>❌ استفاده از کوتیشن تکی در تاریخ</h3>
<pre>
'2026-05-09'
</pre>
    <p>در API باید به صورت زیر باشد:</p>
<pre>
''2026-05-09''
</pre>


</section>




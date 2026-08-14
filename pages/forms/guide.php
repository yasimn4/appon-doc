<section id="create-form">
  <h2>فرم‌ساز (FormMaker)</h2>
  <p>
    <strong>فرم‌ساز</strong> یکی از قدرتمندترین بخش‌های اپان است. با استفاده از آن می‌توانید انواع فرم‌ها (مثل فرم ثبت‌نام، نظرسنجی، ثبت سفارش، دریافت مدارک و...) را بدون نیاز به برنامه‌نویسی بسازید.
  </p>

  <h3>راهنمای گام‌به‌گام ساخت یک فرم</h3>
  <ol>
    <li>از منوی کناری پنل مدیریت، به بخش <strong>فرم‌ساز (FormMaker)</strong> بروید.</li>
    <li>روی دکمه <strong>فرم جدید</strong> کلیک کنید.</li>
    <li>یک <strong>عنوان</strong> برای فرم خود بنویسید (مثلاً "فرم ثبت‌نام در همایش").</li>
    <li>در صفحه طراحی فرم، می‌توانید از منوی سمت راست، المان‌های مختلف (مثل متن کوتاه، لیست کشویی، آپلود فایل، تاریخ و...) را با کشیدن و رها کردن (Drag & Drop) به داخل فرم بیاورید.</li>
    <li>با کلیک روی هر المان در داخل فرم، تنظیمات آن در سمت چپ باز می‌شود. می‌توانید عنوان آن (مثلاً "نام و نام خانوادگی") را تغییر دهید و مشخص کنید که پر کردن آن اجباری است یا خیر.</li>
    <li>پس از تکمیل طراحی، روی دکمه <strong>ذخیره</strong> کلیک کنید.</li>
  </ol>

  <h3>چگونه فرم را به کاربران نمایش دهم؟</h3>
  <p>بعد از ساخت فرم، باید آن را در اپلیکیشن قرار دهید تا کاربران بتوانند آن را ببینند:</p>
  <ol>
    <li>به بخش <strong>مدیریت تایل‌ها (Tiles)</strong> بروید.</li>
    <li>یک تایل جدید بسازید.</li>
    <li>در بخش "نوع رویداد"، گزینه <strong>فرم (Form)</strong> را انتخاب کنید.</li>
    <li>از لیستی که باز می‌شود، فرمی که ساخته‌اید را انتخاب کنید و تایل را ذخیره کنید.</li>
  </ol>

  <h3>مشاهده اطلاعات ثبت شده در فرم‌ها</h3>
  <p>وقتی کاربران فرم‌ها را پر می‌کنند، اطلاعات آن‌ها کجا می‌رود؟</p>
  <ol>
    <li>به بخش <strong>لیست فرم‌ها (Forms)</strong> بروید.</li>
    <li>در مقابل نام فرم مورد نظر، روی دکمه <strong>مشاهده اطلاعات</strong> (یا آیکون چشم) کلیک کنید.</li>
    <li>در این صفحه می‌توانید تمام فرم‌های پر شده توسط کاربران را ببینید، جستجو کنید و یا از آن‌ها خروجی اکسل بگیرید.</li>
  </ol>

  <hr>

  <h2>بخش پیشرفته: دریافت و ارسال اطلاعات با API</h2>
  <p>
    <em>توجه: این بخش برای برنامه‌نویسان و کسانی است که می‌خواهند فرم‌های اپان را به نرم‌افزارها یا سایت‌های دیگر متصل کنند.</em>
  </p>

  <section id="form-structure">
    <h3>۱. دریافت ساختار فرم</h3>
    <p>برای دریافت اطلاعات فیلدهای یک فرم، یک درخواست <strong>POST</strong> به آدرس زیر ارسال کنید:</p>
    <code>https://appon.dnacomm.ir/api/FormElements</code>
    <p>پارامتر مورد نیاز: <code>formId</code> (به صورت form-data)</p>
  </section>

  <section id="receive-data">
    <h3>۲. دریافت اطلاعات ثبت‌شده در فرم</h3>
    <p>برای دریافت داده‌های پر شده، یک درخواست <strong>GET</strong> به آدرس زیر ارسال کنید:</p>
    <code>https://appon.dnacomm.ir/api/formData?formid={شناسه_فرم}</code>
    <p>پارامترها:</p>
    <ul>
        <li><code>formid</code> : شناسه فرم</li>
        <li><code>withdata=true</code> : دریافت مقدار واقعی فیلد (متن)</li>
        <li><code>withdata=false</code> : دریافت ID آیتم‌ها (برای لیست‌های کشویی)</li>
    </ul>
  </section>

  <section id="send-data">
    <h3>۳. ارسال داده به فرم (ثبت فرم از طریق API)</h3>
    <p>برای ثبت یک فرم از بیرون اپان، یک درخواست <strong>POST</strong> به آدرس زیر ارسال کنید:</p>
    <code>https://appon.dnacomm.ir/api/SaveFormData</code>
    <p>پارامترهای مورد نیاز (به صورت form-data):</p>
    <ul>
        <li><code>formId</code>: شناسه فرم</li>
        <li><code>appId</code>: شناسه اپلیکیشن (مثلاً 123)</li>
        <li><code>[شناسه المان]</code>: برای هر فیلد، شناسه المان آن را به عنوان کلید و مقدار مورد نظر را به عنوان value ارسال کنید.</li>
    </ul>
  </section>

  <section id="dynamic-query">
    <h3>۴. فیلتر پیشرفته با Query داینامیک</h3>
    <p>در این سیستم امکان فیلتر داده‌ها با استفاده از شرط SQL در پارامتر <code>condition</code> وجود دارد.</p>

    <h4>جداول اصلی سیستم</h4>
    <ul>
        <li><strong>Tbl_FieldValueGroups (Alias: T1):</strong> نگهداری رکوردهای اصلی فرم (<code>Id</code>، <code>valuegrp_AppuserId</code>، <code>valuegrp_FormId</code>، <code>CreateDate</code>)</li>
        <li><strong>Tbl_FormFieldValues:</strong> نگهداری مقادیر فیلدهای هر رکورد (<code>fildvalue_GroupId</code>، <code>fildvalue_ElementId</code>، <code>fildvalue_Value</code>)</li>
    </ul>

    <h4>✅ الگوی استاندارد فیلتر در سیستم</h4>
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

    <h4>فیلتر بر اساس کاربر</h4>
<pre>
T1.Id in (
   select Id
   from Tbl_FieldValueGroups
   where valuegrp_AppuserId = 92597
)
</pre>

    <h4>فیلتر بر اساس تاریخ</h4>
<pre>
T1.CreateDate >= ''2026-05-09''
</pre>
    <p><strong>نکته:</strong> در API باید از دو کوتیشن استفاده شود.</p>

    <h4>فیلتر رکوردهایی که یک فیلد مقدار دارد</h4>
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

    <h4>فیلتر رکوردهایی که یک فیلد مقدار ندارد (NULL یا خالی)</h4>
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

    <h4>فیلتر بر اساس مقدار خاص</h4>
<pre>
T1.Id in (
    select fildvalue_GroupId
    from Tbl_FormFieldValues
    where
        fildvalue_ElementId = 30275
        and fildvalue_Value = '123'
)
</pre>

    <h4>فیلتر چند فیلد همزمان</h4>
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

    <h4>نمونه URL کامل</h4>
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

  <section id="important-notes">
    <h3>۵. نکات مهم و خطاهای رایج</h3>
    <p><strong>❌ استفاده مستقیم از T2 در شرط:</strong></p>
<pre>T2.fildvalue_ElementId = 30275</pre>
    <p>این روش توصیه نمی‌شود زیرا باعث حذف داده‌های دیگر در Join می‌شود.</p>
    <p><strong>❌ استفاده از کوتیشن تکی در تاریخ:</strong></p>
<pre>'2026-05-09'</pre>
    <p>در API باید به صورت زیر باشد:</p>
<pre>''2026-05-09''</pre>
  </section>
</section>
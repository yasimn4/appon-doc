<section id="form-api">
  <h2>API فرم (برای برنامه‌نویس)</h2>
  <p>
    این صفحه برای اتصال نرم‌افزار دیگر به فرم‌های اپان است.
    اگر فقط در پنل فرم می‌سازید، لازم نیست آن را بخوانید؛ از
    <a href="<?php echo doc_url('create-form'); ?>">شروع فرم‌ساز</a>
    استفاده کنید.
  </p>
  <p>در مثال‌ها شناسهٔ اپ را <code>123</code> و شناسهٔ فرم را <code>100</code> فرض کرده‌ایم، نه شمارهٔ یک مشتری واقعی.</p>

  <h3>۱. دریافت ساختار فرم</h3>
  <p>درخواست <strong>POST</strong>:</p>
  <code>https://appon.dnacomm.ir/api/FormElements</code>
  <p>پارامتر: <code>formId</code> (form-data). اگر فرم «دسترسی عمومی» نداشته باشد، توکن معتبر همان اپ لازم است.</p>

  <h3>۲. دریافت اطلاعات ثبت‌شده</h3>
  <p>درخواست <strong>GET</strong>:</p>
  <code>https://appon.dnacomm.ir/api/formData?formid={شناسه_فرم}</code>
  <ul>
    <li><code>formid</code> : شناسه فرم</li>
    <li><code>withdata</code> : شکل <strong>خروجی</strong> فیلدها (جزئیات در بخش بعد)</li>
    <li><code>condition</code> : فیلتر SQL روی رکوردها (جزئیات در بخش ۴)</li>
    <li>اختیاری: <code>page</code>، <code>count</code>، <code>last</code>، <code>order</code>، <code>ordertype</code></li>
  </ul>

  <h3>۲‑۱. تفاوت مهم: ذخیره‌سازی در برابر نمایش (<code>withdata</code>)</h3>
  <p>
    برای فیلدهای چندگزینه‌ای (لیست ثابت، انتخاب از فرم دیگر و مشابه)،
    در دیتابیس همیشه <strong>شناسهٔ گزینه</strong> ذخیره می‌شود، نه متنی که کاربر در صفحه می‌بیند.
    پارامتر <code>withdata</code> فقط تعیین می‌کند خروجی API همان شناسه باشد یا عنوان نمایشی؛
    روی مقدار ذخیره‌شده و روی نحوهٔ ارزیابی <code>condition</code> اثر ندارد.
  </p>
  <table>
    <thead>
      <tr>
        <th>پارامتر</th>
        <th>خروجی فیلدهای چندگزینه‌ای</th>
        <th>کاربرد رایج</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><code>withdata=false</code></td>
        <td>شناسهٔ گزینه / رکورد مرتبط (همان مقدار خام دیتابیس)</td>
        <td>وقتی نرم‌افزار شما با شناسه کار می‌کند یا خودش عنوان را resolve می‌کند</td>
      </tr>
      <tr>
        <td><code>withdata=true</code></td>
        <td>عنوان نمایشی (مثلاً برچسب گزینه)</td>
        <td>گزارش، نمایش به کاربر، خروجی خوانا برای انسان</td>
      </tr>
    </tbody>
  </table>
  <p><strong>اشتباه رایج:</strong> با <code>withdata=true</code> در <code>condition</code> متن نمایشی گزینه را بنویسید.
  فیلتر همیشه با مقدار خام (شناسه) مقایسه می‌شود؛ مقایسه با عنوان معمولاً لیست خالی برمی‌گرداند.</p>

  <h3>۳. ثبت فرم از بیرون</h3>
  <p>درخواست <strong>POST</strong> به <code>https://appon.dnacomm.ir/api/SaveFormData</code> به‌صورت form-data:</p>
  <ul>
    <li><code>formId</code></li>
    <li><code>appId</code> مثلاً 123</li>
    <li>برای هر فیلد: کلید = شناسهٔ المان، مقدار = پاسخ (برای چندگزینه‌ای: شناسهٔ گزینه، نه عنوان)</li>
    <li>اختیاری: <code>status=0</code> پیش‌نویس (اگر فرم اجازه بدهد)، <code>_repeaters</code> برای ردیف‌های تکرارشونده</li>
  </ul>
  <p>اگر اعتبارسنجی رد شود معمولاً نتیجه <code>-1</code> و پیام خطا برمی‌گردد.</p>

  <h3>۴. فیلتر با پارامتر condition</h3>
  <p>
    شرط روی جدول رکوردها اعمال می‌شود.
    <code>T1</code> همیشه به گروه پاسخ (<code>Tbl_FieldValueGroups</code>) اشاره دارد.
  </p>
  <h4>جداول</h4>
  <ul>
    <li><strong>Tbl_FieldValueGroups (T1):</strong> <code>Id</code>، <code>valuegrp_AppuserId</code>، <code>valuegrp_FormId</code>، <code>CreateDate</code></li>
    <li><strong>Tbl_FormFieldValues:</strong> <code>fildvalue_GroupId</code>، <code>fildvalue_ElementId</code>، <code>fildvalue_Value</code></li>
  </ul>

  <h4>۴‑۱. چرا ارجاع مستقیم به <code>T2</code> خطرناک است؟</h4>
  <p>
    با <code>withdata=false</code> بعضی مسیرهای قدیمی جدول مقادیر را با نام مستعار <code>T2</code> به کوئری اصلی وصل می‌کنند؛
    برای همین شرطهایی مثل <code>T2.fildvalue_ElementId=…</code> گاهی کار می‌کنند.
    با <code>withdata=true</code> (مسیر نمایش عنوان) آن JOIN دیگر در کوئری لیست وجود ندارد؛
    ارجاع مستقیم به <code>T2</code> معمولاً خطا یا لیست خالی می‌دهد.
  </p>
  <p>
    <strong>دستورالعمل عمومی:</strong> در <code>condition</code> به <code>T2</code> به‌عنوان جدول JOIN‌شده در FROM تکیه نکنید.
    فیلتر روی مقدار فیلد را با <code>EXISTS</code> یا <code>T1.Id in (select …)</code> بنویسید و جدول مقادیر را داخل زیرپرس‌وجو تعریف کنید.
  </p>

  <h4>۴‑۲. الگوی پیشنهادی کلی</h4>
<pre>
(
 T1.Id in (select Id from Tbl_FieldValueGroups where valuegrp_AppuserId = USER_ID)
 and T1.CreateDate &gt;= ''YYYY-MM-DD''
 and T1.Id in (
        select fildvalue_GroupId
        from Tbl_FormFieldValues
        where fildvalue_ElementId = FIELD_ID
        and شرط مقدار
 )
)
</pre>
  <p>در API برای تاریخ از دو کوتیشن استفاده کنید: <code>''2026-05-09''</code> نه یک کوتیشن.</p>

  <h4>۴‑۳. فیلتر چندگزینه‌ای + خروجی با عنوان (<code>withdata=true</code>)</h4>
  <p>
    هدف رایج: رکوردها را با شناسهٔ گزینه فیلتر کنید، ولی در JSON خروجی عنوان همان گزینه را ببینید.
    برای این کار:
  </p>
  <ol>
    <li><code>withdata=true</code> بگذارید تا عنوان‌ها در پاسخ بیایند.</li>
    <li>در <code>condition</code> همان <strong>شناسهٔ ذخیره‌شده</strong> را مقایسه کنید (نه متن نمایشی).</li>
    <li>فیلتر مقدار فیلد را با <code>EXISTS</code> نسبت به <code>T1.Id</code> بنویسید.</li>
  </ol>
<pre>
exists (
  select 1
  from Tbl_FormFieldValues T2
  where T2.fildvalue_GroupId = T1.Id
    and T2.IsDeleted = 0
    and T2.fildvalue_ElementId = FIELD_ID
    and T2.fildvalue_Value = N'OPTION_ID'
)
</pre>
  <p>نمونهٔ URL (شناسه‌ها ساختگی‌اند):</p>
<pre>
https://appon.dnacomm.ir/api/formData?formid=100&amp;withdata=true&amp;condition=exists(select%201%20from%20Tbl_FormFieldValues%20T2%20where%20T2.fildvalue_GroupId=T1.Id%20and%20T2.IsDeleted=0%20and%20T2.fildvalue_ElementId=2001%20and%20T2.fildvalue_Value=N'3001')
</pre>
  <ul>
    <li><code>FIELD_ID</code> → شناسهٔ المان فرم (کلید فیلد در JSON خروجی)</li>
    <li><code>OPTION_ID</code> → شناسهٔ گزینهٔ انتخاب‌شده (همان چیزی که با <code>withdata=false</code> در خروجی می‌بینید)</li>
  </ul>
  <p>
    اگر فقط می‌خواهید بفهمید شناسهٔ یک گزینه چیست، یک‌بار همان فیلتر را با
    <code>withdata=false</code> بگیرید و مقدار آن فیلد را از پاسخ بخوانید؛ بعد برای خروجی خوانا به
    <code>withdata=true</code> + <code>EXISTS</code> برگردید.
  </p>

  <h4>۴‑۴. نمونهٔ فیلتر کاربر / تاریخ</h4>
  <p>نمونهٔ فیلتر کاربر (شناسه‌ها نمونه هستند):</p>
<pre>
T1.Id in (
   select Id
   from Tbl_FieldValueGroups
   where valuegrp_AppuserId = 111
)
</pre>
  <p>نمونهٔ URL:</p>
<pre>
https://appon.dnacomm.ir/api/formData?formid=100&amp;withdata=true&amp;condition=(
T1.Id in (select Id from Tbl_FieldValueGroups where valuegrp_AppuserId = 111)
and T1.CreateDate &gt;= ''2026-05-09''
)
</pre>

  <h3>۵. تفاوت با وب‌هوک فرآیندساز</h3>
  <p>
    API بالا را خودتان صدا می‌زنید و پاسخ HTTP می‌گیرید.
    وب‌هوک فرم برعکس است: اپان به آدرس فلو شما POST می‌کند و پاسخ را نادیده می‌گیرد.
    قالب آن پیام در
    <a href="<?php echo doc_url('form-events'); ?>">رویدادها و اتصال به فرآیندساز</a>
    آمده است.
  </p>
</section>

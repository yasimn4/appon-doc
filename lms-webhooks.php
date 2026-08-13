<section id="overview">
  <h2>۱. وب‌هوک آموزش (LMS) چیست؟</h2>
  <p>
    رویدادهای آموزش (ثبت‌نام، پرداخت دوره، تکمیل محتوا، …) در قطعهٔ
    <strong>آموزش AppOn</strong> به‌صورت تریگر ظاهر <strong>نمی‌شوند</strong>.
    این طراحی است، نه نقص پنل. شروع فرآیند = <strong>Catch Webhook</strong>
    (همان الگوی <a href="index.php?page=ticketing#ap-connect">تیکت</a>،
    <a href="index.php?page=commerce-webhooks">خرید / کیف پول / امتیاز</a>
    و <a href="index.php?page=module-webhooks">کاربر / دسترسی / سوشال / تقویم</a>).
  </p>
  <ul>
    <li>
      صفحهٔ پنل: آموزش (LMS) → <strong>وب‌هوک فرآیندساز</strong>
      (آدرس <code>/lms/webhooks</code>)
    </li>
    <li>
      منبع JSON همیشه <code>source = appon.lms</code> است
    </li>
    <li>
      اکشن‌های وسط فلو (ثبت‌نام، پیشرفت) در قطعهٔ «آموزش AppOn» جدا از این تریگر هستند
    </li>
  </ul>
  <p>
    اگر صفحه در منوی LMS دیده نمی‌شود، از مدیر سیستم بخواهید اسکریپت فعال‌سازی را اجرا کند.
  </p>
</section>

<hr>

<section id="ap-connect">
  <h2>۲. اتصال به فرآیندساز — نکتهٔ خیلی مهم</h2>
  <p>
    اگر در فهرست تریگرهای «آموزش AppOn» دنبال «ثبت‌نام» یا «پرداخت دوره» بگردید، چیزی نیست.
    برای شروع فرآیند از رویداد LMS این کار را بکنید:
  </p>
  <ol>
    <li>در فرآیندساز یک Flow بسازید.</li>
    <li>اولین قدم را قطعهٔ <strong>Webhook</strong> بگذارید، اکشن <strong>Catch Webhook</strong>.</li>
    <li>احراز هویت را <strong>None</strong> بگذارید (مگر این‌که عمداً هدر بگذارید).</li>
    <li>Flow را <strong>Publish</strong> کنید.</li>
    <li>
      آدرس <strong>Live URL</strong> را کپی کنید —
      نه آدرس ویرایشگر، نه آدرس ورود SSO، نه آدرس تست (<code>/test</code>).
    </li>
    <li>
      در پنل LMS → وب‌هوک فرآیندساز این آدرس را بچسبانید، رویدادها را تیک بزنید و ذخیره کنید.
    </li>
  </ol>
  <p>
    از آن به بعد، با هر رویداد آموزش سرور یک JSON با
    <code>source = appon.lms</code> به همان آدرس می‌فرستد.
  </p>
  <p><strong>آدرس باید از سرور اپان قابل دسترسی باشد.</strong></p>
  <ul>
    <li>
      اگر پنل روی <code>appon.dnacomm.ir</code> است، آدرس وب‌هوک نباید
      <code>localhost</code> رایانهٔ خودتان باشد؛ سرور اپان به کامپیوتر شما دسترسی ندارد
      (همان تلهٔ تیکت).
    </li>
    <li>آدرس واقعی فرآیندساز (یا تونل عمومی) را بگذارید.</li>
  </ul>
</section>

<hr>

<section id="webhook-tab">
  <h2>۳. صفحهٔ وب‌هوک فرآیندساز در LMS</h2>
  <p>فیلدها:</p>
  <ul>
    <li><strong>آدرس وب‌هوک (Live URL)</strong> — همان آدرس Catch Webhook منتشرشده</li>
    <li>
      <strong>رویدادها</strong> — تیک‌باکس؛ پیش‌فرض همهٔ پنج رویداد روشن است:
      ثبت‌نام جدید، فعال‌سازی مجدد، لغو دسترسی، تکمیل محتوا، پرداخت دوره
    </li>
    <li>
      <strong>نام هدر / مقدار هدر</strong> — اختیاری؛ فقط اگر در Catch Webhook احراز هویت از نوع Header گذاشته‌اید
    </li>
  </ul>
  <p>لیست وب‌هوک‌های ثبت‌شده پایین همین صفحه است؛ می‌توانید ویرایش یا حذف کنید.</p>
</section>

<hr>

<section id="events">
  <h2>۴. رویدادها</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>رویداد</th>
        <th>عنوان در پنل</th>
        <th>چه زمانی</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><code>Enrolled</code></td>
        <td>ثبت‌نام جدید</td>
        <td>اولین ثبت‌نام دانشجو در آن ارائهٔ دوره</td>
      </tr>
      <tr>
        <td><code>Reactivated</code></td>
        <td>فعال‌سازی مجدد</td>
        <td>ثبت‌نام موجود از غیرفعال به فعال برگشت</td>
      </tr>
      <tr>
        <td><code>Revoked</code></td>
        <td>لغو دسترسی</td>
        <td>ادمین دسترسی دوره را لغو کرد</td>
      </tr>
      <tr>
        <td><code>ContentCompleted</code></td>
        <td>تکمیل محتوا</td>
        <td>
          <strong>اولین باری</strong> که پیشرفت همان محتوا به ۱۰۰٪ می‌رسد —
          نه هر تیک ویدیو و نه هر بار باز کردن درس
        </td>
      </tr>
      <tr>
        <td><code>Paid</code></td>
        <td>پرداخت دوره</td>
        <td>
          خط دوره در فاکتور پرداخت شد (درگاه / کیف پول / رایگان).
          حتی اگر دانشجو از قبل ثبت‌نام باشد هم می‌آید
        </td>
      </tr>
    </tbody>
  </table>
  <p>
    <strong>Paid و Enrolled را یکی نکنید.</strong>
    در یک خرید ممکن است هر دو پشت سر هم بیایند؛ حذف تکراری مال طراح فلو است
    (مثلاً با Router روی <code>eventName</code>).
  </p>
</section>

<hr>

<section id="envelope">
  <h2>۵. شکل دادهٔ رویداد آموزش</h2>
  <p>بدنهٔ POST تقریباً چنین است. بعضی فیلدها فقط در بعضی رویدادها پر می‌شوند.</p>
<pre>{
  "source": "appon.lms",
  "schemaVersion": 1,
  "eventName": "Enrolled",
  "appId": 4737,
  "appUserId": 102653,
  "presentationId": 12,
  "courseId": 4,
  "enrollmentId": 88,
  "contentId": null,
  "lessonId": null,
  "percent": null,
  "isCompleted": null,
  "contentType": null,
  "invoiceId": null,
  "cause": "student",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>فیلد</th>
        <th>معنی</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><code>source</code></td><td>همیشه <code>appon.lms</code></td></tr>
      <tr><td><code>schemaVersion</code></td><td>نسخهٔ شکل داده (فعلاً ۱)</td></tr>
      <tr><td><code>eventName</code></td><td>یکی از پنج نام جدول بالا</td></tr>
      <tr><td><code>appId</code></td><td>شناسهٔ اپ</td></tr>
      <tr><td><code>appUserId</code></td><td>شناسهٔ دانشجو — برای اعلان / پیامک / ثبت‌نام بعدی</td></tr>
      <tr><td><code>presentationId</code></td><td>شناسهٔ ارائهٔ دوره (همان CourseInstructorId در پنل)</td></tr>
      <tr><td><code>courseId</code></td><td>شناسهٔ دوره (اگر مشخص باشد)</td></tr>
      <tr><td><code>enrollmentId</code></td><td>شناسهٔ ثبت‌نام — معمولاً در Enrolled / Reactivated / Revoked / ContentCompleted</td></tr>
      <tr><td><code>contentId</code> / <code>lessonId</code></td><td>فقط در ContentCompleted</td></tr>
      <tr><td><code>percent</code> / <code>isCompleted</code> / <code>contentType</code></td><td>فقط در ContentCompleted</td></tr>
      <tr><td><code>invoiceId</code></td><td>فقط در Paid</td></tr>
      <tr>
        <td><code>cause</code></td>
        <td>
          اختیاری:
          <code>student</code> (خود دانشجو)،
          <code>payment</code> (پرداخت)،
          <code>admin</code> (پنل)،
          <code>automation</code> (اکشن فرآیندساز)
        </td>
      </tr>
      <tr><td><code>occurredAt</code></td><td>زمان رویداد</td></tr>
    </tbody>
  </table>

  <h3>مسیر در Data Selector</h3>
  <p>خروجی Catch Webhook زیر <code>output</code> است. دستی ننویسید؛ از درخت انتخاب کنید.</p>
  <p>❌ اشتباه:</p>
<pre>{{trigger['body']['eventName']}}
{{trigger['body']['appUserId']}}</pre>
  <p>✅ درست:</p>
<pre>{{trigger['output']['body']['eventName']}}
{{trigger['output']['body']['appUserId']}}
{{trigger['output']['body']['presentationId']}}
{{trigger['output']['body']['enrollmentId']}}
{{trigger['output']['body']['contentId']}}
{{trigger['output']['body']['invoiceId']}}
{{trigger['output']['body']['cause']}}</pre>
</section>

<hr>

<section id="ap-actions">
  <h2>۶. اکشن‌های آموزش در قطعهٔ آموزش AppOn (وسط فرآیند)</h2>
  <p>
    این‌ها <strong>شروع فرآیند نیستند</strong>. بعد از Catch Webhook (یا هر استپ دیگر) آن‌ها را وسط Flow می‌گذارید.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>اکشن در قطعهٔ آموزش AppOn</th>
        <th>کار</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>ثبت‌نام در دوره</td>
        <td>ثبت‌نام یک کاربر اپ در ارائهٔ دوره (شناسهٔ AppUser و شناسهٔ ارائه لازم است)</td>
      </tr>
      <tr>
        <td>پیشرفت دوره</td>
        <td>خواندن درصد پیشرفت همان دانشجو در همان ارائه — برای انشعاب فرآیند</td>
      </tr>
    </tbody>
  </table>
  <p>
    «ثبت‌نام در دوره» از فرآیندساز خودش رویداد <code>Enrolled</code> (یا Reactivated) با
    <code>cause = automation</code> می‌فرستد.
    اگر همان Flow دوباره به Catch Webhook وصل باشد، حلقه می‌سازید — با شرط روی
    <code>cause</code> یا جدا کردن فلوها جلوگیری کنید.
  </p>
</section>

<hr>

<section id="vs-commerce">
  <h2>۷. تفاوت با وب‌هوک خرید / کیف پول / امتیاز</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th></th>
        <th>آموزش (همین صفحه)</th>
        <th>خرید / کیف پول / امتیاز</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>کجا URL را می‌گذارید</td>
        <td>LMS → وب‌هوک فرآیندساز (<code>/lms/webhooks</code>)</td>
        <td>فاکتورها → دکمهٔ «وب‌هوک فرآیندساز» (<code>/CommerceWebhooks</code>)</td>
      </tr>
      <tr>
        <td>منبع در JSON</td>
        <td><code>source = appon.lms</code></td>
        <td><code>appon.invoice</code> / <code>appon.wallet</code> / <code>appon.score</code></td>
      </tr>
      <tr>
        <td>Paid</td>
        <td>فقط خط دوره در فاکتور</td>
        <td>هر فاکتور موفق (فروشگاه، خدمت، دوره، …)</td>
      </tr>
      <tr>
        <td>تریگر در قطعهٔ AppOn</td>
        <td>ندارد — Catch Webhook</td>
        <td>ندارد — Catch Webhook</td>
      </tr>
    </tbody>
  </table>
  <p>
    راهنمای مالی:
    <a href="index.php?page=commerce-webhooks">وب‌هوک خرید / کیف پول / امتیاز</a>.
    کاربر / دسترسی / سوشال / تقویم:
    <a href="index.php?page=module-webhooks">وب‌هوک ماژول</a>.
    قطعات فرآیندساز:
    <a href="index.php?page=automations#pieces">سیزده گروه AppOn</a>.
  </p>
</section>

<hr>

<section id="troubleshooting">
  <h2>۸. رفع اشکال</h2>
  <ul>
    <li>
      <strong>«تریگر آموزش در آموزش AppOn نیست»</strong> —
      درست است. از Catch Webhook استفاده کنید، نه از قطعهٔ آموزش AppOn برای شروع.
    </li>
    <li>
      <strong>فرآیند اجرا نمی‌شود</strong> —
      Flow را Publish کرده‌اید؟ Live URL را گذاشته‌اید (نه تست)؟ رویداد موردنظر تیک خورده؟
    </li>
    <li>
      <strong>وب‌هوک به localhost نمی‌رسد</strong> —
      سرور <code>appon.dnacomm.ir</code> به رایانهٔ شما وصل نمی‌شود.
    </li>
    <li>
      <strong>مقدار فیلد خالی است / Missing body</strong> —
      مسیر بدون <code>['output']</code> است. از Data Selector انتخاب کنید.
    </li>
    <li>
      <strong>Paid آمد ولی Enrolled نیامد (یا برعکس)</strong> —
      عادی است. Paid یعنی خط فاکتور پرداخت شد؛ Enrolled یعنی ردیف ثبت‌نام جدید.
      دانشجویی که از قبل ثبت‌نام بوده فقط Paid می‌گیرد.
    </li>
    <li>
      <strong>ContentCompleted برای هر ثانیهٔ ویدیو می‌آید</strong> —
      نباید بیاید. فقط اولین عبور از ۱۰۰٪. اگر بیشتر می‌بینید، همان محتوا قبلاً کامل نشده بوده.
    </li>
    <li>
      <strong>ثبت‌نام از فرآیندساز دوباره همان فلو را راه انداخت</strong> —
      اکشن «ثبت‌نام در دوره» رویداد می‌فرستد. روی <code>cause</code> شرط بگذارید.
    </li>
  </ul>
</section>

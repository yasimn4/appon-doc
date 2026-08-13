<section id="overview">
  <h2>۱. وب‌هوک خرید / کیف پول / امتیاز چیست؟</h2>
  <p>
    رویدادهای فاکتور، کیف پول و امتیاز در قطعات
    <strong>فاکتور / کیف پول / امتیاز AppOn</strong> به‌صورت تریگر ظاهر <strong>نمی‌شوند</strong>.
    این طراحی است، نه نقص پنل. شروع فرآیند = <strong>Catch Webhook</strong>
    (همان الگوی <a href="index.php?page=ticketing#ap-connect">تیکت</a>،
    <a href="index.php?page=lms-webhooks">آموزش</a>
    و <a href="index.php?page=module-webhooks">کاربر / دسترسی / سوشال / تقویم</a>).
  </p>
  <ul>
    <li>
      صفحهٔ پنل: فاکتورها → دکمهٔ <strong>وب‌هوک فرآیندساز</strong>
      (آدرس <code>/CommerceWebhooks</code>)
    </li>
    <li>
      یک صفحه برای هر سه حوزه؛ در JSON هر رویداد <code>source</code> جدا دارد
      (<code>appon.invoice</code> / <code>appon.wallet</code> / <code>appon.score</code>)
    </li>
    <li>
      اکشن‌های وسط فلو (خواندن فاکتور، تعدیل کیف پول، افزودن امتیاز) در قطعات جدا از این تریگر هستند
    </li>
  </ul>
  <p>
    اگر دکمه یا صفحه دیده نمی‌شود، از مدیر سیستم بخواهید اسکریپت فعال‌سازی را اجرا کند.
  </p>
</section>

<hr>

<section id="ap-connect">
  <h2>۲. اتصال به فرآیندساز — نکتهٔ خیلی مهم</h2>
  <p>
    اگر در فهرست تریگرهای «فاکتور AppOn» یا «کیف پول AppOn» یا «امتیاز AppOn» دنبال
    «پرداخت موفق» بگردید، چیزی نیست. برای شروع فرآیند:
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
      در پنل فاکتورها → وب‌هوک فرآیندساز این آدرس را بچسبانید، رویدادها را تیک بزنید و ذخیره کنید.
    </li>
  </ol>
  <p>
    از آن به بعد سرور با هر رویداد مالی یک JSON به همان آدرس می‌فرستد.
    نوع رویداد را از <code>eventName</code> و حوزه را از <code>source</code> بخوانید.
  </p>
  <p><strong>آدرس باید از سرور اپان قابل دسترسی باشد.</strong></p>
  <ul>
    <li>
      اگر پنل روی <code>appon.dnacomm.ir</code> است، آدرس وب‌هوک نباید
      <code>localhost</code> رایانهٔ خودتان باشد.
    </li>
    <li>آدرس واقعی فرآیندساز (یا تونل عمومی) را بگذارید.</li>
  </ul>
</section>

<hr>

<section id="webhook-tab">
  <h2>۳. صفحهٔ وب‌هوک فرآیندساز</h2>
  <p>
    از فهرست فاکتورها دکمهٔ آبی <strong>وب‌هوک فرآیندساز</strong> همین صفحه را باز می‌کند.
  </p>
  <p>فیلدها:</p>
  <ul>
    <li><strong>آدرس وب‌هوک (Live URL)</strong> — همان آدرس Catch Webhook منتشرشده</li>
    <li>
      <strong>رویدادها</strong> — تیک‌باکس در سه ستون خرید / کیف پول / امتیاز؛
      پیش‌فرض همهٔ شش رویداد روشن است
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
  <p>
    پیش‌فرض همهٔ شش رویداد انتخاب‌اند.
    <strong>یک خرید می‌تواند چند رویداد پشت سر هم بفرستد</strong>؛ حذف تکراری مال طراح فلو است.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>گروه</th>
        <th>رویداد</th>
        <th>source</th>
        <th>چه زمانی</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>خرید</td>
        <td><code>Paid</code></td>
        <td><code>appon.invoice</code></td>
        <td>هر فاکتور موفق (درگاه / کیف پول / رایگان / تخفیف ۱۰۰٪). جدا از Paid آموزش</td>
      </tr>
      <tr>
        <td>خرید</td>
        <td><code>PaymentFailed</code></td>
        <td><code>appon.invoice</code></td>
        <td>وضعیت فاکتور یا تراکنش در درگاه به ناموفق نوشته شد</td>
      </tr>
      <tr>
        <td>کیف پول</td>
        <td><code>Credited</code></td>
        <td><code>appon.wallet</code></td>
        <td>افزایش موجودی (شارژ درگاه، تعدیل ادمین، اتوماسیون، API خارجی)</td>
      </tr>
      <tr>
        <td>کیف پول</td>
        <td><code>Debited</code></td>
        <td><code>appon.wallet</code></td>
        <td>کاهش موجودی (پرداخت فاکتور، تعدیل ادمین، …)</td>
      </tr>
      <tr>
        <td>امتیاز</td>
        <td><code>Awarded</code></td>
        <td><code>appon.score</code></td>
        <td>اعطای امتیاز (ورود، ثبت‌نام، لایک، فرم، دعوت، خرید، اتوماسیون، …)</td>
      </tr>
      <tr>
        <td>امتیاز</td>
        <td><code>Spent</code></td>
        <td><code>appon.score</code></td>
        <td>مصرف امتیاز در تسویه یا کسر سیستمی</td>
      </tr>
    </tbody>
  </table>

  <h3>یک خرید، چند رویداد</h3>
  <p>مثال: دانشجو دوره را با کیف پول می‌خرد و امتیاز هم می‌گیرد. ممکن است پشت سر هم بیاید:</p>
  <ol>
    <li><code>Paid</code> فاکتور (<code>appon.invoice</code>)</li>
    <li><code>Paid</code> آموزش (<code>appon.lms</code>) — اگر خط فاکتور دوره باشد؛ صفحهٔ جدا</li>
    <li><code>Debited</code> کیف پول (<code>appon.wallet</code>)</li>
    <li><code>Awarded</code> امتیاز (<code>appon.score</code>)</li>
  </ol>
  <p>
    سرور این‌ها را یکی نمی‌کند. در فلو با Router روی
    <code>source</code> و <code>eventName</code> شاخه بسازید.
  </p>
  <p>
    <strong>Paid فاکتور و Paid آموزش را یکی نکنید.</strong>
    راهنمای LMS:
    <a href="index.php?page=lms-webhooks#events">وب‌هوک آموزش</a>.
  </p>
</section>

<hr>

<section id="not-hooked">
  <h2>۵. چه چیزهایی وب‌هوک نمی‌فرستند</h2>
  <ul>
    <li>
      <strong>ورود و ثبت‌نام:</strong>
      امتیاز ورود / ثبت‌نام فقط وقتی <code>Awarded</code> می‌رود که واقعاً ردیف امتیاز جدید ساخته شده باشد.
      اگر سقف روزانه پر شده و امتیازی ثبت نشده، وب‌هوک هم نمی‌آید.
    </li>
    <li>
      <strong>انجمن، بازخورد، پروفایل، امتیازدهی، گردونه:</strong>
      حتی اگر در تنظیمات اپ مقدار امتیاز تعریف شده باشد، هنوز به این وب‌هوک وصل نیستند.
    </li>
  </ul>
</section>

<hr>

<section id="envelope">
  <h2>۶. شکل داده</h2>

  <h3>فاکتور — Paid</h3>
<pre>{
  "source": "appon.invoice",
  "schemaVersion": 1,
  "eventName": "Paid",
  "appId": 4737,
  "appUserId": 102653,
  "invoiceId": 8801,
  "amount": 150000,
  "invoiceStatus": "Success",
  "authority": "WALLET_8801",
  "lines": [
    { "type": "Service", "typeId": 8, "identity": "12", "price": 150000, "score": 0 }
  ],
  "cause": "walletPay",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>فاکتور — PaymentFailed</h3>
<pre>{
  "source": "appon.invoice",
  "schemaVersion": 1,
  "eventName": "PaymentFailed",
  "appId": 4737,
  "appUserId": 102653,
  "invoiceId": 8801,
  "amount": 150000,
  "invoiceStatus": "Failed",
  "authority": "A000000000000000000000000000000000000",
  "cause": "payment",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>کیف پول — Debited / Credited</h3>
<pre>{
  "source": "appon.wallet",
  "schemaVersion": 1,
  "eventName": "Debited",
  "appId": 4737,
  "appUserId": 102653,
  "amount": 150000,
  "balanceAfter": 50000,
  "walType": 1,
  "isCost": true,
  "invoiceId": 8801,
  "description": "برداشت بابت فاکتور 8801",
  "cause": "checkout",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>امتیاز — Awarded / Spent</h3>
<pre>{
  "source": "appon.score",
  "schemaVersion": 1,
  "eventName": "Awarded",
  "appId": 4737,
  "appUserId": 102653,
  "amount": 10,
  "score": 10,
  "balanceAfter": 120,
  "apuscoreType": 6,
  "title": "امتیاز ورود به اپ ",
  "tileId": null,
  "invoiceId": null,
  "cause": "login",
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
      <tr><td><code>source</code></td><td>حوزه: فاکتور / کیف پول / امتیاز</td></tr>
      <tr><td><code>eventName</code></td><td>Paid، PaymentFailed، Credited، Debited، Awarded، Spent</td></tr>
      <tr><td><code>appUserId</code></td><td>شناسهٔ کاربر اپ</td></tr>
      <tr><td><code>invoiceId</code></td><td>شناسهٔ فاکتور (در کیف پول / امتیاز اگر مربوط به خرید باشد)</td></tr>
      <tr><td><code>amount</code></td><td>مبلغ یا مقدار مطلق امتیاز</td></tr>
      <tr><td><code>lines</code></td><td>فقط Paid فاکتور: سطرهای خرید (نوع، شناسه، قیمت)</td></tr>
      <tr><td><code>balanceAfter</code></td><td>موجودی بعد از تراکنش (کیف پول / امتیاز)</td></tr>
      <tr><td><code>score</code></td><td>امتیاز با علامت (منفی = مصرف)</td></tr>
      <tr>
        <td><code>cause</code></td>
        <td>
          نمونه:
          <code>payment</code>،
          <code>walletPay</code>،
          <code>checkout</code>،
          <code>login</code>،
          <code>register</code>،
          <code>admin</code>،
          <code>automation</code>
        </td>
      </tr>
    </tbody>
  </table>

  <h3>مسیر در Data Selector</h3>
  <p>خروجی Catch Webhook زیر <code>output</code> است. دستی ننویسید؛ از درخت انتخاب کنید.</p>
  <p>❌ اشتباه:</p>
<pre>{{trigger['body']['eventName']}}</pre>
  <p>✅ درست:</p>
<pre>{{trigger['output']['body']['eventName']}}
{{trigger['output']['body']['source']}}
{{trigger['output']['body']['appUserId']}}
{{trigger['output']['body']['invoiceId']}}
{{trigger['output']['body']['amount']}}
{{trigger['output']['body']['cause']}}</pre>
</section>

<hr>

<section id="ap-actions">
  <h2>۷. اکشن‌های وسط فرآیند (قطعات جدا)</h2>
  <p>
    این‌ها <strong>شروع فرآیند نیستند</strong>. بعد از Catch Webhook وسط Flow می‌گذارید.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>قطعه</th>
        <th>اکشن</th>
        <th>کار</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>فاکتور AppOn</td>
        <td>دریافت فاکتور</td>
        <td>خواندن جزئیات فاکتور با شناسه — برای انشعاب فرآیند</td>
      </tr>
      <tr>
        <td>کیف پول AppOn</td>
        <td>خواندن موجودی کیف پول</td>
        <td>موجودی فعلی کاربر</td>
      </tr>
      <tr>
        <td>کیف پول AppOn</td>
        <td>افزایش / کاهش کیف پول</td>
        <td>تعدیل مثل پنل ادمین. خودش Credited یا Debited با <code>cause = automation</code> می‌فرستد</td>
      </tr>
      <tr>
        <td>امتیاز AppOn</td>
        <td>خواندن امتیاز</td>
        <td>مجموع امتیاز کاربر</td>
      </tr>
      <tr>
        <td>امتیاز AppOn</td>
        <td>افزودن امتیاز</td>
        <td>ثبت امتیاز مثبت یا منفی. خودش Awarded یا Spent با <code>cause = automation</code> می‌فرستد</td>
      </tr>
    </tbody>
  </table>
  <p>
    اگر همان Flow دوباره به همین وب‌هوک وصل باشد، تعدیل کیف پول / امتیاز حلقه می‌سازد —
    روی <code>cause</code> شرط بگذارید یا فلوهای جدا بسازید.
  </p>
</section>

<hr>

<section id="vs-lms">
  <h2>۸. تفاوت با وب‌هوک آموزش</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th></th>
        <th>خرید / کیف پول / امتیاز</th>
        <th>آموزش</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>کجا URL را می‌گذارید</td>
        <td><code>/CommerceWebhooks</code></td>
        <td>LMS → <code>/lms/webhooks</code></td>
      </tr>
      <tr>
        <td>Paid</td>
        <td>هر فاکتور موفق</td>
        <td>فقط خط دوره</td>
      </tr>
      <tr>
        <td>کیف پول و امتیاز</td>
        <td>همین صفحه</td>
        <td>نیست</td>
      </tr>
    </tbody>
  </table>
  <p>
    راهنمای LMS:
    <a href="index.php?page=lms-webhooks">وب‌هوک آموزش</a>.
    کاربر / دسترسی / سوشال / تقویم:
    <a href="index.php?page=module-webhooks">وب‌هوک ماژول</a>.
    قطعات فرآیندساز:
    <a href="index.php?page=automations#pieces">سیزده گروه AppOn</a>.
  </p>
</section>

<hr>

<section id="troubleshooting">
  <h2>۹. رفع اشکال</h2>
  <ul>
    <li>
      <strong>«تریگر پرداخت در فاکتور AppOn نیست»</strong> —
      درست است. از Catch Webhook استفاده کنید.
    </li>
    <li>
      <strong>فرآیند چند بار اجرا شد</strong> —
      یک خرید چند رویداد می‌فرستد. روی <code>source</code> و <code>eventName</code> فیلتر بگذارید.
    </li>
    <li>
      <strong>Paid فاکتور و Paid آموزش هر دو آمدند</strong> —
      عمدی است. دو صفحهٔ وب‌هوک جدا؛ فلو را جدا طراحی کنید یا در یک فلو شاخه بزنید.
    </li>
    <li>
      <strong>امتیاز ورود نیامد</strong> —
      اگر امروز قبلاً امتیاز ورود ثبت شده، ردیف جدید نیست و وب‌هوک هم نیست.
    </li>
    <li>
      <strong>امتیاز انجمن / گردونه نیامد</strong> —
      هنوز وصل نشده‌اند (بخش ۵).
    </li>
    <li>
      <strong>وب‌هوک به localhost نمی‌رسد</strong> —
      سرور <code>appon.dnacomm.ir</code> به رایانهٔ شما وصل نمی‌شود.
    </li>
    <li>
      <strong>مقدار فیلد خالی است / Missing body</strong> —
      مسیر بدون <code>['output']</code> است. از Data Selector انتخاب کنید.
    </li>
  </ul>
</section>

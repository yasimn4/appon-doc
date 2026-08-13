<section id="overview">
  <h2>۱. فرآیندساز (Activepieces) چیست؟</h2>
  <p>
    <strong>فرآیندساز</strong> ابزاری جدا از فرم‌ساز است که بعد از رویدادهای اپ
    (ذخیرهٔ فرم، تیکت، ثبت‌نام دوره، خرید، کیف پول، امتیاز، کاربر، تقویم، …)
    به‌صورت خودکار کارهایی مثل اعلان، پیامک یا ثبت‌نام انجام می‌دهد — شبیه n8n.
  </p>
  <ul>
    <li>ورود از پنل ادمین: منوی <strong>فرآیندساز / Automations</strong> (لاگین SSO؛ بدون حساب جدا)</li>
    <li>
      شروع فرآیند از رویداد اپ = قطعهٔ <strong>Webhook → Catch Webhook</strong>
      (قطعات AppOn تریگر داخلی ندارند)
    </li>
    <li>
      اکشن‌های AppOn در انتخابگر مرحله <strong>سیزده قطعهٔ جدا</strong> هستند
      (اعلان، تیکت، پیامک، …) — نه یک قطعهٔ غول با همهٔ اکشن‌ها
    </li>
  </ul>
  <p>راهنماهای کامل رویداد:</p>
  <ul>
    <li><a href="#form-webhook">اتصال فرم</a></li>
    <li><a href="index.php?page=ticketing">تیکتینگ</a></li>
    <li><a href="index.php?page=lms-webhooks">وب‌هوک آموزش</a></li>
    <li><a href="index.php?page=commerce-webhooks">وب‌هوک خرید / کیف پول / امتیاز</a></li>
    <li><a href="index.php?page=module-webhooks">وب‌هوک کاربر / دسترسی / سوشال / تقویم</a></li>
    <li><a href="#pieces">قطعات AppOn</a></li>
  </ul>
</section>

<hr>

<section id="form-webhook">
  <h2>۲. اتصال فرم به فرآیندساز</h2>
  <ol>
    <li>در فرآیندساز یک Flow بسازید و تریگر <strong>Catch Webhook</strong> بگذارید.</li>
    <li>آدرس Live URL وب‌هوک را کپی کنید.</li>
    <li>در FormMaker → مدیریت رویدادها → نوع <strong>وب‌هوک فرآیندساز (Activepieces)</strong> را انتخاب کنید.</li>
    <li>فیلدها:
      <ul>
        <li><code>webhookUrl</code> — همان Live URL</li>
        <li><code>headerName</code> / <code>headerValue</code> — اختیاری (اگر در تریگر Auth از نوع Header گذاشته‌اید)</li>
      </ul>
    </li>
    <li>رویداد را روی AfterSave (یا AfterEdit) ذخیره کنید.</li>
  </ol>
  <p><strong>نکته:</strong> ذخیرهٔ پیش‌نویس (Draft) وب‌هوک را صدا نمی‌زند. فقط ثبت نهایی.</p>
</section>

<hr>

<section id="envelope">
  <h2>۳. شکل دادهٔ ارسالی (Envelope)</h2>
  <p>بعد از ذخیرهٔ فرم، سرور یک JSON ثابت به وب‌هوک می‌فرستد:</p>
<pre>{
  "source": "appon.form",
  "schemaVersion": 1,
  "eventName": "AfterSave",
  "appId": 4738,
  "formId": 16041,
  "recordId": 272116,
  "status": 1,
  "data": {
    "30418": "خبر محلی",
    "30420": "تست مستقیم",
    "30421": "نام تست",
    "30422": "false"
  },
  "submittedBy": {
    "appUserId": 102653,
    "firstName": "نام",
    "lastName": "تست",
    "displayName": "نام تست",
    "mobile": "09120000000",
    "createById": "Appuser_102653"
  },
  "occurredAt": "2026-08-13T10:00:00.0000000Z"
}</pre>
  <ul>
    <li><code>data</code> — مقادیر فیلدهای فرم؛ کلید = شناسهٔ المان FormMaker (مثلاً <code>30420</code>)</li>
    <li><code>submittedBy.appUserId</code> — شناسهٔ کاربر ارسال‌کننده (برای اعلان به همان کاربر)</li>
    <li><code>recordId</code> — شناسهٔ رکورد ذخیره‌شده (GroupId)</li>
  </ul>
</section>

<hr>

<section id="sample-data">
  <h2>۴. دادهٔ تستی بدون HTTPie</h2>
  <ol>
    <li>روی تریگر Catch Webhook کلیک کنید.</li>
    <li>دکمهٔ <strong>Generate Sample Data</strong> را بزنید.</li>
    <li>در دیالوگ، Method را <code>POST</code> و Body را JSON بگذارید (همان envelope بالا، با <code>submittedBy</code> کامل).</li>
    <li>ارسال کنید تا Sample داخل خود محیط ذخیره شود.</li>
  </ol>
  <p>
    اگر Sample بدون <code>submittedBy</code> باشد، در نود بعدی نمی‌توانید به کاربر اعلان بفرستید —
    مسیر خالی می‌شود.
  </p>
</section>

<hr>

<section id="dynamic-data">
  <h2>۵. داده‌های داینامیک (مثل n8n)</h2>
  <p>
    Activepieces پنل <strong>Data Selector</strong> دارد: روی فیلد فوکوس کنید و از درخت استپ قبلی مقدار را انتخاب کنید.
    این کار مسیر را درست می‌سازد؛ دستی نوشتن اغلب خطا می‌دهد.
  </p>

  <h3>قانون مهم مسیر</h3>
  <ul>
    <li>اولین بخش داخل <code>{{ }}</code> باید <strong>نام استپ</strong> باشد (معمولاً <code>trigger</code>).</li>
    <li>در این نسخه، خروجی استپ زیر <code>output</code> است.</li>
  </ul>

  <p>❌ اشتباه (می‌شود Missing body یا مقدار خالی):</p>
<pre>{{body.submittedBy.appUserId}}
{{trigger['body']['submittedBy']['appUserId']}}</pre>

  <p>✅ درست:</p>
<pre>{{trigger['output']['body']['submittedBy']['appUserId']}}
{{trigger['output']['body']['data']['30420']}}</pre>

  <p>بهترین روش: از Data Selector انتخاب کنید تا خودش مسیر درست (با <code>output</code>) را بگذارد.</p>
</section>

<hr>

<section id="notify-example">
  <h2>۶. مثال کامل: اعلان به ارسال‌کننده فرم</h2>
  <p>هدف: بعد از ذخیره، به همان کاربر پیام بدهید که «خبر شما با محتوای فیلد ۳۰۴۲۰ ذخیره شد».</p>

  <h3>نود ۱ — Catch Webhook</h3>
  <p>Sample را با envelope کامل (شامل <code>submittedBy</code>) تولید کنید.</p>

  <h3>نود ۲ — اعلان AppOn → ارسال اعلان</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>فیلد</th>
        <th>مقدار</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>گیرنده</td>
        <td>کاربران مشخص</td>
      </tr>
      <tr>
        <td>نحوه انتخاب کاربر</td>
        <td><strong>پویا / سفارشی</strong> (نه فقط لیست ثابت)</td>
      </tr>
      <tr>
        <td>شناسه کاربر / کاربران</td>
        <td>از Data Selector: <code>body → submittedBy → appUserId</code></td>
      </tr>
      <tr>
        <td>عنوان</td>
        <td>مثلاً: خبر ذخیره شد</td>
      </tr>
      <tr>
        <td>متن پیام</td>
        <td>
          خبر شما با محتوای
          <code>{{trigger['output']['body']['data']['30420']}}</code>
          ذخیره شد
        </td>
      </tr>
    </tbody>
  </table>

  <h3>دو حالت انتخاب کاربر</h3>
  <ul>
    <li><strong>پویا / سفارشی:</strong> Data Selector، یک شناسه، یا چند شناسه با کاما (<code>102653,102662</code>)</li>
    <li><strong>انتخاب از لیست:</strong> فقط انتخاب دستی از لیست کاربران اپ (بدون عبارت داینامیک)</li>
  </ul>
</section>

<hr>

<section id="troubleshooting">
  <h2>۷. رفع اشکال رایج</h2>
  <ul>
    <li>
      <strong>(Missing) body</strong> —
      نوشته‌اید <code>{{body....}}</code>؛ باید با پیشوند <code>trigger</code> و از Data Selector باشد.
    </li>
    <li>
      <strong>«حداقل یک AppUserId لازم است»</strong> —
      یا مسیر بدون <code>['output']</code> است، یا Sample فاقد <code>submittedBy.appUserId</code> است.
    </li>
    <li>
      <strong>وب‌هوک از سرور production به localhost نمی‌رسد</strong> —
      اگر فرم روی <code>appon.dnacomm.ir</code> ذخیره می‌شود، URL وب‌هوک نباید
      <code>http://localhost:...</code> باشد (سرور خودش را صدا می‌زند). یا core لوکال، یا تونل عمومی، یا آدرس واقعی فرآیندساز.
    </li>
    <li>
      <strong>بعد از تغییر قطعات AppOn</strong> —
      سرویس را Restart کنید و نود را از نو اضافه/رفرش کنید تا نسخهٔ جدید لود شود.
    </li>
  </ul>
</section>

<hr>

<section id="extensibility">
  <h2>۸. توسعهٔ بعدی</h2>
  <p>
    Envelope فرم ثابت می‌ماند. برای کار جدید فقط نودهای جدید داخل همان Flow اضافه کنید —
    FormMaker و نوع رویداد وب‌هوک را عوض نکنید. فهرست قطعات:
    <a href="#pieces">سیزده گروه AppOn</a>.
  </p>
</section>

<hr>

<section id="ticket-automations">
  <h2>۹. تیکتینگ و فرآیندساز</h2>
  <p>
    راهنمای کامل پنل تیکت و اتصال به فرآیندساز:
    <a href="index.php?page=ticketing">صفحهٔ تیکتینگ</a>.
  </p>
  <p><strong>اشتباه رایج:</strong> قطعهٔ <strong>تیکت AppOn</strong> تریگر تیکت ندارد. رویداد تیکت خودش در قطعه ظاهر نمی‌شود.</p>
  <ol>
    <li>
      <strong>شروع فرآیند از تیکت:</strong> اولین قدم Flow = <strong>Catch Webhook</strong> (قطعهٔ Webhook، Auth = None).
      Live URL را در تیکتینگ → زبانهٔ «وب‌هوک فرآیندساز» بچسبانید. سرور JSON با
      <code>source=appon.ticket</code> می‌فرستد.
    </li>
    <li>
      <strong>وسط فرآیند → تیکت:</strong> اکشن‌های قطعهٔ <strong>تیکت AppOn</strong>
      (ایجاد / ارجاع / پاسخ / وضعیت / بستن / دریافت) — این‌ها شروع نیستند. اکشن اعلان در قطعهٔ جداگانهٔ «اعلان AppOn» است.
    </li>
  </ol>
  <p>
    فرم‌ساز دکمهٔ «ساخت تیکت» ندارد. بعد از وب‌هوک فرم، اکشن «ایجاد تیکت» را وسط همان Flow بگذارید.
    مسیر Data Selector مثل فرم است:
    <code>{{trigger['output']['body']['ticketId']}}</code>
    نه بدون <code>output</code>.
  </p>
</section>

<hr>

<section id="lms-automations">
  <h2>۱۰. آموزش (LMS) و فرآیندساز</h2>
  <p>
    راهنمای کامل:
    <a href="index.php?page=lms-webhooks">وب‌هوک آموزش</a>.
    پنل: LMS → <strong>وب‌هوک فرآیندساز</strong> (<code>/lms/webhooks</code>).
  </p>
  <p><strong>اشتباه رایج:</strong> قطعهٔ <strong>آموزش AppOn</strong> تریگر ندارد. رویداد ثبت‌نام/پرداخت خودش در قطعه ظاهر نمی‌شود.</p>
  <ol>
    <li>
      <strong>شروع فرآیند از LMS:</strong> اولین قدم Flow = <strong>Catch Webhook</strong>
      (Auth = None). Live URL را در LMS بچسبانید. سرور JSON با <code>source=appon.lms</code> می‌فرستد.
      رویدادها: <code>Enrolled</code>، <code>Reactivated</code>، <code>Revoked</code>،
      <code>ContentCompleted</code> (اولین ۱۰۰٪، نه هر تیک ویدیو)،
      <code>Paid</code> (حتی اگر از قبل ثبت‌نام باشد).
    </li>
    <li>
      <strong>Paid و Enrolled را یکی نکنید</strong> — در یک خرید ممکن است هر دو بیایند؛ حذف تکراری مال طراح فلو است.
    </li>
    <li>
      مسیر Data Selector:
      <code>{{trigger['output']['body']['eventName']}}</code>
      نه بدون <code>output</code>. localhost همان تلهٔ تیکت است.
    </li>
  </ol>
</section>

<hr>

<section id="commerce-automations">
  <h2>۱۱. خرید / کیف پول / امتیاز و فرآیندساز</h2>
  <p>
    راهنمای کامل:
    <a href="index.php?page=commerce-webhooks">وب‌هوک خرید / کیف پول / امتیاز</a>.
    پنل: فاکتورها → دکمهٔ <strong>وب‌هوک فرآیندساز</strong> (<code>/CommerceWebhooks</code>).
  </p>
  <p>
    <strong>اشتباه رایج:</strong> قطعات فاکتور / کیف پول / امتیاز AppOn تریگر ندارند.
    Paid فاکتور و Paid آموزش هر دو عمداً وجود دارند.
  </p>
  <ol>
    <li>
      <strong>شروع فرآیند:</strong> Catch Webhook + Live URL در همان صفحه.
      رویدادها: خرید <code>Paid</code> / <code>PaymentFailed</code>
      (<code>appon.invoice</code>)،
      کیف پول <code>Credited</code> / <code>Debited</code>
      (<code>appon.wallet</code>)،
      امتیاز <code>Awarded</code> / <code>Spent</code>
      (<code>appon.score</code>).
    </li>
    <li>
      یک خرید ممکن است Paid فاکتور <strong>و</strong> Paid آموزش <strong>و</strong> Debited کیف پول
      <strong>و</strong> Awarded امتیاز بفرستد — حذف تکراری مال طراح فلو است.
    </li>
    <li>
      امتیاز ورود / ثبت‌نام فقط اگر ردیف امتیاز جدید ساخته شده باشد.
      انجمن، بازخورد، پروفایل، امتیازدهی و گردونه هنوز وب‌هوک ندارند.
    </li>
  </ol>
</section>

<hr>

<section id="module-automations">
  <h2>۱۲. کاربر / دسترسی / سوشال / تقویم و فرآیندساز</h2>
  <p>
    راهنمای کامل:
    <a href="index.php?page=module-webhooks">وب‌هوک کاربر / دسترسی / سوشال / تقویم</a>.
    پنل: دکمهٔ <strong>وب‌هوک فرآیندساز</strong> روی کاربران، سطوح دسترسی، تقویم و رویداد کاربران، مدیریت پست‌ها و کامنت‌ها
    (آدرس <code>/ModuleWebhooks</code>).
  </p>
  <p>
    <strong>اشتباه رایج:</strong> قطعات کاربران / دسترسی / تقویم / چت AppOn تریگر ندارند.
    LoggedIn از اتصال هاب نمی‌آید.
  </p>
  <ol>
    <li>
      <strong>شروع فرآیند:</strong> Catch Webhook + Live URL در همان صفحه.
      <code>Registered</code> / <code>LoggedIn</code> (<code>appon.user</code>)،
      <code>Assigned</code> / <code>Removed</code> (<code>appon.access</code>)،
      <code>PostCreated</code> / <code>PostCommentCreated</code> / <code>TileCommentCreated</code>
      (<code>appon.social</code>)،
      <code>Created</code> / <code>Updated</code> / <code>Deleted</code> (<code>appon.calendar</code>).
    </li>
    <li>
      ثبت‌نام ممکن است Registered و Assigned و Awarded امتیاز را پشت سر هم بفرستد —
      حذف تکراری مال طراح فلو است.
    </li>
    <li>
      مسیر Data Selector:
      <code>{{trigger['output']['body']['eventName']}}</code>
      نه بدون <code>output</code>.
    </li>
    <li>
      اتصال هاب، افزودن همهٔ کاربران به گروه، بعضی گروه پیش‌فرض PWA، کامنت فایل خارجی، استوری و لایک وب‌هوک ندارند.
    </li>
  </ol>
</section>

<hr>

<section id="pieces">
  <h2>۱۳. قطعات AppOn در فرآیندساز (سیزده گروه)</h2>
  <p>
    در انتخابگر مرحله، AppOn <strong>یک قطعهٔ واحد نیست</strong>.
    هر موضوع یک قطعه با آیکون خودش است. اکشن اعلان در «اعلان AppOn» مانده؛
    اکشن‌های تیکت به «تیکت AppOn» منتقل شده‌اند.
  </p>
  <p>
    <strong>هیچ‌کدام تریگر ندارند.</strong>
    رویداد = Catch Webhook در صفحات بالا. این جدول فقط اکشن وسط فلو است.
    Connection و کلید سرویس لازم نیست؛ AppId از ورود SSO پنل می‌آید.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>قطعه</th>
        <th>اکشن‌ها</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>اعلان AppOn</td>
        <td>ارسال اعلان (پوش / FCM)</td>
      </tr>
      <tr>
        <td>تیکت AppOn</td>
        <td>ایجاد، ارجاع، پاسخ، تغییر وضعیت، بستن، دریافت تیکت</td>
      </tr>
      <tr>
        <td>پیامک AppOn</td>
        <td>ارسال پیامک (کاربر اپ یا شماره)</td>
      </tr>
      <tr>
        <td>کاربران AppOn</td>
        <td>جستجوی کاربران، دریافت کاربر</td>
      </tr>
      <tr>
        <td>سطوح دسترسی AppOn</td>
        <td>لیست سطوح، اختصاص کاربر به سطح</td>
      </tr>
      <tr>
        <td>کیف پول AppOn</td>
        <td>خواندن موجودی، افزایش / کاهش</td>
      </tr>
      <tr>
        <td>امتیاز AppOn</td>
        <td>خواندن امتیاز، افزودن امتیاز (مثبت یا منفی)</td>
      </tr>
      <tr>
        <td>تقویم من AppOn</td>
        <td>ایجاد / ویرایش / حذف رویداد شخصی</td>
      </tr>
      <tr>
        <td>آموزش AppOn</td>
        <td>ثبت‌نام در دوره، پیشرفت دوره</td>
      </tr>
      <tr>
        <td>فاکتور AppOn</td>
        <td>دریافت فاکتور</td>
      </tr>
      <tr>
        <td>فرم AppOn</td>
        <td>لیست فرم‌ها، دریافت رکورد فرم</td>
      </tr>
      <tr>
        <td>جلسه آنلاین AppOn</td>
        <td>ایجاد جلسه و دعوت</td>
      </tr>
      <tr>
        <td>چت AppOn</td>
        <td>ارسال پیام متنی به‌عنوان عضو چت</td>
      </tr>
    </tbody>
  </table>
  <p>
    تعدیل کیف پول، افزودن امتیاز، ثبت‌نام دوره، اختصاص گروه و CRUD تقویم از همین اکشن‌ها خودشان وب‌هوک می‌فرستند
    (<code>cause = automation</code>). اگر همان فلو به همان وب‌هوک وصل باشد، روی
    <code>cause</code> شرط بگذارید تا حلقه ساخته نشود.
  </p>
  <p>
    بعد از به‌روز شدن قطعات، سرویس فرآیندساز را Restart کنید و نود را از نو اضافه/رفرش کنید.
  </p>
</section>

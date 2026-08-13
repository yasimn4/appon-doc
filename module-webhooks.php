<section id="overview">
  <h2>۱. وب‌هوک کاربر / دسترسی / سوشال / تقویم چیست؟</h2>
  <p>
    رویدادهای کاربر اپ، سطوح دسترسی، پست و کامنت، و تقویم شخصی در قطعات
    <strong>کاربران / دسترسی / تقویم / چت AppOn</strong> به‌صورت تریگر ظاهر <strong>نمی‌شوند</strong>.
    این طراحی است، نه نقص پنل. شروع فرآیند = <strong>Catch Webhook</strong>
    (همان الگوی <a href="index.php?page=ticketing#ap-connect">تیکت</a>،
    <a href="index.php?page=lms-webhooks">آموزش</a>
    و <a href="index.php?page=commerce-webhooks">خرید / کیف پول / امتیاز</a>).
  </p>
  <ul>
    <li>
      صفحهٔ پنل: <strong>وب‌هوک فرآیندساز (کاربر / دسترسی / سوشال / تقویم من)</strong>
      (آدرس <code>/ModuleWebhooks</code>) —
      دکمهٔ آبی <strong>وب‌هوک فرآیندساز</strong> از این صفحات باز می‌شود:
      کاربران، سطوح دسترسی، تقویم و رویداد کاربران، مدیریت پست‌ها، کامنت‌ها
    </li>
    <li>
      یک صفحه برای چهار حوزه؛ در JSON هر رویداد <code>source</code> جدا دارد
      (<code>appon.user</code> / <code>appon.access</code> / <code>appon.social</code> / <code>appon.calendar</code>)
    </li>
    <li>
      اکشن‌های وسط فلو (لیست کاربران، اختصاص گروه، CRUD تقویم، ارسال چت) در قطعات جدا از این تریگر هستند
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
    اگر در فهرست تریگرهای «کاربران AppOn» یا «دسترسی AppOn» یا «تقویم من AppOn» دنبال
    «ثبت‌نام» یا «ورود» بگردید، چیزی نیست. برای شروع فرآیند:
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
      در پنل → وب‌هوک فرآیندساز این آدرس را بچسبانید، رویدادها را تیک بزنید و ذخیره کنید.
    </li>
  </ol>
  <p>
    از آن به بعد سرور با هر رویداد یک JSON به همان آدرس می‌فرستد.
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
    عنوان صفحه: <strong>وب‌هوک فرآیندساز (کاربر / دسترسی / سوشال / تقویم من)</strong>.
    دکمهٔ آبی <strong>وب‌هوک فرآیندساز</strong> از این پنج صفحه همین آدرس را باز می‌کند:
  </p>
  <ul>
    <li>کاربران</li>
    <li>سطوح دسترسی</li>
    <li>تقویم و رویداد کاربران</li>
    <li>مدیریت پست‌ها</li>
    <li>کامنت‌ها</li>
  </ul>
  <p>فیلدها:</p>
  <ul>
    <li><strong>آدرس وب‌هوک (Live URL)</strong> — همان آدرس Catch Webhook منتشرشده</li>
    <li>
      <strong>رویدادها</strong> — تیک‌باکس در چهار ستون کاربر / سطوح دسترسی / سوشال / تقویم من؛
      پیش‌فرض همهٔ ده رویداد روشن است
    </li>
    <li>
      <strong>نام هدر (اختیاری) / مقدار هدر</strong> — فقط اگر در Catch Webhook احراز هویت از نوع Header گذاشته‌اید
    </li>
  </ul>
  <p>
    دکمه‌ها: <strong>ذخیره وب‌هوک</strong> / <strong>به‌روزرسانی وب‌هوک</strong>.
    لیست وب‌هوک‌های ثبت‌شده پایین همین صفحه است؛ می‌توانید ویرایش یا حذف کنید.
  </p>
</section>

<hr>

<section id="events">
  <h2>۴. رویدادها</h2>
  <p>
    پیش‌فرض همهٔ ده رویداد انتخاب‌اند.
    <strong>یک عمل می‌تواند چند رویداد پشت سر هم بفرستد</strong>؛ حذف تکراری مال طراح فلو است.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>گروه</th>
        <th>رویداد</th>
        <th>عنوان در پنل</th>
        <th>source</th>
        <th>چه زمانی</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>کاربر</td>
        <td><code>Registered</code></td>
        <td>ثبت‌نام (Registered)</td>
        <td><code>appon.user</code></td>
        <td>ایجاد ردیف AppUser جدید (OTP اندروید، Gmail، PWA، پنل ادمین، ایمپورت)</td>
      </tr>
      <tr>
        <td>کاربر</td>
        <td><code>LoggedIn</code></td>
        <td>ورود (LoggedIn)</td>
        <td><code>appon.user</code></td>
        <td>
          ورود موفق کاربر موجود از <strong>API لاگین</strong> —
          نه اتصال SignalR / AppuserHub و نه باز کردن تایل
        </td>
      </tr>
      <tr>
        <td>سطوح دسترسی</td>
        <td><code>Assigned</code></td>
        <td>افزودن به گروه (Assigned)</td>
        <td><code>appon.access</code></td>
        <td>افزودن کاربر به گروه دسترسی (پنل، اتوماسیون، گروه پیش‌فرض هنگام ثبت‌نام اگر واقعاً درج شود)</td>
      </tr>
      <tr>
        <td>سطوح دسترسی</td>
        <td><code>Removed</code></td>
        <td>حذف از گروه (Removed)</td>
        <td><code>appon.access</code></td>
        <td>حذف کاربر از گروه (پنل؛ یا وقتی لیست دسترسی کاربر در ویرایش عوض شود)</td>
      </tr>
      <tr>
        <td>سوشال</td>
        <td><code>PostCreated</code></td>
        <td>پست جدید (PostCreated)</td>
        <td><code>appon.social</code></td>
        <td>درج پست اجتماعی</td>
      </tr>
      <tr>
        <td>سوشال</td>
        <td><code>PostCommentCreated</code></td>
        <td>کامنت پست (PostCommentCreated)</td>
        <td><code>appon.social</code></td>
        <td>کامنت روی پست اجتماعی</td>
      </tr>
      <tr>
        <td>سوشال</td>
        <td><code>TileCommentCreated</code></td>
        <td>کامنت تایل (TileCommentCreated)</td>
        <td><code>appon.social</code></td>
        <td>کامنت روی تایل (صفحهٔ کامنت‌ها در پنل)</td>
      </tr>
      <tr>
        <td>تقویم من</td>
        <td><code>Created</code></td>
        <td>ایجاد رویداد (Created)</td>
        <td><code>appon.calendar</code></td>
        <td>ساخت رویداد تقویم شخصی — پنل ادمین، کلاینت AES، و اکشن اتوماسیون</td>
      </tr>
      <tr>
        <td>تقویم من</td>
        <td><code>Updated</code></td>
        <td>ویرایش رویداد (Updated)</td>
        <td><code>appon.calendar</code></td>
        <td>ویرایش همان رویداد تقویم شخصی</td>
      </tr>
      <tr>
        <td>تقویم من</td>
        <td><code>Deleted</code></td>
        <td>حذف رویداد (Deleted)</td>
        <td><code>appon.calendar</code></td>
        <td>حذف رویداد تقویم شخصی</td>
      </tr>
    </tbody>
  </table>

  <h3>چند رویداد پشت سر هم</h3>
  <p>مثال: کاربر با OTP ثبت‌نام می‌کند و گروه پیش‌فرض می‌گیرد و امتیاز ثبت‌نام هم می‌گیرد:</p>
  <ol>
    <li><code>Registered</code> (<code>appon.user</code>)</li>
    <li><code>Assigned</code> (<code>appon.access</code>) — اگر گروه پیش‌فرض واقعاً درج شود</li>
    <li><code>Awarded</code> امتیاز (<code>appon.score</code>) — صفحهٔ جدا؛ فقط اگر ردیف امتیاز جدید ساخته شده باشد</li>
  </ol>
  <p>
    سرور این‌ها را یکی نمی‌کند. در فلو با Router روی
    <code>source</code> و <code>eventName</code> شاخه بسازید.
  </p>
</section>

<hr>

<section id="not-hooked">
  <h2>۵. چه چیزهایی وب‌هوک نمی‌فرستند</h2>
  <ul>
    <li>
      <strong>اتصال AppuserHub / باز کردن تایل:</strong>
      <code>LoggedIn</code> فقط از API ورود موفق است، نه heartbeat حضور.
    </li>
    <li>
      <strong>افزودن همهٔ کاربران به گروه (AddAllAppuser):</strong>
      از استور‌د پروسیجر است و ردیف‌به‌ردیف در سی‌شارپ درج نمی‌شود — Assigned نمی‌آید.
    </li>
    <li>
      <strong>گروه پیش‌فرض بعضی مسیرهای PWA:</strong>
      شیء گروه ساخته می‌شود ولی Insert نمی‌شود — Assigned نمی‌آید.
    </li>
    <li>
      <strong>کامنت فایل خارجی (AddCommentExFile):</strong>
      مسیر پروسیجر است، نه مسیر کامنت تایل که وب‌هوک دارد.
    </li>
    <li>
      <strong>استوری، لایک پست، فلش‌کارت، حضور:</strong>
      عمداً به این وب‌هوک وصل نیستند.
    </li>
  </ul>
</section>

<hr>

<section id="envelope">
  <h2>۶. شکل داده</h2>
  <p>بدنهٔ POST تقریباً چنین است. بعضی فیلدها فقط در بعضی رویدادها پر می‌شوند.</p>

  <h3>کاربر — Registered</h3>
<pre>{
  "source": "appon.user",
  "schemaVersion": 1,
  "eventName": "Registered",
  "appId": 4737,
  "appUserId": 102653,
  "mobile": "09120000000",
  "firstName": "علی",
  "lastName": "رضایی",
  "cause": "register",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>کاربر — LoggedIn</h3>
<pre>{
  "source": "appon.user",
  "schemaVersion": 1,
  "eventName": "LoggedIn",
  "appId": 4737,
  "appUserId": 102653,
  "mobile": "09120000000",
  "cause": "login",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>دسترسی — Assigned / Removed</h3>
<pre>{
  "source": "appon.access",
  "schemaVersion": 1,
  "eventName": "Assigned",
  "appId": 4737,
  "appUserId": 102653,
  "accessGroupId": 88,
  "membershipId": 1201,
  "cause": "admin",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>سوشال — PostCreated</h3>
<pre>{
  "source": "appon.social",
  "schemaVersion": 1,
  "eventName": "PostCreated",
  "appId": 4737,
  "appUserId": 102653,
  "postId": 44,
  "caption": "متن پست",
  "cause": "user",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>سوشال — PostCommentCreated</h3>
<pre>{
  "source": "appon.social",
  "schemaVersion": 1,
  "eventName": "PostCommentCreated",
  "appId": 4737,
  "appUserId": 102653,
  "postId": 44,
  "commentId": 901,
  "parentCommentId": null,
  "text": "متن کامنت",
  "cause": "user",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>سوشال — TileCommentCreated</h3>
<pre>{
  "source": "appon.social",
  "schemaVersion": 1,
  "eventName": "TileCommentCreated",
  "appId": 4737,
  "appUserId": 102653,
  "tileId": 210,
  "commentId": 77,
  "replyId": null,
  "text": "متن کامنت تایل",
  "cause": "user",
  "occurredAt": "2026-08-13T12:00:00.0000000Z"
}</pre>

  <h3>تقویم من — Created / Updated / Deleted</h3>
<pre>{
  "source": "appon.calendar",
  "schemaVersion": 1,
  "eventName": "Created",
  "appId": 4737,
  "appUserId": 102653,
  "eventId": 501,
  "title": "جلسه",
  "type": 2,
  "startAt": "2026-08-14T09:00:00.0000000",
  "status": 0,
  "cause": "user",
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
      <tr><td><code>source</code></td><td>حوزه: کاربر / دسترسی / سوشال / تقویم</td></tr>
      <tr><td><code>schemaVersion</code></td><td>نسخهٔ شکل داده (فعلاً ۱)</td></tr>
      <tr><td><code>eventName</code></td><td>Registered، LoggedIn، Assigned، Removed، PostCreated، …</td></tr>
      <tr><td><code>appId</code></td><td>شناسهٔ اپ</td></tr>
      <tr><td><code>appUserId</code></td><td>شناسهٔ کاربر اپ — برای اعلان / پیامک / اختصاص گروه</td></tr>
      <tr><td><code>accessGroupId</code></td><td>شناسهٔ گروه دسترسی (Assigned / Removed)</td></tr>
      <tr><td><code>postId</code></td><td>شناسهٔ پست اجتماعی (PostCreated / PostCommentCreated)</td></tr>
      <tr><td><code>commentId</code></td><td>شناسهٔ کامنت (پست یا تایل)</td></tr>
      <tr><td><code>tileId</code></td><td>شناسهٔ تایل (فقط TileCommentCreated)</td></tr>
      <tr><td><code>eventId</code></td><td>شناسهٔ رویداد تقویم شخصی</td></tr>
      <tr>
        <td><code>cause</code></td>
        <td>
          نمونه:
          <code>register</code>،
          <code>login</code>،
          <code>admin</code>،
          <code>automation</code>،
          <code>user</code>،
          <code>import</code>
        </td>
      </tr>
      <tr><td><code>occurredAt</code></td><td>زمان رویداد</td></tr>
    </tbody>
  </table>

  <h3>مسیر در Data Selector</h3>
  <p>خروجی Catch Webhook زیر <code>output</code> است. دستی ننویسید؛ از درخت انتخاب کنید.</p>
  <p>❌ اشتباه:</p>
<pre>{{trigger['body']['eventName']}}</pre>
  <p>✅ درست:</p>
<pre>{{trigger['output']['body']['eventName']}}
{{trigger['output']['body']['source']}}
{{trigger['output']['body']['appId']}}
{{trigger['output']['body']['appUserId']}}
{{trigger['output']['body']['accessGroupId']}}
{{trigger['output']['body']['postId']}}
{{trigger['output']['body']['commentId']}}
{{trigger['output']['body']['eventId']}}
{{trigger['output']['body']['cause']}}</pre>
</section>

<hr>

<section id="ap-actions">
  <h2>۷. اکشن‌های وسط فرآیند (قطعات جدا)</h2>
  <p>
    این‌ها <strong>شروع فرآیند نیستند</strong>. بعد از Catch Webhook وسط Flow می‌گذارید.
    قطعهٔ چت AppOn هم تریگر ندارد — فقط ارسال پیام وسط فلو.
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
        <td>کاربران AppOn</td>
        <td>جستجو / دریافت کاربر</td>
        <td>خواندن کاربر اپ</td>
      </tr>
      <tr>
        <td>سطوح دسترسی AppOn</td>
        <td>لیست گروه‌ها / اختصاص گروه</td>
        <td>اختصاص خودش Assigned با <code>cause = automation</code> می‌فرستد</td>
      </tr>
      <tr>
        <td>تقویم من AppOn</td>
        <td>ایجاد / ویرایش / حذف رویداد</td>
        <td>خودش Created / Updated / Deleted با <code>cause = automation</code> می‌فرستد</td>
      </tr>
      <tr>
        <td>چت AppOn</td>
        <td>ارسال پیام متنی</td>
        <td>وسط فلو؛ تریگر سوشال نیست</td>
      </tr>
    </tbody>
  </table>
  <p>
    اگر همان Flow دوباره به همین وب‌هوک وصل باشد، اکشن تقویم / اختصاص گروه حلقه می‌سازد —
    روی <code>cause</code> شرط بگذارید یا فلوهای جدا بسازید.
  </p>
</section>

<hr>

<section id="vs-others">
  <h2>۸. تفاوت با وب‌هوک آموزش و خرید</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th></th>
        <th>کاربر / دسترسی / سوشال / تقویم</th>
        <th>آموزش</th>
        <th>خرید / کیف پول / امتیاز</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>کجا URL را می‌گذارید</td>
        <td><code>/ModuleWebhooks</code></td>
        <td>LMS → <code>/lms/webhooks</code></td>
        <td>فاکتورها → <code>/CommerceWebhooks</code></td>
      </tr>
      <tr>
        <td>منبع در JSON</td>
        <td><code>appon.user</code> / <code>appon.access</code> / <code>appon.social</code> / <code>appon.calendar</code></td>
        <td><code>appon.lms</code></td>
        <td><code>appon.invoice</code> / <code>appon.wallet</code> / <code>appon.score</code></td>
      </tr>
      <tr>
        <td>تریگر در قطعهٔ AppOn</td>
        <td>ندارد — Catch Webhook</td>
        <td>ندارد — Catch Webhook</td>
        <td>ندارد — Catch Webhook</td>
      </tr>
    </tbody>
  </table>
  <p>
    راهنمای LMS:
    <a href="index.php?page=lms-webhooks">وب‌هوک آموزش</a>.
    راهنمای مالی:
    <a href="index.php?page=commerce-webhooks">وب‌هوک خرید / کیف پول / امتیاز</a>.
    قطعات فرآیندساز:
    <a href="index.php?page=automations#pieces">سیزده گروه AppOn</a>.
  </p>
</section>

<hr>

<section id="troubleshooting">
  <h2>۹. رفع اشکال</h2>
  <ul>
    <li>
      <strong>«تریگر ثبت‌نام در کاربران AppOn نیست»</strong> —
      درست است. از Catch Webhook استفاده کنید.
    </li>
    <li>
      <strong>فرآیند چند بار اجرا شد</strong> —
      ثبت‌نام می‌تواند Registered + Assigned + Awarded بفرستد. روی
      <code>source</code> و <code>eventName</code> فیلتر بگذارید.
    </li>
    <li>
      <strong>LoggedIn با هر باز شدن اپ آمد</strong> —
      نباید. اگر آمد، مسیر اشتباه (هاب) وصل شده؛ این وب‌هوک از هاب نمی‌آید.
    </li>
    <li>
      <strong>Assigned بعد از «افزودن همهٔ کاربران» نیامد</strong> —
      عادی است (بخش ۵). فقط افزودن تکی از پنل / اتوماسیون وب‌هوک دارد.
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
      <strong>اختصاص گروه از فرآیندساز دوباره همان فلو را راه انداخت</strong> —
      اکشن «اختصاص گروه» رویداد Assigned می‌فرستد. روی <code>cause</code> شرط بگذارید.
    </li>
  </ul>
</section>

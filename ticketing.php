<section id="overview">
  <h2>۱. تیکتینگ چیست؟</h2>
  <p>
    <strong>تیکتینگ</strong> سامانهٔ پشتیبانی داخل اپان است: مشتری از اپ درخواست می‌فرستد
    و اپراتور در پنل ادمین پاسخ می‌دهد، ارجاع می‌کند یا می‌بندد.
  </p>
  <ul>
    <li>صفحهٔ پنل: <strong>تیکتینگ</strong> (آدرس <code>/AppTicket</code>)</li>
    <li>صفحات قدیمی «تیکت» به همین صفحه هدایت می‌شوند</li>
    <li>رابط موبایل (تایل Ticketing) آماده است؛ PWA هنوز نیست</li>
  </ul>
  <p>
    اتصال به <a href="index.php?page=automations#overview">فرآیندساز</a> جداست:
    رویداد تیکت خودش در قطعهٔ «تیکت AppOn» ظاهر نمی‌شود. راهنمای کامل در
    <a href="#ap-connect">بخش ۸</a> آمده است.
    همین الگو برای
    <a href="index.php?page=lms-webhooks">آموزش</a>،
    <a href="index.php?page=commerce-webhooks">خرید / کیف پول / امتیاز</a>
    و
    <a href="index.php?page=module-webhooks">کاربر / دسترسی / سوشال / تقویم</a>
    هم هست.
  </p>
</section>

<hr>

<section id="actors">
  <h2>۲. نقش‌ها و واحدها</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>نقش</th>
        <th>چه کسی است</th>
        <th>کجا کار می‌کند</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>مشتری</td>
        <td>کاربر اپلیکیشن (همان کاربران موبایل / PWA)</td>
        <td>اپ — رابط تیکت هنوز آماده نیست</td>
      </tr>
      <tr>
        <td>اپراتور</td>
        <td>کاربر پنل ادمین</td>
        <td>صفحهٔ تیکتینگ</td>
      </tr>
      <tr>
        <td>واحد</td>
        <td>یک <strong>سطح دسترسی</strong></td>
        <td>صف تیکت‌های آن واحد</td>
      </tr>
    </tbody>
  </table>
  <ul>
    <li>مشتری فقط برای خودش تیکت می‌زند؛ نمی‌تواند برای کاربر اپ دیگری تیکت باز کند.</li>
    <li>
      در <strong>سطوح دسترسی</strong> گزینهٔ
      «نمایش در انتخاب گیرنده تیکت (موبایل)» را روشن کنید تا آن واحد در انتخاب‌گر موبایل دیده شود.
    </li>
    <li>
      وقتی اپراتور از پنل تیکت را به واحد می‌فرستد، <strong>همهٔ سطوح دسترسی</strong> قابل انتخاب‌اند
      (نه فقط آن‌هایی که تیک موبایل دارند).
    </li>
  </ul>
</section>

<hr>

<section id="inbox">
  <h2>۳. صندوق تیکت</h2>
  <p>بالای صفحه دو زبانه دارید: <strong>صندوق تیکت</strong> و <strong>وب‌هوک فرآیندساز</strong>.</p>
  <p>در صندوق می‌توانید فیلتر کنید:</p>
  <ul>
    <li><strong>جستجو</strong> — عنوان یا متن</li>
    <li><strong>وضعیت</strong> — باز / در حال بررسی / منتظر مشتری / حل‌شده / بسته</li>
    <li><strong>صف</strong> — عمومی / واحد / اپراتور</li>
    <li><strong>فقط صندوق من</strong> — پیش‌فرض روشن است</li>
  </ul>
  <p>با «فقط صندوق من» این تیکت‌ها را می‌بینید:</p>
  <ul>
    <li>صف عمومی (هنوز به واحد یا اپراتور خاصی نرسیده)</li>
    <li>صف واحد شما (سطح دسترسی‌تان با واحد تیکت یکی است)</li>
    <li>تیکت‌هایی که مسئول‌شان خودتان هستید</li>
    <li>تیکت‌هایی که خودتان از پنل باز کرده‌اید</li>
  </ul>
  <p>برای دیدن همهٔ تیکت‌های اپ، تیک «فقط صندوق من» را بردارید و «اعمال فیلتر» بزنید.</p>
  <p>ستون‌های جدول: وضعیت، موضوع، مخاطب، صف / واحد، مسئول، آخرین فعالیت. دکمهٔ <strong>جزئیات</strong> رشتهٔ گفتگو را باز می‌کند.</p>
</section>

<hr>

<section id="create">
  <h2>۴. تیکت جدید</h2>
  <p>دکمهٔ قرمز <strong>تیکت جدید</strong> یک پنجره باز می‌کند. گیرنده یکی از این سه است:</p>

  <h3>به کاربر اپلیکیشن (مشتری)</h3>
  <ul>
    <li>چند کاربر را از لیست جستجو کنید (نام یا موبایل).</li>
    <li>برای <strong>هر کاربر یک تیکت جدا</strong> ساخته می‌شود.</li>
    <li>مسئول تیکت همان اپراتور ارسال‌کننده است.</li>
    <li>وضعیت می‌شود <strong>منتظر مشتری</strong>.</li>
    <li>اگر مشتری اعلان پوش داشته باشد، پیام برایش می‌رود.</li>
  </ul>

  <h3>به اپراتور</h3>
  <ul>
    <li>یک اپراتور از لیست انتخاب کنید.</li>
    <li>مشتری اپ ندارد؛ مخاطب همان اپراتور گیرنده است و فرستنده در تیکت مشخص می‌ماند.</li>
    <li>تیکت در صف <strong>اپراتور</strong> قرار می‌گیرد.</li>
  </ul>

  <h3>به واحد</h3>
  <ul>
    <li>یک سطح دسترسی انتخاب کنید.</li>
    <li>همهٔ اپراتورهای آن سطح دسترسی تیکت را در صندوق خود می‌بینند تا وقتی به فرد خاصی ارجاع شود.</li>
    <li>تیکت در صف <strong>واحد</strong> است.</li>
  </ul>

  <p>
    <strong>متن</strong> با ویرایشگر پنل (پررنگ، فهرست، لینک و رنگ) نوشته می‌شود — نه یک کادر ساده.
    عنوان و متن هر دو لازم‌اند.
  </p>
  <p>اولویت: کم / عادی / زیاد.</p>
</section>

<hr>

<section id="attachments">
  <h2>۵. پیوست‌ها</h2>
  <ul>
    <li>فایل را همین‌جا انتخاب کنید؛ آپلود <strong>تا لحظهٔ ارسال شروع نمی‌شود</strong>.</li>
    <li>با <strong>ارسال تیکت</strong> یا <strong>ارسال پاسخ</strong> نوار پیشرفت ظاهر می‌شود.</li>
    <li>تا وقتی کار تمام نشده دکمه‌ها غیرفعال‌اند؛ پنجره را نبندید.</li>
    <li>بعد از موفقیت، پنجرهٔ تیکت جدید بسته می‌شود.</li>
    <li>در رشتهٔ گفتگو، پیوست‌ها لینک دانلود دارند.</li>
  </ul>
  <p>پاسخ می‌تواند فقط متن، فقط فایل، یا هر دو باشد. برای تیکت جدید عنوان و متن الزامی است.</p>
</section>

<hr>

<section id="detail">
  <h2>۶. جزئیات، پاسخ و ارجاع</h2>
  <p>در جزئیات، مخاطب، وضعیت، صف و رشتهٔ پیام‌ها را می‌بینید (مشتری / اپراتور / سیستم). یادداشت داخلی با برچسب «داخلی» مشخص است.</p>

  <h3>پاسخ</h3>
  <ul>
    <li>متن پاسخ یک کادر ساده است (ویرایشگر غنی فقط در تیکت جدید است).</li>
    <li>تیک <strong>یادداشت داخلی (مخفی از مشتری)</strong> را بزنید تا مشتری آن را نبیند.</li>
    <li>پاسخ عمومی برای مشتری اعلان می‌فرستد (اگر تیکت متعلق به کاربر اپ باشد).</li>
    <li>پاسخ عمومی وضعیت تیکت مشتری را به <strong>منتظر مشتری</strong> می‌برد.</li>
  </ul>

  <h3>ارجاع</h3>
  <p>واحد و/یا اپراتور را انتخاب کنید و <strong>ارجاع</strong> بزنید. می‌توانید یادداشت هم بگذارید.</p>

  <h3>وضعیت و بستن</h3>
  <p>وضعیت را از فهرست عوض کنید و <strong>اعمال وضعیت</strong> بزنید، یا با تأیید <strong>بستن تیکت</strong> آن را ببندید.</p>
</section>

<hr>

<section id="status">
  <h2>۷. وضعیت‌ها و صف‌ها</h2>

  <h3>وضعیت</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>مقدار</th>
        <th>عنوان در پنل</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>۰</td><td>باز</td></tr>
      <tr><td>۱</td><td>در حال بررسی</td></tr>
      <tr><td>۲</td><td>منتظر مشتری</td></tr>
      <tr><td>۳</td><td>حل‌شده</td></tr>
      <tr><td>۴</td><td>بسته</td></tr>
    </tbody>
  </table>

  <h3>صف</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>مقدار</th>
        <th>عنوان</th>
        <th>چه کسی می‌بیند</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>۰</td>
        <td>عمومی</td>
        <td>همهٔ اپراتورهای همین اپ، تا وقتی به واحد یا فرد ارجاع شود</td>
      </tr>
      <tr>
        <td>۱</td>
        <td>واحد</td>
        <td>اپراتورهای آن سطح دسترسی</td>
      </tr>
      <tr>
        <td>۲</td>
        <td>اپراتور</td>
        <td>اپراتور مسئول (و فرستنده‌ای که از پنل باز کرده)</td>
      </tr>
    </tbody>
  </table>
</section>

<hr>

<section id="ap-connect">
  <h2>۸. اتصال به فرآیندساز — نکتهٔ خیلی مهم</h2>
  <p>
    قطعهٔ <strong>تیکت AppOn</strong> در فرآیندساز <strong>تریگر تیکت ندارد</strong>.
    تغییر تیکت خودش به‌صورت «شروع فرآیند از قطعهٔ تیکت AppOn» ظاهر نمی‌شود.
    اگر در فهرست تریگرهای «تیکت AppOn» دنبال «تیکت جدید» یا «پاسخ تیکت» بگردید، چیزی نیست — این طراحی است، نه نقص پنل. اکشن‌های تیکت در همان قطعهٔ «تیکت AppOn» هستند (جدا از «اعلان AppOn»).
  </p>

  <h3>برای شروع فرآیند از رویداد تیکت</h3>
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
      در پنل تیکتینگ زبانهٔ <strong>وب‌هوک فرآیندساز</strong> این آدرس را بچسبانید و ذخیره کنید.
    </li>
  </ol>

  <p>
    از آن به بعد، با هر رویداد تیکت (تیکت قدیمی یا جدید فرقی ندارد) سرور یک JSON با
    <code>source = appon.ticket</code> به همان آدرس می‌فرستد.
  </p>

  <p><strong>آدرس باید از سرور اپان قابل دسترسی باشد.</strong></p>
  <ul>
    <li>
      اگر پنل روی <code>appon.dnacomm.ir</code> است، آدرس وب‌هوک نباید
      <code>localhost</code> رایانهٔ خودتان باشد؛ سرور اپان به کامپیوتر شما دسترسی ندارد.
    </li>
    <li>آدرس واقعی فرآیندساز (یا تونل عمومی) را بگذارید.</li>
  </ul>
</section>

<hr>

<section id="webhook-tab">
  <h2>۹. زبانهٔ وب‌هوک فرآیندساز</h2>
  <p>فیلدها:</p>
  <ul>
    <li><strong>آدرس وب‌هوک</strong> — همان Live URL</li>
    <li>
      <strong>رویدادها (با کاما)</strong> — پیش‌فرض همه:
      <code>Created,AssignedUnit,AssignedOperator,CustomerReply,OperatorReply,StatusChanged,Closed</code>
    </li>
    <li><strong>هدر / مقدار هدر</strong> — اختیاری؛ فقط اگر در Catch Webhook احراز هویت از نوع Header گذاشته‌اید</li>
    <li><strong>فقط واحد</strong> — اختیاری؛ فقط تیکت همان واحد وب‌هوک را صدا می‌زند</li>
    <li><strong>فقط اپراتور (Id)</strong> — اختیاری؛ فقط وقتی مسئول تیکت همان اپراتور باشد</li>
  </ul>
  <p>لیست وب‌هوک‌های ثبت‌شده پایین همین زبانه است؛ می‌توانید ویرایش یا حذف کنید.</p>

  <h3>معنی رویدادها</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>رویداد</th>
        <th>چه زمانی</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><code>Created</code></td><td>تیکت ساخته شد (از پنل، از اپ، یا از اکشن فرآیندساز)</td></tr>
      <tr><td><code>AssignedUnit</code></td><td>ارجاع به واحد</td></tr>
      <tr><td><code>AssignedOperator</code></td><td>ارجاع به اپراتور</td></tr>
      <tr><td><code>CustomerReply</code></td><td>پاسخ مشتری</td></tr>
      <tr>
        <td><code>OperatorReply</code></td>
        <td>پاسخ اپراتور <strong>و</strong> یادداشت داخلی — هر دو همین رویداد را می‌فرستند</td>
      </tr>
      <tr><td><code>StatusChanged</code></td><td>تغییر وضعیت (غیر از بستن)</td></tr>
      <tr><td><code>Closed</code></td><td>بستن تیکت</td></tr>
    </tbody>
  </table>
</section>

<hr>

<section id="envelope">
  <h2>۱۰. شکل دادهٔ رویداد تیکت</h2>
  <p>بدنهٔ POST تقریباً چنین است. فیلد <code>requester</code> اگر تیکت برای مشتری نباشد، خالی (<code>null</code>) است.</p>
<pre>{
  "source": "appon.ticket",
  "schemaVersion": 1,
  "eventName": "Created",
  "appId": 4738,
  "ticketId": 12,
  "status": 0,
  "priority": 1,
  "queueKind": 0,
  "recipientAccessGroupId": null,
  "assigneeUserId": null,
  "requester": {
    "appUserId": 102653,
    "firstName": "نام",
    "lastName": "تست",
    "displayName": "نام تست",
    "mobile": "09120000000"
  },
  "title": "موضوع",
  "excerpt": "متن کوتاه...",
  "occurredAt": "2026-08-13T10:00:00.0000000Z"
}</pre>

  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>فیلد</th>
        <th>معنی</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><code>source</code></td><td>همیشه <code>appon.ticket</code> (فرم‌ساز <code>appon.form</code> است)</td></tr>
      <tr><td><code>schemaVersion</code></td><td>نسخهٔ شکل داده (فعلاً ۱)</td></tr>
      <tr><td><code>eventName</code></td><td>نام رویداد جدول بالا</td></tr>
      <tr><td><code>appId</code></td><td>شناسهٔ اپ</td></tr>
      <tr><td><code>ticketId</code></td><td>شناسهٔ تیکت — برای اکشن‌های بعدی لازم است</td></tr>
      <tr><td><code>status</code></td><td>۰ تا ۴ (بخش وضعیت)</td></tr>
      <tr><td><code>priority</code></td><td>۰ کم، ۱ عادی، ۲ زیاد</td></tr>
      <tr><td><code>queueKind</code></td><td>۰ عمومی، ۱ واحد، ۲ اپراتور</td></tr>
      <tr><td><code>recipientAccessGroupId</code></td><td>شناسهٔ واحد (اگر باشد)</td></tr>
      <tr><td><code>assigneeUserId</code></td><td>شناسهٔ اپراتور مسئول (اگر باشد)</td></tr>
      <tr><td><code>requester</code></td><td>مشتری اپ؛ در تیکت اپراتور-به-اپراتور / واحد ممکن است خالی باشد</td></tr>
      <tr><td><code>title</code></td><td>موضوع تیکت</td></tr>
      <tr><td><code>excerpt</code></td><td>خلاصهٔ متن</td></tr>
      <tr><td><code>occurredAt</code></td><td>زمان رویداد</td></tr>
    </tbody>
  </table>

  <h3>مسیر در Data Selector</h3>
  <p>خروجی Catch Webhook زیر <code>output</code> است. دستی ننویسید؛ از درخت انتخاب کنید.</p>
  <p>❌ اشتباه:</p>
<pre>{{trigger['body']['eventName']}}
{{trigger['body']['ticketId']}}</pre>
  <p>✅ درست:</p>
<pre>{{trigger['output']['body']['eventName']}}
{{trigger['output']['body']['ticketId']}}
{{trigger['output']['body']['requester']['appUserId']}}</pre>
</section>

<hr>

<section id="ap-actions">
  <h2>۱۱. اکشن‌های تیکت در قطعهٔ تیکت AppOn (وسط فرآیند)</h2>
  <p>
    این‌ها <strong>شروع فرآیند نیستند</strong>. بعد از Catch Webhook (یا هر استپ دیگر) آن‌ها را وسط Flow می‌گذارید.
  </p>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th>اکشن در قطعهٔ تیکت AppOn</th>
        <th>کار</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>ایجاد تیکت</td><td>تیکت پشتیبانی برای یک مشتری اپ (شناسهٔ AppUser لازم است)</td></tr>
      <tr><td>ارجاع تیکت</td><td>ارجاع به واحد و/یا اپراتور</td></tr>
      <tr><td>پاسخ تیکت</td><td>پاسخ یا یادداشت داخلی</td></tr>
      <tr><td>تغییر وضعیت تیکت</td><td>باز / در حال بررسی / منتظر مشتری / حل‌شده / بسته</td></tr>
      <tr><td>بستن تیکت</td><td>بستن</td></tr>
      <tr><td>دریافت تیکت</td><td>خواندن جزئیات برای انشعاب فرآیند</td></tr>
    </tbody>
  </table>
  <p>
    «ایجاد تیکت» همیشه برای <strong>یک مشتری اپ</strong> است.
    شناسه را معمولاً از وب‌هوک فرم (<code>submittedBy.appUserId</code>) یا از رویداد تیکت می‌گیرید.
  </p>
</section>

<hr>

<section id="vs-form">
  <h2>۱۲. تفاوت با وب‌هوک فرم‌ساز</h2>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
    <thead>
      <tr>
        <th></th>
        <th>فرم‌ساز</th>
        <th>تیکتینگ</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>کجا URL را می‌گذارید</td>
        <td>FormMaker → مدیریت رویدادها → «وب‌هوک فرآیندساز»</td>
        <td>تیکتینگ → زبانهٔ «وب‌هوک فرآیندساز»</td>
      </tr>
      <tr>
        <td>منبع در JSON</td>
        <td><code>source = appon.form</code></td>
        <td><code>source = appon.ticket</code></td>
      </tr>
      <tr>
        <td>تریگر در قطعهٔ تیکت AppOn</td>
        <td>ندارد — Catch Webhook</td>
        <td>ندارد — Catch Webhook</td>
      </tr>
      <tr>
        <td>ساخت تیکت از روی فرم</td>
        <td colspan="2">
          فرم‌ساز دکمهٔ «ساخت تیکت» ندارد.
          بعد از Catch Webhook فرم، اکشن <strong>ایجاد تیکت</strong> را وسط همان Flow بگذارید.
        </td>
      </tr>
    </tbody>
  </table>
  <p>
    راهنمای فرم: <a href="index.php?page=automations#form-webhook">اتصال فرم به فرآیندساز</a>.
    آموزش: <a href="index.php?page=lms-webhooks">وب‌هوک LMS</a>
    (<code>source = appon.lms</code>).
    خرید / کیف پول / امتیاز:
    <a href="index.php?page=commerce-webhooks">وب‌هوک مالی</a>.
    کاربر / دسترسی / سوشال / تقویم:
    <a href="index.php?page=module-webhooks">وب‌هوک ماژول</a>.
    فهرست قطعات:
    <a href="index.php?page=automations#pieces">سیزده گروه AppOn</a>.
  </p>
</section>

<hr>

<section id="troubleshooting">
  <h2>۱۳. رفع اشکال</h2>
  <ul>
    <li>
      <strong>«تریگر تیکت در تیکت AppOn نیست»</strong> —
      درست است. از Catch Webhook استفاده کنید، نه از قطعهٔ تیکت AppOn برای شروع.
    </li>
    <li>
      <strong>فرآیند اجرا نمی‌شود</strong> —
      Flow را Publish کرده‌اید؟ Live URL را گذاشته‌اید (نه تست)؟ رویداد موردنظر در لیست کاما هست؟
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
      <strong>یادداشت داخلی فرآیند را راه انداخت</strong> —
      هر دو پاسخ عمومی و داخلی رویداد <code>OperatorReply</code> می‌فرستند.
      اگر فقط پاسخ عمومی می‌خواهید، در Flow روی متن یا فیلدهای دیگر شرط بگذارید، یا رویداد را از لیست وب‌هوک بردارید.
    </li>
    <li>
      <strong>تیکت در صندوق من نیست</strong> —
      «فقط صندوق من» را خاموش کنید، یا ببینید به واحد / اپراتور دیگری ارجاع شده.
    </li>
  </ul>
</section>

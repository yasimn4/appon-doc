<section id="webview-links">
  <h2>راهنمای لینک‌های تعاملی در وب‌ویوی اپان</h2>
  <p>با قرار دادن لینک در محتوای HTML می‌توانید کاربر را به یک تایل، گفتگو، دوره یا ابزار دستگاه هدایت کنید. این راهنما رفتار پیاده‌سازی فعلی اندروید را توضیح می‌دهد. رفتار در وب و iOS ممکن است متفاوت باشد.</p>
  <h3>از کجا شروع کنم؟</h3>
  <ol>
    <li>در محتوای HTML یک لینک با تگ <code>a</code> بسازید.</li>
    <li>شناسه‌ها را از پنل همان اپلیکیشن بردارید. عددهای این راهنما نمونه هستند.</li>
    <li>محتوا را ذخیره و در اپ اندروید باز کنید. لینک را هم از محتوای داخل تایل و هم از صفحه وب، در صورت استفاده، بررسی کنید.</li>
  </ol>
  <pre dir="ltr"><code>&lt;a href="dnacomm://v1/tile/123"&gt;مشاهده صفحه&lt;/a&gt;</code></pre>
  <p>آدرس بالا صفحه تایل ۱۲۳ را باز می‌کند، اگر آن تایل برای حساب کاربر در دسترس باشد.</p>

  <h3>باز کردن بخش‌های داخلی</h3>
  <p>برای لینک‌های زیر، شناسه‌ها باید عدد صحیح مثبت باشند. در نام مسیر و پارامترها از همان حروف نمونه استفاده کنید.</p>
  <table>
    <thead><tr><th>مقصد</th><th>فرمت</th><th>توضیح</th></tr></thead>
    <tbody>
      <tr><td>تایل</td><td><code dir="ltr">dnacomm://v1/tile/123</code></td><td>رویداد همان تایل اجرا می‌شود.</td></tr>
      <tr><td>دوره آموزشی</td><td><code dir="ltr">dnacomm://v1/lms-offering/123?courseId=456</code></td><td>عدد مسیر شناسه ارائه دوره است. در صورت داشتن شناسه دوره، آن را در <code>courseId</code> بگذارید.</td></tr>
      <tr><td>رویداد</td><td><code dir="ltr">dnacomm://v1/event/123</code></td><td>صفحه رویداد را باز می‌کند.</td></tr>
      <tr><td>گفتگوی تالار</td><td><code dir="ltr">dnacomm://v1/chat/123</code></td><td>شناسه تالار یا گفتگو را وارد کنید. برای گفتگوی خصوصی با کاربر از لینک appchat استفاده کنید.</td></tr>
      <tr><td>چالش</td><td><code dir="ltr">dnacomm://v1/challenge/123</code></td><td>جزئیات چالش را باز می‌کند.</td></tr>
      <tr><td>تعهد چالش</td><td><code dir="ltr">dnacomm://v1/challenge/123/commitment/456</code></td><td>در صورت وجود مشارکت کاربر، تعهد را در صفحه مشارکت باز می‌کند.</td></tr>
    </tbody>
  </table>
  <p>برای بخش چالش‌ها می‌توانید از <code dir="ltr">dnacomm://v1/challenge</code> و برای زبانه‌های مشخص از مسیرهای <code dir="ltr">/my</code>، <code dir="ltr">/created</code>، <code dir="ltr">/achievements</code> و <code dir="ltr">/agenda</code> پس از <code dir="ltr">dnacomm://v1/challenge</code> استفاده کنید.</p>
  <p>برای عنوان دلخواه در لینک دوره، رویداد یا گفتگو، پارامتر اختیاری <code>title</code> را اضافه کنید. در گفتگو ممکن است عنوان دریافتی از سامانه نمایش داده شود.</p>
  <pre dir="ltr"><code>&lt;a href="dnacomm://v1/lms-offering/123?courseId=456&amp;amp;title=دوره%20آموزشی"&gt;مشاهده دوره&lt;/a&gt;</code></pre>
  <p>فرمت قدیمی <code dir="ltr">dnacomm://tileid/123</code> و لینک‌های قدیمی دارای <code>shortcut</code> و <code>tileId</code> نیز در مسیر سازگاری اندروید شناخته می‌شوند. برای لینک جدید از فرمت نسخه‌دار بالا استفاده کنید.</p>

  <p>در محتوای قدیمی می‌توانید لینک مسیر <code>simple</code> را با پارامتر <code>tileId</code> و در صورت نیاز <code>title</code> ببینید. این مسیر برای سازگاری با محتواهای قبلی است. برای محتوای تازه لینک نسخه‌دار تایل را انتخاب کنید.</p>
  <pre dir="ltr"><code>&lt;a href="https://example.com/app-bridge/simple?tileId=123"&gt;باز کردن تایل&lt;/a&gt;</code></pre>
  <h3>لینک‌های وب و عنوان صفحه</h3>
  <ul>
    <li><strong>لینک معمولی وب</strong> در محتوای وب‌ویوی داخل تایل، صفحه وب‌ویوی جدیدی در اپ باز می‌کند. در WebFragment خود لینک‌های معمولی در همان وب‌ویو بارگذاری می‌شوند.</li>
    <li><strong>عنوان صفحه</strong> در وب‌ویوی داخل تایل می‌تواند با <code>app_page_title</code> تعیین شود. برنامه هنگام باز کردن صفحه جدید تلاش می‌کند این پارامتر را از آدرس مقصد حذف کند. برای جلوگیری از مشکل در حذف پارامتر، آن را در انتهای آدرس قرار دهید.</li>
    <li><strong>مخفی کردن سربرگ</strong> در WebFragment می‌توانید <code>noheader=true</code> را در آدرس اولیه قرار دهید. با خروج از صفحه سربرگ برمی‌گردد.</li>
  </ul>
  <pre dir="ltr"><code>&lt;a href="https://example.com/article/123?app_page_title=مقاله%20جدید"&gt;مطالعه مقاله&lt;/a&gt;
&lt;a href="https://example.com/page?noheader=true"&gt;نمایش صفحه&lt;/a&gt;</code></pre>
  <p>برای درخواست باز کردن لینک در مرورگر خارجی، از مسیر <code>exlink</code> استفاده کنید. مقدار <code>link</code> آدرس کامل مقصد است. عنوان را می‌توان با <code>title</code> فرستاد. در کد فعلی مسیر ExLink برای باز کردن مرورگر خارجی استفاده می‌شود و نمایش عنوان در مرورگر تضمین نمی‌شود.</p>
  <pre dir="ltr"><code>&lt;a href="https://example.com/app-bridge/exlink?link=https%3A%2F%2Fexample.org&amp;amp;title=صفحه%20وب"&gt;باز کردن مرورگر&lt;/a&gt;</code></pre>

  <h3>تماس، ایمیل و اشتراک‌گذاری</h3>
  <p>این لینک‌ها را مستقیماً در HTML قرار دهید. تماس، شماره‌گیر را باز می‌کند و کاربر تماس را شروع می‌کند. برای ایمیل، وجود برنامه مناسب روی دستگاه لازم است.</p>
  <pre dir="ltr"><code>&lt;a href="tel:02198765432"&gt;تماس با پشتیبانی&lt;/a&gt;
&lt;a href="mailto:support@example.com?subject=Support&amp;amp;body=Hello"&gt;ارسال ایمیل&lt;/a&gt;
&lt;a href="appshare://share?text=سلام%20دوستان"&gt;اشتراک‌گذاری متن&lt;/a&gt;</code></pre>
  <p>برای گفتگوی خصوصی، <code>userId</code> شناسه عددی کاربر و <code>userName</code> عنوان اختیاری گفتگو است. بدون نام، عنوان پیش‌فرض «گفتگو» استفاده می‌شود.</p>
  <pre dir="ltr"><code>&lt;a href="appchat://open?userId=123&amp;amp;userName=پشتیبانی"&gt;گفتگو با پشتیبانی&lt;/a&gt;</code></pre>
  <p>برای نمایش موقعیت، عرض و طول جغرافیایی را به صورت عدد اعشاری با نقطه و با ارقام لاتین وارد کنید. برنامه انتخاب نقشه را به دستگاه واگذار می‌کند.</p>
  <pre dir="ltr"><code>&lt;a href="appgeo://navigate?lat=35.6892&amp;amp;long=51.3890"&gt;نمایش روی نقشه&lt;/a&gt;</code></pre>

  <h3>دانلود فایل</h3>
  <p>برای سپردن دانلود به مدیر دانلود اندروید، از <code>appdownload://download</code> استفاده کنید. پارامتر <code>url</code> آدرس مستقیم فایل است. <code>filename</code> اختیاری است و در صورت نبودن، نام از انتهای آدرس گرفته می‌شود. فایل در پوشه دانلود دستگاه ذخیره می‌شود.</p>
  <pre dir="ltr"><code>&lt;a href="appdownload://download?url=https%3A%2F%2Fexample.com%2Ffiles%2Fguide.pdf&amp;amp;filename=guide.pdf"&gt;دانلود راهنما&lt;/a&gt;</code></pre>
  <p>برای مدیریت فایل توسط اپ، مسیر <code>getfile</code> با پارامتر <code>file</code> نام فایل همراه با پسوند را به کار می‌برد. باز کردن یا دانلود به نوع فایل، دسترسی و مجوز دستگاه وابسته است. از مسیر واقعی سرویس فایل اپ خود استفاده کنید. نمونه زیر فقط شکل آدرس را نشان می‌دهد.</p>
  <pre dir="ltr"><code>&lt;a href="https://example.com/files/getfile?file=guide.pdf"&gt;مشاهده فایل&lt;/a&gt;</code></pre>
  <p>فایل‌های نیازمند ورود ممکن است با مدیر دانلود سیستم قابل دریافت نباشند. دسترسی فایل را با حساب کاربر واقعی بررسی کنید.</p>

  <h3>آزمون، تمرین، بازخورد و تالار</h3>
  <p>این مسیرها به ماژول فعال و سرویس مربوط وابسته‌اند. لینک باید به مسیر قابل بارگذاری سرویس خودتان اشاره کند. <code>api</code> در کد برای انتقال آدرس سرویس خوانده می‌شود و در صورت نیاز باید مطابق تنظیمات همان ماژول تعیین شود.</p>
  <table>
    <thead><tr><th>کار</th><th>پارامترها</th></tr></thead>
    <tbody>
      <tr><td>آزمون</td><td><code>openexam</code> با <code>examId</code> و در صورت نیاز <code>api</code></td></tr>
      <tr><td>تمرین</td><td><code>openpractice</code> با <code>examId</code> و در صورت نیاز <code>api</code></td></tr>
      <tr><td>بازخورد</td><td><code>feedback</code> و در صورت نیاز <code>api</code></td></tr>
      <tr><td>تالار گفتگو</td><td><code>openForum</code> با <code>forumId</code> و در صورت نیاز <code>api</code></td></tr>
    </tbody>
  </table>
  <pre dir="ltr"><code>&lt;a href="https://example.com/app-bridge/openexam?examId=123"&gt;شروع آزمون&lt;/a&gt;
&lt;a href="https://example.com/app-bridge/openpractice?examId=123"&gt;شروع تمرین&lt;/a&gt;
&lt;a href="https://example.com/app-bridge/feedback"&gt;ثبت بازخورد&lt;/a&gt;
&lt;a href="https://example.com/app-bridge/openForum?forumId=123"&gt;ورود به تالار&lt;/a&gt;</code></pre>
  <p>برای تالار، حروف <code>openForum</code> را دقیقاً مانند نمونه بنویسید. آدرس‌های نمونه را با آدرس واقعی سرویس جایگزین کنید.</p>
  <h3>تماس تصویری</h3>
  <p>مسیر <code>webrtc</code> پارامترهای <code>room</code> و <code>id</code> را برای اتاق و گیرنده می‌خواند. <code>fullname</code> و <code>profilePic</code> نیز در صورت نیاز برای اطلاعات نمایشی فرستاده می‌شوند. شناسه اتاق و گیرنده باید با اطلاعات سرویس تماس هماهنگ باشند.</p>
  <pre dir="ltr"><code>&lt;a href="https://example.com/app-bridge/webrtc?room=ROOM_ID&amp;amp;id=123&amp;amp;fullname=پشتیبانی"&gt;شروع تماس تصویری&lt;/a&gt;</code></pre>
  <h3>ساخت لینک با متن فارسی یا آدرس دیگر</h3>
  <p>در مقدار پارامترها، فاصله، علامت &amp; و نویسه‌های خاص را رمزگذاری کنید. در HTML جداکننده پارامترها را به صورت <code>&amp;amp;</code> بنویسید. اگر لینک را با جاوااسکریپت می‌سازید، از <code>encodeURIComponent</code> برای هر مقدار استفاده کنید.</p>
  <pre dir="ltr"><code>&lt;a id="share" href="#"&gt;اشتراک‌گذاری&lt;/a&gt;
&lt;script&gt;
  const text = "سلام! لینک مطلب: https://example.com/a?x=1&amp;y=2";
  document.getElementById("share").href =
    "appshare://share?text=" + encodeURIComponent(text);
&lt;/script&gt;</code></pre>
  <p>در بخش اسکریپت، متن رشته جاوااسکریپت را به شکل عادی بنویسید. برای نمونه اگر آدرس مقصد دارای پارامتر <code>y</code> است، جداکننده داخل رشته باید <code>&amp;</code> باشد.</p>
  <h3>عیب‌یابی</h3>
  <ul>
    <li><strong>لینک داخلی باز نمی‌شود.</strong> شناسه مثبت، نوع لینک و دسترسی کاربر به مقصد را بررسی کنید. برای تایل، اطلاعات آن باید در دسترس اپ باشد.</li>
    <li><strong>لینک به سایت می‌رود.</strong> بررسی کنید محتوا در اپ اندروید باز شده و مسیر واقعی سرویس شامل نام عملیات است. مسیرهای قدیمی به بارگذاری صفحه و پردازش وب‌ویو وابسته‌اند.</li>
    <li><strong>پارامترها ناقص‌اند.</strong> از ارقام لاتین، رمزگذاری مقدارها و جداکننده صحیح HTML استفاده کنید. آدرس تو در تو را جداگانه رمزگذاری کنید.</li>
    <li><strong>نقشه یا ایمیل باز نمی‌شود.</strong> برنامه مناسب و مجوزهای لازم دستگاه را بررسی کنید.</li>
    <li><strong>عنوان نمایش داده نمی‌شود.</strong> محل باز شدن لینک مهم است. <code>app_page_title</code> در وب‌ویوی داخل تایل پردازش می‌شود. در لینک‌های جدید داخلی از <code>title</code> در مسیرهای پشتیبانی‌شده استفاده کنید.</li>
  </ul>
  <p>رمز عبور، توکن ورود و اطلاعات محرمانه را در آدرس لینک قرار ندهید. آدرس‌ها ممکن است در تاریخچه یا گزارش‌های سرویس ثبت شوند.</p>
  <p><a href="<?php echo doc_url('tiles'); ?>">بازگشت به راهنمای تایل‌ها</a> · <a href="<?php echo doc_url('tiles-ref'); ?>">پارامترهای پویا</a></p>
</section>

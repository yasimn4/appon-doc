<section id="placeholder-overview">
    <h2>کلمات کلیدی (Placeholder) در آدرس‌ها</h2>
    <p>
        این صفحه مربوط به <strong>ساخت فرم در فرم‌ساز نیست</strong>.
        وقتی در تایل یا قالب آدرس اینترنتی می‌سازید، می‌توانید به‌جای عدد ثابت از این متغیرها استفاده کنید تا هنگام اجرا با موبایل کاربر، تاریخ و … جایگزین شوند.
    </p>
    <p>
        برای طراحی فیلدهای فرم به
        <a href="<?php echo doc_url('create-form'); ?>">راهنمای فرم‌ساز</a>
        بروید.
    </p>
</section>

<section id="user-info">
    <h2>۲. اطلاعات کاربر</h2>
    <p>برای دریافت اطلاعات کاربر جاری:</p>
    <ul>
        <li>شماره موبایل کاربر: <code>{mobile}</code></li>
        <li>شناسه اپلیکیشن: <code>{appid}</code></li>
        <li>شناسه کاربر در اپ: <code>{appuserid}</code></li>
        <li>شناسه دستگاه: <code>{deviceid}</code></li>
        <li>توکن رمزنگاری شده: <code>{token}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/user/{mobile}/profile/{appuserid}</pre>
    <p>خروجی:</p>
    <pre>https://api.example.com/user/09121234567/profile/12345</pre>
</section>

<section id="profile-info">
    <h2>۳. اطلاعات پروفایل</h2>
    <p>برای استفاده از اطلاعات پروفایل کاربر جاری:</p>
    <ul>
        <li>نام کاربر: <code>{fname}</code></li>
        <li>نام خانوادگی: <code>{lname}</code></li>
        <li>نام فایل تصویر پروفایل: <code>{profilepic}</code></li>
        <li>کد ملی: <code>{nationalcode}</code></li>
        <li>تاریخ تولد میلادی: <code>{birthdate}</code> با فرمت <code>yyyy-MM-dd</code></li>
        <li>تاریخ تولد شمسی: <code>{birthdatejalali}</code> با فرمت <code>yyyy/MM/dd</code></li>
        <li>کد پستی: <code>{postalcode}</code></li>
    </ul>
    <p>تاریخ تولد در پایگاه داده به‌صورت میلادی نگهداری می‌شود و مقدار شمسی هنگام جایگزینی کلمه کلیدی محاسبه می‌شود.</p>
    <p>مثال:</p>
    <pre>https://api.example.com/profile?mobile={mobile}&nationalCode={nationalcode}&birthDate={birthdate}&postalCode={postalcode}</pre>
    <p>نمونه خروجی:</p>
    <pre>https://api.example.com/profile?mobile=09121234567&nationalCode=0012345678&birthDate=1985-03-21&postalCode=1234567890</pre>
</section>

<section id="date-persian">
    <h2>۴. تاریخ شمسی</h2>
    <p>برای درج تاریخ‌های شمسی در آدرس API:</p>
    <ul>
        <li>تاریخ امروز شمسی: <code>{pCurrentDate}</code></li>
        <li>تاریخ N روز قبل شمسی: <code>{pDay-N}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/report?from={pDay-7}&to={pCurrentDate}</pre>
    <p>خروجی:</p>
    <pre>https://api.example.com/report?from=1404/01/08&to=1404/02/15</pre>
</section>

<section id="date-gregorian">
    <h2>۵. تاریخ میلادی</h2>
    <p>برای درج تاریخ‌های میلادی در آدرس API:</p>
    <ul>
        <li>تاریخ امروز میلادی: <code>{currentDate}</code></li>
        <li>زمان فعلی: <code>{currenttime}</code></li>
        <li>تاریخ N روز قبل میلادی: <code>{day-N}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/logs?date={currentDate}&time={currenttime}</pre>
    <p>خروجی:</p>
    <pre>https://api.example.com/logs?date=2025/05/06&time=14:30:45</pre>
</section>

<section id="weekdays">
    <h2>۶. روزهای هفته (تاریخ میلادی)</h2>
    <p>برای درج تاریخ روزهای خاص هفته:</p>
    
    <h3>شنبه (Saturday)</h3>
    <ul>
        <li>تاریخ شنبه جاری: <code>{psnb}</code></li>
        <li>تاریخ شنبه آینده: <code>{npsnb}</code></li>
    </ul>
    
    <h3>یکشنبه (Sunday)</h3>
    <ul>
        <li>تاریخ یکشنبه جاری: <code>{pysnb}</code></li>
        <li>تاریخ یکشنبه آینده: <code>{npysnb}</code></li>
    </ul>
    
    <h3>دوشنبه (Monday)</h3>
    <ul>
        <li>تاریخ دوشنبه جاری: <code>{pdsnb}</code></li>
        <li>تاریخ دوشنبه آینده: <code>{npdsnb}</code></li>
    </ul>
    
    <h3>سه‌شنبه (Tuesday)</h3>
    <ul>
        <li>تاریخ سه‌شنبه جاری: <code>{pssnb}</code></li>
        <li>تاریخ سه‌شنبه آینده: <code>{npssnb}</code></li>
    </ul>
    
    <h3>چهارشنبه (Wednesday)</h3>
    <ul>
        <li>تاریخ چهارشنبه جاری: <code>{pcsnb}</code></li>
        <li>تاریخ چهارشنبه آینده: <code>{npcsnb}</code></li>
    </ul>
    
    <h3>پنجشنبه (Thursday)</h3>
    <ul>
        <li>تاریخ پنجشنبه جاری: <code>{ppsnb}</code></li>
        <li>تاریخ پنجشنبه آینده: <code>{nppsnb}</code></li>
    </ul>
    
    <h3>جمعه (Friday)</h3>
    <ul>
        <li>تاریخ جمعه جاری: <code>{pjom}</code></li>
        <li>تاریخ جمعه آینده: <code>{npjom}</code></li>
    </ul>
</section>

<section id="dynamic-ids">
    <h2>۷. شناسه‌های داینامیک</h2>
    <p>برای درج شناسه‌های متغیر در آدرس API:</p>
    <ul>
        <li>شناسه سرور: <code>{id}</code></li>
        <li>شناسه سرور (URL Encoded): <code>%7Bid%7D</code></li>
        <li>شناسه والد: <code>{parentid}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/items/{id}/parent/{parentid}</pre>
</section>

<section id="search">
    <h2>۸. جستجو</h2>
    <p>برای درج کلمه جستجو:</p>
    <ul>
        <li>کلمه جستجوی قالب: <code>{keyword}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/search?q={keyword}</pre>
</section>

<section id="json-data">
    <h2>۹. داده‌های JSON</h2>
    <p>برای استفاده از مقادیر آبجکت JSON ارسالی:</p>
    
    <h3>پراپرتی‌های ساده</h3>
    <p>فرض کنید eventData زیر ارسال شده:</p>
    <pre>{
    "productId": 500,
    "category": "electronics"
}</pre>
    <p>می‌توانید از مقادیر آن استفاده کنید:</p>
    <pre>https://api.example.com/products/{productId}?cat={category}</pre>
    <p>خروجی:</p>
    <pre>https://api.example.com/products/500?cat=electronics</pre>
    
    <h3>آبجکت‌های تو در تو</h3>
    <p>برای دسترسی به آبجکت‌های تو در تو:</p>
    <pre>{
    "user": {
        "profile": {
            "name": "علی"
        }
    }
}</pre>
    <p>از نقطه برای دسترسی استفاده کنید:</p>
    <pre>{user.profile.name}</pre>
</section>

<section id="reference-data">
    <h2>۱۰. داده‌های Reference</h2>
    <p>
        برای استفاده از داده‌های رفرنس‌شده (نقشه‌ای که خودتان روی تایل تعریف می‌کنید).
        آموزش گام‌به‌گام:
        <a href="<?php echo doc_url('tiles-ref'); ?>">پارامترهای پویا (ref_)</a>
        و فایل <code>REF_PARAMETERS_GUIDE.md</code>.
    </p>
    <ul>
        <li>ساختار کلی: <code>{ref_نام‌نقشه_ویژگی}</code> مثلاً <code>{ref_dr_XYZ}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/data/{ref_dr_1001}/details</pre>
    <p>مثال کاربردی:</p>
    <pre>{ref_dr_2342}google.com/{ref_dr_2342}&code=12</pre>
</section>

<section id="prev-template">
    <h2>۱۱. داده‌های Template قبلی</h2>
    <p>برای دسترسی به مقادیر تمپلیت قبلی:</p>
    <ul>
        <li>ساختار کلی: <code>{prev_propertyName}</code></li>
    </ul>
    <p>مثال:</p>
    <pre>https://api.example.com/update?oldValue={prev_count}&newValue={count}</pre>
</section>

<section id="examples">
    <h2>۱۲. نمونه‌های کاربردی</h2>
    
    <h3>مثال ۱: ترکیب چند Placeholder</h3>
    <pre>https://api.example.com/{id}/user/{mobile}/date/{currentDate}</pre>
    
    <h3>مثال ۲: گزارش هفتگی</h3>
    <pre>https://api.example.com/weekly-report?from={pDay-7}&to={pCurrentDate}&user={mobile}</pre>
    
    <h3>مثال ۳: جستجوی پیشرفته</h3>
    <pre>https://api.example.com/search?keyword={keyword}&date={currentDate}&device={deviceid}</pre>

    <h3>مثال ۴: ارسال مشخصات پروفایل به سرویس خارجی</h3>
    <pre>https://api.example.com/register?mobile={mobile}&nationalCode={nationalcode}&birthDate={birthdate}&birthDateJalali={birthdatejalali}&postalCode={postalcode}</pre>
</section>

<section id="notes">
    <h2>۱۳. نکات مهم</h2>
    <ul>
        <li><strong>حساسیت به حروف:</strong> Placeholder ها به حروف کوچک و بزرگ حساس هستند (<code>{mobile}</code> با <code>{Mobile}</code> فرق دارد)</li>
        <li><strong>مقدار پیش‌فرض:</strong> اگر مقداری یافت نشود و <code>clearNotFounded = true</code> باشد، placeholder خالی می‌شود</li>
        <li><strong>شنبه هفته:</strong> در ایران، شنبه اول هفته کاری محسوب می‌شود</li>
        <li><strong>URL Encoding:</strong> از <code>%7B</code> و <code>%7D</code> برای استفاده در URL های کدشده استفاده کنید</li>
    </ul>
</section>
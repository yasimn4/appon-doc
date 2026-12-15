<section id="profile-api-overview">
    <h2>API دریافت پروفایل کامل کاربر</h2>
    <p>
        این API برای دریافت اطلاعات کامل پروفایل یک کاربر طراحی شده است و از دو روش احراز هویت پشتیبانی می‌کند:
        <strong>کاربر جاری اپلیکیشن</strong> و <strong>سرویس خارجی دارای API Token</strong>.
    </p>
    <pre>GET | POST /api/Profile/Full</pre>
    <p>
        پاسخ شامل Core Profile و در صورت وجود، فرم Additional Profile تنظیم‌شده برای همان اپلیکیشن است.
    </p>
</section>

<section id="profile-api-auth">
    <h2>۱. روش‌های احراز هویت</h2>

    <h3>حالت اول: پروفایل کاربر جاری (Self)</h3>
    <p>برای دریافت پروفایل همان کاربری که در اپلیکیشن لاگین است، این Headerها را ارسال کنید:</p>
    <pre>appId: 4735
deviceId: DEVICE_ID
token: USER_TOKEN</pre>
    <p>
        در این حالت، اگر <code>userId</code> یا <code>mobile</code> هم ارسال شود نادیده گرفته می‌شود و فقط پروفایل صاحب Session برگردانده می‌شود.
    </p>

    <h3>حالت دوم: سرویس خارجی (Integration)</h3>
    <p>در پنل مدیریت، از بخش تنظیمات API پروفایل یک API Token بسازید و سپس این Headerها را ارسال کنید:</p>
    <pre>appId: 4735
apiToken: YOUR_API_TOKEN</pre>
    <p>کاربر هدف را با یکی از پارامترهای <code>userId</code> یا <code>mobile</code> مشخص کنید.</p>
    <p>
        API Token فقط برای همان AppId معتبر است. مقدار خام توکن فقط هنگام تولید/جایگزینی نمایش داده می‌شود و در سرور به‌صورت Hash ذخیره می‌شود.
    </p>
</section>

<section id="profile-api-parameters">
    <h2>۲. پارامترها</h2>
    <table>
        <thead>
        <tr>
            <th>نام</th>
            <th>محل</th>
            <th>توضیح</th>
        </tr>
        </thead>
        <tbody>
        <tr><td><code>appId</code></td><td>Header</td><td>شناسه اپلیکیشن</td></tr>
        <tr><td><code>token</code></td><td>Header</td><td>توکن Session کاربر در حالت Self</td></tr>
        <tr><td><code>deviceId</code></td><td>Header</td><td>شناسه دستگاه در حالت Self</td></tr>
        <tr><td><code>apiToken</code></td><td>Header</td><td>توکن سرویس خارجی در حالت Integration</td></tr>
        <tr><td><code>userId</code></td><td>Body / Query / Header</td><td>شناسه کاربر هدف در حالت Integration</td></tr>
        <tr><td><code>mobile</code></td><td>Body / Query / Header</td><td>شماره موبایل کاربر هدف در حالت Integration</td></tr>
        </tbody>
    </table>
    <p>
        اطلاعات حساس احراز هویت یعنی <code>token</code>، <code>deviceId</code> و <code>apiToken</code> از Query String خوانده نمی‌شوند و باید در Header ارسال شوند.
    </p>
    <p>در حالت Integration، اولویت خواندن کاربر هدف: <strong>Body → Query String → Header</strong> است.</p>
</section>

<section id="profile-api-get">
    <h2>۳. نمونه GET با API Token</h2>
    <p>دریافت کاربر با شماره موبایل:</p>
    <pre>curl -k "https://HOST/api/Profile/Full?mobile=09121234567" \
  -H "appId: 4735" \
  -H "apiToken: YOUR_API_TOKEN"</pre>

    <p>دریافت کاربر با شناسه:</p>
    <pre>curl -k "https://HOST/api/Profile/Full?userId=12345" \
  -H "appId: 4735" \
  -H "apiToken: YOUR_API_TOKEN"</pre>
</section>

<section id="profile-api-post">
    <h2>۴. نمونه POST با API Token</h2>
    <pre>curl -k -X POST "https://HOST/api/Profile/Full" \
  -H "Content-Type: application/json" \
  -H "appId: 4735" \
  -H "apiToken: YOUR_API_TOKEN" \
  -d '{"mobile":"09121234567"}'</pre>
</section>

<section id="profile-api-self">
    <h2>۵. نمونه Self Profile</h2>
    <pre>curl -k "https://HOST/api/Profile/Full" \
  -H "appId: 4735" \
  -H "deviceId: DEVICE_ID" \
  -H "token: USER_TOKEN"</pre>
</section>

<section id="profile-api-response">
    <h2>۶. ساختار پاسخ موفق</h2>
    <pre>{
  "result": 1,
  "data": {
    "userId": 103599,
    "mobile": "09121234567",
    "firstName": "علی",
    "lastName": "احمدی",
    "nationalCode": "0012345678",
    "gender": 0,
    "birthDate": "1985-03-21",
    "provinceId": 11,
    "provinceText": "خراسان رضوی",
    "cityId": 123,
    "cityText": "مشهد",
    "address": "نشانی کاربر",
    "postalCode": "1234567890",
    "bio": "...",
    "profilePic": "...",
    "additional": {
      "formId": 16060,
      "groupId": 273342,
      "elements": [
        {
          "name": "30640",
          "title": "کد ملی 2",
          "value": "0012345678"
        }
      ]
    }
  }
}</pre>
    <p>
        مقدار <code>birthDate</code> همیشه به‌صورت میلادی و با فرمت <code>yyyy-MM-dd</code> برگردانده می‌شود.
        اگر کاربر برای Additional Profile داده‌ای نداشته باشد، ممکن است <code>groupId</code> برابر صفر و مقادیر فرم خالی باشند.
    </p>
</section>

<section id="profile-api-errors">
    <h2>۷. وضعیت‌های خطا</h2>
    <ul>
        <li><strong>400:</strong> در حالت Integration، <code>userId</code> یا <code>mobile</code> ارسال نشده است.</li>
        <li><strong>401:</strong> اطلاعات احراز هویت نامعتبر است یا API Token غیرفعال/اشتباه است.</li>
        <li><strong>404:</strong> کاربر هدف در همان AppId پیدا نشده است.</li>
    </ul>
    <p>
        اگر Header <code>apiToken</code> ارسال شود، درخواست فقط در حالت Integration بررسی می‌شود و در صورت نامعتبر بودن API Token به Session کاربر fallback نمی‌کند.
    </p>
</section>

<section id="profile-api-admin">
    <h2>۸. مدیریت API Token</h2>
    <p>API Token از پنل مدیریت همان اپلیکیشن کنترل می‌شود:</p>
    <ul>
        <li>فعال/غیرفعال کردن External Profile API</li>
        <li>Generate/Replace Token</li>
        <li>Revoke Token</li>
    </ul>
    <p>
        بعد از تولید یا جایگزینی، توکن خام را همان لحظه در محل امن ذخیره کنید؛ سرور بعداً فقط وجود Token را اعلام می‌کند و مقدار خام قبلی را نمایش نمی‌دهد.
    </p>
</section>

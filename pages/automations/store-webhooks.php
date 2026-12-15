<section id="store-webhooks">
  <h2>اتوماسیون فروشگاه</h2>
  <p>
    شما می‌توانید اتفاقات فروشگاه را به فرآیندساز وصل کنید. مثلاً: <em>«وقتی سفارش ارسال شد، پیامک کد پیگیری بفرست.»</em>
  </p>

  <h3>رویدادها (Catch Webhook)</h3>
  <ol>
    <li>در فرآیندساز یک Flow با شروع‌کننده <strong>Catch Webhook</strong> بسازید و آدرس را کپی کنید.</li>
    <li>در پنل، کاتالوگ فروشگاه → تب <strong>فرآیندها</strong>.</li>
    <li>آدرس را ذخیره کنید و رویدادها را بنویسید؛ مثلاً <code>Order.Paid,Order.Shipped,Stock.Low</code>.</li>
  </ol>
  <p>نمونه‌ها: سبد نهایی شد، پرداخت شد، پرداخت ناموفق، آماده‌سازی، بسته‌بندی، ارسال، تحویل، لغو، مرجوعی، بازپرداخت، موجودی کم، ذخیرهٔ کالا، نظر کالا، درخواست فروشندگی، تأیید فروشنده، درخواست تسویه، پرداخت تسویه.</p>

  <h3>مسیر فیلدها در فرآیندساز (Data Selector)</h3>
  <p>بعد از گرفتن وب‌هوک، این مسیرها را در مراحل بعد انتخاب کنید:</p>
  <ul>
    <li><code>source</code> — همیشه <code>appon.store</code></li>
    <li><code>eventName</code> — مثلاً <code>Order.Shipped</code></li>
    <li><code>appId</code> / <code>appUserId</code> / <code>orderId</code></li>
    <li><code>invoiceId</code> — فاکتور پرداخت</li>
    <li><code>data.status</code> — عدد وضعیت سفارش</li>
    <li><code>data.trackingCode</code> / <code>data.trackingUrl</code></li>
    <li><code>occurredAt</code> — زمان رویداد</li>
  </ul>
  <p>رویدادهای سفارش: <code>Cart.CheckedOut</code>، <code>Order.Paid</code>، <code>Order.PaymentFailed</code>، <code>Order.Processing</code>، <code>Order.Packed</code>، <code>Order.Shipped</code>، <code>Order.Delivered</code>، <code>Order.Cancelled</code>، <code>Order.Returned</code>، <code>Order.Refunded</code>.</p>
  <p>سایر: <code>Stock.Low</code>، <code>Catalog.ProductSaved</code>، <code>Review.Created</code>، <code>Vendor.Submitted</code>، <code>Vendor.Approved</code>، <code>Vendor.PayoutRequested</code>، <code>Vendor.PayoutPaid</code>.</p>

  <h3>قیمت ارسال از فرآیندساز</h3>
  <p>
    وقتی کاربر سبد را می‌بیند، فروشگاه از فرآیند می‌پرسد هزینه ارسال چند ریال است.
    آخر فرآیند را روی <strong>برگرداندن پاسخ</strong> بگذارید و این خروجی را برگردانید.
  </p>
  <p>فرض کنید کد روش ارسال در پنل <code>tapin</code> است. خروجی درست این است:</p>
<pre>{
  "ok": true,
  "quotes": [
    { "code": "tapin", "price": 85000 }
  ]
}</pre>
  <p>یعنی: بله، جواب آماده است و هزینه ارسال ۸۵۰۰۰ ریال است. کلمه <code>tapin</code> باید همان کد روش در پنل باشد.</p>
  <p>اگر فقط یک روش دارید، این هم کافی است:</p>
<pre>{
  "ok": true,
  "price": 85000
}</pre>
  <p>
    فروشگاه همراه این درخواست، آدرس مشتری (استان، شهر، کدپستی)، وزن بسته و مبلغ کالاها را هم می‌فرستد تا بتوانید از تاپین یا سرویس دیگری قیمت بگیرید.
    آدرس فرآیند را در تب فرآیندهای فروشگاه روی <code>checkout.shippingQuote</code> ذخیره کنید.
  </p>

  <h3>نمونه اطلاعات (برای کاربران پیشرفته)</h3>
<pre>{
  "source": "appon.store",
  "schemaVersion": 1,
  "eventName": "Order.Shipped",
  "appId": 123,
  "appUserId": 456,
  "orderId": 789,
  "data": { },
  "occurredAt": "2026-08-16T10:00:00.000Z"
}</pre>
  <p>
    در فرآیندساز می‌توانید از قطعهٔ <strong>فروشگاه AppOn</strong> برای خواندن سفارش، تغییر وضعیت، حرکت موجودی، فهرست فروشندگان یا رسیدگی به تسویه استفاده کنید.
    این قطعه Connection نمی‌خواهد؛ اپ از ورود پنل مشخص می‌شود.
  </p>
</section>

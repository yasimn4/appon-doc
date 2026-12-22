<?php
/**
 * Page registry for appon-doc.
 *
 * To add a page:
 *  1. Put the PHP content in pages/{section}/your-file.php
 *  2. Add a slug here in $DOC_PAGES
 *  3. Add that slug under the matching group in $DOC_NAV
 *
 * URLs stay stable: index.php?page=slug
 */

$DOC_PAGES = [
    'intro' => [
        'file'  => 'pages/start/intro.php',
        'title' => 'معرفی اپان',
        'group' => 'start',
    ],
    'menumaker' => [
        'file'  => 'pages/start/menumaker.php',
        'title' => 'راهنمای منوساز',
        'group' => 'start',
    ],
    'tiles' => [
        'file'  => 'pages/tiles/index.php',
        'title' => 'مدیریت محتوا (تایل‌ها)',
        'group' => 'tiles',
    ],
    'tiles-webview-links' => [
        'file'  => 'pages/tiles/webview-links.php',
        'title' => 'لینک‌های تعاملی وب‌ویو',
        'group' => 'tiles',
    ],
    'tiles-ref' => [
        'file'  => 'pages/tiles/ref-parameters.php',
        'title' => 'پارامترهای پویا (ref_)',
        'group' => 'tiles',
    ],
    'popups-guide' => [
        'file'  => 'pages/popups/guide.php',
        'title' => 'شروع و ساخت پاپ‌آپ',
        'group' => 'popups',
    ],
    'popups-settings' => [
        'file'  => 'pages/popups/settings.php',
        'title' => 'تنظیمات و سناریوهای نمایش',
        'group' => 'popups',
    ],
    'popups-publish' => [
        'file'  => 'pages/popups/publish.php',
        'title' => 'انتشار، گزارش و رفع اشکال',
        'group' => 'popups',
    ],
    'create-form' => [
        'file'  => 'pages/forms/guide.php',
        'title' => 'شروع کار با فرم‌ساز',
        'group' => 'forms',
    ],
    'form-settings' => [
        'file'  => 'pages/forms/settings.php',
        'title' => 'تنظیمات کل فرم',
        'group' => 'forms',
    ],
    'form-fields' => [
        'file'  => 'pages/forms/fields.php',
        'title' => 'انواع فیلد',
        'group' => 'forms',
    ],
    'form-rules' => [
        'file'  => 'pages/forms/rules.php',
        'title' => 'اعتبارسنجی، شرط و فرمول',
        'group' => 'forms',
    ],
    'form-structure' => [
        'file'  => 'pages/forms/structure.php',
        'title' => 'چندصفحه‌ای و تکرارشونده',
        'group' => 'forms',
    ],
    'form-specialty' => [
        'file'  => 'pages/forms/specialty.php',
        'title' => 'موقعیت، نقشه، صدا و امضا',
        'group' => 'forms',
    ],
    'form-publish' => [
        'file'  => 'pages/forms/publish.php',
        'title' => 'نمایش در اپ و پاسخ‌ها',
        'group' => 'forms',
    ],
    'form-events' => [
        'file'  => 'pages/forms/events.php',
        'title' => 'رویدادها و فرآیندساز',
        'group' => 'forms',
    ],
    'form-examples' => [
        'file'  => 'pages/forms/examples.php',
        'title' => 'نمونه‌های آماده فرم',
        'group' => 'forms',
    ],
    'form-api' => [
        'file'  => 'pages/forms/api.php',
        'title' => 'API فرم (برنامه‌نویس)',
        'group' => 'forms',
    ],
    'keywords' => [
        'file'  => 'pages/forms/keywords.php',
        'title' => 'کلمات کلیدی آدرس',
        'group' => 'forms',
    ],
    'lms-guide' => [
        'file'  => 'pages/lms/guide.php',
        'title' => 'راهنمای آموزش',
        'group' => 'lms',
    ],
    'lms-webhooks' => [
        'file'  => 'pages/lms/webhooks.php',
        'title' => 'وب‌هوک آموزش',
        'group' => 'lms',
    ],
    'challenges-guide' => [
        'file'  => 'pages/challenges/guide.php',
        'title' => 'شروع کار با چالش',
        'group' => 'challenges',
    ],
    'challenges-commitments' => [
        'file'  => 'pages/challenges/commitments.php',
        'title' => 'تعهد و محاسبه پیشرفت',
        'group' => 'challenges',
    ],
    'challenges-examples' => [
        'file'  => 'pages/challenges/examples.php',
        'title' => 'مثال‌های آماده چالش',
        'group' => 'challenges',
    ],
    'challenges-management' => [
        'file'  => 'pages/challenges/management.php',
        'title' => 'انتشار و مدیریت چالش',
        'group' => 'challenges',
    ],
    'store-guide' => [
        'file'  => 'pages/store/guide.php',
        'title' => 'راهنمای فروشگاه',
        'group' => 'store',
    ],
    'store-stock' => [
        'file'  => 'pages/store/stock.php',
        'title' => 'موجودی انبار',
        'group' => 'store',
    ],
    'store-checkout' => [
        'file'  => 'pages/store/checkout.php',
        'title' => 'سبد و پرداخت',
        'group' => 'store',
    ],
    'store-shipping' => [
        'file'  => 'pages/store/shipping.php',
        'title' => 'ارسال و سفارش',
        'group' => 'store',
    ],
    'store-vendors' => [
        'file'  => 'pages/store/vendors.php',
        'title' => 'فروشندگان',
        'group' => 'store',
    ],
    'store-returns' => [
        'file'  => 'pages/store/returns.php',
        'title' => 'مرجوعی و بازپرداخت',
        'group' => 'store',
    ],
    'store-reviews' => [
        'file'  => 'pages/store/reviews.php',
        'title' => 'نظر و جستجوی کالا',
        'group' => 'store',
    ],
    'store-notifications' => [
        'file'  => 'pages/store/notifications.php',
        'title' => 'اعلان سفارش',
        'group' => 'store',
    ],
    'store-webhooks' => [
        'file'  => 'pages/automations/store-webhooks.php',
        'title' => 'وب‌هوک فروشگاه',
        'group' => 'automations',
    ],
    'commerce-guide' => [
        'file'  => 'pages/commerce/guide.php',
        'title' => 'پرداخت، اشتراک و خرید محتوا',
        'group' => 'commerce',
    ],
    'commerce-plans' => [
        'file'  => 'pages/commerce/plans.php',
        'title' => 'طرح طلایی و نقره‌ای',
        'group' => 'commerce',
    ],
    'commerce-reports' => [
        'file'  => 'pages/commerce/reports.php',
        'title' => 'گزارش مالی اشتراک',
        'group' => 'commerce',
    ],
    'ticketing' => [
        'file'  => 'pages/ticketing/guide.php',
        'title' => 'پشتیبانی و تیکتینگ',
        'group' => 'ticketing',
    ],
    'users' => [
        'file'  => 'pages/users/guide.php',
        'title' => 'کاربران و دسترسی‌ها',
        'group' => 'users',
    ],
    'profile-api' => [
        'file'  => 'pages/users/profile-api.php',
        'title' => 'API پروفایل کاربران',
        'group' => 'users',
    ],
    'settings' => [
        'file'  => 'pages/settings/guide.php',
        'title' => 'تنظیمات اپلیکیشن',
        'group' => 'settings',
    ],
    'automations' => [
        'file'  => 'pages/automations/guide.php',
        'title' => 'معرفی و اتصال فرم',
        'group' => 'automations',
    ],
    'commerce-webhooks' => [
        'file'  => 'pages/automations/commerce-webhooks.php',
        'title' => 'وب‌هوک خرید و امتیاز',
        'group' => 'automations',
    ],
    'module-webhooks' => [
        'file'  => 'pages/automations/module-webhooks.php',
        'title' => 'وب‌هوک کاربر و تقویم',
        'group' => 'automations',
    ],
];

$DOC_NAV = [
    [
        'id'       => 'start',
        'label'    => 'شروع کار',
        'children' => ['intro', 'menumaker'],
    ],
    [
        'id'       => 'tiles',
        'label'    => 'مدیریت محتوا (تایل‌ها)',
        'children' => ['tiles', 'tiles-ref', 'tiles-webview-links'],
    ],
    [
        'id'       => 'popups',
        'label'    => 'پاپ‌آپ‌ها (تبلیغات و اطلاع‌رسانی)',
        'children' => ['popups-guide', 'popups-settings', 'popups-publish'],
    ],
    [
        'id'       => 'forms',
        'label'    => 'فرم‌ساز',
        'children' => [
            'create-form',
            'form-settings',
            'form-fields',
            'form-rules',
            'form-structure',
            'form-specialty',
            'form-publish',
            'form-events',
            'form-examples',
            'form-api',
            'keywords',
        ],
    ],
    [
        'id'       => 'lms',
        'label'    => 'آموزش (LMS)',
        'children' => ['lms-guide', 'lms-webhooks'],
    ],
    [
        'id'       => 'challenges',
        'label'    => 'مدیریت چالش‌ها',
        'children' => ['challenges-guide', 'challenges-commitments', 'challenges-examples', 'challenges-management'],
    ],
    [
        'id'       => 'store',
        'label'    => 'فروشگاه',
        'children' => ['store-guide', 'store-stock', 'store-checkout', 'store-shipping', 'store-vendors', 'store-returns', 'store-reviews', 'store-notifications'],
    ],
    [
        'id'       => 'commerce',
        'label'    => 'پرداخت و اشتراک',
        'children' => ['commerce-guide', 'commerce-plans', 'commerce-reports'],
    ],
    [
        'id'    => 'ticketing',
        'label' => 'پشتیبانی و تیکتینگ',
        'page'  => 'ticketing',
    ],
    [
        'id'       => 'users',
        'label'    => 'کاربران و دسترسی‌ها',
        'children' => ['users', 'profile-api'],
    ],
    [
        'id'    => 'settings',
        'label' => 'تنظیمات اپلیکیشن',
        'page'  => 'settings',
    ],
    [
        'id'       => 'automations',
        'label'    => 'اتوماسیون (فرآیندساز)',
        'children' => ['automations', 'commerce-webhooks', 'module-webhooks', 'store-webhooks'],
    ],
];

function doc_url($slug, $hash = '')
{
    $url = 'index.php?page=' . urlencode($slug);
    if ($hash !== '') {
        $url .= '#' . ltrim($hash, '#');
    }
    return $url;
}

function doc_current_page()
{
    global $DOC_PAGES;
    $page = $_GET['page'] ?? 'intro';
    if (!isset($DOC_PAGES[$page])) {
        return 'intro';
    }
    return $page;
}

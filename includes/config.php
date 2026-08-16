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
    'create-form' => [
        'file'  => 'pages/forms/guide.php',
        'title' => 'راهنمای ساخت فرم',
        'group' => 'forms',
    ],
    'keywords' => [
        'file'  => 'pages/forms/keywords.php',
        'title' => 'کلمات کلیدی',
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
    'store-guide' => [
        'file'  => 'pages/store/guide.php',
        'title' => 'راهنمای فروشگاه',
        'group' => 'store',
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
        'id'    => 'tiles',
        'label' => 'مدیریت محتوا (تایل‌ها)',
        'page'  => 'tiles',
    ],
    [
        'id'       => 'forms',
        'label'    => 'فرم‌ساز',
        'children' => ['create-form', 'keywords'],
    ],
    [
        'id'       => 'lms',
        'label'    => 'آموزش (LMS)',
        'children' => ['lms-guide', 'lms-webhooks'],
    ],
    [
        'id'       => 'store',
        'label'    => 'فروشگاه',
        'children' => ['store-guide'],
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
        'id'    => 'users',
        'label' => 'کاربران و دسترسی‌ها',
        'page'  => 'users',
    ],
    [
        'id'    => 'settings',
        'label' => 'تنظیمات اپلیکیشن',
        'page'  => 'settings',
    ],
    [
        'id'       => 'automations',
        'label'    => 'اتوماسیون (فرآیندساز)',
        'children' => ['automations', 'commerce-webhooks', 'module-webhooks'],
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

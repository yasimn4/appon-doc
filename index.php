<?php
require __DIR__ . '/includes/config.php';

$page = doc_current_page();
$pageFile = $DOC_PAGES[$page]['file'];
$notFound = isset($_GET['page']) && !isset($DOC_PAGES[$_GET['page']]);

require __DIR__ . '/includes/header.php';

if ($notFound) {
    echo '<section><h2>صفحه مورد نظر یافت نشد.</h2><p>از فهرست کناری یک بخش را انتخاب کنید.</p></section>';
} else {
    require __DIR__ . '/' . $pageFile;
}

require __DIR__ . '/includes/footer.php';

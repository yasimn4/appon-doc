<?php
include 'header.php';

$page = $_GET['page'] ?? 'intro';
$allowed_pages = ['intro', 'create-form', 'theme-builder', 'user-management', 'keywords'];

if (in_array($page, $allowed_pages)) {
    include $page . '.php';
} else {
    echo "<h2>صفحه مورد نظر یافت نشد.</h2>";
}

include 'footer.php';

<?php
if (!isset($DOC_PAGES)) {
    require __DIR__ . '/config.php';
}
$currentPage = doc_current_page();
$pageTitle = $DOC_PAGES[$currentPage]['title'] ?? 'کتابچه راهنمای سامانه اپان';
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | راهنمای اپان</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <button class="nav-toggle" type="button" aria-label="باز کردن منو" aria-expanded="false" aria-controls="sidebar">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <a class="brand" href="<?php echo doc_url('intro'); ?>">
        <span class="brand-mark">اپان</span>
        <span class="brand-text">کتابچه راهنما</span>
    </a>
</header>
<div class="nav-backdrop" hidden></div>
<div class="layout">
<?php require __DIR__ . '/nav.php'; ?>
<main class="content" id="content">
    <p class="page-kicker"><?php echo htmlspecialchars($pageTitle); ?></p>

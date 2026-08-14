<?php
$currentPage = $currentPage ?? doc_current_page();
$currentGroup = $DOC_PAGES[$currentPage]['group'] ?? '';
?>
<nav class="sidebar" id="sidebar" aria-label="فهرست راهنما">
    <p class="nav-label">فهرست مطالب</p>
    <ul class="nav-list">
        <?php foreach ($DOC_NAV as $item): ?>
            <?php
            $hasChildren = !empty($item['children']);
            $isOpen = $hasChildren && ($item['id'] === $currentGroup);
            $isActiveGroup = $item['id'] === $currentGroup;
            ?>
            <?php if ($hasChildren): ?>
                <li class="nav-item has-children<?php echo $isOpen ? ' is-open' : ''; ?><?php echo $isActiveGroup ? ' is-current' : ''; ?>">
                    <button type="button" class="nav-toggle-group" aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>">
                        <span><?php echo htmlspecialchars($item['label']); ?></span>
                        <svg class="chevron" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z"/>
                        </svg>
                    </button>
                    <ul class="submenu">
                        <?php foreach ($item['children'] as $slug): ?>
                            <?php if (!isset($DOC_PAGES[$slug])) { continue; } ?>
                            <li>
                                <a href="<?php echo doc_url($slug); ?>"
                                   class="<?php echo $slug === $currentPage ? 'is-active' : ''; ?>">
                                    <?php echo htmlspecialchars($DOC_PAGES[$slug]['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php else: ?>
                <?php $slug = $item['page']; ?>
                <li class="nav-item">
                    <a href="<?php echo doc_url($slug); ?>"
                       class="nav-link<?php echo $slug === $currentPage ? ' is-active' : ''; ?>">
                        <?php echo htmlspecialchars($item['label']); ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</nav>

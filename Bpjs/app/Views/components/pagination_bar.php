<?php
/** @var array<string, int>|null $pagination */
if (empty($pagination) || !is_array($pagination)) {
    return;
}

$currentPage = (int) ($pagination['current_page'] ?? 1);
$totalPages  = (int) ($pagination['total_pages'] ?? 1);
$totalItems  = (int) ($pagination['total_items'] ?? 0);
$from        = (int) ($pagination['from'] ?? 0);
$to          = (int) ($pagination['to'] ?? 0);

if ($totalItems === 0) {
    return;
}

$queryParams = is_array($_GET ?? null) ? $_GET : [];
unset($queryParams['page']);

$pageUrl = static function (int $page) use ($queryParams): string {
    $params         = $queryParams;
    $params['page'] = $page;
    return current_url() . '?' . http_build_query($params);
};

$start = max(1, $currentPage - 2);
$end   = min($totalPages, $currentPage + 2);
?>

<nav aria-label="Navigasi halaman data" class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted" style="font-size: 12.5px;">
        Menampilkan <strong><?= $from ?>–<?= $to ?></strong> dari <strong><?= number_format($totalItems) ?></strong> data
    </div>

    <?php if ($totalPages > 1): ?>
        <ul class="pagination pagination-sm mb-0 gap-1">
            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                <a class="page-link rounded-3"
                   href="<?= $currentPage > 1 ? esc($pageUrl($currentPage - 1)) : '#' ?>"
                   <?= $currentPage <= 1 ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                    &laquo; Sebelumnya
                </a>
            </li>

            <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                    <a class="page-link rounded-3"
                       href="<?= esc($pageUrl($p)) ?>"
                       <?= $p === $currentPage ? 'aria-current="page"' : '' ?>>
                        <?= $p ?>
                    </a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link rounded-3"
                   href="<?= $currentPage < $totalPages ? esc($pageUrl($currentPage + 1)) : '#' ?>"
                   <?= $currentPage >= $totalPages ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                    Berikutnya &raquo;
                </a>
            </li>
        </ul>
    <?php endif; ?>
</nav>
<section class="page-intro">
    <h1><?= t('Zoekresultaten', 'Search results') ?></h1>
</section>

<?php
$searchQuery = trim((string) ($_GET['q'] ?? ''));
$searchResults = [];
if ($searchQuery !== '') {
    $like = '%' . $searchQuery . '%';
    $searchResults = fetch_rows(
        $connection,
        "SELECT id, content_type, {$titleColumn} AS title, {$bodyColumn} AS body FROM gemeente_content WHERE status = 'published' AND ({$titleColumn} LIKE ? OR {$bodyColumn} LIKE ?) ORDER BY {$titleColumn}",
        'ss',
        [$like, $like]
    );
}
?>

<?php if ($searchQuery === ''): ?>
    <p><?= t('Vul een zoekterm in.', 'Enter a search term.') ?></p>
<?php elseif ($searchResults === []): ?>
    <p><?= t('Geen resultaten gevonden.', 'No results found.') ?></p>
<?php else: ?>
    <ul class="card-list">
        <?php foreach ($searchResults as $result): ?>
            <li>
                <article class="card">
                    <?php if ($result['content_type'] === 'service'): ?>
                        <h2><a href="<?= e(url_for('service', ['id' => (string) $result['id']])) ?>"><?= e((string) $result['title']) ?></a></h2>
                    <?php else: ?>
                        <h2><?= e((string) $result['title']) ?></h2>
                    <?php endif; ?>
                    <p><?= e(substr((string) $result['body'], 0, 250)) ?></p>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

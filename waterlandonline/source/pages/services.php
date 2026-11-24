<section class="page-intro">
    <h1><?= t('Diensten', 'Services') ?></h1>
    <form class="filter-form" method="get" action="<?= e(url_for('services')) ?>">
        <label for="topic"><?= t('Thema', 'Topic') ?></label>
        <input id="topic" name="topic" value="<?= e((string) ($_GET['topic'] ?? '')) ?>">
        <label for="audience"><?= t('Doelgroep', 'Audience') ?></label>
        <input id="audience" name="audience" value="<?= e((string) ($_GET['audience'] ?? '')) ?>">
        <div class="form-actions">
            <button type="submit"><?= t('Filter toepassen', 'Apply filters') ?></button>
            <a href="<?= e(url_for('services')) ?>"><?= t('Filters wissen', 'Clear filters') ?></a>
        </div>
    </form>
</section>

<?php
$sql = "SELECT id, {$titleColumn} AS title, {$bodyColumn} AS body, {$topicColumn} AS topic, {$audienceColumn} AS audience, image_mime
        FROM gemeente_content WHERE content_type = 'service' AND status = 'published'";
$topicFilter = trim((string) ($_GET['topic'] ?? ''));
$audienceFilter = trim((string) ($_GET['audience'] ?? ''));
$filters = [];
if ($topicFilter !== '') {
    $sql .= " AND {$topicColumn} LIKE ?";
    $filters[] = '%' . $topicFilter . '%';
}
if ($audienceFilter !== '') {
    $sql .= " AND {$audienceColumn} LIKE ?";
    $filters[] = '%' . $audienceFilter . '%';
}
$sql .= " ORDER BY {$titleColumn}";
$statement = $connection->prepare($sql);
if ($filters !== []) {
    bind_values($statement, str_repeat('s', count($filters)), $filters);
}
$statement->execute();
$services = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
$statement->close();
?>

<?php if ($services === []): ?>
    <p><?= t('Geen diensten gevonden.', 'No services found.') ?></p>
<?php else: ?>
    <ul class="card-list">
        <?php foreach ($services as $item): ?>
            <li>
                <article class="card">
                    <h2><a href="<?= e(url_for('service', ['id' => (string) $item['id']])) ?>"><?= e((string) $item['title']) ?></a></h2>
                    <?php if ($item['image_mime']): ?>
                        <img class="card-image" src="<?= e(url_for('home', ['image' => 'content', 'id' => (string) $item['id']])) ?>" alt="<?= e((string) $item['title']) ?>">
                    <?php endif; ?>
                    <p><?= e((string) $item['body']) ?></p>
                    <?php if ($item['topic'] !== ''): ?><p><strong><?= t('Thema', 'Topic') ?>:</strong> <?= e((string) $item['topic']) ?></p><?php endif; ?>
                    <?php if ($item['audience'] !== ''): ?><p><strong><?= t('Doelgroep', 'Audience') ?>:</strong> <?= e((string) $item['audience']) ?></p><?php endif; ?>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

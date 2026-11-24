<?php
$type = ['news' => 'news', 'projects' => 'project', 'careers' => 'job'][$route];
$heading = [
    'news' => t('Nieuws en bekendmakingen', 'News and public notices'),
    'projects' => t('Projecten in de gemeente', 'Municipal projects'),
    'careers' => t('Werken bij de gemeente', 'Careers at the municipality'),
][$route];
$items = fetch_rows(
    $connection,
    "SELECT id, {$titleColumn} AS title, {$bodyColumn} AS body, {$topicColumn} AS topic, published_at, image_mime FROM gemeente_content WHERE content_type = ? AND status = 'published' ORDER BY published_at DESC, id DESC",
    's',
    [$type]
);
?>
<section class="page-intro">
    <h1><?= e($heading) ?></h1>
</section>

<?php if ($items === []): ?>
    <p><?= t('Er is nog geen inhoud gepubliceerd.', 'There is no published content yet.') ?></p>
<?php else: ?>
    <ul class="card-list">
        <?php foreach ($items as $item): ?>
            <li>
                <article class="card">
                    <?php if ($item['image_mime']): ?>
                        <img class="card-image" src="<?= e(url_for('home', ['image' => 'content', 'id' => (string) $item['id']])) ?>" alt="<?= e((string) $item['title']) ?>">
                    <?php endif; ?>
                    <?php if ($item['published_at']): ?><time datetime="<?= e((string) $item['published_at']) ?>"><?= e((string) $item['published_at']) ?></time><?php endif; ?>
                    <h2><?= e((string) $item['title']) ?></h2>
                    <p><?= nl2br(e((string) $item['body'])) ?></p>
                    <?php if ($route === 'projects' && $item['topic'] !== ''): ?><p><strong><?= t('Wijk', 'District') ?>:</strong> <?= e((string) $item['topic']) ?></p><?php endif; ?>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

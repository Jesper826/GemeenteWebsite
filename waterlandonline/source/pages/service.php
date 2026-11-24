<?php if (!$service): ?>
    <h1><?= t('Dienst niet gevonden', 'Service not found') ?></h1>
    <p><a href="<?= e(url_for('services')) ?>"><?= t('Bekijk alle diensten', 'Browse all services') ?></a></p>
<?php else: ?>
    <article class="content-article">
        <h1><?= e((string) $service['title']) ?></h1>
        <?php if ($service['image_mime']): ?>
            <img class="article-image" src="<?= e(url_for('home', ['image' => 'content', 'id' => (string) $service['id']])) ?>" alt="<?= e((string) $service['title']) ?>">
        <?php endif; ?>
        <p><?= nl2br(e((string) $service['body'])) ?></p>
        <?php if ($service['topic'] !== ''): ?><p><strong><?= t('Thema', 'Topic') ?>:</strong> <?= e((string) $service['topic']) ?></p><?php endif; ?>
        <?php if ($service['audience'] !== ''): ?><p><strong><?= t('Doelgroep', 'Audience') ?>:</strong> <?= e((string) $service['audience']) ?></p><?php endif; ?>
        <p><a class="button-link" href="<?= e(url_for('appointment')) ?>"><?= t('Maak een afspraak', 'Make an appointment') ?></a></p>
    </article>
<?php endif; ?>

<section class="page-intro">
    <h1><?= t('Welkom in Waterland', 'Welcome to Waterland') ?></h1>
    <p><?= t('Waarmee kunnen wij u helpen?', 'How can we help you?') ?></p>
    <form class="search-form" method="get" action="/">
        <input type="hidden" name="r" value="search">
        <input type="hidden" name="lang" value="<?= e($language) ?>">
        <label for="q"><?= t('Zoeken op de website', 'Search the website') ?></label>
        <div class="form-actions">
            <input id="q" name="q" type="search" value="" required>
            <button type="submit"><?= t('Zoeken', 'Search') ?></button>
        </div>
    </form>
</section>

<section class="content-section" aria-labelledby="popular-title">
    <h2 id="popular-title"><?= t('Veelgevraagde onderwerpen', 'Popular services') ?></h2>
    <ul class="card-list">
        <li><a href="<?= e(url_for('services')) ?>"><?= t('Paspoort of ID-kaart aanvragen', 'Apply for a passport or ID card') ?></a></li>
        <li><a href="<?= e(url_for('appointment')) ?>"><?= t('Afspraak maken', 'Make an appointment') ?></a></li>
        <li><a href="<?= e(url_for('report')) ?>"><?= t('Melding openbare ruimte doen', 'Report a public-space issue') ?></a></li>
        <li><a href="<?= e(url_for('services')) ?>"><?= t('Alle diensten bekijken', 'Browse all services') ?></a></li>
    </ul>
</section>

<section class="content-section" aria-labelledby="latest-news-title">
    <div class="section-heading">
        <h2 id="latest-news-title"><?= t('Laatste nieuws', 'Latest news') ?></h2>
        <a href="<?= e(url_for('news')) ?>"><?= t('Alle nieuwsberichten', 'All news') ?></a>
    </div>
    <?php
    $items = fetch_rows(
        $connection,
        "SELECT id, {$titleColumn} AS title, {$bodyColumn} AS body, published_at, image_mime FROM gemeente_content WHERE content_type = 'news' AND status = 'published' ORDER BY published_at DESC, id DESC LIMIT 3"
    );
    ?>
    <?php if ($items === []): ?>
        <p><?= t('Er zijn nog geen nieuwsberichten gepubliceerd.', 'There are no published news articles yet.') ?></p>
    <?php else: ?>
        <ul class="card-list">
            <?php foreach ($items as $item): ?>
                <li>
                    <article class="card">
                        <?php if ($item['image_mime']): ?>
                            <img class="card-image" src="<?= e(url_for('home', ['image' => 'content', 'id' => (string) $item['id']])) ?>" alt="<?= e((string) $item['title']) ?>">
                        <?php endif; ?>
                        <?php if ($item['published_at']): ?><time datetime="<?= e((string) $item['published_at']) ?>"><?= e((string) $item['published_at']) ?></time><?php endif; ?>
                        <h3><?= e((string) $item['title']) ?></h3>
                        <p><?= e((string) $item['body']) ?></p>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

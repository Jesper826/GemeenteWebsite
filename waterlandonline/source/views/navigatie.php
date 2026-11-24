<nav class="main-navigation" aria-label="<?= t('Hoofdnavigatie', 'Main navigation') ?>">
    <ul>
        <li><a href="<?= e(url_for('services')) ?>"><?= t('Diensten', 'Services') ?></a></li>
        <li><a href="<?= e(url_for('news')) ?>"><?= t('Nieuws', 'News') ?></a></li>
        <li><a href="<?= e(url_for('projects')) ?>"><?= t('Projecten', 'Projects') ?></a></li>
        <li><a href="<?= e(url_for('careers')) ?>"><?= t('Werken bij', 'Careers') ?></a></li>
        <li><a href="<?= e(url_for('contact')) ?>"><?= t('Contact', 'Contact') ?></a></li>
        <li><a href="<?= e(url_for('report')) ?>"><?= t('Melding doen', 'Report an issue') ?></a></li>
        <li><a href="<?= e(url_for('manage')) ?>"><?= t('Medewerkers', 'Staff') ?></a></li>
    </ul>
</nav>

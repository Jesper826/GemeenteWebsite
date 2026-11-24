</main>
<footer class="site-footer">
    <div class="container footer-content">
        <p><?= t('Gemeentehuis Waterland', 'Waterland Town Hall') ?> — <?= t('Telefoon', 'Phone') ?>: <a href="tel:+31299652929">0299 65 29 29</a></p>
        <nav aria-label="<?= t('Footernavigatie', 'Footer navigation') ?>">
            <a href="<?= e(url_for('contact')) ?>"><?= t('Contact', 'Contact') ?></a>
            <a href="<?= e(url_for('report')) ?>"><?= t('Melding doen', 'Report an issue') ?></a>
        </nav>
    </div>
</footer>
</body>
</html>

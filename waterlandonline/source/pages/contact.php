<section class="page-intro">
    <h1><?= t('Contact', 'Contact') ?></h1>
</section>

<?php
$contactItems = fetch_rows(
    $connection,
    "SELECT {$titleColumn} AS title, {$bodyColumn} AS body FROM gemeente_content WHERE content_type = 'contact' AND status = 'published' ORDER BY id"
);
?>

<?php if ($contactItems === []): ?>
    <section class="content-article">
        <h2><?= t('Gemeentehuis', 'Town hall') ?></h2>
        <p><?= t('Telefoon', 'Phone') ?>: <a href="tel:+31299652929">0299 65 29 29</a></p>
        <p><?= t('Maandag tot en met vrijdag, 09.00 - 17.00 uur.', 'Monday to Friday, 9:00 am to 5:00 pm.') ?></p>
        <h2><?= t('Privacy', 'Privacy') ?></h2>
        <p><?= t('Gegevens die u via formulieren verstrekt worden alleen gebruikt om uw aanvraag te behandelen.', 'Information submitted through forms is only used to handle your request.') ?></p>
        <h2><?= t('Toegankelijkheid', 'Accessibility') ?></h2>
        <p><?= t('Neem contact met ons op als u een toegankelijkheidsprobleem ervaart.', 'Contact us if you experience an accessibility issue.') ?></p>
    </section>
<?php else: ?>
    <?php foreach ($contactItems as $item): ?>
        <section class="content-article">
            <h2><?= e((string) $item['title']) ?></h2>
            <p><?= nl2br(e((string) $item['body'])) ?></p>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

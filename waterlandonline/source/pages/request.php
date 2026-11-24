<?php
$isAppointment = $route === 'appointment';
$publishedServices = $isAppointment
    ? fetch_rows($connection, "SELECT id, {$titleColumn} AS title FROM gemeente_content WHERE content_type = 'service' AND status = 'published' ORDER BY {$titleColumn}")
    : [];
?>
<section class="page-intro">
    <h1><?= $isAppointment ? t('Afspraak maken', 'Make an appointment') : t('Melding openbare ruimte', 'Report a public-space issue') ?></h1>
</section>

<?php if ($errors !== []): ?>
    <section class="error-message" role="alert" aria-labelledby="error-title">
        <h2 id="error-title"><?= t('Controleer uw gegevens', 'Please check your details') ?></h2>
        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    </section>
<?php endif; ?>

<form class="form-panel" method="post" action="<?= e(url_for($route)) ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <input type="hidden" name="action" value="submit_request">
    <input type="hidden" name="request_type" value="<?= $isAppointment ? 'appointment' : 'report' ?>">
    <label for="name"><?= t('Naam', 'Name') ?></label>
    <input id="name" name="name" maxlength="120" autocomplete="name" required>
    <label for="email"><?= t('E-mailadres', 'Email address') ?></label>
    <input id="email" name="email" type="email" maxlength="255" autocomplete="email" required>
    <?php if ($isAppointment): ?>
        <label for="service_id"><?= t('Dienst', 'Service') ?></label>
        <select id="service_id" name="service_id" required>
            <option value=""><?= t('Kies een dienst', 'Choose a service') ?></option>
            <?php foreach ($publishedServices as $serviceOption): ?>
                <option value="<?= e((string) $serviceOption['id']) ?>"><?= e((string) $serviceOption['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="preferred_date"><?= t('Gewenste datum', 'Preferred date') ?></label>
        <input id="preferred_date" name="preferred_date" type="date" min="<?= e((new DateTimeImmutable('today'))->format('Y-m-d')) ?>" required>
    <?php else: ?>
        <label for="location"><?= t('Locatie of adres', 'Location or address') ?></label>
        <input id="location" name="location" maxlength="255" required>
    <?php endif; ?>
    <label for="message"><?= t('Omschrijving', 'Description') ?></label>
    <textarea id="message" name="message" rows="6" minlength="10" maxlength="10000" required></textarea>
    <button type="submit"><?= $isAppointment ? t('Afspraak aanvragen', 'Request appointment') : t('Melding versturen', 'Submit report') ?></button>
</form>

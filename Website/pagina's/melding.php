<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$errors = [];
$success = false;
$values = ['naam' => '', 'email' => '', 'locatie' => '', 'melding' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
        $errors[] = 'Het formulier kon niet worden gecontroleerd. Probeer het opnieuw.';
    }
    foreach ($values as $key => $_) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if ($values['naam'] === '') $errors[] = 'Vul uw naam in.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Vul een geldig e-mailadres in.';
    if ($values['locatie'] === '') $errors[] = 'Vul de locatie in.';
    if (strlen($values['melding']) < 10) $errors[] = 'Beschrijf de melding in minimaal 10 tekens.';
    if ($errors === []) $success = true;
}

$pageTitle = 'Melding openbare ruimte - Gemeente Waterland';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="page-hero"><div class="section-inner"><p class="eyebrow dark">Burgerflow</p><h1>Melding openbare ruimte</h1></div></section>
  <section class="content-section"><div class="section-inner form-layout">
    <?php if ($success): ?>
      <div class="success-message" role="status"><h2>Melding ontvangen</h2><p>Bedankt voor uw melding. Uw aanvraag krijgt een behandelingsstatus in het CMS.</p></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="error-summary" role="alert"><h2>Controleer uw gegevens</h2><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form class="municipal-form" method="post" action="melding.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>" />
      <label for="naam">Naam</label><input id="naam" name="naam" value="<?= htmlspecialchars($values['naam']) ?>" autocomplete="name" required />
      <label for="email">E-mailadres</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($values['email']) ?>" autocomplete="email" required />
      <label for="locatie">Locatie of adres</label><input id="locatie" name="locatie" value="<?= htmlspecialchars($values['locatie']) ?>" required />
      <label for="melding">Beschrijving</label><textarea id="melding" name="melding" rows="6" required><?= htmlspecialchars($values['melding']) ?></textarea>
      <button class="primary-button" type="submit">Melding versturen</button>
    </form>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$errors = [];
$success = false;
$values = ['naam' => '', 'email' => '', 'dienst' => '', 'datum' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
        $errors[] = 'Het formulier kon niet worden gecontroleerd. Probeer het opnieuw.';
    }
    foreach ($values as $key => $_) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if ($values['naam'] === '') $errors[] = 'Vul uw naam in.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Vul een geldig e-mailadres in.';
    if ($values['dienst'] === '') $errors[] = 'Kies een dienst.';
    if ($values['datum'] === '') $errors[] = 'Kies een datum.';
    if ($errors === []) $success = true;
}

$pageTitle = 'Afspraak maken - Gemeente Waterland';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="page-hero"><div class="section-inner"><p class="eyebrow dark">Gemeentebalie</p><h1>Afspraak maken</h1></div></section>
  <section class="content-section"><div class="section-inner form-layout">
    <?php if ($success): ?><div class="success-message" role="status"><h2>Afspraakaanvraag ontvangen</h2><p>We nemen contact op om de afspraak te bevestigen.</p></div><?php endif; ?>
    <?php if ($errors): ?><div class="error-summary" role="alert"><h2>Controleer uw gegevens</h2><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="municipal-form" method="post" action="afspraak.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>" />
      <label for="naam">Naam</label><input id="naam" name="naam" value="<?= htmlspecialchars($values['naam']) ?>" autocomplete="name" required />
      <label for="email">E-mailadres</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($values['email']) ?>" autocomplete="email" required />
      <label for="dienst">Onderwerp</label>
      <select id="dienst" name="dienst" required><option value="">Kies een onderwerp</option><option <?= $values['dienst'] === 'Paspoort' ? 'selected' : '' ?>>Paspoort</option><option <?= $values['dienst'] === 'Verhuizen' ? 'selected' : '' ?>>Verhuizen</option><option <?= $values['dienst'] === 'Overig' ? 'selected' : '' ?>>Overig</option></select>
      <label for="datum">Gewenste datum</label><input id="datum" name="datum" type="date" value="<?= htmlspecialchars($values['datum']) ?>" required />
      <button class="primary-button" type="submit">Afspraak aanvragen</button>
    </form>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

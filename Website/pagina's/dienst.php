<?php
$slug = trim((string) ($_GET['slug'] ?? ''));
$titles = [
    'paspoort' => 'Paspoort of ID-kaart aanvragen',
    'verhuizen' => 'Verhuizen doorgeven',
];
$title = $titles[$slug] ?? 'Informatie over de dienst';
$pageTitle = $title . ' - Gemeente Waterland';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="section-inner">
      <p class="eyebrow dark">Dienstinformatie</p>
      <h1><?= htmlspecialchars($title) ?></h1>
    </div>
  </section>
  <section class="content-section">
    <div class="section-inner detail-layout">
      <article>
        <h2>Wat heeft u nodig?</h2>
        <p>Controleer welke documenten en gegevens u nodig heeft voordat u een afspraak maakt of het formulier invult.</p>
        <h2>Stappen</h2>
        <ol>
          <li>Lees de voorwaarden.</li>
          <li>Controleer uw gegevens.</li>
          <li>Dien uw aanvraag in of maak een afspraak.</li>
        </ol>
        <a class="primary-button" href="afspraak.php">Maak een afspraak</a>
      </article>
      <aside class="info-panel" aria-label="Gerelateerde acties">
        <h2>Regelen</h2>
        <a href="afspraak.php">Afspraak gemeentebalie</a>
        <a href="contact.php">Vragen stellen</a>
      </aside>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

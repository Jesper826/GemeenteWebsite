<?php
$pageTitle = 'Nieuws - Gemeente Waterland';
require __DIR__ . '/includes/header.php';
$items = [
    ['datum' => '20 november 2026', 'titel' => 'Nieuwe leefomgeving voor Noord-Holland'],
    ['datum' => '18 november 2026', 'titel' => 'De gemeenteraad behandelt het begrotingsplan'],
    ['datum' => '15 november 2026', 'titel' => 'Werk aan de weg: wat verandert er?'],
];
?>
<main id="main">
  <section class="page-hero"><div class="section-inner"><p class="eyebrow dark">Actueel</p><h1>Nieuws</h1></div></section>
  <section class="content-section"><div class="section-inner list-grid">
    <?php foreach ($items as $item): ?>
      <article class="list-card">
        <time><?= htmlspecialchars($item['datum']) ?></time>
        <h2><?= htmlspecialchars($item['titel']) ?></h2>
        <p>Lees meer over dit bericht en wat het voor inwoners betekent.</p>
        <a href="contact.php">Lees verder <span aria-hidden="true">&rarr;</span></a>
      </article>
    <?php endforeach; ?>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

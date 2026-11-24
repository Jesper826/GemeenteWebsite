<?php
$pageTitle = 'Diensten - Gemeente Waterland';
$activePage = 'diensten';
require __DIR__ . '/includes/header.php';

$diensten = [
    ['slug' => 'paspoort', 'titel' => 'Paspoort of ID-kaart', 'thema' => 'Burgerzaken', 'doelgroep' => 'Bewoners'],
    ['slug' => 'verhuizen', 'titel' => 'Verhuizen doorgeven', 'thema' => 'Wonen', 'doelgroep' => 'Bewoners'],
    ['slug' => 'melding', 'titel' => 'Melding openbare ruimte', 'thema' => 'Leefomgeving', 'doelgroep' => 'Bewoners'],
    ['slug' => 'vergunning', 'titel' => 'Een vergunning aanvragen', 'thema' => 'Vergunningen', 'doelgroep' => 'Bewoners'],
];
$filter = trim((string) ($_GET['thema'] ?? ''));
if ($filter !== '') {
    $diensten = array_values(array_filter($diensten, fn ($dienst) => $dienst['thema'] === $filter));
}
?>
<main id="main">
  <section class="page-hero">
    <div class="section-inner">
      <p class="eyebrow dark">Digitaal loket</p>
      <h1>Alle diensten</h1>
    </div>
  </section>
  <section class="content-section">
    <div class="section-inner">
      <form class="filter-bar" method="get" action="diensten.php">
        <label for="thema">Filter op thema</label>
        <select id="thema" name="thema">
          <option value="">Alle thema's</option>
          <?php foreach (['Burgerzaken', 'Wonen', 'Leefomgeving', 'Vergunningen'] as $thema): ?>
            <option <?= $filter === $thema ? 'selected' : '' ?>><?= htmlspecialchars($thema) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Filter toepassen</button>
      </form>
      <div class="list-grid">
        <?php foreach ($diensten as $dienst): ?>
          <article class="list-card">
            <p class="eyebrow dark"><?= htmlspecialchars($dienst['thema']) ?></p>
            <h2><?= htmlspecialchars($dienst['titel']) ?></h2>
            <p>Voor <?= htmlspecialchars(strtolower($dienst['doelgroep'])) ?>.</p>
            <a href="dienst.php?slug=<?= urlencode($dienst['slug']) ?>">Meer informatie <span aria-hidden="true">&rarr;</span></a>
          </article>
        <?php endforeach; ?>
        <?php if ($diensten === []): ?>
          <p>Geen diensten gevonden voor dit thema.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

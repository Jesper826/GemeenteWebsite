<?php
$pageTitle = 'Beheeromgeving - Gemeente Waterland';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="page-hero"><div class="section-inner"><p class="eyebrow dark">CMS</p><h1>Beheeromgeving</h1></div></section>
  <section class="content-section"><div class="section-inner cms-layout">
    <aside class="cms-nav" aria-label="CMS navigatie">
      <strong>Waterland CMS</strong>
      <a href="#overzicht">Overzicht</a>
      <a href="#nieuwsbeheer">Nieuws</a>
      <a href="#dienstenbeheer">Diensten</a>
      <a href="#aanvragen">Aanvragen</a>
    </aside>
    <div class="cms-content">
      <h2 id="overzicht">Inloggen voor medewerkers</h2>
      <form class="municipal-form cms-login" method="post" action="beheer.php">
        <label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="username" required />
        <label for="wachtwoord">Wachtwoord</label><input id="wachtwoord" name="wachtwoord" type="password" autocomplete="current-password" required />
        <button class="primary-button" type="submit">Inloggen</button>
      </form>
      <h2 id="aanvragen">Binnengekomen aanvragen</h2>
      <div class="table-wrap"><table><thead><tr><th>Type</th><th>Onderwerp</th><th>Status</th></tr></thead><tbody><tr><td>Melding</td><td>Afval naast container</td><td>Nieuw</td></tr><tr><td>Afspraak</td><td>Paspoort</td><td>In behandeling</td></tr></tbody></table></div>
    </div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

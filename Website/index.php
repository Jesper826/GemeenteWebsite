<?php
declare(strict_types=1);
$pageTitle = 'Gemeente Waterland';
$activePage = 'home';
require __DIR__ . '/includes/header.php';

$searchQuery = trim((string) ($_GET['q'] ?? ''));
$searchStatus = '';

if ($searchQuery !== '') {
    $searchStatus = 'U zocht op "' . htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') . '". Zoekresultaten worden later gekoppeld aan de database.';
}
?>
    <main id="main">
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero-inner">
          <div class="hero-content">
            <p class="eyebrow">Welkom in Waterland</p>
            <h1 id="hero-title">Waarmee kunnen wij u helpen?</h1>
            <form class="search" role="search" id="site-search" method="get" action="index.php">
              <label class="sr-only" for="search-input">Zoeken op website</label>
              <input id="search-input" name="q" type="search" placeholder="Bijvoorbeeld: paspoort" value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off" />
              <button type="submit">
                <span>Zoeken</span>
                <svg aria-hidden="true" viewBox="0 0 24 24">
                  <path d="m21 21-4.3-4.3m2.3-5.2a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
                </svg>
              </button>
            </form>
            <p class="search-status" id="search-status" aria-live="polite"><?= htmlspecialchars($searchStatus, ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
      </section>

      <section class="quick-section" id="onderwerpen" aria-labelledby="quick-title">
        <div class="section-inner">
          <h2 id="quick-title">Veelgevraagde onderwerpen</h2>
          <div class="quick-grid">
            <a class="quick-card" href="dienst.php?slug=paspoort">
              <span class="quick-card__icon" aria-hidden="true">01</span>
              <span>Paspoort of ID-kaart aanvragen</span>
              <span class="arrow" aria-hidden="true">&rarr;</span>
            </a>
            <a class="quick-card" href="melding.php">
              <span class="quick-card__icon" aria-hidden="true">02</span>
              <span>Melding openbare ruimte doen</span>
              <span class="arrow" aria-hidden="true">&rarr;</span>
            </a>
            <a class="quick-card" href="afspraak.php">
              <span class="quick-card__icon" aria-hidden="true">03</span>
              <span>Afspraak gemeentebalie maken</span>
              <span class="arrow" aria-hidden="true">&rarr;</span>
            </a>
            <a class="quick-card" href="dienst.php?slug=verhuizen">
              <span class="quick-card__icon" aria-hidden="true">04</span>
              <span>Verhuizen doorgeven</span>
              <span class="arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>
      </section>

      <section class="news-section" id="nieuws" aria-labelledby="news-title">
        <div class="section-inner">
          <div class="section-heading">
            <div>
              <p class="eyebrow dark">Actueel</p>
              <h2 id="news-title">Nieuws uit de gemeente</h2>
            </div>
            <a class="text-link" href="nieuws.php">Alle nieuwsberichten <span aria-hidden="true">&rarr;</span></a>
          </div>

          <div class="news-grid">
            <article class="news-card">
              <div class="news-card__image image-one" role="img" aria-label="Kanaal in Waterland"></div>
              <div class="news-card__body">
                <time datetime="2026-11-20">20 november 2026</time>
                <h3>Nieuwe leefomgeving voor Noord-Holland</h3>
                <p>Wat er verandert in uw wijk en wanneer u er meer over hoort.</p>
                <a href="nieuws.php" aria-label="Lees meer over Nieuwe leefomgeving voor Noord-Holland">Lees verder</a>
              </div>
            </article>
            <article class="news-card">
              <div class="news-card__image image-two" role="img" aria-label="Groen in een Park"></div>
              <div class="news-card__body">
                <time datetime="2026-11-18">18 november 2026</time>
                <h3>De gemeenteraad behandelt het begrotingsplan</h3>
                <p>Bekijk de documenten en geef uw reactie op de plannen.</p>
                <a href="nieuws.php" aria-label="Lees meer over het begrotingsplan">Lees verder</a>
              </div>
            </article>
            <article class="news-card">
              <div class="news-card__image image-three" role="img" aria-label="Dorpsstraat in Waterland"></div>
              <div class="news-card__body">
                <time datetime="2026-11-15">15 november 2026</time>
                <h3>Werk aan de weg: waar moet u rekening mee houden?</h3>
                <p>Een overzicht van lopende werkzaamheden in de gemeente.</p>
                <a href="nieuws.php" aria-label="Lees meer over werkzaamheden">Lees verder</a>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="services" aria-labelledby="services-title">
        <div class="section-inner services-inner">
          <div>
            <p class="eyebrow dark">Direct regelen</p>
            <h2 id="services-title">Ook digitaal</h2>
          </div>
          <div class="service-links">
            <a href="beheer.php"><strong>Mijn dossier</strong><span>Bekijk zaken en afspraken</span></a>
            <a href="melding.php"><strong>Melding doen</strong><span>Meld een probleem in de openbare ruimte</span></a>
            <a href="afspraak.php"><strong>Afspraak maken</strong><span>Plan uw bezoek aan de balie</span></a>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

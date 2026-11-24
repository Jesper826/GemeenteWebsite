<?php
$activePage = $activePage ?? '';
$pageTitle = $pageTitle ?? 'Gemeente Waterland';
?>
<!doctype html>
<html lang="nl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#006b63" />
    <meta name="description" content="Gemeente Waterland - diensten, nieuws, projecten en contact." />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip-link" href="#main">Naar hoofdinhoud</a>
    <header class="site-header">
      <div class="header-inner">
        <a class="brand" href="index.php" aria-label="Gemeente Waterland, naar de homepage">
          <span class="brand-mark" aria-hidden="true">
            <span class="brand-mark__top"></span>
            <span class="brand-mark__wave"></span>
          </span>
          <span class="brand-name">Gemeente<br /><strong>Waterland</strong></span>
        </a>
        <button class="menu-button" type="button" aria-expanded="false" aria-controls="main-navigation">
          <span class="menu-button__label">Menu</span>
          <span class="menu-button__icon" aria-hidden="true"></span>
        </button>
        <nav class="main-navigation" id="main-navigation" aria-label="Hoofdnavigatie">
          <a href="diensten.php">Diensten</a>
          <a href="nieuws.php">Nieuws</a>
          <a href="projecten.php">Projecten</a>
          <a href="werken.php">Werken bij</a>
          <a href="contact.php">Contact</a>
          <a class="login-link" href="beheer.php">Inloggen</a>
        </nav>
      </div>
    </header>

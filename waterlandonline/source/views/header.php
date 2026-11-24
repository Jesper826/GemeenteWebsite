<!doctype html>
<html lang="<?= e($language) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(t('Gemeente Waterland: diensten, nieuws, projecten en contact.', 'Municipality of Waterland: services, news, projects and contact.')) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main"><?= t('Ga naar hoofdinhoud', 'Skip to main content') ?></a>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="<?= e(url_for('home')) ?>"><?= t('Gemeente Waterland', 'Municipality of Waterland') ?></a>
        <?php include __DIR__ . '/navigatie.php'; ?>
        <nav class="language-switch" aria-label="<?= t('Taalkeuze', 'Language selection') ?>">
            <a href="<?= e($languageNlUrl) ?>" lang="nl" hreflang="nl">Nederlands</a>
            <a href="<?= e($languageEnUrl) ?>" lang="en" hreflang="en">English</a>
        </nav>
    </div>
</header>
<main class="container page-content" id="main">
    <?php if ($notice !== ''): ?>
        <p class="notice" role="status"><?= e($notice) ?></p>
    <?php endif; ?>

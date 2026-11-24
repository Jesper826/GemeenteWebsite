<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/actions.php';

/** @var mysqli $connection */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handle_post_action($connection, $language, $route, $csrfToken, $staff, $isFirstStaffSetup, $errors);
}

$titleColumn = 'title_' . $language;
$bodyColumn = 'body_' . $language;
$topicColumn = 'topic_' . $language;
$audienceColumn = 'audience_' . $language;
$service = null;
if ($route === 'service') {
    $serviceId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $service = $serviceId
        ? fetch_row(
            $connection,
            "SELECT id, {$titleColumn} AS title, {$bodyColumn} AS body, {$topicColumn} AS topic, {$audienceColumn} AS audience, image_mime FROM gemeente_content WHERE id = ? AND content_type = 'service' AND status = 'published'",
            'i',
            [$serviceId]
        )
        : null;
    if (!$service) {
        http_response_code(404);
    }
}

$pages = [
    'home' => ['home.php', 'Gemeente Waterland', 'Municipality of Waterland'],
    'services' => ['services.php', 'Diensten - Gemeente Waterland', 'Services - Municipality of Waterland'],
    'service' => [
        'service.php',
        'Dienst niet gevonden - Gemeente Waterland',
        'Service not found - Municipality of Waterland',
    ],
    'news' => ['content-list.php', 'Nieuws - Gemeente Waterland', 'News - Municipality of Waterland'],
    'projects' => ['content-list.php', 'Projecten - Gemeente Waterland', 'Projects - Municipality of Waterland'],
    'careers' => ['content-list.php', 'Werken bij - Gemeente Waterland', 'Careers - Municipality of Waterland'],
    'contact' => ['contact.php', 'Contact - Gemeente Waterland', 'Contact - Municipality of Waterland'],
    'report' => ['request.php', 'Melding openbare ruimte - Gemeente Waterland', 'Public-space report - Municipality of Waterland'],
    'appointment' => ['request.php', 'Afspraak maken - Gemeente Waterland', 'Make an appointment - Municipality of Waterland'],
    'search' => ['search.php', 'Zoekresultaten - Gemeente Waterland', 'Search results - Municipality of Waterland'],
    'manage' => ['manage.php', 'Beheeromgeving - Gemeente Waterland', 'Staff portal - Municipality of Waterland'],
];
$page = $pages[$route] ?? ['not-found.php', 'Pagina niet gevonden', 'Page not found'];
$pageTitle = $route === 'service' && $service
    ? (string) $service['title']
    : t($page[1], $page[2]);

$preservedParameters = $_GET;
unset($preservedParameters['r'], $preservedParameters['lang'], $preservedParameters['image']);
$languageNlUrl = url_for($route, array_merge($preservedParameters, ['lang' => 'nl']));
$languageEnUrl = url_for($route, array_merge($preservedParameters, ['lang' => 'en']));

$pageTemplate = $page[0];
if (!isset($pages[$route])) {
    http_response_code(404);
}

<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

$language = ($_GET['lang'] ?? 'nl') === 'en' ? 'en' : 'nl';
$requestedRoute = (string) ($_GET['r'] ?? trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/'));
$route = trim($requestedRoute, '/');
$route = $route === '' ? 'home' : $route;
$routeAliases = [
    'diensten' => 'services',
    'dienst' => 'service',
    'nieuws' => 'news',
    'projecten' => 'projects',
    'werken' => 'careers',
    'melding' => 'report',
    'afspraak' => 'appointment',
    'beheer' => 'manage',
];
$route = $routeAliases[$route] ?? $route;
$contentTypes = [
    'news' => ['nl' => 'Nieuwsbericht', 'en' => 'News article'],
    'service' => ['nl' => 'Dienst', 'en' => 'Service'],
    'project' => ['nl' => 'Project', 'en' => 'Project'],
    'job' => ['nl' => 'Vacature', 'en' => 'Job'],
    'contact' => ['nl' => 'Contactinformatie', 'en' => 'Contact information'],
];
$contentStatuses = ['draft', 'published'];
$requestStatuses = ['new', 'in_progress', 'completed'];
$csrfToken = $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$errors = [];
$notice = '';

if (isset($_SESSION['flash'])) {
    $flashMessages = [
        'request_saved' => t('Uw aanvraag is ontvangen.', 'Your request has been received.'),
        'content_saved' => t('De inhoud is opgeslagen.', 'Content has been saved.'),
        'content_deleted' => t('De inhoud is verwijderd.', 'Content has been deleted.'),
        'status_updated' => t('De aanvraagstatus is bijgewerkt.', 'The request status has been updated.'),
        'signed_in' => t('U bent ingelogd.', 'You are signed in.'),
    ];
    $notice = $flashMessages[$_SESSION['flash']] ?? '';
    unset($_SESSION['flash']);
}

if (($_GET['image'] ?? '') === 'content' && isset($_GET['id'])) {
    $imageId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$imageId) {
        http_response_code(404);
        exit;
    }
    $image = fetch_row(
        $connection,
        "SELECT image_data, image_mime FROM gemeente_content WHERE id = ? AND status = 'published' AND image_data IS NOT NULL",
        'i',
        [$imageId]
    );
    if (!$image || !in_array($image['image_mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: ' . $image['image_mime']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600');
    echo $image['image_data'];
    exit;
}

$staff = null;
if (isset($_SESSION['staff_id'])) {
    $staffId = filter_var($_SESSION['staff_id'], FILTER_VALIDATE_INT);
    if ($staffId) {
        $staff = fetch_row($connection, 'SELECT id, name, email, role FROM gemeente_staff WHERE id = ?', 'i', [$staffId]);
    }
    if ($staff === null) {
        unset($_SESSION['staff_id']);
    }
}
$staffCountRow = fetch_row($connection, 'SELECT COUNT(*) AS amount FROM gemeente_staff');
$isFirstStaffSetup = (int) ($staffCountRow['amount'] ?? 0) === 0;

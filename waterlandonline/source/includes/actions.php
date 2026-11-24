<?php
declare(strict_types=1);

function handle_post_action(
    mysqli $connection,
    string $language,
    string $route,
    string $csrfToken,
    ?array $staff,
    bool $isFirstStaffSetup,
    array &$errors
): void {
    global $contentTypes, $contentStatuses, $requestStatuses;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (!isset($_POST['csrf_token']) || !hash_equals($csrfToken, (string) $_POST['csrf_token'])) {
        $errors[] = t('Uw verzoek kon niet worden gecontroleerd. Vernieuw de pagina en probeer het opnieuw.', 'Your request could not be verified. Reload the page and try again.');
        return;
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'submit_request') {
        handle_public_request($connection, $language, $route, $errors);
    } elseif ($action === 'create_staff' && $route === 'manage' && $isFirstStaffSetup && $staff === null) {
        handle_staff_setup($connection, $language, $errors);
    } elseif ($action === 'login' && $route === 'manage' && $staff === null) {
        handle_staff_login($connection, $language, $errors);
    } elseif ($action === 'logout' && $route === 'manage' && $staff !== null) {
        $_SESSION = [];
        session_destroy();
        redirect_to('manage', ['lang' => $language]);
    } elseif ($action === 'save_content' && $route === 'manage' && $staff !== null) {
        handle_content_save($connection, $language, $errors);
    } elseif ($action === 'delete_content' && $route === 'manage' && $staff !== null) {
        handle_content_delete($connection, $language, $staff, $errors);
    } elseif ($action === 'request_status' && $route === 'manage' && $staff !== null) {
        handle_request_status($connection, $language, $staff, $errors);
    }
}

function handle_public_request(mysqli $connection, string $language, string $route, array &$errors): void
{
    $requestType = (string) ($_POST['request_type'] ?? '');
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $location = trim((string) ($_POST['location'] ?? ''));
    $preferredDate = trim((string) ($_POST['preferred_date'] ?? ''));
    $subject = '';

    if (!in_array($requestType, ['report', 'appointment'], true)) {
        $errors[] = t('Ongeldig aanvraagtype.', 'Invalid request type.');
    } elseif (($requestType === 'report' && $route !== 'report') || ($requestType === 'appointment' && $route !== 'appointment')) {
        $errors[] = t('Ongeldig aanvraagtype.', 'Invalid request type.');
    }
    if ($name === '' || strlen($name) > 120) {
        $errors[] = t('Vul uw naam in (maximaal 120 tekens).', 'Enter your name (up to 120 characters).');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
        $errors[] = t('Vul een geldig e-mailadres in.', 'Enter a valid email address.');
    }
    if (strlen($message) < 10 || strlen($message) > 10000) {
        $errors[] = t('De omschrijving moet tussen 10 en 10.000 tekens bevatten.', 'The description must be between 10 and 10,000 characters.');
    }

    if ($requestType === 'report') {
        if ($location === '' || strlen($location) > 255) {
            $errors[] = t('Vul een locatie in (maximaal 255 tekens).', 'Enter a location (up to 255 characters).');
        }
        $subject = $language === 'en' ? 'Public-space report' : 'Melding openbare ruimte';
        $preferredDate = '';
    } elseif ($requestType === 'appointment') {
        $serviceId = filter_var($_POST['service_id'] ?? null, FILTER_VALIDATE_INT);
        $service = $serviceId
            ? fetch_row($connection, "SELECT title_nl, title_en FROM gemeente_content WHERE id = ? AND content_type = 'service' AND status = 'published'", 'i', [$serviceId])
            : null;
        if (!$service) {
            $errors[] = t('Kies een geldige dienst.', 'Choose a valid service.');
        } else {
            $subject = (string) $service['title_' . $language];
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $preferredDate);
        if (!$date || $date->format('Y-m-d') !== $preferredDate || $date < new DateTimeImmutable('today')) {
            $errors[] = t('Kies een geldige datum die niet in het verleden ligt.', 'Choose a valid date that is not in the past.');
        }
        $location = '';
    }

    if ($errors !== []) {
        return;
    }

    $statement = $connection->prepare(
        'INSERT INTO gemeente_requests (request_type, name, email, subject, message, location, preferred_date) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $values = [$requestType, $name, $email, $subject, $message, $location ?: null, $preferredDate ?: null];
    bind_values($statement, 'sssssss', $values);
    $statement->execute();
    $statement->close();
    $_SESSION['flash'] = 'request_saved';
    redirect_to($route, ['lang' => $language]);
}

function handle_staff_setup(mysqli $connection, string $language, array &$errors): void
{
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || strlen($password) < 12) {
        $errors[] = t('Vul een naam, geldig e-mailadres en wachtwoord van minimaal 12 tekens in.', 'Enter a name, valid email address, and password of at least 12 characters.');
        return;
    }

    $lock = $connection->query("SELECT GET_LOCK('waterland_first_staff', 5)")->fetch_row()[0] ?? null;
    if ((int) $lock !== 1) {
        $errors[] = t('Het account kan nu niet worden aangemaakt. Probeer het opnieuw.', 'The account cannot be created right now. Please try again.');
        return;
    }

    $count = (int) $connection->query('SELECT COUNT(*) FROM gemeente_staff')->fetch_row()[0];
    if ($count !== 0) {
        $connection->query("SELECT RELEASE_LOCK('waterland_first_staff')");
        $errors[] = t('Er bestaat al een medewerkersaccount. Log in.', 'A staff account already exists. Please sign in.');
        return;
    }

    $statement = $connection->prepare('INSERT INTO gemeente_staff (name, email, password_hash, role) VALUES (?, ?, ?, \'admin\')');
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $statement->bind_param('sss', $name, $email, $hash);
    $statement->execute();
    $newStaffId = $connection->insert_id;
    $statement->close();
    $connection->query("SELECT RELEASE_LOCK('waterland_first_staff')");

    session_regenerate_id(true);
    $_SESSION['staff_id'] = $newStaffId;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['flash'] = 'signed_in';
    redirect_to('manage', ['lang' => $language]);
}

function handle_staff_login(mysqli $connection, string $language, array &$errors): void
{
    $email = trim((string) ($_POST['email'] ?? ''));
    $statement = $connection->prepare('SELECT id, password_hash FROM gemeente_staff WHERE email = ? LIMIT 1');
    $statement->bind_param('s', $email);
    $statement->execute();
    $account = $statement->get_result()->fetch_assoc();
    $statement->close();

    if (!$account || !password_verify((string) ($_POST['password'] ?? ''), $account['password_hash'])) {
        $errors[] = t('Het e-mailadres of wachtwoord is onjuist.', 'The email address or password is incorrect.');
        return;
    }

    session_regenerate_id(true);
    $_SESSION['staff_id'] = (int) $account['id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['flash'] = 'signed_in';
    redirect_to('manage', ['lang' => $language]);
}

function handle_content_save(mysqli $connection, string $language, array &$errors): void
{
    global $contentTypes, $contentStatuses;

    $contentType = (string) ($_POST['content_type'] ?? '');
    $titleNl = trim((string) ($_POST['title_nl'] ?? ''));
    $bodyNl = trim((string) ($_POST['body_nl'] ?? ''));
    $topicNl = trim((string) ($_POST['topic_nl'] ?? ''));
    $audienceNl = trim((string) ($_POST['audience_nl'] ?? ''));
    $titleEn = trim((string) ($_POST['title_en'] ?? ''));
    $bodyEn = trim((string) ($_POST['body_en'] ?? ''));
    $topicEn = trim((string) ($_POST['topic_en'] ?? ''));
    $audienceEn = trim((string) ($_POST['audience_en'] ?? ''));
    $status = (string) ($_POST['status'] ?? '');
    $publishedAt = trim((string) ($_POST['published_at'] ?? ''));

    if (!isset($contentTypes[$contentType])) {
        $errors[] = t('Kies een geldig inhoudstype.', 'Choose a valid content type.');
    }
    if ($titleNl === '' || $titleEn === '' || strlen($titleNl) > 255 || strlen($titleEn) > 255) {
        $errors[] = t('Vul een Nederlandse en Engelse titel in (maximaal 255 tekens).', 'Enter a Dutch and English title (up to 255 characters).');
    }
    if ($bodyNl === '' || $bodyEn === '' || strlen($bodyNl) > 50000 || strlen($bodyEn) > 50000) {
        $errors[] = t('Vul een Nederlandse en Engelse tekst in (maximaal 50.000 tekens).', 'Enter Dutch and English content (up to 50,000 characters).');
    }
    if (strlen($topicNl) > 120 || strlen($topicEn) > 120 || strlen($audienceNl) > 120 || strlen($audienceEn) > 120) {
        $errors[] = t('Thema en doelgroep mogen maximaal 120 tekens bevatten.', 'Topic and audience may contain up to 120 characters.');
    }
    if (!in_array($status, $contentStatuses, true)) {
        $errors[] = t('Kies een geldige publicatiestatus.', 'Choose a valid publication status.');
    }
    if ($publishedAt !== '') {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $publishedAt);
        if (!$date || $date->format('Y-m-d') !== $publishedAt) {
            $errors[] = t('Vul een geldige publicatiedatum in.', 'Enter a valid publication date.');
        }
    } else {
        $publishedAt = null;
    }

    $imageData = null;
    $imageMime = null;
    $imageChanged = false;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK || $_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = t('Kies een afbeelding kleiner dan 5 MB.', 'Choose an image smaller than 5 MB.');
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $detectedMime = $finfo->file($_FILES['image']['tmp_name']);
            if (!in_array($detectedMime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $errors[] = t('Alleen JPEG-, PNG- en WebP-afbeeldingen zijn toegestaan.', 'Only JPEG, PNG, and WebP images are allowed.');
            } else {
                $imageData = file_get_contents($_FILES['image']['tmp_name']);
                if ($imageData === false) {
                    $errors[] = t('De afbeelding kon niet worden gelezen.', 'The image could not be read.');
                } else {
                    $imageMime = $detectedMime;
                    $imageChanged = true;
                }
            }
        }
    } elseif (isset($_POST['remove_image'])) {
        $imageChanged = true;
    }

    if ($errors !== []) {
        return;
    }

    $contentId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $baseValues = [
        $contentType, $titleNl, $bodyNl, $topicNl, $audienceNl,
        $titleEn, $bodyEn, $topicEn, $audienceEn, $status, $publishedAt,
    ];
    if ($imageChanged) {
        $baseValues[] = $imageData;
        $baseValues[] = $imageMime;
    }

    if ($contentId) {
        $set = 'content_type = ?, title_nl = ?, body_nl = ?, topic_nl = ?, audience_nl = ?, title_en = ?, body_en = ?, topic_en = ?, audience_en = ?, status = ?, published_at = ?';
        if ($imageChanged) {
            $set .= ', image_data = ?, image_mime = ?';
        }
        $values = $baseValues;
        $values[] = $contentId;
        $statement = $connection->prepare("UPDATE gemeente_content SET {$set} WHERE id = ?");
        bind_values($statement, str_repeat('s', count($baseValues)) . 'i', $values);
    } elseif ((string) ($_POST['id'] ?? '') !== '') {
        $errors[] = t('Ongeldig inhoudsnummer.', 'Invalid content ID.');
        return;
    } else {
        if (!$imageChanged) {
            $baseValues[] = null;
            $baseValues[] = null;
        }
        $statement = $connection->prepare(
            'INSERT INTO gemeente_content (content_type, title_nl, body_nl, topic_nl, audience_nl, title_en, body_en, topic_en, audience_en, status, published_at, image_data, image_mime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        bind_values($statement, str_repeat('s', count($baseValues)), $baseValues);
    }

    $statement->execute();
    $statement->close();
    $_SESSION['flash'] = 'content_saved';
    redirect_to('manage', ['lang' => $language]);
}

function handle_content_delete(mysqli $connection, string $language, array $staff, array &$errors): void
{
    $contentId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($staff['role'] !== 'admin') {
        $errors[] = t('Alleen beheerders mogen inhoud verwijderen.', 'Only administrators may delete content.');
        return;
    }
    if (!$contentId) {
        $errors[] = t('Ongeldig inhoudsnummer.', 'Invalid content ID.');
        return;
    }

    $statement = $connection->prepare('DELETE FROM gemeente_content WHERE id = ?');
    $statement->bind_param('i', $contentId);
    $statement->execute();
    $statement->close();
    $_SESSION['flash'] = 'content_deleted';
    redirect_to('manage', ['lang' => $language]);
}

function handle_request_status(mysqli $connection, string $language, array $staff, array &$errors): void
{
    global $requestStatuses;

    $requestId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $status = (string) ($_POST['status'] ?? '');
    if ($staff['role'] !== 'admin') {
        $errors[] = t('Alleen beheerders mogen aanvraagstatussen wijzigen.', 'Only administrators may change request statuses.');
        return;
    }
    if (!$requestId || !in_array($status, $requestStatuses, true)) {
        $errors[] = t('Ongeldige aanvraagstatus.', 'Invalid request status.');
        return;
    }

    $statement = $connection->prepare('UPDATE gemeente_requests SET status = ? WHERE id = ?');
    $statement->bind_param('si', $status, $requestId);
    $statement->execute();
    $statement->close();
    $_SESSION['flash'] = 'status_updated';
    redirect_to('manage', ['lang' => $language]);
}

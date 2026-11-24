<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function t(string $dutch, string $english): string
{
    global $language;
    return $language === 'en' ? $english : $dutch;
}

function url_for(string $page, array $parameters = []): string
{
    global $language;
    $targetLanguage = ($parameters['lang'] ?? $language) === 'en' ? 'en' : 'nl';
    $localizedPaths = [
        'services' => ['nl' => 'diensten', 'en' => 'services'],
        'service' => ['nl' => 'dienst', 'en' => 'service'],
        'news' => ['nl' => 'nieuws', 'en' => 'news'],
        'projects' => ['nl' => 'projecten', 'en' => 'projects'],
        'careers' => ['nl' => 'werken', 'en' => 'careers'],
        'report' => ['nl' => 'melding', 'en' => 'report'],
        'appointment' => ['nl' => 'afspraak', 'en' => 'appointment'],
        'manage' => ['nl' => 'beheer', 'en' => 'manage'],
    ];
    $pagePath = $localizedPaths[$page][$targetLanguage] ?? $page;
    $path = $page === 'home' ? '/' : '/' . $pagePath;
    $query = array_merge(['lang' => $language], $parameters);
    return $path . '?' . http_build_query($query);
}

function bind_values(mysqli_stmt $statement, string $types, array &$values): void
{
    if ($values === []) {
        return;
    }

    $references = [];
    foreach ($values as $index => &$value) {
        $references[$index] = &$value;
    }
    $statement->bind_param($types, ...$references);
}

function fetch_rows(mysqli $connection, string $sql, string $types = '', array $values = []): array
{
    $statement = $connection->prepare($sql);
    if ($types !== '') {
        bind_values($statement, $types, $values);
    }
    $statement->execute();
    $rows = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    $statement->close();
    return $rows;
}

function fetch_row(mysqli $connection, string $sql, string $types = '', array $values = []): ?array
{
    $rows = fetch_rows($connection, $sql, $types, $values);
    return $rows[0] ?? null;
}

function redirect_to(string $page, array $parameters = []): void
{
    header('Location: ' . url_for($page, $parameters), true, 303);
    exit;
}

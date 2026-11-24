<section class="page-intro">
    <h1><?= t('Beheeromgeving', 'Staff portal') ?></h1>
</section>

<?php if ($errors !== []): ?>
    <section class="error-message" role="alert" aria-labelledby="error-title">
        <h2 id="error-title"><?= t('Controleer de volgende gegevens', 'Please check the following details') ?></h2>
        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    </section>
<?php endif; ?>

<?php if ($staff === null): ?>
    <?php if ($isFirstStaffSetup): ?>
        <section class="form-panel">
            <h2><?= t('Eerste beheerder aanmaken', 'Create the first administrator') ?></h2>
            <p><?= t('Dit formulier is alleen beschikbaar totdat het eerste medewerkersaccount bestaat.', 'This form is only available until the first staff account has been created.') ?></p>
            <form method="post" action="<?= e(url_for('manage')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="create_staff">
                <label for="staff-name"><?= t('Naam', 'Name') ?></label>
                <input id="staff-name" name="name" maxlength="120" required>
                <label for="staff-email"><?= t('E-mailadres', 'Email address') ?></label>
                <input id="staff-email" name="email" type="email" maxlength="255" required>
                <label for="staff-password"><?= t('Wachtwoord (minimaal 12 tekens)', 'Password (at least 12 characters)') ?></label>
                <input id="staff-password" name="password" type="password" minlength="12" autocomplete="new-password" required>
                <button type="submit"><?= t('Beheerder aanmaken', 'Create administrator') ?></button>
            </form>
        </section>
    <?php else: ?>
        <section class="form-panel">
            <h2><?= t('Inloggen voor medewerkers', 'Staff sign in') ?></h2>
            <form method="post" action="<?= e(url_for('manage')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="login">
                <label for="staff-email"><?= t('E-mailadres', 'Email address') ?></label>
                <input id="staff-email" name="email" type="email" autocomplete="username" required>
                <label for="staff-password"><?= t('Wachtwoord', 'Password') ?></label>
                <input id="staff-password" name="password" type="password" autocomplete="current-password" required>
                <button type="submit"><?= t('Inloggen', 'Sign in') ?></button>
            </form>
        </section>
    <?php endif; ?>
<?php else: ?>
    <?php
    $roleLabel = $staff['role'] === 'admin' ? t('beheerder', 'administrator') : t('redacteur', 'editor');
    $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
    $editItem = $editId ? fetch_row($connection, 'SELECT * FROM gemeente_content WHERE id = ?', 'i', [$editId]) : null;
    $manageItems = fetch_rows($connection, 'SELECT id, content_type, title_nl, status FROM gemeente_content ORDER BY updated_at DESC');
    ?>
    <section class="staff-summary">
        <p><?= t('Ingelogd als', 'Signed in as') ?> <?= e((string) $staff['name']) ?> (<?= e($roleLabel) ?>)</p>
        <form method="post" action="<?= e(url_for('manage')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="action" value="logout">
            <button class="button-secondary" type="submit"><?= t('Uitloggen', 'Sign out') ?></button>
        </form>
    </section>

    <section class="content-section" aria-labelledby="content-management-title">
        <h2 id="content-management-title"><?= t('Inhoud beheren', 'Manage content') ?></h2>
        <?php if ($manageItems === []): ?>
            <p><?= t('Er is nog geen inhoud aangemaakt.', 'No content has been added yet.') ?></p>
        <?php else: ?>
            <ul class="card-list">
                <?php foreach ($manageItems as $item): ?>
                    <?php $statusLabel = $item['status'] === 'published' ? t('Gepubliceerd', 'Published') : t('Concept', 'Draft'); ?>
                    <li>
                        <article class="card">
                            <h3><?= e($item['title_nl']) ?></h3>
                            <p><?= e(t($contentTypes[$item['content_type']]['nl'], $contentTypes[$item['content_type']]['en'])) ?> · <?= e($statusLabel) ?></p>
                            <a href="<?= e(url_for('manage', ['edit' => (string) $item['id']])) ?>"><?= t('Bewerken', 'Edit') ?></a>
                            <?php if ($staff['role'] === 'admin'): ?>
                                <form method="post" action="<?= e(url_for('manage')) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="action" value="delete_content">
                                    <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                                    <button class="button-danger" type="submit"><?= t('Verwijderen', 'Delete') ?></button>
                                </form>
                            <?php endif; ?>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="content-section" aria-labelledby="content-form-title">
        <h2 id="content-form-title"><?= $editItem ? t('Inhoud wijzigen', 'Edit content') : t('Inhoud toevoegen', 'Add content') ?></h2>
        <form class="form-panel" method="post" action="<?= e(url_for('manage')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="action" value="save_content">
            <input type="hidden" name="id" value="<?= e((string) ($editItem['id'] ?? '')) ?>">
            <label for="content-type"><?= t('Type', 'Type') ?></label>
            <select id="content-type" name="content_type" required>
                <?php foreach ($contentTypes as $type => $labels): ?>
                    <option value="<?= e($type) ?>" <?= ($editItem['content_type'] ?? 'news') === $type ? 'selected' : '' ?>><?= e(t($labels['nl'], $labels['en'])) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="title-nl"><?= t('Nederlandse titel', 'Dutch title') ?></label>
            <input id="title-nl" name="title_nl" maxlength="255" value="<?= e((string) ($editItem['title_nl'] ?? '')) ?>" required>
            <label for="body-nl"><?= t('Nederlandse inhoud', 'Dutch content') ?></label>
            <textarea id="body-nl" name="body_nl" rows="5" maxlength="50000" required><?= e((string) ($editItem['body_nl'] ?? '')) ?></textarea>
            <label for="topic-nl"><?= t('Nederlands thema of wijk', 'Dutch topic or district') ?></label>
            <input id="topic-nl" name="topic_nl" maxlength="120" value="<?= e((string) ($editItem['topic_nl'] ?? '')) ?>">
            <label for="audience-nl"><?= t('Nederlandse doelgroep', 'Dutch audience') ?></label>
            <input id="audience-nl" name="audience_nl" maxlength="120" value="<?= e((string) ($editItem['audience_nl'] ?? '')) ?>">
            <label for="title-en"><?= t('Engelse titel', 'English title') ?></label>
            <input id="title-en" name="title_en" maxlength="255" value="<?= e((string) ($editItem['title_en'] ?? '')) ?>" required>
            <label for="body-en"><?= t('Engelse inhoud', 'English content') ?></label>
            <textarea id="body-en" name="body_en" rows="5" maxlength="50000" required><?= e((string) ($editItem['body_en'] ?? '')) ?></textarea>
            <label for="topic-en"><?= t('Engels thema of wijk', 'English topic or district') ?></label>
            <input id="topic-en" name="topic_en" maxlength="120" value="<?= e((string) ($editItem['topic_en'] ?? '')) ?>">
            <label for="audience-en"><?= t('Engelse doelgroep', 'English audience') ?></label>
            <input id="audience-en" name="audience_en" maxlength="120" value="<?= e((string) ($editItem['audience_en'] ?? '')) ?>">
            <label for="published-at"><?= t('Publicatiedatum', 'Publication date') ?></label>
            <input id="published-at" name="published_at" type="date" value="<?= e((string) ($editItem['published_at'] ?? '')) ?>">
            <label for="content-status"><?= t('Status', 'Status') ?></label>
            <select id="content-status" name="status">
                <option value="draft" <?= ($editItem['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>><?= t('Concept', 'Draft') ?></option>
                <option value="published" <?= ($editItem['status'] ?? '') === 'published' ? 'selected' : '' ?>><?= t('Gepubliceerd', 'Published') ?></option>
            </select>
            <label for="content-image"><?= t('Afbeelding (JPEG, PNG of WebP; maximaal 5 MB)', 'Image (JPEG, PNG or WebP; 5 MB maximum)') ?></label>
            <input id="content-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($editItem['image_data'])): ?>
                <img class="form-image" src="<?= e(url_for('home', ['image' => 'content', 'id' => (string) $editItem['id']])) ?>" alt="<?= e((string) $editItem['title_nl']) ?>">
                <label class="checkbox-label"><input type="checkbox" name="remove_image" value="1"> <?= t('Afbeelding verwijderen', 'Remove image') ?></label>
            <?php endif; ?>
            <button type="submit"><?= t('Opslaan', 'Save') ?></button>
        </form>
    </section>

    <section class="content-section" aria-labelledby="requests-title">
        <h2 id="requests-title"><?= t('Inwonersaanvragen', 'Resident requests') ?></h2>
        <?php $requests = fetch_rows($connection, 'SELECT id, request_type, name, email, subject, message, location, preferred_date, status, created_at FROM gemeente_requests ORDER BY created_at DESC'); ?>
        <?php if ($requests === []): ?>
            <p><?= t('Er zijn nog geen aanvragen.', 'There are no requests yet.') ?></p>
        <?php else: ?>
            <ul class="card-list">
                <?php foreach ($requests as $request): ?>
                    <li>
                        <article class="card">
                            <h3><?= e($request['subject']) ?></h3>
                            <p><?= e($request['name']) ?> — <a href="mailto:<?= e($request['email']) ?>"><?= e($request['email']) ?></a></p>
                            <p><?= nl2br(e($request['message'])) ?></p>
                            <?php if ($request['location']): ?><p><strong><?= t('Locatie', 'Location') ?>:</strong> <?= e($request['location']) ?></p><?php endif; ?>
                            <?php if ($request['preferred_date']): ?><p><strong><?= t('Gewenste datum', 'Preferred date') ?>:</strong> <?= e($request['preferred_date']) ?></p><?php endif; ?>
                            <?php if ($staff['role'] === 'admin'): ?>
                                <form method="post" action="<?= e(url_for('manage')) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="action" value="request_status">
                                    <input type="hidden" name="id" value="<?= e((string) $request['id']) ?>">
                                    <label for="request-status-<?= e((string) $request['id']) ?>"><?= t('Status', 'Status') ?></label>
                                    <select id="request-status-<?= e((string) $request['id']) ?>" name="status">
                                        <?php foreach ($requestStatuses as $status): ?>
                                            <?php $statusLabels = ['new' => ['Nieuw', 'New'], 'in_progress' => ['In behandeling', 'In progress'], 'completed' => ['Afgerond', 'Completed']]; ?>
                                            <option value="<?= e($status) ?>" <?= $request['status'] === $status ? 'selected' : '' ?>><?= e(t($statusLabels[$status][0], $statusLabels[$status][1])) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit"><?= t('Status bijwerken', 'Update status') ?></button>
                                </form>
                            <?php endif; ?>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php endif; ?>
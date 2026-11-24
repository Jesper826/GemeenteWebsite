INSERT INTO gemeente_content (
    content_type, title_nl, body_nl, topic_nl, audience_nl,
    title_en, body_en, topic_en, audience_en, status
)
SELECT
    'service',
    'Paspoort of ID-kaart aanvragen',
    'Bekijk welke documenten u nodig heeft en maak een afspraak bij de gemeente.',
    'Burgerzaken',
    'Inwoners',
    'Apply for a passport or identity card',
    'Check which documents you need and make an appointment with the municipality.',
    'Civil affairs',
    'Residents',
    'published'
WHERE NOT EXISTS (
    SELECT 1 FROM gemeente_content
    WHERE content_type = 'service' AND title_nl = 'Paspoort of ID-kaart aanvragen'
);

INSERT INTO gemeente_content (
    content_type, title_nl, body_nl, topic_nl, audience_nl,
    title_en, body_en, topic_en, audience_en, status
)
SELECT
    'service',
    'Verhuizing doorgeven',
    'Geef uw verhuizing door aan de gemeente en bekijk welke gegevens u nodig heeft.',
    'Burgerzaken',
    'Inwoners',
    'Report a change of address',
    'Notify the municipality of your move and check which information you need.',
    'Civil affairs',
    'Residents',
    'published'
WHERE NOT EXISTS (
    SELECT 1 FROM gemeente_content
    WHERE content_type = 'service' AND title_nl = 'Verhuizing doorgeven'
);

INSERT INTO gemeente_content (
    content_type, title_nl, body_nl, topic_nl, audience_nl,
    title_en, body_en, topic_en, audience_en, status
)
SELECT
    'service',
    'Afspraak maken bij de gemeente',
    'Vraag online een afspraak aan voor een gemeentelijke dienst.',
    'Dienstverlening',
    'Inwoners',
    'Make an appointment with the municipality',
    'Request an appointment online for a municipal service.',
    'Municipal services',
    'Residents',
    'published'
WHERE NOT EXISTS (
    SELECT 1 FROM gemeente_content
    WHERE content_type = 'service' AND title_nl = 'Afspraak maken bij de gemeente'
);

<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload-functions.php';


// ========================================
// GET POST TEXT VALUE
// ========================================

function audio_post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? trim($_POST[$key])
        : $default;
}


// ========================================
// GET DEFAULT FORM DATA
// ========================================

function audio_defaults(): array
{
    return [
        'title'        => '',
        'artist'       => 'ChordLine',
        'album'        => '',
        'description'  => '',
        'release_date' => '',
        'duration'     => '',
        'sort_order'   => 0,
        'status'       => 1,
        'is_featured'  => 0,
        'audio_file'   => '',
        'cover_image'  => ''
    ];
}


// ========================================
// READ AUDIO FORM DATA
// ========================================

function audio_form_data(): array
{
    return [

        'title'        => audio_post('title'),

        'artist'       => audio_post('artist', 'ChordLine'),

        'album'        => audio_post('album'),

        'description'  => audio_post('description'),

        'release_date' => audio_post('release_date'),

        'duration'     => audio_post('duration'),

        'sort_order'   => audio_post('sort_order', '0'),

        'status'       => audio_post('status') === '1' ? 1 : 0,

        'is_featured'  => audio_post('is_featured') === '1' ? 1 : 0

    ];
}


// ========================================
// VALIDATE AUDIO FORM
// ========================================

function validate_audio_data(array $data): array
{
    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Song title is required.';
    }

    if (mb_strlen($data['title']) > 200) {
        $errors[] = 'Song title is too long.';
    }

    if (
        $data['artist'] === '' ||
        mb_strlen($data['artist']) > 150
    ) {
        $errors[] = 'Please enter a valid artist name.';
    }

    if (mb_strlen($data['album']) > 150) {
        $errors[] = 'Album name is too long.';
    }

    if (mb_strlen($data['description']) > 10000) {
        $errors[] = 'Description must not exceed 10000 characters.';
    }

    if ($data['release_date'] !== '') {

        $date = DateTime::createFromFormat(
            '!Y-m-d',
            $data['release_date']
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $data['release_date']
        ) {
            $errors[] = 'Invalid release date.';
        }
    }

    if (
        $data['duration'] !== '' &&
        filter_var(
            $data['duration'],
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 86400
                ]
            ]
        ) === false
    ) {
        $errors[] = 'Invalid audio duration.';
    }

    if (
        filter_var(
            $data['sort_order'],
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                    'max_range' => 999999
                ]
            ]
        ) === false
    ) {
        $errors[] = 'Invalid sort order.';
    }

    return $errors;
}


// ========================================
// GET SINGLE AUDIO TRACK
// ========================================

function get_audio_track(int $id): ?array
{
    $pdo = admin_db();

    $stmt = $pdo->prepare(

        "SELECT *
         FROM audio_tracks
         WHERE id = ?
         LIMIT 1"

    );

    $stmt->execute([$id]);

    $track = $stmt->fetch(PDO::FETCH_ASSOC);

    return $track ?: null;
}


// ========================================
// GET ALL AUDIO TRACKS
// ========================================

function get_audio_tracks(
    string $search = '',
    string $filter = ''
): array {

    $pdo = admin_db();

    $sql = "SELECT * FROM audio_tracks WHERE 1=1";

    $params = [];

    if ($search !== '') {

        $sql .= " AND (
            title LIKE ?
            OR artist LIKE ?
            OR album LIKE ?
        )";

        $keyword = '%' . $search . '%';

        $params = [
            $keyword,
            $keyword,
            $keyword
        ];
    }

    if ($filter === 'published') {

        $sql .= " AND status = 1";

    } elseif ($filter === 'draft') {

        $sql .= " AND status = 0";

    } elseif ($filter === 'featured') {

        $sql .= " AND is_featured = 1 AND status = 1";

    }

    $sql .= " ORDER BY sort_order ASC, id DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// ========================================
// AUDIO STATISTICS
// ========================================

function get_audio_statistics(): array
{
    $pdo = admin_db();

    $stmt = $pdo->query(

        "SELECT

            COUNT(*) AS total,

            COALESCE(SUM(status = 1), 0) AS published,

            COALESCE(SUM(status = 0), 0) AS drafts,

            COALESCE(
                SUM(is_featured = 1 AND status = 1),
                0
            ) AS featured

         FROM audio_tracks"

    );

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// ========================================
// FORMAT AUDIO DURATION
// ========================================

function format_audio_duration($seconds): string
{
    if (empty($seconds)) {
        return '—';
    }

    $seconds = (int) $seconds;

    if ($seconds >= 3600) {

        return sprintf(
            '%d:%02d:%02d',
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60
        );
    }

    return sprintf(
        '%02d:%02d',
        intdiv($seconds, 60),
        $seconds % 60
    );
}


// ========================================
// FLASH MESSAGES
// ========================================

function audio_flash(string $type, string $message): void
{
    $_SESSION['audio_flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

function get_audio_flash(): ?array
{
    $flash = $_SESSION['audio_flash'] ?? null;

    unset($_SESSION['audio_flash']);

    return $flash;
}


// ========================================
// VALIDATE TRACK ID
// ========================================

function audio_track_id($value): int
{
    $id = filter_var(
        $value,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    return $id === false ? 0 : $id;
}


// ========================================
// REQUIRE SECURE POST REQUEST
// ========================================

function require_audio_post(): void
{
    require_admin();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        header('Allow: POST');

        exit('Method not allowed.');
    }

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !admin_verify_csrf($token)
    ) {

        http_response_code(403);

        exit('Invalid security token.');
    }
}


// ========================================
// CHECK OVERSIZED POST REQUEST
// ========================================

function audio_post_too_large(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST'
        && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
        && empty($_POST)
        && empty($_FILES);
}
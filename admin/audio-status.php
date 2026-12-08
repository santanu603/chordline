<?php

require_once __DIR__ . '/includes/audio-functions.php';

require_audio_post();

$id = audio_track_id($_POST['id'] ?? null);

$field = audio_post('field');

$allowedFields = [

    'status',

    'is_featured'

];

if (
    $id === 0 ||
    !in_array($field, $allowedFields, true)
) {

    audio_flash('error', 'Invalid request.');

    admin_redirect('audio.php');

    exit;
}

try {

    $pdo = admin_db();

    $stmt = $pdo->prepare(

        "UPDATE audio_tracks

         SET `$field` = CASE

            WHEN `$field` = 1 THEN 0

            ELSE 1

         END

         WHERE id = ?"

    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {

        audio_flash('error', 'Audio track not found.');

    } else {

        $message = $field === 'status'

            ? 'Publishing status updated successfully.'

            : 'Featured status updated successfully.';

        audio_flash('success', $message);

    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    audio_flash(
        'error',
        'Unable to update audio status.'
    );

}

admin_redirect('audio.php');

exit;
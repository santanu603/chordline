<?php

require_once __DIR__ . '/includes/audio-functions.php';

require_audio_post();

$id = audio_track_id($_POST['id'] ?? null);

if ($id === 0) {

    audio_flash('error', 'Invalid audio track.');

    admin_redirect('audio.php');

    exit;
}

$pdo = admin_db();

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(

        "SELECT *
         FROM audio_tracks
         WHERE id = ?
         FOR UPDATE"

    );

    $stmt->execute([$id]);

    $track = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$track) {

        $pdo->rollBack();

        audio_flash('error', 'Audio track not found.');

        admin_redirect('audio.php');

        exit;
    }

    $stmt = $pdo->prepare(

        "DELETE FROM audio_tracks
         WHERE id = ?"

    );

    $stmt->execute([$id]);

    $pdo->commit();

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    audio_flash(
        'error',
        'Unable to delete the audio track.'
    );

    admin_redirect('audio.php');

    exit;
}


// Remove associated files.

$audioDeleted = delete_media($track['audio_file']);

$coverDeleted = delete_media($track['cover_image']);

if ($audioDeleted && $coverDeleted) {

    audio_flash(
        'success',
        'Audio track deleted successfully.'
    );

} else {

    audio_flash(
        'error',
        'Track deleted, but some media files could not be removed.'
    );

}

admin_redirect('audio.php');

exit;
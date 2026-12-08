<?php

require_once __DIR__ . '/includes/audio-functions.php';

require_admin();

$page_title = 'Edit Audio Track';

$active_page = 'audio.php';

$is_edit = true;

$errors = [];

$id = audio_track_id(
    $_GET['id'] ?? $_POST['id'] ?? null
);

$track = get_audio_track($id);

if (!$track) {

    audio_flash('error', 'Audio track not found.');

    admin_redirect('audio.php');

    exit;
}

$data = $track;


// ========================================
// PROCESS AUDIO UPDATE
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = array_merge(
        $track,
        audio_form_data()
    );

    $token = $_POST['csrf_token'] ?? '';

    if (audio_post_too_large()) {

        $errors[] = 'Upload exceeds the server request size limit.';

    } elseif (
        !is_string($token) ||
        !admin_verify_csrf($token)
    ) {

        $errors[] = 'Invalid security token.';

    } else {

        $errors = validate_audio_data($data);

    }


    if (empty($errors)) {

        $newAudio = null;

        $newCover = null;

        $oldAudio = $track['audio_file'];

        $oldCover = $track['cover_image'];

        $audioPath = $oldAudio;

        $coverPath = $oldCover;

        $pdo = admin_db();

        try {

            // Replace audio if selected.

            if (has_uploaded_file('audio_file')) {

                $newAudio = upload_audio_file('audio_file');

                $audioPath = $newAudio;

            }

            // Remove existing cover if requested.

            if (audio_post('remove_cover') === '1') {

                $coverPath = null;

            }

            // A new cover takes priority.

            if (has_uploaded_file('cover_image')) {

                $newCover = upload_cover_image('cover_image');

                $coverPath = $newCover;

            }

            $pdo->beginTransaction();

            // Lock the current record before replacing files.

            $lock = $pdo->prepare(

                "SELECT audio_file, cover_image
                 FROM audio_tracks
                 WHERE id = ?
                 FOR UPDATE"

            );

            $lock->execute([$id]);

            $current = $lock->fetch(PDO::FETCH_ASSOC);

            if (
                !$current ||
                $current['audio_file'] !== $oldAudio ||
                $current['cover_image'] !== $oldCover
            ) {

                throw new RuntimeException(
                    'This track was changed elsewhere. Reload the page.'
                );

            }

            $stmt = $pdo->prepare(

                "UPDATE audio_tracks SET

                    title = ?,
                    artist = ?,
                    album = ?,
                    description = ?,
                    audio_file = ?,
                    cover_image = ?,
                    duration = ?,
                    release_date = ?,
                    is_featured = ?,
                    status = ?,
                    sort_order = ?

                 WHERE id = ?"

            );

            $stmt->execute([

                $data['title'],

                $data['artist'],

                $data['album'] ?: null,

                $data['description'] ?: null,

                $audioPath,

                $coverPath,

                $data['duration'] !== ''
                    ? (int) $data['duration']
                    : null,

                $data['release_date'] ?: null,

                $data['is_featured'],

                $data['status'],

                (int) $data['sort_order'],

                $id

            ]);

            $pdo->commit();

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            delete_media($newAudio);

            delete_media($newCover);

            error_log($e->getMessage());

            $errors[] = 'Unable to update the audio track.';

        } catch (RuntimeException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            delete_media($newAudio);

            delete_media($newCover);

            $errors[] = $e->getMessage();

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            delete_media($newAudio);

            delete_media($newCover);

            error_log($e->getMessage());

            $errors[] = 'An unexpected update error occurred.';

        }


        if (empty($errors)) {

            // Delete old files only after database update succeeds.

            $cleanupSuccess = true;

            if ($oldAudio !== $audioPath) {

                if (!delete_media($oldAudio)) {
                    $cleanupSuccess = false;
                }

            }

            if ($oldCover !== $coverPath) {

                if (!delete_media($oldCover)) {
                    $cleanupSuccess = false;
                }

            }

            audio_flash(

                $cleanupSuccess ? 'success' : 'error',

                $cleanupSuccess
                    ? 'Audio track updated successfully.'
                    : 'Track updated, but an old file could not be removed.'

            );

            admin_redirect('audio.php');

            exit;
        }
    }
}

require __DIR__ . '/includes/header.php';

?>

<div class="audio-page-heading">

    <div>

        <h2>Edit Audio Track</h2>

        <p>

            Update <?= escape($track['title']); ?>

        </p>

    </div>

    <a href="<?= escape(admin_url('audio.php')); ?>"
       class="admin-btn admin-btn-outline">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Audio

    </a>

</div>

<?php require __DIR__ . '/includes/audio-form.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
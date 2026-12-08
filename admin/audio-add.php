<?php

require_once __DIR__ . '/includes/audio-functions.php';

require_admin();

$page_title = 'Add Audio Track';

$active_page = 'audio.php';

$is_edit = false;

$data = audio_defaults();

$errors = [];


// ========================================
// PROCESS AUDIO UPLOAD
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = array_merge(
        $data,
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

        if (!has_uploaded_file('audio_file')) {

            $errors[] = 'Please select an MP3 audio file.';

        }
    }


    if (empty($errors)) {

        $audioPath = null;

        $coverPath = null;

        try {

            // Upload MP3.

            $audioPath = upload_audio_file('audio_file');

            // Upload optional cover.

            if (has_uploaded_file('cover_image')) {

                $coverPath = upload_cover_image('cover_image');

            }

            // Insert database record.

            $pdo = admin_db();

            $stmt = $pdo->prepare(

                "INSERT INTO audio_tracks (

                    title,
                    artist,
                    album,
                    description,
                    audio_file,
                    cover_image,
                    duration,
                    release_date,
                    is_featured,
                    status,
                    sort_order

                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"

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

                (int) $data['sort_order']

            ]);

        } catch (PDOException $e) {

            delete_media($audioPath);

            delete_media($coverPath);

            error_log($e->getMessage());

            $errors[] = 'Unable to save the audio track.';

        } catch (RuntimeException $e) {

            delete_media($audioPath);

            delete_media($coverPath);

            $errors[] = $e->getMessage();

        } catch (Throwable $e) {

            delete_media($audioPath);

            delete_media($coverPath);

            error_log($e->getMessage());

            $errors[] = 'An unexpected upload error occurred.';

        }

        if (empty($errors)) {

            audio_flash(
                'success',
                'Audio track uploaded successfully.'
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

        <h2>Upload New Audio Track</h2>

        <p>Add a new song to the ChordLine music collection.</p>

    </div>

    <a href="<?= escape(admin_url('audio.php')); ?>"
       class="admin-btn admin-btn-outline">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Audio

    </a>

</div>

<?php require __DIR__ . '/includes/audio-form.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
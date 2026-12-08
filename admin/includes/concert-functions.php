<?php

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/db-functions.php';


// ========================================
// UPLOAD CONCERT POSTER
// ========================================

function concert_upload_poster($file)
{
    if (
        empty($file) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {

        throw new RuntimeException(
            'Poster upload failed.'
        );
    }

    if (
        !is_uploaded_file($file['tmp_name'])
    ) {

        throw new RuntimeException(
            'Invalid uploaded file.'
        );
    }

    $max_size = 5 * 1024 * 1024;

    if (
        $file['size'] <= 0 ||
        $file['size'] > $max_size
    ) {

        throw new RuntimeException(
            'Poster size must not exceed 5 MB.'
        );
    }


    // ALLOWED IMAGE FORMATS

    $allowed_types = [

        'image/jpeg' => 'jpg',

        'image/png' => 'png',

        'image/webp' => 'webp'

    ];


    // VERIFY ACTUAL MIME TYPE

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime_type = $finfo->file(
        $file['tmp_name']
    );

    if (!isset($allowed_types[$mime_type])) {

        throw new RuntimeException(
            'Only JPG, PNG and WEBP images are allowed.'
        );
    }


    // VERIFY IMAGE CONTENT

    $image_info = @getimagesize(
        $file['tmp_name']
    );

    if (
        $image_info === false ||
        $image_info[0] > 8000 ||
        $image_info[1] > 8000 ||
        $image_info[0] * $image_info[1] > 24000000
    ) {

        throw new RuntimeException(
            'Invalid image or image dimensions are too large.'
        );
    }


    // UPLOAD DIRECTORY

    $upload_directory =
        UPLOAD_PATH . 'concerts' . DIRECTORY_SEPARATOR;

    if (!is_dir($upload_directory)) {

        if (
            !mkdir($upload_directory, 0755, true) &&
            !is_dir($upload_directory)
        ) {

            throw new RuntimeException(
                'Unable to create poster directory.'
            );
        }
    }


    // GENERATE UNIQUE FILENAME

    $filename =

        'concert_' .

        bin2hex(random_bytes(16)) .

        '.' .

        $allowed_types[$mime_type];


    $destination =

        $upload_directory . $filename;


    if (
        !move_uploaded_file(
            $file['tmp_name'],
            $destination
        )
    ) {

        throw new RuntimeException(
            'Unable to save concert poster.'
        );
    }


    // RETURN RELATIVE DATABASE PATH

    return 'concerts/' . $filename;
}


// ========================================
// DELETE CONCERT POSTER
// ========================================

function concert_delete_poster($poster)
{
    if (empty($poster)) {

        return;
    }

    // Only delete files inside concerts directory.

    if (
        !preg_match(
            '~^concerts/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$~iD',
            $poster
        )
    ) {

        return;
    }

    $base = realpath(
        UPLOAD_PATH . 'concerts'
    );

    $file = realpath(
        UPLOAD_PATH . $poster
    );

    if (
        $base === false ||
        $file === false
    ) {

        return;
    }

    if (
        strpos(
            $file,
            $base . DIRECTORY_SEPARATOR
        ) === 0 &&
        is_file($file)
    ) {

        if (!@unlink($file)) {

            error_log(
                'Unable to delete concert poster: ' . $poster
            );
        }
    }
}


// ========================================
// VALIDATE DATE
// ========================================

function concert_valid_date($date)
{
    $object = DateTime::createFromFormat(
        '!Y-m-d',
        $date
    );

    return $object !== false &&

        $object->format('Y-m-d') === $date &&

        (int) $object->format('Y') >= 1000;
}


// ========================================
// VALIDATE CONCERT FORM
// ========================================

function concert_validate_form($input)
{
    $data = [

        'event_name' => trim(
            $input['event_name'] ?? ''
        ),

        'venue' => trim(
            $input['venue'] ?? ''
        ),

        'address' => trim(
            $input['address'] ?? ''
        ),

        'city' => trim(
            $input['city'] ?? ''
        ),

        'event_date' => trim(
            $input['event_date'] ?? ''
        ),

        'event_time' => trim(
            $input['event_time'] ?? ''
        ),

        'entry_type' =>
            $input['entry_type'] ?? 'free',

        'ticket_price' => trim(
            $input['ticket_price'] ?? ''
        ),

        'booking_url' => trim(
            $input['booking_url'] ?? ''
        ),

        'description' => trim(
            $input['description'] ?? ''
        ),

        'event_status' =>
            $input['event_status'] ?? 'scheduled',

        'is_featured' =>
            isset($input['is_featured']) ? 1 : 0,

        'status' =>
            isset($input['status']) ? 1 : 0

    ];

    $errors = [];


    // EVENT NAME

    if (
        $data['event_name'] === '' ||
        mb_strlen($data['event_name']) > 200
    ) {

        $errors[] =
            'Enter a valid event name (maximum 200 characters).';
    }


    // VENUE

    if (
        $data['venue'] === '' ||
        mb_strlen($data['venue']) > 255
    ) {

        $errors[] =
            'Enter a valid concert venue.';
    }


    // CITY

    if (mb_strlen($data['city']) > 100) {

        $errors[] =
            'City name is too long.';
    }


    // DATE

    if (
        !concert_valid_date(
            $data['event_date']
        )
    ) {

        $errors[] =
            'Select a valid concert date.';
    }


    // TIME

    if (
        $data['event_time'] !== '' &&
        !preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/D',
            $data['event_time']
        )
    ) {

        $errors[] =
            'Select a valid concert time.';
    }


    // ENTRY TYPE

    if (
        !in_array(
            $data['entry_type'],
            ['free', 'paid', 'invite'],
            true
        )
    ) {

        $errors[] =
            'Invalid entry type.';
    }


    // TICKET PRICE

    if ($data['entry_type'] === 'paid') {

        if (
            !preg_match(
                '/^\d{1,8}(?:\.\d{1,2})?$/D',
                $data['ticket_price']
            ) ||
            (float) $data['ticket_price'] <= 0
        ) {

            $errors[] =
                'Enter a valid ticket price for paid entry.';
        }

    } else {

        $data['ticket_price'] = null;
    }


    // BOOKING URL

    if (
        $data['booking_url'] !== '' &&
        (
            !valid_external_url($data['booking_url']) ||
            mb_strlen($data['booking_url']) > 500
        )
    ) {

        $errors[] =
            'Enter a valid HTTP or HTTPS booking URL.';
    }


    // EVENT STATUS

    if (
        !in_array(

            $data['event_status'],

            [
                'scheduled',
                'postponed',
                'cancelled',
                'completed'
            ],

            true
        )
    ) {

        $errors[] =
            'Invalid concert status.';
    }


    // TEXT LENGTH

    if (
        mb_strlen($data['description']) > 10000 ||
        mb_strlen($data['address']) > 2000
    ) {

        $errors[] =
            'Address or description is too long.';
    }


    // CONVERT EMPTY OPTIONAL FIELDS TO NULL

    $optional_fields = [

        'address',

        'city',

        'event_time',

        'booking_url',

        'description'

    ];

    foreach ($optional_fields as $field) {

        if ($data[$field] === '') {

            $data[$field] = null;
        }
    }

    return [$data, $errors];
}
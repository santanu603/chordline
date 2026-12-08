<?php

require_once __DIR__ . '/includes/auth.php';

require_once __DIR__ . '/includes/concert-functions.php';

require_admin();


// ========================================
// PAGE CONFIGURATION
// ========================================

$page_title = 'Concert Management';

$admin_page_title = 'Concert Management';

$active_page = 'concerts';

$errors = [];

$today = date('Y-m-d');


// ========================================
// DEFAULT FORM VALUES
// ========================================

$form = [

    'id' => 0,

    'event_name' => '',

    'venue' => '',

    'address' => '',

    'city' => '',

    'event_date' => '',

    'event_time' => '',

    'entry_type' => 'free',

    'ticket_price' => '',

    'booking_url' => '',

    'poster' => null,

    'description' => '',

    'event_status' => 'scheduled',

    'is_featured' => 0,

    'status' => 1

];


// ========================================
// HANDLE POST REQUESTS
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(admin_csrf_token(), $token)
    ) {

        http_response_code(403);

        exit('Invalid security token. Refresh the page.');
    }

    $action = $_POST['action'] ?? '';

    $id = (int) ($_POST['id'] ?? 0);


    // ====================================
    // ADD OR UPDATE CONCERT
    // ====================================

    if ($action === 'save') {

        $existing = null;

        if ($id > 0) {

            $existing = db_fetch_one(

                "SELECT * FROM concerts WHERE id = ?",

                [$id]

            );

            if (!$existing) {

                http_response_code(404);

                exit('Concert not found.');
            }
        }


        [$data, $errors] = concert_validate_form(
            $_POST
        );


        $form = array_merge(

            $form,

            $data,

            [

                'id' => $id,

                'poster' => $existing['poster'] ?? null

            ]

        );


        if (empty($errors)) {

            $new_poster = null;

            $old_poster = $existing['poster'] ?? null;

            $poster = $old_poster;

            $saved = false;

            try {

                // UPLOAD NEW POSTER

                $new_poster = concert_upload_poster(

                    $_FILES['poster'] ?? null

                );


                if ($new_poster !== null) {

                    $poster = $new_poster;

                } elseif (isset($_POST['remove_poster'])) {

                    $poster = null;
                }


                $params = [

                    $data['event_name'],

                    $data['venue'],

                    $data['address'],

                    $data['city'],

                    $data['event_date'],

                    $data['event_time'],

                    $data['entry_type'],

                    $data['ticket_price'],

                    $data['booking_url'],

                    $poster,

                    $data['description'],

                    $data['event_status'],

                    $data['is_featured'],

                    $data['status']

                ];


                // UPDATE EXISTING CONCERT

                if ($id > 0) {

                    $params[] = $id;

                    db_execute(

                        "UPDATE concerts SET

                            event_name = ?,
                            venue = ?,
                            address = ?,
                            city = ?,
                            event_date = ?,
                            event_time = ?,
                            entry_type = ?,
                            ticket_price = ?,
                            booking_url = ?,
                            poster = ?,
                            description = ?,
                            event_status = ?,
                            is_featured = ?,
                            status = ?

                         WHERE id = ?",

                        $params

                    );

                    $message = 'updated';

                } else {


                    // INSERT NEW CONCERT

                    db_execute(

                        "INSERT INTO concerts (

                            event_name,
                            venue,
                            address,
                            city,
                            event_date,
                            event_time,
                            entry_type,
                            ticket_price,
                            booking_url,
                            poster,
                            description,
                            event_status,
                            is_featured,
                            status

                        ) VALUES (

                            ?, ?, ?, ?, ?, ?, ?,
                            ?, ?, ?, ?, ?, ?, ?

                        )",

                        $params

                    );

                    $message = 'added';
                }

                $saved = true;


                // DELETE REPLACED OR REMOVED POSTER

                if (
                    $old_poster &&
                    $old_poster !== $poster
                ) {

                    concert_delete_poster(
                        $old_poster
                    );
                }


                header(

                    'Location: ' .

                    admin_url(
                        'concerts.php?success=' . $message
                    )

                );

                exit;

            } catch (PDOException $exception) {

                if ($new_poster && !$saved) {

                    concert_delete_poster($new_poster);
                }

                error_log($exception->getMessage());

                $errors[] =
                    'Unable to save concert. Please try again.';

            } catch (RuntimeException $exception) {

                if ($new_poster && !$saved) {

                    concert_delete_poster($new_poster);
                }

                $errors[] = $exception->getMessage();
            }
        }
    }


    // ====================================
    // DELETE CONCERT
    // ====================================

    elseif ($action === 'delete') {

        try {

            $concert = db_fetch_one(

                "SELECT * FROM concerts WHERE id = ?",

                [$id]

            );

            if ($concert) {

                db_execute(

                    "DELETE FROM concerts WHERE id = ?",

                    [$id]

                );

                concert_delete_poster(
                    $concert['poster']
                );
            }

            header(

                'Location: ' .

                admin_url(
                    'concerts.php?success=deleted'
                )

            );

            exit;

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            $errors[] =
                'Unable to delete concert.';
        }
    }


    // ====================================
    // TOGGLE PUBLISH STATUS
    // ====================================

    elseif ($action === 'toggle_status') {

        db_execute(

            "UPDATE concerts

             SET status = 1 - status

             WHERE id = ?",

            [$id]

        );

        header(

            'Location: ' .

            admin_url(
                'concerts.php?success=status'
            )

        );

        exit;
    }


    // ====================================
    // TOGGLE FEATURED STATUS
    // ====================================

    elseif ($action === 'toggle_featured') {

        db_execute(

            "UPDATE concerts

             SET is_featured = 1 - is_featured

             WHERE id = ?",

            [$id]

        );

        header(

            'Location: ' .

            admin_url(
                'concerts.php?success=featured'
            )

        );

        exit;
    }

    else {

        http_response_code(400);

        exit('Invalid action.');
    }
}


// ========================================
// LOAD CONCERT FOR EDITING
// ========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['edit'])
) {

    $edit_id = (int) $_GET['edit'];

    $concert = db_fetch_one(

        "SELECT * FROM concerts WHERE id = ?",

        [$edit_id]

    );

    if ($concert) {

        $form = array_merge($form, $concert);

    } else {

        $errors[] = 'Concert not found.';
    }
}


// ========================================
// DASHBOARD STATISTICS
// ========================================

$total_concerts = (int) db_value(

    "SELECT COUNT(*) FROM concerts"

);


$upcoming_concerts = (int) db_value(

    "SELECT COUNT(*) FROM concerts

     WHERE event_date >= ?

     AND event_status = 'scheduled'",

    [$today]

);


$past_concerts = (int) db_value(

    "SELECT COUNT(*) FROM concerts

     WHERE event_date < ?

     OR event_status = 'completed'",

    [$today]

);


$featured_concerts = (int) db_value(

    "SELECT COUNT(*) FROM concerts

     WHERE is_featured = 1"

);


// ========================================
// SEARCH AND FILTER
// ========================================

$search = trim($_GET['search'] ?? '');

$filter = $_GET['filter'] ?? 'all';

$where = [];

$params = [];


if ($search !== '') {

    $keyword = '%' . $search . '%';

    $where[] =

        "(event_name LIKE ?

          OR venue LIKE ?

          OR city LIKE ?)";

    $params[] = $keyword;

    $params[] = $keyword;

    $params[] = $keyword;
}


switch ($filter) {

    case 'upcoming':

        $where[] =

            "event_date >= ?

             AND event_status = 'scheduled'";

        $params[] = $today;

        break;


    case 'past':

        $where[] =

            "(event_date < ?

              OR event_status = 'completed')";

        $params[] = $today;

        break;


    case 'postponed':

        $where[] = "event_status = 'postponed'";

        break;


    case 'cancelled':

        $where[] = "event_status = 'cancelled'";

        break;


    case 'published':

        $where[] = "status = 1";

        break;


    case 'draft':

        $where[] = "status = 0";

        break;


    case 'featured':

        $where[] = "is_featured = 1";

        break;


    default:

        $filter = 'all';
}


$sql = "SELECT * FROM concerts";


if (!empty($where)) {

    $sql .= " WHERE " . implode(" AND ", $where);
}


$sql .= "

    ORDER BY

        CASE

            WHEN event_date >= ?

            AND event_status = 'scheduled'

            THEN 0

            ELSE 1

        END ASC,

        CASE

            WHEN event_date >= ?

            AND event_status = 'scheduled'

            THEN event_date

        END ASC,

        event_date DESC,

        id DESC

";


$params[] = $today;

$params[] = $today;


$concerts = db_fetch_all($sql, $params);


// ========================================
// SUCCESS MESSAGES
// ========================================

$success_messages = [

    'added' => 'Concert added successfully.',

    'updated' => 'Concert updated successfully.',

    'deleted' => 'Concert deleted successfully.',

    'status' => 'Publishing status updated.',

    'featured' => 'Featured status updated.'

];

$success = $success_messages[
    $_GET['success'] ?? ''
] ?? '';

$csrf_token = admin_csrf_token();


// ========================================
// ADMIN HEADER
// ========================================

require __DIR__ . '/includes/header.php';

?>

<link rel="stylesheet"

      href="<?= escape(
          admin_url('assets/concerts.css')
      ); ?>">


<div class="concert-admin-page">


    <!-- PAGE HEADER -->

    <div class="concert-page-heading">

        <div>

            <span class="concert-eyebrow">

                CHORDLINE LIVE EVENTS

            </span>

            <h1>Concert Management</h1>

            <p>

                Manage upcoming shows,
                concert posters and live performances.

            </p>

        </div>

        <a href="<?= escape(
            admin_url('concerts.php#concert-form')
        ); ?>"

           class="concert-btn concert-btn-primary">

            <i class="fa-solid fa-plus"></i>

            Add Concert

        </a>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if ($success): ?>

        <div class="concert-alert concert-alert-success">

            <i class="fa-solid fa-circle-check"></i>

            <?= escape($success); ?>

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGES -->

    <?php if (!empty($errors)): ?>

        <div class="concert-alert concert-alert-error">

            <?php foreach ($errors as $error): ?>

                <p><?= escape($error); ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <!-- STATISTICS -->

    <div class="concert-stat-grid">

        <div class="concert-stat-card">

            <div class="concert-stat-icon">

                <i class="fa-solid fa-calendar-days"></i>

            </div>

            <span>Total Concerts</span>

            <strong><?= $total_concerts; ?></strong>

        </div>


        <div class="concert-stat-card">

            <div class="concert-stat-icon stat-green">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

            <span>Upcoming Concerts</span>

            <strong><?= $upcoming_concerts; ?></strong>

        </div>


        <div class="concert-stat-card">

            <div class="concert-stat-icon stat-blue">

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

            <span>Past Concerts</span>

            <strong><?= $past_concerts; ?></strong>

        </div>


        <div class="concert-stat-card">

            <div class="concert-stat-icon stat-gold">

                <i class="fa-solid fa-star"></i>

            </div>

            <span>Featured Concerts</span>

            <strong><?= $featured_concerts; ?></strong>

        </div>

    </div>


    <!-- ADD / EDIT CONCERT FORM -->

    <section class="concert-panel" id="concert-form">

        <div class="concert-panel-heading">

            <div>

                <h2>

                    <?= $form['id']
                        ? 'Edit Concert'
                        : 'Add New Concert'; ?>

                </h2>

                <p>Enter your live event details.</p>

            </div>

            <?php if ($form['id']): ?>

                <a href="<?= escape(
                    admin_url('concerts.php')
                ); ?>"

                   class="concert-btn concert-btn-outline">

                    Cancel Editing

                </a>

            <?php endif; ?>

        </div>


        <form method="POST"

              action="<?= escape(
                  admin_url('concerts.php')
              ); ?>"

              enctype="multipart/form-data"

              id="concert-management-form">


            <input type="hidden"

                   name="csrf_token"

                   value="<?= escape($csrf_token); ?>">


            <input type="hidden"

                   name="action"

                   value="save">


            <input type="hidden"

                   name="id"

                   value="<?= (int) $form['id']; ?>">


            <div class="concert-form-grid">


                <!-- EVENT NAME -->

                <div class="concert-field">

                    <label for="event_name">

                        Event Name *

                    </label>

                    <input type="text"

                           name="event_name"

                           id="event_name"

                           maxlength="200"

                           placeholder="Enter concert name"

                           value="<?= escape(
                               $form['event_name']
                           ); ?>"

                           required>

                </div>


                <!-- VENUE -->

                <div class="concert-field">

                    <label for="venue">

                        Concert Venue *

                    </label>

                    <input type="text"

                           name="venue"

                           id="venue"

                           maxlength="255"

                           placeholder="Enter venue name"

                           value="<?= escape(
                               $form['venue']
                           ); ?>"

                           required>

                </div>


                <!-- CITY -->

                <div class="concert-field">

                    <label for="city">City</label>

                    <input type="text"

                           name="city"

                           id="city"

                           maxlength="100"

                           placeholder="e.g. Kolkata"

                           value="<?= escape(
                               $form['city']
                           ); ?>">

                </div>


                <!-- EVENT DATE -->

                <div class="concert-field">

                    <label for="event_date">

                        Concert Date *

                    </label>

                    <input type="date"

                           name="event_date"

                           id="event_date"

                           value="<?= escape(
                               $form['event_date']
                           ); ?>"

                           required>

                </div>


                <!-- EVENT TIME -->

                <div class="concert-field">

                    <label for="event_time">

                        Concert Time

                    </label>

                    <input type="time"

                           name="event_time"

                           id="event_time"

                           value="<?= escape(
                               substr(
                                   $form['event_time'] ?? '',
                                   0,
                                   5
                               )
                           ); ?>">

                </div>


                <!-- ENTRY TYPE -->

                <div class="concert-field">

                    <label for="entry_type">

                        Entry Type

                    </label>

                    <select name="entry_type"
                            id="entry_type">

                        <?php

                        $entry_types = [

                            'free' => 'Free Entry',

                            'paid' => 'Paid Entry',

                            'invite' => 'Invitation Only'

                        ];

                        ?>

                        <?php foreach (
                            $entry_types as $value => $label
                        ): ?>

                            <option value="<?= escape($value); ?>"

                                <?= $form['entry_type'] === $value
                                    ? 'selected'
                                    : ''; ?>>

                                <?= escape($label); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- TICKET PRICE -->

                <div class="concert-field"

                     id="ticket-price-field"

                     <?= $form['entry_type'] !== 'paid'
                         ? 'hidden'
                         : ''; ?>>

                    <label for="ticket_price">

                        Ticket Price (₹)

                    </label>

                    <input type="number"

                           name="ticket_price"

                           id="ticket_price"

                           min="0.01"

                           max="99999999.99"

                           step="0.01"

                           placeholder="Enter ticket price"

                           value="<?= escape(
                               $form['ticket_price']
                           ); ?>"

                           <?= $form['entry_type'] === 'paid'
                               ? 'required'
                               : 'disabled'; ?>>

                </div>


                <!-- EVENT STATUS -->

                <div class="concert-field">

                    <label for="event_status">

                        Event Status

                    </label>

                    <select name="event_status"
                            id="event_status">

                        <?php

                        $event_statuses = [

                            'scheduled' => 'Scheduled',

                            'postponed' => 'Postponed',

                            'cancelled' => 'Cancelled',

                            'completed' => 'Completed'

                        ];

                        ?>

                        <?php foreach (
                            $event_statuses as $value => $label
                        ): ?>

                            <option value="<?= escape($value); ?>"

                                <?= $form['event_status'] === $value
                                    ? 'selected'
                                    : ''; ?>>

                                <?= escape($label); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- BOOKING URL -->

                <div class="concert-field concert-full-width">

                    <label for="booking_url">

                        Ticket Booking URL

                    </label>

                    <input type="url"

                           name="booking_url"

                           id="booking_url"

                           maxlength="500"

                           placeholder="https://example.com/book-tickets"

                           value="<?= escape(
                               $form['booking_url']
                           ); ?>">

                    <small>

                        Optional external ticket booking link.

                    </small>

                </div>


                <!-- ADDRESS -->

                <div class="concert-field concert-full-width">

                    <label for="address">

                        Complete Venue Address

                    </label>

                    <textarea name="address"

                              id="address"

                              rows="3"

                              maxlength="2000"

                              placeholder="Enter full concert address"><?= escape(
                                  $form['address']
                              ); ?></textarea>

                </div>


                <!-- DESCRIPTION -->

                <div class="concert-field concert-full-width">

                    <label for="description">

                        Concert Description

                    </label>

                    <textarea name="description"

                              id="description"

                              rows="5"

                              maxlength="10000"

                              placeholder="Write something about the upcoming concert..."><?= escape(
                                  $form['description']
                              ); ?></textarea>

                </div>


                <!-- POSTER UPLOAD -->

                <div class="concert-field concert-full-width">

                    <label>Concert Poster</label>

                    <div class="concert-upload-area"

                         id="concert-upload-area">


                        <div class="concert-poster-preview"

                             id="concert-poster-preview"

                             <?= empty($form['poster']) ||
                                 !uploaded_file_exists($form['poster'])
                                 ? 'hidden'
                                 : ''; ?>>


                            <img id="concert-preview-image"

                                <?php if (
                                    uploaded_file_exists(
                                        $form['poster']
                                    )
                                ): ?>

                                    src="<?= escape(
                                        upload_url($form['poster'])
                                    ); ?>"

                                <?php endif; ?>

                                 alt="Concert poster preview">

                        </div>


                        <div class="concert-upload-content">

                            <i class="fa-solid fa-cloud-arrow-up"></i>

                            <h3>Upload Concert Poster</h3>

                            <p>

                                JPG, PNG or WEBP — Maximum 5 MB

                            </p>

                            <input type="file"

                                   name="poster"

                                   id="poster"

                                   accept="image/jpeg,image/png,image/webp">

                            <small id="poster-file-name"></small>

                        </div>

                    </div>


                    <?php if (!empty($form['poster'])): ?>

                        <label class="concert-remove-poster">

                            <input type="checkbox"

                                   name="remove_poster"

                                   value="1"

                                   id="remove_poster">

                            Remove existing poster

                        </label>

                    <?php endif; ?>

                </div>


                <!-- PUBLISH AND FEATURE OPTIONS -->

                <div class="concert-options concert-full-width">


                    <label class="concert-option">

                        <input type="checkbox"

                               name="status"

                               value="1"

                               <?= $form['status']
                                   ? 'checked'
                                   : ''; ?>>

                        <span>

                            <strong>Publish Concert</strong>

                            <small>

                                Make this concert visible on the website.

                            </small>

                        </span>

                    </label>


                    <label class="concert-option">

                        <input type="checkbox"

                               name="is_featured"

                               value="1"

                               <?= $form['is_featured']
                                   ? 'checked'
                                   : ''; ?>>

                        <span>

                            <strong>Feature on Homepage</strong>

                            <small>

                                Highlight this concert on the homepage.

                            </small>

                        </span>

                    </label>

                </div>

            </div>


            <!-- SUBMIT BUTTON -->

            <div class="concert-form-actions">

                <button type="submit"

                        class="concert-btn concert-btn-primary">

                    <i class="fa-solid fa-floppy-disk"></i>

                    <?= $form['id']
                        ? 'Update Concert'
                        : 'Save Concert'; ?>

                </button>

                <a href="<?= escape(
                    admin_url('concerts.php')
                ); ?>"

                   class="concert-btn concert-btn-outline">

                    Reset

                </a>

            </div>

        </form>

    </section>


    <!-- CONCERT LIST -->

    <section class="concert-panel">

        <div class="concert-panel-heading">

            <div>

                <h2>Manage Concerts</h2>

                <p>

                    <?= count($concerts); ?> concert records found.

                </p>

            </div>

        </div>


        <!-- SEARCH AND FILTER -->

        <form method="GET"

              class="concert-filter-form">


            <div class="concert-search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"

                       name="search"

                       placeholder="Search event, venue or city..."

                       value="<?= escape($search); ?>">

            </div>


            <select name="filter">

                <?php

                $filter_options = [

                    'all' => 'All Concerts',

                    'upcoming' => 'Upcoming Concerts',

                    'past' => 'Past Concerts',

                    'postponed' => 'Postponed',

                    'cancelled' => 'Cancelled',

                    'published' => 'Published',

                    'draft' => 'Unpublished',

                    'featured' => 'Featured'

                ];

                ?>

                <?php foreach (
                    $filter_options as $value => $label
                ): ?>

                    <option value="<?= escape($value); ?>"

                        <?= $filter === $value
                            ? 'selected'
                            : ''; ?>>

                        <?= escape($label); ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <button type="submit"

                    class="concert-btn concert-btn-primary">

                Filter

            </button>


            <a href="<?= escape(
                admin_url('concerts.php')
            ); ?>"

               class="concert-btn concert-btn-outline">

                Clear

            </a>

        </form>


        <!-- CONCERT TABLE -->

        <div class="concert-table-wrapper">

            <table class="concert-table">

                <thead>

                    <tr>

                        <th>Poster</th>

                        <th>Concert Details</th>

                        <th>Date & Time</th>

                        <th>Entry</th>

                        <th>Event Status</th>

                        <th>Published</th>

                        <th>Featured</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (empty($concerts)): ?>

                        <tr>

                            <td colspan="8"

                                class="concert-empty-table">

                                <i class="fa-solid fa-calendar-xmark"></i>

                                <h3>No Concerts Found</h3>

                                <p>

                                    Add a new concert or change your filters.

                                </p>

                            </td>

                        </tr>

                    <?php endif; ?>


                    <?php foreach ($concerts as $concert): ?>

                        <?php

                        $display_status =
                            $concert['event_status'];

                        if (

                            $display_status === 'scheduled' &&

                            $concert['event_date'] < $today

                        ) {

                            $display_status = 'past';
                        }

                        ?>


                        <tr>


                            <!-- POSTER -->

                            <td>

                                <?php if (
                                    uploaded_file_exists(
                                        $concert['poster']
                                    )
                                ): ?>

                                    <a href="<?= escape(
                                        upload_url($concert['poster'])
                                    ); ?>"

                                       target="_blank"

                                       rel="noopener noreferrer">

                                        <img class="concert-table-poster"

                                             src="<?= escape(
                                                 upload_url($concert['poster'])
                                             ); ?>"

                                             alt="Concert poster"

                                             loading="lazy">

                                    </a>

                                <?php else: ?>

                                    <div class="concert-poster-placeholder">

                                        <i class="fa-solid fa-calendar-days"></i>

                                    </div>

                                <?php endif; ?>

                            </td>


                            <!-- EVENT DETAILS -->

                            <td>

                                <div class="concert-table-title">

                                    <?= escape(
                                        $concert['event_name']
                                    ); ?>

                                </div>

                                <div class="concert-table-muted">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <?= escape(
                                        $concert['venue']
                                    ); ?>

                                </div>

                                <?php if ($concert['city']): ?>

                                    <div class="concert-table-muted">

                                        <?= escape(
                                            $concert['city']
                                        ); ?>

                                    </div>

                                <?php endif; ?>

                            </td>


                            <!-- DATE AND TIME -->

                            <td>

                                <strong>

                                    <?= escape(
                                        format_date(
                                            $concert['event_date']
                                        )
                                    ); ?>

                                </strong>

                                <div class="concert-table-muted">

                                    <?= $concert['event_time']

                                        ? escape(
                                            format_time(
                                                $concert['event_time']
                                            )
                                        )

                                        : 'Time not announced'; ?>

                                </div>

                            </td>


                            <!-- ENTRY TYPE -->

                            <td>

                                <?php if (
                                    $concert['entry_type'] === 'free'
                                ): ?>

                                    <span class="concert-badge badge-free">

                                        Free Entry

                                    </span>

                                <?php elseif (
                                    $concert['entry_type'] === 'paid'
                                ): ?>

                                    <span class="concert-badge badge-paid">

                                        ₹<?= number_format(
                                            (float) $concert['ticket_price'],
                                            2
                                        ); ?>

                                    </span>

                                <?php else: ?>

                                    <span class="concert-badge badge-invite">

                                        Invite Only

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- EVENT STATUS -->

                            <td>

                                <span class="concert-badge badge-<?= escape(
                                    $display_status
                                ); ?>">

                                    <?= escape(
                                        ucfirst($display_status)
                                    ); ?>

                                </span>

                            </td>


                            <!-- PUBLISH TOGGLE -->

                            <td>

                                <form method="POST">

                                    <input type="hidden"

                                           name="csrf_token"

                                           value="<?= escape($csrf_token); ?>">

                                    <input type="hidden"

                                           name="action"

                                           value="toggle_status">

                                    <input type="hidden"

                                           name="id"

                                           value="<?= (int) $concert['id']; ?>">

                                    <button type="submit"

                                            class="concert-toggle <?= $concert['status']
                                                ? 'toggle-active'
                                                : ''; ?>"

                                            aria-label="Toggle publishing status"

                                            title="Toggle publishing status">

                                        <span></span>

                                    </button>

                                </form>

                            </td>


                            <!-- FEATURED TOGGLE -->

                            <td>

                                <form method="POST">

                                    <input type="hidden"

                                           name="csrf_token"

                                           value="<?= escape($csrf_token); ?>">

                                    <input type="hidden"

                                           name="action"

                                           value="toggle_featured">

                                    <input type="hidden"

                                           name="id"

                                           value="<?= (int) $concert['id']; ?>">

                                    <button type="submit"

                                            class="concert-feature-button <?= $concert['is_featured']
                                                ? 'is-featured'
                                                : ''; ?>"

                                            aria-label="Toggle featured concert"

                                            title="Toggle featured concert">

                                        <i class="<?= $concert['is_featured']
                                            ? 'fa-solid'
                                            : 'fa-regular'; ?> fa-star"></i>

                                    </button>

                                </form>

                            </td>


                            <!-- ACTION BUTTONS -->

                            <td>

                                <div class="concert-table-actions">


                                    <a href="<?= escape(

                                        admin_url(

                                            'concerts.php?edit=' .

                                            (int) $concert['id'] .

                                            '#concert-form'

                                        )

                                    ); ?>"

                                       class="concert-action-edit"

                                       title="Edit concert"

                                       aria-label="Edit concert">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                    </a>


                                    <form method="POST"

                                          class="concert-delete-form"

                                          data-event-name="<?= escape(
                                              $concert['event_name']
                                          ); ?>">

                                        <input type="hidden"

                                               name="csrf_token"

                                               value="<?= escape($csrf_token); ?>">

                                        <input type="hidden"

                                               name="action"

                                               value="delete">

                                        <input type="hidden"

                                               name="id"

                                               value="<?= (int) $concert['id']; ?>">

                                        <button type="submit"

                                                class="concert-action-delete"

                                                title="Delete concert"

                                                aria-label="Delete concert">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>


<script src="<?= escape(
    admin_url('assets/concerts.js')
); ?>" defer></script>


<?php require __DIR__ . '/includes/footer.php'; ?>
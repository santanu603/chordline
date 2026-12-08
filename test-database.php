<?php

require_once __DIR__ . '/includes/db-functions.php';
require_once __DIR__ . '/includes/functions.php';

// Local development only

if (
    APP_ENV !== 'development' ||
    !in_array(
        $_SERVER['REMOTE_ADDR'] ?? '',
        ['127.0.0.1', '::1'],
        true
    )
) {

    http_response_code(403);

    exit('Access denied.');

}

// Database tables

$tables = [

    'admins',
    'audio_tracks',
    'videos',
    'gallery',
    'concerts',
    'band_members',
    'enquiries'

];

$results = [];

$all_working = true;

// Test each table

foreach ($tables as $table) {

    try {

        $count = db_value(
            "SELECT COUNT(*) FROM `$table`"
        );

        $results[] = [

            'table' => $table,

            'count' => $count,

            'status' => 'Connected'

        ];

    } catch (PDOException $e) {

        $all_working = false;

        error_log($e->getMessage());

        $results[] = [

            'table' => $table,

            'count' => 0,

            'status' => 'Failed'

        ];

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ChordLine - Database Test</title>

    <link rel="stylesheet"
          href="<?= asset_url('css/style.css'); ?>">

    <style>

        .test-wrapper {

            max-width: 900px;
            margin: 60px auto;
            padding: 25px;

        }

        .test-card {

            background: #151515;
            border: 1px solid #333;
            border-top: 4px solid #d90429;
            border-radius: 10px;
            padding: 30px;

        }

        .test-heading {

            font-size: 48px;
            text-align: center;
            line-height: 1;

        }

        .test-heading span {

            color: #d90429;

        }

        .test-subtitle {

            text-align: center;
            color: #aaa;
            margin: 15px 0 30px;

        }

        .table-wrapper {

            overflow-x: auto;

        }

        .database-table {

            width: 100%;
            border-collapse: collapse;

        }

        .database-table th,
        .database-table td {

            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #333;

        }

        .database-table th {

            background: #d90429;
            color: #fff;

        }

        .success {

            color: #22c55e;

        }

        .failed {

            color: #ef4444;

        }

        .result-message {

            margin-top: 25px;
            padding: 15px;
            background: #202020;
            border-radius: 5px;
            text-align: center;

        }

        .back-button {

            margin-top: 25px;
            text-align: center;

        }

        @media (max-width: 600px) {

            .test-wrapper {

                margin: 20px auto;
                padding: 12px;

            }

            .test-card {

                padding: 15px;

            }

            .database-table th,
            .database-table td {

                padding: 10px;
                font-size: 12px;

            }

        }

    </style>

</head>

<body>

    <main class="test-wrapper">

        <div class="test-card">

            <h1 class="test-heading">
                Chord<span>Line</span>
            </h1>

            <p class="test-subtitle">
                Database Connection Test
            </p>

            <div class="table-wrapper">

                <table class="database-table">

                    <thead>

                        <tr>

                            <th>Sl No.</th>

                            <th>Table Name</th>

                            <th>Records</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($results as $index => $row): ?>

                            <tr>

                                <td>
                                    <?= $index + 1; ?>
                                </td>

                                <td>
                                    <?= escape($row['table']); ?>
                                </td>

                                <td>
                                    <?= escape($row['count']); ?>
                                </td>

                                <td class="<?= $row['status'] === 'Connected'
                                    ? 'success'
                                    : 'failed'; ?>">

                                    <?= escape($row['status']); ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="result-message">

                <?php if ($all_working): ?>

                    <p class="success">
                        All database tables are working successfully!
                    </p>

                <?php else: ?>

                    <p class="failed">
                        Some database tables are missing or inaccessible.
                    </p>

                <?php endif; ?>

            </div>

            <div class="back-button">

                <a href="<?= escape(site_url()); ?>"
                   class="btn">

                    Back to Homepage

                </a>

            </div>

        </div>

    </main>

</body>

</html>
<?php

require_once __DIR__ . '/auth.php';


// ========================================
// ALLOWED DASHBOARD TABLES
// ========================================

function dashboard_tables(): array
{
    return [

        'audio_tracks',

        'videos',

        'gallery',

        'concerts',

        'band_members',

        'enquiries'

    ];
}


// ========================================
// COUNT DATABASE RECORDS
// ========================================

function dashboard_count(string $table): ?int
{
    if (!in_array($table, dashboard_tables(), true)) {

        return null;

    }

    try {

        $pdo = admin_db();

        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM `$table`"
        );

        return (int) $stmt->fetchColumn();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        return null;

    }
}


// ========================================
// COUNT UPCOMING CONCERTS
// ========================================

function dashboard_upcoming_concerts(): ?int
{
    try {

        $pdo = admin_db();

        $stmt = $pdo->prepare(

            "SELECT COUNT(*)

             FROM concerts

             WHERE event_date >= ?

             AND event_status = 'scheduled'

             AND status = 1"

        );

        $stmt->execute([date('Y-m-d')]);

        return (int) $stmt->fetchColumn();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        return null;

    }
}


// ========================================
// GET RECENT CONTENT
// ========================================

function dashboard_recent_content(): array
{
    $pdo = admin_db();

    $sources = [

        [
            'table' => 'audio_tracks',
            'label' => 'Audio',
            'icon'  => 'fa-music',
            'page'  => 'audio.php'
        ],

        [
            'table' => 'videos',
            'label' => 'Video',
            'icon'  => 'fa-video',
            'page'  => 'video.php'
        ],

        [
            'table' => 'gallery',
            'label' => 'Gallery',
            'icon'  => 'fa-image',
            'page'  => 'gallery.php'
        ],

        [
            'table' => 'concerts',
            'label' => 'Concert',
            'icon'  => 'fa-calendar-days',
            'page'  => 'concerts.php'
        ]

    ];

    $recent = [];

    foreach ($sources as $source) {

        $table = $source['table'];
        $titleColumn = $table === 'concerts'
    ? 'event_name'
    : 'title';

        try {

            $stmt = $pdo->query(

               "SELECT id, `$titleColumn` AS title, created_at

                FROM `$table`

                ORDER BY created_at DESC, id DESC

                LIMIT 5"

            );

            foreach ($stmt->fetchAll() as $item) {

                $recent[] = [

                    'title' => $item['title'],

                    'type' => $source['label'],

                    'icon' => $source['icon'],

                    'page' => $source['page'],

                    'created_at' => $item['created_at']

                ];

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

        }

    }

    usort($recent, function ($a, $b) {

        return strtotime($b['created_at'])
            <=> strtotime($a['created_at']);

    });

    return array_slice($recent, 0, 8);
}
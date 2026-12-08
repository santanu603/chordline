<?php

require_once __DIR__ . '/../config/database.php';

// ========================================
// Fetch Multiple Records
// ========================================

function db_fetch_all($sql, $params = [])
{
    global $pdo;

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll();
}

// ========================================
// Fetch Single Record
// ========================================

function db_fetch_one($sql, $params = [])
{
    global $pdo;

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetch();
}

// ========================================
// Execute Insert, Update or Delete
// ========================================

function db_execute($sql, $params = [])
{
    global $pdo;

    $stmt = $pdo->prepare($sql);

    return $stmt->execute($params);
}

// ========================================
// Fetch Single Column Value
// ========================================

function db_value($sql, $params = [])
{
    global $pdo;

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchColumn();
}

// ========================================
// Get Last Inserted ID
// ========================================

function db_last_id()
{
    global $pdo;

    return $pdo->lastInsertId();
}
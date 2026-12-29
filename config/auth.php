<?php

// Guards for normal pages

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

function requireRole(array $roles): void
{
    requireLogin();

    if (!in_array($_SESSION['user']['role'], $roles)) {
        http_response_code(403);
        exit('You are not allowed to open this page.');
    }
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
}

// CSRF token for every POST form

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf']) . '">';
}

function checkCsrf(string $token): void
{
    if (!hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Invalid form token. Go back, reload the page and try again.');
    }
}

// Helpers for JSON endpoints

function sendJson(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function requireJsonRole(array $roles): void
{
    if (!isset($_SESSION['user'])) {
        sendJson(['error' => 'Please log in first.'], 401);
    }

    if (!in_array($_SESSION['user']['role'], $roles)) {
        sendJson(['error' => 'You are not allowed to use this.'], 403);
    }
}

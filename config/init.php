<?php
// config/init.php
session_start();
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'utf-8');
}

<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags($data));
}

function calculateToeflScore($percentage) {
    // Simulasi konversi skor 0-100 ke skor TOEFL iBT (0-120)
    return round($percentage * 1.2);
}
?>
<?php

function ensure_session_started() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function is_logged_in() {
    ensure_session_started();
    return isset($_SESSION['user_id']);
}

function require_login() {
    ensure_session_started();
    if (!is_logged_in()) {
        header('Location: auth.php');
        exit;
    }
}

function login_user(array $user) {
    ensure_session_started();
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['role']      = $user['role'];
}

function logout_user() {
    ensure_session_started();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();
}

function current_user() {
    ensure_session_started();
    if (is_logged_in()) {
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role'     => $_SESSION['role'],
        ];
    }
    return null;
}


function redirect_if_logged_in($location = 'index.php') {
    ensure_session_started();
    if (is_logged_in()) {
        header("Location: $location");
        exit;
    }
}
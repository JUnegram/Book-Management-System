<?php
require_once 'session_helper.php';
logout_user();
header('Location: auth.php');
exit;

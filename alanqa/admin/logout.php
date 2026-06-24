<?php
/**
 * Admin logout — clear admin session and return to login.
 */
require_once __DIR__ . '/../includes/db.php';

unset($_SESSION['admin']);
redirect('admin/login.php');

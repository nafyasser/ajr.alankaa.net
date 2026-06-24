<?php
/**
 * Family portal — logout. Clears the family session and returns to login.
 */
require_once __DIR__ . '/../includes/db.php';

unset($_SESSION['family']);
redirect('user/login.php');

<?php
// Central authentication include: starts session and enforces login
require_once __DIR__ . '/config.php';

// Redirect to login if not authenticated
requireLogin();

?>

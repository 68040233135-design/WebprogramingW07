<?php
require_once __DIR__ . "/includes/bootstrap.php";
echo session_status() === PHP_SESSION_ACTIVE ? "Session active" : "Session inactive";
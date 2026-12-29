<?php
require_once __DIR__ . "/includes/bootstrap.php";
echo htmlspecialchars($_SESSION["demo"] ?? "Not set", ENT_QUOTES, "UTF-8");
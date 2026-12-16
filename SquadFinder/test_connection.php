<?php
require_once __DIR__ . '/db_connect.php';
echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>SquadFinder DB Test</title><body style="font-family:Arial;background:#10101c;color:white;padding:2rem"><h1>SquadFinder</h1><p style="color:#4ade80">Successfully connected to MySQL database: ' . htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') . '</p><p><a style="color:#a78bfa" href="index.php">Open SquadFinder</a></p></body></html>';

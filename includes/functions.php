<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function isLoggedIn(){ return isset($_SESSION['user_id']); }
function isAdmin(){ return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin'; }
function rupiah($n){ return "Rp " . number_format((float)$n, 0, ',', '.'); }
function escape($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

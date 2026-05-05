<?php

require_once("session.php");

$user_id    = $_SESSION['user_id'] ?? null;
$user_rol   = $_SESSION['user_rol'] ?? null;
$user_email = $_SESSION['user_email'] ?? null;
$user_serv  = $_SESSION['user_serv'] ?? null;
$user_dep   = $_SESSION['user_dep'] ?? null;
$user_ca    = $_SESSION['user_ca'] ?? null;

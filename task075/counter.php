<?php
session_start();

$count = $_SESSION['visits'] ?? 0;

$_SESSION['visits'] = ++$count;

echo $_SESSION['visits'];

// session_destroy();
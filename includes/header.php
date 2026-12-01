<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Formula 1 - Tiket Booking';
$currentPage = $currentPage ?? 'dashboard';
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="dist/styles.css" />
  </head>
  <body class="bg-gray-50">
    <div class="flex h-screen">
      <?php require __DIR__ . '/sidebar.php'; ?>
      <main class="flex-1 overflow-auto">

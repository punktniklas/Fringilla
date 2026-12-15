<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#4B7195">
  <title><?php echo htmlspecialchars($pageTitle ?? ''); ?></title>
  <link rel="stylesheet" href="fringilla.css?v=<?php echo filemtime(__DIR__ . '/fringilla.css'); ?>">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<div class="layout">
  <header id="top">
    <?php require 'top.php'; ?>
    <button type="button" id="menu-toggle" aria-controls="menu" aria-expanded="false">Meny</button>
  </header>
  <nav id="menu">
    <?php require 'menu.php'; ?>
  </nav>
  <main id="main">

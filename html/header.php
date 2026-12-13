<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($pageTitle ?? ''); ?></title>
  <link rel="stylesheet" media="screen" href="fringilla.css">
</head>
<body>
<div class="layout">
  <header id="top">
    <?php require 'top.php'; ?>
  </header>
  <nav id="menu">
    <?php require 'menu.php'; ?>
  </nav>
  <main id="main">

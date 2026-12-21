<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($judul) ?> - Escobar POS</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?= isset($kelas) ? $kelas : '' ?>">
<div class="app">
<?php if (!empty($kembali)) { ?>
  <div class="topbar noprint"><a href="<?= e($kembali) ?>">&larr;</a><span><?= e($judul) ?></span></div>
<?php } ?>

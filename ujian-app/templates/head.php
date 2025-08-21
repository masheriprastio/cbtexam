<?php
require_once __DIR__ . '/../config/config.php';
$title = $title ?? $APP_NAME;
?><!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= esc($APP_BASE) ?>/../assets/style.css">
</head>

<body>
    <div class="wrap">
        <div class="card">
            <?php include __DIR__ . '/header.php'; ?>
            <div style="padding:14px">
                <?php include __DIR__ . '/flash.php'; ?>
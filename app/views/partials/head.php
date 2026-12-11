<?php
$pageTitle = $title ?? 'MADA PIECE';
$pageBodyClass = $bodyClass ?? '';
$styleSheet = $css ?? '/assets/css/auth.css';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($styleSheet) ?>">
</head>
<body class="<?= e($pageBodyClass) ?>">

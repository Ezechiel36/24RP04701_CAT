<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
$appName = $config['app']['name'];
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($appName); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo e(base_url('/assets/css/style.css')); ?>" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
<main class="flex-shrink-0 py-4">
  <div class="container">

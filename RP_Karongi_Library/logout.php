<?php
require __DIR__ . '/includes/functions.php';
session_destroy();
header('Location: ' . base_url('/login.php?msg=Logged+out'));
exit;

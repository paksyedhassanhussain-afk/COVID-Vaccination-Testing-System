<?php
session_start();
include 'includes/session.php';

session_destroy();
header("Location: index.php");
?>

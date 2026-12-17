<?php require '../config/app.php';auth();audit('Logged out');session_destroy();go('/index.php');

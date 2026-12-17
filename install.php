<?php require 'config/app.php';check();
if(q('SELECT COUNT(*) FROM users')->fetchColumn())exit('Already installed.');
if($_POST&&strlen($_POST['p'])>=8){q('INSERT INTO users(full_name,username,password,role_id) VALUES(?,?,?,1)',['Super Admin','admin',password_hash($_POST['p'],PASSWORD_DEFAULT)]);go('/index.php');}?>
<form method="post"><?=csrf()?>Choose a password for "admin" (8+ characters): <input type="password" name="p" minlength="8" required><button>Create</button></form>

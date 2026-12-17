<?php require 'config/app.php';check();$err='';
if($_POST){$u=q('SELECT * FROM users WHERE username=? AND is_active=1',[$_POST['u']])->fetch();
if($u&&password_verify($_POST['p'],$u['password'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];audit('Logged in');go('/dashboard/index.php');}sleep(1);$err='Wrong username or password.';}?>
<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<body style="background:#0f1f45"><form method="post" class="card p-4 mx-auto mt-5" style="max-width:360px"><h1 class="h4">School Management System</h1><?=csrf()?><div class="text-danger"><?=$err?></div>
<input name="u" class="form-control my-2" placeholder="Username" required><input name="p" type="password" class="form-control my-2" placeholder="Password" required><button class="btn btn-primary">Log in</button><small class="mt-2">Forgot your password? Ask the administrator to reset it.</small></form>

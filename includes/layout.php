<?php
function top($title){global $me;$s=q('SELECT name FROM school_settings')->fetchColumn();$mods=require __DIR__.'/../modules/config.php';?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?=BASE?>/assets/css/app.css" rel="stylesheet">
<nav id="side" class="collapse d-lg-block"><h5><?=h($s)?></h5><a href="<?=BASE?>/dashboard/index.php">Dashboard</a>
<?php if(in_array($me['role_id'],[1,2,3]))echo '<a href="'.BASE.'/attendance/index.php">Attendance</a>';
$g='';foreach($mods as $k=>$m){if(!in_array($me['role_id'],$m['roles']))continue;if($g!==$m['group']){$g=$m['group'];echo "<small>$g</small>";}echo '<a href="'.BASE."/modules/index.php?m=$k\">{$m['title']}</a>";}?></nav>
<main><header class="d-flex gap-2 align-items-center mb-3"><button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="collapse" data-bs-target="#side">Menu</button><h1 class="h4 me-auto mb-0"><?=h($title)?></h1><span><?=h($me['full_name'])?></span><a href="<?=BASE?>/authentication/password.php">Password</a><a href="<?=BASE?>/authentication/logout.php">Log out</a></header>
<?php }
function bottom(){echo '</main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';}

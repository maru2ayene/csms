<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
date_default_timezone_set('Africa/Addis_Ababa');
define('BASE','/csms');
$db=new PDO('mysql:host=localhost;dbname=csms;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$db->exec("SET time_zone='+03:00'");
function q($s,$p=[]){global $db;$x=$db->prepare($s);$x->execute($p);return $x;}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES);}
function csrf(){$_SESSION['t']??=bin2hex(random_bytes(16));return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">';}
function check(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['t']??'',$_POST['t']??'')){http_response_code(403);exit('Session expired. Reload the page.');}}
function audit($a){q('INSERT INTO audit_logs(user_id,action) VALUES(?,?)',[$_SESSION['uid']??null,$a]);}
function go($p){header('Location: '.BASE.$p);exit;}
function auth($roles=null){global $me;$me=q('SELECT * FROM users WHERE id=? AND is_active=1',[$_SESSION['uid']??0])->fetch();if(!$me)go('/index.php');if($roles&&!in_array($me['role_id'],$roles)){http_response_code(403);exit('You do not have access to this page.');}check();return $me;}

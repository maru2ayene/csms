<?php require '../config/app.php';require '../includes/layout.php';
$mods=require 'config.php';$k=$_GET['m']??'';$m=$mods[$k]??exit('Unknown module');auth($m['roles']);
$t=$m['table'];$F=$m['fields'];$id=(int)($_GET['id']??0);$err='';$url="/modules/index.php?m=$k";
if($_SERVER['REQUEST_METHOD']==='POST'){try{
 if(isset($_POST['del'])){$d=(int)$_POST['del'];if($m['fixed']||($t==='users'&&$d==$me['id']))throw new Exception('This record cannot be deleted.');q("DELETE FROM $t WHERE id=?",[$d]);audit("Deleted $t #$d");go($url);}
 $v=[];foreach($F as $n=>[$l,$type,$o,$req]){$x=trim($_POST[$n]??'');
  if($type==='password'){if($x===''&&$id)continue;if(strlen($x)<8)throw new Exception('Password needs 8+ characters.');$x=password_hash($x,PASSWORD_DEFAULT);}
  elseif($req&&$x==='')throw new Exception("$l is required.");
  if($type==='number'&&$x!==''&&(!is_numeric($x)||$x<0))throw new Exception("$l must be zero or more.");
  if($type==='email'&&$x!==''&&!filter_var($x,FILTER_VALIDATE_EMAIL))throw new Exception('Enter a valid email.');
  $v[$n]=$x===''?null:$x;}
 if($t==='users'&&$id==$me['id']&&($v['role_id']!=1||!$v['is_active']))throw new Exception('You cannot remove your own access.');
 if($t==='academic_years'){if($v['end_date']<=$v['start_date'])throw new Exception('End date must be after start date.');}
 if($t==='student_fees'&&$v['discount']>$v['amount'])throw new Exception('Discount exceeds the amount.');
 $db->beginTransaction();
 if($t==='payments'){$due=q('SELECT amount-discount FROM student_fees WHERE id=? FOR UPDATE',[$v['student_fee_id']])->fetchColumn();$paid=q('SELECT COALESCE(SUM(amount),0) FROM payments WHERE student_fee_id=? AND id<>?',[$v['student_fee_id'],$id])->fetchColumn();if($v['amount']<=0||$v['amount']>$due-$paid+0.001)throw new Exception('Amount must be above 0 and within the balance of '.number_format($due-$paid,2).' ETB.');}
 if($t==='academic_years'&&$v['is_active'])q('UPDATE academic_years SET is_active=0');
 $c=array_keys($v);
 if($id){q("UPDATE $t SET ".implode(',',array_map(fn($n)=>"$n=?",$c))." WHERE id=?",[...array_values($v),$id]);$new=$id;}
 else{if($m['fixed'])throw new Exception('Choose Edit instead.');q("INSERT INTO $t(".implode(',',$c).") VALUES(".rtrim(str_repeat('?,',count($c)),',').")",array_values($v));$new=$db->lastInsertId();
  if($t==='students')q('UPDATE students SET student_code=? WHERE id=?',[sprintf('STU-%s-%04d',date('Y'),$new),$new]);}
 audit(($id?'Updated':'Created')." $t #$new");$db->commit();go($url);
}catch(PDOException $e){if($db->inTransaction())$db->rollBack();$err='Could not save or delete. The value may be a duplicate, or the record is in use.';}
catch(Exception $e){if($db->inTransaction())$db->rollBack();$err=$e->getMessage();}}
$opt=[];foreach($F as $n=>$f)if($f[1]==='ref')$opt[$n]=q($f[2])->fetchAll(PDO::FETCH_KEY_PAIR);elseif($f[1]==='select')$opt[$n]=$f[2];
$row=$_POST?:($id?q("SELECT * FROM $t WHERE id=?",[$id])->fetch():[]);
$cols=array_filter($F,fn($f)=>$f[1]!=='password');$s=$_GET['s']??'';$sort=isset($cols[$_GET['sort']??''])?$_GET['sort']:'id';$dir=($_GET['dir']??'')==='asc'?'asc':'desc';$p=max(1,(int)($_GET['p']??1));
$find=array_keys(array_filter($cols,fn($f)=>!in_array($f[1],['ref','select'])));if($t==='students')$find[]='student_code';
$w=$s!==''&&$find?'WHERE CONCAT_WS(" ",'.implode(',',$find).') LIKE ?':'';$a=$w?["%$s%"]:[];
$total=q("SELECT COUNT(*) FROM $t $w",$a)->fetchColumn();$rows=q("SELECT * FROM $t $w ORDER BY $sort $dir LIMIT 10 OFFSET ".(($p-1)*10),$a)->fetchAll();
$link=fn($x)=>'?'.h(http_build_query($x+['m'=>$k,'s'=>$s,'sort'=>$sort,'dir'=>$dir]));
top($m['title']);if($err)echo '<div class="alert alert-danger">'.h($err).'</div>';
if(!$m['fixed']||$id){?><form method="post" class="card p-3 mb-3"><?=csrf()?><div class="row g-2"><?php foreach($F as $n=>[$l,$type,$o,$req]){echo '<label class="col-md-4">'.h($l);
if(isset($opt[$n])){echo "<select class='form-select' name='$n'>".($req?'':'<option value="">None</option>');foreach($opt[$n] as $ov=>$ol)echo '<option value="'.h($ov).'"'.((string)($row[$n]??'')===(string)$ov?' selected':'').'>'.h($ol).'</option>';echo '</select>';}
else echo "<input class='form-control' type='$type' ".($type==='number'?"step='0.01' min='0' ":'')."name='$n' value=\"".($type==='password'?'':h($row[$n]??''))."\"".($req?' required':'').">";echo '</label>';}?></div><div class="mt-2"><button class="btn btn-primary"><?=$id?'Save changes':'Add record'?></button> <?php if($id)echo "<a href='?m=$k'>Cancel</a>";?></div></form><?php }?>
<form class="d-flex gap-2 mb-2"><input type="hidden" name="m" value="<?=h($k)?>"><input class="form-control" name="s" value="<?=h($s)?>" placeholder="Search"><button class="btn btn-outline-primary">Search</button></form>
<div class="card table-responsive"><table class="table mb-0"><tr><?php if($t==='students')echo '<th>Student ID</th>';foreach($cols as $n=>$f)echo '<th><a href="'.$link(['sort'=>$n,'dir'=>$dir==='asc'?'desc':'asc']).'">'.h($f[0]).'</a></th>';?><th></th></tr>
<?php foreach($rows as $r){echo '<tr>';if($t==='students')echo '<td>'.h($r['student_code']).'</td>';foreach($cols as $n=>$f)echo '<td>'.h($opt[$n][$r[$n]??'']??$r[$n]).'</td>';echo "<td class='text-nowrap'><a href='?m=$k&id={$r['id']}'>Edit</a>";if(!$m['fixed'])echo " <form method='post' class='d-inline' onsubmit=\"return confirm('Delete this record?')\">".csrf()."<button class='btn btn-link text-danger p-0' name='del' value='{$r['id']}'>Delete</button></form>";echo '</td></tr>';}?></table></div>
<p class="mt-2"><?=$total?> records. Page <?=$p?>. <?php if($p>1)echo '<a href="'.$link(['p'=>$p-1]).'">Previous</a> ';if($p*10<$total)echo '<a href="'.$link(['p'=>$p+1]).'">Next</a>';bottom();

<?php require 'inc.php';$me=uid();if(!has('employers'))go('setup.php?r=employer');
$types=['Full time','Part time','Casual','Contract','Temporary','Internship','Volunteer','Other'];$places=['On-site','Hybrid','Remote'];
$id=(int)($_GET['id']??0);$err='';
if(isset($_POST['del'])){q('UPDATE jobs SET deleted=1 WHERE id=? AND employer_id=?',[(int)$_POST['del'],$me]);go('jobs.php');}
$j=$id?q('SELECT * FROM jobs WHERE id=? AND employer_id=? AND deleted=0',[$id,$me])->fetch():[];
if($id&&!$j)go('jobs.php');
$f=['title'=>'Job title','experience'=>'Experience required (years)','salary'=>'Expected salary','location'=>'Job location','lat'=>'Latitude','lng'=>'Longitude'];
if($_POST){
 $v=[];foreach([...array_keys($f),'emp_type','job_type','workplace','description'] as $k)$v[$k]=trim($_POST[$k]??'');
 foreach($f as $k=>$l)if($v[$k]===''||(in_array($k,['experience','salary'])&&!ctype_digit($v[$k]))||(in_array($k,['lat','lng'])&&!is_numeric($v[$k])))$err="Enter a valid ".strtolower($l).".";
 if(!in_array($v['emp_type'],$types)||!in_array($v['job_type'],$types)||!in_array($v['workplace'],$places))$err='Choose a valid type.';
 if(!$err){
  if($id){q('UPDATE jobs SET '.implode(',',array_map(fn($k)=>"$k=?",array_keys($v))).' WHERE id=? AND employer_id=?',[...array_values($v),$id,$me]);$_SESSION['msg']='Job updated successfully!';}
  else{q('INSERT INTO jobs(employer_id,'.implode(',',array_keys($v)).') VALUES(?'.str_repeat(',?',count($v)).')',[$me,...array_values($v)]);$_SESSION['msg']='Job created successfully!';}
  go('jobs.php');
 }
 $j=$v;
}
$co=q('SELECT company FROM employers WHERE user_id=?',[$me])->fetchColumn();
top('Post job');echo '<h1>'.($id?'Edit Job Details':'Post a job').'</h1><p class="ok">'.e($_SESSION['msg']??'').'</p><p class="err">'.e($err).'</p>';unset($_SESSION['msg']);?>
<form method="post" class="card"><?=csrf()?><label>Company<input value="<?=e($co)?>" disabled></label>
<?php foreach(array_slice($f,0,4) as $k=>$l)echo "<label>$l<input name=\"$k\" required maxlength=\"255\" value=\"".e($j[$k]??'').'"></label>';
map($j['lat']??'',$j['lng']??'');?>
<label>Employment type<select name="emp_type"><?=opts($types,$j['emp_type']??'')?></select></label>
<label>Job type<select name="job_type"><?=opts($types,$j['job_type']??'')?></select></label>
<label>Workplace type<select name="workplace"><?=opts($places,$j['workplace']??'')?></select></label>
<label>Description<textarea name="description" maxlength="2000"><?=e($j['description']??'')?></textarea></label>
<button><?=$id?'Update Job':'Post job'?></button></form>
<?php foreach(q('SELECT id,title FROM jobs WHERE employer_id=? AND deleted=0',[$me]) as $x):?>
<div class="card"><b><?=e($x['title'])?></b><a href="?id=<?=$x['id']?>">Edit</a><form method="post" onsubmit="return confirm('Are you sure you want to delete this job?')"><?=csrf()?><button class="alt" name="del" value="<?=$x['id']?>">Delete</button></form></div>
<?php endforeach?>

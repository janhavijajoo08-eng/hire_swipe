<?php require 'inc.php';uid();
if(isset($_GET['switch'])){$to=($_SESSION['role']??'')==='employer'?'seeker':'employer';if(has($to.'s')){role($to);go('home.php');}go("setup.php?r=$to&new=1");}
$r=$_GET['r']??'';
if(!in_array($r,['employer','seeker'])){top('Choose role');echo '<h1>What brings you here?</h1><a class="btn" href="?r=employer">Looking for an Employee</a><a class="btn alt" href="?r=seeker">Looking for Work</a>';exit;}
$ind=q('SELECT name FROM industries WHERE deleted=0')->fetchAll(PDO::FETCH_COLUMN);
$steps=$r==='employer'
?['company'=>'Company name','location'=>'Location','industry'=>'Industry','position'=>'Your position','emp_type'=>'Employment type','salary'=>'Salary','detail'=>'Job detail','picture'=>'Company logo']
:['name'=>'Name','age'=>'Age','location'=>'Location','nationality'=>'Nationality','qualification'=>'Qualification','tickets'=>'Tickets (one per line, up to 5)','experience'=>'Experience (years)','salary'=>'Expected salary','emp_type'=>'Employment type','industry'=>'Industries','picture'=>'Profile picture','cv'=>'CV (PDF, up to 5 MB)'];
$keys=array_keys($steps);$d=&$_SESSION['w'][$r];$d??=[];
$i=max(0,min((int)($_GET['s']??0),count(array_diff_key($d,['lat'=>1,'lng'=>1])),count($keys)-1));$k=$keys[$i];$err='';
if($_POST){
 $v=$_POST['v']??'';
 if($k==='picture'||$k==='cv'){
  $f=$_FILES['v']??null;$v='';
  if($f&&$f['error']===0){
   $mime=mime_content_type($f['tmp_name']);$n=bin2hex(random_bytes(12));
   if($k==='cv'&&$mime==='application/pdf'&&$f['size']<=5242880){$v="$n.pdf";move_uploaded_file($f['tmp_name'],"uploads/$v");}
   elseif($k==='picture'&&in_array($mime,['image/jpeg','image/png'])&&$f['size']<=8388608){
    $im=imagecreatefromstring(file_get_contents($f['tmp_name']));$s=min(imagesx($im),imagesy($im));
    $o=imagecreatetruecolor(600,600);imagefill($o,0,0,imagecolorallocate($o,255,255,255));
    imagecopyresampled($o,$im,0,0,(imagesx($im)-$s)>>1,(imagesy($im)-$s)>>1,600,600,$s,$s);$v="$n.jpg";imagejpeg($o,"uploads/$v",85);}
  }
 }elseif($k==='industry'&&$r==='seeker'){$v=implode(', ',array_intersect($ind,(array)$v));}
 else $v=trim(is_string($v)?$v:'');
 $bad=$v===''||(in_array($k,['age','experience','salary'])&&!ctype_digit($v))
  ||($k==='industry'&&$r==='employer'&&!in_array($v,$ind))
  ||($k==='emp_type'&&!in_array($v,$r==='employer'?['Full time','Part time','Internship']:['Full time','Half time','Casual']))
  ||($k==='tickets'&&count(explode("\n",$v))>5)||(!in_array($k,['detail','tickets','industry'])&&strlen($v)>255);
 if($k==='location'&&(!is_numeric($_POST['lat']??'')||!is_numeric($_POST['lng']??'')))$bad=true;
 if($bad)$err='Enter a valid '.strtolower($steps[$k]).'.';
 elseif($k==='experience'&&$v>=$d['age'])$err='Experience should be less than age';
 else{
  $d[$k]=$v;if($k==='location'){$d['lat']=$_POST['lat'];$d['lng']=$_POST['lng'];}
  if($i<count($keys)-1)go("?r=$r&s=".($i+1));
  if($r==='seeker'&&$d['experience']>=$d['age'])go("?r=$r&s=6");
  $cols=array_keys($d);$up=implode(',',array_map(fn($c)=>"$c=VALUES($c)",$cols));
  q("INSERT INTO {$r}s(user_id,".implode(',',$cols).") VALUES(?".str_repeat(',?',count($cols)).") ON DUPLICATE KEY UPDATE $up",array_merge([uid()],array_values($d)));
  unset($_SESSION['w'][$r]);role($r);go('home.php');
 }
}
$val=$d[$k]??'';top('Setup');?>
<?php if(isset($_GET['new']))echo '<p class="err">Please create '.($r==='employer'?'employer':'employee').'</p>';?>
<progress max="<?=count($keys)?>" value="<?=$i+1?>"></progress>
<form method="post" enctype="multipart/form-data" class="card" action="?r=<?=$r?>&s=<?=$i?>"><?=csrf()?><h1><?=e($steps[$k])?></h1><p class="err"><?=e($err)?></p>
<?php if($k==='industry'&&$r==='seeker'){foreach($ind as $n)echo '<label class="check"><input type="checkbox" name="v[]" value="'.e($n).'"> '.e($n).'</label>';}
elseif($k==='industry')echo '<select name="v">'.opts($ind,$val).'</select>';
elseif($k==='emp_type')echo '<select name="v">'.opts($r==='employer'?['Full time','Part time','Internship']:['Full time','Half time','Casual'],$val).'</select>';
elseif($k==='detail'||$k==='tickets')echo '<textarea name="v" rows="5" maxlength="1000" required>'.e($val).'</textarea>';
elseif($k==='picture'||$k==='cv')echo '<input type="file" name="v" required accept="'.($k==='cv'?'.pdf':'image/jpeg,image/png').'">';
else echo '<input name="v" required maxlength="255" value="'.e($val).'" type="'.(in_array($k,['age','experience','salary'])?'number" min="0':'text').'">';
if($k==='location')map($d['lat']??'',$d['lng']??'');?>
<button><?=$i<count($keys)-1?'Next':'Finish'?></button><?php if($i):?><a href="?r=<?=$r?>&s=<?=$i-1?>">Back</a><?php endif?></form>

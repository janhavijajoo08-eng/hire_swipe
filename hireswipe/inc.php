<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
set_exception_handler(function($x){error_log($x);exit('Something went wrong please try again later.');});
$c=require __DIR__.'/config.php';
$db=new PDO($c['dsn'],$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function q($s,$p=[]){global $db;$x=$db->prepare($s);$x->execute($p);return $x;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function go($u){header("Location: $u");exit;}
function csrf(){$_SESSION['t']??=bin2hex(random_bytes(16));return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">';}
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['t']??'',$_POST['t']??'')){http_response_code(403);exit('Please reload the page and try again.');}
function uid(){return $_SESSION['uid']??go('index.php');}
function has($t){return (bool)q("SELECT 1 FROM $t WHERE user_id=?",[uid()])->fetch();}
function role($r){$_SESSION['role']=$r;}
function home(){if(has('employers')){role('employer');go('home.php');}if(has('seekers')){role('seeker');go('home.php');}go('setup.php');}
function opts($a,$sel=''){$h='';foreach($a as $v)$h.='<option'.($v==$sel?' selected':'').'>'.e($v).'</option>';return $h;}
function top($title){$r=$_SESSION['role']??'';
 echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | HireSwipe</title><link rel="stylesheet" href="style.css"><header><b>HireSwipe</b>';
 if($r){echo '<nav><a href="home.php">Home</a>'.($r==='employer'?'<a href="jobs.php">Post job</a>':'').'<a href="interviews.php">Interviews</a><a href="setup.php?switch=1">Switch user</a><a href="index.php?out=1">Sign out</a></nav>';}
 echo '</header><main>';}
function map($a,$b){?>
<div id="map"></div><p>Tap the map to drop your pin.</p><input type="hidden" name="lat" id="lat" value="<?=e($a)?>"><input type="hidden" name="lng" id="lng" value="<?=e($b)?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"><script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>const m=L.map('map').setView([23.02,72.57],10);L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(m);let p=lat.value?L.marker([lat.value,lng.value]).addTo(m):null;if(p)m.setView(p.getLatLng(),13);m.on('click',x=>{p?p.setLatLng(x.latlng):p=L.marker(x.latlng).addTo(m);lat.value=x.latlng.lat;lng.value=x.latlng.lng})</script>
<?php }

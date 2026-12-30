<?php require 'inc.php';
if(isset($_GET['out'])){session_destroy();go('index.php');}
if(isset($_SESSION['uid']))home();
$up=isset($_GET['signup']);$err='';
if($_POST){
 $m=trim($_POST['email']??'');$p=$_POST['password']??'';$ph=trim($_POST['phone']??'');
 if(!filter_var($m,FILTER_VALIDATE_EMAIL))$err='Enter a valid email.';
 elseif($up&&!preg_match('/^\+?\d{8,15}$/',$ph))$err='Enter a valid phone number.';
 elseif($p==='')$err='Enter a valid password.';
 elseif($up&&$p!==($_POST['confirm']??''))$err='Enter a valid confirm password.';
 else{
  $u=q('SELECT * FROM users WHERE email=? AND deleted=0',[$m])->fetch();
  if($up&&$u)$err='That email already has an account. Sign in instead.';
  elseif($up){q('INSERT INTO users(email,phone,password) VALUES(?,?,?)',[$m,$ph,password_hash($p,PASSWORD_DEFAULT)]);session_regenerate_id(true);$_SESSION['uid']=$db->lastInsertId();home();}
  elseif($u&&password_verify($p,$u['password'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];home();}
  else $err='Email or password is incorrect.';
 }
}
top($up?'Sign up':'Sign in');?>
<h1><?=$up?'Create your account':'Welcome back'?></h1><p>Efficient recruitment processes</p>
<form method="post" class="card"><?=csrf()?><p class="err"><?=e($err)?></p>
<label>Email<input name="email" type="email" required value="<?=e($_POST['email']??'')?>"></label>
<?php if($up):?><label>Phone number<input name="phone" type="tel" required></label><?php endif?>
<label>Password<input name="password" type="password" required></label>
<?php if($up):?><label>Confirm password<input name="confirm" type="password" required></label><?php endif?>
<button><?=$up?'Sign up':'Sign in'?></button>
<a href="index.php<?=$up?'':'?signup=1'?>"><?=$up?'I already have an account':'Create an account'?></a></form>

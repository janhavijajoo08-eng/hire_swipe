<?php require 'inc.php';$me=uid();$emp=($_SESSION['role']??'')==='employer';
$jobs=$emp?q('SELECT id,title FROM jobs WHERE employer_id=? AND deleted=0 ORDER BY id DESC',[$me])->fetchAll():[];
$sel=(int)($_GET['job']??($jobs[0]['id']??0));
if($_POST){
 $job=(int)$_POST['job'];$seek=$emp?(int)$_POST['seeker']:$me;$like=$_POST['like']==='1'?1:0;
 $ok=q('SELECT 1 FROM jobs WHERE id=? AND deleted=0'.($emp?' AND employer_id=?':''),$emp?[$job,$me]:[$job])->fetch();
 if($ok){
  $col=$emp?'employer_liked':'seeker_liked';
  q("INSERT INTO interests(job_id,seeker_id,$col) VALUES(?,?,?) ON DUPLICATE KEY UPDATE $col=VALUES($col)",[$job,$seek,$like]);
  q('UPDATE interests SET link=? WHERE job_id=? AND seeker_id=? AND seeker_liked=1 AND employer_liked=1 AND link IS NULL',['https://meet.jit.si/HireSwipe-'.bin2hex(random_bytes(10)),$job,$seek]);
 }
 go('home.php?job='.$job);
}
if($emp){$c=$sel?q('SELECT s.* FROM seekers s WHERE s.deleted=0 AND s.user_id<>? AND NOT EXISTS(SELECT 1 FROM interests i JOIN jobs j ON j.id=i.job_id WHERE i.seeker_id=s.user_id AND j.employer_id=? AND (i.employer_liked=0 OR (i.job_id=? AND i.employer_liked=1))) LIMIT 1',[$me,$me,$sel])->fetch():false;}
else $c=q('SELECT j.*,e.company,e.picture FROM jobs j JOIN employers e ON e.user_id=j.employer_id WHERE j.deleted=0 AND j.employer_id<>? AND NOT EXISTS(SELECT 1 FROM interests i WHERE i.job_id=j.id AND i.seeker_id=? AND i.seeker_liked IS NOT NULL) ORDER BY j.id DESC LIMIT 1',[$me,$me])->fetch();
top('Home');
if($emp&&!$jobs){echo '<h1>Post your first job</h1><p>Candidates appear once you have a job.</p><a class="btn" href="jobs.php">Post job</a>';exit;}
if($emp){echo '<form><label>Hiring for<select name="job" onchange="this.form.submit()">';foreach($jobs as $j)echo '<option value="'.$j['id'].'"'.($j['id']==$sel?' selected':'').'>'.e($j['title']).'</option>';echo '</select></label></form>';}
if(!$c){echo '<h1>No data found</h1><p>Check back soon for new cards.</p>';exit;}?>
<article class="card swipe"><img src="uploads/<?=e($c['picture'])?>" alt="">
<?php if($emp):?><h1><?=e($c['name'])?>, <?=e($c['age'])?></h1><p><?=e($c['industry'])?></p>
<?php else:?><h1><?=e($c['title'])?></h1><p><?=e($c['company'])?></p><?php endif?>
<p><?=e($c['emp_type'])?><br>Experience: <?=e($c['experience'])?> years<br>Salary: <?=number_format($c['salary'])?></p>
<form method="post" class="row"><?=csrf()?><input type="hidden" name="job" value="<?=$emp?$sel:$c['id']?>"><input type="hidden" name="seeker" value="<?=$emp?$c['user_id']:''?>">
<button class="alt" name="like" value="0">Reject</button><button name="like" value="1">Accept</button></form></article>

<?php require 'inc.php';$me=uid();$emp=($_SESSION['role']??'')==='employer';
$rows=q('SELECT i.link,j.title,'.($emp?'s.name n,s.picture p':'e.company n,e.picture p').' FROM interests i JOIN jobs j ON j.id=i.job_id JOIN seekers s ON s.user_id=i.seeker_id JOIN employers e ON e.user_id=j.employer_id WHERE i.link IS NOT NULL AND '.($emp?'j.employer_id':'i.seeker_id').'=?',[$me])->fetchAll();
top('Interviews');echo '<h1>Schedule</h1>';if(!$rows)echo '<p>No data found</p>';
foreach($rows as $x)echo '<div class="card row"><img class="av" src="uploads/'.e($x['p']).'" alt=""><div><b>'.e($x['n']).'</b><br>'.e($x['title']).'</div><a class="btn" target="_blank" rel="noopener" href="'.e($x['link']).'">Join</a></div>';

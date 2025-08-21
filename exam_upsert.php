<?php
require __DIR__.'/db.php';
if($_SERVER['REQUEST_METHOD']==='OPTIONS'){ header('Access-Control-Allow-Origin:*'); header('Access-Control-Allow-Headers: Content-Type'); exit; }
header('Access-Control-Allow-Origin:*');
if($_SERVER['REQUEST_METHOD']!=='POST'){ json_response(['ok'=>false,'error'=>'Method not allowed'],405); }
$payload=json_decode(file_get_contents('php://input')?:'null',true) ?: $_POST;
$code=trim($payload['code']??''); $title=trim($payload['title']??'');
$subject=trim($payload['subject']??''); $dur=(int)($payload['duration_min']??0); $ma=(int)($payload['max_alerts']??3); $mv=(int)($payload['max_violations']??2); $active=(int)($payload['active']??1);
if($code===''||$title===''){ json_response(['ok'=>false,'error'=>'code & title wajib'],422); }


// INSERT ... ON DUPLICATE KEY UPDATE (mysqli)
$stmt=$mysqli->prepare("INSERT INTO exams(code,title,subject,duration_min,max_alerts,max_violations,active) VALUES(?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title), subject=VALUES(subject), duration_min=VALUES(duration_min), max_alerts=VALUES(max_alerts), max_violations=VALUES(max_violations), active=VALUES(active)");
$stmt->bind_param('sssiiii',$code,$title,$subject,$dur,$ma,$mv,$active);
$ok=$stmt->execute();
if(!$ok){ json_response(['ok'=>false,'error'=>$stmt->error],500); }
json_response(['ok'=>true]);
?>
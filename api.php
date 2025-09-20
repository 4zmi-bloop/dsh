<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');
require_once __DIR__.'/db.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');
function json_ok($data){ echo json_encode(['ok'=>true,'data'=>$data], JSON_UNESCAPED_UNICODE); exit; }
function json_err($msg,$code=400){ http_response_code($code); echo json_encode(['ok'=>false,'error'=>$msg], JSON_UNESCAPED_UNICODE); exit; }

// SERVICES list
if ($action === 'list') {
  $q = trim($_GET['q'] ?? ''); $dharma = $_GET['dharma'] ?? 'all';
  $sql = "SELECT id, name, dharma, tag, description, url, accent, icon FROM services WHERE 1=1";
  $params = []; $types = "";
  if ($q !== ''){ $sql.=" AND (LOWER(name) LIKE ? OR LOWER(description) LIKE ? OR LOWER(tag) LIKE ?)"; $kw='%'.mb_strtolower($q,'UTF-8').'%' ; $params=[$kw,$kw,$kw]; $types="sss"; }
  if ($dharma !== 'all'){ $sql.=" AND dharma = ?"; $params[]=$dharma; $types.="s"; }
  $sql.=" ORDER BY created_at DESC, id DESC";
  if ($stmt=$mysqli->prepare($sql)){ if(!empty($params)) $stmt->bind_param($types, ...$params); $stmt->execute(); $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); json_ok($rows); }
  else json_err('Query error: '.$mysqli->error,500);
}

// SERVICES create/update/delete
if ($action==='create' || $action==='update'){
  $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
  $name=trim($input['name']??''); $dharma=$input['dharma']??''; $tag=trim($input['tag']??''); $description=trim($input['description']??''); $url=trim($input['url']??''); $accent=$input['accent']??'accent-1'; $icon=trim($input['icon']??'globe');
  if ($name==='' || $dharma==='') json_err('Nama dan Dharma wajib diisi.');
  if ($action==='create'){ $stmt=$mysqli->prepare("INSERT INTO services(name,dharma,tag,description,url,accent,icon) VALUES(?,?,?,?,?,?,?)"); $stmt->bind_param("sssssss",$name,$dharma,$tag,$description,$url,$accent,$icon); if(!$stmt->execute()) json_err('Gagal menambah: '.$stmt->error,500); json_ok(['id'=>$mysqli->insert_id]); }
  else { $id=intval($input['id']??0); if($id<=0) json_err('ID tidak valid'); $stmt=$mysqli->prepare("UPDATE services SET name=?, dharma=?, tag=?, description=?, url=?, accent=?, icon=? WHERE id=?"); $stmt->bind_param("sssssssi",$name,$dharma,$tag,$description,$url,$accent,$icon,$id); if(!$stmt->execute()) json_err('Gagal mengubah: '.$stmt->error,500); json_ok(['updated'=>true]); }
}
if ($action==='delete'){ $input=json_decode(file_get_contents('php://input'), true) ?: $_POST; $id=intval($input['id']??0); if($id<=0) json_err('ID tidak valid'); $stmt=$mysqli->prepare("DELETE FROM services WHERE id=?"); $stmt->bind_param("i",$id); if(!$stmt->execute()) json_err('Gagal menghapus: '.$stmt->error,500); json_ok(['deleted'=>true]); }

// FAQ list/create/update/delete
if ($action==='faq_list'){
  $q=trim($_GET['q']??''); $sql="SELECT id,question,answer,category FROM faq WHERE 1=1"; $params=[];$types="";
  if ($q!==''){ $sql.=" AND (LOWER(question) LIKE ? OR LOWER(answer) LIKE ? OR LOWER(category) LIKE ?)"; $kw='%'.mb_strtolower($q,'UTF-8').'%'; $params=[$kw,$kw,$kw]; $types="sss"; }
  $sql.=" ORDER BY created_at DESC, id DESC";
  if ($stmt=$mysqli->prepare($sql)){ if(!empty($params)) $stmt->bind_param($types, ...$params); $stmt->execute(); $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); json_ok($rows); } else json_err('Query error: '.$mysqli->error,500);
}
if ($action==='faq_create' || $action==='faq_update'){
  $input=json_decode(file_get_contents('php://input'), true) ?: $_POST;
  $q=trim($input['question']??''); $a=trim($input['answer']??''); $c=trim($input['category']??'');
  if ($q==='' || $a==='') json_err('Pertanyaan & Jawaban wajib diisi.');
  if ($action==='faq_create'){ $stmt=$mysqli->prepare("INSERT INTO faq(question,answer,category) VALUES(?,?,?)"); $stmt->bind_param("sss",$q,$a,$c); if(!$stmt->execute()) json_err('Gagal menambah FAQ: '.$stmt->error,500); json_ok(['id'=>$mysqli->insert_id]); }
  else { $id=intval($input['id']??0); if($id<=0) json_err('ID tidak valid'); $stmt=$mysqli->prepare("UPDATE faq SET question=?, answer=?, category=? WHERE id=?"); $stmt->bind_param("sssi",$q,$a,$c,$id); if(!$stmt->execute()) json_err('Gagal mengubah FAQ: '.$stmt->error,500); json_ok(['updated'=>true]); }
}
if ($action==='faq_delete'){ $input=json_decode(file_get_contents('php://input'), true) ?: $_POST; $id=intval($input['id']??0); if($id<=0) json_err('ID tidak valid'); $stmt=$mysqli->prepare("DELETE FROM faq WHERE id=?"); $stmt->bind_param("i",$id); if(!$stmt->execute()) json_err('Gagal menghapus FAQ: '.$stmt->error,500); json_ok(['deleted'=>true]); }

// CSV export/import
if ($action==='services_export_csv'){ header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename=services.csv'); $out=fopen('php://output','w'); fputcsv($out,['id','name','dharma','tag','description','url','accent','icon']); $res=$mysqli->query("SELECT id,name,dharma,tag,description,url,accent,icon FROM services ORDER BY id ASC"); while($row=$res->fetch_assoc()){ fputcsv($out,$row); } fclose($out); exit; }
if ($action==='faq_export_csv'){ header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename=faq.csv'); $out=fopen('php://output','w'); fputcsv($out,['id','question','answer','category']); $res=$mysqli->query("SELECT id,question,answer,category FROM faq ORDER BY id ASC"); while($row=$res->fetch_assoc()){ fputcsv($out,$row); } fclose($out); exit; }
if ($action==='services_import_csv'){ if(!isset($_FILES['file']) || $_FILES['file']['error']!==UPLOAD_ERR_OK) json_err('File CSV tidak valid'); $fh=fopen($_FILES['file']['tmp_name'],'r'); $header=fgetcsv($fh); $count=0; while(($row=fgetcsv($fh))!==false){ $name=$row[1]??''; $dharma=$row[2]??''; $tag=$row[3]??''; $description=$row[4]??''; $url=$row[5]??''; $accent=$row[6]??'accent-1'; $icon=$row[7]??'globe'; if($name && $dharma){ $stmt=$mysqli->prepare("INSERT INTO services(name,dharma,tag,description,url,accent,icon) VALUES(?,?,?,?,?,?,?)"); $stmt->bind_param("sssssss",$name,$dharma,$tag,$description,$url,$accent,$icon); $stmt->execute(); $count++; } } fclose($fh); json_ok(['imported'=>$count]); }
if ($action==='faq_import_csv'){ if(!isset($_FILES['file']) || $_FILES['file']['error']!==UPLOAD_ERR_OK) json_err('File CSV tidak valid'); $fh=fopen($_FILES['file']['tmp_name'],'r'); $header=fgetcsv($fh); $count=0; while(($row=fgetcsv($fh))!==false){ $q=$row[1]??''; $a=$row[2]??''; $c=$row[3]??null; if($q && $a){ $stmt=$mysqli->prepare("INSERT INTO faq(question,answer,category) VALUES(?,?,?)"); $stmt->bind_param("sss",$q,$a,$c); $stmt->execute(); $count++; } } fclose($fh); json_ok(['imported'=>$count]); }

json_err('Action tidak dikenal', 404);

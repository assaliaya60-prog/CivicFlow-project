<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['agent','admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();$id=(int)($_POST['signalement_id']??0);$msg=trim($_POST['contenu']??'');
$q=$pdo->prepare("SELECT user_id FROM signalements WHERE id=?");$q->execute([$id]);$r=$q->fetch();if(!$r||$msg===''){exit('Données invalides');}
$pdo->prepare("INSERT INTO commentaires(signalement_id,user_id,contenu) VALUES(?,?,?)")->execute([$id,user()['id'],$msg]);notify($pdo,(int)$r['user_id'],"Nouveau commentaire sur votre signalement #$id.");
flash('Commentaire ajouté.');header('Location: ../frontend/traitement.php?id='.$id);exit;

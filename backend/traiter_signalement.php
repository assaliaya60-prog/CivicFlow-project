<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['agent','admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$id=(int)($_POST['id']??0);$statut=$_POST['statut']??'';$valid=['recu','valide','en_cours','resolu','rejete'];if(!in_array($statut,$valid,true)){exit('Statut invalide');}
$motif=trim($_POST['motif_rejet']??'');if($statut==='rejete'&&$motif===''){flash('Le motif de rejet est obligatoire.','error');header('Location: ../frontend/traitement.php?id='.$id);exit;}
try{$photo=upload_image('photo_resolution','resolutions');$service=($_POST['service_id']??'')!==''?(int)$_POST['service_id']:null;
$q=$pdo->prepare("SELECT user_id FROM signalements WHERE id=?");$q->execute([$id]);$r=$q->fetch();if(!$r){exit('Signalement introuvable');}
$u=$pdo->prepare("UPDATE signalements SET statut=?,motif_rejet=?,service_id=?,photo_resolution=COALESCE(?,photo_resolution),updated_at=NOW() WHERE id=?");$u->execute([$statut,$statut==='rejete'?$motif:null,$service,$photo,$id]);
notify($pdo,(int)$r['user_id'],"Votre signalement #$id est maintenant : ".status_label($statut).($statut==='rejete'?" — Motif : $motif":''));
flash('Traitement enregistré.');header('Location: ../frontend/espace_agent.php');
}catch(Throwable $e){flash($e->getMessage(),'error');header('Location: ../frontend/traitement.php?id='.$id);}exit;

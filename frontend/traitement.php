<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['agent','admin']);
$id=(int)($_GET['id']??0);$q=$pdo->prepare("SELECT s.*,u.nom FROM signalements s JOIN utilisateurs u ON u.id=s.user_id WHERE s.id=?");$q->execute([$id]);$r=$q->fetch();if(!$r){http_response_code(404);exit('Signalement introuvable');}
$services=$pdo->query("SELECT * FROM services WHERE actif=1 ORDER BY nom")->fetchAll();$pageTitle='Traitement';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Traitement du signalement</h1><div class="panel"><h2><?= e($r['titre']) ?></h2><p><?= e($r['description']) ?></p><p>Auteur : <?= e($r['nom']) ?> · <?= e($r['quartier']) ?></p><p>Statut : <?= e(status_label($r['statut'])) ?></p></div>
<form class="form" method="post" enctype="multipart/form-data" action="../backend/traiter_signalement.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<label>Nouveau statut</label><select name="statut"><?php foreach(['recu','valide','en_cours','resolu','rejete'] as $s): ?><option value="<?= $s ?>" <?= $r['statut']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?></select>
<label>Service responsable</label><select name="service_id"><option value="">Non affecté</option><?php foreach($services as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $r['service_id']==$s['id']?'selected':'' ?>><?= e($s['nom']) ?></option><?php endforeach; ?></select>
<label>Motif de rejet (obligatoire si rejeté)</label><textarea name="motif_rejet"><?= e($r['motif_rejet']) ?></textarea>
<label>Photo de résolution</label><input type="file" name="photo_resolution" accept="image/jpeg,image/png,image/webp">
<button class="btn">Enregistrer le traitement</button></form>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>

<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['agent','admin']);
$rows=$pdo->query("SELECT s.*,u.nom,sv.nom AS service FROM signalements s JOIN utilisateurs u ON u.id=s.user_id LEFT JOIN services sv ON sv.id=s.service_id ORDER BY s.created_at DESC")->fetchAll();
$pageTitle='Espace agent';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Espace agent</h1><div class="table-wrap"><table><tr><th>Signalement</th><th>Auteur</th><th>Catégorie</th><th>Quartier</th><th>Statut</th><th>Service</th><th>Action</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['titre']) ?></td><td><?= e($r['nom']) ?></td><td><?= e($r['categorie']) ?></td><td><?= e($r['quartier']) ?></td><td><?= e(status_label($r['statut'])) ?></td><td><?= e($r['service']??'—') ?></td><td><a href="traitement.php?id=<?= (int)$r['id'] ?>">Traiter</a></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>

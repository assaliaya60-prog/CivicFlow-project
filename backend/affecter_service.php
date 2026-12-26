<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['agent','admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();$id=(int)($_POST['id']??0);$service=($_POST['service_id']??'')!==''?(int)$_POST['service_id']:null;
$pdo->prepare("UPDATE signalements SET service_id=? WHERE id=?")->execute([$service,$id]);flash('Service affecté.');header('Location: ../frontend/espace_agent.php');exit;

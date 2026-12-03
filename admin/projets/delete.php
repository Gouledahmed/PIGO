<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
module_csrf_check();$id=(int)($_POST['id']??0);
if($id){$s=getPDO()->prepare('DELETE FROM PROJET WHERE id_projet=?');$s->execute([$id]);module_flash('Projet supprimé.');}
header('Location: index.php');exit;
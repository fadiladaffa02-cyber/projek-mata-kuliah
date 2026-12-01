<?php
require_once 'config/Database.php';
require_once 'controllers/MataKuliahController.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$pdo = (new Database())->getConnection();
$controller = new MataKuliahController($pdo);

switch ($_GET['action'] ?? 'index') {
    case 'create': $controller->create(); break;
    case 'edit':   $controller->edit();   break;
    case 'delete': $controller->delete(); break;
    default:       $controller->index();
}
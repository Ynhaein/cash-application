<?php
require_once __DIR__ . '/auth/auth-user.php';

requireLogin(); 

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'cash-inflow':
    case 'cash-out':
        requireRole(['bendahara']);
        include __DIR__ . '/pages/' . $page . '.php';
        break;

    case 'student-data':
        requireRole(['walikelas']);
        include __DIR__ . '/pages/' . $page . '.php';
        break;
    case 'payment-status':
    case 'report':
    case 'dashboard':
        include __DIR__ . '/pages/' . $page . '.php';
        break;

    default:
        include __DIR__ . '/pages/dashboard.php';
        break;
}
?> 

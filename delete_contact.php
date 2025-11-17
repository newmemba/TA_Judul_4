<?php
require_once 'check_session.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if (isset($_SESSION['contacts'][$id])) {
        unset($_SESSION['contacts'][$id]);
    
        $_SESSION['contacts'] = array_values($_SESSION['contacts']);
    }
}

header('Location: dashboard.php');
exit;
?>
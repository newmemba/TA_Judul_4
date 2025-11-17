<?php
require_once 'check_session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact_id = $_POST['contact_id'] ?? '';
    

    if (empty($name) || empty($phone) || empty($email)) {
        header('Location: dashboard.php?error=empty');
        exit;
    }
    

    if (!preg_match('/^[0-9]+$/', $phone)) {
        header('Location: dashboard.php?error=phone');
        exit;
    }
    

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, '@') === false) {
        header('Location: dashboard.php?error=email');
        exit;
    }
    
    $contact = [
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'address' => $address
    ];
    
    if (!empty($contact_id) && isset($_SESSION['contacts'][$contact_id])) {
       
        $_SESSION['contacts'][$contact_id] = $contact;
    } else {
        
        $_SESSION['contacts'][] = $contact;
    }
    
    header('Location: dashboard.php?success=1');
    exit;
}

header('Location: dashboard.php');
exit;
?>
<?php
require_once 'check_session.php';
echo json_encode(['status' => 'alive', 'time_remaining' => SESSION_TIMEOUT - (time() - $_SESSION['last_activity'])]);
?>
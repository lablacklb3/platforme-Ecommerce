<?php
function addLog($conn, $admin_id, $action, $details = null){
    $stmt = $conn->prepare("
        INSERT INTO admin_logs (admin_id, action, details)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $admin_id, $action, $details);
    $stmt->execute();
}

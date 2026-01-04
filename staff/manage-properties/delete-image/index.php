<?php

include '../../../includes/staff-header.php';
require '../../../includes/db_connection.php';

if (isset($_GET['image'])) {
    $imageId = $_GET['image'];
    
    $stmt = $pdo->prepare("
        SELECT p.user_id, pi.image_path, pi.property_id
        FROM property_images pi
        JOIN properties p ON pi.property_id = p.id
        WHERE pi.id = ?
    ");
    $stmt->execute([$imageId]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($image) {
        if ($_SESSION['role'] === 'Admin' || $image['user_id'] === $_SESSION['user_id']) {
            if (file_exists($base_path.'/'.$image['image_path'])) {
                unlink($base_path.'/'.$image['image_path']);
            }
            $stmt = $pdo->prepare("DELETE FROM property_images WHERE id = ?");
            $stmt->execute([$imageId]);
        }
    }
}

header("Location: ".$_SERVER['HTTP_REFERER']);
exit();
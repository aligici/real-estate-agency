<?php

function isActive($path, $route, $exact) {
    return $exact ? $path === $route : strpos($path, $route) !== false;
}

function activeClass($path, $route, $exact = false)
{
    return isActive($path, $route, $exact) ? 'active' : '';
}

function uploadImage($pdo, $propertyId) {
    $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], "/");
    
    $uploadDir = 'uploads/properties/'.$propertyId.'/';
    $serverDir = $base_path . '/' . $uploadDir;
    if (!file_exists($serverDir)) {
        mkdir($serverDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png'];
    $maxFiles     = 10;
    
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        if ($key >= $maxFiles) {
            break;
        }
        
        $fileType = mime_content_type($tmpName);
        if (!in_array($fileType, $allowedTypes)) {
            continue;
        }
        
        $extension  = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));
        $filename   = uniqid().'.'.$extension;
        $targetPath = $uploadDir.$filename;
        $serverPath = $serverDir . $filename;
        
        if (move_uploaded_file($tmpName, $serverPath)) {
            $isPrimary = ($key === 0 && !isset($_POST['id'])) ? 1 : 0;
            $stmt      = $pdo->prepare("INSERT INTO property_images
                                  (property_id, image_path, is_primary)
                                  VALUES (?, ?, ?)");
            $stmt->execute([$propertyId, $targetPath, $isPrimary]);
        }
    }
}

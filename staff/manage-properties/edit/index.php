<?php

include '../../../includes/staff-header.php';
require '../../../includes/db_connection.php';

if (empty($_GET['id'])) {
    header("Location: /staff/manage-properties");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$_GET['id']]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (empty($property)) {
    header("Location: /staff/manage-properties");
    exit();
}

if ($_SESSION['role'] === 'Admin') {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$_GET['id']]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
}
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    header("Location: manage_properties.php");
    exit();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated = array_map(function ($value) {
        $val = trim($value);
        return $val === '' ? null : $val;
    }, $_POST);
    
    if (empty($updated['title'])) {
        $errors[] = "Title is required";
    }
    if (!is_numeric($updated['price'])) {
        $errors[] = "Price must be a number";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE properties SET
            title = ?, description = ?, price = ?, bedrooms = ?,
            bathrooms = ?, area = ?, status = ?
            WHERE id = ?");
        
        $stmt->execute([
            $updated['title'],
            $updated['description'],
            $updated['price'],
            $updated['bedrooms'],
            $updated['bathrooms'],
            $updated['area'],
            $updated['status'],
            $property['id']
        ]);
        
        if (!empty($_FILES['images']['name'][0])) {
            uploadImage($pdo, $property['id']);
        }
        
        header("Location: /staff/manage-properties/edit?id=".$property['id']);
        exit();
    }
}
?>
    <a href="/staff/manage-properties" class="mb-4 btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to properties
    </a>
    <h1>Edit Property</h1>
<?php include '../_property_form.php'; ?>
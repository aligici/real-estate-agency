<?php

include '../../../includes/staff-header.php';
require '../../../includes/db_connection.php';

$errors   = [];
$property = [
    'title'       => '  ',
    'description' => null,
    'price'       => null,
    'bedrooms'    => null,
    'bathrooms'   => null,
    'area'        => null,
    'status'      => 'draft'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property = array_map(function ($value) {
        $val = is_array($value) ? $value : trim($value);
        return $val === '' ? null : $val;
    }, $_POST);
    
    if (empty($property['title'])) {
        $errors[] = "Title is required";
    }
    if (!is_numeric($property['price'])) {
        $errors[] = "Price must be a number";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO properties
            (title, description, price, bedrooms, bathrooms, area, status, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $property['title'],
            $property['description'],
            $property['price'],
            $property['bedrooms'],
            $property['bathrooms'],
            $property['area'],
            $property['status'],
            $_SESSION['user_id']
        ]);
        
        $propertyId = $pdo->lastInsertId();
        
        if (!empty($_FILES['images']['name'][0])) {
            uploadImage($pdo, $propertyId);
        }
        
        header("Location: /staff/manage-properties/edit?id=".$propertyId);
        exit();
    }
}
?>
    <a href="/staff/manage-properties" class="mb-4 btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to properties
    </a>
    <h1>Add New Property</h1>
<?php include '../_property_form.php'; ?>
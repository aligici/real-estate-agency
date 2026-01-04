<?php

include '../../../includes/staff-header.php';
require '../../../includes/db_connection.php';

if ($_SESSION['role'] !== 'Admin') {
    header("Location: /");
    exit();
}

$errors = [];
$user   = [
    'username' => null,
    'name'     => null,
    'password' => null,
    'role_id'  => null,
];

$stmt  = $pdo->query("SELECT * FROM roles");
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = array_map(function ($value) {
        $val = is_array($value) ? $value : trim($value);
        return $val === '' ? null : $val;
    }, $_POST);
    
    if (empty($user['username'])) {
        $errors[] = "Username is required";
    }
    if (empty($user['name'])) {
        $errors[] = "Name is required";
    }
    if (empty($user['password'])) {
        $errors[] = "Password is required";
    }
    
    if (empty($user['role_id'])) {
        $errors[] = "Role is required";
    }
    
    $usernameToCheck = $user['username'];
    $stmt            = $pdo->prepare("CALL CheckUsernameExists(:username)");
    $stmt->bindParam(':username', $usernameToCheck);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['user_count'] > 0) {
        $errors[] = "Username '$usernameToCheck' is already taken!";;
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO users
            (username, name, password, role_id)
            VALUES (?, ?, ?, ?)");
        
        $stmt->execute([
            $user['username'],
            $user['name'],
            password_hash($user['password'], PASSWORD_DEFAULT),
            $user['role_id']
        ]);
        
        header("Location: /staff/users");
        exit();
    }
}
?>
    <a href="/staff/users" class="mb-4 btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to users
    </a>
    <h1>Add New User</h1>
<?php include '../_user_form.php';
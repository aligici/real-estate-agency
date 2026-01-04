<?php

include '../../includes/staff-header.php';
require '../../includes/db_connection.php';

if ($_SESSION['role'] !== 'Admin') {
    header("Location: /staff/manage-properties");
    exit();
}

$errors = [];
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    if ($user_id == $_SESSION['user_id']) {
        header("Location: /staff/users");
        exit();
    }
    
    $stmt = $pdo->prepare("SELECT count(*) FROM properties WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $count = (int) $stmt->fetchColumn();
    
    if ($count > 0) {
        $errors[] = "Can not delete user that has published properties.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        header("Location: /staff/users");
        exit();
    }
}

// Authorization check
$stmt = $pdo->prepare("
    SELECT users.*, roles.name AS role
    FROM users
    JOIN roles ON users.role_id = roles.id
    WHERE users.id != ?
    ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
    <h1>Manage Users</h1>
    <a href="/staff/users/create" class="btn btn-success mb-3">Add New User</a>
    <table class="table">
        <thead>
        <tr>
            <th>Username</th>
            <th>Name</th>
            <th>Role</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td>
                    <?php echo $user['username']; ?>
                </td>
                <td>
                    <?php echo $user['name']; ?>
                </td>
                <td>
                    <?php echo $user['role']; ?>
                </td>
                <td>
                    <a href="?delete=<?php echo $user['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>
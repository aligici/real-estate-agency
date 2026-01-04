<?php include '../../includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: /staff/manage-properties");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../../includes/db_connection.php';
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("
        SELECT users.*, roles.name AS role
        FROM users
        JOIN roles ON users.role_id = roles.id
        WHERE username = ?
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        header("Location: /staff/manage-properties");
        exit();
    } else {
        $error = "Invalid credentials";
    }
}
?>
    <div class="login-form">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mx-auto">
                    <h2>Staff Login</h2>
                    <form method="POST">
                        <div class="form-outline mb-4">
                            <label class="form-label" for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control"/>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control"/>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mb-4">Login</button>
                    </form>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php include '../../includes/footer.php'; ?>
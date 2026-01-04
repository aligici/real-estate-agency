<?php

include '../../includes/staff-header.php';
require '../../includes/db_connection.php';

if (isset($_GET['delete'])) {
    $property_id = $_GET['delete'];
    $stmt        = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($_SESSION['role'] === 'Admin' || $property['user_id'] === $_SESSION['user_id']) {
        // Find related images
        $stmt = $pdo->prepare("
            SELECT image_path
            FROM property_images
            WHERE property_id = ?"
        );
        $stmt->execute([$property_id]);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Delete related images
        foreach ($images as $image) {
            if (file_exists($base_path.'/'.$image['image_path'])) {
                unlink($base_path.'/'.$image['image_path']);
            }
        }
        $stmt = $pdo->prepare("DELETE FROM property_images WHERE property_id = ?");
        $stmt->execute([$property_id]);
        
        // Delete property
        $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
    }
    
    header("Location: /staff/manage-properties");
    exit();
}

// Authorization check
if ($_SESSION['role'] === 'Admin') {
    $stmt = $pdo->query("
        SELECT p.*, u.name as user_name
        FROM properties p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC"
    );
} else {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
}

$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <h1>Manage Properties</h1>
    <a href="/staff/manage-properties/create" class="btn btn-success mb-3">Add New Property</a>
    <table class="table">
        <thead>
        <tr>
            <th>Title</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($properties as $property): ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars($property['title']) ?>
                    <?php if ($_SESSION['role'] === 'Admin') : ?>
                        <?php if ($_SESSION['user_id'] !== $property['user_id'] && !empty($property['user_name'])) : ?>
                            <p class="text-secondary fst-italic small">Created
                                by: <?php echo $property['user_name'] ?></p>
                        <?php else: ?>
                            <p class="text-secondary fst-italic small"><span>Created by you</span></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
                <td>$<?php echo number_format($property['price']) ?></td>
                <td><?php echo ucfirst($property['status']) ?></td>
                <td>
                    <a href="/staff/manage-properties/edit?id=<?php echo $property['id'] ?>"
                       class="btn btn-sm btn-primary">Edit</a>
                    <a href="?delete=<?php echo $property['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php include '../../includes/footer.php'; ?>
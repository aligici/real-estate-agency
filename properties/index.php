<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connection.php'; ?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Properties</h1>
                    <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint
                        voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi
                        ratione sint. Sit quaerat ipsum dolorem.</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="index.html">Home</a></li>
                <li class="current">Properties</li>
            </ol>
        </div>
    </nav>
</div><!-- End Page Title -->

<!-- Real Estate Section -->
<section id="real-estate" class="real-estate section">

    <div class="container">

        <div class="row gy-4">
            
            <?php
            
            // Pagination settings
            $perPage = 3; // Items per page
            $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1; // Current page
            $offset  = ($page - 1) * $perPage;
            
            // Get paginated results
            $stmt = $pdo->prepare("
                SELECT *
                FROM active_properties
                LIMIT :per_page
                OFFSET :offset
            ");
            
            $stmt->bindValue(':per_page', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total number of items for pagination links
            $totalStmt  = $pdo->query("SELECT COUNT(*) FROM active_properties");
            $totalRows  = (int) $totalStmt->fetchColumn();
            $totalPages = ceil($totalRows / $perPage);
            
            if (empty($rows)) : ?>
                <div class="alert alert-danger">No properties found</div>
            <?php endif; ?>
            
            <?php foreach ($rows as $i => $row) : ?>
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo ($i + 1) * 100; ?>">
                    <div class="card">
                        <?php if (! empty($row['first_image'])) : ?>
                            <img src="/<?php echo $row['first_image']; ?>" alt="" class="img-fluid">
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="sale-rent">$<?php echo number_format($row['price']); ?></span>
                            <h3>
                                <a href="/properties/view?id=<?php echo $row['id']; ?>" class="stretched-link">
                                    <?php echo $row['title']; ?>
                                </a>
                            </h3>
                            <div class="card-content d-flex flex-column justify-content-center text-center">
                                <div class="row propery-info">
                                    <div class="col">Area</div>
                                    <div class="col">Beds</div>
                                    <div class="col">Baths</div>
                                </div>
                                <div class="row">
                                    <div class="col"><?php echo $row['area']; ?> m²</div>
                                    <div class="col"><?php echo $row['bedrooms']; ?></div>
                                    <div class="col"><?php echo $row['bathrooms']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Property Item -->
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalPages > 1) : ?>
        <nav class="mt-4" aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <!-- Previous Button -->
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <!-- Next Button -->
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>

</section><!-- /Real Estate Section -->


<?php include '../includes/footer.php'; ?>

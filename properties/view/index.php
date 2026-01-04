<?php include '../../includes/header.php'; ?>
<?php include '../../includes/db_connection.php'; ?>

<?php
if (empty($_GET['id'])) {
    header("Location: /properties");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $property_id       = $_GET['id'];
    $email             = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $content           = htmlspecialchars($_POST['comment']);
    $parent_comment_id = !empty($_POST['parent_comment_id']) ? (int) $_POST['parent_comment_id'] : null;
    
    // Check or create visitor
    $stmt = $pdo->prepare("SELECT id FROM visitors WHERE email = ?");
    $stmt->execute([$email]);
    $visitor = $stmt->fetch();
    
    if (!$visitor) {
        $stmt = $pdo->prepare("INSERT INTO visitors (email) VALUES (?)");
        $stmt->execute([$email]);
        $visitor_id = $pdo->lastInsertId();
    } else {
        $visitor_id = $visitor['id'];
    }
    
    $stmt = $pdo->prepare("INSERT INTO comments
        (property_id, visitor_id, content, parent_comment_id)
        VALUES (?, ?, ?, ?)");
    $stmt->execute([$property_id, $visitor_id, $content, $parent_comment_id]);
    
    header("Location: /properties/view?id=$property_id");
    exit();
}


$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$_GET['id']]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (empty($property)) {
    header("Location: /properties");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
$stmt->execute([$property['id']]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1><?php echo $property['title']; ?></h1>
                </div>
            </div>
        </div>
    </div>
</div><!-- End Page Title -->

<!-- Real Estate 2 Section -->
<section id="real-estate-2" class="real-estate-2 section">

    <div class="container" data-aos="fade-up">
        
        <?php if (!empty($images)) : ?>
            <div class="portfolio-details-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
                    {
                        "loop": true,
                        "speed": 600,
                        "autoplay": {
                            "delay": 5000
                        },
                        "slidesPerView": "auto",
                        "navigation": {
                            "nextEl": ".swiper-button-next",
                            "prevEl": ".swiper-button-prev"
                        },
                        "pagination": {
                            "el": ".swiper-pagination",
                            "type": "bullets",
                            "clickable": true
                        }
                    }
                </script>
                <div class="swiper-wrapper align-items-center">
                    <?php foreach ($images as $image) : ?>
                        <div class="swiper-slide">
                            <img src="/<?php echo $image['image_path']; ?>" alt="">
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        <?php endif; ?>
        <div class="row justify-content-between gy-4 mt-4">

            <div class="col-lg-8" data-aos="fade-up">

                <div class="portfolio-description">
                    <p>
                        <?php echo $property['description']; ?>
                    </p>
                </div><!-- End Portfolio Description -->
            </div>

            <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="portfolio-info">
                    <h3>Quick Summary</h3>
                    <ul>
                        <li><strong>Property ID:</strong> <?php echo $property['id']; ?></li>
                        <li><strong>Area:</strong> <span><?php echo $property['area']; ?>m <sup>2</sup></span></li>
                        <li><strong>Beds:</strong> <?php echo $property['bedrooms']; ?></li>
                        <li><strong>Baths:</strong> <?php echo $property['bathrooms']; ?></li>
                    </ul>
                </div>
            </div>

        </div>

        <div class="comment-form mt-5 pt-5">
            <h4>Leave a Comment</h4>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Your Email</label>
                        <input id="email" type="email" class="form-control" name="email" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="comment" class="form-label">Your Comment</label>
                        <textarea id="comment" class="form-control" name="comment" rows="3" required></textarea>
                    </div>
                    <input type="hidden" name="parent_comment_id" id="parent_comment_id" value="">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary" name="submit_comment">Post Comment</button>
                        <button type="button" id="cancel-reply" class="btn btn-secondary" onclick="cancelReply()">Cancel Reply</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="comments mt-4">
            <h3>Comments (<?= getCommentCount($property['id']) ?>)</h3>
            <?php
            $stmt = $pdo->prepare("
                SELECT c.*, v.email
                FROM comments c
                JOIN visitors v ON c.visitor_id = v.id
                WHERE property_id = ? AND parent_comment_id IS NULL
                ORDER BY created_at DESC
            ");
            $stmt->execute([$property['id']]);
            
            while ($comment = $stmt->fetch(PDO::FETCH_ASSOC)) {
                displayComment($comment, 0);
            }
            
            if ($stmt->rowCount() === 0) {
                echo '<div class="alert alert-info">No comments yet. Be the first to comment!</div>';
            }
            
            function displayComment($comment, $depth)
            {
                global $pdo;
                $indent = $depth * 40;
                ?>
                <div class="comment mb-3" style="margin-left: <?= $indent ?>px;">
                    <div class="card mt-2">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div>
                                    <h5 class="card-title mb-0"><?= htmlspecialchars($comment['email']) ?></h5>
                                    <small class="text-muted"><?= date('M j, Y g:i a',
                                            strtotime($comment['created_at'])) ?></small>
                                </div>
                            </div>
                            <p class="card-text"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                            <button class="btn btn-sm btn-outline-secondary"
                                    onclick="setReply(<?= $comment['id'] ?>)">Reply
                            </button>
                            
                            <?php
                            // Get replies
                            $stmt = $pdo->prepare("
                                SELECT c.*, v.email
                                FROM comments c
                                JOIN visitors v ON c.visitor_id = v.id
                                WHERE parent_comment_id = ?
                                ORDER BY created_at ASC
                            ");
                            $stmt->execute([$comment['id']]);
                            
                            while ($reply = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                displayComment($reply, $depth + 1);
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
            }
            
            function getCommentCount($property_id)
            {
                global $pdo;
                $stmt = $pdo->query("SELECT get_comment_count($property_id) AS comment_count");
                
                $stmt->execute();
                return $stmt->fetchColumn();
            }
            
            ?>
        </div>
    </div>

</section><!-- /Real Estate 2 Section -->

<?php include '../../includes/footer.php'; ?>

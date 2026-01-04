<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="form-group mb-4">
        <label class="form-label" for="title">Title</label>
        <input type="text" id="title" name="title" class="form-control"
               value="<?php echo htmlspecialchars($property['title']) ?>" required/>
    </div>

    <div class="form-group mb-4">
        <label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" class="form-control" rows="4"><?php echo
            $property['description'] ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-4 form-group mb-4">
            <label class="form-label" for="price">Price</label>
            <input type="number" id="price" name="price" class="form-control"
                   value="<?php echo htmlspecialchars($property['price']) ?>" step="0.01" required />
        </div>

        <div class="col-md-2 form-group mb-4">
            <label class="form-label" for="bedrooms">Bedrooms</label>
            <input type="number" id="bedrooms" name="bedrooms" class="form-control"
                   value="<?php echo htmlspecialchars($property['bedrooms']) ?>" />
        </div>

        <div class="col-md-2 form-group mb-4">
            <label class="form-label" for="bathrooms">Bathrooms</label>
            <input type="number" id="bathrooms" name="bathrooms" class="form-control"
                   value="<?php echo htmlspecialchars($property['bathrooms']) ?>" />
        </div>

        <div class="col-md-2 form-group mb-4">
            <label class="form-label" for="area">Area (m²)</label>
            <input type="number" id="area" name="area" class="form-control"
                   value="<?php echo htmlspecialchars($property['area']) ?>" />
        </div>

        <div class="col-md-2 form-group mb-4">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="draft" <?php echo $property['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?php echo $property['status'] === 'published' ? 'selected' : '' ?>>Published
                </option>
            </select>
        </div>
    </div>

    <div class="form-group mb-3">
        <label class="form-label" for="images">Property Images</label>
        <input type="file" id="images" name="images[]" multiple accept="image/*" class="form-control">
    </div>
    
    <?php if (isset($property['id'])): ?>
        <div class="current-images mb-3">
            <h5>Current Images</h5>
            <div class="row">
                <?php
                $stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
                $stmt->execute([$property['id']]);
                while ($image = $stmt->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <div class="col-md-2 mb-2">
                        <div class="image-thumbnail position-relative">
                            <img src="/<?php echo $image['image_path'] ?>" class="img-fluid">
                            <?php if ($_SESSION['role'] === 'Admin'): ?>
                                <a href="/staff/manage-properties/delete-image?image=<?php echo $image['id'] ?>"
                                   class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                   onclick="return confirm('Delete this image?')">×</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">Save Property</button>
</form>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="row">

        <div class="col-md-6 form-group mb-4">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control"
                   value="<?php echo htmlspecialchars($user['username']) ?>" required/>
        </div>
        <div class="col-md-6 form-group mb-4">
            <label class="form-label" for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?php echo htmlspecialchars($user['name']) ?>" required/>
        </div>
        <div class="col-md-6 form-group mb-4">
            <label class="form-label" for="role_id">Role</label>
            <select id="role_id" name="role_id" class="form-control">
                <?php foreach ($roles as $role) : ?>
                    <option value="<?php echo $role['id']; ?>"><?php echo $role['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 form-group mb-4">
            <label class="form-label" for="password">Password</label>
            <input type="text" id="password" name="password" class="form-control"
                   value="" required/>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">Save User</button>
</form>
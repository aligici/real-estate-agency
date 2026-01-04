<nav id="navmenu" class="navmenu">
    <ul>
        <?php $path = $_SERVER['REQUEST_URI']; ?>

        <li><a href="/" class="<?php echo activeClass($path, '/', true); ?>">Home</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/staff/manage-properties/"
                   class="<?php echo activeClass($path, '/staff/manage-properties'); ?>">Manage Properties</a></li>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
                <li><a href="/staff/users/" class="<?php echo activeClass($path, '/staff/users'); ?>">Users</a></li>
            <?php endif; ?>
            <li><a href="/staff/logout">Logout</a></li>
        <?php else: ?>
            <li><a href="/#services" class="<?php echo activeClass($path, '/services'); ?>">Services</a></li>
            <li><a href="/properties" class="<?php echo activeClass($path, '/properties'); ?>">Properties</a></li>
            <li><a href="/#agents" class="<?php echo activeClass($path, '/agents'); ?>">Agents</a></li>
            <li><a href="/staff/login" class="<?php echo activeClass($path, '/staff/login'); ?>">Login</a></li>
        <?php endif; ?>
    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>
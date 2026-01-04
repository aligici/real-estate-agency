<?php

if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
    header("Location: /");
} else {
    header("Location: /staff/manage-properties");
}

exit();

<?php

require_once 'config/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {

    header('Location: /dashboard/index.php');

} else {

    header('Location: /auth/login.php');

}

exit();
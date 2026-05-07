<?php
session_start();

if (isset($_SESSION['admin_logado'])) {
    session_destroy();
    header('Location: login_admin.php');
} else {
    session_destroy();
    header('Location: index.php');
}
exit;
?>
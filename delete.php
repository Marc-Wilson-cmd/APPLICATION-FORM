<?php
require_once 'core/models.php';

if (isset($_GET['id'])) {
    deleteApplication($pdo, $_GET['id']);
}
header("Location: index.php");
exit();
?>

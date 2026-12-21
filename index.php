<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['id_kasir'])) { header('Location: login.php'); }
else { header('Location: dasbor.php'); }
exit;
?>

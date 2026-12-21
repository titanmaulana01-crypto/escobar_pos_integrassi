<?php
$id = (int)($_GET['id'] ?? 0);
header('Location: struk.php?id=' . $id);
exit;

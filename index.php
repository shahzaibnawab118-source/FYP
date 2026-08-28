<?php
// Redirect to patient home page
header('Location: ' . (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/Prescripto_PHP_VERSION/patient/index.php');
exit;
?>

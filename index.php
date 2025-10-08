<?php include ("users-pdo.php");

$gabriel = new User();

$gabriel->register('katana', 'lmnop', 'gab.vf.93', 'Gabriel', 'VIALLARD-FORTIER');
$gabriel->connect('katana', 'lmnop');
$gabriel->register('dharma', 'lmnop', 'gabriel@laplateforme.io', 'Gabriel', 'VIALLARD-FORTIER');
$gabriel->connect('dharma','lmnop');
$gabriel->isConnected();
$gabriel->getAllInfos();
// $gabriel->update("katana", "lmnop", "gab.vf.93@gmail.com", "Gabriel", 'V-F');
?>
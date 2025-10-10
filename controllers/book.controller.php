<?php
require_once 'data.php';

$id = $_REQUEST['id'] ?? null;

$filteredBooks = array_filter($books, fn($b) => $b['id'] == $id);
$book = array_pop($filteredBooks);

$view = "book";
require_once 'views/template/app.php';
?>

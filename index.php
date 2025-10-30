<?php
$p = $_GET['p'] ?? 'inicio';
echo "<mark>$p</mark>";
$titulo = "Mi primer sitio modular con PHP";
$contenido = "elementos/contenido.php";

include "layout.php";

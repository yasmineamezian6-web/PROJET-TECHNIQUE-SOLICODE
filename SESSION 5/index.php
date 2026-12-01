<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/functions.php';

require_once __DIR__ . '/data/about.php';

// Chargement des projets JSON
$projects = getProjects();

?>
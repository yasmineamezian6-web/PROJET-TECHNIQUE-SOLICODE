<?php

// Sécuriser les données
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


// Charger les projets JSON
function getProjects() {

    $file = __DIR__ . '/../data/projects.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);

    $projects = json_decode($json, true);

    return is_array($projects) ? $projects : [];
}


// Afficher une compétence
function displaySkill($card) {
?>

    <div class="about-card">

        <div class="about-card-icon <?= e($card['color']) ?>">
            <i class="<?= e($card['icon']) ?>"></i>
        </div>

        <h3><?= e($card['title']) ?></h3>

        <p><?= e($card['description']) ?></p>

    </div>

<?php
}


// Afficher un titre de section
function displaySectionTitle($number, $title) {
?>

    <p class="hero-small-title">
        <?= e($number) ?>
    </p>

    <h1><?= $title ?></h1>

<?php
}


// Afficher un projet
function displayProject($project) {
?>

    <div class="project-info">

        <div>

            <span><?= e($project['category'] ?? '') ?></span>

            <h3><?= e($project['title'] ?? '') ?></h3>

            <p><?= e($project['description'] ?? '') ?></p>

        </div>

        <img
            src="<?= e($project['image'] ?? '') ?>"
            alt="<?= e($project['title'] ?? 'Projet') ?>"
        >

    </div>

<?php
}

?>
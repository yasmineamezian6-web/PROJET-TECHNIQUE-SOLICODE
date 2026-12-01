<?php

require_once __DIR__ . '/includes/functions.php';

$aboutJson = file_get_contents(
    __DIR__ . '/data/about.json'
);

$about = json_decode($aboutJson, true);

$projects = getProjects();

echo __DIR__;


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A.Y | PORTFOLIO </title>
    <link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="PROTOTYPE.CSS">

</head>

<body>
    <div class="floating-elements">

        <div class="floating-code code-1">
            &lt;/&gt;
        </div>

        <div class="floating-code code-2">
            { }
        </div>

        <div class="floating-code code-3">
            &lt;div&gt;
        </div>

        <div class="floating-icon icon-html">
            <i class="fa-brands fa-html5"></i>
        </div>

        <div class="floating-icon icon-css">
            <i class="fa-brands fa-css3-alt"></i>
        </div>

        <div class="floating-icon icon-js">
            <i class="fa-brands fa-js"></i>
        </div>

        <div class="floating-icon icon-react">
            <i class="fa-brands fa-react"></i>
        </div>

        <div class="floating-icon icon-figma">
            <i class="fa-brands fa-figma"></i>
        </div>

        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>

    </div>

     <!-- ZONE 1 : en-tête -->
    <header class="navbar">
       <a class="logo" href="#"> 
      <P>AMEZIAN</P>
      <span>YASMINE</span>
      </a>
      <nav class="menu">
        <a href="#">ACCUIEL</a>
        <a href="#">A PROPOS</a>
        <a href="#">PROJECTS</a>
      </nav>
      <a class="btn btn-sombre" href="#">let's talk</a>
    </header>

<section class="banniere">
      <div class="banniere-texte">
        <p class="surtitre">HELLO, I'M</p>
        <h1>AMEZIAN<br>
        <span>YASMINE</span></h1>
         <h2>
        <span>F</span>ull-Stack <span>D</span>eveloper
        <span>+</span>
        <span>G</span>raphique <span>D</span>esigner
    </h2>
        <p class="intro">Je transforme des idées en expériences digitales
        modernes, performantes <br>et intuitives.

        <strong>
            Code et design
        </strong>
        réunis dans une seule vision.</p>
        <div class="banniere-actions">
          <a class="btn btn-jaune" href="#">Voir mes projets</a>
          <a class="btn btn-contour" href="#">Me contacter</a>
        </div>
      </div>
      <img class="banniere-image" src="Image/PROFIL.png" alt="Un vinyle qui sort de sa pochette">
    </section>


    <section class="section about" id="about">

<div class="container">

    <div class="about-heading">

        <span class="section-number">
            <?= e($about['section_number']) ?>
        </span>

        <h2>
            <?= e($about['title']) ?>
        </h2>

        <h4>
            <?= e($about['subtitle']) ?>
        </h4>

    </div>

    <div class="about-grid">

        <div class="about-text">

            <p class="large-text">
                <?= e($about['large_text']) ?>
            </p>

            <?php foreach ($about['paragraphs'] as $paragraph): ?>

                <p>
                    <?= e($paragraph) ?>
                </p>

            <?php endforeach; ?>

        </div>

        <div class="about-cards">

            <?php foreach ($about['cards'] as $card): ?>

                <?php displaySkill($card); ?>

            <?php endforeach; ?>

        </div>

    </div>

</div>

</section>


<section class="Poject" id="projects">

<div class="projet-contenue">

    <?php
    displaySectionTitle(
        '02 / PROJECTS',
        'Quelques projets <span>récents.</span>'
    );
    ?>

<?php if (!empty($projects)): ?>

<?php foreach ($projects as $project): ?>

    <?php displayProject($project); ?>

<?php endforeach; ?>

<?php else: ?>

<p>Aucun projet disponible pour le moment.</p>

<?php endif; ?>

</div>

</section>
    <section class="contact">
        <div class="contact-contenue">
            <p class="hero-small-title">
                03 / CONTACT
            </p>
            <h1>Un projet en tête ? <span>Parlons-en.</span></h1>
            <p class="p2">
                Que ce soit pour une application, un site web ou une identité visuelle, je serais <br> ravie d'échanger avec vous.
            </p>
            <div class="contact-box">

                <a
                    href="mailto:contact@katani-hina.com"
                    class="contact-email"
                >
                    contact@mama-mia.com

                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>


                <div class="contact-links">

                    <a href="#">
                        <i class="fa-brands fa-github"></i>
                        GitHub
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-linkedin-in"></i>
                        LinkedIn
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-behance"></i>
                        Behance
                    </a>

                    <a href="#">
                        <i class="fa-brands fa-instagram"></i>
                        Instagram
                    </a>

                </div>
        </div>
    </section>
    <footer>

        <div class="container footer">

            <div class="footer-logo">
                Amezian <span>Yasmine</span>
            </div>

            <p>
                Full-Stack Developer · Mobile Developer · Digital Designer
            </p>

            <span>
                © 2026 A.Y
            </span>

        </div>

    </footer>


</body>

</html>
<?php

$about = [
    'section_number' => '01 / ABOUT ME',

    'title' => 'Je ne fais pas seulement',

    'subtitle' => 'du code.',

    'large_text' => 'Je suis développeuse passionnée par la création de produits digitaux.',

    'paragraphs' => [
        'Mon profil se situe à la rencontre entre <strong>développement web</strong>, et <strong>design digital</strong>.',

        'J\'aime comprendre un problème, imaginer une solution et la transformer en une expérience numérique fonctionnelle, esthétique et accessible.'
    ],

    'cards' => [
        [
            'icon' => 'fa-solid fa-code',
            'color' => 'purple',
            'title' => 'Web Development',
            'description' => 'Applications web modernes, interfaces responsives et APIs.'
        ],

        [
            'icon' => 'fa-solid fa-pen-nib',
            'color' => 'pink',
            'title' => 'Digital Design',
            'description' => 'Identités visuelles, affiches, UI et créations graphiques.'
        ],

        [
            'icon' => 'fa-solid fa-lightbulb',
            'color' => 'orange',
            'title' => 'Creative Thinking',
            'description' => 'Transformer une idée en concept digital concret.'
        ]
    ]
];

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
                <?= htmlspecialchars($about['section_number']) ?>
            </span>

            <h2>
                <?= htmlspecialchars($about['title']) ?>
            </h2>
            <h4><?= htmlspecialchars($about['subtitle']) ?></h4>

        </div>

        <div class="about-grid">

            <div class="about-text">

                <p class="large-text">
                    <?= htmlspecialchars($about['large_text']) ?>
                </p>

                <?php foreach ($about['paragraphs'] as $paragraph): ?>

                    <p>
                        <?= $paragraph ?>
                    </p>

                <?php endforeach; ?>

            </div>

            <div class="about-cards">

                <?php foreach ($about['cards'] as $card): ?>

                    <div class="about-card">

                        <div class="about-card-icon <?= htmlspecialchars($card['color']) ?>">

                            <i class="<?= htmlspecialchars($card['icon']) ?>"></i>

                        </div>

                        <h3>
                            <?= htmlspecialchars($card['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($card['description']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>


    <section class="Poject">
        <div class="projet-contenue">

        <p class="hero-small-title">
            02 / PROJECTS
        </p>

        <h1>Quelques projets <span>récents.</span></h1>

        <div class="project-info">

            <div>

                <span>— WEB PLATFORM</span>

                <h3>AquaClub</h3>

                <p>
                    Plateforme web dédiée aux clubs
                    de sports aquatiques avec gestion
                    des séances, abonnements et membres.
                </p>

            </div>
            <image src="Image/AQUACLUBE.jpeg" alt="image"></image>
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
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LUMENIS — Photographie & Vision Créative</title>
    <meta name="description"
        content="LUMENIS — Studio de photographie et création visuelle. Capturer l'instant, révéler l'essentiel. Services professionnels en portrait, architecture et reportage." />
    <meta name="keywords"
        content="photographie professionnelle, studio photo, portrait, architecture, reportage, création visuelle" />
    <meta name="author" content="LUMENIS Studio" />
    <meta property="og:title" content="LUMENIS — Photographie & Vision Créative" />
    <meta property="og:description"
        content="Studio de photographie professionnelle. Capturer l'instant, révéler l'essentiel." />
    <meta property="og:type" content="website" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/style.css">
</head>

<body>

    <nav class="nav" id="navbar" role="navigation" aria-label="Navigation principale">
        <a class="nav-logo" href="<?php echo BASE_URL; ?>accueil">LUMEN<span>IS</span></a>

        <ul class="nav-links" role="list">
            <li><a href="<?php echo BASE_URL; ?>accueil">Accueil</a></li>
            <li><a href="<?php echo BASE_URL; ?>a-propos">À Propos</a></li>
            <li><a href="<?php echo BASE_URL; ?>services" >Services</a></li>
            <li><a href="<?php echo BASE_URL; ?>galleries" >Galerie</a></li>
        </ul>

        <a href="<?php echo BASE_URL; ?>contact" class="nav-cta">Prendre Contact</a>

        <button class="hamburger" aria-label="Menu" onclick="toggleMobile()">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true">
  <a href="<?php echo BASE_URL; ?>accueil" onclick="toggleMobile()">Accueil</a>
  <a href="<?php echo BASE_URL; ?>a-propos" onclick="toggleMobile()">À Propos</a>
  <a href="<?php echo BASE_URL; ?>services" onclick="toggleMobile()">Services</a>
  <a href="<?php echo BASE_URL; ?>galleries" onclick="toggleMobile()">Galerie</a>
  <a href="<?php echo BASE_URL; ?>contact" onclick="toggleMobile()" style="color:var(--color-gold)">Contact</a>
</div>
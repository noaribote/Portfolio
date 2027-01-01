<?php
$safe = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$assetUrl = static fn(string $path) => '/assets/' . implode('/', array_map('rawurlencode', explode('/', $path)));
$picture = static function (string $file, string $alt, bool $lazy = true) use ($data, $assetUrl, $safe): void {
    $sources = $data['imageVariants'][$file] ?? [];
    require VIEW_PATH . '/partials/picture.php';
};
if ($data['showMentions']): ?>
    <div class="MentionsContent FlexCenter">
        <?php require VIEW_PATH . '/mentions/index.php'; ?>
    </div>
<?php elseif ($data['showBlog']): ?>
    <?php require VIEW_PATH . '/blog/index.php'; ?>
<?php else:
    $githubUrl = static fn(array $project) => 'https://github.com/noaribote/' . $project['repo'];
?>
<header class="site-header FlexCenter">
    <nav class="wrap FlexCenter2" aria-label="Navigation principale">
        <div class="position-left FlexCenter2">
            <?php $picture('images/logo.avif', '', false); ?>
            <div class="responsiveQuotes">
                <strong>Noa RIBOTE</strong>
                <p><i class="fa-regular fa-circle-dot"></i>&nbsp;Développeur Full-Stack &amp; Étudiant</p>
            </div>
        </div>
        <div class="ResponsiveNabarBTN">
            <button id="responsiveNAV" type="button" aria-label="Menu" aria-expanded="false" aria-controls="ResponsiveDisplays">
                <i class="fa-solid fa-bars-staggered" aria-hidden="true"></i>
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="position-right" id="ResponsiveDisplays">
            <a class="responsiveOpac" href="#about">À propos</a>
            <a class="responsiveOpac nav-project" href="#projects">Projets</a>
            <a class="responsiveOpac" href="#skills">Compétences</a>
            <a class="responsiveOpac" href="#paths">Parcours</a>
            <a class="responsiveOpac speceBTN" href="#contact">Me contacter&nbsp;↗</a>
        </div>
    </nav>
</header>
<main class="portfolio">
    <section class="wrap hero" aria-labelledby="intro-title">
        <div class="intro">
            <p class="eyebrow">Noa Ribote · Recherche d’alternance</p>
            <h1 id="intro-title">Développeur<br>web <em>full-stack</em></h1>
            <p><?= $safe($data['description']) ?></p>
            <div class="availability">
                <p>Disponible immédiatement · Auvergne-Rhône-Alpes, France</p>
                <p>2 semaines en entreprise · 1 semaine à l’école</p>
            </div>
            <div class="actions">
                <a class="primary" href="#projects">Découvrir mes projets</a>
                <a href="<?= $safe($data['cvUrl']) ?>" target="_blank" rel="noopener noreferrer">Consulter mon CV</a>
            </div>
        </div>
        <figure class="portrait">
            <div class="modalView">
                <?php $picture('images/noa/noaribote2.avif', 'Portrait de Noa Ribote--Moral', false); ?>
            </div>
            <p class="sideText">Développeur web et chef de projet</p>
            <figcaption>Noa Ribote--Moral · il / lui</figcaption>
        </figure>
    </section>
    <?php require VIEW_PATH . '/partials/featured-project.php'; ?>
    <?php require VIEW_PATH . '/partials/projects.php'; ?>
    <div class="quote">
        <figure>
            <blockquote>Le souci du détail,<br><em>sans perdre le sens</em></blockquote>
            <figcaption>
                <em>«&nbsp;Un bon projet se remarque par ce qu’on voit, et se confirme lorsqu’on ne remarque plus rien.&nbsp;»</em>
                —&nbsp;Noa
            </figcaption>
        </figure>
    </div>
    <?php require VIEW_PATH . '/partials/experience.php'; ?>
    <div class="quote">
        <figure>
            <blockquote>L’Intelligence Artificielle agit,<br><em>l’Homme réfléchit</em></blockquote>
            <figcaption>
                <em>«&nbsp;Parce que seul l’Humain pourra contredire une IA sûre d’elle.&nbsp;»</em>
                —&nbsp;Noa
            </figcaption>
        </figure>
    </div>
    <?php require VIEW_PATH . '/partials/skills.php'; ?>
    <?php require VIEW_PATH . '/partials/about.php'; ?>
</main>
<footer id="contact">
    <section class="wrap contact-content">
        <div id="footerLEFT">
            <h2>Un projet&nbsp;?<br><em>Parlons-en.</em></h2>
            <p>Une idée à concrétiser, une équipe à rejoindre ou simplement l’envie d’échanger ? Écrivez-moi, je vous répondrai avec plaisir.</p>
            <a href="mailto:noaribotemoral@gmail.com" class="footerButton">M'écrire&nbsp;↗</a>
        </div>
        <div id="footerRIGHT">
            <a href="mailto:noaribotemoral@gmail.com" class="displays notd">
                <address>noaribotemoral@gmail.com</address>
                <span>↗</span>
            </a>
            <hr>
            <a href="tel:+33611270226" class="displays notd">
                <address>06 11 27 02 26</address>
                <span>↗</span>
            </a>
            <hr>
            <div class="displays">
                <a href="https://www.instagram.com/noaribote" class="bannerPositionInstagram" target="_blank" rel="noopener noreferrer" aria-label="Instagram"></a>
                <a href="https://www.linkedin.com/in/ribote-noa" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                <a href="https://github.com/noaribote" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a>
                <a href="/?display=blog" aria-label="Le blog"><i class="fa-solid fa-newspaper" aria-hidden="true"></i><mark class="description-blog">&nbsp;Le&nbsp;Blog</mark></a>
            </div>
        </div>
    </section>
    <section id="end" class="FlexCenter">
        <div class="footerBAS">
            <span><?php $picture('images/logo.avif', ''); ?></span>
            <span id="copyRightAnnee">© <?= date('Y') ?> RIBOTE--MORAL Noa</span>
            <span class="style_buttons" id="mentionsBTN"><a href="/?display=mentions">Mentions légales</a></span>
            <span class="style_buttons" id="sourceBTN"><a href="https://github.com/noaribote/Portfolio" target="_blank" rel="noopener noreferrer">Code source du site</a></span>
            <span><a href="/" id="toTOPButton-footer">Haut de page&nbsp;↗</a></span>
        </div>
    </section>
</footer>
<?php endif; ?>

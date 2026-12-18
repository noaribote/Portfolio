    <?php if ($data['showMentions']): ?>
        <div class="MentionsContent FlexCenter">
            <?php require VIEW_PATH . '/mentions/index.php'; ?>
        </div>
    <?php elseif ($data['showBlog'] ?? false): ?>
        <?php require VIEW_PATH . '/blog/index.php'; ?>
    <?php else: ?>
    <?php
        if (date('d') === '31' && date('m') === '10') {
            require VIEW_PATH . '/partials/halloween.php';
        }
    ?>
    <header class="FlexCenter">
        <nav class="limited FlexCenter2 is-position-relative">
            <div class="position-left FlexCenter2">
                <img src="/assets/images/logo.png" alt="logo">
                <div class="responsiveQuotes">
                    <h4>Noa RIBOTE</h4>
                    <p><i class="fa-regular fa-circle-dot"></i>&nbsp;Développeur Full-Stack & Etudiant</p>
                </div>
            </div>
            <div class="ResponsiveNabarBTN">
                <button id="responsiveNAV"><i class="fa-solid fa-bars-staggered"></i></button>
                <button class="responsiveOpac" id="onlyCloseResponsive"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="position-right" id="ResponsiveDisplays">
                <button class="responsiveOpac" id="nav-about">À propos</button>
                <button class="responsiveOpac nav-project">Projets</button>
                <button class="responsiveOpac" id="nav-skills">Compétences</button>
                <button class="responsiveOpac" id="nav-paths">Parcours</button>
                <button class="responsiveOpac speceBTN" id="nav-contact">Me contacter&nbsp;↗</button>
            </div>
        </nav>
    </header>
    <main class="FlexCenter">
        <section class="contentLimited ResponsiveLimitedMainSection FlexCenter2">
            <div class="contentLEFT">
                <h1>Maître de <em>l'information</em> numérique</h1>
                <p><?php require VIEW_PATH . '/partials/description.php' ?></p>
                <div class="position-div">
                    <button class="speceBTN nav-project">Découvrir mes projets&nbsp;↗</button>
                    <a class="speceBTN-second" href="/downloads/RIBOTE--MORAL_Noa_CV_<?= htmlspecialchars($data['pdfCV'], ENT_QUOTES, 'UTF-8') ?>.pdf" download>Consulter&nbsp;mon&nbsp;CV</a>
                </div>
            </div>
            <div class="contentRIGHT FlexCenter">
                <div class="modalView">
                    <img src="/assets/images/noa/noaribote.webp" alt="RIBOTE--MORAL Noa">
                </div>
                <p class="sideText">Développeur web et chef de projet</p>
                <span class="off"><strong>RIBOTE--MORAL Noa</strong>&nbsp;·&nbsp;il / lui</span>
            </div>
        </section>
        <div class="spoty spotyMusic FlexCenter">
            <div class="limited is-position-relative">
                <div class="spotyContent">
                    <h1>Mes <em>musiques favorites</em></h1>
                    <br><p>
                        J'écoute beaucoup de musique quand je fais usage de ma voiture, l'un de mes passe-temps favoris.
                    </p>
                </div>
                <div class="spotyContentRight">
                    <?php
                        foreach ($data['SpotifyMusics'] as $SpotifySuite) {
                            echo '
                                <iframe class="spotify-embed" data-testid="embed-iframe"
                                    src="https://open.spotify.com/embed/'.$SpotifySuite.'" width="'.$data['SpotifyWidth'].'" height="'.$data['SpotifyHeight'].'"
                                    frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen;
                                    picture-in-picture" loading="lazy">
                                </iframe>
                            ';
                        }
                    ?>
                </div>
            </div>
        </div>
        <div class="spoty heightAuto notColored FlexCenter">
            <div class="limited FlexCenter2 is-position-relative">
                <img class="photo1" src="/assets/images/noa/noaribote_side.webp" alt="noa ribote moral side">
                <div class="contre-photo">
                    <h1><em>Activités</em> du week-end</h1>
                    <ul>
                        <li>Travailler sur moi-même</li>
                        <li>Travailler sur mes projets</li>
                        <li>Entretenir mes relations</li>
                        <li>Découvrir de nouvelles choses</li>
                    </ul>
                    <i class="fa-regular fa-images"></i>
                </div>
            </div>
        </div>
        <div class="spoty spotyMovies FlexCenter">
            <div class="limited responsiveMovies is-position-relative">
                <div class="spotyContent">
                    <h1>Coups de <em>cœur</em></h1>
                    <br><p>
                        J'aime les choses simples, l'audiovisuel en fait partie.
                    </p>
                </div>
                <div class="movie-carousel" aria-label="Classement des films">
                    <button class="movie-nav movie-nav-prev" type="button" aria-label="Film précédent" disabled>
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <div class="movie-viewport" aria-live="polite">
                        <div class="rightCenter FlexCenter2">
                            <?php
                                $place = 1;
                                foreach ($data['Movies'] as $movie) {
                                    $num = ($place === 1) ? '<i class="fa-solid fa-trophy"></i>' : htmlspecialchars($place, ENT_QUOTES, 'UTF-8');
                                    echo '
                                        <div class="movie-poster">
                                            <img src="/assets/images/movie/'.$movie.'.webp" alt="'.$movie.'">
                                            <h3 class="FlexCenter">'.$num.'</h3>
                                        </div>
                                    ';
                                    $place += 1;
                                }
                            ?>
                        </div>
                        <div class="white-shadow"></div>
                    </div>
                    <button class="movie-nav movie-nav-next" type="button" aria-label="Film suivant">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="movie-pagination" role="group" aria-label="Position dans le classement">
                    <?php for ($rank = 1; $rank <= $place; $rank++): ?>
                        <button type="button" class="movie-dot<?= $rank === 1 ? ' is-active' : '' ?>" aria-label="Film numero <?= $rank ?>" aria-current="<?= $rank === 1 ? 'true' : 'false' ?>"></button>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <div class="spoty heightAuto notColored FlexCenter" id="projects">
            <div class="limited is-position-relative">
                <div class="spotyContent">
                    <h1><em>Projets</em> sélectionnés</h1>
                    <br><p>Une sélection de quelques-uns de mes projets conçus avec soin.</p>
                </div>
                <div class="spotyContentRight notScroll">
                    <p class="off"><i class="fa-regular fa-circle-dot"></i>&nbsp;Des idées bien construites</p>
                </div>
                <div class="contentGrid">
                    <?php
                        $cpt = 0;
                        foreach ($data['Projects'] as $name => $project) {
                            $constante = ($cpt % 2 === 0) ? "project-offset-sm" : "project-offset";
                            $visibility = $cpt >= 4 ? ' is-hidden-project' : '';
                            echo '
                                <div class="card '.$constante.$visibility.'" data-project-index="'.$cpt.'">
                                    <a href="'.htmlspecialchars($project[4], ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener noreferrer">
                                        <img src="'.htmlspecialchars($project[3], ENT_QUOTES, 'UTF-8').'" alt="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" loading="lazy" decoding="async">
                                        <div class="FlexCenter animatedArrow">↗</div>
                                    </a>
                                    <h3>
                                        <strong>'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'</strong>
                                        <span class="rightH2">'.htmlspecialchars($project[1], ENT_QUOTES, 'UTF-8').'&nbsp;·&nbsp;'.htmlspecialchars($project[2], ENT_QUOTES, 'UTF-8').'</span>
                                    </h3>
                                    <button class="seemore" type="button" data-readme-url="'.htmlspecialchars($project[5], ENT_QUOTES, 'UTF-8').'" data-project-name="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'" data-project-type="'.htmlspecialchars($project[1], ENT_QUOTES, 'UTF-8').'" data-project-year="'.htmlspecialchars($project[2], ENT_QUOTES, 'UTF-8').'">
                                        <span class="description">Fiche projet</span>
                                        &nbsp;-&nbsp;
                                        '.htmlspecialchars($project[0], ENT_QUOTES, 'UTF-8').'
                                    </button>
                                </div>
                            ';
                            $cpt += 1;
                        }
                    ?>
                </div>
                <dialog class="project-readme-modal" aria-labelledby="project-readme-title">
                    <div class="project-readme-loader" data-readme-loader role="status" aria-label="Chargement du README">
                        <span class="project-readme-spinner" aria-hidden="true"></span>
                    </div>
                    <div class="project-readme-shell">
                        <header class="project-readme-header">
                            <div><p class="project-readme-kicker">Fiche projet <span aria-hidden="true">·</span> <span data-readme-meta></span></p><h2 id="project-readme-title" data-readme-title></h2></div>
                            <button type="button" class="project-readme-close" aria-label="Fermer la fiche projet"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                        </header>
                        <div class="project-readme-content" data-readme-content aria-live="polite"><p>Chargement du README…</p></div>
                        <footer class="project-readme-footer"><a data-readme-source target="_blank" rel="noopener noreferrer">Consulter sur GitHub&nbsp;↗</a></footer>
                    </div>
                </dialog>
                <?php if (count($data['Projects']) > 4): ?>
                    <button class="toGithub projects-show-more" type="button" aria-expanded="false">Voir tous les projets sélectionnés</button>
                <?php endif; ?>
            </div>
            <a id="GoToGit" class="toGithub is-hidden-project" href="https://github.com/noaribote" target="_blank">Voir tous mes projets sur GitHub&nbsp;↗</a>
        </div>
        <div class="spoty spotyResponsive FlexCenter">
            <div class="limited FlexCenter is-position-relative">
                <h1 class="centered-quote">
                    <span class="grosseGui">“</span>
                    L'Intelligence Artificielle agit,
                    <br><em>l'Homme réfléchit</em>
                    <span class="mention">
                        <em>«&nbsp;Parce que seul l'Humain pourra contredire une IA sûre d'elle.&nbsp;»</em>
                        <br><br>—&nbsp;Noa
                    </span>
                </h1>
            </div>
        </div>
        <div class="spoty heightAuto notColored FlexCenter" id="skills">
            <div class="limited is-position-relative">
                <h1>Compétences <em>en pratique</em></h1>
                <br><p>J’apprends en faisant, je progresse en partageant.</p>
                <h4>Domaines généraux</h4>
                <div class="skillsContent speciSkillsContent">
                    <?php
                        $compteurSkills = 1;
                         $main = sprintf('%02d', $compteurSkills);
                        echo '<div><span>'.htmlspecialchars($main, ENT_QUOTES, 'UTF-8').'</span><h2>Compétences personnelles</h2><ul>';
                        foreach ($data['Skills'] as $skill) {
                            $compteurSkills++;
                            echo '<li class="noTech">'.htmlspecialchars($skill, ENT_QUOTES, 'UTF-8').'</li>';
                        }
                        echo '</ul></div>';
                    ?>
                </div>
                <p class="langues">
                    <span>Français&nbsp;·&nbsp;Maternelle</span>
                    <span>Anglais&nbsp;·&nbsp;B2+</span>
                    <span>Espagnol&nbsp;·&nbsp;A1+</span>
                </p>
                <h4>Domaines techniques</h4>
                <div class="skillsContent">
                    <?php
                        $compteurSkills = 0;
                        foreach ($data['SkillsDomainesTechniques'] as $skill => $skillstech) {
                            $compteurSkills++;
                            $main = sprintf('%02d', $compteurSkills);
                            echo '<div><span>'.htmlspecialchars($main, ENT_QUOTES, 'UTF-8').'</span><h2>'.htmlspecialchars($skill, ENT_QUOTES, 'UTF-8').'</h2><ul>';
                            foreach ($skillstech as $skills) {
                                $levelIcons = [
                                    '<i class="fa-solid fa-award level-base level-blue" aria-hidden="true"></i>',
                                    '<i class="fa-solid fa-medal level-base level-gold" aria-hidden="true"></i>',
                                    '<i class="fa-solid fa-medal level-base level-silver" aria-hidden="true"></i>',
                                    '<i class="fa-solid fa-medal level-base level-bronze" aria-hidden="true"></i>',
                                ];
                                $level = $levelIcons[(int) $skills['level']] ?? '';
                                echo '<li>'.$level.htmlspecialchars($skills["name"], ENT_QUOTES, 'UTF-8').'</li>';
                            }
                            echo '</ul></div>';
                        }
                    ?>
                </div>
                <p class="langues">
                    <span><i class="fa-solid fa-award level-base level-blue" aria-hidden="true"></i>&nbsp;·&nbsp;Compétence maîtrisée</span>
                    <br><br>
                    <span><i class="fa-solid fa-medal level-base level-gold" aria-hidden="true"></i>&nbsp;·&nbsp;Excellente maîtrise</span>
                    <span><i class="fa-solid fa-medal level-base level-silver" aria-hidden="true"></i>&nbsp;·&nbsp;Bonne maîtrise</span>
                    <span><i class="fa-solid fa-medal level-base level-bronze" aria-hidden="true"></i>&nbsp;·&nbsp;Peu utilisé</span>
                </p>
            </div>
        </div>
        <div class="spoty spotyResponsive FlexCenter">
            <div class="limited FlexCenter is-position-relative">
                <h1 class="centered-quote">
                    <span class="grosseGui">“</span>
                    Le souci du détail,
                    <br><em>sans perdre le sens</em>
                    <span class="mention">
                        <em>« Un bon projet se remarque par ce qu’on voit, et se confirme lorsqu'on ne remarque plus rien. »</em>
                        <br><br>—&nbsp;Noa
                    </span>
                </h1>
            </div>
        </div>
        <div class="spoty heightAuto notColored FlexCenter" id="paths">
            <div class="limited is-position-relative">
                <h1>Un parcours <em>en mouvement</em></h1>
                <br><p>Une pratique construite avec le temps, les rencontres et les projets.</p>
                <div class="paths-filter" role="group" aria-label="Filtrer le parcours">
                    <button type="button" data-path-filter="all" aria-pressed="false">Tout</button>
                    <button type="button" data-path-filter="jobs" aria-pressed="false">Emplois</button>
                    <button type="button" class="is-active" data-path-filter="domain" aria-pressed="true">Emplois du milieu</button>
                    <button type="button" data-path-filter="other-job" aria-pressed="false">Autres emplois</button>
                    <button type="button" data-path-filter="exam" aria-pressed="false">Examens & Certifications</button>
                </div>
                <ol class="paths-timeline" aria-label="Parcours professionnel et certifications">
                    <?php
                        foreach ($data['pathEntries'] as $index => $pathEntry):
                            $entry = $pathEntry['data'];
                            $isExam = $pathEntry['category'] === 'exam';
                            $title = $entry[0] ?? '';
                            $logo = $entry[1] ?? '';
                            $organization = $entry[2] ?? '';
                            $type = $isExam ? '' : ($entry[3] ?? '');
                            $description = $isExam ? ($entry[3] ?? '') : ($entry[4] ?? '');
                            $date = $isExam ? ($entry[4] ?? '') : ($entry[5] ?? '');
                            $place = $isExam ? ($entry[5] ?? '') : ($entry[6] ?? '');
                            $safe = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
                    ?>
                    <li class="paths-item" data-path-index="<?= (int) $index ?>" data-path-category="<?= $safe($pathEntry['category']) ?>">
                        <span class="paths-marker" aria-hidden="true"></span>
                        <article class="paths-card">
                            <div class="paths-card-heading">
                                <img src="/assets/images/logo/<?= $safe($logo) ?>.webp" alt="" loading="lazy">
                                <div class="paths-card-title">
                                    <h2><?= $safe($title) ?></h2>
                                    <p><?= $safe($organization) ?><?= $type !== '' ? ' · '.$safe($type) : '' ?></p>
                                </div>
                                <span class="paths-date"><?= $safe($date) ?></span>
                            </div>
                            <?php if ($description !== ''): ?><p class="paths-description"><?= $safe($description) ?></p><?php endif; ?>
                            <?php if ($place !== ''): ?><p class="paths-place"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?= $safe($place) ?></p><?php endif; ?>
                        </article>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </main>
    <footer class="FlexCenter">
        <section class="limited FlexCenter2 is-position-relative">
            <div id="footerLEFT">
                <h1 id="setNewChartContent">Un&nbsp;projet&nbsp;en&nbsp;tête&nbsp;?<br><em>Parlons-en.</em></h1>
                <p>Une idée à concrétiser, une équipe à rejoindre ou simplement l’envie d’échanger ? Écrivez-moi, je vous répondrai avec plaisir.</p>
                <a href="mailto:noaribotemoral@gmail.com" target="_blank" class="footerButton">M'écrire&nbsp;↗</a>
            </div>
            <div id="footerRIGHT">
                <a href="mailto:noaribotemoral@gmail.com" target="_blank" class="displays notd">
                    <address>noaribotemoral@gmail.com</address>
                    <span>↗</span>
                </a>
                <hr>
                <a href="tel:+33611270226" target="_blank" class="displays notd">
                    <address>06 11 27 02 26</address>
                    <span>↗</span>
                </a>
                <hr>
                <div class="displays">
                    <a href="https://www.instagram.com/noaribote" target="_blank" class="bannerPositionInstagram"></a>
                    <a href="https://www.linkedin.com/in/ribote-noa" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://github.com/noaribote" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github"></i></a>
                    <a href="index?display=blog" target="_self"><i class="fa-solid fa-newspaper"></i><mark class="description-blog">&nbsp;Le&nbsp;Blog</mark></a>
                </div>
            </div>
        </section>
        <section id="end" class="FlexCenter">
            <div class="limited FlexCenter is-position-relative">
                <p class="footerBAS">
                    <span><img src="/assets/images/logo.png" alt="logo"></span>
                    <span id="copyRightAnnee"></span>
                    <span class="style_buttons" id="mentionsBTN">&nbsp;·&nbsp;<button>Mentions légales</button></span>
                    <span class="style_buttons" id="sourceBTN">&nbsp;·&nbsp;<button>Code source du site</button></span>
                    <span><button id="toTOPButton-footer">Haut de page&nbsp;↗</button></span>
                </p>
            </div>
        </section>
    </footer>
    <?php endif; ?>

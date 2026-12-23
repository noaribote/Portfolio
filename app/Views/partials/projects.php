<section class="wrap section" aria-labelledby="gallery-title">
    <h2 class="section-title" id="gallery-title">Mes autres <em>réalisations</em></h2>
    <div class="contentGrid" id="gallery">
        <?php $index = 0;
        foreach ($data['Projects'] as $slug => $project):
            $repository = $githubUrl($project);
        ?>
            <article id="<?= $safe($slug) ?>" class="card<?= $index++ >= 4 ? ' is-hidden-project' : '' ?>">
                <?php require VIEW_PATH . '/partials/project-preview.php'; ?>
                <p class="eyebrow"><?= $safe($project['type']) ?> · <?= $safe($project['year']) ?></p>
                <h3><?= $safe($project['name']) ?></h3>
                <?php require VIEW_PATH . '/partials/project-details.php'; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (count($data['Projects']) > 4): ?>
        <button class="projects-show-more outline" type="button" aria-controls="gallery" aria-expanded="false">Voir tous les projets</button>
    <?php endif; ?>
    <a id="GoToGit" class="outline<?= count($data['Projects']) > 4 ? ' is-hidden-project' : '' ?>" href="https://github.com/noaribote" target="_blank" rel="noopener noreferrer">Tous mes projets sur GitHub ↗</a>
    <dialog class="project-readme-modal" aria-labelledby="project-readme-title">
        <div class="project-readme-shell">
            <header class="project-readme-header">
                <div>
                    <p class="project-readme-kicker">README · <span data-readme-meta></span></p>
                    <h2 id="project-readme-title" data-readme-title></h2>
                </div>
                <button type="button" class="project-readme-close" aria-label="Fermer le README" autofocus>×</button>
            </header>
            <div class="project-readme-loader" data-readme-loader role="status" aria-label="Chargement du README">
                <span class="project-readme-spinner" aria-hidden="true"></span>
            </div>
            <div class="project-readme-content" data-readme-content aria-live="polite"></div>
            <footer class="project-readme-footer"><a data-readme-source target="_blank" rel="noopener noreferrer">Consulter sur GitHub ↗</a></footer>
        </div>
    </dialog>
</section>

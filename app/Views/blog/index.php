<main class="blog-page">
    <header class="blog-header">
        <nav class="limited FlexCenter2 blog-nav">
            <img src="/assets/images/logo.png" alt="logo">
            <div class="responsiveQuotes">
                <h4>Noa RIBOTE</h4>
                <p><i class="fa-regular fa-circle-dot"></i>&nbsp;Veille informatique</p>
            </div>
            <a class="blog-back" href="<?= (strpos($_SERVER['HTTP_HOST'], 'www.') === 0) ? 'https://www.noaribote.fr' : 'https://noaribote.fr' ?>">Retour <i class="fa-regular fa-share-from-square"></i></a>
        </nav>
    </header>
    <section class="blog-content" aria-labelledby="blog-title">
        <p class="blog-kicker"><span></span> JOURNAL DU HACKER · DEVELOPPEZ.COM</p>
        <h1 id="blog-title">La tech <em>en mouvement</em></h1>
        <p class="blog-intro">Une sélection récente autour de l’IA, du web, du développement, de la sécurité et des bases de données.</p>

        <?php if ($data['blogArticles']): ?>
            <div class="blog-grid">
                <?php foreach ($data['blogArticles'] as $article): ?>
                    <article class="blog-card">
                        <div class="blog-meta">
                            <span><?= htmlspecialchars((string) $article['source'], ENT_QUOTES, 'UTF-8') ?></span>
                            <time datetime="
                                <?= htmlspecialchars((string) $article['published'], ENT_QUOTES, 'UTF-8') ?>"><?= date('d/m/Y · H:i', (int) $article['timestamp']) ?>
                            </time>
                        </div>
                        <h2>
                            <a href="<?= htmlspecialchars((string) $article['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                                <?= htmlspecialchars((string) $article['title'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <?php if (!empty($article['description'])): ?><p><?= htmlspecialchars((string) $article['description'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
                        <a class="blog-read" href="<?= htmlspecialchars((string) $article['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Lire l’article <span aria-hidden="true">↗</span></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="blog-empty">
                <i class="fa-solid fa-satellite-dish" aria-hidden="true"></i><p>Les articles ne sont pas disponibles pour le moment. Réessayez un peu plus tard.</p>
            </div>
        <?php endif; ?>
        <p class="blog-credit">Articles sélectionnés automatiquement à partir des flux RSS publics. Chaque lien ouvre le site de sa source.</p>
    </section>
</main>

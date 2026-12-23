<section class="wrap section" id="about" aria-labelledby="about-title">
    <h2 class="section-title" id="about-title">Un peu plus <em>sur moi</em></h2>
    <p>Le week-end, je partage mon temps entre mes projets et mes proches. J’aime aussi prendre la route en musique et développer ma culture cinématographique.</p>
    <div class="interests">
        <div>
            <h3>Sur la route</h3>
            <div class="music" tabindex="0" role="region" aria-label="Ma sélection musicale sur Spotify">
                <?php foreach ($data['SpotifyMusics'] as $index => $track): ?>
                    <iframe title="Sélection Spotify <?= $index + 1 ?>" src="https://open.spotify.com/embed/<?= $safe($track) ?>"
                        width="<?= $data['SpotifyWidth'] ?>" height="<?= $data['SpotifyHeight'] ?>"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <h3>Films et séries</h3>
            <div class="movie-carousel" role="group" aria-label="Classement des films et séries">
                <button class="movie-nav movie-nav-prev" type="button" aria-label="Film précédent" disabled><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                <div class="movie-viewport" aria-live="polite">
                    <div class="rightCenter FlexCenter2">
                        <?php $place = 1; foreach ($data['Movies'] as $movie => $title): ?>
                            <div class="movie-poster">
                                <img src="/assets/images/movie/<?= $safe($movie) ?>.webp" alt="<?= $safe($title) ?>" loading="lazy">
                                <span class="movie-rank FlexCenter">
                                    <?php if ($place === 1): ?>
                                        <i class="fa-solid fa-trophy" aria-label="Premier"></i>
                                    <?php else: ?>
                                        <?= $place ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php $place++; endforeach; ?>
                    </div>
                    <div class="white-shadow" aria-hidden="true"></div>
                </div>
                <button class="movie-nav movie-nav-next" type="button" aria-label="Film suivant"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
            </div>
            <div class="movie-pagination" role="group" aria-label="Position dans la sélection">
                <?php for ($rank = 1; $rank <= count($data['Movies']); $rank++): ?>
                    <button type="button" class="movie-dot" aria-label="Affiche <?= $rank ?>"></button>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</section>

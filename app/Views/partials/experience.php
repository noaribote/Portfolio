<section id="paths" class="wrap section" aria-labelledby="paths-title">
    <h2 class="section-title" id="paths-title">Mon <em>parcours</em></h2>
    <p>Je prépare un bachelor en développement web et web mobile à l’Institut G4 de Lyon depuis septembre 2026.</p>
    <div class="paths-filter" role="group" aria-label="Filtrer le parcours">
        <button type="button" class="is-active" data-path-filter="domain" aria-pressed="true">Expériences web</button>
        <button type="button" data-path-filter="exam" aria-pressed="false">Formation et certifications</button>
        <button type="button" data-path-filter="other-job" aria-pressed="false">Autres expériences</button>
        <button type="button" data-path-filter="all" aria-pressed="false">Tout</button>
    </div>
    <ol class="paths-timeline">
        <?php foreach ($data['pathEntries'] as $pathEntry):
            $entry = $pathEntry['data'];
            $isExam = $pathEntry['category'] === 'exam';
            [$title, $logo, $organization] = $entry;
            $type = $isExam ? '' : $entry[3];
            [$description, $date, $place] = array_slice($entry, $isExam ? 3 : 4, 3);
            $related = $entry[7] ?? null;
        ?>
            <li class="paths-item" data-path-category="<?= $safe($pathEntry['category']) ?>"
                <?php if ($pathEntry['anchor']): ?>id="<?= $safe($pathEntry['anchor']) ?>"<?php endif; ?>>
                <span class="paths-marker" aria-hidden="true"></span>
                <article class="paths-card">
                    <div class="paths-card-heading">
                        <img src="/assets/images/logo/<?= $safe($logo) ?>.webp" alt="" loading="lazy">
                        <div class="paths-card-title">
                            <h3><?= $safe($title) ?></h3>
                            <p><?= $safe(implode(' · ', array_filter([$organization, $type, $place]))) ?></p>
                        </div>
                        <span class="paths-date"><?= $safe($date) ?></span>
                    </div>
                    <?php if ($description): ?><p class="paths-description"><?= $safe($description) ?></p><?php endif; ?>
                    <?php if ($related): ?>
                        <a class="paths-project" href="#<?= $safe($related) ?>">Voir <?= $safe($data['Projects'][$related]['name']) ?> ↑</a>
                    <?php endif; ?>
                </article>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

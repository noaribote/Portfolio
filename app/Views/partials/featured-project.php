<?php
$project = $data['featuredProject'];
$repository = $githubUrl($project);
?>
<section id="projects" class="feature" aria-labelledby="featured-title">
    <div class="wrap">
        <div class="feature-grid" id="xmb">
            <div>
                <p class="eyebrow">Projet personnel · <?= $safe($project['type']) ?></p>
                <h2 class="section-title" id="featured-title"><?= $safe($project['name']) ?></h2>
                <?php require VIEW_PATH . '/partials/project-details.php'; ?>
            </div>
            <figure>
                <?php require VIEW_PATH . '/partials/project-preview.php'; ?>
                <figcaption class="facts">
                    <?php foreach ($project['facts'] as $value => $label): ?>
                        <span><strong><?= $safe($value) ?></strong> <?= $safe($label) ?></span>
                    <?php endforeach; ?>
                </figcaption>
            </figure>
        </div>
        <?php if ($project['stats']): ?>
            <div class="stats" id="xmb-stats">
                <?php foreach ($project['stats'] as $stat):
                    $context = array_filter([$stat['period'] ?? '', $stat['source'] ?? '']);
                ?>
                    <figure>
                        <figcaption>
                            <strong><?= $safe($stat['value']) ?></strong> <?= $safe($stat['label']) ?>
                            <?php if ($context): ?><p class="stack"><?= $safe(implode(' · ', $context)) ?></p><?php endif; ?>
                            <?php if (!empty($stat['definition'])): ?><p><?= $safe($stat['definition']) ?></p><?php endif; ?>
                        </figcaption>
                        <?php foreach ($stat['images'] as $index => $image): ?>
                            <a href="<?= $safe($image) ?>" target="_blank" rel="noopener noreferrer">
                                <img src="<?= $safe($image) ?>" loading="lazy" decoding="async"
                                     alt="Agrandir la capture des statistiques de <?= $safe($stat['label']) ?> (<?= $index + 1 ?>)">
                            </a>
                        <?php endforeach; ?>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

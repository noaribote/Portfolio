<picture>
    <?php foreach ($sources as $maxWidth => $name): ?>
        <source media="(max-width: <?= (int) $maxWidth ?>px)" srcset="<?= $assetUrl(dirname($file) . '/' . $name) ?>">
    <?php endforeach; ?>
    <img src="<?= $assetUrl($file) ?>" alt="<?= $safe($alt) ?>"
         <?= $lazy ? 'loading="lazy" decoding="async"' : 'fetchpriority="high"' ?>>
</picture>

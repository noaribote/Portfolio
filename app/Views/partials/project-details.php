<?php $readme = $repository . '/blob/main/README.md'; ?>
<p data-repo-description="<?= $safe($project['repo']) ?>"><?= $safe($project['intro']) ?></p>
<?php if (isset($project['story'])): ?>
    <p><?= $safe($project['story']) ?></p>
    <p><?= $safe($project['community']) ?></p>
<?php endif; ?>
<details class="project-details">
    <summary>Fiche projet</summary>
    <p class="stack"><?= $safe($project['stack']) ?></p>
    <p><?= $safe($project['details']) ?></p>
</details>
<div class="project-links">
    <?php if (isset($project['site'])): ?>
        <a href="<?= $safe($project['site']) ?>" target="_blank" rel="noopener noreferrer">Visiter le site</a>
    <?php endif; ?>
    <?php if (!empty($project['stats'])): ?>
        <a href="#xmb-stats">Voir les statistiques</a>
    <?php endif; ?>
    <a href="<?= $safe($repository) ?>" target="_blank" rel="noopener noreferrer">Code source</a>
    <a class="seemore" href="<?= $safe($readme) ?>" data-readme-url="<?= $safe($readme) ?>"
       data-project-name="<?= $safe($project['name']) ?>" data-project-type="<?= $safe($project['type']) ?>"
       data-project-year="<?= $safe($project['year'] ?? '') ?>" aria-haspopup="dialog">Informations</a>
</div>

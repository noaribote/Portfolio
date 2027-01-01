<section class="wrap section" id="skills" aria-labelledby="skills-title">
    <h2 class="section-title" id="skills-title">Compétences <em>en pratique</em></h2>
    <dl class="skills">
        <?php foreach ($data['skillExamples'] as [$domain, $tools, $slug]):
            $project = $data['Projects'][$slug];
        ?>
            <div>
                <dt><?= $safe($domain) ?></dt>
                <dd><?= $safe($tools) ?></dd>
                <dd>
                    <a href="<?= $safe($githubUrl($project)) ?>" target="_blank" rel="noopener noreferrer">
                        <?= $safe($project['name']) ?>&nbsp;↗
                    </a>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>
    <p class="stack"><?= $safe(implode(' · ', $data['languages'])) ?></p>
    <?php
    $skillLevels = [
        3 => 'Utilisé',
        2 => 'Acquis',
        1 => 'Confirmé',
        0 => 'Maîtrisé',
    ];
    ?>
    <div class="skills-heading">
        <h3>Domaines techniques</h3>
        <p class="skills-legend" aria-hidden="true">
            <span class="margin-skills-names"><?= $safe($skillLevels[3]) ?></span>
            <?php foreach ($skillLevels as $level => $label): ?>
                <span data-skill-level="<?= $level ?>" title="<?= $safe($label) ?>"></span>
            <?php endforeach; ?>
            <span class="margin-skills-names"><?= $safe($skillLevels[0]) ?></span>
        </p>
    </div>
    <div class="skillsContent">
        <?php foreach ($data['SkillsDomainesTechniques'] as $domain => $skills): ?>
            <details>
                <summary><?= $safe($domain) ?></summary>
                <ul>
                    <?php foreach ($skills as $skill): ?>
                        <li data-skill-level="<?= $safe($skill['level']) ?>"
                            title="<?= $safe($skillLevels[$skill['level']]) ?>"><?= $safe($skill['name']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
    </div>
</section>

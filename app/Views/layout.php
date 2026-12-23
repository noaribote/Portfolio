<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <script>
        // Garder la première image pendant la mise en page initiale.
        const rootStyle = document.documentElement.style;
        rootStyle.setProperty('--entrance-state', 'paused');
        document.addEventListener('DOMContentLoaded', () => {
            requestAnimationFrame(() => requestAnimationFrame(() => {
                rootStyle.removeProperty('--entrance-state');
            }));
        }, { once: true });
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noa Ribote | Développeur web en recherche d’alternance</title>
    <meta name="description" content="<?= htmlspecialchars($data['description'], ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#294668">
    <meta name="author" content="RIBOTE--MORAL Noa">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" type="image/x-icon" href="/assets/images/logo.ico">
    <link rel="icon" href="/assets/favicon.ico">
    <?php
    $styles = [
        'components/animations',
        'components/responsive',
        'components/navigation',
        'components/main',
        'components/readme',
        'components/footer',
        'components/mentions',
        'base',
    ];
    if ($data['showBlog'] ?? false) {
        $styles[] = 'components/blog';
    }
    if (date('m-d') === '10-31' && !$data['showMentions']) {
        $styles[] = 'components/halloween';
    }
    foreach ($styles as $style):
        $path = '/css/' . $style . '.css';
    ?>
        <link rel="stylesheet" href="<?= $path ?>?v=<?= filemtime(PUBLIC_PATH . $path) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= $data['showMentions'] ? 'mentions-open' : (($data['showBlog'] ?? false) ? 'blog-open' : '') ?>">
<?= $data['content'] ?>
<script type="module" src="/js/app.js"></script>
</body>
</html>

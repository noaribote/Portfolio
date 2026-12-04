<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noa Ribote | Développeur Full-Stack & Étudiant</title>
    <meta name="description" content="<?php require VIEW_PATH . '/partials/description.php'; ?>">
    <meta name="author" content="RIBOTE--MORAL Noa">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" type="image/x-icon" href="/assets/images/logo.ico">
    <link rel="icon" href="/assets/favicon.ico">
    <link rel="stylesheet" href="/css/base.css">
    <?php if ($data['showBlog'] ?? false): ?>
        <link rel="stylesheet" href="/css/components/blog.css">
    <?php endif; ?>
    <?php if (date('d') === '31' && date('m') === '10' && !$data['showMentions']): ?>
        <link rel="stylesheet" href="/css/components/halloween.css">
    <?php endif; ?>
</head>
<body class="<?= $data['showMentions'] ? 'mentions-open' : (($data['showBlog'] ?? false) ? 'blog-open' : '') ?>">
<?= $data['content'] ?>
<script type="module" src="/js/app.js"></script>
</body>
</html>

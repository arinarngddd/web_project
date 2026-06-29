<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($c['#title']) ? $c['#title'] : 'Drupal-Coder' ?></title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link rel="stylesheet" href="css/shrift/import.css">
    <link rel="stylesheet" href="css/desktop/additional.css">
    <link rel="stylesheet" href="css/desktop/header-block.css">
    <link rel="stylesheet" href="css/desktop/services-block.css">
    <link rel="stylesheet" href="css/desktop/support-block.css">
    <link rel="stylesheet" href="css/desktop/plan-block.css">
    <link rel="stylesheet" href="css/desktop/team-block.css">
    <link rel="stylesheet" href="css/desktop/cases-block.css">
    <link rel="stylesheet" href="css/desktop/reviews-block.css">
    <link rel="stylesheet" href="css/desktop/partners-block.css">
    <link rel="stylesheet" href="css/desktop/faq-block.css">
    <link rel="stylesheet" href="css/desktop/webform-block.css">
</head>
<body>
<?php foreach ($c['#content'] as $content) { echo $content; } ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="js/accordion.js"></script>
    <script src="js/slider.js"></script>
    <script src="js/form.js"></script>
</body>
</html>
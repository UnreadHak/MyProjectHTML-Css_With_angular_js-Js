<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Scripts -->
<script src="JS/angular.js<?php echo '?t='.time(); ?>"></script>
<script src="JS/angular_scripts.js<?php echo '?t='.time(); ?>"></script>
<script src="JS/scripts.js<?php echo '?t='.time(); ?>"></script>

<!-- Swiper -->
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

<!-- CSS -->
<link rel="stylesheet" href="CSS/Styles.css<?php echo '?t='.time(); ?>"/>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Bokor&family=Content:wght@400;700&family=Domine:wght@400..700&family=Gravitas+One&family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-bold-rounded/css/uicons-bold-rounded.css">
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>

<title>Healthy Vegetable Store</title>
</head>

<body>

<?php include("Template/".(isset($_GET["T"]) ? $_GET["T"] : "defualt").".php"); ?>

</body>
</html>
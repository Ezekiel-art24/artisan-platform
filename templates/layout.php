<?php use App\Core\View; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title ?? 'Home') ?> | Artisans of Bertoua</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="top">
        <a class="brand" href="/">Artisans of Bertoua</a>
        <nav><a href="/">Home</a></nav>
    </header>
    <div class="weave" aria-hidden="true"></div>
    <main><?= $content ?></main>
    <footer>Traditional crafts from the East Region of Cameroon</footer>
</body>
</html>

<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;

try {
    $user = Auth::user();
} catch (Throwable) {
    $user = null; // the error page must still show when the database is down
}
?>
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
        <nav>
            <a href="/">Home</a>
            <?php if ($user === null): ?>
                <a href="/login">Log in</a>
                <a href="/register">Register</a>
            <?php else: ?>
                <a href="<?= Auth::homePath($user['role']) ?>"><?= ['customer' => 'My account', 'artisan' => 'My workshop', 'admin' => 'Administration'][$user['role']] ?></a>
                <form method="post" action="/logout">
                    <?= Csrf::field() ?>
                    <button class="link">Log out</button>
                </form>
            <?php endif; ?>
        </nav>
    </header>
    <div class="weave" aria-hidden="true"></div>
    <main><?= $content ?></main>
    <footer>Traditional crafts from the East Region of Cameroon</footer>
</body>
</html>

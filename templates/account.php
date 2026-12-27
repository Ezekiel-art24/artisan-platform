<?php use App\Core\View; ?>
<h1><?= View::e($title) ?></h1>
<p>Welcome, <?= View::e($name) ?>.</p>
<p class="note"><?= View::e($message) ?></p>

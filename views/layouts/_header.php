<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<header id="header">
    <nav class="topbar" aria-label="Main navigation">
        <div class="topbar-inner">
            <?= Html::a('DEV', Yii::$app->homeUrl, [
                'class' => 'dev-logo',
                'aria-label' => 'DEV Community home',
            ]) ?>

            <form class="topbar-search" role="search" action="<?= Html::encode(Yii::$app->request->baseUrl) ?>" method="get">
                <svg aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M10.5 3a7.5 7.5 0 1 0 4.68 13.36l4.23 4.23 1.42-1.42-4.23-4.23A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z"/>
                </svg>
                <input type="search" name="q" placeholder="Search..." aria-label="Search">
            </form>

            <div class="topbar-actions">
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Log in', ['/site/login'], ['class' => 'login-link']) ?>
                <?php else: ?>
                    <?= Html::a('Create Post', ['/post/create'], ['class' => 'create-post']) ?>
                <?php endif ?>
                <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Switch to dark mode">🌙</button>
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Create account', ['/site/login'], ['class' => 'create-post create-account']) ?>
                <?php else: ?>
                    <?= Html::a('Log out', ['/site/logout'], [
                        'class' => 'login-link',
                        'data-method' => 'post',
                    ]) ?>
                <?php endif ?>
            </div>
        </div>
    </nav>
</header>

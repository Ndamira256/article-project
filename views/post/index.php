<?php

/** @var yii\web\View $this */
/** @var app\models\Posts[] $posts */

use yii\helpers\Html;

$this->title = 'DEV Community';
$this->params['meta_description'] = 'A community of developers sharing knowledge and growing together.';
?>
<div class="site-index dev-feed-page">
    <aside class="dev-left-sidebar">
        <div class="welcome-card left-welcome-card">
            <h2>DEV Community is a community of <strong>4,246,770</strong> amazing developers</h2>
            <p>We're a place where coders share, stay up-to-date and grow their careers.</p>
            <div>
                <?= Yii::$app->user->isGuest
                    ? Html::a('Create account', ['/site/login'], ['class' => 'welcome-create'])
                    : Html::a('Write a post', ['/post/create'], ['class' => 'welcome-create']) ?>
                <?= Yii::$app->user->isGuest ? Html::a('Log in', ['/site/login'], ['class' => 'welcome-login']) : '' ?>
            </div>
        </div>

        <nav class="primary-nav" aria-label="Primary">
            <a href="#"><span>🏠</span> Home</a>
            <a href="#"><span>🏆</span> DEV Challenges</a>
            <a href="#"><span>👥</span> DEV++</a>
            <a href="#"><span>🎬</span> Videos</a>
            <a href="#"><span>💡</span> DEV Help</a>
            <a href="#"><span>❤️</span> Advertise on DEV</a>
            <a href="#"><span>🏛️</span> Organization Accounts</a>
            <a href="#"><span>✨</span> DEV Showcase</a>
            <a href="#"><span>😎</span> About</a>
            <a href="#"><span>🔥</span> Contact</a>
            <a href="#"><span>🛍️</span> DEV Shop</a>
            <a href="#"><span>MLH</span> MLH</a>
            <a href="#"><span>📊</span> Trends</a>
        </nav>

        <h2 class="sidebar-section-heading">Other</h2>
        <nav class="primary-nav secondary-nav" aria-label="Other">
            <a href="#"><span>👍</span> Code of Conduct</a>
            <a href="#"><span>🕶️</span> Privacy Policy</a>
            <a href="#"><span>👀</span> Terms of Use</a>
        </nav>

        <nav class="social-nav" aria-label="Social media">
            <a href="#" aria-label="X">𝕏</a>
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="GitHub">●</a>
            <a href="#" aria-label="Instagram">◎</a>
            <a href="#" aria-label="Twitch">▰</a>
            <a href="#" aria-label="Mastodon">M</a>
            <a href="#" aria-label="Bluesky">☁</a>
        </nav>

        <h2 class="sidebar-section-heading popular-tags-heading">Popular Tags</h2>
        <nav class="popular-tags" aria-label="Popular tags">
            <a href="#">#webdev</a>
            <a href="#">#javascript</a>
            <a href="#">#beginners</a>
            <a href="#">#programming</a>
            <a href="#">#tutorial</a>
            <a href="#">#react</a>
            <a href="#">#python</a>
            <a href="#">#ai</a>
        </nav>
    </aside>

    <section class="feed-column" aria-label="Posts">
        <div class="feed-heading">
            <nav class="feed-tabs" aria-label="Post filters">
                <a class="active" href="#">Relevant</a>
                <a href="#">Latest</a>
                <a href="#">Top</a>
            </nav>
            <button type="button" class="feed-options" aria-label="Post options">•••</button>
        </div>

        <article class="post-card post-card-featured">
            <div class="sponsor-label">DEV is Hiring <button type="button" aria-label="Close">×</button></div>
            <div class="post-cover lighthouse-cover">
                <div class="lighthouse-sky"></div>
                <div class="lighthouse-beam"></div>
                <div class="lighthouse"></div>
            </div>
            <h3 class="sponsor-title">Want to make DEV your full-time job?</h3>
            <p class="sponsor-copy">We're hiring a full-time Community Manager to be the day-to-day steward of DEV. Read the post and apply.</p>
            <div class="post-author">
                <div class="avatar avatar-dev">DEV</div>
                <div><strong>Jess Lee</strong><small>for The DEV Team &middot; Nov 6</small></div>
            </div>
            <h2>Want to make DEV your full-time job? We're hiring a Community Manager!</h2>
            <div class="post-tags"><a href="#">#career</a><a href="#">#meta</a><a href="#">#hiring</a></div>
            <div class="post-actions">
                <span>❤️ 220 reactions</span><span>💬 50 comments</span><small>2 min read</small>
                <button type="button" class="post-menu" aria-label="Post options">•••</button>
            </div>
        </article>

        <?php foreach ($posts as $index => $post): ?>
            <?php
                $title = trim((string) $post->title) !== ''
                    ? (string) $post->title
                    : 'Untitled community post';
                $content = trim((string) $post->content);
                $excerpt = $content !== ''
                    ? substr(preg_replace('/\s+/', ' ', strip_tags($content)), 0, 180)
                    : 'A community post shared on DEV Community.';
                $date = $post->created_at
                    ? date('M j', strtotime((string) $post->created_at))
                    : 'Recently';
            ?>
            <article class="post-card">
                <?php if ($index === 0): ?>
                    <div class="post-cover cover-blue">
                        <div class="code-window">
                            <div class="code-window-bar"><i></i><i></i><i></i></div>
                            <div class="code-lines">
                                <b>01</b><span>communityPost &#123;</span>
                                <b>02</b><span>&nbsp;&nbsp;learn: true;</span>
                                <b>03</b><span>&nbsp;&nbsp;share: true;</span>
                                <b>04</b><span>&#125;</span>
                            </div>
                        </div>
                    </div>
                <?php endif ?>
                <div class="post-author">
                    <div class="avatar <?= $index % 4 === 0 ? 'avatar-orange' : ($index % 4 === 1 ? 'avatar-green' : ($index % 4 === 2 ? 'avatar-pink' : 'avatar-blue')) ?>">C</div>
                    <div><strong>Community Member</strong><small><?= Html::encode($date) ?></small></div>
                </div>
                <h2><?= Html::encode($title) ?></h2>
                <p class="database-post-excerpt"><?= Html::encode($excerpt) ?></p>
                <div class="post-tags"><a href="#">#community</a><a href="#">#programming</a></div>
                <div class="post-actions">
                    <span>♡ 0 reactions</span><span>💬 0 comments</span><small><?= Html::encode(date('M j', strtotime((string) $post->created_at ?: 'now'))) ?></small>
                    <button type="button" class="post-menu" aria-label="Post options">•••</button>
                </div>
            </article>
        <?php endforeach ?>

        <?php if (!$posts): ?>
            <article class="post-card">
                <div class="post-author">
                    <div class="avatar avatar-blue">DEV</div>
                    <div><strong>DEV Community</strong><small>Ready for your first post</small></div>
                </div>
                <h2>Start the conversation</h2>
                <p class="database-post-excerpt">Create a post from the dashboard and it will appear here.</p>
            </article>
        <?php endif ?>
    </section>

    <aside class="dev-right-sidebar">
        <section class="census-card">
            <span class="census-label">Developer Census</span>
            <div class="census-panel">
                <div class="census-logo">MLH <b>DEV</b><strong>DEVELOPER<br>CENSUS</strong></div>
                <h2>The Developer Census is open <span>🎉</span></h2>
                <p>30–35 minutes on AI, tools, and how you learn. Finish it for a chance to win prizes and swag.</p>
                <a href="#">Take the census →</a>
            </div>
        </section>

        <section class="sidebar-card">
            <div class="sidebar-card-title trending-title"><h2>trending guides/resources</h2></div>
            <a class="sidebar-item" href="#"><strong>2 Agent Skills Every Frontend Developer Should Try</strong></a>
            <a class="sidebar-item" href="#"><strong>T3 Code: A Free, Open-Source Control Panel for Claude Code</strong></a>
            <a class="sidebar-item" href="#"><strong>Gestalt: The Stealth AI Model at the Top of a Design Benchmark</strong></a>
            <a class="sidebar-item" href="#"><strong>A 9.8 Linux TCP Bug Gave Remote Root in 53 Minutes</strong></a>
            <a class="sidebar-item" href="#"><strong>REA GitHub Tutorial: Reverse Engineer GitHub Projects</strong></a>
        </section>
    </aside>
</div>

<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Find Your Gaming Squad';
require __DIR__ . '/header.php';
?>
<main>
    <section class="hero">
        <span class="eyebrow">YOUR NEXT TEAMMATE IS OUT THERE</span>
        <h1>Find Your Perfect <span>Gaming Squad</span></h1>
        <p>Connect with gamers, discover new teammates and jump into sessions for the games you love.</p>
        <div class="hero-buttons">
            <a href="games.php" class="btn">Browse Games</a>
            <?php if (!is_logged_in()): ?><a href="register.php" class="btn btn-secondary">Join SquadFinder</a><?php else: ?><a href="sessions.php" class="btn btn-secondary">Find a Session</a><?php endif; ?>
        </div>
    </section>
    <section class="features page">
        <h2>Level up your multiplayer experience</h2>
        <p class="section-intro">Everything you need to find players and get your next game going.</p>
        <div class="feature-container">
            <article class="feature-card"><div class="feature-icon">⌕</div><h3>Find Gamers</h3><p>Discover players who enjoy the same games and platforms as you.</p></article>
            <article class="feature-card"><div class="feature-icon">▣</div><h3>Join Sessions</h3><p>Find an open squad, check the skill level and join the action.</p></article>
            <article class="feature-card"><div class="feature-icon">＋</div><h3>Create Your Squad</h3><p>Host a session and bring other players together.</p></article>
        </div>
    </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>

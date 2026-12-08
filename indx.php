<?php
// Game library data (associative array)
$games = [
    [
        'title' => 'Elden Ring',
        'platform' => 'PC',
        'genre' => 'Action RPG',
        'release_year' => 2022,
        'status' => 'Completed',
        'hours_played' => 115,
        'rating' => 9.5,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1245620/header.jpg',
    ],
    [
        'title' => 'The Legend of Zelda: Tears of the Kingdom',
        'platform' => 'Nintendo Switch',
        'genre' => 'Adventure',
        'release_year' => 2023,
        'status' => 'Playing',
        'hours_played' => 64,
        'rating' => 9.4,
        'image' => 'https://upload.wikimedia.org/wikipedia/en/f/fb/The_Legend_of_Zelda_Tears_of_the_Kingdom_cover.jpg',
    ],
    [
        'title' => 'Hades',
        'platform' => 'PC',
        'genre' => 'Roguelike',
        'release_year' => 2020,
        'status' => 'Completed',
        'hours_played' => 48,
        'rating' => 9.2,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1145360/header.jpg',
    ],
    [
        'title' => 'God of War Ragnarök',
        'platform' => 'PlayStation 5',
        'genre' => 'Action Adventure',
        'release_year' => 2022,
        'status' => 'Completed',
        'hours_played' => 42,
        'rating' => 9.1,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2322010/header.jpg',
    ],
    [
        'title' => 'Cyberpunk 2077',
        'platform' => 'PC',
        'genre' => 'RPG',
        'release_year' => 2020,
        'status' => 'Playing',
        'hours_played' => 37,
        'rating' => 8.8,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/header.jpg',
    ],
    [
        'title' => 'Hollow Knight',
        'platform' => 'Nintendo Switch',
        'genre' => 'Metroidvania',
        'release_year' => 2017,
        'status' => 'Backlog',
        'hours_played' => 6,
        'rating' => 9.0,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/367520/header.jpg',
    ],
    [
        'title' => 'Baldur\'s Gate 3',
        'platform' => 'PC',
        'genre' => 'CRPG',
        'release_year' => 2023,
        'status' => 'Backlog',
        'hours_played' => 12,
        'rating' => 9.7,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1086940/header.jpg',
    ],
    [
        'title' => 'Spider-Man 2',
        'platform' => 'PlayStation 5',
        'genre' => 'Action Adventure',
        'release_year' => 2023,
        'status' => 'Completed',
        'hours_played' => 28,
        'rating' => 8.9,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/header.jpg',
    ],
    [
        'title' => 'Red Dead Redemption 2',
        'platform' => 'PC',
        'genre' => 'Open World',
        'release_year' => 2019,
        'status' => 'Completed',
        'hours_played' => 92,
        'rating' => 9.6,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1174180/header.jpg',
    ],
    [
        'title' => 'Stardew Valley',
        'platform' => 'Nintendo Switch',
        'genre' => 'Farming Sim',
        'release_year' => 2016,
        'status' => 'Playing',
        'hours_played' => 85,
        'rating' => 9.3,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/413150/header.jpg',
    ],
    [
        'title' => 'Persona 5 Royal',
        'platform' => 'PlayStation 5',
        'genre' => 'JRPG',
        'release_year' => 2022,
        'status' => 'Backlog',
        'hours_played' => 18,
        'rating' => 9.6,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1687950/header.jpg',
    ],
    [
        'title' => 'Ghost of Tsushima',
        'platform' => 'PlayStation 5',
        'genre' => 'Action',
        'release_year' => 2020,
        'status' => 'Completed',
        'hours_played' => 54,
        'rating' => 9.2,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2215430/header.jpg',
    ],
    [
        'title' => 'Halo Infinite',
        'platform' => 'Xbox Series X',
        'genre' => 'FPS',
        'release_year' => 2021,
        'status' => 'Playing',
        'hours_played' => 31,
        'rating' => 8.4,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1240440/header.jpg',
    ],
    [
        'title' => 'Forza Horizon 5',
        'platform' => 'Xbox Series X',
        'genre' => 'Racing',
        'release_year' => 2021,
        'status' => 'Backlog',
        'hours_played' => 14,
        'rating' => 8.9,
        'image' => 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/header.jpg',
    ],
];

// Validate ?status filter param
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : 'All';
$allowedStatuses = ['All', 'Playing', 'Completed', 'Backlog'];
if (!in_array($selectedStatus, $allowedStatuses, true)) {
    $selectedStatus = 'All';
}

// Collect unique platforms for filter
$allowedPlatforms = ['All'];
foreach ($games as $game) {
    if (!in_array($game['platform'], $allowedPlatforms, true)) {
        $allowedPlatforms[] = $game['platform'];
    }
}

// Validate ?platform filter param
$selectedPlatform = isset($_GET['platform']) ? $_GET['platform'] : 'All';
if (!in_array($selectedPlatform, $allowedPlatforms, true)) {
    $selectedPlatform = 'All';
}

// Tally stats and filter games
$totalGames = count($games);
$totalHours = 0;
$completedCount = 0;
$ratingSum = 0;
$filteredGames = [];

foreach ($games as $game) {
    $totalHours += $game['hours_played'];
    $ratingSum += $game['rating'];

    if ($game['status'] === 'Completed') {
        $completedCount++;
    }

    $matchesStatus = ($selectedStatus === 'All' || $game['status'] === $selectedStatus);
    $matchesPlatform = ($selectedPlatform === 'All' || $game['platform'] === $selectedPlatform);

    if ($matchesStatus && $matchesPlatform) {
        $filteredGames[] = $game;
    }
}

$averageRating = $totalGames > 0 ? round($ratingSum / $totalGames, 1) : 0;

// Escape HTML output safely
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Keep both filters in URL
function buildFilterUrl(string $status, string $platform): string
{
    return '?' . http_build_query([
        'status' => $status,
        'platform' => $platform,
    ]);
}

$hasActiveFilter = ($selectedStatus !== 'All' || $selectedPlatform !== 'All');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Gaming Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <span class="header-eyebrow">Personal Library</span>
            <h1>My Gaming Collection</h1>
            
        </header>

        <!-- Summary stats -->
        <section class="stats-grid" aria-label="Collection summary">
            <div class="stat-card">
                <span class="stat-label">Total Games</span>
                <span class="stat-value"><?php echo $totalGames; ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Completed</span>
                <span class="stat-value"><?php echo $completedCount; ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Hours Played</span>
                <span class="stat-value"><?php echo $totalHours; ?> hrs</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Avg. Rating</span>
                <span class="stat-value"><?php echo $averageRating; ?> / 10</span>
            </div>
        </section>

        <!-- Status & platform filters -->
        <section class="filters-panel" aria-label="Filter collection">
            <nav class="filter-bar" aria-label="Filter games by status">
                <span class="filter-label">Status:</span>
                <?php foreach ($allowedStatuses as $statusOption): ?>
                    <?php $isActive = ($selectedStatus === $statusOption); ?>
                    <a
                        href="<?php echo escape(buildFilterUrl($statusOption, $selectedPlatform)); ?>"
                        class="filter-btn <?php echo $isActive ? 'active' : ''; ?>"
                    >
                        <?php echo escape($statusOption); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <nav class="filter-bar" aria-label="Filter games by platform">
                <span class="filter-label">Platform:</span>
                <?php foreach ($allowedPlatforms as $platformOption): ?>
                    <?php $isActive = ($selectedPlatform === $platformOption); ?>
                    <a
                        href="<?php echo escape(buildFilterUrl($selectedStatus, $platformOption)); ?>"
                        class="filter-btn <?php echo $isActive ? 'active' : ''; ?>"
                    >
                        <?php echo escape($platformOption); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <!-- Game gallery -->
        <main>
            <div class="results-bar">
                <p class="results-count">
                    Showing <strong><?php echo count($filteredGames); ?></strong>
                    <?php echo count($filteredGames) === 1 ? 'game' : 'games'; ?>
                    <?php if ($selectedStatus !== 'All'): ?>
                        in <strong><?php echo escape($selectedStatus); ?></strong>
                    <?php endif; ?>
                    <?php if ($selectedPlatform !== 'All'): ?>
                        on <strong><?php echo escape($selectedPlatform); ?></strong>
                    <?php endif; ?>
                </p>

                <?php if ($hasActiveFilter): ?>
                    <a href="<?php echo escape(buildFilterUrl('All', 'All')); ?>" class="reset-link">
                        Reset filters
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($filteredGames)): ?>
                <div class="empty-state">
                    <p>No games match the selected filters.</p>
                    <a href="<?php echo escape(buildFilterUrl('All', 'All')); ?>" class="filter-btn active">
                        Show all games
                    </a>
                </div>
            <?php else: ?>
                <section class="gallery-grid" aria-label="Game media gallery">
                    <?php foreach ($filteredGames as $game): ?>
                        <?php // Build CSS status badge class ?>
                        <?php $statusClass = 'status-' . strtolower($game['status']); ?>
                        <figure class="game-card">
                            <div class="card-image-wrapper">
                                <img
                                    src="<?php echo escape($game['image']); ?>"
                                    alt="<?php echo escape($game['title']); ?> cover"
                                    class="game-cover"
                                    loading="lazy"
                                >
                                <span class="rating-pill" title="Personal rating">
                                    <span class="star-icon" aria-hidden="true">&#9733;</span>
                                    <?php echo number_format((float) $game['rating'], 1); ?>
                                </span>
                            </div>

                            <figcaption class="card-body">
                                <div class="card-top">
                                    <span class="platform-tag"><?php echo escape($game['platform']); ?></span>
                                    <span class="status-badge <?php echo escape($statusClass); ?>">
                                        <?php echo escape($game['status']); ?>
                                    </span>
                                </div>

                                <h2 class="game-title"><?php echo escape($game['title']); ?></h2>

                                <dl class="game-details">
                                    <div class="detail-item">
                                        <dt>Genre</dt>
                                        <dd><?php echo escape($game['genre']); ?></dd>
                                    </div>
                                    <div class="detail-item">
                                        <dt>Released</dt>
                                        <dd><?php echo (int) $game['release_year']; ?></dd>
                                    </div>
                                    <div class="detail-item">
                                        <dt>Playtime</dt>
                                        <dd><?php echo (int) $game['hours_played']; ?> hrs</dd>
                                    </div>
                                </dl>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

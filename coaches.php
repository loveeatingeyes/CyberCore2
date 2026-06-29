<?php 
require_once 'db.php'; 
include_once 'header.php'; 

$selected_discipline = isset($_GET['discipline']) ? trim($_GET['discipline']) : '';
$selected_role = isset($_GET['role']) ? trim($_GET['role']) : '';

$sql = "SELECT 
            c.id_coach, 
            u.username, 
            d.name_discipline AS discipline, 
            c.in_game_role AS role, 
            c.stats_value, 
            c.price_per_hour AS price, 
            c.rating 
        FROM Coaches c
        JOIN Users u ON c.id_user = u.id_user
        JOIN Disciplines d ON u.id_discipline = d.id_disciplines
        WHERE 1=1";

$params = [];

if (!empty($selected_discipline)) {
    $db_discipline = $selected_discipline;
    if ($selected_discipline === 'CS 2') $db_discipline = 'Counter-Strike 2';
    if ($selected_discipline === 'LoL') $db_discipline = 'League of Legends';

    $sql .= " AND d.name_discipline = ?";
    $params[] = $db_discipline;
}

if (!empty($selected_role)) {
    $sql .= " AND c.in_game_role = ?";
    $params[] = $selected_role;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$filtered_coaches = $stmt->fetchAll();
?>

<section class="page-header">
    <h1>НАШИ НАСТАВНИКИ</h1>
    <p>Выбери коуча, который подходит именно тебе. От про-игроков тир-1 сцены до узких специалистов по микро-контролю.</p>
</section>

<section class="catalog-container">
    <aside class="filters-sidebar">
        <div class="filter-group">
            <h3>ДИСЦИПЛИНА</h3>
            <div class="modern-tags">
                <a href="coaches.php" class="tag-btn <?= empty($selected_discipline) ? 'active' : '' ?>">Все игры</a>
                <a href="coaches.php?discipline=Dota+2" class="tag-btn <?= $selected_discipline == 'Dota 2' ? 'active' : '' ?>">Dota 2</a>
                <a href="coaches.php?discipline=CS+2" class="tag-btn <?= $selected_discipline == 'CS 2' ? 'active' : '' ?>">CS 2</a>
                <a href="coaches.php?discipline=Valorant" class="tag-btn <?= $selected_discipline == 'Valorant' ? 'active' : '' ?>">Valorant</a>
                <a href="coaches.php?discipline=LoL" class="tag-btn <?= $selected_discipline == 'LoL' ? 'active' : '' ?>">LoL</a>
            </div>
        </div>

        <div class="filter-group">
            <h3>ИГРОВАЯ РОЛЬ</h3>
            <div class="modern-tags">
                <a href="coaches.php?discipline=<?= urlencode($selected_discipline) ?>" class="tag-btn <?= empty($selected_role) ? 'active' : '' ?>">Все роли</a>
                
                <?php if ($selected_discipline === 'Dota 2'): ?>
                    <a href="coaches.php?discipline=Dota+2&role=<?= urlencode('Керри / Поз 1') ?>" class="tag-btn <?= $selected_role == 'Керри / Поз 1' ? 'active' : '' ?>">Керри / Поз 1</a>
                    <a href="coaches.php?discipline=Dota+2&role=<?= urlencode('Мид') ?>" class="tag-btn <?= $selected_role == 'Мид' ? 'active' : '' ?>">Мид</a>
                    <a href="coaches.php?discipline=Dota+2&role=<?= urlencode('Оффлейн') ?>" class="tag-btn <?= $selected_role == 'Оффлейн' ? 'active' : '' ?>">Оффлейн</a>
                    <a href="coaches.php?discipline=Dota+2&role=<?= urlencode('Саппорт') ?>" class="tag-btn <?= $selected_role == 'Саппорт' ? 'active' : '' ?>">Саппорт</a>
                <?php elseif ($selected_discipline === 'CS 2'): ?>
                    <a href="coaches.php?discipline=CS+2&role=<?= urlencode('Снайпер') ?>" class="tag-btn <?= $selected_role == 'Снайпер' ? 'active' : '' ?>">Снайпер</a>
                    <a href="coaches.php?discipline=CS+2&role=<?= urlencode('IGL (Капитан)') ?>" class="tag-btn <?= $selected_role == 'IGL (Капитан)' ? 'active' : '' ?>">IGL (Капитан)</a>
                <?php elseif ($selected_discipline === 'Valorant'): ?>
                    <a href="coaches.php?discipline=Valorant&role=<?= urlencode('Керри / Дуэлянт') ?>" class="tag-btn <?= $selected_role == 'Керри / Дуэлянт' ? 'active' : '' ?>">Керри / Дуэлянт</a>
                    <a href="coaches.php?discipline=Valorant&role=<?= urlencode('IGL (Капитан)') ?>" class="tag-btn <?= $selected_role == 'IGL (Капитан)' ? 'active' : '' ?>">IGL (Капитан)</a>
                <?php elseif ($selected_discipline === 'LoL'): ?>
                    <a href="coaches.php?discipline=LoL&role=<?= urlencode('Мид') ?>" class="tag-btn <?= $selected_role == 'Мид' ? 'active' : '' ?>">Мид</a>
                    <a href="coaches.php?discipline=LoL&role=<?= urlencode('Керри / ADC') ?>" class="tag-btn <?= $selected_role == 'Керри / ADC' ? 'active' : '' ?>">Керри / ADC</a>
                    <a href="coaches.php?discipline=LoL&role=<?= urlencode('Саппорт') ?>" class="tag-btn <?= $selected_role == 'Саппорт' ? 'active' : '' ?>">Саппорт</a>
                <?php endif; ?>
            </div>
        </div>
    </aside>

    <main class="coaches-grid">
        <?php if (!empty($filtered_coaches)): ?>
            <?php foreach ($filtered_coaches as $coach): 
                $parts = explode('|', $coach['stats_value']);
                $stat_val = $parts[0];
                $stat_lbl = isset($parts[1]) ? $parts[1] : 'Рейтинг';
            ?>
                <div class="coach-card">
                    <div class="coach-avatar-wrapper">
                        <img src="assets/img/coaches/<?= htmlspecialchars($coach['username']) ?>.jpg" alt="Аватар <?= htmlspecialchars($coach['username']) ?>" class="coach-avatar">
                        <div class="coach-game-badge"><?= mb_strtoupper($coach['discipline'] == 'Counter-Strike 2' ? 'CS 2' : $coach['discipline']) ?></div>
                    </div>
                    <div class="coach-info">
                        <h3><?= htmlspecialchars($coach['username']) ?></h3>
                        <div class="coach-role">Позиция: <?= htmlspecialchars($coach['role']) ?></div>
                        <div class="coach-stats">
                            <div class="stat-col"><span class="val"><?= htmlspecialchars($stat_val) ?></span><span class="lbl"><?= htmlspecialchars($stat_lbl) ?></span></div>
                            <div class="stat-col"><span class="val"><?= htmlspecialchars($coach['rating']) ?></span><span class="lbl">Рейтинг</span></div>
                        </div>
                        <div class="coach-price"><?= number_format($coach['price'], 0, '', ' ') ?> ₽ / ЧАС</div>
                        <a href="#" class="btn btn-outline">Смотреть профиль</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: span 3; text-align: center; color: var(--text-secondary); padding: 40px 0;">
                <p>По вашему запросу наставники не найдены.</p>
                <a href="coaches.php" class="btn" style="margin-top: 20px;">Сбросить фильтры</a>
            </div>
        <?php endif; ?>
    </main>
</section>

<?php 
include_once 'footer.php'; 
?>
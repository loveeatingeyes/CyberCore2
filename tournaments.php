<?php 
require_once 'db.php'; 
include_once 'header.php'; 
?>

<section class="page-header">
    <h1>Турнирная Арена</h1>
    <p>Участвуй во внутренних лигах и открытых капах CyberCore. Проверь свои навыки против других учеников, собери команду и выигрывай реальные призовые и часы коучинга.</p>
</section>

<section class="tournaments-container">
    <div class="featured-tournament">
        <img src="assets/img/tournaments/featured_banner.png" alt="Баннер турнира" class="featured-bg">
        <div class="featured-overlay"></div>
        <div class="featured-content-wrapper">
            <div class="featured-info-side">
                <div class="status-badge open">РЕГИСТРАЦИЯ ОТКРЫТА</div>
                <h2>CYBERCORE SUMMER CUP 2026</h2>
                <div class="featured-details">
                    <div class="detail-item">Дисциплина: <span>Dota 2</span></div>
                    <div class="detail-item">Формат: <span>5v5 (Captains Mode)</span></div>
                </div>
                <button class="btn btn-primary-action">Подать заявку</button>
            </div>
            <div class="prize-pool-side">
                <div class="prize-lbl">Призовой фонд</div>
                <div class="prize-val">250 000 ₽</div>
                <div class="prize-sub">+ 50 часов Premium-коучинга</div>
            </div>
        </div>
    </div>

    <div class="section-nav">
        <h3>РАСПИСАНИЕ ТУРНИРОВ</h3>
        <div class="filters">
            <button class="filter-btn active">Все турниры</button>
            <button class="filter-btn">Dota 2</button>
            <button class="filter-btn">CS 2</button>
            <button class="filter-btn">Valorant</button>
        </div>
    </div>

    <div class="tournaments-grid">
        <div class="tournament-card">
            <div class="t-card-img-wrapper">
                <img src="assets/img/tournaments/banner1.png" alt="Обложка турнира" class="t-card-img">
                <div class="status-badge open t-card-badge">ОТКРЫТО</div>
            </div>
            <div class="t-card-body">
                <div class="t-game">COUNTER-STRIKE 2</div>
                <h4>Weekly Aim Challenge #45</h4>
                <div class="t-stats">
                    <div class="t-stat-row"><span class="t-stat-lbl">Формат:</span><span class="t-stat-val">1v1 (Aim Maps)</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Старт:</span><span class="t-stat-val">Каждую субботу</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Слоты:</span><span class="t-stat-val">48 / 64</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Приз:</span><span class="t-stat-val" style="color: var(--primary);">15 000 ₽</span></div>
                </div>
                <button class="btn btn-outline">Участвовать</button>
            </div>
        </div>
        <div class="tournament-card">
            <div class="t-card-img-wrapper">
                <img src="assets/img/tournaments/banner2.png" alt="Обложка турнира" class="t-card-img">
                <div class="status-badge live t-card-badge">LIVE</div>
            </div>
            <div class="t-card-body">
                <div class="t-game">VALORANT</div>
                <h4>CyberCore Radiant Series</h4>
                <div class="t-stats">
                    <div class="t-stat-row"><span class="t-stat-lbl">Формат:</span><span class="t-stat-val">5v5</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Стадия:</span><span class="t-stat-val">Полуфиналы</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Слоты:</span><span class="t-stat-val">Заполнены</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Приз:</span><span class="t-stat-val" style="color: var(--primary);">50 000 ₽</span></div>
                </div>
                <button class="btn btn-outline" style="border-color: var(--primary); color: var(--primary);">Смотреть трансляцию</button>
            </div>
        </div>
        <div class="tournament-card">
            <div class="t-card-img-wrapper">
                <img src="assets/img/tournaments/banner3.png" alt="Обложка турнира" class="t-card-img">
                <div class="status-badge closed t-card-badge">ЗАВЕРШЕН</div>
            </div>
            <div class="t-card-body">
                <div class="t-game">DOTA 2</div>
                <h4>Shadow Fiend 1v1 Tournament</h4>
                <div class="t-stats">
                    <div class="t-stat-row"><span class="t-stat-lbl">Формат:</span><span class="t-stat-val">1v1 (Mid Only)</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Завершен:</span><span class="t-stat-val">28 Мая 2026</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Победитель:</span><span class="t-stat-val">ZxcGhoul_99</span></div>
                    <div class="t-stat-row"><span class="t-stat-lbl">Приз:</span><span class="t-stat-val" style="color: var(--primary);">10 000 ₽</span></div>
                </div>
                <button class="btn btn-outline" style="opacity: 0.5; pointer-events: none;">Сетка турнира</button>
            </div>
        </div>
    </div>
</section>

<?php 
include_once 'footer.php'; 
?>
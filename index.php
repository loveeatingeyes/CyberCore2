<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

require_once 'db.php'; 
include_once 'header.php'; 
?>

<section class="hero-section">
    <div class="hero-text">
        <h1>ЭВОЛЮЦИЯ<br>ТВОЕГО СКИЛЛА</h1>
        <p>Платформа для профессиональных киберспортивных тренировок. Выбирай свою дисциплину, находи наставника из топ-рангов и поднимай MMR без тильта под руководством лучших.</p>
        <div style="display: flex; gap: 20px;">
            <a href="coaches.php" class="btn">Выбрать дисциплину</a>
            <a href="methodology.php" class="btn btn-outline">Узнать больше</a>
        </div>
    </div>
    
    <img src="assets/img/hero.png" alt="Фото киберспортсмена" class="hero-image">
</section>

<section class="stats-section">
    <div class="stat-item">
        <div class="stat-number">50+</div>
        <div class="stat-label">Коучей уровня PRO</div>
        <div class="stat-desc">Только проверенные игроки ранга Immortal, Radiant и Challenger.</div>
    </div>
    <div class="stat-item">
        <div class="stat-number">15K+</div>
        <div class="stat-label">Проведенных сессий</div>
        <div class="stat-desc">Огромный опыт разбора реплеев и Live-коучинга.</div>
    </div>
    <div class="stat-item">
        <div class="stat-number">+400</div>
        <div class="stat-label">Средний прирост MMR</div>
        <div class="stat-desc">Гарантированный результат после прохождения базового курса.</div>
    </div>
</section>

<section class="disciplines-section">
    <div class="section-header">
        <div class="section-header-text">
            <h2>ДОСТУПНЫЕ ДИСЦИПЛИНЫ</h2>
            <p>От макро-контроля до микро-моментов. Выбери игре, в которой хочешь пробить потолок своего рейтинга.</p>
        </div>
        <a href="coaches.php" class="btn btn-outline">Все дисциплины</a>
    </div>
    
    <div class="disciplines-grid">
        <div class="discipline-card">
            <div class="discipline-icon">D2</div>
            <h3>Dota 2</h3>
            <p>Макро-игра, драфты, позиционка и детальный разбор реплеев от топ-300 ладдера.</p>
            <a href="coaches.php?discipline=Dota+2" class="btn btn-outline" style="width: 100%; padding: 12px;">Смотреть коучей</a>
        </div>
        
        <div class="discipline-card">
            <div class="discipline-icon">CS2</div>
            <h3>Counter-Strike 2</h3>
            <p>Правильные раскидки, аим, тайминги и координация от игроков FACEIT 10 lvl.</p>
            <a href="coaches.php?discipline=CS+2" class="btn btn-outline" style="width: 100%; padding: 12px;">Смотреть коучей</a>
        </div>
        
        <div class="discipline-card">
            <div class="discipline-icon">VAL</div>
            <h3>Valorant</h3>
            <p>Пики агентов, эко-раунды, позиционирование и тренировка стрельбы на уровне Radiant.</p>
            <a href="coaches.php?discipline=Valorant" class="btn btn-outline" style="width: 100%; padding: 12px;">Смотреть коучей</a>
        </div>
        
        <div class="discipline-card">
            <div class="discipline-icon">LOL</div>
            <h3>League of Legends</h3>
            <p>Контроль линий, роуминг по карте и лейт-гейм стратегии от ранга Challenger.</p>
            <a href="coaches.php?discipline=LoL" class="btn btn-outline" style="width: 100%; padding: 12px;">Смотреть коучей</a>
        </div>
    </div>
</section>

<section class="steps-section">
    <div class="section-header" style="margin-bottom: 40px;">
        <div class="section-header-text">
            <h2>КАК ЭТО РАБОТАЕТ</h2>
        </div>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-number">01</div>
            <h3>Выбор наставника</h3>
            <p>Определись с дисциплиной и ролью. Наша система фильтров поможет найти идеального коуча под твой текущий ранг и задачи.</p>
        </div>
        <div class="step-card">
            <div class="step-number">02</div>
            <h3>Бронирование слота</h3>
            <p>Выбери удобное время в календаре тренера. Оплати сессию безопасно внутри платформы без скрытых комиссий.</p>
        </div>
        <div class="step-card">
            <div class="step-number">03</div>
            <h3>Разбор и тренировка</h3>
            <p>Созвон в Discord, совместный анализ твоих реплеев или игра в пати. Получай фидбек в реальном времени и план развития.</p>
        </div>
    </div>
</section>

<section class="cta-section">
    <h2>ХВАТИТ СЛИВАТЬ РЕЙТИНГ</h2>
    <p>Присоединяйся к тысячам игроков, которые уже пробили свой потолок и начали понимать игру на профессиональном уровне.</p>
    <a href="register.php" class="btn" style="padding: 18px 48px; font-size: 18px;">Создать аккаунт</a>
</section>

<?php 
include_once 'footer.php'; 
?>
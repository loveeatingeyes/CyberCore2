<?php 
require_once 'db.php'; 
include_once 'header.php'; 
?>

<section class="page-header">
    <h1>БАЗА ЗНАНИЙ</h1>
    <p>Аналитика меты, разбор патчей, видеогайды от про-игроков и обучающие статьи для тех, кто хочет глубже понимать игру.</p>
</section>

<section class="blog-container">
    <a href="#" class="featured-post">
        <img src="assets/img/blog/post1.png" alt="Обложка главной статьи" class="featured-image">
        <div class="featured-content">
            <span class="post-tag">АНАЛИТИКА / DOTA 2</span>
            <h2>Разбор патча 7.35c: Кто теперь доминирует в миде?</h2>
            <p>Valve выкатили балансный патч, который сильно порезал active мидеров. Разбираем изменения предметов, новые тайминги и собираем тир-лист героев для поднятия MMR в текущих реалиях.</p>
            <div class="post-meta">
                <span class="meta-author">Slayer_God</span>
                <span>•</span>
                <span>12 Июня 2026</span>
            </div>
        </div>
    </a>

    <div class="category-filters">
        <a href="#" class="cat-btn active">Все материалы</a>
        <a href="#" class="cat-btn">Dota 2</a>
        <a href="#" class="cat-btn">CS 2</a>
        <a href="#" class="cat-btn">Valorant</a>
        <a href="#" class="cat-btn">Видеогайды</a>
        <a href="#" class="cat-btn">Кибер-Психология</a>
    </div>

    <div class="blog-grid">
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post2.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">CS 2 / ТАКТИКА</span>
                <h3>Дефолтные раскидки на Mirage, которые обязан знать каждый</h3>
                <p>Подробный гайд по смокам на А-сайт, окно и коннектор. Без этой базы на FACEIT выше 5-го уровня делать нечего.</p>
                <div class="post-meta">
                    <span class="meta-author">Brain_CS</span>
                    <span>•</span>
                    <span>10 Июня 2026</span>
                </div>
            </div>
        </a>
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post3.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">ПСИХОЛОГИЯ</span>
                <h3>Как справиться с лузстриком и не сломать мышку</h3>
                <p>Советы от спортивного психолога. Разбираем механизм возникновения тильта и учимся правильно делать перерывы между играми.</p>
                <div class="post-meta">
                    <span class="meta-author">MindCoach</span>
                    <span>•</span>
                    <span>08 Июня 2026</span>
                </div>
            </div>
        </a>
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post4.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">VALORANT / АГЕНТЫ</span>
                <h3>Секреты игры за Jett от Radiant-плеера</h3>
                <p>Как правильно делать энтри-фраги, использовать дэши для уклонения и максимизировать пользу от ульты в эко-раундах.</p>
                <div class="post-meta">
                    <span class="meta-author">ToxicJett</span>
                    <span>•</span>
                    <span>05 Июня 2026</span>
                </div>
            </div>
        </a>
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post5.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">LEAGUE OF LEGENDS</span>
                <h3>Контроль волн миньонов: Фриз, Слоупуш, Хардпуш</h3>
                <p>Базовое макро, которое отделяет Платину от Алмаза. Учимся манипулировать миньонами, чтобы наказывать оппонента за ганги.</p>
                <div class="post-meta">
                    <span class="meta-author">FakerWannabe</span>
                    <span>•</span>
                    <span>01 Июня 2026</span>
                </div>
            </div>
        </a>
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post6.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">DOTA 2 / МАКРО</span>
                <h3>Когда стоит бить Рошана? Тайминги и приоритеты</h3>
                <p>Разбираем частую ошибку на низких рангах — бессмысленные файты в лесу вместо взятия Аегиса после удачного убийства вражеского керри.</p>
                <div class="post-meta">
                    <span class="meta-author">SupportKing</span>
                    <span>•</span>
                    <span>28 Мая 2026</span>
                </div>
            </div>
        </a>
        <a href="#" class="blog-card">
            <img src="assets/img/blog/post7.png" alt="Обложка" class="blog-card-img">
            <div class="blog-card-body">
                <span class="post-tag">ЖЕЛЕЗО</span>
                <h3>Выбираем девайсы для соревновательных шутеров</h3>
                <p>Обзор актуальных мышек, ковриков и наушников. Стоит ли переплачивать за сверхвысокую частоту опроса сенсора?</p>
                <div class="post-meta">
                    <span class="meta-author">HardwareGeek</span>
                    <span>•</span>
                    <span>25 Мая 2026</span>
                </div>
            </div>
        </a>
    </div>

    <div style="text-align: center; margin-top: 60px;">
        <button class="btn btn-outline" style="padding: 16px 40px;">Показать больше статей</button>
    </div>
</section>

<?php 
include_once 'footer.php'; 
?>
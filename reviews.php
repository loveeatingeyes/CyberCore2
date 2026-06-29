<?php 
require_once 'db.php'; 
include_once 'header.php'; 
?>

<section class="page-header">
    <div class="header-text">
        <h1>РЕАЛЬНЫЕ РЕЗУЛЬТАТЫ</h1>
        <p>Мы не продаем пустые обещания. Читайте отзывы игроков, которые уже прошли обучение на платформе и пробили свой потолок рейтинга.</p>
    </div>
    <div class="rating-summary">
        <div class="summary-item">
            <div class="summary-val">4.9</div>
            <div class="summary-lbl">Средний балл</div>
        </div>
        <div class="summary-item">
            <div class="summary-val">12K+</div>
            <div class="summary-lbl">Отзывов</div>
        </div>
        <div class="summary-item">
            <div class="summary-val">94%</div>
            <div class="summary-lbl">Рост MMR</div>
        </div>
    </div>
</section>

<section class="reviews-container">
    <div class="reviews-grid">
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student1.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">ShadowFiend_99</div>
                        <div class="coach-ref">Тренер: <span>Slayer_God</span> (Dota 2)</div>
                    </div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Прогресс за месяц:</div>
                <div class="progress-val">2800 <span class="arrow">➔</span> 4100 MMR</div>
            </div>
            <p class="review-text">«Долго сидел на 3к помойке и винил команду. Тренер за пару сессий указал на ошибки в паттернах фарма и позиционке в тимфайтах. Оказалось, я вообще не понимал макро-игру. Результат налицо, апнул Властелина.»</p>
        </div>
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student2.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">RushB_Cyka</div>
                        <div class="coach-ref">Тренер: <span>Headshot_Machine</span> (CS 2)</div>
                    </div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Прогресс за курс:</div>
                <div class="progress-val">5 lvl <span class="arrow">➔</span> 9 lvl Faceit</div>
            </div>
            <p class="review-text">«Брал курс из 5 занятий. Поставили нормальный прицел, выучили дефолтные раскидки на Мираже и Инферно. Тренер очень спокойный, разбирали каждую мою смерть в демках. Рекомендую!»</p>
        </div>
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student3.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">JettMainOwo</div>
                        <div class="coach-ref">Тренер: <span>ToxicJett</span> (Valorant)</div>
                    </div>
                </div>
                <div class="stars">★★★★☆</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Прогресс за 2 недели:</div>
                <div class="progress-val">Золото 3 <span class="arrow">➔</span> Платина 2</div>
            </div>
            <p class="review-text">«Очень крутой разбор мувмента! Я раньше просто рашил сайт и умирал первым. Научился правильно использовать абилки для энтри-фрагов и играть от информации. Снимаю звезду только за то, что было сложно подобрать время из-за часовых поясов.»</p>
        </div>
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student4.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">Pos5_Enjoyer</div>
                        <div class="coach-ref">Тренер: <span>SupportKing</span> (Dota 2)</div>
                    </div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Прогресс за месяц:</div>
                <div class="progress-val">4200 <span class="arrow">➔</span> 5300 MMR</div>
            </div>
            <p class="review-text">«Саппортить на хай-рейтинге — это искусство. Разобрали вардинг по таймингам, смоки и правильные ротации. Теперь координирую команду с нулевой минуты.»</p>
        </div>
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student5.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">YasuoGod</div>
                        <div class="coach-ref">Тренер: <span>FakerWannabe</span> (LoL)</div>
                    </div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Прогресс за 10 сессий:</div>
                <div class="progress-val">Изумруд <span class="arrow">➔</span> Алмаз</div>
            </div>
            <p class="review-text">«Перестал фидить на линии. Понял, как контролировать волны миньонов и когда делать бэк. Тренер жесткий, но справедливый. Своих денег точно стоит.»</p>
        </div>
        <div class="review-card">
            <div class="review-header">
                <div class="student-info">
                    <img src="assets/img/reviews/student6.jpg" alt="Студент" class="student-avatar">
                    <div>
                        <div class="student-name">IGL_Brain</div>
                        <div class="coach-ref">Тренер: <span>Brain_CS</span> (CS 2)</div>
                    </div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <div class="progress-bar">
                <div class="progress-lbl">Командный прогресс:</div>
                <div class="progress-val">Tier-4 <span class="arrow">➔</span> Квалы ESEA</div>
            </div>
            <p class="review-text">«Брали командную тренировку для стака. Коуч помог выстроить структуру раундов и наладить коммуникацию в ТС. Стали забирать эко-раунды у более сильных миксов.»</p>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 60px;">
        <button class="btn btn-outline" style="padding: 16px 40px;">Загрузить еще отзывы</button>
    </div>
</section>

<?php 
include_once 'footer.php'; 
?>
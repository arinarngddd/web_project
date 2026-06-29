<section>
    <div class="reviews-block">
        <h1 class="all-group-text" style="text-align: center; margin-bottom: 2rem;">Отзывы</h1>

        <div class="reviews-block_slaider">
            <div class="slider-gallery">
                <?php if (!empty($c['#reviews'])): ?>
                    <?php foreach ($c['#reviews'] as $review): ?>
                    <div>
                        <div class="slide-content">
                            <?php if (!empty($review['logo'])): ?>
                                <img src="<?= sanitize($review['logo']) ?>" alt="" class="img2">
                            <?php else: ?>
                                <img src="materials/img/logo_0.png" alt="" class="img2">
                            <?php endif; ?>
                            <p><?= nl2br(sanitize($review['text'])) ?></p>
                            <br>
                            <p style="font-weight: 300;">
                                <?= sanitize($review['author']) ?>
                                <?php if (!empty($review['company'])): ?>
                                    <a href="<?= sanitize($review['company_url'] ?? '#') ?>" style="text-decoration: none;"><?= sanitize($review['company']) ?></a>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div>
                        <div class="slide-content">
                            <img src="materials/img/logo_0.png" alt="Изображение 1" class="img2">
                            <p>Долгие поиски единственного и неповторимого мастера на многострадальный сайт www.cielparfum.com, который был собран крайне некомпетентным программистом и раз в месяц стабильно грозил погибнуть, привели меня на сайт и, в итоге, к ребятам из Drupal-coder. И вот уже практически полгода как не проходит и дня, чтобы я не поудивлялась и не порадовалась своему везению! Починили все, что не работало от поиска до отображения меню. Провели редизайн - не отходя от желаемого, но со своими существенными и качественными дополнениями. Осуществили ряд проектов конкурсы, тесты и тд. А уж мелких починок и доработок не счесть! И главное все качественно и быстро (не взирая на не самый "быстрый" тариф). Есть вопросы замечательный Алексей всегда подскажет, поддержит, отремонтирует и/или просто сделает с нуля. Есть задумка для реализации замечательный Сергей обсудит и предложит идеальный вариант. Есть проблема - замечательные Надежда и Роман починят, поправят, сделают! Ребята доказали, что эта СМЅ мощная и грамотная система управления. Надеюсь, что наше сотрудничество затянется надолго! Спасибо!!!</p>
                            <br>
                            <p style="font-weight: 300;">С уважением, Наталья Сушкова руководитель Отдела веб-проектов Группы компаний «Си Эль парфюм» <a href="" style="text-decoration: none;">http://www.cielparfum.com/</a></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <hr style="margin-top: 3rem; margin-bottom: 3rem;">
            <div class="slider-page-info"></div>
        </div>
    </div>
</section>

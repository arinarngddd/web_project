<section>
    <h1 style="color: #050c33; font-family: Montserrat, sans-serif; font-weight: 700; font-size: 42px; text-align: center;margin-bottom: 6rem;">FAQ</h1>
    <div class="faq-block">
        <div class="faq-section">
            <?php if (!empty($c['#faq'])): ?>
                <?php foreach ($c['#faq'] as $index => $item): ?>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number"><?= $index + 1 ?>.</span>
                    <?= sanitize($item['question']) ?>
                    </div>
                    <div class="faq-answer">
                    <?= nl2br(sanitize($item['answer'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">1.</span>
                    Кто непосредственно занимается поддержкой?
                    </div>
                    <div class="faq-answer">
                    Над вашим проектом работает команда профессиональных Drupal-разработчиков под руководством персонального менеджера. Все специалисты работают в штате компании, мы не привлекаем фрилансеров.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">2.</span>
                    Как организована работа поддержки?
                    </div>
                    <div class="faq-answer">
                    Мы используем систему Helpdesk для отслеживания всех заявок. Вы можете поставить задачу по email, телефону или в мессенджере. Все заявки фиксируются и никогда не теряются.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">3.</span>
                    Что происходит, когда отработаны все предоплаченные часы за месяц?
                    </div>
                    <div class="faq-answer">
                    При необходимости мы можем продолжить работу по почасовой оплате или вы можете приобрести дополнительный пакет часов.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">4.</span>
                    Что происходит, когда не отработаны все предоплаченные часы за месяц?
                    </div>
                    <div class="faq-answer">
                    Неиспользованные оплаченные часы переносятся на следующий месяц и не сгорают.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">5.</span>
                    Как происходит оценка и согласование планируемого времени на выполнение заявок?
                    </div>
                    <div class="faq-answer">
                    Перед началом работы мы оцениваем сложность задачи и согласовываем с вами сроки и стоимость. Вы всегда знаете, сколько времени потребуется на выполнение.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">6.</span>
                    Сколько программистов выделяется на проект?
                    </div>
                    <div class="faq-answer">
                    В зависимости от сложности и объема работ на проекте может работать от 1 до 3 специалистов.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">7.</span>
                    Как подать заявку на внесение изменений на сайте?
                    </div>
                    <div class="faq-answer">
                    Заявку можно подать по email, телефону, в Skype или любом удобном мессенджере. Также доступна система Helpdesk.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">8.</span>
                    В течение какого времени начинается работа по заявке?
                    </div>
                    <div class="faq-answer">
                    В стандартном режиме — в течение 4 часов в рабочее время. В расширенном режиме поддержки — с 6:00 до 22:00 без выходных.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">9.</span>
                    В какое время работает поддержка?
                    </div>
                    <div class="faq-answer">
                    Стандартная поддержка работает в рабочие дни с 9:00 до 18:00. Расширенная поддержка доступна с 6:00 до 22:00 без выходных.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">10.</span>
                    Подходят ли услуги поддержки, если необходимо произвести обновление ядра Drupal или модулей?
                    </div>
                    <div class="faq-answer">
                    Да, обновление ядра и модулей входит в стандартный пакет поддержки. Мы гарантируем безопасное обновление с предварительным тестированием.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                    <span class="faq-number">11.</span>
                    Можно ли пообщаться со специалистом голосом или в мессенджере?
                    </div>
                    <div class="faq-answer">
                    Да, конечно. Мы доступны по телефону, Skype, Telegram, WhatsApp и другим удобным каналам связи.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

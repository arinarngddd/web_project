// form.js — AJAX отправка формы без перезагрузки и скролла

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('feedback-form');
    var popup = document.getElementById('popup-container');

    if (!form || !popup) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(form);
        var xhr = new XMLHttpRequest();

        xhr.open('POST', form.action, true);

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    // Парсим ответ (ожидаем JSON с результатом)
                    try {
                        var response = JSON.parse(xhr.responseText);
                        showMessage(response.message, response.type);
                        if (response.type === 'success') {
                            form.reset();
                        }
                    } catch(e) {
                        // Если не JSON — просто показываем успех
                        showMessage('✅ Заявка отправлена!', 'success');
                        form.reset();
                    }
                } else {
                    showMessage('❌ Ошибка отправки. Попробуйте позже.', 'error');
                }
            }
        };

        xhr.send(formData);
    });

    function showMessage(text, type) {
        // Удаляем старые сообщения
        var oldMessages = popup.querySelectorAll('.ajax-message');
        oldMessages.forEach(function(m) { m.remove(); });

        // Создаём новое сообщение
        var div = document.createElement('div');
        div.className = 'ajax-message';
        div.style.cssText = 'padding: 15px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-size: 16px;';

        if (type === 'success') {
            div.style.background = '#d4edda';
            div.style.color = '#155724';
            div.style.border = '1px solid #c3e6cb';
        } else {
            div.style.background = '#f8d7da';
            div.style.color = '#721c24';
            div.style.border = '1px solid #f5c6cb';
        }

        div.textContent = text;
        popup.insertBefore(div, form);

        // Автоматически скрываем через 5 секунд
        setTimeout(function() {
            div.style.opacity = '0';
            div.style.transition = 'opacity 0.5s';
            setTimeout(function() { div.remove(); }, 500);
        }, 5000);
    }
});

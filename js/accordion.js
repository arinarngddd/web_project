document.addEventListener('DOMContentLoaded', function() {
    var faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(function(item) {
        var question = item.querySelector('.faq-question');
        var answer = item.querySelector('.faq-answer');
        if (question && answer) {
            answer.style.display = 'none';
            question.style.cursor = 'pointer';
            question.addEventListener('click', function() {
                var isOpen = answer.style.display === 'block';
                faqItems.forEach(function(otherItem) {
                    var otherAnswer = otherItem.querySelector('.faq-answer');
                    if (otherAnswer && otherAnswer !== answer) {
                        otherAnswer.style.display = 'none';
                        otherItem.classList.remove('active');
                    }
                });
                answer.style.display = isOpen ? 'none' : 'block';
                item.classList.toggle('active', !isOpen);
            });
        }
    });
});

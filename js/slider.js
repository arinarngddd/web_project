document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        jQuery('.slider-gallery').slick({
            dots: true, infinite: true, speed: 500,
            slidesToShow: 1, slidesToScroll: 1, adaptiveHeight: true
        });
    }
});

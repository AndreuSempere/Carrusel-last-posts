document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.cue-carrusel', {
    slidesPerView: 1,      // 1 post en móviles
    spaceBetween: 20,      // Espacio entre posts
    loop: true,            // Bucle infinito
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        768: {
        slidesPerView: 2,  // 2 posts en tablets
        },
        1024: {
        slidesPerView: 3,  // 3 posts exactos en ordenadores
        }
    }
    });
});

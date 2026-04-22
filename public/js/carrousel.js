document.addEventListener('DOMContentLoaded',()=>{
    const elementosCarrusel = document.querySelector('.carousel');
    M.Carousel.init(elementosCarrusel,{
        duration: 300,
        dist: -80,
        shift: 5,
        padding: 5,
        numVisible: 3,
        indicators:true,
        noWrap:false
    });
});


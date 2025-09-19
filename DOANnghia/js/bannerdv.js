document.addEventListener("DOMContentLoaded", function() {
    let slider = document.querySelector('.slider-introduce .list-introduce');
    let items = document.querySelectorAll('.slider-introduce .list-introduce .item-a');
    let next = document.getElementById('next');
    let prev = document.getElementById('prev');
    let dots = document.querySelectorAll('.slider-introduce .dots li');

    let lengthItems = items.length;
    let active = 0;

    next.onclick = function() {
        active = (active + 1) % lengthItems;
        reloadSlider();
    }

    prev.onclick = function() {
        active = (active - 1 + lengthItems) % lengthItems;
        reloadSlider();
    }

    let refreshInterval = setInterval(() => { next.click() }, 3000);

    function reloadSlider() {
        slider.style.transform = `translateX(-${active * 100}%)`;
        let last_active_dot = document.querySelector('.slider-introduce .dots li.active');
        if (last_active_dot) last_active_dot.classList.remove('active');
        dots[active].classList.add('active');

        clearInterval(refreshInterval);
        refreshInterval = setInterval(() => { next.click() }, 3000);
    }

    dots.forEach((li, key) => {
        li.addEventListener('click', () => {
            active = key;
            reloadSlider();
        });
    });

    window.onresize = function() {
        reloadSlider();
    };
});

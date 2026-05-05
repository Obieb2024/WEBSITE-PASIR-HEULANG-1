/* LANDING PAGE — welcome.js */

// Navbar scroll effect
(function() {
    var header = document.querySelector('header');
    if (!header) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 80) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
})();

// Mobile menu toggle
function toggleMenu() {
    var nav = document.getElementById('nav-links');
    if (nav) nav.classList.toggle('active');
}

// Close menu when clicking a link (mobile)
document.querySelectorAll('.nav-links a').forEach(function(link) {
    link.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            var nav = document.getElementById('nav-links');
            if (nav) nav.classList.remove('active');
        }
    });
});

// Gallery image switcher
function gantiGambar(roomId, imgUrl, thumbElement) {
    var mainImg = document.getElementById('main-img-' + roomId);
    if (!mainImg) return;
    mainImg.style.opacity = '0.5';
    setTimeout(function() {
        mainImg.src = imgUrl;
        mainImg.style.opacity = '1';
    }, 150);

    var allThumbs = thumbElement.parentElement.getElementsByClassName('thumb-img');
    for (var i = 0; i < allThumbs.length; i++) {
        allThumbs[i].classList.remove('active');
    }
    thumbElement.classList.add('active');
}

// Particle background generator
(function() {
    var container = document.getElementById('particles-container');
    if (!container) return;
    var count = 25;
    for (var i = 0; i < count; i++) {
        var p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.width = (Math.random() * 3 + 1) + 'px';
        p.style.height = p.style.width;
        p.style.animationDuration = (Math.random() * 8 + 6) + 's';
        p.style.animationDelay = (Math.random() * 5) + 's';
        p.style.opacity = String(Math.random() * 0.5 + 0.1);
        container.appendChild(p);
    }
})();

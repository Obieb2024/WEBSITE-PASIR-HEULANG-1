/* GLOBAL UTILITIES — app.js */

// Intersection Observer for scroll reveal animations
document.addEventListener('DOMContentLoaded', function() {
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        revealElements.forEach(function(el) { observer.observe(el); });
    }
});

// Modal functions
function bukaModal(modalId) {
    var el = document.getElementById(modalId);
    if (el) el.classList.add('active');
}

function tutupModal(modalId) {
    var el = document.getElementById(modalId);
    if (el) el.classList.remove('active');
}

// Close modal on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay') && e.target.classList.contains('active')) {
        e.target.classList.remove('active');
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.active').forEach(function(m) {
            m.classList.remove('active');
        });
    }
});

// Preview image before upload
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var el = document.getElementById('preview-foto');
        if (el) el.src = reader.result;
    };
    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

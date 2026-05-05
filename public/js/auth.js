/* AUTH PAGES — auth.js */

// Password visibility toggle
document.querySelectorAll('.toggle-password').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var input = this.parentElement.querySelector('input');
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            this.textContent = '🙈';
        } else {
            input.type = 'password';
            this.textContent = '👁️';
        }
    });
});

// Add floating orbs for decoration
(function() {
    var body = document.querySelector('body.auth-body');
    if (!body) return;
    var orb1 = document.createElement('div');
    orb1.className = 'auth-orb auth-orb-1';
    body.appendChild(orb1);
    var orb2 = document.createElement('div');
    orb2.className = 'auth-orb auth-orb-2';
    body.appendChild(orb2);
})();

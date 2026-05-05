/* DASHBOARD — dashboard.js (Admin & Customer shared) */

// ─── Toggle sidebar (mobile) ─────────────────────────────────────────────────
function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.classList.toggle('show');
}

// ─── Tab switching ───────────────────────────────────────────────────────────
function switchTab(tabId, element) {
    // Keep chat_user param only when switching TO chat tab
    if (tabId !== 'tab-chat') {
        var url = new URL(window.location);
        url.searchParams.delete('chat_user');
        window.history.replaceState({}, '', url);
    }

    document.querySelectorAll('.tab-content').forEach(function(tab) {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.menu-list li').forEach(function(menu) {
        menu.classList.remove('active');
    });

    var tabEl = document.getElementById(tabId);
    if (tabEl) tabEl.classList.add('active');
    if (element) element.classList.add('active');

    // Hide badge on clicked menu item
    if (element) {
        var badge = element.querySelector('.badge-wa');
        if (badge) badge.style.display = 'none';
    }

    // Close sidebar on mobile
    if (window.innerWidth <= 992) {
        var sidebar = document.getElementById('sidebar');
        if (sidebar) sidebar.classList.remove('show');
    }

    // Mark chat as read when opening chat tab
    if (tabId === 'tab-chat' && typeof markChatAsRead === 'function') {
        markChatAsRead();
    }
}

// ─── Notification bell toggle ────────────────────────────────────────────────
function toggleNotif(event) {
    var dropdown = document.getElementById('notifDropdown');
    if (dropdown) dropdown.classList.toggle('show');
    // Hide the dot once opened
    var dot = document.querySelector('.notif-dot');
    if (dot) dot.style.display = 'none';
    event.stopPropagation();
}

// Close notification dropdown when clicking outside
document.addEventListener('click', function(event) {
    var dropdown = document.getElementById('notifDropdown');
    if (dropdown && dropdown.classList.contains('show')) {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    }
});

// ─── Admin: reject booking modal ─────────────────────────────────────────────
function bukaModalTolak(bookingId) {
    var form = document.getElementById('formTolak');
    if (form) form.action = '/admin/bookings/' + bookingId + '/tolak';
    bukaModal('modalTolak');
}

// ─── Admin: delete gallery image ──────────────────────────────────────────────
function hapusGaleri(imageId) {
    if (!confirm('Yakin ingin menghapus foto galeri ini?')) return;

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/room-images/' + imageId;

    var csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    var metaToken = document.querySelector('meta[name="csrf-token"]');
    csrf.value = metaToken ? metaToken.content : '';
    form.appendChild(csrf);

    var method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';
    form.appendChild(method);

    document.body.appendChild(form);
    form.submit();
}

// ─── Customer: open booking modal ────────────────────────────────────────────
function bukaModalPesan(idKamar, namaKamar, hargaKamar) {
    var roomInput = document.getElementById('input_room_id');
    if (roomInput) roomInput.value = idKamar;

    var displayInput = document.getElementById('display_nama_kamar');
    if (displayInput) {
        displayInput.value = namaKamar + ' (Rp ' + Number(hargaKamar).toLocaleString('id-ID') + '/malam)';
    }
    bukaModal('modalBooking');
}

// ─── Customer: e-Tiket / struk modal ─────────────────────────────────────────
function bukaStruk(id, kamar, checkin, checkout, harga, tamu) {
    var fields = {
        'struk-id'    : id,
        'struk-kamar' : kamar,
        'struk-in'    : checkin,
        'struk-out'   : checkout,
        'struk-harga' : harga,
        'struk-tamu'  : tamu + ' Orang'
    };
    Object.keys(fields).forEach(function(key) {
        var el = document.getElementById(key);
        if (el) el.innerText = fields[key];
    });
    bukaModal('modalStruk');
}

// ─── Customer: gallery image switcher ────────────────────────────────────────
function ubahFotoGaleri(roomId, imgUrl, thumbElement) {
    var mainImg = document.getElementById('main-img-' + roomId);
    if (!mainImg) return;

    mainImg.classList.remove('fade');
    void mainImg.offsetWidth; // force reflow for animation reset
    mainImg.classList.add('fade');
    mainImg.src = imgUrl;

    var allThumbs = thumbElement.parentElement.getElementsByClassName('thumb');
    for (var i = 0; i < allThumbs.length; i++) {
        allThumbs[i].classList.remove('active');
    }
    thumbElement.classList.add('active');
}

// ─── DOMContentLoaded ─────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    // Auto scroll chat box to bottom
    var chatBox = document.getElementById('chat-box');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    // Activate chat tab if URL has chat_user param
    var urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('chat_user')) {
        document.querySelectorAll('.tab-content').forEach(function(t) {
            t.classList.remove('active');
        });
        document.querySelectorAll('.menu-list li').forEach(function(m) {
            m.classList.remove('active');
        });
        var chatTab = document.getElementById('tab-chat');
        if (chatTab) chatTab.classList.add('active');
        var menuChat = document.getElementById('menu-chat');
        if (menuChat) menuChat.classList.add('active');
    }

    // Mark chat as read if chat tab is active on load
    var chatTabEl = document.getElementById('tab-chat');
    if (chatTabEl && chatTabEl.classList.contains('active') && typeof markChatAsRead === 'function') {
        markChatAsRead();
    }
});

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Pasir Heulang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="dashboard-body">

    @php
        $avatarUrl = auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=f25c05&color=fff';
        $total_notif = $pending_bookings_count + $acc_bookings_count + $rejected_bookings_count + $unread_chat_count;
    @endphp

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Pasir Heulang</h2>
        </div>
        <ul class="menu-list">
            <li class="{{ session('chat_open') ? '' : 'active' }}" onclick="switchTab('tab-penginapan', this)"> Pesan Penginapan</li>
            <li onclick="switchTab('tab-camping', this)"> Pesan Camping</li>
            <li onclick="switchTab('tab-riwayat', this)"> Riwayat & Status
                @if($pending_bookings_count > 0)
                    <span class="badge-wa">{{ $pending_bookings_count }}</span>
                @endif
            </li>
            <li class="{{ session('chat_open') ? 'active' : '' }}" onclick="switchTab('tab-chat', this)"> Chat Admin
                @if($unread_chat_count > 0)
                    <span class="badge-wa">{{ $unread_chat_count }}</span>
                @endif
            </li>
            <li onclick="switchTab('tab-tentang', this)"> Tentang Saya</li>
            <li style="margin-top: 20px; border-top: 1px solid var(--glass-border); padding-top: 20px;">
                <a href="/" style="color:inherit; text-decoration:none; display:flex; gap:15px;">ðŸŒ Ke Halaman Depan</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" type="submit">Keluar Akun</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <div class="menu-toggle-dash" onclick="toggleSidebar()">â˜°</div>

            <div style="margin-left:auto; display:flex; gap:20px; align-items:center;">
                <div class="notif-bell" onclick="toggleNotif(event)">
                    ðŸ””
                    @if($total_notif > 0)
                        <span class="notif-dot">{{ $total_notif }}</span>
                    @endif
                    <div class="notif-dropdown" id="notifDropdown" onclick="event.stopPropagation()">
                        <div class="notif-header">
                            <span>Notifikasi</span>
                        </div>

                        @if($total_notif == 0)
                            <div class="notif-empty">ðŸŽ‰ Tidak ada notifikasi baru.</div>
                        @endif

                        @if($pending_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">â³</div>
                            <div class="notif-text">
                                <p>{{ $pending_bookings_count }} pesanan Anda masih menunggu konfirmasi Admin.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($acc_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">âœ…</div>
                            <div class="notif-text">
                                <p>{{ $acc_bookings_count }} pesanan Anda telah disetujui! Unduh e-Tiket Anda.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($rejected_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">âŒ</div>
                            <div class="notif-text">
                                <p>{{ $rejected_bookings_count }} pesanan ditolak. Hubungi admin untuk info lanjut.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($unread_chat_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-chat', document.querySelectorAll('.menu-list li')[3])">
                            <div class="notif-icon">ðŸ’¬</div>
                            <div class="notif-text">
                                <p>{{ $unread_chat_count }} pesan baru dari Admin. Segera baca!</p>
                                <small>Buka Live Chat</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="user-info">
                    <img src="{{ $avatarUrl }}" class="user-avatar" alt="Avatar">
                    <span style="display:inline-block;">Halo, {{ auth()->user()->name }}!</span>
                </div>
            </div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Pasir Heulang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="dashboard-body">

    @php
        $avatarUrl = auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=f25c05&color=fff';
        $total_notif = $pending_bookings_count + $acc_bookings_count + $rejected_bookings_count + $unread_chat_count;
    @endphp

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Pasir Heulang</h2>
        </div>
        <ul class="menu-list">
            <li class="{{ session('chat_open') ? '' : 'active' }}" onclick="switchTab('tab-penginapan', this)"> Pesan Penginapan</li>
            <li onclick="switchTab('tab-camping', this)"> Pesan Camping</li>
            <li onclick="switchTab('tab-riwayat', this)"> Riwayat & Status
                @if($pending_bookings_count > 0)
                    <span class="badge-wa">{{ $pending_bookings_count }}</span>
                @endif
            </li>
            <li class="{{ session('chat_open') ? 'active' : '' }}" onclick="switchTab('tab-chat', this)"> Chat Admin
                @if($unread_chat_count > 0)
                    <span class="badge-wa">{{ $unread_chat_count }}</span>
                @endif
            </li>
            <li onclick="switchTab('tab-tentang', this)"> Tentang Saya</li>
            <li style="margin-top: 20px; border-top: 1px solid var(--glass-border); padding-top: 20px;">
                <a href="/" style="color:inherit; text-decoration:none; display:flex; gap:15px;">ðŸŒ  Ke Halaman Depan</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" type="submit">Keluar Akun</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <div class="menu-toggle-dash" onclick="toggleSidebar()">â˜°</div>

            <div style="margin-left:auto; display:flex; gap:20px; align-items:center;">
                <div class="notif-bell" onclick="toggleNotif(event)">
                    ðŸ””
                    @if($total_notif > 0)
                        <span class="notif-dot">{{ $total_notif }}</span>
                    @endif
                    <div class="notif-dropdown" id="notifDropdown" onclick="event.stopPropagation()">
                        <div class="notif-header">
                            <span>Notifikasi</span>
                        </div>

                        @if($total_notif == 0)
                            <div class="notif-empty">ðŸŽ‰ Tidak ada notifikasi baru.</div>
                        @endif

                        @if($pending_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">â ³</div>
                            <div class="notif-text">
                                <p>{{ $pending_bookings_count }} pesanan Anda masih menunggu konfirmasi Admin.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($acc_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">âœ…</div>
                            <div class="notif-text">
                                <p>{{ $acc_bookings_count }} pesanan Anda telah disetujui! Unduh e-Tiket Anda.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($rejected_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-riwayat', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">â Œ</div>
                            <div class="notif-text">
                                <p>{{ $rejected_bookings_count }} pesanan ditolak. Hubungi admin untuk info lanjut.</p>
                                <small>Cek di Riwayat & Status</small>
                            </div>
                        </div>
                        @endif

                        @if($unread_chat_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-chat', document.querySelectorAll('.menu-list li')[3])">
                            <div class="notif-icon">ðŸ’¬</div>
                            <div class="notif-text">
                                <p>{{ $unread_chat_count }} pesan baru dari Admin. Segera baca!</p>
                                <small>Buka Live Chat</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="user-info">
                    <img src="{{ $avatarUrl }}" class="user-avatar" alt="Avatar">
                    <span style="display:inline-block;">Halo, {{ auth()->user()->name }}!</span>
                </div>
            </div>
        </div>

        <div class="content-area">

            @if(session('success'))
                <div class="toast-alert">
                    <span>âœ”ï¸ </span> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-alert">
                    â Œ Ada kesalahan: <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            {{-- ==================== TAB: PESAN PENGINAPAN ==================== --}}
            <div id="tab-penginapan" class="tab-content {{ session('chat_open') ? '' : 'active' }}">
                <div class="page-header">
                    <h1 class="page-title">ðŸ   Pilih Penginapan</h1>
                    <p class="page-subtitle">Kabin, villa, dan penginapan nyaman di Pasir Heulang.</p>
                </div>

                <div class="kamar-grid">
                    @forelse($rooms_penginapan as $room)
                    <div class="kamar-card">
                        <div class="img-container">
                            <div class="badge">{{ $room->tipe }}</div>
                            <img src="{{ asset('storage/' . $room->gambar) }}" id="main-img-{{ $room->id }}" alt="{{ $room->nama_kamar }}">
                        </div>

                        @if($room->images->count() > 0)
                        <div class="gallery-wrap">
                            <img src="{{ asset('storage/' . $room->gambar) }}" class="thumb active" onclick="ubahFotoGaleri({{ $room->id }}, '{{ asset('storage/' . $room->gambar) }}', this)" alt="thumb">
                            @foreach($room->images as $img)
                                <img src="{{ asset('storage/' . $img->gambar) }}" class="thumb" onclick="ubahFotoGaleri({{ $room->id }}, '{{ asset('storage/' . $img->gambar) }}', this)" alt="thumb">
                            @endforeach
                        </div>
                        @endif

                        <div class="card-body">
                            <h3>{{ $room->nama_kamar }}</h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px; background: rgba(255,255,255,0.05); padding: 5px 10px; border-radius: 5px; display: inline-block;">
                                ðŸ‘¥ Maks. {{ $room->kapasitas }} Orang
                            </p>
                            <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;">{{ Str::limit($room->deskripsi, 100) }}</p>

                            <div style="margin-top: auto;">
                                <div class="harga">Rp {{ number_format($room->harga, 0, ',', '.') }}<small style="font-size:0.8rem; color:var(--text-muted); font-weight:normal;"> /malam</small></div>
                                <button class="btn-primary" onclick="bukaModalPesan({{ $room->id }}, '{{ $room->nama_kamar }}', {{ $room->harga }})">Booking Sekarang</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <span class="empty-icon">ðŸ  </span>
                        <p>Belum ada penginapan yang tersedia saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- ==================== TAB: PESAN CAMPING ==================== --}}
            <div id="tab-camping" class="tab-content">
                <div class="page-header">
                    <h1 class="page-title">â›º Pilih Lahan Camping</h1>
                    <p class="page-subtitle">Area kemah dan lahan tenda di alam terbuka Pasir Heulang.</p>
                </div>

                <div class="kamar-grid">
                    @forelse($rooms_camping as $room)
                    <div class="kamar-card">
                        <div class="img-container">
                            <div class="badge">{{ $room->tipe }}</div>
                            <img src="{{ asset('storage/' . $room->gambar) }}" id="main-img-{{ $room->id }}" alt="{{ $room->nama_kamar }}">
                        </div>

                        @if($room->images->count() > 0)
                        <div class="gallery-wrap">
                            <img src="{{ asset('storage/' . $room->gambar) }}" class="thumb active" onclick="ubahFotoGaleri({{ $room->id }}, '{{ asset('storage/' . $room->gambar) }}', this)" alt="thumb">
                            @foreach($room->images as $img)
                                <img src="{{ asset('storage/' . $img->gambar) }}" class="thumb" onclick="ubahFotoGaleri({{ $room->id }}, '{{ asset('storage/' . $img->gambar) }}', this)" alt="thumb">
                            @endforeach
                        </div>
                        @endif

                        <div class="card-body">
                            <h3>{{ $room->nama_kamar }}</h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px; background: rgba(255,255,255,0.05); padding: 5px 10px; border-radius: 5px; display: inline-block;">
                                ðŸ‘¥ Maks. {{ $room->kapasitas }} Orang
                            </p>
                            <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;">{{ Str::limit($room->deskripsi, 100) }}</p>

                            <div style="margin-top: auto;">
                                <div class="harga">Rp {{ number_format($room->harga, 0, ',', '.') }}<small style="font-size:0.8rem; color:var(--text-muted); font-weight:normal;"> /malam</small></div>
                                <button class="btn-primary" onclick="bukaModalPesan({{ $room->id }}, '{{ $room->nama_kamar }}', {{ $room->harga }})">Booking Sekarang</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <span class="empty-icon">â›º</span>
                        <p>Belum ada lahan camping yang tersedia saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- ==================== MODAL BOOKING (Shared) ==================== --}}
            <div class="modal-overlay" id="modalBooking">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Form Pemesanan & Pembayaran</h3>
                        <button class="btn-close" onclick="tutupModal('modalBooking')">âœ•</button>
                    </div>
                    <div class="alert-info">
                        <h4>Instruksi Pembayaran</h4>
                        <p>Transfer sesuai total harga ke:<br><strong>BCA: 1234567890 a.n Pasir Heulang</strong><br>Setelah transfer, unggah foto struk di bawah ini.</p>
                    </div>
                    <form action="{{ route('customer.bookings.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="room_id" id="input_room_id">
                        <div class="form-grid">
                            <div class="input-group full"><label>Tempat yang Dipesan</label><input type="text" id="display_nama_kamar" disabled style="background: rgba(255,255,255,0.05); cursor: not-allowed;"></div>
                            <div class="input-group"><label>Tanggal Check-in</label><input type="date" name="tanggal_mulai" required></div>
                            <div class="input-group"><label>Tanggal Check-out</label><input type="date" name="tanggal_selesai" required></div>
                            <div class="input-group"><label>Jumlah Orang</label><input type="number" name="jumlah_orang" required min="1"></div>
                            <div class="input-group full"><label>Unggah Bukti Transfer</label><input type="file" name="bukti_pembayaran" accept="image/*" required></div>
                            <div class="input-group full"><button type="submit" class="btn-primary" style="padding: 15px; font-size: 1.1rem;">Kirim Bukti & Pesan</button></div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ==================== TAB: RIWAYAT & STATUS ==================== --}}
            <div id="tab-riwayat" class="tab-content">
                <div class="page-header">
                    <h1 class="page-title">Riwayat & Status Booking</h1>
                    <p class="page-subtitle">Cek apakah pembayaran Anda sudah berhasil diverifikasi (Di-ACC) oleh Admin.</p>
                </div>
                <div class="card-table">
                    <table>
                        <thead>
                            <tr><th>ID Pesanan</th><th>Detail Akomodasi</th><th>Jadwal Check-in</th><th>Total Bayar</th><th>Status Pembayaran</th></tr>
                        </thead>
                        <tbody>
                            @forelse($my_bookings as $book)
                            <tr>
                                <td><strong style="color: white;">#PH-00{{ $book->id }}</strong></td>
                                <td>{{ $book->room->nama_kamar }}<br><small style="color:var(--text-muted);">{{ $book->jumlah_orang }} Orang</small></td>
                                <td>{{ \Carbon\Carbon::parse($book->tanggal_mulai)->format('d M Y') }}<br><small style="color:var(--text-muted);">s/d {{ \Carbon\Carbon::parse($book->tanggal_selesai)->format('d M Y') }}</small></td>
                                <td style="color: #10b981; font-weight: 600;">Rp {{ number_format($book->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @if($book->status == 'menunggu')
                                        <span class="badge-status status-menunggu">â ³ Menunggu Cek Admin</span>
                                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;">Admin sedang mengecek struk Anda.</div>
                                    @elseif($book->status == 'di_acc')
                                        <span class="badge-status status-di_acc">âœ”ï¸  Pembayaran Berhasil</span>
                                        <div style="font-size: 0.8rem; color: #10b981; margin-top: 5px;">Pesanan Anda terkonfirmasi!</div>

                                        <button class="btn-struk" onclick="bukaStruk('PH-00{{$book->id}}', '{{$book->room->nama_kamar}}', '{{ \Carbon\Carbon::parse($book->tanggal_mulai)->format('d M Y') }}', '{{ \Carbon\Carbon::parse($book->tanggal_selesai)->format('d M Y') }}', '{{ number_format($book->total_harga, 0, ',', '.') }}', '{{$book->jumlah_orang}}')">
                                            ðŸ“„ Unduh e-Tiket
                                        </button>

                                    @else
                                        <span class="badge-status status-ditolak">â Œ Pembayaran Ditolak</span>
                                        @if($book->catatan_admin)
                                            <div style="font-size: 0.8rem; color: #fca5a5; margin-top: 5px; background: rgba(239,68,68,0.1); padding: 8px 10px; border-radius: 8px; border: 1px solid rgba(239,68,68,0.2);">
                                                ðŸ’¬ <strong>Alasan Admin:</strong> {{ $book->catatan_admin }}
                                            </div>
                                        @else
                                            <div style="font-size: 0.8rem; color: #ef4444; margin-top: 5px;">Silakan chat admin untuk info lanjut.</div>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">Anda belum melakukan pemesanan apapun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ==================== MODAL STRUK ==================== --}}
            <div class="modal-overlay" id="modalStruk">
                <div class="modal-content modal-struk-content">
                    <div class="modal-header" style="margin-bottom: 0; padding-bottom: 0; border: none;">
                        <button class="btn-close" style="margin-left: auto;" onclick="tutupModal('modalStruk')">âœ•</button>
                    </div>

                    <div class="stamp-lunas">LUNAS</div>

                    <div class="struk-header">
                        <h2>Pasir Heulang</h2>
                        <p style="margin: 0; font-size: 0.85rem; color: #a68b7c;">Bukti Reservasi Elektronik (e-Tiket)</p>
                    </div>

                    <div class="struk-body">
                        <div class="struk-row"><span>Kode Booking:</span> <strong id="struk-id"></strong></div>
                        <div class="struk-row"><span>Nama Pemesan:</span> <strong>{{ auth()->user()->name }}</strong></div>
                        <div class="struk-row"><span>Tipe Akomodasi:</span> <strong id="struk-kamar"></strong></div>
                        <div class="struk-row"><span>Jumlah Tamu:</span> <strong id="struk-tamu"></strong></div>
                        <div class="struk-row"><span>Check-in:</span> <strong id="struk-in"></strong></div>
                        <div class="struk-row"><span>Check-out:</span> <strong id="struk-out"></strong></div>
                        <div class="struk-row" style="border-top: 2px dashed #a68b7c; margin-top: 15px; padding-top: 10px; font-size: 1.1rem;">
                            <span>Total Pembayaran:</span> <strong style="color: #10b981;">Rp <span id="struk-harga"></span></strong>
                        </div>
                    </div>

                    <p style="font-size: 0.8rem; color: #a68b7c; margin-bottom: 15px;">
                        Tunjukkan e-Tiket ini kepada petugas jaga di lokasi saat Check-in.
                    </p>

                    <button class="btn-primary btn-print" onclick="window.print()" style="background: #1a0e0a; color: white;">ðŸ–¨ï¸  Cetak / Simpan PDF</button>
                </div>
            </div>

            {{-- ==================== TAB: CHAT ADMIN ==================== --}}
            <div id="tab-chat" class="tab-content {{ session('chat_open') ? 'active' : '' }}">
                <div class="page-header">
                    <h1 class="page-title">Hubungi Admin</h1>
                    <p class="page-subtitle">Tanya fasilitas atau kendala pembayaran langsung ke Admin.</p>
                </div>
                <div class="chat-main">
                    <div style="padding: 20px; border-bottom: 1px solid var(--glass-border); background: rgba(0,0,0,0.2);">
                        <strong style="color: white; display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=10b981&color=fff" style="width:30px; border-radius:50%;">
                            Admin Pasir Heulang
                        </strong>
                    </div>
                    <div style="flex-grow: 1; padding: 25px; overflow-y: auto; display: flex; flex-direction: column;" id="chat-box">
                        <div class="bubble-left">Halo kak {{ auth()->user()->name }}! Ada yang bisa kami bantu seputar reservasi tempat? ðŸ˜Š</div>
                        @if(isset($messages))
                            @foreach($messages as $msg)
                                @if($msg->sender_id == auth()->id())
                                    <div class="bubble-right" data-msg-id="{{ $msg->id }}">{{ $msg->pesan }}</div>
                                @else
                                    <div class="bubble-left" data-msg-id="{{ $msg->id }}">{{ $msg->pesan }}</div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <form action="{{ route('chat.send') }}" method="POST" class="chat-input-area">
                        @csrf
                        <input type="text" name="pesan" placeholder="Ketik pesan Anda ke Admin..." required autocomplete="off">
                        <button type="submit" class="btn-primary" style="width: auto; padding: 10px 25px;">Kirim</button>
                    </form>
                </div>
            </div>

            {{-- ==================== TAB: TENTANG SAYA ==================== --}}
            <div id="tab-tentang" class="tab-content">
                <div class="page-header">
                    <h1 class="page-title">Tentang Saya</h1>
                    <p class="page-subtitle">Kelola informasi pribadi dan keamanan akun Anda.</p>
                </div>
                <div class="profile-wrapper">
                    <div class="card">
                        <h3 style="color: var(--sunset-warm); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Informasi Akun</h3>
                        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="profile-img-container">
                                <img src="{{ $avatarUrl }}" alt="Foto Profil" class="profile-img" id="preview-foto">
                                <br>
                                <label style="background: rgba(255,255,255,0.08); color: var(--sunset-warm); border: 1px dashed var(--sunset-orange); padding: 8px 15px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; display: inline-block; margin-top: 8px;">
                                    ðŸ“· Pilih Foto Baru
                                    <input type="file" name="avatar" accept="image/*" style="display: none;" onchange="previewImage(event)">
                                </label>
                            </div>
                            <div class="input-group" style="margin-bottom: 15px;">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="input-group" style="margin-bottom: 15px;">
                                <label>Email (Permanen)</label>
                                <input type="email" value="{{ auth()->user()->email }}" disabled style="opacity: 0.5;">
                            </div>
                            <button type="submit" class="btn-primary">Simpan Profil &amp; Foto</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 style="color: var(--sunset-warm); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Ubah Kata Sandi</h3>
                        <form action="{{ route('customer.password.update') }}" method="POST">
                            @csrf
                            <div class="input-group" style="margin-bottom: 15px;">
                                <label>Sandi Saat Ini</label>
                                <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama">
                            </div>
                            <div class="input-group" style="margin-bottom: 15px;">
                                <label>Sandi Baru (Minimal 8 Karakter)</label>
                                <input type="password" name="password" required placeholder="Buat kata sandi baru">
                            </div>
                            <div class="input-group" style="margin-bottom: 20px;">
                                <label>Ulangi Sandi Baru</label>
                                <input type="password" name="password_confirmation" required placeholder="Ketik ulang sandi baru">
                            </div>
                            <button type="submit" class="btn-primary">Perbarui Sandi Keamanan</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script>
        // ─── Customer: mark chat as read ─────────────────────────────────────
        function markChatAsRead() {
            @if(isset($admin) && $admin)
            fetch('{{ route("chat.markread") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ sender_id: {{ $admin->id }} })
            }).catch(function() {});
            @endif
        }

        window.onload = function() {
            var chatBox = document.getElementById("chat-box");
            if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;

            // Jika chat tab sedang aktif saat pertama load, tandai pesan dibaca
            var chatTab = document.getElementById('tab-chat');
            if(chatTab && chatTab.classList.contains('active')) {
                markChatAsRead();
            }
        }

        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview-foto').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // ============================================
        // LIVE POLLING: Notifikasi & Chat Real-time
        // ============================================
        setInterval(function() {
            // Poll notifikasi
            fetch('/api/notifications', { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    let totalNotif = (data.unread_messages || 0) + (data.pending_bookings || 0) + (data.acc_bookings || 0) + (data.rejected_bookings || 0);
                    let dot = document.querySelector('.notif-dot');
                    if(totalNotif > 0) {
                        if(!dot) {
                            dot = document.createElement('span');
                            dot.className = 'notif-dot';
                            document.querySelector('.notif-bell').appendChild(dot);
                        }
                        dot.textContent = totalNotif;
                        dot.style.display = 'flex';
                    } else if(dot) {
                        dot.style.display = 'none';
                    }

                    // Update chat badge
                    let chatMenuItems = document.querySelectorAll('.menu-list li');
                    let chatMenu = chatMenuItems[3]; // Chat Admin menu
                    let chatBadge = chatMenu ? chatMenu.querySelector('.badge-wa') : null;
                    if(data.unread_messages > 0) {
                        if(!chatBadge && chatMenu) {
                            chatBadge = document.createElement('span');
                            chatBadge.className = 'badge-wa';
                            chatMenu.appendChild(chatBadge);
                        }
                        if(chatBadge) { chatBadge.textContent = data.unread_messages; chatBadge.style.display = ''; }
                    } else if(chatBadge) {
                        chatBadge.style.display = 'none';
                    }
                }).catch(() => {});

            // Poll chat messages
            @if(isset($admin) && $admin)
            let chatBox = document.getElementById('chat-box');
            if(chatBox && document.getElementById('tab-chat').classList.contains('active')) {
                let allBubbles = chatBox.querySelectorAll('[data-msg-id]');
                let lastId = 0;
                allBubbles.forEach(b => { let id = parseInt(b.dataset.msgId); if(id > lastId) lastId = id; });

                fetch('/api/chat/messages?partner_id={{ $admin->id }}&after_id=' + lastId, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(msgs => {
                        msgs.forEach(msg => {
                            let div = document.createElement('div');
                            div.className = msg.is_mine ? 'bubble-right' : 'bubble-left';
                            div.textContent = msg.pesan;
                            div.dataset.msgId = msg.id;
                            chatBox.appendChild(div);
                        });
                        if(msgs.length > 0) {
                            chatBox.scrollTop = chatBox.scrollHeight;
                            markChatAsRead();
                        }
                    }).catch(() => {});
            }
            @endif
        }, 5000);
    </script>
</body>
</html>



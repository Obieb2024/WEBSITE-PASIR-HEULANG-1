<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Pasir Heulang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ time() }}">
</head>
<body class="dashboard-body">

    @php
        $avatarUrl = auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=f25c05&color=fff';
        $total_admin_notif = $pending_bookings_count + $unread_messages_count;
    @endphp

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Pasir Heulang</h2>
        </div>
        <ul class="menu-list">
            <li class="{{ request('chat_user') || session('chat_open') ? '' : 'active' }}" onclick="switchTab('tab-tempat', this)"> Kelola Tempat</li>
            <li onclick="switchTab('tab-alat', this)"> Kelola Alat</li>
            <li onclick="switchTab('tab-booking', this)"> Kelola Booking
                @if($pending_bookings_count > 0)
                    <span class="badge-wa">{{ $pending_bookings_count }}</span>
                @endif
            </li>
            <li id="menu-chat" class="{{ request('chat_user') || session('chat_open') ? 'active' : '' }}" onclick="switchTab('tab-chat', this)"> Chat Customer
                @if($unread_messages_count > 0)
                    <span class="badge-wa">{{ $unread_messages_count }}</span>
                @endif
            </li>
            <li onclick="switchTab('tab-tentang', this)"> Profil Admin</li>
            <li style="margin-top: 20px; border-top: 1px solid var(--glass-border); padding-top: 20px;">
                <a href="/" style="color:inherit; text-decoration:none; display:flex; gap:15px;">ðŸŒ Ke Halaman Depan</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" type="submit">Keluar Aplikasi</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <div class="menu-toggle-dash" onclick="toggleSidebar()">â˜°</div>

            <div style="margin-left:auto; display:flex; gap:20px; align-items:center;">
                <div class="notif-bell" onclick="toggleNotif(event)">
                    ðŸ””
                    @if($total_admin_notif > 0)
                        <span class="notif-dot">{{ $total_admin_notif }}</span>
                    @endif
                    <div class="notif-dropdown" id="notifDropdown" onclick="event.stopPropagation()">
                        <div class="notif-header">
                            <span>Pemberitahuan Admin</span>
                        </div>

                        @if($total_admin_notif == 0)
                            <div class="notif-empty">ðŸŽ‰ Tidak ada notifikasi baru.</div>
                        @endif

                        @if($pending_bookings_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-booking', document.querySelectorAll('.menu-list li')[2])">
                            <div class="notif-icon">â›º</div>
                            <div class="notif-text">
                                <p>{{ $pending_bookings_count }} pesanan baru menunggu verifikasi! Segera cek bukti transfer.</p>
                                <small>Buka Kelola Booking</small>
                            </div>
                        </div>
                        @endif

                        @if($unread_messages_count > 0)
                        <div class="notif-item unread" onclick="switchTab('tab-chat', document.querySelectorAll('.menu-list li')[3])">
                            <div class="notif-icon">ðŸ’¬</div>
                            <div class="notif-text">
                                <p>{{ $unread_messages_count }} pesan baru dari pelanggan belum dibalas!</p>
                                <small>Buka Chat Customer</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="user-info">
                    <img src="{{ $avatarUrl }}" class="user-avatar" alt="Avatar">
                    <span class="user-name">Halo, {{ auth()->user()->name }}!</span>
                </div>
            </div>
        </div>

        <div class="content-area">

            @if(session('success'))
                <div class="toast-alert"><span>✔️</span> {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="error-alert">
                    ❌ Ada kesalahan: <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            {{-- ==================== TAB: KELOLA TEMPAT ==================== --}}
            <div id="tab-tempat" class="tab-content {{ request('chat_user') || session('chat_open') ? '' : 'active' }}">
                <div class="page-header">
                    <h1 class="page-title">Ketersediaan Tempat</h1>
                    <button class="btn-primary" onclick="bukaModal('modalTempat')"><span>+</span> Tambah Tempat Baru</button>
                </div>

                <div class="card">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Foto Utama</th><th>Nama Penginapan</th><th>Kategori</th><th>Kapasitas</th><th>Harga / Malam</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($rooms as $room)
                                <tr>
                    <td>
                                        @if($room->gambar) <img src="{{ asset('storage/' . $room->gambar) }}" class="img-thumb" alt="foto"> @endif
                                        <br><small style="color:var(--sunset-warm);">(+{{ $room->images->count() }} Foto Galeri)</small>
                                    </td>
                                    <td><strong style="color: white; font-size: 1.1rem;">{{ $room->nama_kamar }}</strong></td>
                                    <td style="text-transform: capitalize;">{{ $room->tipe }}</td>
                                    <td>{{ $room->kapasitas }} Orang</td>
                                    <td style="color: #10b981; font-weight: 600;">Rp {{ number_format($room->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div style="display:flex; gap:8px;">
                                            <button type="button" class="btn-warning" onclick="bukaModal('modalEditTempat-{{ $room->id }}')">Edit</button>

                                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Hapus penginapan beserta seluruh fotonya?')">
                                                @csrf @method('DELETE') <button type="submit" class="btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT TEMPAT (dengan preview gambar lama) --}}
                                <div class="modal-overlay" id="modalEditTempat-{{ $room->id }}">
                                    <div class="modal-content">
                                        <div class="modal-header"><h3>Edit: {{ $room->nama_kamar }}</h3><button class="btn-close" type="button" onclick="tutupModal('modalEditTempat-{{ $room->id }}')">âœ•</button></div>
                                        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="form-grid">
                                                <div class="input-group full"><label>Nama Tempat / Kamar</label><input type="text" name="nama_kamar" value="{{ $room->nama_kamar }}" required></div>
                                                <div class="input-group">
                                                    <label>Kategori</label>
                                                    <select name="tipe" required>
                                                        <option value="camping" {{ $room->tipe == 'camping' ? 'selected' : '' }}>Lahan Camping / Tenda</option>
                                                        <option value="penginapan" {{ $room->tipe == 'penginapan' ? 'selected' : '' }}>Penginapan (Kabin / Villa)</option>
                                                    </select>
                                                </div>
                                                <div class="input-group"><label>Harga per Malam (Rp)</label><input type="number" name="harga" value="{{ $room->harga }}" required></div>
                                                <div class="input-group full"><label>Kapasitas Maksimal (Orang)</label><input type="number" name="kapasitas" value="{{ $room->kapasitas }}" required></div>

                                                {{-- PREVIEW FOTO UTAMA SAAT INI --}}
                                                <div class="input-group full">
                                                    <div class="current-image-preview">
                                                        <label>ðŸ“· Foto Utama Saat Ini:</label>
                                                        @if($room->gambar)
                                                            <img src="{{ asset('storage/' . $room->gambar) }}" style="width: 200px; height: 140px;" alt="Foto utama">
                                                        @else
                                                            <p style="color: var(--text-muted); font-size: 0.85rem;">Tidak ada foto utama.</p>
                                                        @endif
                                                    </div>
                                                    <label style="color: var(--orange-sunset);">Ganti Foto Utama (Kosongkan jika tidak diubah)</label><input type="file" name="gambar" accept="image/*">
                                                </div>

                                                {{-- PREVIEW GALERI SAAT INI + TOMBOL HAPUS PER-FOTO --}}
                                                <div class="input-group full">
                                                    <div class="current-image-preview">
                                                        <label>ðŸ–¼ï¸ Galeri Saat Ini ({{ $room->images->count() }} foto):</label>
                                                        @if($room->images->count() > 0)
                                                            <div class="gallery-preview-grid">
                                                                @foreach($room->images as $img)
                                                                <div class="gallery-preview-item">
                                                                    <img src="{{ asset('storage/' . $img->gambar) }}" alt="Galeri">
                                                                    <button type="button" class="btn-delete-img" onclick="hapusGaleri({{ $img->id }})" title="Hapus foto ini">âœ•</button>
                                                                </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <p style="color: var(--text-muted); font-size: 0.85rem;">Belum ada foto galeri.</p>
                                                        @endif
                                                    </div>
                                                    <label style="color: var(--orange-sunset);">Tambah Foto Galeri Baru (Opsional)</label><input type="file" name="galeri[]" accept="image/*" multiple>
                                                </div>

                                                <div class="input-group full"><label>Deskripsi & Fasilitas</label><textarea name="deskripsi" rows="4" required>{{ $room->deskripsi }}</textarea></div>
                                                <div class="input-group full"><button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 15px;">Simpan Perubahan</button></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <tr><td colspan="6" style="text-align:center; padding: 40px; color: var(--text-muted);">Belum ada data tempat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- MODAL TAMBAH TEMPAT --}}
            <div class="modal-overlay" id="modalTempat">
                <div class="modal-content">
                    <div class="modal-header"><h3>Tambah Tempat Penginapan</h3><button class="btn-close" type="button" onclick="tutupModal('modalTempat')">âœ•</button></div>
                    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grid">
                            <div class="input-group full"><label>Nama Tempat / Kamar</label><input type="text" name="nama_kamar" required></div>
                            <div class="input-group"><label>Kategori</label><select name="tipe" required><option value="camping">Lahan Camping / Tenda</option><option value="penginapan">Penginapan (Kabin / Villa)</option></select></div>
                            <div class="input-group"><label>Harga per Malam (Rp)</label><input type="number" name="harga" required></div>
                            <div class="input-group full"><label>Kapasitas Maksimal (Orang)</label><input type="number" name="kapasitas" required></div>
                            <div class="input-group full"><label>Upload Foto Utama (Wajib)</label><input type="file" name="gambar" accept="image/*" required></div>
                            <div class="input-group full"><label>Upload Foto Tambahan (Galeri) - Bisa Pilih Banyak</label><input type="file" name="galeri[]" accept="image/*" multiple></div>
                            <div class="input-group full"><label>Deskripsi & Fasilitas</label><textarea name="deskripsi" rows="4" required></textarea></div>
                            <div class="input-group full"><button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 15px;">Simpan Data Sekarang</button></div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ==================== TAB: KELOLA ALAT ==================== --}}
            <div id="tab-alat" class="tab-content">
                <div class="page-header"><h1 class="page-title">Inventaris Alat Kamping</h1><button class="btn-primary" onclick="bukaModal('modalAlat')"><span>+</span> Tambah Alat</button></div>
                <div class="card">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Foto Alat</th><th>Nama Alat</th><th>Stok</th><th>Harga Sewa</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($alats as $alat)
                                <tr>
                                    <td>@if($alat->gambar) <img src="{{ asset('storage/' . $alat->gambar) }}" class="img-thumb" alt="foto"> @endif</td>
                                    <td><strong style="color: white; font-size: 1.1rem;">{{ $alat->nama_alat }}</strong></td>
                                    <td><span class="badge badge-warning">{{ $alat->stok }} Unit</span></td>
                                    <td style="color: #10b981; font-weight: 600;">Rp {{ number_format($alat->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div style="display:flex; gap:8px;">
                                            <button type="button" class="btn-warning" onclick="bukaModal('modalEditAlat-{{ $alat->id }}')">Edit</button>

                                            <form action="{{ route('admin.alats.destroy', $alat->id) }}" method="POST" onsubmit="return confirm('Hapus alat ini?')">
                                                @csrf @method('DELETE') <button type="submit" class="btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT ALAT (dengan preview gambar lama) --}}
                                <div class="modal-overlay" id="modalEditAlat-{{ $alat->id }}">
                                    <div class="modal-content">
                                        <div class="modal-header"><h3>Edit Alat: {{ $alat->nama_alat }}</h3><button class="btn-close" type="button" onclick="tutupModal('modalEditAlat-{{ $alat->id }}')">âœ•</button></div>
                                        <form action="{{ route('admin.alats.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="form-grid">
                                                <div class="input-group full"><label>Nama Alat</label><input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" required></div>
                                                <div class="input-group"><label>Stok Tersedia</label><input type="number" name="stok" value="{{ $alat->stok }}" required></div>
                                                <div class="input-group"><label>Harga Sewa (Rp)</label><input type="number" name="harga" value="{{ $alat->harga }}" required></div>

                                                {{-- PREVIEW FOTO ALAT SAAT INI --}}
                                                <div class="input-group full">
                                                    <div class="current-image-preview">
                                                        <label>ðŸ“· Foto Alat Saat Ini:</label>
                                                        @if($alat->gambar)
                                                            <img src="{{ asset('storage/' . $alat->gambar) }}" style="width: 150px; height: 110px;" alt="Foto alat">
                                                        @else
                                                            <p style="color: var(--text-muted); font-size: 0.85rem;">Tidak ada foto.</p>
                                                        @endif
                                                    </div>
                                                    <label style="color: var(--orange-sunset);">Ganti Foto Alat (Kosongkan jika tidak diubah)</label><input type="file" name="gambar" accept="image/*">
                                                </div>

                                                <div class="input-group full"><label>Deskripsi & Kelengkapan</label><textarea name="deskripsi" rows="3" required>{{ $alat->deskripsi }}</textarea></div>
                                                <div class="input-group full"><button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Simpan Perubahan</button></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                <tr><td colspan="5" style="text-align:center; padding: 40px; color: var(--text-muted);">Belum ada alat kamping.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- MODAL TAMBAH ALAT --}}
            <div class="modal-overlay" id="modalAlat">
                <div class="modal-content">
                    <div class="modal-header"><h3>Tambah Alat Kamping</h3><button class="btn-close" type="button" onclick="tutupModal('modalAlat')">âœ•</button></div>
                    <form action="{{ route('admin.alats.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grid">
                            <div class="input-group full"><label>Nama Alat</label><input type="text" name="nama_alat" required></div>
                            <div class="input-group"><label>Stok Tersedia</label><input type="number" name="stok" required></div>
                            <div class="input-group"><label>Harga Sewa (Rp)</label><input type="number" name="harga" required></div>
                            <div class="input-group full"><label>Upload Foto Alat (Wajib)</label><input type="file" name="gambar" accept="image/*" required></div>
                            <div class="input-group full"><label>Deskripsi & Kelengkapan</label><textarea name="deskripsi" rows="3" required></textarea></div>
                            <div class="input-group full"><button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Simpan Alat</button></div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ==================== TAB: KELOLA BOOKING ==================== --}}
            <div id="tab-booking" class="tab-content">
                <div class="page-header"><h1 class="page-title">Kelola Pesanan (Booking)</h1></div>
                <div class="card">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>ID</th><th>Pelanggan</th><th>Pesanan</th><th>Bukti TF</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($bookings as $book)
                                <tr>
                                    <td>#PH-00{{ $book->id }}</td>
                                    <td><strong>{{ $book->user->name }}</strong><br><small>{{ $book->user->email }}</small></td>
                                    <td>{{ $book->room->nama_kamar }}<br><small>Tgl: {{ \Carbon\Carbon::parse($book->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($book->tanggal_selesai)->format('d M') }}</small></td>
                                    <td>
                                        @if($book->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $book->bukti_pembayaran) }}" target="_blank" style="color: var(--sunset-warm); text-decoration: underline;">Cek Struk</a>
                                        @else
                                            <small style="color: var(--text-muted);">Belum ada bukti</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($book->status == 'menunggu') <span class="badge badge-warning">Menunggu</span>
                                        @elseif($book->status == 'di_acc') <span class="badge badge-success">Selesai (Di-ACC)</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                            @if($book->catatan_admin)
                                                <div style="margin-top:5px; font-size:0.8rem; color:#fca5a5; background:rgba(239,68,68,0.1); padding:5px 8px; border-radius:6px;">ðŸ’¬ {{ $book->catatan_admin }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($book->status == 'menunggu')
                                            <div style="display:flex; gap:5px;">
                                                <form action="{{ route('admin.bookings.acc', $book->id) }}" method="POST">
                                                    @csrf <button class="btn-acc">ACC</button>
                                                </form>
                                                <button type="button" class="btn-danger" onclick="bukaModalTolak({{ $book->id }})">Tolak</button>
                                            </div>
                                        @else
                                            <span style="color: var(--text-muted);">Sudah Diproses</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align:center; padding: 40px; color: var(--text-muted);">Belum ada pelanggan yang booking.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- MODAL TOLAK BOOKING DENGAN KOMENTAR --}}
            <div class="modal-overlay" id="modalTolak">
                <div class="modal-content" style="max-width:500px;">
                    <div class="modal-header"><h3>âŒ Tolak Booking</h3><button class="btn-close" type="button" onclick="tutupModal('modalTolak')">âœ•</button></div>
                    <p style="color:var(--text-muted); margin-bottom:15px;">Berikan alasan mengapa booking ini ditolak agar pelanggan mengerti.</p>
                    <form id="formTolak" method="POST" action="">
                        @csrf
                        <div class="input-group" style="margin-bottom:20px;">
                            <label>Alasan Penolakan <span style="color:#ef4444;">*</span></label>
                            <textarea name="catatan_admin" rows="4" required placeholder="Contoh: Bukti transfer tidak valid / Tanggal sudah penuh / Nominal tidak sesuai" style="width:100%; padding:12px 15px; border-radius:10px; background:rgba(0,0,0,0.2); border:1px solid var(--glass-border); color:white; outline:none; font-size:0.95rem;"></textarea>
                        </div>
                        <button type="submit" class="btn-danger" style="width:100%; padding:12px; font-size:1rem;">Konfirmasi Tolak Booking</button>
                    </form>
                </div>
            </div>

            {{-- ==================== TAB: CHAT CUSTOMER ==================== --}}
            <div id="tab-chat" class="tab-content {{ request('chat_user') || session('chat_open') ? 'active' : '' }}">
                <h1 class="page-title" style="margin-bottom: 20px;">Pusat Pesan Pelanggan</h1>

                <div class="chat-container">
                    <div class="chat-sidebar">
                        @foreach($customers as $customer)
                        <a href="?chat_user={{ $customer->id }}" class="chat-contact {{ request('chat_user') == $customer->id ? 'active' : '' }}">
                            <img src="{{ $customer->avatar ? asset('storage/'.$customer->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($customer->name).'&background=random' }}" style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                            <div><strong style="color: white;">{{ $customer->name }}</strong></div>
                            @if(isset($unread_per_customer[$customer->id]) && $unread_per_customer[$customer->id] > 0)
                                <span class="chat-unread-badge">{{ $unread_per_customer[$customer->id] }}</span>
                            @endif
                        </a>
                        @endforeach
                    </div>

                    <div class="chat-main-area">
                        @if($chat_user)
                            <div style="padding: 15px 20px; border-bottom: 1px solid var(--glass-border); background: rgba(0,0,0,0.2);">
                                <strong style="color: white;">Membaca obrolan dengan: {{ $chat_user->name }}</strong>
                            </div>

                            <div style="flex-grow: 1; padding: 25px; overflow-y: auto; display: flex; flex-direction: column;" id="chat-box">
                                @forelse($messages as $msg)
                                    @if($msg->sender_id == auth()->id())
                                        <div class="bubble-right" data-msg-id="{{ $msg->id }}">{{ $msg->pesan }}</div>
                                    @else
                                        <div class="bubble-left" data-msg-id="{{ $msg->id }}">{{ $msg->pesan }}</div>
                                    @endif
                                @empty
                                    <p style="text-align:center; color:var(--text-muted); margin-top:20px;">Belum ada riwayat pesan. Mulai sapa pelanggan Anda.</p>
                                @endforelse
                            </div>

                            <form action="{{ route('chat.send') }}" method="POST" class="chat-input-area">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $chat_user->id }}">
                                <input type="text" name="pesan" placeholder="Balas pesan {{ $chat_user->name }}..." required autocomplete="off">
                                <button type="submit" class="btn-primary" style="width: auto; padding: 10px 25px;">Kirim</button>
                            </form>
                        @else
                            <div style="flex-grow: 1; display: flex; justify-content: center; align-items: center; text-align: center; color: var(--text-muted); padding: 20px;">
                                <p>ðŸ‘ˆ Silakan klik salah satu nama pelanggan di sebelah kiri untuk membaca dan membalas pesan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div id="tab-tentang" class="tab-content">
                <div class="page-header"><h1 class="page-title">Profil Admin</h1></div>
                <div class="profile-wrapper">
                    <div class="card">
                        <h3 style="color: var(--sunset-warm); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Informasi Akun</h3>
                        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="profile-img-container">
                                <img src="{{ $avatarUrl }}" alt="Foto Profil" class="profile-img" id="preview-foto">
                                <br>
                                <label style="background: rgba(255,255,255,0.08); color: var(--sunset-warm); border: 1px dashed var(--sunset-orange); padding: 8px 15px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; display: inline-block; margin-top: 8px;">
                                    📷 Pilih Foto Baru
                                    <input type="file" name="avatar" accept="image/*" style="display: none;" onchange="previewImage(event)">
                                </label>
                            </div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Nama Lengkap</label><input type="text" name="name" value="{{ auth()->user()->name }}" required></div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Email</label><input type="email" value="{{ auth()->user()->email }}" disabled style="opacity: 0.5;"></div>
                            <button type="submit" class="btn-primary">Simpan Profil</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 style="color: var(--sunset-warm); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Ubah Kata Sandi</h3>
                        <form action="{{ route('admin.password.update') }}" method="POST">
                            @csrf
                            <div class="input-group" style="margin-bottom: 15px;"><label>Sandi Saat Ini</label><input type="password" name="current_password" required></div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Sandi Baru</label><input type="password" name="password" required></div>
                            <div class="input-group" style="margin-bottom: 20px;"><label>Ulangi Sandi Baru</label><input type="password" name="password_confirmation" required></div>
                            <button type="submit" class="btn-primary">Perbarui Sandi</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script>

        // =============================================
        // LIVE POLLING: Notifikasi & Chat Real-time
        // ============================================
        let lastMessageId = 0;
        // Set lastMessageId dari pesan terakhir yang ada
        document.querySelectorAll('#chat-box .bubble-left, #chat-box .bubble-right').forEach(function() { lastMessageId++; });

        setInterval(function() {
            // Poll notifikasi
            fetch('/api/notifications', { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    let totalNotif = (data.pending_bookings || 0) + (data.unread_messages || 0);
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

                    // Update sidebar badges
                    let bookingBadge = document.querySelectorAll('.menu-list li')[2].querySelector('.badge-wa');
                    if(data.pending_bookings > 0) {
                        if(!bookingBadge) {
                            bookingBadge = document.createElement('span');
                            bookingBadge.className = 'badge-wa';
                            document.querySelectorAll('.menu-list li')[2].appendChild(bookingBadge);
                        }
                        bookingBadge.textContent = data.pending_bookings;
                        bookingBadge.style.display = '';
                    } else if(bookingBadge) {
                        bookingBadge.style.display = 'none';
                    }

                    let chatBadge = document.getElementById('menu-chat').querySelector('.badge-wa');
                    if(data.unread_messages > 0) {
                        if(!chatBadge) {
                            chatBadge = document.createElement('span');
                            chatBadge.className = 'badge-wa';
                            document.getElementById('menu-chat').appendChild(chatBadge);
                        }
                        chatBadge.textContent = data.unread_messages;
                        chatBadge.style.display = '';
                    } else if(chatBadge) {
                        chatBadge.style.display = 'none';
                    }
                }).catch(() => {});

            // Poll chat messages jika ada active chat
            @if($chat_user)
            let chatBox = document.getElementById('chat-box');
            if(chatBox) {
                let allBubbles = chatBox.querySelectorAll('[data-msg-id]');
                let lastId = 0;
                allBubbles.forEach(b => { let id = parseInt(b.dataset.msgId); if(id > lastId) lastId = id; });

                fetch('/api/chat/messages?partner_id={{ $chat_user->id }}&after_id=' + lastId, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(msgs => {
                        msgs.forEach(msg => {
                            let div = document.createElement('div');
                            div.className = msg.is_mine ? 'bubble-right' : 'bubble-left';
                            div.textContent = msg.pesan;
                            div.dataset.msgId = msg.id;
                            chatBox.appendChild(div);
                        });
                        if(msgs.length > 0) chatBox.scrollTop = chatBox.scrollHeight;
                    }).catch(() => {});
            }
            @endif
        }, 5000);
    </script>
</body>
</html>



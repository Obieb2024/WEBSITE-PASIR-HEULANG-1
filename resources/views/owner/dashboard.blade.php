<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Owner - Pasir Heulang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owner.css') }}">
</head>
<body class="owner-body">

    @php
        $avatarUrl = auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=6366f1&color=fff';
        $nama_bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    @endphp

    <div class="sidebar-owner" id="sidebar">
        <div class="sidebar-header">
            <h2>Pasir Heulang</h2>
            <small>Panel Owner</small>
        </div>
        <ul class="menu-list">
            <li class="active" onclick="switchTab('tab-ringkasan', this)"> Ringkasan</li>
            <li onclick="switchTab('tab-laporan', this)"> Laporan Keuangan</li>
            <li onclick="switchTab('tab-transaksi', this)"> History Transaksi</li>
            <li onclick="switchTab('tab-admin', this)"> Kelola Admin</li>
            <li onclick="switchTab('tab-login', this)"> History Login</li>
            <li onclick="switchTab('tab-tentang', this)"> Tentang Saya</li>
            <li style="margin-top: 20px; border-top: 1px solid var(--glass-border); padding-top: 20px;">
                <a href="/" style="color:inherit; text-decoration:none; display:flex; gap:12px;">ðŸŒ Ke Halaman Depan</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" type="submit">Keluar Aplikasi</button>
            </form>
        </div>
    </div>

    <div class="main-owner">
        <div class="top-header-owner">
            <div class="menu-toggle-dash" onclick="document.getElementById('sidebar').classList.toggle('show')">â˜°</div>
            <div style="margin-left:auto; display:flex; align-items:center; gap:15px;">
                <div class="user-info">
                    <img src="{{ $avatarUrl }}" class="user-avatar" alt="Avatar">
                    <span>Halo, {{ auth()->user()->name }}!</span>
                </div>
            </div>
        </div>

        <div class="content-area-owner">
            @if(session('success'))
                <div class="toast-alert"><span>✔️</span> {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="error-alert" style="margin-bottom:25px;">
                    ❌ <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            {{-- ==================== TAB: RINGKASAN ==================== --}}
            <div id="tab-ringkasan" class="tab-content active">
                <h1 class="page-title"> Ringkasan Bisnis</h1>
                <p class="page-subtitle">Pantau performa Wisata Pasir Heulang secara real-time.</p>

                <div class="stat-grid">
                    <div class="stat-card" style="border-left: 4px solid var(--ow-emerald);">
                        <div class="stat-icon">💰</div>
                        <div class="stat-value" style="color: var(--ow-emerald);">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Pendapatan (Terkonfirmasi)</div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid var(--ow-indigo);">
                        <div class="stat-icon">📅</div>
                        <div class="stat-value">{{ $total_booking }}</div>
                        <div class="stat-label">Total Booking Masuk</div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid var(--ow-amber);">
                        <div class="stat-icon">👥</div>
                        <div class="stat-value">{{ $total_customer }}</div>
                        <div class="stat-label">Total Customer Terdaftar</div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid var(--ow-rose);">
                        <div class="stat-icon">🏕️</div>
                        <div class="stat-value">{{ $total_tempat }}</div>
                        <div class="stat-label">Total Tempat Tersedia</div>
                    </div>
                </div>

                <div class="chart-grid">
                    <div class="chart-card">
                        <h3>📈 Pendapatan Harian (7 Hari Terakhir)</h3>
                        <canvas id="chartDailyRevenue" height="220"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>ðŸ‘¥ Pengunjung Harian (7 Hari Terakhir)</h3>
                        <canvas id="chartDailyVisitors" height="220"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>ðŸ“ˆ Pendapatan Bulanan (12 Bulan Terakhir)</h3>
                        <canvas id="chartMonthlyRevenue" height="220"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>ðŸ‘¥ Pengunjung Bulanan (12 Bulan Terakhir)</h3>
                        <canvas id="chartMonthlyVisitors" height="220"></canvas>
                    </div>
                    <div class="chart-card full">
                        <h3>ðŸ“Š Pendapatan Tahunan</h3>
                        <canvas id="chartYearlyRevenue" height="150"></canvas>
                    </div>
                </div>
            </div>

            {{-- ==================== TAB: LAPORAN KEUANGAN ==================== --}}
            <div id="tab-laporan" class="tab-content">
                <h1 class="page-title"> Laporan Keuangan</h1>
                <p class="page-subtitle">Cetak laporan pendapatan harian, bulanan, atau tahunan.</p>

                <div class="report-grid">
                    <div class="report-card">
                        <h4> Laporan Harian</h4>
                        <p>Pilih tanggal untuk mencetak laporan pendapatan harian.</p>
                        <input type="date" id="reportDate" style="padding:10px; border-radius:8px; background:rgba(0,0,0,0.3); border:1px solid var(--glass-border); color:white; width:100%; margin-bottom:15px;">
                        <button class="btn-print" onclick="cetakLaporan('harian')">ðŸ–¨ï¸ Cetak Harian</button>
                    </div>
                    <div class="report-card">
                        <h4> Laporan Bulanan</h4>
                        <p>Pilih bulan untuk mencetak laporan pendapatan bulanan.</p>
                        <input type="month" id="reportMonth" style="padding:10px; border-radius:8px; background:rgba(0,0,0,0.3); border:1px solid var(--glass-border); color:white; width:100%; margin-bottom:15px;">
                        <button class="btn-print" onclick="cetakLaporan('bulanan')">ðŸ–¨ï¸ Cetak Bulanan</button>
                    </div>
                    <div class="report-card">
                        <h4> Laporan Tahunan</h4>
                        <p>Pilih tahun untuk mencetak laporan pendapatan tahunan.</p>
                        <select id="reportYear" style="padding:10px; border-radius:8px; background:rgba(0,0,0,0.3); border:1px solid var(--glass-border); color:white; width:100%; margin-bottom:15px;">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                        <button class="btn-print" onclick="cetakLaporan('tahunan')">ðŸ–¨ï¸ Cetak Tahunan</button>
                    </div>
                </div>

                <div class="card">
                    <h3>ðŸ“‹ Preview Tabel Transaksi (Digunakan untuk cetak)</h3>
                    <div class="table-responsive">
                        <table id="tabelLaporan">
                            <thead><tr><th>ID</th><th>Customer</th><th>Tempat</th><th>Check-in</th><th>Check-out</th><th>Orang</th><th>Total (Rp)</th><th>Status</th><th>Tanggal Booking</th></tr></thead>
                            <tbody>
                                @foreach($all_bookings->where('status', 'di_acc') as $book)
                                <tr data-date="{{ $book->created_at->format('Y-m-d') }}" data-month="{{ $book->created_at->format('Y-m') }}" data-year="{{ $book->created_at->format('Y') }}">
                                    <td>#PH-00{{ $book->id }}</td>
                                    <td>{{ $book->user->name }}</td>
                                    <td>{{ $book->room->nama_kamar }}</td>
                                    <td>{{ \Carbon\Carbon::parse($book->tanggal_mulai)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($book->tanggal_selesai)->format('d/m/Y') }}</td>
                                    <td>{{ $book->jumlah_orang }}</td>
                                    <td>{{ number_format($book->total_harga, 0, ',', '.') }}</td>
                                    <td><span class="badge badge-success">Lunas</span></td>
                                    <td>{{ $book->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ==================== TAB: HISTORY TRANSAKSI ==================== --}}
            <div id="tab-transaksi" class="tab-content">
                <h1 class="page-title"> History Transaksi</h1>
                <p class="page-subtitle">Seluruh riwayat booking dari semua pelanggan.</p>

                <div class="card">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>ID</th><th>Pelanggan</th><th>Akomodasi</th><th>Tgl Booking</th><th>Check-in â€” Out</th><th>Orang</th><th>Total</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($all_bookings as $book)
                                <tr>
                                    <td><strong style="color:white;">#PH-00{{ $book->id }}</strong></td>
                                    <td>{{ $book->user->name }}<br><small style="color:var(--text-muted);">{{ $book->user->email }}</small></td>
                                    <td>{{ $book->room->nama_kamar }}</td>
                                    <td>{{ $book->created_at->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($book->tanggal_mulai)->format('d M') }} â€” {{ \Carbon\Carbon::parse($book->tanggal_selesai)->format('d M Y') }}</td>
                                    <td>{{ $book->jumlah_orang }}</td>
                                    <td style="color:var(--emerald); font-weight:600;">Rp {{ number_format($book->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        @if($book->status == 'menunggu') <span class="badge badge-warning">Menunggu</span>
                                        @elseif($book->status == 'di_acc') <span class="badge badge-success">Lunas</span>
                                        @else <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--text-muted);">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ==================== TAB: KELOLA ADMIN ==================== --}}
            <div id="tab-admin" class="tab-content">
                <h1 class="page-title"> Kelola Akun Admin</h1>
                <p class="page-subtitle">Daftarkan admin baru atau hapus admin yang ada.</p>

                <div class="card" style="max-width: 600px; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">âž• Daftarkan Admin Baru</h3>
                    <form action="{{ route('owner.register.admin') }}" method="POST">
                        @csrf
                        <div class="form-grid">
                            <div class="input-group full"><label>Nama Lengkap</label><input type="text" name="name" required placeholder="Masukkan nama admin"></div>
                            <div class="input-group full"><label>Email</label><input type="email" name="email" required placeholder="email@contoh.com"></div>
                            <div class="input-group"><label>Password</label><input type="password" name="password" required placeholder="Min. 8 karakter" minlength="8"></div>
                            <div class="input-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required placeholder="Ketik ulang"></div>
                            <div class="input-group full"><button type="submit" class="btn-primary" style="width:100%; justify-content:center;">Daftarkan Admin</button></div>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <h3>ðŸ“‹ Daftar Admin Terdaftar</h3>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar Sejak</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($admins as $admin)
                                <tr>
                                    <td><strong style="color:white;">{{ $admin->name }}</strong></td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->created_at->format('d M Y') }}</td>
                                    <td>
                                        <form action="{{ route('owner.admins.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Yakin hapus admin {{ $admin->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" style="text-align:center; padding:30px; color:var(--text-muted);">Belum ada admin terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ==================== TAB: HISTORY LOGIN ==================== --}}
            <div id="tab-login" class="tab-content">
                <h1 class="page-title"> History Login</h1>
                <p class="page-subtitle">Daftar sesi aktif dan riwayat login semua pengguna.</p>

                <div class="card">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Pengguna</th><th>Role</th><th>IP Address</th><th>Browser / Device</th><th>Terakhir Aktif</th></tr></thead>
                            <tbody>
                                @forelse($login_history as $session)
                                <tr>
                                    <td><strong style="color:white;">{{ $session->name ?? 'Unknown' }}</strong><br><small style="color:var(--text-muted);">{{ $session->email ?? '-' }}</small></td>
                                    <td><span class="badge {{ $session->role == 'owner' ? 'badge-warning' : ($session->role == 'admin' ? 'badge-success' : 'badge-danger') }}" style="text-transform:capitalize;">{{ $session->role ?? '-' }}</span></td>
                                    <td style="font-family: monospace; font-size: 0.85rem;">{{ $session->ip_address ?? '-' }}</td>
                                    <td style="font-size: 0.8rem; max-width: 300px; word-break: break-all; color: var(--text-muted);">{{ Str::limit($session->user_agent ?? '-', 80) }}</td>
                                    <td>{{ $session->last_activity ? \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() : '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-muted);">Belum ada data sesi login.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-tentang" class="tab-content">
                <h1 class="page-title"> Tentang Saya</h1>
                <p class="page-subtitle">Kelola profil dan keamanan akun Owner.</p>

                <div class="profile-wrapper">
                    <div class="card">
                        <h3 style="color: var(--ow-indigo-light); margin-bottom: 20px; border-bottom: 1px solid rgba(99,102,241,.15); padding-bottom: 10px;">Informasi Akun</h3>
                        <form action="{{ route('owner.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="profile-img-container">
                                <img src="{{ $avatarUrl }}" alt="Foto Profil" class="profile-img" id="preview-foto" style="border-color: var(--ow-indigo);">
                                <br>
                                <label style="background: rgba(99,102,241,0.08); color: var(--ow-indigo-light); border: 1px dashed var(--ow-indigo); padding: 8px 15px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; display: inline-block; margin-top: 8px;">
                                    📷 Pilih Foto Baru
                                    <input type="file" name="avatar" accept="image/*" style="display: none;" onchange="previewImage(event)">
                                </label>
                            </div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Nama Lengkap</label><input type="text" name="name" value="{{ auth()->user()->name }}" required></div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Email</label><input type="email" value="{{ auth()->user()->email }}" disabled style="opacity: 0.5;"></div>
                            <button type="submit" class="btn-primary-owner">Simpan Profil</button>
                        </form>
                    </div>

                    <div class="card">
                        <h3 style="color: var(--ow-indigo-light); margin-bottom: 20px; border-bottom: 1px solid rgba(99,102,241,.15); padding-bottom: 10px;">Ubah Kata Sandi</h3>
                        <form action="{{ route('owner.password.update') }}" method="POST">
                            @csrf
                            <div class="input-group" style="margin-bottom: 15px;"><label>Sandi Saat Ini</label><input type="password" name="current_password" required></div>
                            <div class="input-group" style="margin-bottom: 15px;"><label>Sandi Baru</label><input type="password" name="password" required minlength="8"></div>
                            <div class="input-group" style="margin-bottom: 20px;"><label>Ulangi Sandi Baru</label><input type="password" name="password_confirmation" required></div>
                            <button type="submit" class="btn-primary-owner">Perbarui Sandi</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- AREA PRINT (INVISIBLE, MUNCUL SAAT PRINT) --}}
    <div class="print-area" id="printArea">
        <div style="text-align:center; margin-bottom:20px;">
            <h2 style="margin:0;">WISATA PASIR HEULANG</h2>
            <p style="margin:5px 0;">Laporan Pendapatan</p>
            <p id="printPeriode" style="font-weight:bold;"></p>
            <hr style="border: 1px solid #333; margin: 15px 0;">
        </div>
        <table id="printTable">
            <thead><tr><th>No</th><th>Customer</th><th>Tempat</th><th>Check-in</th><th>Check-out</th><th>Jml Orang</th><th>Total (Rp)</th><th>Tgl Booking</th></tr></thead>
            <tbody id="printBody"></tbody>
            <tfoot>
                <tr><td colspan="6" style="text-align:right; font-weight:bold;">TOTAL PENDAPATAN:</td><td colspan="2" style="font-weight:bold;" id="printTotal"></td></tr>
            </tfoot>
        </table>
        <p style="margin-top:20px; font-size:10px; text-align:center;">Dicetak pada: <span id="printDate"></span> | Sistem Wisata Pasir Heulang</p>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/owner.js') }}"></script>
    <script>
        // switchTab, previewImage, cetakLaporan are now in public/js/owner.js

        // ==============================================
        // CHART.JS GRAFIK
        // ==============================================
        const chartColors = {
            indigo: 'rgba(99, 102, 241, 0.8)',
            indigoFill: 'rgba(99, 102, 241, 0.15)',
            emerald: 'rgba(16, 185, 129, 0.8)',
            emeraldFill: 'rgba(16, 185, 129, 0.15)',
            amber: 'rgba(245, 158, 11, 0.8)',
            amberFill: 'rgba(245, 158, 11, 0.15)',
            rose: 'rgba(244, 63, 94, 0.8)',
            roseFill: 'rgba(244, 63, 94, 0.15)',
        };

        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#8b8fa3' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#8b8fa3', callback: v => 'Rp ' + (v/1000) + 'K' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
            }
        };
        const visitorOptions = {
            ...defaultOptions,
            scales: {
                ...defaultOptions.scales,
                y: { ticks: { color: '#8b8fa3' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
            }
        };

        // 1. Pendapatan Harian
        @php
            $dailyLabels = []; $dailyData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = \Carbon\Carbon::now()->subDays($i)->format('Y-m-d');
                $dailyLabels[] = \Carbon\Carbon::now()->subDays($i)->format('d M');
                $found = $daily_revenue->firstWhere('tanggal', $date);
                $dailyData[] = $found ? $found->total : 0;
            }
        @endphp
        new Chart(document.getElementById('chartDailyRevenue'), {
            type: 'bar',
            data: { labels: @json($dailyLabels), datasets: [{ data: @json($dailyData), backgroundColor: chartColors.indigo, borderRadius: 8, barThickness: 30 }] },
            options: defaultOptions
        });

        // 2. Pengunjung Harian
        @php
            $dailyVisLabels = []; $dailyVisData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = \Carbon\Carbon::now()->subDays($i)->format('Y-m-d');
                $dailyVisLabels[] = \Carbon\Carbon::now()->subDays($i)->format('d M');
                $found = $daily_visitors->firstWhere('tanggal', $date);
                $dailyVisData[] = $found ? $found->total : 0;
            }
        @endphp
        new Chart(document.getElementById('chartDailyVisitors'), {
            type: 'line',
            data: { labels: @json($dailyVisLabels), datasets: [{ data: @json($dailyVisData), borderColor: chartColors.emerald, backgroundColor: chartColors.emeraldFill, fill: true, tension: 0.4, pointRadius: 5, pointBackgroundColor: chartColors.emerald }] },
            options: visitorOptions
        });

        // 3. Pendapatan Bulanan
        @php
            $monthlyLabels = []; $monthlyData = [];
            for ($i = 11; $i >= 0; $i--) {
                $m = \Carbon\Carbon::now()->subMonths($i);
                $monthlyLabels[] = $nama_bulan[$m->month] . ' ' . $m->format('y');
                $found = $monthly_revenue->first(fn($r) => $r->tahun == $m->year && $r->bulan == $m->month);
                $monthlyData[] = $found ? $found->total : 0;
            }
        @endphp
        new Chart(document.getElementById('chartMonthlyRevenue'), {
            type: 'bar',
            data: { labels: @json($monthlyLabels), datasets: [{ data: @json($monthlyData), backgroundColor: chartColors.amber, borderRadius: 6, barThickness: 18 }] },
            options: defaultOptions
        });

        // 4. Pengunjung Bulanan
        @php
            $monthlyVisLabels = []; $monthlyVisData = [];
            for ($i = 11; $i >= 0; $i--) {
                $m = \Carbon\Carbon::now()->subMonths($i);
                $monthlyVisLabels[] = $nama_bulan[$m->month] . ' ' . $m->format('y');
                $found = $monthly_visitors->first(fn($r) => $r->tahun == $m->year && $r->bulan == $m->month);
                $monthlyVisData[] = $found ? $found->total : 0;
            }
        @endphp
        new Chart(document.getElementById('chartMonthlyVisitors'), {
            type: 'line',
            data: { labels: @json($monthlyVisLabels), datasets: [{ data: @json($monthlyVisData), borderColor: chartColors.rose, backgroundColor: chartColors.roseFill, fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: chartColors.rose }] },
            options: visitorOptions
        });

        // 5. Pendapatan Tahunan
        @php
            $yearlyLabels = []; $yearlyData = [];
            for ($i = 4; $i >= 0; $i--) {
                $y = \Carbon\Carbon::now()->subYears($i)->year;
                $yearlyLabels[] = (string)$y;
                $found = $yearly_revenue->firstWhere('tahun', $y);
                $yearlyData[] = $found ? $found->total : 0;
            }
        @endphp
        new Chart(document.getElementById('chartYearlyRevenue'), {
            type: 'bar',
            data: {
                labels: @json($yearlyLabels),
                datasets: [{
                    label: 'Pendapatan',
                    data: @json($yearlyData),
                    backgroundColor: [chartColors.indigo, chartColors.emerald, chartColors.amber, chartColors.rose, 'rgba(139, 92, 246, 0.8)'],
                    borderRadius: 10,
                    barThickness: 50
                }]
            },
            options: defaultOptions
        });
    </script>
</body>
</html>




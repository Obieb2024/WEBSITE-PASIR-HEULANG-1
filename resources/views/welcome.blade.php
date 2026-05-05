<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasir Heulang - Senja Subang</title>
    <meta name="description" content="Wisata Pasir Heulang - Destinasi alam eksotis di perbukitan Subang, Jawa Barat. Nikmati senja keemasan, penginapan, dan camping di alam terbuka.">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    <header>
        <div class="brand-container">
            <img src="/images/logo-wisata.png" alt="Logo Pasir Heulang" class="logo-img">
            <a href="#" class="logo-text">Pasir Heulang</a>
        </div>

        <div class="menu-toggle" id="mobile-menu" onclick="toggleMenu()">☰</div>

        <nav class="nav-links" id="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fasilitas">Fasilitas</a>
            <a href="#tiket">Tiket</a>
            <a href="#penginapan">Akomodasi</a>
            <a href="#lokasi">Lokasi</a>

            @auth
                <a href="{{ route('dashboard') }}" class="btn-login">Dashboard Saya</a>
            @else
                <a href="{{ route('login') }}" class="btn-login">Masuk / Daftar</a>
            @endauth
        </nav>
    </header>

    <section id="beranda" class="hero">
        <div id="particles-container"></div>
        <div class="hero-content">
            <h1>Bercengkerama<br>dengan Senja</h1>
            <p>Lepaskan kepenatan Anda di atas ketinggian Subang. Hamparan warna langit keemasan dan udara sejuk pegunungan menanti Anda.</p>
            <a href="#penginapan" class="btn-booking">✦ Pesan Penginapan</a>
        </div>
        <div class="scroll-indicator"><span></span></div>
    </section>

    <section id="tentang" class="section-container reveal">
        <h2 class="section-title">Tentang Pasir Heulang</h2>
        <div class="tentang-box">
            <p>Wisata Pasir Heulang adalah destinasi alam eksotis yang terletak di area perbukitan Kabupaten Subang, Jawa Barat. Berada di ketinggian strategis, tempat ini menyajikan lanskap alam yang memukau dengan hamparan hijau di siang hari dan lukisan senja keemasan saat matahari terbenam.</p>
            <p>Mengambil filosofi nama "Heulang" yang berarti burung Elang, kami mengajak Anda untuk menikmati kebebasan memandang alam dari tempat yang tinggi. Sangat cocok untuk <em>healing</em>, berkemah, atau sekadar bersantai menikmati udara pegunungan yang bersih bersama keluarga dan orang terkasih.</p>
        </div>
    </section>

    <section id="fasilitas" class="section-container reveal">
        <h2 class="section-title">Fasilitas Tersedia</h2>
        <p class="section-desc">Kenyamanan Anda adalah prioritas kami. Nikmati berbagai fasilitas yang kami sediakan untuk melengkapi momen santai Anda di alam.</p>

        <div class="fasilitas-grid">
            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?q=80&w=400&auto=format&fit=crop" alt="Musola">
                    <div class="fasilitas-icon-overlay">🕌</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Musola</h3>
                    <p>Tempat ibadah yang bersih dan nyaman, dilengkapi sarana air wudu dan alat salat.</p>
                </div>
            </div>

            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=400&auto=format&fit=crop" alt="Toilet">
                    <div class="fasilitas-icon-overlay">🚽</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Toilet Bersih</h3>
                    <p>Tersedia toilet bilas yang terjaga kebersihannya di area utama dan penginapan.</p>
                </div>
            </div>

            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=400&auto=format&fit=crop" alt="Coffee Shop">
                    <div class="fasilitas-icon-overlay">☕</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Coffee Shop</h3>
                    <p>Nikmati seduhan kopi hangat sambil menatap senja. Tersedia minuman & camilan.</p>
                </div>
            </div>

            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=400&auto=format&fit=crop" alt="Warung Makan">
                    <div class="fasilitas-icon-overlay">🍜</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Warung Makan</h3>
                    <p>Sajian makanan hangat khas Nusantara untuk mengisi perut setelah beraktivitas.</p>
                </div>
            </div>

            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=400&auto=format&fit=crop" alt="Bale Gazebo">
                    <div class="fasilitas-icon-overlay">🛖</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Bale Gazebo</h3>
                    <p>Bale-bale nyaman untuk duduk bersantai bersama keluarga atau teman secara gratis.</p>
                </div>
            </div>

            <div class="fasilitas-card">
                <div class="fasilitas-img-box">
                    <img src="https://images.unsplash.com/photo-1506744626753-1fa44f4d2f09?q=80&w=400&auto=format&fit=crop" alt="Spot Foto">
                    <div class="fasilitas-icon-overlay">📸</div>
                </div>
                <div class="fasilitas-info">
                    <h3>Spot Foto</h3>
                    <p>Berbagai sudut estetis berlatarkan tebing dan lanskap perbukitan untuk foto Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tiket" class="section-container reveal">
        <h2 class="section-title">Tiket Masuk</h2>
        <p class="section-desc">Harga tiket reguler jika Anda hanya ingin bersantai menikmati fasilitas umum tanpa menginap.</p>

        <div class="tiket-box">
            <h3>Tiket Area Wisata</h3>
            <div class="tiket-price">Rp 10.000</div>
            <p style="color: var(--text-muted);">/ Orang (Berlaku untuk spot foto publik, area bale, dan musola)</p>
        </div>
    </section>

    <section id="penginapan" class="section-container reveal">
        <h2 class="section-title">Pilihan Akomodasi</h2>
        <p class="section-desc">Pesan tempat Anda untuk pengalaman bermalam yang syahdu.</p>

        <div class="kamar-container">
            @forelse($rooms as $room)
            <div class="kamar-card">
                <div class="kamar-img-container">
                    <div class="badge">{{ $room->tipe }}</div>
                    <img src="{{ asset('storage/' . $room->gambar) }}" alt="{{ $room->nama_kamar }}" class="kamar-img" id="main-img-{{ $room->id }}">
                </div>

                @if($room->images->count() > 0)
                <div class="gallery-thumbs">
                    <img src="{{ asset('storage/' . $room->gambar) }}" class="thumb-img active" onclick="gantiGambar({{ $room->id }}, '{{ asset('storage/' . $room->gambar) }}', this)" alt="thumb">
                    @foreach($room->images as $img)
                        <img src="{{ asset('storage/' . $img->gambar) }}" class="thumb-img" onclick="gantiGambar({{ $room->id }}, '{{ asset('storage/' . $img->gambar) }}', this)" alt="thumb">
                    @endforeach
                </div>
                @endif

                <div class="kamar-content">
                    <h3>{{ $room->nama_kamar }}</h3>
                    <div class="kapasitas-tag">👥 Kapasitas: Maks {{ $room->kapasitas }} Orang</div>
                    <p>{{ $room->deskripsi }}</p>

                    <div class="harga-box">
                        <div class="harga">Rp {{ number_format($room->harga, 0, ',', '.') }} <span style="font-size: 0.8rem; font-weight: normal; -webkit-text-fill-color: var(--text-muted);">/mlm</span></div>
                        <a href="{{ route('login') }}" class="btn-booking" style="padding: 10px 20px; font-size: 0.9rem;">Pesan</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state" style="grid-column: 1 / -1;">
                <span class="empty-icon">🏕️</span>
                <p>Belum ada akomodasi yang tersedia saat ini. Nantikan update segera!</p>
            </div>
            @endforelse
        </div>
    </section>

    <section id="lokasi" class="section-container reveal">
        <h2 class="section-title">Lokasi Kami</h2>
        <div class="maps-outer">
            <div class="maps-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311705!3d-6.5567965!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e693b0034a754ad%3A0x8826cebf41c19b!2sKabupaten%20Subang%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-brand">Pasir Heulang</div>
        <div class="footer-divider"></div>
        <p>© 2024 Wisata Pasir Heulang. Kabupaten Subang, Jawa Barat.</p>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/welcome.js') }}"></script>
</body>
</html>

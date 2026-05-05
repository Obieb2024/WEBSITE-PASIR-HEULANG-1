<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\Alat;
use App\Models\Booking;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// ==========================================
// JALUR HALAMAN DEPAN (LANDING PAGE)
// ==========================================
Route::get('/', function () {
    $rooms = Room::with('images')->latest()->get();
    return view('welcome', compact('rooms'));
});

// ==========================================
// JALUR PUSAT DASHBOARD BERDASARKAN ROLE
// ==========================================
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        $rooms = Room::with('images')->latest()->get();
        $alats = Alat::latest()->get();
        $bookings = Booking::with(['user', 'room'])->latest()->get();
        $customers = User::where('role', 'customer')->latest()->get();

        // Hitung jumlah booking menunggu (untuk badge dinamis)
        $pending_bookings_count = Booking::where('status', 'menunggu')->count();

        // Hitung jumlah pesan belum dibaca dari semua customer
        $unread_messages_count = Message::where('receiver_id', auth()->id())->where('is_read', false)->count();

        // Hitung per-customer unread messages untuk badge di chat sidebar
        $unread_per_customer = Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->selectRaw('sender_id, count(*) as total')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        $active_chat = session('active_chat_user') ?? request('chat_user');
        $messages = [];
        $chat_user = null;

        if ($active_chat) {
            $chat_user = User::find($active_chat);
            if ($chat_user) {
                $messages = Message::where(function($q) use ($chat_user) {
                    $q->where('sender_id', auth()->id())->where('receiver_id', $chat_user->id);
                })->orWhere(function($q) use ($chat_user) {
                    $q->where('sender_id', $chat_user->id)->where('receiver_id', auth()->id());
                })->orderBy('created_at', 'asc')->get();

                // Tandai pesan dari customer ini sebagai sudah dibaca
                Message::where('sender_id', $chat_user->id)
                    ->where('receiver_id', auth()->id())
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
            }
        }

        return view('admin.dashboard', compact('rooms', 'alats', 'bookings', 'customers', 'messages', 'chat_user', 'pending_bookings_count', 'unread_messages_count', 'unread_per_customer'));

    } elseif ($role === 'owner') {
        // ============ DATA DASHBOARD OWNER ============
        // Stat cards
        $total_pendapatan = Booking::where('status', 'di_acc')->sum('total_harga');
        $total_booking = Booking::count();
        $total_customer = User::where('role', 'customer')->count();
        $total_tempat = Room::count();

        // Pendapatan harian (7 hari terakhir)
        $daily_revenue = Booking::where('status', 'di_acc')
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as tanggal, SUM(total_harga) as total')
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        // Pendapatan bulanan (12 bulan terakhir)
        $monthly_revenue = Booking::where('status', 'di_acc')
            ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, SUM(total_harga) as total')
            ->groupBy('tahun', 'bulan')->orderBy('tahun')->orderBy('bulan')->get();

        // Pendapatan tahunan (5 tahun terakhir)
        $yearly_revenue = Booking::where('status', 'di_acc')
            ->where('created_at', '>=', Carbon::now()->subYears(4)->startOfYear())
            ->selectRaw('YEAR(created_at) as tahun, SUM(total_harga) as total')
            ->groupBy('tahun')->orderBy('tahun')->get();

        // Pengunjung harian (7 hari terakhir) = jumlah booking
        $daily_visitors = Booking::where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as tanggal, SUM(jumlah_orang) as total')
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        // Pengunjung bulanan
        $monthly_visitors = Booking::where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, SUM(jumlah_orang) as total')
            ->groupBy('tahun', 'bulan')->orderBy('tahun')->orderBy('bulan')->get();

        // Semua booking untuk history transaksi
        $all_bookings = Booking::with(['user', 'room'])->latest()->get();

        // Daftar admin
        $admins = User::where('role', 'admin')->latest()->get();

        // Login history dari sessions table
        $login_history = DB::table('sessions')
            ->leftJoin('users', 'sessions.user_id', '=', 'users.id')
            ->select('sessions.*', 'users.name', 'users.email', 'users.role')
            ->whereNotNull('sessions.user_id')
            ->orderByDesc('sessions.last_activity')
            ->limit(50)->get();

        return view('owner.dashboard', compact(
            'total_pendapatan', 'total_booking', 'total_customer', 'total_tempat',
            'daily_revenue', 'monthly_revenue', 'yearly_revenue',
            'daily_visitors', 'monthly_visitors',
            'all_bookings', 'admins', 'login_history'
        ));

    } else {
        // Pisahkan room berdasarkan tipe: penginapan dan camping
        $rooms_penginapan = Room::with('images')->where('tipe', 'penginapan')->latest()->get();
        $rooms_camping = Room::with('images')->where('tipe', 'camping')->latest()->get();
        $my_bookings = Booking::with('room')->where('user_id', auth()->id())->latest()->get();

        // Hitung booking yang statusnya menunggu (untuk badge dinamis)
        $pending_bookings_count = Booking::where('user_id', auth()->id())->where('status', 'menunggu')->count();

        // Hitung booking yang statusnya berubah (di_acc/ditolak) untuk notifikasi
        $acc_bookings_count = Booking::where('user_id', auth()->id())->where('status', 'di_acc')->count();
        $rejected_bookings_count = Booking::where('user_id', auth()->id())->where('status', 'ditolak')->count();

        $admin = User::where('role', 'admin')->first();
        $messages = [];
        $unread_chat_count = 0;
        if($admin) {
            $messages = Message::where(function($q) use ($admin) {
                $q->where('sender_id', auth()->id())->where('receiver_id', $admin->id);
            })->orWhere(function($q) use ($admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', auth()->id());
            })->orderBy('created_at', 'asc')->get();

            // Hitung pesan belum dibaca dari admin
            $unread_chat_count = Message::where('sender_id', $admin->id)
                ->where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->count();
        }

        return view('customer.dashboard', compact('rooms_penginapan', 'rooms_camping', 'my_bookings', 'messages', 'admin', 'pending_bookings_count', 'acc_bookings_count', 'rejected_bookings_count', 'unread_chat_count'));
    }
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// JALUR UNIVERSAL: KIRIM PESAN (CHAT)
// ==========================================
Route::post('/chat/send', function(Request $request) {
    $request->validate(['pesan' => 'required|string']);
    $receiver_id = $request->input('receiver_id');

    if (auth()->user()->role === 'customer') {
        $admin = User::where('role', 'admin')->first();
        $receiver_id = $admin ? $admin->id : null;
    }

    if($receiver_id) {
        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $receiver_id,
            'pesan' => $request->pesan,
        ]);
    }

    if (auth()->user()->role === 'admin') {
        return back()->with(['chat_open' => true, 'active_chat_user' => $receiver_id]);
    }
    return back()->with('chat_open', true);
})->name('chat.send');

// Route untuk menandai pesan sebagai sudah dibaca
Route::post('/chat/mark-read', function(Request $request) {
    $sender_id = $request->input('sender_id');
    if($sender_id) {
        Message::where('sender_id', $sender_id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
    return response()->json(['status' => 'ok']);
})->name('chat.markread');


// ==========================================
// API ENDPOINT: LIVE NOTIFICATIONS (POLLING)
// ==========================================
Route::get('/api/notifications', function() {
    $user = auth()->user();
    $data = [];

    if ($user->role === 'admin') {
        $data['pending_bookings'] = Booking::where('status', 'menunggu')->count();
        $data['unread_messages'] = Message::where('receiver_id', $user->id)->where('is_read', false)->count();
    } elseif ($user->role === 'customer') {
        $admin = User::where('role', 'admin')->first();
        $data['unread_messages'] = $admin ? Message::where('sender_id', $admin->id)->where('receiver_id', $user->id)->where('is_read', false)->count() : 0;
        $data['pending_bookings'] = Booking::where('user_id', $user->id)->where('status', 'menunggu')->count();
        $data['acc_bookings'] = Booking::where('user_id', $user->id)->where('status', 'di_acc')->count();
        $data['rejected_bookings'] = Booking::where('user_id', $user->id)->where('status', 'ditolak')->count();
    }

    return response()->json($data);
})->middleware('auth')->name('api.notifications');

Route::get('/api/chat/messages', function(Request $request) {
    $partner_id = $request->input('partner_id');
    $after_id = $request->input('after_id', 0);

    if(!$partner_id) return response()->json([]);

    $messages = Message::where('id', '>', $after_id)
        ->where(function($q) use ($partner_id) {
            $q->where(function($q2) use ($partner_id) {
                $q2->where('sender_id', auth()->id())->where('receiver_id', $partner_id);
            })->orWhere(function($q2) use ($partner_id) {
                $q2->where('sender_id', $partner_id)->where('receiver_id', auth()->id());
            });
        })
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function($msg) {
            return [
                'id' => $msg->id,
                'pesan' => $msg->pesan,
                'is_mine' => $msg->sender_id == auth()->id(),
                'created_at' => $msg->created_at->format('H:i'),
            ];
        });

    return response()->json($messages);
})->middleware('auth')->name('api.chat.messages');


// ==========================================
// JALUR BACKEND: CUSTOMER (PEMESANAN & PROFIL)
// ==========================================
Route::post('/customer/bookings', function (Request $request) {
    $request->validate(['room_id' => 'required', 'tanggal_mulai' => 'required|date', 'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai', 'jumlah_orang' => 'required|integer', 'bukti_pembayaran' => 'required|image|max:2048']);
    $buktiPath = $request->file('bukti_pembayaran')->store('bukti_tf', 'public');
    $room = Room::findOrFail($request->room_id);
    $days = Carbon::parse($request->tanggal_mulai)->diffInDays(Carbon::parse($request->tanggal_selesai));
    if($days == 0) $days = 1;

    Booking::create(['user_id' => auth()->id(), 'room_id' => $request->room_id, 'tanggal_mulai' => $request->tanggal_mulai, 'tanggal_selesai' => $request->tanggal_selesai, 'jumlah_orang' => $request->jumlah_orang, 'total_harga' => $room->harga * $days, 'bukti_pembayaran' => $buktiPath, 'status' => 'menunggu']);
    return back()->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi.');
})->name('customer.bookings.store');

Route::post('/customer/profile', function(Request $request) {
    $request->validate(['name' => 'required|string|max:255', 'avatar' => 'nullable|image|max:2048']);
    $user = User::find(auth()->id()); $user->name = $request->name;
    if ($request->hasFile('avatar')) { if ($user->avatar) { Storage::disk('public')->delete($user->avatar); } $user->avatar = $request->file('avatar')->store('avatars', 'public'); }
    $user->save(); return back()->with('success', 'Profil dan foto berhasil diperbarui!');
})->name('customer.profile.update');

Route::post('/customer/password', function(Request $request) {
    $request->validate(['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
    $user = User::find(auth()->id());
    if (!Hash::check($request->current_password, $user->password)) { return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']); }
    $user->password = Hash::make($request->password); $user->save(); return back()->with('success', 'Kata sandi berhasil diubah!');
})->name('customer.password.update');


// ==========================================
// JALUR BACKEND: ADMIN (KELOLA PENGINAPAN & ALAT)
// ==========================================

// --- TAMBAH & HAPUS TEMPAT ---
Route::post('/admin/rooms', function (Request $request) {
    $request->validate(['nama_kamar' => 'required', 'tipe' => 'required', 'kapasitas' => 'required|integer', 'harga' => 'required|integer', 'deskripsi' => 'required', 'gambar' => 'required|image|max:2048', 'galeri.*' => 'image|max:2048']);
    $gambarPath = $request->file('gambar')->store('kamar', 'public');
    $room = Room::create(['nama_kamar' => $request->nama_kamar, 'tipe' => $request->tipe, 'kapasitas' => $request->kapasitas, 'harga' => $request->harga, 'deskripsi' => $request->deskripsi, 'gambar' => $gambarPath]);
    if ($request->hasFile('galeri')) { foreach ($request->file('galeri') as $foto) { $path = $foto->store('kamar_galeri', 'public'); RoomImage::create([ 'room_id' => $room->id, 'gambar' => $path ]); } }
    return back()->with('success', 'Tempat Penginapan berhasil ditambahkan!');
})->name('admin.rooms.store');

Route::delete('/admin/rooms/{id}', function ($id) {
    $room = Room::findOrFail($id); if ($room->gambar) { Storage::disk('public')->delete($room->gambar); }
    foreach($room->images as $img) { Storage::disk('public')->delete($img->gambar); } $room->delete();
    return back()->with('success', 'Tempat Penginapan berhasil dihapus!');
})->name('admin.rooms.destroy');

// --- FITUR BARU: UPDATE TEMPAT ---
Route::put('/admin/rooms/{id}', function (Request $request, $id) {
    $request->validate(['nama_kamar' => 'required', 'tipe' => 'required', 'kapasitas' => 'required|integer', 'harga' => 'required|integer', 'deskripsi' => 'required', 'gambar' => 'nullable|image|max:2048', 'galeri.*' => 'image|max:2048']);
    $room = Room::findOrFail($id);
    $data = $request->only(['nama_kamar', 'tipe', 'kapasitas', 'harga', 'deskripsi']);

    // Update foto utama jika ada yang baru
    if ($request->hasFile('gambar')) {
        if ($room->gambar) { Storage::disk('public')->delete($room->gambar); }
        $data['gambar'] = $request->file('gambar')->store('kamar', 'public');
    }
    $room->update($data);

    // Tambah foto galeri baru jika diupload
    if ($request->hasFile('galeri')) {
        foreach ($request->file('galeri') as $foto) {
            $path = $foto->store('kamar_galeri', 'public');
            RoomImage::create(['room_id' => $room->id, 'gambar' => $path]);
        }
    }
    return back()->with('success', 'Data Tempat Penginapan berhasil diperbarui!');
})->name('admin.rooms.update');

// --- HAPUS FOTO GALERI INDIVIDUAL ---
Route::delete('/admin/room-images/{id}', function ($id) {
    $image = RoomImage::findOrFail($id);
    Storage::disk('public')->delete($image->gambar);
    $image->delete();
    return back()->with('success', 'Foto galeri berhasil dihapus!');
})->name('admin.room-images.destroy');


// --- TAMBAH & HAPUS ALAT ---
Route::post('/admin/alats', function (Request $request) {
    $request->validate(['nama_alat' => 'required', 'stok' => 'required|integer', 'harga' => 'required|integer', 'deskripsi' => 'required', 'gambar' => 'required|image|max:2048']);
    $gambarPath = $request->file('gambar')->store('alat', 'public');
    Alat::create(['nama_alat' => $request->nama_alat, 'stok' => $request->stok, 'harga' => $request->harga, 'deskripsi' => $request->deskripsi, 'gambar' => $gambarPath]);
    return back()->with('success', 'Alat Kamping berhasil ditambahkan!');
})->name('admin.alats.store');

Route::delete('/admin/alats/{id}', function ($id) {
    $alat = Alat::findOrFail($id); if ($alat->gambar) { Storage::disk('public')->delete($alat->gambar); } $alat->delete();
    return back()->with('success', 'Alat Kamping dihapus!');
})->name('admin.alats.destroy');

// --- FITUR BARU: UPDATE ALAT ---
Route::put('/admin/alats/{id}', function (Request $request, $id) {
    $request->validate(['nama_alat' => 'required', 'stok' => 'required|integer', 'harga' => 'required|integer', 'deskripsi' => 'required', 'gambar' => 'nullable|image|max:2048']);
    $alat = Alat::findOrFail($id);
    $data = $request->only(['nama_alat', 'stok', 'harga', 'deskripsi']);

    if ($request->hasFile('gambar')) {
        if ($alat->gambar) { Storage::disk('public')->delete($alat->gambar); }
        $data['gambar'] = $request->file('gambar')->store('alat', 'public');
    }
    $alat->update($data);
    return back()->with('success', 'Data Alat Kamping berhasil diperbarui!');
})->name('admin.alats.update');


// --- KELOLA BOOKING & PROFIL ADMIN ---
Route::post('/admin/bookings/{id}/acc', function($id) {
    $booking = Booking::findOrFail($id); $booking->update(['status' => 'di_acc']);
    return back()->with('success', 'Booking berhasil disetujui (ACC)!');
})->name('admin.bookings.acc');

Route::post('/admin/bookings/{id}/tolak', function(Request $request, $id) {
    $request->validate(['catatan_admin' => 'required|string|max:500']);
    $booking = Booking::findOrFail($id);
    $booking->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan_admin]);
    return back()->with('success', 'Booking telah ditolak dengan catatan.');
})->name('admin.bookings.tolak');

Route::post('/admin/profile', function(Request $request) {
    $request->validate(['name' => 'required|string|max:255', 'avatar' => 'nullable|image|max:2048']);
    $user = User::find(auth()->id()); $user->name = $request->name;
    if ($request->hasFile('avatar')) { if ($user->avatar) { Storage::disk('public')->delete($user->avatar); } $user->avatar = $request->file('avatar')->store('avatars', 'public'); }
    $user->save(); return back()->with('success', 'Profil Admin berhasil diperbarui!');
})->name('admin.profile.update');

Route::post('/admin/password', function(Request $request) {
    $request->validate(['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
    $user = User::find(auth()->id());
    if (!Hash::check($request->current_password, $user->password)) { return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']); }
    $user->password = Hash::make($request->password); $user->save(); return back()->with('success', 'Kata sandi Admin berhasil diubah!');
})->name('admin.password.update');


// ==========================================
// JALUR BACKEND: OWNER
// ==========================================
Route::post('/owner/register-admin', function(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'admin',
    ]);
    return back()->with('success', 'Akun Admin baru berhasil didaftarkan!');
})->name('owner.register.admin');

Route::post('/owner/profile', function(Request $request) {
    $request->validate(['name' => 'required|string|max:255', 'avatar' => 'nullable|image|max:2048']);
    $user = User::find(auth()->id()); $user->name = $request->name;
    if ($request->hasFile('avatar')) { if ($user->avatar) { Storage::disk('public')->delete($user->avatar); } $user->avatar = $request->file('avatar')->store('avatars', 'public'); }
    $user->save(); return back()->with('success', 'Profil Owner berhasil diperbarui!');
})->name('owner.profile.update');

Route::post('/owner/password', function(Request $request) {
    $request->validate(['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
    $user = User::find(auth()->id());
    if (!Hash::check($request->current_password, $user->password)) { return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']); }
    $user->password = Hash::make($request->password); $user->save(); return back()->with('success', 'Kata sandi Owner berhasil diubah!');
})->name('owner.password.update');

Route::delete('/owner/admins/{id}', function($id) {
    $admin = User::where('id', $id)->where('role', 'admin')->firstOrFail();
    $admin->delete();
    return back()->with('success', 'Akun Admin berhasil dihapus!');
})->name('owner.admins.destroy');


// ==========================================
// JALUR BAWAAN LARAVEL BREEZE
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

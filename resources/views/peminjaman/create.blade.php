<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - {{ $buku->judul ?? 'Buku' }}</title>
    <link rel="stylesheet" href="{{ asset('css/sybook-style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-wrapper">
            <div class="logo">
                <span class="logo-main">SyBook</span>
                <span class="logo-sub">by Hasy</span>
            </div>
            <button class="hamburger" id="hamburger">☰</button>
            <div class="nav-right" id="nav-menu">
                <a href="/" class="nav-link-sybook"><img src="https://via.placeholder.com/20" alt=""> SyBook</a>
                <a href="/books" class="nav-link-buku">Buku</a>
                @auth
                    <div class="profile-nav">
                        <a href="@if(Auth::user()->role === 'admin') /dashboardadmin @elseif(Auth::user()->role === 'petugas') /dashboardpetugas @else /dashboard @endif" class="profile-link">
                            <img src="{{ Auth::user()->foto_profil ?? 'https://via.placeholder.com/32x32/667eea/ffffff?text=' . substr(Auth::user()->nama, 0, 1) }}"
                                 alt="Profile"
                                 class="profile-avatar"
                                 title="{{ Auth::user()->nama }}">
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <section class="section-common">
        <div class="container">
            <h2>Pinjam Buku: {{ $buku->judul ?? 'Buku tidak ditemukan' }}</h2>
            @if(isset($buku) && $buku)
            <form action="{{ route('peminjaman.store') }}" method="POST" id="peminjamanForm">
                @csrf
                <input type="hidden" name="buku_id" value="{{ $buku->BukuID }}">
            @else
                <div class="alert">Buku tidak tersedia atau telah dihapus.</div>
            @endif
                <div>
                    <label for="tanggal_pinjam">Tanggal dan Waktu Pinjam:</label>
                    <input type="datetime-local" id="tanggal_pinjam" name="tanggal_pinjam" required>
                </div>
                
                <div>
                    <label for="tanggal_kembali">Tanggal dan Waktu Pengembalian:</label>
                    <input type="datetime-local" id="tanggal_kembali" name="tanggal_kembali" required>
                </div>
                
                <p style="font-size: 0.9em; color: #666;">
                    <strong>Catatan:</strong> 
                    <ul style="margin-top: 5px;">
                        <li>Jam operasional peminjaman: 08:00 - 17:00</li>
                        <li>Tgl & waktu pinjam tidak boleh di masa lalu (minimal hari ini)</li>
                        <li>Tgl & waktu pengembalian harus lebih maju dari tanggal pinjam</li>
                        <li>Durasi maksimal peminjaman: 30 hari</li>
                        <li>Jika stok sedang habis, peminjaman Anda akan masuk antrian</li>
                        <li>Denda keterlambatan: Rp 5.000,- per hari</li>
                        <li>Waktu pengembalian aktual akan dihitung saat Anda benar-benar mengembalikan buku</li>
                    </ul>
                </p>
                
                <button type="submit" class="btn-primary">Ajukan Peminjaman</button>
            </form>
        </div>
    </section>

    <script>
        // Helper function to check if hour is within operating hours (08:00-17:00)
        function isValidHour(date) {
            return date.getHours() >= 8 && date.getHours() < 17;
        }
        
        // Helper function to adjust time to nearest valid hour
        function adjustTimeToValidHour(date) {
            const hour = date.getHours();
            if (hour < 8) {
                date.setHours(8, 0, 0, 0);
            } else if (hour >= 17) {
                date.setHours(16, 59, 0, 0); // 16:59 (sebelum jam 17:00)
            }
            return date;
        }
        
        // Set default nilai untuk tanggal pinjam (sekarang) dan kembali (7 hari dari sekarang)
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            now.setSeconds(0);
            now.setMilliseconds(0);
            
            // Adjust ke jam operasional jika diperlukan
            adjustTimeToValidHour(now);
            
            const sevenDaysLater = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
            sevenDaysLater.setSeconds(0);
            sevenDaysLater.setMilliseconds(0);
            adjustTimeToValidHour(sevenDaysLater);
            
            // Format datetime-local: YYYY-MM-DDTHH:mm
            const pinjamValue = now.toISOString().slice(0, 16);
            const kembaliValue = sevenDaysLater.toISOString().slice(0, 16);
            
            const pinjamInput = document.getElementById('tanggal_pinjam');
            const kembaliInput = document.getElementById('tanggal_kembali');
            
            // Set values
            pinjamInput.value = pinjamValue;
            kembaliInput.value = kembaliValue;
            
            // Set minimum tanggal_pinjam = sekarang (tidak boleh mundur)
            pinjamInput.min = pinjamValue;
            
            // Set minimum tanggal_kembali = tanggal_pinjam (minimal hanya perlu lebih maju)
            kembaliInput.min = pinjamValue;
            
            // Update tanggal_kembali minimum ketika tanggal_pinjam berubah
            pinjamInput.addEventListener('change', function() {
                const pinjamTime = new Date(this.value);
                kembaliInput.min = pinjamTime.toISOString().slice(0, 16);
                
                // Jika tanggal_kembali lebih awal dari minimum, set ke default 7 hari
                if(new Date(kembaliInput.value) <= pinjamTime) {
                    const defaultKembali = new Date(pinjamTime.getTime() + 7 * 24 * 60 * 60 * 1000);
                    kembaliInput.value = defaultKembali.toISOString().slice(0, 16);
                }
            });
            
            // Validasi jam saat input berubah
            function validateHour(input, fieldName) {
                input.addEventListener('change', function() {
                    const selectedDate = new Date(this.value);
                    const hour = selectedDate.getHours();
                    
                    if (hour < 8 || hour >= 17) {
                        alert(fieldName + ' hanya bisa dipilih antara jam 08:00 - 17:00.');
                        this.value = (fieldName === 'Tanggal pinjam' ? pinjamValue : kembaliValue);
                    }
                });
            }
            
            validateHour(pinjamInput, 'Tanggal pinjam');
            validateHour(kembaliInput, 'Tanggal kembali');
            
            // Validasi form submission
            document.getElementById('peminjamanForm').addEventListener('submit', function(e) {
                const tanggalPinjamStr = pinjamInput.value;
                const tanggalKembaliStr = kembaliInput.value;
                
                if (!tanggalPinjamStr || !tanggalKembaliStr) {
                    e.preventDefault();
                    alert('Tanggal pinjam dan pengembalian harus diisi');
                    return;
                }
                
                const tanggalPinjam = new Date(tanggalPinjamStr);
                const tanggalKembali = new Date(tanggalKembaliStr);
                const currentTime = new Date();
                currentTime.setSeconds(0);
                currentTime.setMilliseconds(0);
                
                // Validasi 1: Tanggal pinjam tidak boleh di masa lalu
                if (tanggalPinjam < currentTime) {
                    e.preventDefault();
                    alert('Tanggal pinjam tidak boleh di masa lalu. Pilih tanggal dan waktu hari ini atau di kemudian hari.');
                    return;
                }
                
                // Validasi 2: Jam pinjam harus antara 08:00-17:00
                const jamPinjam = tanggalPinjam.getHours();
                if (jamPinjam < 8 || jamPinjam >= 17) {
                    e.preventDefault();
                    alert('Peminjaman hanya bisa dilakukan antara jam 08:00 - 17:00.');
                    return;
                }
                
                // Validasi 3: Jam kembali harus antara 08:00-17:00
                const jamKembali = tanggalKembali.getHours();
                if (jamKembali < 8 || jamKembali >= 17) {
                    e.preventDefault();
                    alert('Pengembalian hanya bisa dilakukan antara jam 08:00 - 17:00.');
                    return;
                }
                
                // Validasi 4: Tanggal pengembalian harus lebih maju dari tanggal pinjam
                if (tanggalKembali <= tanggalPinjam) {
                    e.preventDefault();
                    alert('Tanggal dan waktu pengembalian harus lebih maju dari tanggal dan waktu pinjam.');
                    return;
                }
                
                // Validasi 5: Maksimal peminjaman 30 hari
                const diffMs = tanggalKembali - tanggalPinjam;
                const diffDays = diffMs / (1000 * 60 * 60 * 24);
                
                if (diffDays > 30) {
                    e.preventDefault();
                    alert('Durasi peminjaman maksimal 30 hari. Durasi yang Anda pilih adalah ' + Math.round(diffDays) + ' hari.');
                    return;
                }
                
                // Ubah format tanggal dari datetime-local (YYYY-MM-DDTHH:mm) ke format server (YYYY-MM-DD HH:mm)
                const formatTanggal = (datetime) => {
                    return datetime.replace('T', ' ');
                };
                
                pinjamInput.value = formatTanggal(tanggalPinjamStr);
                kembaliInput.value = formatTanggal(tanggalKembaliStr);
            });
        });
    </script>
</body>
</html>
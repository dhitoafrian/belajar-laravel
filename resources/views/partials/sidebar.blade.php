<div class="sidebar">
    <div class="profile-img">DA</div>
    <h1>{{ $data['nama_user'] }}</h1>
    <p class="role">Siswa Magang</p>

    <div class="info-item">
        <h4>🏫 Sekolah</h4>
        <p>{{ $data['sekolah_user'] }}</p>
    </div>

    <div class="info-item">
        <h4>📚 Jurusan</h4>
        <p>{{ $data['jurusan_user'] }}</p>
    </div>

    <div class="info-item">
        <h4>🏠 Alamat</h4>
        <p>{{ $data['alamat_user'] }}</p>
    </div>

    <div class="contact-box">
        <h4>📧 Kontak</h4>
        <p><a href="mailto:dhitoafrian232@gmail.com" style="text-decoration: none; color: black">{{ $data['email_user'] }}</a></p>
    </div>
</div>

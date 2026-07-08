@extends('layouts.app')

@section('title', 'Checklist Keamanan & Security Awareness')

@section('content')
    <div class="header">
        <h1>Checklist Keamanan & Security Awareness</h1>
    </div>

    <!-- Section 1: Security Risks Explanation (XSS & SQL Injection) -->
    <div class="security-section">
        <h2>1. Potensi Risiko Keamanan (Awareness Level)</h2>
        
        <div style="display: flex; flex-direction: column; gap: 24px; margin-top: 16px;">
            <div>
                <h3 style="color: #b91c1c; font-size: 16px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    SQL Injection (SQLi)
                </h3>
                <p><strong>Apa itu SQL Injection?</strong> Kerentanan di mana penyerang dapat menyisipkan atau memanipulasi kueri SQL yang dikirimkan ke database aplikasi melalui input data (misalnya form input). Hal ini terjadi karena data input digabungkan langsung ke dalam perintah SQL tanpa proses sanitasi atau parameterisasi.</p>
                <p><strong>Dampak:</strong> Penyerang dapat melihat, memodifikasi, atau menghapus seluruh isi database, bahkan mengambil alih kontrol server database.</p>
                <p><strong>Pencegahan di Aplikasi Ini:</strong> Menggunakan ORM bawaan Laravel (Eloquent) yang secara otomatis menggunakan <em>Prepared Statements / Parameterized Queries</em> untuk semua operasi database, sehingga input pengguna diperlakukan sebagai data murni, bukan kode SQL yang dieksekusi.</p>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color);">

            <div>
                <h3 style="color: #b91c1c; font-size: 16px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    Cross-Site Scripting (XSS)
                </h3>
                <p><strong>Apa itu XSS?</strong> Kerentanan yang terjadi ketika aplikasi menerima data yang tidak aman dari pengguna lalu menampilkannya kembali ke halaman web tanpa melakukan <em>escape</em> (pembersihan) karakter berbahaya. Penyerang menyisipkan skrip jahat (biasanya JavaScript) yang akan dieksekusi di browser pengguna lain.</p>
                <p><strong>Dampak:</strong> Pencurian session token (cookie), pengalihan halaman secara ilegal, atau deface tampilan halaman web.</p>
                <p><strong>Pencegahan di Aplikasi Ini:</strong> Menggunakan syntax double curly braces <code>@{{ $data }}</code> di Blade Engine Laravel. Engine ini otomatis memanggil fungsi <code>htmlspecialchars()</code> untuk menyaring karakter seperti <code>&lt;</code>, <code>&gt;</code>, dan <code>&quot;</code> menjadi HTML entities aman.</p>
            </div>
        </div>
    </div>

    <!-- Section 2: Security Checklist -->
    <div class="security-section">
        <h2>2. Checklist Keamanan Aplikasi</h2>
        <ul class="checklist-list" style="margin-top: 16px;">
            <li class="checklist-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.836-9.854a.75.75 0 00-1.061-1.06L9 11.196 7.225 9.42a.75.75 0 10-1.06 1.06l2.3 2.3a.75.75 0 001.06 0l4.316-4.316z" clip-rule="evenodd" />
                </svg>
                <div>
                    <strong>Autentikasi Pengguna (Basic Login)</strong>
                    <p style="font-size: 13px; margin: 4px 0 0 0;">Implementasi login dasar menggunakan Laravel Auth Guard Session berbasis hash password yang aman.</p>
                </div>
            </li>
            <li class="checklist-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.836-9.854a.75.75 0 00-1.061-1.06L9 11.196 7.225 9.42a.75.75 0 10-1.06 1.06l2.3 2.3a.75.75 0 001.06 0l4.316-4.316z" clip-rule="evenodd" />
                </svg>
                <div>
                    <strong>Proteksi Route (Auth Middleware)</strong>
                    <p style="font-size: 13px; margin: 4px 0 0 0;">Seluruh rute sensitif seperti dashboard, form input, dan checklist keamanan dilindungi oleh middleware <code>auth</code> agar tidak dapat diakses tanpa login.</p>
                </div>
            </li>
            <li class="checklist-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.836-9.854a.75.75 0 00-1.061-1.06L9 11.196 7.225 9.42a.75.75 0 10-1.06 1.06l2.3 2.3a.75.75 0 001.06 0l4.316-4.316z" clip-rule="evenodd" />
                </svg>
                <div>
                    <strong>Validasi Input Data</strong>
                    <p style="font-size: 13px; margin: 4px 0 0 0;">Validasi tipe data, format email, keunikan NIM, dan batas panjang karakter diatur ketat di tingkat Controller sebelum masuk ke database.</p>
                </div>
            </li>
            <li class="checklist-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.836-9.854a.75.75 0 00-1.061-1.06L9 11.196 7.225 9.42a.75.75 0 10-1.06 1.06l2.3 2.3a.75.75 0 001.06 0l4.316-4.316z" clip-rule="evenodd" />
                </svg>
                <div>
                    <strong>Perlindungan CSRF (Cross-Site Request Forgery)</strong>
                    <p style="font-size: 13px; margin: 4px 0 0 0;">Setiap form POST menggunakan directive <code>@csrf</code> token untuk mencegah pemalsuan request dari situs eksternal.</p>
                </div>
            </li>
            <li class="checklist-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.836-9.854a.75.75 0 00-1.061-1.06L9 11.196 7.225 9.42a.75.75 0 10-1.06 1.06l2.3 2.3a.75.75 0 001.06 0l4.316-4.316z" clip-rule="evenodd" />
                </svg>
                <div>
                    <strong>Pencegahan SQL Injection & XSS</strong>
                    <p style="font-size: 13px; margin: 4px 0 0 0;">Menggunakan Eloquent ORM parameterized queries dan Blade escape syntax secara default.</p>
                </div>
            </li>
        </ul>
    </div>
@endsection

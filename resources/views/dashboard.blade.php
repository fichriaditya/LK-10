@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="header">
        <h1>Dashboard</h1>
    </div>

    <!-- 3 Grid Cards -->
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <span style="color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 8px;">TOTAL MAHASISWA</span>
            <span style="font-size: 32px; font-weight: 700; color: var(--text-primary);">{{ $totalMahasiswa }}</span>
        </div>
        <div class="dashboard-card">
            <span style="color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 8px;">DATABASE SYSTEM</span>
            <span style="font-size: 18px; font-weight: 700; color: #15803d; display: flex; align-items: center; gap: 6px;">
                <span style="width: 8px; height: 8px; background-color: #22c55e; border-radius: 50%;"></span>
                SQLite Active
            </span>
        </div>
        <div class="dashboard-card">
            <span style="color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 8px;">LOGGED IN USER</span>
            <span style="font-size: 18px; font-weight: 700; color: var(--text-primary);">{{ Auth::user()->name }}</span>
        </div>
    </div>

    <!-- Large Card with Student Table -->
    <div class="large-card">
        <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px;">Daftar Mahasiswa Terdaftar (Terbaru)</h2>
        @if($latestMahasiswa->isEmpty())
            <p style="color: var(--text-secondary); font-size: 14px;">Belum ada data mahasiswa yang disimpan.</p>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Waktu Pendaftaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestMahasiswa as $mhs)
                        <tr>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->nama }}</td>
                            <td>{{ $mhs->email }}</td>
                            <td>{{ $mhs->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection

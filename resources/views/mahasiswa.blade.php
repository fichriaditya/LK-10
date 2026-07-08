@extends('layouts.app')

@section('title', 'Form Data Mahasiswa')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; padding-top: 20px;">
        <div class="large-card" style="padding: 40px; border-style: solid;">
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">Form Data Mahasiswa</h1>
                <p style="color: var(--text-secondary); font-size: 14px;">Input data mahasiswa untuk keperluan akademik</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        @foreach ($errors->all() as $error)
                            <span>{{ $error }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" class="form-control" placeholder="Masukkan NIM" value="{{ old('nim') }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 16px;">Simpan Data</button>
            </form>
        </div>
    </div>
@endsection

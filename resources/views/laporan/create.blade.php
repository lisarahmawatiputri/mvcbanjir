@extends('layouts.app')

@section('title', 'Tambah Laporan Baru')

@section('page-title', 'Tambah Laporan')

@section('search-placeholder', 'Cari...')

@section('breadcrumb')
    <div class="page-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('laporan.index') }}">Laporan</a>
        <span>/</span>
        <span>Tambah Baru</span>
    </div>
@endsection

@section('content')
    <div class="glass-card" style="max-width: 600px; margin: 40px auto; padding: 40px; border-radius: 16px;">
        <h2 class="card-title" style="margin-bottom: 10px;">Form Tambah Laporan</h2>
        <p class="card-subtitle" style="margin-bottom: 30px;">Masukkan data laporan banjir atau kerusakan</p>

        @if ($errors->any())
            <div style="background: rgba(255, 82, 82, 0.15); border: 1px solid #ff5252; color: #ff5252; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                <strong>Ada kesalahan:</strong>
                <ul style="margin: 10px 0 0 20px; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laporan.store') }}" method="POST">
            @csrf

            <!-- Nama Pelapor -->
            <div class="form-group" style="margin-bottom: 25px;">
                <label for="nama_pelapor" style="display:block; margin-bottom:10px; font-weight:500; font-size:1.1em;">Nama Pelapor</label>
                <input type="text" name="nama_pelapor" id="nama_pelapor" 
                       class="glass-input" placeholder="Contoh: Budi Santoso" 
                       value="{{ old('nama_pelapor') }}" required autofocus>
                @error('nama_pelapor')
                    <span style="color:#ff5252; font-size:0.9em;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Daerah Kejadian -->
            <div class="form-group" style="margin-bottom: 25px;">
                <label for="daerah" style="display:block; margin-bottom:10px; font-weight:500; font-size:1.1em;">Daerah Kejadian</label>
                <input type="text" name="daerah" id="daerah" 
                       class="glass-input" placeholder="Contoh: Jember Lor, Kali Mayang" 
                       value="{{ old('daerah') }}" required>
                @error('daerah')
                    <span style="color:#ff5252; font-size:0.9em;">{{ $message }}</span>
                @enderror
            </div>

           <!-- Waktu Laporan (bisa diisi manual) -->
<div class="form-group" style="margin-bottom: 25px;">
    <label for="waktu_kejadian" style="display:block; margin-bottom:10px; font-weight:500; font-size:1.1em;">Waktu Kejadian</label>
    <input type="datetime-local" name="waktu_kejadian" id="waktu_kejadian" 
           class="glass-input" value="{{ old('waktu_kejadian', now()->format('Y-m-d\TH:i')) }}" required>
    <small style="display:block; margin-top:5px; opacity:0.7;">Waktu saat laporan dibuat</small>
    @error('waktu_kejadian')
        <span style="color:#ff5252; font-size:0.9em;">{{ $message }}</span>
    @enderror
</div>
            </div>

            <!-- Status -->
            <div class="form-group" style="margin-bottom: 35px;">
                <label for="status" style="display:block; margin-bottom:10px; font-weight:500; font-size:1.1em;">Status Laporan</label>
                <select name="status" id="status" class="glass-input" required>
                    <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih status...</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active (Sedang Berlangsung)</option>
                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="Resolved" {{ old('status') == 'Resolved' ? 'selected' : '' }}>Resolved (Selesai)</option>
                </select>
                @error('status')
                    <span style="color:#ff5252; font-size:0.9em;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tombol Simpan -->
            <div style="text-align:right;">
                <button type="submit" class="card-btn" style="padding:14px 32px; font-size:1.1em;">
                    Simpan Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Style input -->
    <style>
        .glass-input {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            color: white;
            font-size: 1em;
            backdrop-filter: blur(10px);
        }
        .glass-input:focus {
            outline: none;
            border-color: #00e676;
            box-shadow: 0 0 0 4px rgba(0,230,118,0.15);
        }
        .glass-input::placeholder {
            color: rgba(255,255,255,0.5);
        }
        .form-group label {
            color: #e0e0e0;
        }
    </style>
@endsection
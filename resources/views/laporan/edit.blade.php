@extends('layouts.app')

@section('title', 'Edit Laporan')

@section('page-title', 'Edit Laporan')

@section('search-placeholder', 'Cari...')

@section('breadcrumb')
    <div class="page-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('laporan.index') }}">Laporan</a>
        <span>/</span>
        <span>Edit</span>
    </div>
@endsection

@section('content')
    <div class="glass-card" style="max-width: 700px; margin: 40px auto; padding: 40px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.37); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.18);">
        <h2 class="card-title" style="margin-bottom: 8px; font-size: 1.8em;">Edit Laporan</h2>
        <p class="card-subtitle" style="margin-bottom: 30px; opacity: 0.9;">Ubah detail laporan yang sudah ada</p>

        @if ($errors->any())
            <div style="background: rgba(255, 82, 82, 0.15); border: 1px solid #ff5252; color: #ff5252; padding: 15px 20px; border-radius: 12px; margin-bottom: 30px;">
                <strong>Ada kesalahan:</strong>
                <ul style="margin: 10px 0 0 20px; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Pelapor -->
            <div class="form-group" style="margin-bottom: 28px;">
                <label for="nama_pelapor" style="display:block; margin-bottom: 10px; font-weight: 600; font-size: 1.1em; color: #e0e0e0;">Nama Pelapor</label>
                <input type="text" name="nama_pelapor" id="nama_pelapor" 
                       class="glass-input" placeholder="Nama pelapor" 
                       value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}" required autofocus>
                @error('nama_pelapor')
                    <span style="color:#ff5252; font-size:0.9em; margin-top: 6px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Daerah Kejadian -->
            <div class="form-group" style="margin-bottom: 28px;">
                <label for="daerah" style="display:block; margin-bottom: 10px; font-weight: 600; font-size: 1.1em; color: #e0e0e0;">Daerah Kejadian</label>
                <input type="text" name="daerah" id="daerah" 
                       class="glass-input" placeholder="Contoh: Jember Lor, Kali Mayang" 
                       value="{{ old('daerah', $laporan->daerah) }}" required>
                @error('daerah')
                    <span style="color:#ff5252; font-size:0.9em; margin-top: 6px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Waktu Kejadian -->
            <div class="form-group" style="margin-bottom: 28px;">
                <label for="waktu_kejadian" style="display:block; margin-bottom: 10px; font-weight: 600; font-size: 1.1em; color: #e0e0e0;">Waktu Kejadian</label>
                <input type="datetime-local" name="waktu_kejadian" id="waktu_kejadian" 
                       class="glass-input" 
                       value="{{ old('waktu_kejadian', $laporan->waktu_kejadian ? $laporan->waktu_kejadian->format('Y-m-d\TH:i') : '') }}" required>
                @error('waktu_kejadian')
                    <span style="color:#ff5252; font-size:0.9em; margin-top: 6px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status -->
            <div class="form-group" style="margin-bottom: 40px;">
                <label for="status" style="display:block; margin-bottom: 10px; font-weight: 600; font-size: 1.1em; color: #e0e0e0;">Status Laporan</label>
                <select name="status" id="status" class="glass-input" required>
                    <option value="Active" {{ old('status', $laporan->status) == 'Active' ? 'selected' : '' }}>Active (Sedang Berlangsung)</option>
                    <option value="Pending" {{ old('status', $laporan->status) == 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="Resolved" {{ old('status', $laporan->status) == 'Resolved' ? 'selected' : '' }}>Resolved (Selesai)</option>
                </select>
                @error('status')
                    <span style="color:#ff5252; font-size:0.9em; margin-top: 6px; display:block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tombol -->
            <div style="display: flex; justify-content: flex-end; gap: 15px;">
                <a href="{{ route('laporan.index') }}" class="card-btn" style="background: rgba(255,255,255,0.1); color: white; padding: 14px 28px; font-size: 1.05em; border: 1px solid rgba(255,255,255,0.2);">
                    Batal
                </a>
                <button type="submit" class="card-btn" style="padding: 14px 32px; font-size: 1.05em; font-weight: 600; background: linear-gradient(135deg, #00e676, #00c853);">
                    Update Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Style input & tombol lebih bagus -->
    <style>
        .glass-input {
            width: 100%;
            padding: 16px 18px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 12px;
            color: white;
            font-size: 1.05em;
            backdrop-filter: blur(12px);
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            outline: none;
            border-color: #0d7d47;
            box-shadow: 0 0 0 4px rgba(0,230,118,0.2);
            background: rgba(255,255,255,0.12);
        }
        .glass-input::placeholder {
            color: rgba(255,255,255,0.5);
        }
        .form-group label {
            color: #ffffff;
            font-weight: 600;
        }
        .card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
    </style>
@endsection
@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('page-title', 'Daftar Laporan')

@section('search-placeholder', 'Cari laporan...')

@section('breadcrumb')
    <div class="page-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <span>Laporan</span>
    </div>
@endsection

@section('content')
    <!-- Pesan sukses setelah tambah/edit -->
    @if (session('success'))
        <div style="background: rgba(0, 255, 0, 0.15); border: 1px solid #4caf50; color: #4caf50; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <section class="stats-grid">
        <div class="glass-card glass-card-3d stat-card">
            <div class="stat-card-inner">
                <div class="stat-info">
                    <h3>Total Laporan</h3>
                    <div class="stat-value">{{ $laporans->count() }}</div>
                    <span class="stat-change positive">+{{ rand(1, 15) }}%</span>
                </div>
                <div class="stat-icon cyan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--emerald-light)" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Tabel Daftar Laporan -->
    <section class="content-grid" style="grid-template-columns: 1fr;">
        <div class="glass-card table-card" style="grid-column: span 1;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Semua Laporan</h2>
                    <p class="card-subtitle">Kelola laporan banjir dan kerusakan</p>
                </div>
                <div class="card-actions">
                    <a href="{{ route('laporan.create') }}" class="card-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 6px;">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Tambah Laporan
                    </a>
                    <button class="card-btn">Export</button>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Pelapor</th>
                            <th>Daerah Kejadian</th>
                            <th>Status</th>
                            <th>Waktu Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $laporan)
                            <tr>
                                <td>
                                    <div class="table-user">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, var(--emerald-light), var(--emerald));">
                                            {{ strtoupper(substr($laporan->nama_pelapor ?? '?', 0, 2)) }}
                                        </div>
                                        <div class="table-user-info">
                                            <span class="table-user-name">{{ $laporan->nama_pelapor ?? 'Tidak diketahui' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $laporan->daerah ?? 'Tidak disebutkan' }}</td>
                                <td>
                                    <span class="status-badge {{ strtolower($laporan->status ?? 'unknown') }}">
                                        {{ $laporan->status ?? 'Tidak diketahui' }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Waktu Laporan ditampilkan dengan format jelas & mudah dibaca -->
                                    {{ $laporan->created_at ? $laporan->created_at->format('d M Y H:i') : '-' }}
                                    <br>
                                    <small style="opacity: 0.7;">{{ $laporan->created_at ? $laporan->created_at->diffForHumans() : '' }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('laporan.edit', $laporan->id) }}" class="card-btn" style="padding:6px 12px; margin-right:8px;">
                                        Edit
                                    </a>
                                    <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus laporan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="card-btn" style="background:#ff5252; color:white; padding:6px 12px;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:60px 20px; font-size:1.1em;">
                                    Belum ada laporan sama sekali.<br>
                                    <span style="font-size:0.9em; opacity:0.8;">Klik "Tambah Laporan" untuk mulai menambahkan data.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
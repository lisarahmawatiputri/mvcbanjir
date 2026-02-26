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
    <!-- Stats Cards (mirip users.html, tapi pakai data real nanti) -->
    <section class="stats-grid">
        <div class="glass-card glass-card-3d stat-card">
            <div class="stat-card-inner">
                <div class="stat-info">
                    <h3>Total Laporan</h3>
                    <div class="stat-value">{{ $laporans->count() }}</div>
                    <span class="stat-change positive">+{{ rand(1,20) }}%</span> <!-- dummy, ganti nanti -->
                </div>
                <div class="stat-icon cyan">
                    <!-- icon dari template -->
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--emerald-light)" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tambah 3 card lain mirip users.html, misal Active, Pending, New -->
        <!-- Untuk sekarang cukup 1 dulu biar cepat test -->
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
                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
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
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Terakhir Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $laporan)
                            <tr>
                                <td>
                                    <div class="table-user">
                                        <div class="table-avatar" style="background: linear-gradient(135deg, var(--emerald-light), var(--emerald));">
                                            {{ strtoupper(substr($laporan->title, 0, 2)) }}
                                        </div>
                                        <div class="table-user-info">
                                            <span class="table-user-name">{{ $laporan->title }}</span>
                                            <!-- kalau ada email/user, tambah di sini -->
                                        </div>
                                    </div>
                                </td>
                                <td>{{ Str::limit($laporan->description, 60, '...') }}</td>
                                <td>
                                    <span class="status-badge {{ strtolower($laporan->status) }}">
                                        {{ $laporan->status }}
                                    </span>
                                </td>
                                <td>{{ $laporan->created_at->format('M d, Y') }}</td>
                                <td>{{ $laporan->updated_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('laporan.edit', $laporan->id) }}" class="card-btn" style="padding:6px 12px;">Edit</a>
                                    <!-- nanti tambah delete dengan form @csrf @method('DELETE') -->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:40px;">
                                    Belum ada laporan. Tambah yang baru yuk!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
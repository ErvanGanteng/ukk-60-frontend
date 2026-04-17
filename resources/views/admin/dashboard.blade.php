@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="margin: 0; color: var(--primary);">Dashboard Admin</h2>
        </div>

        <!-- Filter Form -->
        <div style="background-color: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid var(--border);">
            <form method="GET" action="{{ route('admin.dashboard') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: flex-end;">
                <div>
                    <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Cari Nama Siswa</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama siswa..." value="{{ request('nama') }}">
                </div>

                <div>
                    <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">NIS</label>
                    <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS..." value="{{ request('nis') }}">
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        Cari
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn" style="background: #e0e0e0; color: #333; flex: 1; text-align: center; text-decoration: none;">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Aspirasi</th>
                        <th>Siswa</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $pengaduan)
                        <tr style="{{ $pengaduan->status === 'pending' ? 'background-color: #fef2f2;' : '' }}">
                            <td>
                                {{ $pengaduan->tgl_pengaduan->format('d M Y') }}
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $pengaduan->user->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $pengaduan->user->nis }}</div>
                            </td>
                            <td>{{ $pengaduan->judul }}</td>
                            <td>{{ $pengaduan->kategori->nama_kategori }}</td>
                            <td>
                                <span class="badge badge-{{ $pengaduan->status }}">
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.show', $pengaduan->id) }}" class="btn btn-primary" style="font-size: 0.8rem; padding: 0.25rem 0.75rem;">
                                    Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                Belum ada data pengaduan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

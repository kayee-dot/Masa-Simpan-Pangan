@extends('layouts.patani')

@section('title', 'Pengeluaran Stok FEFO - Patani')

@section('content')
<div class="mb-3">
    <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
    <h1 class="h3 judul-patani mb-0 mt-1">Pengeluaran Stok / Distribusi FEFO</h1>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="kartu-patani p-4">
            <h2 class="h5 fw-bold mb-3">Form Pengeluaran Lot</h2>
            <p class="small text-secondary">
                Rekomendasi diurutkan berdasarkan <strong>FEFO (First Expired, First Out)</strong>. Backend menolak otomatis (HTTP 422) jika jumlah keluar &le; 0, melebihi stok tersisa, atau lot sudah kedaluwarsa.
            </p>
            <form id="formKeluar">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Lot</label>
                    <select id="lot_id" class="form-select" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Keluar</label>
                    <input type="date" id="tanggal_keluar" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Keluar</label>
                    <input type="number" step="0.01" id="jumlah_keluar" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tujuan Distribusi</label>
                    <input type="text" id="tujuan_distribusi" class="form-control" placeholder="Contoh: Pasar Induk">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan</label>
                    <input type="text" id="catatan" class="form-control" placeholder="Opsional">
                </div>
                <button type="submit" class="btn btn-patani-utama w-100">
                    <i class="bi bi-truck me-1"></i>Catat Pengeluaran Stok
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="kartu-patani p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Rekomendasi Prioritas FEFO</h2>
            <div class="table-responsive">
                <table class="table table-sm table-hover table-patani mb-0">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Kode Lot</th>
                            <th>Komoditas</th>
                            <th>Exp</th>
                            <th class="text-end">Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabelFefo"></tbody>
                </table>
            </div>
        </div>

        <div class="kartu-patani p-4">
            <h2 class="h5 fw-bold mb-3">Riwayat Pengeluaran Stok</h2>
            <div class="table-responsive">
                <table class="table table-sm table-hover table-patani mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Lot</th>
                            <th>Komoditas</th>
                            <th class="text-end">Jumlah</th>
                            <th>Tujuan</th>
                        </tr>
                    </thead>
                    <tbody id="tabelRiwayatKeluar"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function muatDataKeluar() {
    try {
        const [resLots, resRiwayat] = await Promise.all([
            axios.get('/api/stok/lots', { params: { tersedia: true } }),
            axios.get('/api/stok/pengeluaran-lot')
        ]);

        const lots = resLots.data.data;

        // Dropdown menampilkan semua lot aktif (termasuk yang kedaluwarsa agar validasi penolakan backend 422 bisa diuji)
        document.getElementById('lot_id').innerHTML =
            '<option value="">-- Pilih Lot --</option>' +
            lots.map(l => `
                <option value="${l.id}">
                    ${l.kode_lot} - ${l.nama_pangan} (Stok: ${l.stok_tersisa} ${l.satuan} | Exp: ${l.tanggal_kedaluwarsa} | ${l.status_busuk})
                </option>`).join('');

        // Rekomendasi FEFO: hanya lot yang belum kedaluwarsa
        const fefo = lots.filter(l => l.sisa_hari >= 0);
        document.getElementById('tabelFefo').innerHTML = fefo.length
            ? fefo.map((l, idx) => `
                <tr>
                    <td><span class="badge bg-primary">#${idx + 1}</span></td>
                    <td class="fw-semibold">${l.kode_lot}</td>
                    <td>${l.nama_pangan}</td>
                    <td>${l.tanggal_kedaluwarsa}</td>
                    <td class="text-end">${PATANI.formatAngka(l.stok_tersisa)} ${l.satuan}</td>
                    <td>${PATANI.badgeStatus(l.status_busuk)}</td>
                </tr>`).join('')
            : `<tr><td colspan="6" class="text-center text-secondary py-3">Tidak ada lot aktif yang layak distribusi.</td></tr>`;

        const riwayat = resRiwayat.data.data;
        document.getElementById('tabelRiwayatKeluar').innerHTML = riwayat.length
            ? riwayat.map(r => `
                <tr>
                    <td>${r.tanggal_keluar}</td>
                    <td class="fw-semibold">${r.kode_lot}</td>
                    <td>${r.nama_pangan}</td>
                    <td class="text-end">${PATANI.formatAngka(r.jumlah_keluar)} ${r.satuan}</td>
                    <td>${r.tujuan_distribusi || '-'}</td>
                </tr>`).join('')
            : `<tr><td colspan="5" class="text-center text-secondary py-3">Belum ada riwayat pengeluaran.</td></tr>`;
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('tanggal_keluar').value = new Date().toISOString().slice(0, 10);
    muatDataKeluar();

    document.getElementById('formKeluar').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await axios.post('/api/stok/pengeluaran-lot', {
                lot_id: document.getElementById('lot_id').value,
                tanggal_keluar: document.getElementById('tanggal_keluar').value,
                jumlah_keluar: document.getElementById('jumlah_keluar').value,
                tujuan_distribusi: document.getElementById('tujuan_distribusi').value,
                catatan: document.getElementById('catatan').value,
            });
            PATANI.tampilkanPesan(
                `${res.data.message} Sisa stok terbaru: <strong>${PATANI.formatAngka(res.data.data.stok_tersisa_terbaru)}</strong>.`,
                'success'
            );
            e.target.reset();
            document.getElementById('tanggal_keluar').value = new Date().toISOString().slice(0, 10);
            muatDataKeluar();
        } catch (err) {
            PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
        }
    });
});
</script>
@endpush

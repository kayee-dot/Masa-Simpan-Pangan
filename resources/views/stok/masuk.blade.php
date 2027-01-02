@extends('layouts.patani')

@section('title', 'Catat Stok Masuk - Patani')

@section('content')
<div class="mb-3">
    <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
    <h1 class="h3 judul-patani mb-0 mt-1">Catat Stok Masuk / Penerimaan Panen</h1>
</div>

@if(!auth()->user()->adalahPetugas())
    <div class="alert alert-warning">
        Akun <strong>Pimpinan</strong> bersifat read-only. Form ini dapat dilihat, tetapi penyimpanan akan ditolak server (HTTP 403).
    </div>
@endif

<div class="kartu-patani p-4">
    <form id="formStokMasuk">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kode Lot (Unik)</label>
                <input type="text" id="kode_lot" class="form-control" placeholder="Contoh: LOT-2027-001" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Komoditas Hasil Panen</label>
                <select id="pangan_id" class="form-select" required></select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Gudang Penyimpanan</label>
                <select id="gudang_id" class="form-select" required></select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Panen</label>
                <input type="date" id="tanggal_panen" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Masuk</label>
                <input type="date" id="tanggal_masuk" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Kedaluwarsa</label>
                <input type="date" id="tanggal_kedaluwarsa" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jumlah Masuk</label>
                <input type="number" step="0.01" id="jumlah_masuk" class="form-control" placeholder="Harus > 0" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kondisi Awal</label>
                <select id="kondisi_awal" class="form-select" required>
                    <option value="Baik">Baik</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Perlu Sortir">Perlu Sortir</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Catatan</label>
                <input type="text" id="catatan" class="form-control" placeholder="Opsional">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-pistachio px-4">
                <i class="bi bi-save me-1"></i>Simpan Stok Masuk
            </button>
            <a href="{{ route('stok.daftar') }}" class="btn btn-outline-secondary">Lihat Daftar Lot</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const hariIni = new Date().toISOString().slice(0, 10);
    document.getElementById('tanggal_panen').value = hariIni;
    document.getElementById('tanggal_masuk').value = hariIni;

    try {
        const [resPangan, resGudang] = await Promise.all([
            axios.get('/api/stok/pangans'),
            axios.get('/api/stok/gudangs')
        ]);

        document.getElementById('pangan_id').innerHTML =
            '<option value="">-- Pilih Komoditas --</option>' +
            resPangan.data.data.map(p => `<option value="${p.id}">${p.nama_pangan} (${p.satuan})</option>`).join('');

        document.getElementById('gudang_id').innerHTML =
            '<option value="">-- Pilih Gudang --</option>' +
            resGudang.data.data.map(g => `<option value="${g.id}">${g.nama_gudang}</option>`).join('');
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }

    document.getElementById('formStokMasuk').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const payload = {
                kode_lot: document.getElementById('kode_lot').value,
                pangan_id: document.getElementById('pangan_id').value,
                gudang_id: document.getElementById('gudang_id').value,
                tanggal_panen: document.getElementById('tanggal_panen').value,
                tanggal_masuk: document.getElementById('tanggal_masuk').value,
                tanggal_kedaluwarsa: document.getElementById('tanggal_kedaluwarsa').value,
                jumlah_masuk: document.getElementById('jumlah_masuk').value,
                kondisi_awal: document.getElementById('kondisi_awal').value,
                catatan: document.getElementById('catatan').value,
            };

            const res = await axios.post('/api/stok/lots', payload);
            PATANI.tampilkanPesan(
                `${res.data.message} Kode Lot: <strong>${res.data.data.kode_lot}</strong> (stok tersisa: ${res.data.data.stok_tersisa}).`,
                'success'
            );
            e.target.reset();
            document.getElementById('tanggal_panen').value = hariIni;
            document.getElementById('tanggal_masuk').value = hariIni;
        } catch (err) {
            PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
        }
    });
});
</script>
@endpush

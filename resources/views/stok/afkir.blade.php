@extends('layouts.patani')

@section('title', 'Tindakan Afkir / Barang Busuk - Patani')

@section('content')
<div class="mb-3">
    <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
    <h1 class="h3 judul-patani mb-0 mt-1">Tindakan Afkir / Barang Busuk</h1>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="kartu-patani p-4">
            <h2 class="h5 fw-bold text-danger mb-3">Form Pemusnahan / Afkir Lot</h2>
            <form id="formAfkir">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Lot</label>
                    <select id="lot_id" class="form-select" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Afkir</label>
                    <input type="date" id="tanggal_afkir" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Afkir</label>
                    <input type="number" step="0.01" id="jumlah_afkir" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan Kerusakan</label>
                    <input type="text" id="alasan_kerusakan" class="form-control" placeholder="Contoh: Berjamur, busuk, lewat kedaluwarsa" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan</label>
                    <input type="text" id="catatan" class="form-control" placeholder="Opsional">
                </div>
                <button type="submit" class="btn btn-danger w-100 fw-semibold">
                    <i class="bi bi-trash3-fill me-1"></i>Catat Tindakan Afkir
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="kartu-patani p-4">
            <h2 class="h5 fw-bold mb-3">Riwayat Kerugian & Afkir</h2>
            <div class="table-responsive">
                <table class="table table-sm table-hover table-patani mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Lot</th>
                            <th>Komoditas</th>
                            <th class="text-end">Jumlah Afkir</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody id="tabelRiwayatAfkir"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function muatDataAfkir() {
    try {
        const [resLots, resRiwayat] = await Promise.all([
            axios.get('/api/stok/lots', { params: { tersedia: true } }),
            axios.get('/api/stok/afkir-lot')
        ]);

        const lots = resLots.data.data;
        document.getElementById('lot_id').innerHTML =
            '<option value="">-- Pilih Lot --</option>' +
            lots.map(l => `
                <option value="${l.id}">
                    ${l.kode_lot} - ${l.nama_pangan} (Stok: ${l.stok_tersisa} ${l.satuan} | ${l.status_busuk})
                </option>`).join('');

        const riwayat = resRiwayat.data.data;
        document.getElementById('tabelRiwayatAfkir').innerHTML = riwayat.length
            ? riwayat.map(r => `
                <tr>
                    <td>${r.tanggal_afkir}</td>
                    <td class="fw-semibold">${r.kode_lot}</td>
                    <td>${r.nama_pangan}</td>
                    <td class="text-end text-danger fw-semibold">${PATANI.formatAngka(r.jumlah_afkir)} ${r.satuan}</td>
                    <td>${r.alasan_kerusakan}</td>
                </tr>`).join('')
            : `<tr><td colspan="5" class="text-center text-secondary py-3">Belum ada riwayat afkir.</td></tr>`;
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('tanggal_afkir').value = new Date().toISOString().slice(0, 10);
    muatDataAfkir();

    document.getElementById('formAfkir').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await axios.post('/api/stok/afkir-lot', {
                lot_id: document.getElementById('lot_id').value,
                tanggal_afkir: document.getElementById('tanggal_afkir').value,
                jumlah_afkir: document.getElementById('jumlah_afkir').value,
                alasan_kerusakan: document.getElementById('alasan_kerusakan').value,
                catatan: document.getElementById('catatan').value,
            });
            PATANI.tampilkanPesan(
                `${res.data.message} Sisa stok terbaru: <strong>${PATANI.formatAngka(res.data.data.stok_tersisa_terbaru)}</strong>.`,
                'success'
            );
            e.target.reset();
            document.getElementById('tanggal_afkir').value = new Date().toISOString().slice(0, 10);
            muatDataAfkir();
        } catch (err) {
            PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
        }
    });
});
</script>
@endpush

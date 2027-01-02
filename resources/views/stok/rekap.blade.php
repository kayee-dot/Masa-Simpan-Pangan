@extends('layouts.patani')

@section('title', 'Rekap & Laporan Kondisi Stok - Patani')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-3">
    <div>
        <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
        <h1 class="h3 judul-patani mb-0 mt-1">Rekap & Laporan Kondisi Stok</h1>
    </div>
    <div class="d-flex align-items-end gap-2 flex-wrap">
        <div>
            <label for="filterBulan" class="form-label small fw-semibold mb-1">Bulan (YYYY-MM)</label>
            <input type="month" id="filterBulan" class="form-control">
        </div>
        <div>
            <label for="filterBatas" class="form-label small fw-semibold mb-1">Batas Hari</label>
            <input type="number" id="filterBatas" value="7" min="0" class="form-control" style="width: 110px;">
        </div>
        <button id="btnMuatRekap" class="btn btn-patani-utama">
            <i class="bi bi-arrow-repeat me-1"></i>Tampilkan
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100">
            <div class="small text-secondary">Total Stok Aktif</div>
            <div class="fs-4 fw-bold judul-patani" id="rkStokAktif">0</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100" style="border-left: 4px solid #F59E0B;">
            <div class="small text-secondary">Mendekati Busuk</div>
            <div class="fs-4 fw-bold text-warning" id="rkMendekati">0</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100" style="border-left: 4px solid #DC2626;">
            <div class="small text-secondary">Kedaluwarsa</div>
            <div class="fs-4 fw-bold text-danger" id="rkKedaluwarsa">0</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100" style="border-left: 4px solid var(--patani-pistachio);">
            <div class="small text-secondary">Total Masuk</div>
            <div class="fs-4 fw-bold" id="rkMasuk">0</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100" style="border-left: 4px solid var(--patani-iced-denim);">
            <div class="small text-secondary">Total Keluar</div>
            <div class="fs-4 fw-bold" id="rkKeluar">0</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="kartu-patani p-3 h-100" style="border-left: 4px solid #DC2626;">
            <div class="small text-secondary">Total Afkir</div>
            <div class="fs-4 fw-bold text-danger" id="rkAfkir">0</div>
        </div>
    </div>
</div>

<div class="kartu-patani p-3">
    <h2 class="h5 fw-bold mb-3">Rincian Stok per Lot</h2>
    <div class="table-responsive">
        <table class="table table-hover table-patani align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Lot</th>
                    <th>Komoditas</th>
                    <th>Gudang</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Kedaluwarsa</th>
                    <th class="text-end">Masuk</th>
                    <th class="text-end">Tersisa</th>
                    <th class="text-end">Sisa Hari</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tabelRekapLot"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function muatRekap() {
    const bulan = document.getElementById('filterBulan').value;
    const batas = document.getElementById('filterBatas').value || 7;

    try {
        const res = await axios.get('/api/stok/rekap', {
            params: { bulan, batas_peringatan_hari: batas }
        });

        const { ringkasan, stok_per_lot } = res.data.data;

        document.getElementById('rkStokAktif').textContent = PATANI.formatAngka(ringkasan.total_stok_aktif);
        document.getElementById('rkMendekati').textContent = ringkasan.jumlah_lot_mendekati_busuk + ' lot';
        document.getElementById('rkKedaluwarsa').textContent = ringkasan.jumlah_lot_kedaluwarsa + ' lot';
        document.getElementById('rkMasuk').textContent = PATANI.formatAngka(ringkasan.total_masuk_bulan);
        document.getElementById('rkKeluar').textContent = PATANI.formatAngka(ringkasan.total_keluar_bulan);
        document.getElementById('rkAfkir').textContent = PATANI.formatAngka(ringkasan.total_afkir_bulan);

        document.getElementById('tabelRekapLot').innerHTML = stok_per_lot.length
            ? stok_per_lot.map(l => `
                <tr>
                    <td class="fw-semibold">${l.kode_lot}</td>
                    <td>${l.nama_pangan}</td>
                    <td>${l.nama_gudang}</td>
                    <td>${l.tanggal_masuk}</td>
                    <td>${l.tanggal_kedaluwarsa}</td>
                    <td class="text-end">${PATANI.formatAngka(l.jumlah_masuk)} ${l.satuan}</td>
                    <td class="text-end fw-semibold">${PATANI.formatAngka(l.stok_tersisa)} ${l.satuan}</td>
                    <td class="text-end">${l.sisa_hari} hari</td>
                    <td>${PATANI.badgeStatus(l.status_busuk)}</td>
                </tr>`).join('')
            : `<tr><td colspan="9" class="text-center py-4 text-secondary">Belum ada data lot.</td></tr>`;
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('filterBulan').value = new Date().toISOString().slice(0, 7);
    muatRekap();
    document.getElementById('btnMuatRekap').addEventListener('click', muatRekap);
});
</script>
@endpush

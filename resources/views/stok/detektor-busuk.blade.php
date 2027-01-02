@extends('layouts.patani')

@section('title', 'Detektor & Pengingat Pembusukan - Patani')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-3">
    <div>
        <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
        <h1 class="h3 judul-patani mb-0 mt-1">Detektor & Pengingat Pembusukan</h1>
    </div>
    <div class="d-flex align-items-end gap-2">
        <div>
            <label for="batasHari" class="form-label small fw-semibold mb-1">Batas Peringatan (Hari)</label>
            <input type="number" id="batasHari" value="7" min="0" class="form-control" style="width: 140px;">
        </div>
        <button id="btnCekBusuk" class="btn btn-patani-utama">
            <i class="bi bi-radar me-1"></i>Deteksi
        </button>
    </div>
</div>

<div id="bannerPeringatan"></div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kartu-patani p-3" style="border-top: 5px solid #DC2626;">
            <div class="small text-secondary">Kedaluwarsa / Busuk (&lt; 0 hari)</div>
            <div class="fs-2 fw-bold text-danger" id="jmlBusuk">0</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kartu-patani p-3" style="border-top: 5px solid #F59E0B;">
            <div class="small text-secondary">Mendekati Busuk (0 s.d. batas hari)</div>
            <div class="fs-2 fw-bold text-warning" id="jmlMendekati">0</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kartu-patani p-3" style="border-top: 5px solid var(--patani-pistachio);">
            <div class="small text-secondary">Aman (&gt; batas hari)</div>
            <div class="fs-2 fw-bold" style="color: #6B7218;" id="jmlAman">0</div>
        </div>
    </div>
</div>

<div class="kartu-patani p-3 mb-3">
    <h2 class="h5 fw-bold text-danger mb-3"><i class="bi bi-x-octagon-fill me-2"></i>Kedaluwarsa / Busuk</h2>
    <div id="wadahBusuk"></div>
</div>

<div class="kartu-patani p-3 mb-3">
    <h2 class="h5 fw-bold text-warning mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Mendekati Busuk</h2>
    <div id="wadahMendekati"></div>
</div>

<div class="kartu-patani p-3">
    <h2 class="h5 fw-bold mb-3" style="color: #6B7218;"><i class="bi bi-check-circle-fill me-2"></i>Aman</h2>
    <div id="wadahAman"></div>
</div>
@endsection

@push('scripts')
<script>
function buatTabelKelompok(daftar) {
    if (!daftar.length) {
        return `<p class="text-secondary small mb-0">Tidak ada lot pada kelompok ini.</p>`;
    }
    return `
        <div class="table-responsive">
            <table class="table table-sm table-hover table-patani align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Lot</th>
                        <th>Komoditas</th>
                        <th>Gudang</th>
                        <th>Tgl Kedaluwarsa</th>
                        <th class="text-end">Sisa Hari</th>
                        <th class="text-end">Stok Tersisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${daftar.map(item => `
                        <tr>
                            <td class="fw-semibold">${item.kode_lot}</td>
                            <td>${item.nama_pangan}</td>
                            <td>${item.nama_gudang}</td>
                            <td>${item.tanggal_kedaluwarsa}</td>
                            <td class="text-end">${item.sisa_hari} hari</td>
                            <td class="text-end fw-semibold">${PATANI.formatAngka(item.stok_tersisa)} ${item.satuan}</td>
                            <td>${PATANI.badgeStatus(item.status_busuk)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>`;
}

async function muatDetektor() {
    const batasHari = document.getElementById('batasHari').value || 7;
    try {
        const res = await axios.get('/api/stok/detektor-busuk', {
            params: { batas_peringatan_hari: batasHari }
        });

        const { ringkasan, kelompok } = res.data.data;

        document.getElementById('jmlBusuk').textContent = ringkasan.jumlah_kedaluwarsa;
        document.getElementById('jmlMendekati').textContent = ringkasan.jumlah_mendekati_busuk;
        document.getElementById('jmlAman').textContent = ringkasan.jumlah_aman;

        const banner = document.getElementById('bannerPeringatan');
        if (ringkasan.perlu_peringatan) {
            banner.innerHTML = `
                <div class="alert alert-warning border-warning d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-bell-fill fs-4 text-danger"></i>
                    <div>
                        <strong>Peringatan Dini Patani:</strong>
                        Ditemukan <strong>${ringkasan.jumlah_kedaluwarsa}</strong> lot sudah kedaluwarsa/busuk
                        dan <strong>${ringkasan.jumlah_mendekati_busuk}</strong> lot mendekati busuk
                        (batas peringatan <strong>${batasHari} hari</strong>).
                    </div>
                </div>`;
        } else {
            banner.innerHTML = `
                <div class="alert shadow-sm" style="background-color: rgba(185, 194, 85, 0.35); color: #1E293B;">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Semua lot aktif berada dalam kondisi <strong>Aman</strong> untuk batas peringatan ${batasHari} hari.
                </div>`;
        }

        document.getElementById('wadahBusuk').innerHTML = buatTabelKelompok(kelompok.kedaluwarsa);
        document.getElementById('wadahMendekati').innerHTML = buatTabelKelompok(kelompok.mendekati_busuk);
        document.getElementById('wadahAman').innerHTML = buatTabelKelompok(kelompok.aman);
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    muatDetektor();
    document.getElementById('btnCekBusuk').addEventListener('click', muatDetektor);
});
</script>
@endpush

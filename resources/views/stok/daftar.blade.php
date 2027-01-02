@extends('layouts.patani')

@section('title', 'Daftar Stok Hasil Panen - Patani')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <a href="{{ route('stok.index') }}" class="text-decoration-none small">&larr; Kembali ke Stok Barang</a>
        <h1 class="h3 judul-patani mb-0 mt-1">Daftar Stok Hasil Panen</h1>
    </div>
    @if(auth()->user()->adalahPetugas())
        <a href="{{ route('stok.masuk') }}" class="btn btn-pistachio">
            <i class="bi bi-plus-circle me-1"></i>Tambah Lot Masuk
        </a>
    @endif
</div>

<div class="kartu-patani p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Cari Kode Lot / Komoditas</label>
            <input type="text" id="filterCari" class="form-control" placeholder="Contoh: LOT-P04 atau Cabai">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Kategori</label>
            <select id="filterKategori" class="form-select">
                <option value="">Semua</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Gudang</label>
            <select id="filterGudang" class="form-select">
                <option value="">Semua</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select id="filterStatus" class="form-select">
                <option value="">Semua</option>
                <option value="Aman">Aman</option>
                <option value="Mendekati Busuk">Mendekati Busuk</option>
                <option value="Kedaluwarsa/Busuk">Kedaluwarsa/Busuk</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="button" id="btnTerapkanFilter" class="btn btn-patani-utama">
                <i class="bi bi-funnel me-1"></i>Filter
            </button>
        </div>
    </div>
</div>

<div class="kartu-patani p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle table-patani mb-0">
            <thead>
                <tr>
                    <th>Kode Lot</th>
                    <th>Komoditas</th>
                    <th>Kategori</th>
                    <th>Gudang</th>
                    <th>Tgl Kedaluwarsa</th>
                    <th class="text-end">Sisa Hari</th>
                    <th class="text-end">Stok Tersisa</th>
                    <th>Status</th>
                    @if(auth()->user()->adalahPetugas())
                        <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody id="tabelLot">
                <tr><td colspan="9" class="text-center py-4 text-secondary">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->adalahPetugas())
<!-- Modal Edit Lot -->
<div class="modal fade" id="modalEditLot" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEditLot">
                <div class="modal-header" style="background-color: var(--patani-iced-denim); color: #FFFFFF;">
                    <h5 class="modal-title">Edit Data Lot</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="pesanModalEdit"></div>
                    <input type="hidden" id="editLotId">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Lot</label>
                            <input type="text" id="editKodeLot" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Komoditas</label>
                            <select id="editPanganId" class="form-select" required></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gudang</label>
                            <select id="editGudangId" class="form-select" required></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Panen</label>
                            <input type="date" id="editTanggalPanen" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Masuk</label>
                            <input type="date" id="editTanggalMasuk" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Kedaluwarsa</label>
                            <input type="date" id="editTanggalExp" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kondisi Awal</label>
                            <select id="editKondisiAwal" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Perlu Sortir">Perlu Sortir</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Catatan</label>
                            <input type="text" id="editCatatan" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pistachio">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
let daftarLotSaatIni = [];
let modalEditInstance = null;

async function muatMasterFilter() {
    const [resPangan, resGudang] = await Promise.all([
        axios.get('/api/stok/pangans'),
        axios.get('/api/stok/gudangs')
    ]);

    const daftarPangan = resPangan.data.data;
    const daftarGudang = resGudang.data.data;

    // Kategori unik
    const kategoriUnik = [...new Set(daftarPangan.map(p => p.kategori))];
    const selectKategori = document.getElementById('filterKategori');
    kategoriUnik.forEach(kat => {
        selectKategori.insertAdjacentHTML('beforeend', `<option value="${kat}">${kat}</option>`);
    });

    const selectGudang = document.getElementById('filterGudang');
    daftarGudang.forEach(g => {
        selectGudang.insertAdjacentHTML('beforeend', `<option value="${g.id}">${g.nama_gudang}</option>`);
    });

    if (PATANI.adalahPetugas) {
        const editPangan = document.getElementById('editPanganId');
        const editGudang = document.getElementById('editGudangId');
        editPangan.innerHTML = daftarPangan.map(p => `<option value="${p.id}">${p.nama_pangan}</option>`).join('');
        editGudang.innerHTML = daftarGudang.map(g => `<option value="${g.id}">${g.nama_gudang}</option>`).join('');
    }
}

async function muatDaftarLot() {
    const tbody = document.getElementById('tabelLot');
    try {
        const res = await axios.get('/api/stok/lots', {
            params: {
                cari: document.getElementById('filterCari').value,
                kategori: document.getElementById('filterKategori').value,
                gudang_id: document.getElementById('filterGudang').value,
                status: document.getElementById('filterStatus').value,
                batas_peringatan_hari: 7
            }
        });

        daftarLotSaatIni = res.data.data;

        if (!daftarLotSaatIni.length) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-secondary">Tidak ada data lot yang cocok.</td></tr>`;
            return;
        }

        tbody.innerHTML = daftarLotSaatIni.map(lot => `
            <tr>
                <td class="fw-semibold">${lot.kode_lot}</td>
                <td>${lot.nama_pangan}</td>
                <td>${lot.kategori}</td>
                <td>${lot.nama_gudang}</td>
                <td>${lot.tanggal_kedaluwarsa}</td>
                <td class="text-end">${lot.sisa_hari} hari</td>
                <td class="text-end fw-semibold">${PATANI.formatAngka(lot.stok_tersisa)} ${lot.satuan}</td>
                <td>${PATANI.badgeStatus(lot.status_busuk)}</td>
                ${PATANI.adalahPetugas ? `
                    <td class="text-center text-nowrap">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="bukaModalEdit(${lot.id})">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="hapusLot(${lot.id}, '${lot.kode_lot}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>` : ''}
            </tr>
        `).join('');
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

function bukaModalEdit(id) {
    const lot = daftarLotSaatIni.find(item => item.id === id);
    if (!lot) return;

    document.getElementById('editLotId').value = lot.id;
    document.getElementById('editKodeLot').value = lot.kode_lot;
    document.getElementById('editPanganId').value = lot.pangan_id;
    document.getElementById('editGudangId').value = lot.gudang_id;
    document.getElementById('editTanggalPanen').value = lot.tanggal_panen;
    document.getElementById('editTanggalMasuk').value = lot.tanggal_masuk;
    document.getElementById('editTanggalExp').value = lot.tanggal_kedaluwarsa;
    document.getElementById('editKondisiAwal').value = lot.kondisi_awal;
    document.getElementById('editCatatan').value = lot.catatan || '';
    document.getElementById('pesanModalEdit').innerHTML = '';

    modalEditInstance.show();
}

async function hapusLot(id, kodeLot) {
    if (!confirm(`Yakin ingin menghapus lot ${kodeLot}?`)) return;
    try {
        const res = await axios.delete(`/api/stok/lots/${id}`);
        PATANI.tampilkanPesan(res.data.message, 'success');
        muatDaftarLot();
    } catch (err) {
        PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error');
    }
}

document.addEventListener('DOMContentLoaded', async () => {
    const elModal = document.getElementById('modalEditLot');
    if (elModal) modalEditInstance = new bootstrap.Modal(elModal);

    await muatMasterFilter();
    await muatDaftarLot();

    document.getElementById('btnTerapkanFilter').addEventListener('click', muatDaftarLot);
    document.getElementById('filterCari').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') muatDaftarLot();
    });

    const formEdit = document.getElementById('formEditLot');
    if (formEdit) {
        formEdit.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('editLotId').value;
            try {
                const res = await axios.put(`/api/stok/lots/${id}`, {
                    kode_lot: document.getElementById('editKodeLot').value,
                    pangan_id: document.getElementById('editPanganId').value,
                    gudang_id: document.getElementById('editGudangId').value,
                    tanggal_panen: document.getElementById('editTanggalPanen').value,
                    tanggal_masuk: document.getElementById('editTanggalMasuk').value,
                    tanggal_kedaluwarsa: document.getElementById('editTanggalExp').value,
                    kondisi_awal: document.getElementById('editKondisiAwal').value,
                    catatan: document.getElementById('editCatatan').value,
                });
                modalEditInstance.hide();
                PATANI.tampilkanPesan(res.data.message, 'success');
                muatDaftarLot();
            } catch (err) {
                PATANI.tampilkanPesan(PATANI.ambilPesanError(err), 'error', 'pesanModalEdit');
            }
        });
    }
});
</script>
@endpush

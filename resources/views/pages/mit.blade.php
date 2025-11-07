@extends('layout.registrasi')

@section('title', 'Registrasi')

@push('modals')
    @include('components.kelolaregistrasi.modal-tambah-data')
    @include('components.kelolaregistrasi.modal-edit-data')
@endpush

@section('content')
    <!-- Judul -->
    <h3 class="mt-3 mb-4">Registrasi dan Mitigasi</h3>

    <!-- Tombol Tambah -->
    <div class="d-flex mb-4 gap-2">
        <button class="btn btn-primary fw-bold ms-auto" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
            <i class="fa-solid fa-plus"></i> Tambah
        </button>
    </div>

    <!-- Tabel Registrasi -->
    <div class="table-responsive">
        <table class="table table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Unit Kerja</th>
                    <th>Proses/Aktifitas</th>
                    <th>Kategori Risiko</th>
                    <th>Jenis Risiko</th>
                    <th>Isu/Risiko</th>
                    <th>Jenis Isu</th>
                    <th>Akar Permasalahan</th>
                    <th>Dampak</th>
                    <th>IKU Terkait</th>
                    <th>Pihak Terkait</th>
                    <th>Kontrol/Pencegahan</th>
                    <th>Keparahan</th>
                    <th>Frekuensi</th>
                    <th>Probabilitas</th>
                    <th>Status Registrasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Contoh Baris Registrasi -->
                <tr data-bs-toggle="collapse" data-bs-target="#mitigasi1" aria-expanded="false" class="toggle-row">
                    <td class="text-center" style="cursor: pointer;">
                        <span class="toggle-icon fw-bold">+</span>
                    </td>
                    <td>Prodi IF</td>
                    <td>Pelaksanaan Pembelajaran</td>
                    <td>Kepatuhan</td>
                    <td>IT</td>
                    <td>Kurangnya jumlah komputer untuk perkuliahan</td>
                    <td>Internal</td>
                    <td>Penambahan Mahasiswa</td>
                    <td>Kesulitan menjalankan PBM</td>
                    <td>IKU-4</td>
                    <td>Dosen, Mahasiswa, Prodi</td>
                    <td>Mahasiswa menggunakan laptop pribadi</td>
                    <td>2</td>
                    <td>A</td>
                    <td>H</td>
                    <td>Belum Terverifikasi</td>
                    <td>
                        <button class="btn btn-sm btn-primary edit-button" data-bs-toggle="modal" data-bs-target="#editDataModal">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <!-- Baris Mitigasi -->
                <tr class="collapse bg-light" id="mitigasi1">
                    <td colspan="17">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0">Mitigasi</h6>
                                <button class="btn btn-sm btn-primary">+ Tambah Mitigasi</button>
                            </div>

                            <table class="table table-sm table-bordered">
                                <thead class="table-secondary text-center">
                                    <tr>
                                        <th>Triwulan</th>
                                        <th>Isu/Risiko</th>
                                        <th>Rencana Aksi</th>
                                        <th>Tanggal Pelaksanaan</th>
                                        <th>Hasil Tindak Lanjut</th>
                                        <th>Status Pelaksanaan</th>
                                        <th>Hasil Penerapan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>I</td>
                                        <td>Kurangnya komputer</td>
                                        <td>Menambah unit komputer lab</td>
                                        <td>2025-03-10</td>
                                        <td>Selesai</td>
                                        <td>Terlaksana</td>
                                        <td>Risiko menurun</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-secondary">Edit</button>
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Script Toggle +/− -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toggle-row').forEach(row => {
                row.addEventListener('click', function () {
                    const icon = this.querySelector('.toggle-icon');
                    icon.textContent = icon.textContent === '+' ? '−' : '+';
                });
            });
        });
    </script>

    <!-- Script Modal Edit -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-button');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const fields = [
                        'nik', 'nama', 'role', 'unitkerja', 'proses', 'kategori',
                        'jenis_risiko', 'isuresiko', 'jenis', 'akar', 'dampak',
                        'iku', 'pihak', 'kontrol', 'keparahan', 'frekuensi'
                    ];
                    fields.forEach(f => {
                        const val = this.getAttribute(`data-${f}`) || '';
                        const input = document.getElementById(`edit-${f}`);
                        if (input) input.value = val;
                    });

                    const modal = new bootstrap.Modal(document.getElementById('editDataModal'));
                    modal.show();
                });
            });
        });
    </script>
@endsection

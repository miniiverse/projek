<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tabel Registrasi & Mitigasi</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<div class="overflow-x-auto">
    <!-- Tabel Utama -->
    <table class="min-w-full bg-white border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Unit Kerja</th>
                <th class="px-4 py-2">Proses/Aktifitas</th>
                <th class="px-4 py-2">Kategori Risiko</th>
                <th class="px-4 py-2">Jenis Risiko</th>
                <th class="px-4 py-2">Isu/Risiko</th>
                <th class="px-4 py-2">Jenis Isu</th>
                <th class="px-4 py-2">Akar Permasalahan</th>
                <th class="px-4 py-2">Dampak</th>
                <th class="px-4 py-2">IKU Terkait</th>
                <th class="px-4 py-2">Pihak Terkait</th>
                <th class="px-4 py-2">Kontrol / Pencegahan Saat Ini</th>
                <th class="px-4 py-2">Keparahan</th>
                <th class="px-4 py-2">Frekuensi</th>
                <th class="px-4 py-2">Probabilitas Dampak Isu/Risiko</th>
                <th class="px-4 py-2">Status Registrasi</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Baris Utama -->
            <tr class="border-b">
                <td class="px-4 py-2 text-center">
                    <button class="text-blue-600 font-bold toggle-mitigasi">+</button>
                </td>
                <td class="px-4 py-2">Prodi IF</td>
                <td class="px-4 py-2">Pelaksanaan pembelajaran</td>
                <td class="px-4 py-2">Kepatuhan</td>
                <td class="px-4 py-2">IT</td>
                <td class="px-4 py-2">Kurangnya jumlah komputer untuk perkuliahan</td>
                <td class="px-4 py-2">Internal</td>
                <td class="px-4 py-2">Penambahan mahasiswa</td>
                <td class="px-4 py-2">Kesulitan menjalankan PBM</td>
                <td class="px-4 py-2">IKU-4</td>
                <td class="px-4 py-2">Dosen & Mahasiswa Prodi</td>
                <td class="px-4 py-2">Mahasiswa menggunakan laptop pribadi</td>
                <td class="px-4 py-2">2</td>
                <td class="px-4 py-2">A</td>
                <td class="px-4 py-2">H</td>
                <td class="px-4 py-2">Terverifikasi</td>
                <td class="px-4 py-2 flex gap-1">
                    <button class="text-white bg-blue-500 px-2 rounded">✏️</button>
                    <button class="text-white bg-red-500 px-2 rounded">🗑️</button>
                </td>
            </tr>
            <!-- Baris Mitigasi (hidden by default) -->
            <tr class="mitigasi hidden bg-gray-50">
                <td colspan="17" class="p-0">
                    <div class="p-4">
                        <button class="add-mitigasi bg-blue-600 text-white px-3 py-1 rounded mb-2">+ Mitigasi</button>
                        <table class="min-w-full border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-2 py-1">Triwulan</th>
                                    <th class="px-2 py-1">Isu/Risiko</th>
                                    <th class="px-2 py-1">Rencana Aksi</th>
                                    <th class="px-2 py-1">Tanggal Pelaksanaan Rencana Aksi</th>
                                    <th class="px-2 py-1">Hasil Tindak Lanjut</th>
                                    <th class="px-2 py-1">Tanggal Evaluasi</th>
                                    <th class="px-2 py-1">Status Pelaksanaan Rencana Aksi</th>
                                    <th class="px-2 py-1">Hasil Penerapan Manajemen Risiko</th>
                                    <th class="px-2 py-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Contoh baris mitigasi awal -->
                                <tr>
                                    <td class="px-2 py-1">1</td>
                                    <td class="px-2 py-1">Kurangnya jumlah komputer</td>
                                    <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full" placeholder="Rencana Aksi"></td>
                                    <td class="px-2 py-1"><input type="date" class="border px-1 py-0.5 w-full"></td>
                                    <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full"></td>
                                    <td class="px-2 py-1"><input type="date" class="border px-1 py-0.5 w-full"></td>
                                    <td class="px-2 py-1">
                                        <select class="border px-1 py-0.5 w-full">
                                            <option>Ongoing</option>
                                            <option>Selesai</option>
                                        </select>
                                    </td>
                                    <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full"></td>
                                    <td class="px-2 py-1">
                                        <button class="text-white bg-red-500 px-2 rounded remove-mitigasi">Hapus</button>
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

<script>
document.querySelectorAll('.toggle-mitigasi').forEach(btn => {
    btn.addEventListener('click', function() {
        const mitigasiRow = btn.closest('tr').nextElementSibling;
        mitigasiRow.classList.toggle('hidden');
        btn.textContent = mitigasiRow.classList.contains('hidden') ? '+' : '-';
    });
});

document.querySelectorAll('.add-mitigasi').forEach(btn => {
    btn.addEventListener('click', function() {
        const tbody = btn.nextElementSibling.querySelector('tbody');
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="px-2 py-1">${tbody.children.length + 1}</td>
            <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full" placeholder="Isu/Risiko"></td>
            <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full" placeholder="Rencana Aksi"></td>
            <td class="px-2 py-1"><input type="date" class="border px-1 py-0.5 w-full"></td>
            <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full"></td>
            <td class="px-2 py-1"><input type="date" class="border px-1 py-0.5 w-full"></td>
            <td class="px-2 py-1">
                <select class="border px-1 py-0.5 w-full">
                    <option>Ongoing</option>
                    <option>Selesai</option>
                </select>
            </td>
            <td class="px-2 py-1"><input type="text" class="border px-1 py-0.5 w-full"></td>
            <td class="px-2 py-1"><button class="text-white bg-red-500 px-2 rounded remove-mitigasi">Hapus</button></td>
        `;
        tbody.appendChild(newRow);

        newRow.querySelector('.remove-mitigasi').addEventListener('click', function(){
            newRow.remove();
        });
    });
});

// Hapus mitigasi awal
document.querySelectorAll('.remove-mitigasi').forEach(btn => {
    btn.addEventListener('click', function() {
        btn.closest('tr').remove();
    });
});
</script>

</body>
</html>
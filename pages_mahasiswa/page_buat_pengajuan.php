<div class="grid grid-cols-1 gap-8">
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Input Detail Skripsi</h2>
        <form id="form-skripsi">
            <div class="space-y-4">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700">Judul Skripsi</label>
                    <input type="text" id="judul" name="judul" class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring-[#114224] focus:border-[#114224]" required>
                </div>
                <div>
                    <label for="abstrak" class="block text-sm font-medium text-gray-700">Abstrak / Kata Kunci</label>
                    <textarea id="abstrak" name="abstrak" rows="5" class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring-[#114224] focus:border-[#114224]" required></textarea>
                </div>
                <div>
                    <button type="submit" id="btn-rekomendasi" class="w-full px-4 py-3 font-semibold text-white bg-[#114224] rounded-md hover:bg-[#0d321b]">
                        Dapatkan Rekomendasi Dosen
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-lg hidden" id="hasil-rekomendasi">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Hasil Rekomendasi & Pemilihan Dosen Pembimbing</h2>
        <p class="text-sm text-gray-600 mb-4">Silakan pilih **minimal dan maksimal 2 (dua)** calon dosen pembimbing dari daftar di bawah ini.</p>
        
        <form action="simpan_pilihan_dospem.php" method="POST" id="form-pilihan-dospem">
            <input type="hidden" name="skripsi_id" id="skripsi_id_hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Pilih</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Ranking</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Nama Dosen</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Skor Kecocokan</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-rekomendasi" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>
            <div class="mt-6">
                <button type="submit" id="btn-pilih-dospem" class="w-full px-4 py-3 font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>
                    Kirim Pilihan Dosen Pembimbing
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const formSkripsi = document.getElementById('form-skripsi');
    const hasilDiv = document.getElementById('hasil-rekomendasi');
    const tbody = document.getElementById('tabel-rekomendasi');
    const btnPilihDospem = document.getElementById('btn-pilih-dospem');
    const skripsiIdHidden = document.getElementById('skripsi_id_hidden');
    const btnRekomendasi = document.getElementById('btn-rekomendasi');

    formSkripsi.addEventListener("submit", function(e) {
        e.preventDefault();
        btnRekomendasi.textContent = 'Memproses...';
        btnRekomendasi.disabled = true;

        fetch("rekomendasi.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                mahasiswa_id: <?= $mahasiswa_id ?>,
                judul: document.getElementById("judul").value.trim(),
                abstrak: document.getElementById("abstrak").value.trim()
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.recommendations || data.recommendations.length === 0) {
                alert("Rekomendasi tidak ditemukan.");
                return;
            }

            skripsiIdHidden.value = data.skripsi_id;
            tbody.innerHTML = "";
            data.recommendations.forEach((dosen, i) => {
                const highlightClass = (i === 0) ? 'bg-green-50' : '';
                tbody.innerHTML += `
                    <tr class="${highlightClass}">
                        <td class="py-4 px-4 text-center"><input type="checkbox" name="dosen_pilihan[]" value="${dosen.dosen_id}" class="dosen-checkbox h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"></td>
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">${i + 1}</td>
                        <td class="py-4 px-6 text-sm text-gray-800">${dosen.nama_dosen}</td>
                        <td class="py-4 px-6 text-sm text-gray-600 font-semibold">${dosen.skor.toFixed(2)}</td>
                    </tr>
                `;
            });
            hasilDiv.classList.remove('hidden');
            btnRekomendasi.textContent = 'Dapatkan Rekomendasi Dosen';
            btnRekomendasi.disabled = false;
        })
        .catch(err => {
            console.error(err);
            alert("Terjadi kesalahan.");
            btnRekomendasi.textContent = 'Dapatkan Rekomendasi Dosen';
            btnRekomendasi.disabled = false;
        });
    });

    // Event listener untuk validasi checkbox
    tbody.addEventListener('change', function(e) {
        if (e.target.classList.contains('dosen-checkbox')) {
            const checkedBoxes = document.querySelectorAll('.dosen-checkbox:checked');
            if (checkedBoxes.length === 2) {
                btnPilihDospem.disabled = false;
            } else {
                btnPilihDospem.disabled = true;
            }
        }
    });
});
</script>
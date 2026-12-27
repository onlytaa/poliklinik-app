<x-layouts.app title="Periksa Pasien">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('periksa-pasien.index') }}"
           class="inline-flex items-center justify-center w-9 h-9
                  rounded-lg bg-slate-100 text-slate-500
                  hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>

        <h2 class="text-2xl font-bold text-slate-800">
            Periksa Pasien
        </h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
        <div class="card-body p-8">

            <form action="{{ route('periksa-pasien.store') }}" method="POST">
                @csrf

                <input type="hidden" name="id_daftar_poli" value="{{ $id }}">

                {{-- Pilih Obat --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Pilih Obat
                            <span class="text-red-500">*</span>
                        </span>
                    </label>

                    <select id="select-obat"
                            class="select select-bordered w-full rounded-lg border-2 px-4">

                        <option value="">-- Pilih Obat --</option>

                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}"
                                    data-nama="{{ $obat->nama_obat }}"
                                    data-kemasan="{{ $obat->kemasan }}"
                                    data-harga="{{ $obat->harga }}">

                                {{ $obat->nama_obat }} -
                                Rp {{ number_format($obat->harga, 0, ',', '.') }}

                            </option>
                        @endforeach

                    </select>

                    @error('obat_json')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Obat Terpilih --}}
                <div class="form-control mb-5">

                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Obat Terpilih
                        </span>
                    </label>

                    <ul id="obat-terpilih"
                        class="flex flex-col gap-2 mb-2 min-h-[48px]">
                    </ul>

                    <input type="hidden"
                           name="obat_json"
                           id="obat_json"
                           value="[]">

                </div>

                {{-- Rincian Biaya --}}
                <div class="bg-slate-50 border border-slate-200
                            rounded-xl p-5 mb-6">

                    <h3 class="text-sm font-bold text-slate-800 mb-4">
                        Rincian Biaya
                    </h3>

                    {{-- Total Obat --}}
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm text-slate-600">
                            Total Biaya Obat
                        </span>

                        <span id="total-obat"
                              class="font-semibold text-slate-700">
                            Rp 0
                        </span>
                    </div>

                    {{-- Biaya Pelayanan --}}
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-slate-600">
                            Biaya Pelayanan
                        </span>

                        <span class="font-semibold text-slate-700">
                            Rp 150.000
                        </span>
                    </div>

                    {{-- Total Pemeriksaan --}}
                    <div class="border-t border-slate-300 pt-4
                                flex justify-between items-center gap-4">

                        <span class="font-bold text-slate-800">
                            Total Biaya Pemeriksaan
                        </span>

                        <span id="total-harga"
                              class="text-xl font-bold text-[#2d4499]">
                            Rp 150.000
                        </span>

                    </div>

                </div>

                {{-- Catatan --}}
                <div class="form-control mb-8">

                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Catatan
                            <span class="text-slate-400 font-normal">
                                (Opsional)
                            </span>
                        </span>
                    </label>

                    <textarea name="catatan"
                              id="catatan"
                              rows="4"
                              placeholder="Masukkan catatan..."
                              class="textarea textarea-bordered w-full
                                     border-2 px-4 py-2 rounded-lg
                                     resize-none">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Buttons --}}
                <div class="flex gap-3">

                    <button type="submit"
                            class="btn bg-[#2d4499] hover:bg-[#1e2d6b]
                                   text-white border-none rounded-lg px-6">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>

                    <a href="{{ route('periksa-pasien.index') }}"
                       class="btn btn-ghost bg-slate-100
                              hover:bg-slate-200 text-slate-500
                              rounded-lg px-6">
                        Batal
                    </a>

                </div>

            </form>
        </div>
    </div>

    <script>
        const selectObat = document.getElementById('select-obat');
        const listObat = document.getElementById('obat-terpilih');
        const inputObatJson = document.getElementById('obat_json');
        const totalObatEl = document.getElementById('total-obat');
        const totalHargaEl = document.getElementById('total-harga');

        const biayaPelayanan = 150000;

        let daftarObat = [];

        // Format Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        // Memilih obat
        selectObat.addEventListener('change', () => {

            const selectedOption =
                selectObat.options[selectObat.selectedIndex];

            const id = selectedOption.value;

            if (!id) return;

            const nama = selectedOption.dataset.nama;
            const kemasan = selectedOption.dataset.kemasan;
            const harga = Number(selectedOption.dataset.harga);

            const obatSudahAda = daftarObat.find(o => o.id === id);

            if (obatSudahAda) {

                obatSudahAda.jumlah += 1;

            } else {

                daftarObat.push({
                    id,
                    nama,
                    kemasan,
                    harga,
                    jumlah: 1
                });

            }

            renderObat();

            selectObat.selectedIndex = 0;
        });

        // Menambah jumlah obat
        function tambahJumlah(index) {

            daftarObat[index].jumlah += 1;

            renderObat();
        }

        // Mengurangi jumlah obat
        function kurangJumlah(index) {

            if (daftarObat[index].jumlah > 1) {

                daftarObat[index].jumlah -= 1;

                renderObat();
            }
        }

        // Menghapus obat
        function hapusObat(index) {

            daftarObat.splice(index, 1);

            renderObat();
        }

        // Menampilkan daftar obat dan menghitung biaya
        function renderObat() {

            listObat.innerHTML = '';

            let total = 0;

            if (daftarObat.length === 0) {

                const empty = document.createElement('li');

                empty.className =
                    'text-sm text-slate-400 text-center py-3';

                empty.textContent = 'Belum ada obat yang dipilih.';

                listObat.appendChild(empty);
            }

            daftarObat.forEach((obat, index) => {

                const subtotal = obat.harga * obat.jumlah;

                total += subtotal;

                const item = document.createElement('li');

                item.className =
                    'bg-slate-50 border border-slate-200 rounded-lg p-4';

                item.innerHTML = `
                    <div class="flex flex-wrap items-center
                                justify-between gap-3">

                        <div>
                            <p class="nama-obat font-semibold
                                      text-sm text-slate-800">
                            </p>

                            <p class="harga-obat text-xs
                                      text-slate-500 mt-1">
                            </p>
                        </div>

                        <div class="flex items-center gap-2">

                            <button type="button"
                                    onclick="kurangJumlah(${index})"
                                    ${obat.jumlah <= 1 ? 'disabled' : ''}
                                    class="btn btn-sm bg-white
                                           border border-slate-300
                                           rounded-lg">
                                <i class="fas fa-minus"></i>
                            </button>

                            <span class="font-semibold text-sm
                                         text-slate-700 px-2">
                                ×${obat.jumlah}
                            </span>

                            <button type="button"
                                    onclick="tambahJumlah(${index})"
                                    class="btn btn-sm bg-white
                                           border border-slate-300
                                           rounded-lg">
                                <i class="fas fa-plus"></i>
                            </button>

                            <button type="button"
                                    onclick="hapusObat(${index})"
                                    class="btn btn-sm bg-red-500
                                           hover:bg-red-600
                                           text-white border-none
                                           rounded-lg">
                                <i class="fas fa-trash"></i>
                            </button>

                        </div>

                    </div>

                    <div class="flex justify-between items-center
                                border-t border-slate-200 mt-3 pt-3">

                        <span class="text-xs text-slate-500">
                            Subtotal
                        </span>

                        <span class="text-sm font-bold text-slate-800">
                            ${formatRupiah(subtotal)}
                        </span>

                    </div>
                `;

                item.querySelector('.nama-obat').textContent =
                    obat.nama;

                item.querySelector('.harga-obat').textContent =
                    formatRupiah(obat.harga) +
                    (obat.kemasan ? ' / ' + obat.kemasan : '');

                listObat.appendChild(item);

            });

            // Menampilkan rincian biaya
            totalObatEl.textContent = formatRupiah(total);

            totalHargaEl.textContent =
                formatRupiah(total + biayaPelayanan);

            // Mengirim ID dan jumlah obat ke controller
            inputObatJson.value = JSON.stringify(
                daftarObat.map(obat => ({
                    id_obat: obat.id,
                    jumlah: obat.jumlah
                }))
            );
        }

        // Tampilan awal
        renderObat();

    </script>

</x-layouts.app>
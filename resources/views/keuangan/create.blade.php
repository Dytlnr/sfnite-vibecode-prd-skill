@extends('layouts.app')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">
    <header class="rounded-2xl bg-gradient-to-r from-slate-950 via-rose-950 to-red-700 px-6 py-7 text-white shadow-lg sm:px-8">
        <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-rose-100">Arus Dana Keluar</span>
        <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Catat pengeluaran</h1>
        <p class="mt-2 text-sm text-rose-100">Untuk biaya operasional yang tidak berasal dari pembelian stok.</p>
    </header>

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">Periksa kembali isian berikut: {{ $errors->first() }}</div>
    @endif

    <form action="{{ route('keuangan.store') }}" method="POST" enctype="multipart/form-data" class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        @csrf
        <div class="space-y-5 p-6">
            <div>
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keperluan pengeluaran <span class="text-rose-500">*</span></label>
                <input id="keterangan" name="keterangan" value="{{ old('keterangan') }}" required maxlength="255" placeholder="Contoh: listrik, ongkos kirim, perlengkapan kerja" class="mt-2 block w-full rounded-xl border-gray-300 py-3 focus:border-rose-500 focus:ring-rose-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
            </div>
            <div>
                <label for="catatan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Catatan tambahan <span class="font-normal text-gray-400">(opsional)</span></label>
                <textarea id="catatan" name="catatan" rows="3" maxlength="1000" placeholder="Contoh: dibayar tunai untuk tagihan bulan ini" class="mt-2 block w-full rounded-xl border-gray-300 focus:border-rose-500 focus:ring-rose-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('catatan') }}</textarea>
                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="jumlah" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jumlah (Rupiah) <span class="text-rose-500">*</span></label>
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-gray-400">Rp</span>
                        <input type="hidden" id="jumlah" name="jumlah" value="{{ old('jumlah') }}">
                        <input type="text" id="jumlah_tampilan" inputmode="numeric" autocomplete="off" value="{{ old('jumlah') ? number_format((int) old('jumlah'), 0, ',', '.') : '' }}" required placeholder="Contoh: 1.000.000" aria-describedby="jumlah-petunjuk" class="block w-full rounded-xl border-gray-300 py-3 pl-11 pr-4 focus:border-rose-500 focus:ring-rose-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </div>
                    <p id="jumlah-petunjuk" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Gunakan titik sebagai pemisah ribuan, contoh 1.000.000.</p>
                    <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                </div>
                <div>
                    <label for="tanggal" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 focus:border-rose-500 focus:ring-rose-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Bukti pengeluaran <span class="font-normal text-gray-400">(opsional)</span></label>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Lampirkan foto nota atau file PDF, maksimal 5 MB.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <label for="bukti" class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-rose-300 hover:bg-rose-50 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16V4m0 0L7 9m5-5 5 5M5 14v5h14v-5"/></svg>Pilih foto / PDF
                    </label>
                    <input id="bukti" name="bukti" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" class="sr-only">
                    <button type="button" id="ambil-foto" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-rose-300 hover:bg-rose-50 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h3l2-2h6l2 2h3v12H4z"/><circle cx="12" cy="13" r="3"/></svg>Ambil foto
                    </button>
                    <input id="bukti_camera" name="bukti_camera" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                </div>
                <div id="bukti-preview-wrap" class="mt-3 hidden items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900/50">
                    <img id="bukti-preview" alt="Pratinjau bukti pengeluaran" class="hidden h-16 w-16 rounded-lg border border-gray-200 object-cover dark:border-gray-700">
                    <span id="bukti-file-icon" class="hidden h-10 w-10 items-center justify-center rounded-lg bg-rose-50 text-xs font-bold text-rose-700 dark:bg-rose-900/30 dark:text-rose-300">PDF</span>
                    <div class="min-w-0 flex-1"><p id="bukti-file-name" class="truncate text-sm font-semibold text-gray-700 dark:text-gray-200"></p><p class="text-xs text-gray-500 dark:text-gray-400">Bukti siap dilampirkan</p></div>
                    <button type="button" id="hapus-bukti" class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30">Hapus</button>
                </div>
                <x-input-error :messages="$errors->get('bukti')" class="mt-2" />
                <x-input-error :messages="$errors->get('bukti_camera')" class="mt-2" />
            </div>
            <p class="rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">Pembelian barang untuk menambah stok dicatat lewat <strong>Data Barang → Barang Masuk</strong>. Nilai pembeliannya akan masuk ke pengeluaran secara otomatis.</p>
        </div>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4 sm:flex-row dark:border-gray-700 dark:bg-gray-900/30">
            <a href="{{ route('keuangan.index') }}" class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">Batal</a>
            <button type="submit" class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-700">Simpan Pengeluaran</button>
        </div>
    </form>
</div>
<div id="kamera-modal" class="fixed inset-0 z-[1200] hidden items-center justify-center bg-slate-950/75 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="kamera-title">
    <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-700">
            <div><h2 id="kamera-title" class="font-bold text-gray-900 dark:text-white">Ambil foto bukti</h2><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Izinkan akses kamera jika diminta browser.</p></div>
            <button type="button" id="tutup-kamera" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" aria-label="Tutup kamera"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="p-5">
            <div class="overflow-hidden rounded-xl bg-gray-950">
                <video id="kamera-video" autoplay playsinline muted class="max-h-[60vh] min-h-52 w-full object-contain"></video>
            </div>
            <p id="kamera-error" class="mt-3 hidden rounded-lg bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-900/30 dark:text-rose-300"></p>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" id="batal-kamera" class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Batal</button>
                <button type="button" id="jepret-foto" class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50" disabled><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>Ambil foto</button>
            </div>
        </div>
    </div>
</div>
<script>
    (() => {
        const upload = document.getElementById('bukti');
        const camera = document.getElementById('bukti_camera');
        const cameraButton = document.getElementById('ambil-foto');
        const cameraModal = document.getElementById('kamera-modal');
        const cameraVideo = document.getElementById('kamera-video');
        const cameraError = document.getElementById('kamera-error');
        const captureButton = document.getElementById('jepret-foto');
        const closeCameraButtons = [document.getElementById('tutup-kamera'), document.getElementById('batal-kamera')];
        const wrap = document.getElementById('bukti-preview-wrap');
        const preview = document.getElementById('bukti-preview');
        const pdfIcon = document.getElementById('bukti-file-icon');
        const fileName = document.getElementById('bukti-file-name');
        const clearButton = document.getElementById('hapus-bukti');
        const jumlahDisplay = document.getElementById('jumlah_tampilan');
        const jumlahRaw = document.getElementById('jumlah');
        let previewUrl = null;

        function formatJumlah(value) {
            const digits = value.replace(/\D/g, '');
            jumlahRaw.value = digits;
            return digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
        }

        jumlahDisplay.addEventListener('input', () => {
            const caret = jumlahDisplay.selectionStart ?? jumlahDisplay.value.length;
            const digitsBeforeCaret = jumlahDisplay.value.slice(0, caret).replace(/\D/g, '').length;
            jumlahDisplay.value = formatJumlah(jumlahDisplay.value);
            let position = 0;
            let digitsCount = 0;
            while (position < jumlahDisplay.value.length && digitsCount < digitsBeforeCaret) {
                if (/\d/.test(jumlahDisplay.value[position])) digitsCount++;
                position++;
            }
            jumlahDisplay.setSelectionRange(position, position);
            jumlahDisplay.setCustomValidity(Number(jumlahRaw.value) > 0 ? '' : 'Masukkan nominal pengeluaran lebih dari Rp0.');
        });

        jumlahDisplay.addEventListener('invalid', () => {
            jumlahDisplay.setCustomValidity(jumlahRaw.value && Number(jumlahRaw.value) > 0 ? '' : 'Masukkan nominal pengeluaran lebih dari Rp0.');
        });
        let cameraStream = null;

        function showFile(file, source) {
            if (!file) return;
            const otherInput = source === upload ? camera : upload;
            otherInput.value = '';
            wrap.classList.remove('hidden');
            wrap.classList.add('flex');
            fileName.textContent = file.name;
            preview.classList.add('hidden');
            pdfIcon.classList.add('hidden');
            pdfIcon.classList.remove('flex');
            if (file.type.startsWith('image/')) {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.classList.remove('hidden');
            } else {
                pdfIcon.classList.remove('hidden');
                pdfIcon.classList.add('flex');
            }
        }

        upload.addEventListener('change', () => showFile(upload.files[0], upload));
        camera.addEventListener('change', () => showFile(camera.files[0], camera));

        function stopCamera() {
            cameraStream?.getTracks().forEach(track => track.stop());
            cameraStream = null;
            cameraVideo.srcObject = null;
            captureButton.disabled = true;
            cameraModal.classList.add('hidden');
            cameraModal.classList.remove('flex');
        }

        cameraButton.addEventListener('click', async () => {
            cameraError.textContent = '';
            cameraError.classList.add('hidden');
            if (!navigator.mediaDevices?.getUserMedia) {
                cameraModal.classList.remove('hidden');
                cameraModal.classList.add('flex');
                cameraError.textContent = 'Akses kamera tidak tersedia. Buka website melalui localhost atau HTTPS, atau gunakan tombol Pilih foto / PDF.';
                cameraError.classList.remove('hidden');
                return;
            }

            cameraModal.classList.remove('hidden');
            cameraModal.classList.add('flex');
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
                cameraVideo.srcObject = cameraStream;
                await cameraVideo.play();
                captureButton.disabled = false;
            } catch (error) {
                cameraStream?.getTracks().forEach(track => track.stop());
                cameraStream = null;
                cameraVideo.srcObject = null;
                const message = error.name === 'NotAllowedError'
                    ? 'Izin kamera ditolak. Izinkan akses kamera dari pengaturan browser, lalu coba lagi.'
                    : error.name === 'NotFoundError'
                        ? 'Kamera tidak ditemukan pada perangkat ini. Gunakan tombol Pilih foto / PDF.'
                        : 'Kamera tidak dapat dibuka. Periksa izin kamera atau gunakan tombol Pilih foto / PDF.';
                cameraError.textContent = message;
                cameraError.classList.remove('hidden');
                captureButton.disabled = true;
            }
        });

        captureButton.addEventListener('click', () => {
            if (!cameraVideo.videoWidth || !cameraVideo.videoHeight) return;
            const maxDimension = 1800;
            const scale = Math.min(1, maxDimension / Math.max(cameraVideo.videoWidth, cameraVideo.videoHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(cameraVideo.videoWidth * scale);
            canvas.height = Math.round(cameraVideo.videoHeight * scale);
            canvas.getContext('2d').drawImage(cameraVideo, 0, 0, canvas.width, canvas.height);
            canvas.toBlob(blob => {
                if (!blob) {
                    cameraError.textContent = 'Foto gagal diproses. Silakan coba lagi.';
                    cameraError.classList.remove('hidden');
                    return;
                }
                const file = new File([blob], `bukti-pengeluaran-${Date.now()}.jpg`, { type: 'image/jpeg' });
                const transfer = new DataTransfer();
                transfer.items.add(file);
                camera.files = transfer.files;
                showFile(file, camera);
                stopCamera();
            }, 'image/jpeg', 0.88);
        });

        closeCameraButtons.forEach(button => button.addEventListener('click', stopCamera));
        cameraModal.addEventListener('click', event => {
            if (event.target === cameraModal) stopCamera();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !cameraModal.classList.contains('hidden')) stopCamera();
        });

        clearButton.addEventListener('click', () => {
            upload.value = '';
            camera.value = '';
            wrap.classList.add('hidden');
            wrap.classList.remove('flex');
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        });
    })();
</script>
@endsection

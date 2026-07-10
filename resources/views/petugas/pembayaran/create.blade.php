@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Catat Pembayaran Baru</h4>
    <a href="{{ route('petugas.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="card-body">
                <form method="POST" action="{{ route('petugas.pembayaran.store') }}" enctype="multipart/form-data" id="formPembayaran">
                    @csrf

                    <div class="mb-3">
                        <label for="pedagang_id" class="form-label">Pedagang <span class="text-danger">*</span></label>
                        <select name="pedagang_id" id="pedagang_id" class="form-select" required>
                            <option value="">-- Pilih Pedagang --</option>
                            @foreach ($merchants as $m)
                                <option value="{{ $m->id }}">{{ $m->nama_usaha }} ({{ $m->user->nama_lengkap ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slot</label>
                        <input type="text" id="slot_display" class="form-control" readonly placeholder="Otomatis terisi setelah memilih pedagang">
                        <input type="hidden" name="slot_id" id="slot_id">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="periode_tipe" class="form-label">Tipe Periode <span class="text-danger">*</span></label>
                            <select name="periode_tipe" id="periode_tipe" class="form-select" required>
                                <option value="harian">Harian</option>
                                <option value="mingguan">Mingguan</option>
                                <option value="bulanan">Bulanan</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="periode_mulai" class="form-label">Periode Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="periode_mulai" id="periode_mulai" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="periode_selesai" class="form-label">Periode Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="periode_selesai" id="periode_selesai" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_bayar" class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" required min="0" step="1000" placeholder="Otomatis dari harga slot">
                            <div class="form-text" id="harga_info"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="metode_bayar" class="form-label">Metode Bayar <span class="text-danger">*</span></label>
                            <select name="metode_bayar" id="metode_bayar" class="form-select" required>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="bukti_bayar" id="bukti_bayar" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Opsional. Format: JPG, PNG, WebP. Maks: 2MB.</div>
                        <img id="bukti_preview" src="" class="mt-2 rounded d-none" style="max-height:150px;">
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Catatan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Simpan Pembayaran</button>
                        <a href="{{ route('petugas.pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi</h6></div>
            <div class="card-body">
                <ul class="small text-muted mb-0">
                    <li class="mb-2">Pilih pedagang untuk otomatis mengisi slot dan harga.</li>
                    <li class="mb-2">Jumlah bayar akan terisi otomatis berdasarkan tipe periode.</li>
                    <li class="mb-2">Anda bisa mengganti jumlah bayar secara manual jika diperlukan.</li>
                    <li class="mb-2">Pembayaran akan tersimpan dengan status <strong>pending</strong> sampai diverifikasi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function() {
    function init() {
        var merchantData = @json($merchant_data);
        var pedagangSelect = document.getElementById('pedagang_id');
        var slotDisplay = document.getElementById('slot_display');
        var slotId = document.getElementById('slot_id');
        var periodeTipe = document.getElementById('periode_tipe');
        var jumlahBayar = document.getElementById('jumlah_bayar');
        var hargaInfo = document.getElementById('harga_info');
        var periodeMulai = document.getElementById('periode_mulai');
        var periodeSelesai = document.getElementById('periode_selesai');

        if (!pedagangSelect) return;

        function updateSlotAndPrice() {
            var pid = pedagangSelect.value;
            if (pid && merchantData[pid]) {
                var d = merchantData[pid];
                slotDisplay.value = d.kode_slot;
                slotId.value = d.slot_id;

                var tipe = periodeTipe.value;
                var price = 0;
                if (tipe === 'harian') {
                    price = d.harga_harian;
                    hargaInfo.textContent = 'Harga harian: Rp ' + price.toLocaleString('id-ID');
                } else if (tipe === 'mingguan') {
                    price = d.harga_mingguan || d.harga_harian * 7;
                    hargaInfo.textContent = 'Harga mingguan: Rp ' + price.toLocaleString('id-ID');
                } else if (tipe === 'bulanan') {
                    price = d.harga_bulanan || d.harga_harian * 30;
                    hargaInfo.textContent = 'Harga bulanan: Rp ' + price.toLocaleString('id-ID');
                }
                jumlahBayar.value = price;
            } else {
                slotDisplay.value = '';
                slotId.value = '';
                jumlahBayar.value = '';
                hargaInfo.textContent = '';
            }
        }

        function updatePeriodeSelesai() {
            var tipe = periodeTipe.value;
            var mulai = periodeMulai.value;
            if (!mulai) return;
            var d = new Date(mulai);
            if (tipe === 'harian') {
                periodeSelesai.value = mulai;
            } else if (tipe === 'mingguan') {
                d.setDate(d.getDate() + 6);
                periodeSelesai.value = d.toISOString().split('T')[0];
            } else if (tipe === 'bulanan') {
                d.setMonth(d.getMonth() + 1);
                d.setDate(d.getDate() - 1);
                periodeSelesai.value = d.toISOString().split('T')[0];
            }
        }

        pedagangSelect.addEventListener('change', updateSlotAndPrice);
        periodeTipe.addEventListener('change', function() {
            updateSlotAndPrice();
            updatePeriodeSelesai();
        });
        periodeMulai.addEventListener('change', function() {
            updatePeriodeSelesai();
            updateSlotAndPrice();
        });

        // Image preview
        var buktiInput = document.getElementById('bukti_bayar');
        var buktiPreview = document.getElementById('bukti_preview');
        if (buktiInput && buktiPreview) {
            buktiInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        buktiPreview.src = e.target.result;
                        buktiPreview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    buktiPreview.classList.add('d-none');
                }
            });
        }

        // Initialize immediately
        updateSlotAndPrice();
        updatePeriodeSelesai();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
@endsection

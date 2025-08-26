<?php include APPPATH . 'views/bagan/header.php'; ?>

<div class="row">




    <!-- ✅ 60% KANAN: DAFTAR TUGAS -->
    <div class="col-md-8 mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h1 class="mb-0 mt-4 pt-4">Data RPL (Recognition Pengalaman Lampau)</h1>
            </div>
            <div class="card-body">
                <?php if (!empty($tugas)): ?>
                <?php 
                        $titles = [
                            1 => "Pelaksanaan Tugas Mengajar",
                            2 => "Perangkat Pembelajaran",
                            3 => "Peningkatan Kompetensi Bidang Studi",
                            4 => "Kegiatan Administrasi Kelas di Sekolah",
                            5 => "Peningkatan Keterampilan Guru dalam Karya Inovasi Pembelajaran"
                        ];

                        $current_step = 0;
                        $count = 0; // Hitung jumlah tugas untuk membuat grid
                        ?>

                <div class="row">
                    <?php foreach ($tugas as $t): ?>
                    <?php 
                            if ($current_step != $t->step): 
                                $current_step = $t->step;
                                $count = 0; // Reset hitungan setiap step baru
                            ?>
                    <div class="col-12 mt-3">
                        <h5 class="text-primary">
                            Step <?= $t->step; ?>:
                            <?= isset($titles[$t->step]) ? $titles[$t->step] : "Step " . $t->step; ?>
                        </h5>
                    </div>
                    <?php endif; ?>

                    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <p class="text-muted mb-2">
                                    <strong><?= $t->tahun_ajar; ?></strong> <br>
                                    Semester: <?= $t->semester?>
                                </p>
                                <a href="<?= $t->link; ?>" class="btn btn-primary btn-sm" target="_blank">
                                    <i class="fas fa-eye"></i> Lihat File
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php 
                            $count++;
                            if ($count % 4 == 0): ?>
                </div>
                <div class="row">
                    <!-- Pindah ke baris baru setiap 4 tugas -->
                    <?php endif; ?>

                    <?php endforeach; ?>
                </div> <!-- Tutup row terakhir -->

                <?php else: ?>
                <div class="alert alert-warning text-center">
                    Belum ada tugas yang diunggah.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <!-- ✅ 40% KIRI: PROFIL USER -->
<div class="col-md-4">
    <div class="card sticky-top shadow-sm mt-4">
        <div class="card-header">
            <h2 class="mt-8">Penilaian Mahasiswa: <?= $mahasiswa->nama; ?></h2>
        </div>

        <div class="card-body">
            <form method="post" action="<?= base_url('mahasiswa/simpan_nilai'); ?>">
                <input type="hidden" name="nik" value="<?= $mahasiswa->nik; ?>">

                <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="mb-3">
                    <label><?= $i; ?>. <?= $titles[$i] ?></label>
                    <div class="input-group">
                        <!-- Input Nilai -->
                        <input type="number" name="nilai_step<?= $i; ?>" id="nilai_step<?= $i; ?>"
                            class="form-control nilai-input" min="0" max="100" value="<?= $mahasiswa->{'nilai_step'.$i}; ?>" required>

                        <!-- Textbox Grade -->
                        <input type="text" id="grade_step<?= $i; ?>" class="form-control text-center bg-light"
                            readonly placeholder="Grade">
                    </div>
                </div>
                <br>
                <?php endfor; ?>

                <button type="submit" class="btn btn-success w-100">Simpan Nilai</button>
            </form>
        </div>
    </div>
</div>

<!-- 🔥 JavaScript untuk Menampilkan Grade Otomatis -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    function hitungGrade(nilai) {
        if (nilai >= 85) return "A";
        if (nilai >= 70) return "B";
        if (nilai >= 55) return "C";
        if (nilai >= 40) return "D";
        return "E";
    }

    document.querySelectorAll(".nilai-input").forEach(input => {
        input.addEventListener("input", function() {
            let nilai = parseFloat(this.value) || 0; 
            let gradeInput = document.getElementById("grade_step" + this.id.replace("nilai_step", ""));
            gradeInput.value = hitungGrade(nilai);
        });

        // Trigger otomatis saat halaman dimuat
        input.dispatchEvent(new Event("input"));
    });
});
</script>


</div>

<?php include APPPATH . 'views/bagan/footer.php'; ?>
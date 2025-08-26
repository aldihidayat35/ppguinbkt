<?php include APPPATH . 'views/bagan/header.php'; ?>

<div class="flex-lg-row-fluid ms-lg-7 ms-xl-10">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between py-3">
            <h2 class="card-title m-0">Edit Berita</h2>
        </div>
        <div class="card-body p-0">
            <form action="<?= base_url('Berita/update/' . $berita->id); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $berita->id; ?>">

                <div class="d-block">
                    <!-- Judul Pengumuman -->
                    <div class="border-bottom px-8 min-h-50px">
                        <label class="fw-bold text-gray-900 w-75px">Judul:</label>
                        <input type="text" class="form-control form-control-transparent border-0" name="judul"
                            value="<?= $berita->judul; ?>" required />
                    </div>

                    <!-- Kategori -->
                    <div class="border-bottom px-8 min-h-50px">
                        <label class="fw-bold text-gray-900 w-75px">Kategori:</label>
                        <select class="form-control border-0" name="kategori" required>
                            <option value="Berita" <?= ($berita->kategori == 'Berita') ? 'selected' : ''; ?>>Berita</option>
                            <option value="Umum" <?= ($berita->kategori == 'Umum') ? 'selected' : ''; ?>>Umum</option>
                            <option value="Pengumuman" <?= ($berita->kategori == 'Pengumuman') ? 'selected' : ''; ?>>Pengumuman</option>
                        </select>
                    </div>

                    <!-- Isi Pengumuman (Quill) -->
                    <div class="border-bottom px-8 min-h-100px">
                        <label class="fw-bold text-gray-900 w-75px">Isi:</label>
                        <div id="editor-container"><?= $berita->isi; ?></div>
                        <input type="hidden" id="quill_html" name="isi">
                    </div>

                    <!-- Foto Sampul -->
                    <div class="border-bottom px-8 py-4">
                        <label class="fw-bold text-gray-900 w-75px">Foto Sampul:</label>
                        <?php if (!empty($berita->thumbnail)): ?>
                            <div class="mb-3">
                                <img src="<?= base_url('uploads/' . $berita->thumbnail); ?>" width="200">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="thumbnail" class="form-control" accept=".jpg,.jpeg,.png" />
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                    <!-- Upload Lampiran -->
                    <div class="border-bottom px-8 py-4">
                        <label class="fw-bold text-gray-900 w-75px">Lampiran:</label>
                        <?php if (!empty($berita->lampiran)): ?>
                            <div class="mb-3">
                                <a href="<?= base_url('uploads/' . $berita->lampiran); ?>" target="_blank">
                                    <?= $berita->lampiran; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="lampiran" class="form-control" accept=".pdf,.doc,.docx" />
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti lampiran.</small>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="d-flex flex-stack flex-wrap gap-2 py-5 ps-8 pe-5 border-top">
                    <button type="submit" class="btn btn-primary fs-bold px-6">
                        <span class="indicator-label">Update</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['code-block']
            ]
        }
    });

    // Set isi Quill dengan data dari database
    quill.root.innerHTML = `<?= $berita->isi; ?>`;

    // Simpan data Quill ke input hidden sebelum submit
    document.querySelector('form').onsubmit = function() {
        document.querySelector('#quill_html').value = quill.root.innerHTML;
    };
</script>

<?php include APPPATH . 'views/bagan/footer.php'; ?>

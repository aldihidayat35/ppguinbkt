<?php include APPPATH .'views/bagan/header.php'; ?>
<script>
<?php if ($this->session->flashdata('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'No Akses',
    text: '<?= $this->session->flashdata('error') ?>',
    confirmButtonColor: '#d33'
});
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('success') ?>',
    confirmButtonColor: '#3085d6'
});
<?php endif; ?>
</script>


<link href="https://cdn.jsdelivr.net/npm/quill@1.3.6/dist/quill.snow.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Tambah/Edit Berita</h2>
    </div>
    <div class="card-body">
        <form action="<?= base_url('berita/simpan'); ?>" method="post" enctype="multipart/form-data">
            <label>Judul:</label>
            <input type="text" class="form-control" name="judul" required>

            <label>Kategori:</label>
            <select class="form-control" name="kategori">
                <option value="Berita">Berita</option>
                <option value="Umum">Umum</option>
                <option value="pengumuman">pengumuman</option>
            </select>

            <label>Isi:</label>
            <div id="editor-container" style="height: 200px;"></div>
            <input type="hidden" name="isi" id="quill_html">

            <label>Thumbnail (Gambar Sampul):</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*">

            <label>Lampiran:</label>
            <input type="file" name="lampiran" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        </form>

        <!-- Tambahkan Quill -->
        <!-- Tambahkan Quill -->
        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
        <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

        <script>
        var quill = new Quill('#editor-container', {
            theme: 'snow',
            placeholder: 'Tulis isi pengumuman...',
            modules: {
                toolbar: [
                    [{
                        'header': [1, 2, false]
                    }], // Heading 1 & 2
                    ['bold', 'italic', 'underline'], // Gaya teks
                    [{
                        'list': 'ordered'
                    }, {
                        'list': 'bullet'
                    }], // Bullet & Numbered List
                    [{
                        'align': []
                    }], // Alignment (kiri, tengah, kanan, justify)
                    ['code-block'] // Blok kode
                ]
            }
        });

        // Simpan data Quill ke input hidden sebelum submit
        document.querySelector('form').onsubmit = function() {
            document.querySelector('#quill_html').value = quill.root.innerHTML;
        };
        </script>


    </div>


    <?php include APPPATH .'views/bagan/footer.php'; ?>
<?php include APPPATH .'views/bagan/header.php'; ?>
<script>
<?php if ($this->session->flashdata('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'error',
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
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Berita</h3>
        <a href="<?= base_url('berita/tambah'); ?>" class="btn btn-primary">Tambah Berita</a>
    </div>
    <div class="card-body">
        <!-- Search dan Sort -->
        <div class="d-flex flex-wrap justify-content-between mb-3">
            <!-- Search Input -->
            <input type="text" id="search-input" class="form-control w-50" placeholder="Cari berita..." />

            <!-- Sort by Kategori -->
            <select id="sort-kategori" class="form-select w-25">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori_list as $kategori): ?>
                <option value="<?= $kategori; ?>"><?= $kategori; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Tabel -->
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="berita_table">
            <thead>
                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase">
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Create_at</th>
                    <th>Update</th>


                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="fw-semibold text-gray-600">
                <?php foreach ($berita as $b): ?>
                <tr>
                    <td><?= $b['judul']; ?></td>
                    <td class="kategori"><?= $b['kategori']; ?></td>
                    <td><?= $b['created_at']; ?></td>
                    <td><?= $b['updated_at']; ?></td>

                    <td class="text-end">
                    <td class="text-end">
                        <a href="<?= base_url('berita/detail/'.$b['id']); ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="<?= base_url('berita/edit/'.$b['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $b['id'] ?>">Hapus</button>
                    </td>

                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted" id="pagination-info"></div>
            <div>
                <button class="btn btn-sm btn-secondary" id="prev-page">Sebelumnya</button>
                <button class="btn btn-sm btn-secondary" id="next-page">Berikutnya</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Search, Sort, dan Pagination -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('search-input');
    const sortKategori = document.getElementById('sort-kategori');
    const tableBody = document.querySelector("#berita_table tbody");
    let rows = Array.from(tableBody.querySelectorAll("tr"));

    let currentPage = 1;
    const rowsPerPage = 5;

    function filterAndSort() {
        const searchText = searchInput.value.toLowerCase();
        const selectedCategory = sortKategori.value.toLowerCase();

        let filteredRows = rows.filter(row => {
            const titleText = row.children[0].textContent.toLowerCase();
            const categoryText = row.children[1].textContent.toLowerCase();

            const matchesSearch = titleText.includes(searchText);
            const matchesCategory = selectedCategory ? categoryText.includes(selectedCategory) : true;

            return matchesSearch && matchesCategory;
        });

        paginate(filteredRows);
    }

    function paginate(filteredRows) {
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        currentPage = Math.max(1, Math.min(currentPage, totalPages));

        tableBody.innerHTML = ""; // Bersihkan isi tabel sebelum ditambahkan ulang

        filteredRows.slice((currentPage - 1) * rowsPerPage, currentPage * rowsPerPage)
            .forEach(row => tableBody.appendChild(row));

        document.getElementById("pagination-info").innerText = `Halaman ${currentPage} dari ${totalPages || 1}`;
        document.getElementById("prev-page").disabled = currentPage === 1;
        document.getElementById("next-page").disabled = currentPage === totalPages || totalPages === 0;
    }

    searchInput.addEventListener('input', filterAndSort);
    sortKategori.addEventListener('change', filterAndSort);

    document.getElementById("prev-page").addEventListener("click", () => {
        if (currentPage > 1) {
            currentPage--;
            filterAndSort();
        }
    });

    document.getElementById("next-page").addEventListener("click", () => {
        currentPage++;
        filterAndSort();
    });

    filterAndSort();
});
</script>

<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function() {
        let beritaId = this.dataset.id;

        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?= base_url('berita/hapus/') ?>" + beritaId;
            }
        });
    });
});
</script>


<?php include APPPATH .'views/bagan/footer.php'; ?>
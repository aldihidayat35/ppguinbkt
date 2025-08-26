<!DOCTYPE html>
<html>
<head>
    <title>Test Upload CI3</title>
</head>
<body>
    <h2>Test Upload Simple</h2>
    
    <form action="<?= site_url('mahasiswa/test_upload') ?>" method="POST" enctype="multipart/form-data">
        <p>
            <label>Pilih file foto:</label><br>
            <input type="file" name="photo" accept="image/*" required>
        </p>
        <p>
            <button type="submit">Upload Test</button>
        </p>
    </form>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div style="color: green; border: 1px solid green; padding: 10px; margin: 10px 0;">
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin: 10px 0;">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>
</body>
</html>

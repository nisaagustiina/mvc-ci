<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Tambah Mata Kuliah</h5>
    </div>
    <div class="card-body">
        <form action="/matakuliah/save" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                <input type="text" class="form-control <?= session('errors.kode_mk') ? 'is-invalid' : '' ?>" id="kode_mk" name="kode_mk" value="<?= old('kode_mk') ?>">
                <?php if (session('errors.kode_mk')): ?>
                    <div class="invalid-feedback"><?= session('errors.kode_mk') ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                <input type="text" class="form-control <?= session('errors.nama_mk') ? 'is-invalid' : '' ?>" id="nama_mk" name="nama_mk" value="<?= old('nama_mk') ?>">
                <?php if (session('errors.nama_mk')): ?>
                    <div class="invalid-feedback"><?= session('errors.nama_mk') ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="sks" class="form-label">SKS</label>
                <input type="text" class="form-control <?= session('errors.sks') ? 'is-invalid' : '' ?>" id="sks" name="sks" value="<?= old('sks') ?>">
                <?php if (session('errors.sks')): ?>
                    <div class="invalid-feedback"><?= session('errors.sks') ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="semester" class="form-label">Semester</label>
                <input type="text" class="form-control <?= session('errors.semester') ? 'is-invalid' : '' ?>" id="semester" name="semester" value="<?= old('semester') ?>">
                <?php if (session('errors.semester')): ?>
                    <div class="invalid-feedback"><?= session('errors.semester') ?></div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/matakuliah" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
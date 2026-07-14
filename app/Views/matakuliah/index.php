<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mata Kuliah</h5>
        <a href="/matakuliah/add" class="btn btn-primary btn-sm">Tambah Data</a>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <small class="text-muted">
                Menampilkan <?= count($matakuliah) ?> data dari total <?= $pager->getTotal('matakuliah') ?> data data
            </small>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama MK</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($matakuliah)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = $startNo;
                        foreach ($matakuliah as $mk): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $mk->kode_mk ?></td>
                                <td><?= $mk->nama_mk ?></td>
                                <td><?= $mk->sks ?></td>
                                <td><?= $mk->semester ?></td>
                                <td>
                                    <a href="/matakuliah/edit/<?= $mk->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="/matakuliah/delete/<?= $mk->id ?>" method="post" style="display:inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links('matakuliah', 'default_full') ?>
        </div>
    </div>
</div>
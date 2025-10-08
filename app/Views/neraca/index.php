<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h1>Data Neraca</h1>
    <a href="/neraca/tambah" class="btn btn-primary mb-3">Tambah Data</a>
    <form action="/neraca" method="get">
        <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Masukkan Pencarian Data Buku" name="cari">
            <button class="btn btn-outline-secondary" type="submit" name="submit">Cari</button>
        </div>
    </form>

    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th rowspan="2">Kode Rekening</th>
                <th rowspan="2">Nama Rekening</th>
                <th colspan="2">Awal</th>
                <th colspan="2">Mutasi</th>
                <th colspan="2">Sisa</th>
                <th rowspan="2">Aksi</th>
            </tr>
            <tr>
                <th>Awal Debit</th>
                <th>Awal Kredit</th>
                <th>Mutasi Debit</th>
                <th>Mutasi Kredit</th>
                <th>Sisa Debit</th>
                <th>Sisa Kredit</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($neraca as $n): ?>
                <tr>
                    <td><?= $n['kode_rek']; ?></td>
                    <td><?= $n['nama_rek']; ?></td>
                    <td><?= $n['debit_awal']; ?></td>
                    <td><?= $n['kredit_awal']; ?></td>
                    <td><?= $n['mutasi_debit']; ?></td>
                    <td><?= $n['mutasi_kredit']; ?></td>
                    <td><?= $n['sisa_debit']; ?></td>
                    <td><?= $n['sisa_kredit']; ?></td>
                    <td>
                        <a href="/neraca/<?= $n['id_rek']; ?>" class="btn btn-success btn-sm">Detail</a>
                        <!-- <a href="/neraca/edit/<?= $n['id_rek']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/neraca/delete/<?= $n['id_rek']; ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data ini?')">Hapus</a> -->
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?= $this->endSection(); ?>
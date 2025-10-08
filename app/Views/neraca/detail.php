<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h3 class="mt-2">Daftar Rekening</h3>
                <div class="card mb-3" style="max-width: 540px;">
                    <div class="row no-gutters">
                            <div class="col-md-8">
                                <div class="card-body">
                                    <!-- <h5 class="card-title"><?= $neraca['id_rek']; ?></h5> -->
                                    <p class="card-text"><b>Kode Rekening: <?= $neraca['kode_rek']; ?></b></p>
                                    <p class="card-text">Nama Rekening: <?= $neraca['nama_rek']; ?></p>
                                    <p class="card-text">Debit Awal: <?= $neraca['debit_awal']; ?></p>
                                    <p class="card-text">Kredit Awal: <?= $neraca['kredit_awal']; ?></p>
                                    <p class="card-text">Mutasi Debit: <?= $neraca['mutasi_debit']; ?></p>
                                    <p class="card-text">Mutasi Kredit: <?= $neraca['mutasi_kredit']; ?></p>
                                    <p class="card-text">Sisa Debit: <?= $neraca['sisa_debit']; ?></p>
                                    <p class="card-text">Sisa Kredit: <?= $neraca['sisa_kredit']; ?></p>
                                    <a href="/neraca/edit/<?= $neraca['id_rek']; ?>" class="btn btn-warning">Ubah</a>
                                    
                                    <form action="/neraca/<?= $neraca['id_rek']; ?>" method="post" class="d-inline">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin Hapus Data Ini?')">Hapus</button>
                                    </form>

                                    <br><br>
                                    <a href="/neraca">Kembali ke Daftar neraca</a>
                                </div>
                            </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<?= $this->endSection();?>
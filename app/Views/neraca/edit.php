<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="col-md-8">
        <h3>Form Ubah neraca</h3>

        <form action="/neraca/update/<?= $neraca['id_rek']; ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>

            <!-- Judul -->
            <div class="form-group row mt-3">
                <label for="kode_rek" class="col-sm-2 col-form-label">Kode Rekening</label>
                <div class="col-sm-6">
                    <input type="text" id="kode_rek" 
                        class="form-control <?= ($validation->hasError('kode_rek')) ? 'is-invalid' : ''; ?>" 
                        name="kode_rek" value="<?= old('kode_rek', $neraca['kode_rek']); ?>" autofocus>
                    <div class="invalid-feedback">
                        <?= $validation->getError('kode_rek'); ?>
                    </div>
                </div>
            </div>

            <!-- nama_rek -->
            <div class="form-group row mt-3">
                <label for="nama_rek" class="col-sm-2 col-form-label">nama_rek</label>
                <div class="col-sm-6">
                    <input type="text" id="nama_rek" 
                        class="form-control" 
                        name="nama_rek" value="<?= old('nama_rek', $neraca['nama_rek']); ?>">
                </div>
            </div>

            <!-- debit_awal -->
            <div class="form-group row mt-3">
                <label for="debit_awal" class="col-sm-2 col-form-label">debit_awal</label>
                <div class="col-sm-6">
                    <input type="text" id="debit_awal" 
                        class="form-control" 
                        name="debit_awal" value="<?= old('debit_awal', $neraca['debit_awal']); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row mt-3">
                <label for="kredit_awal" class="col-sm-2 col-form-label">Kredit Awal</label>
                <div class="col-sm-6">
                    <input type="text" id="kredit_awal" 
                        class="form-control" 
                        name="kredit_awal" value="<?= old('kredit_awal', $neraca['kredit_awal']); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row mt-3">
                <label for="mutasi_debit" class="col-sm-2 col-form-label">Mutasi Debit</label>
                <div class="col-sm-6">
                    <input type="text" id="mutasi_debit" 
                        class="form-control" 
                        name="mutasi_debit" value="<?= old('mutasi_debit', $neraca['mutasi_debit']); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row mt-3">
                <label for="mutasi_kredit" class="col-sm-2 col-form-label">Mutasi Kredit</label>
                <div class="col-sm-6">
                    <input type="text" id="mutasi_kredit" 
                        class="form-control" 
                        name="mutasi_kredit" value="<?= old('mutasi_kredit', $neraca['mutasi_kredit']); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row mt-3">
                <label for="sisa_debit" class="col-sm-2 col-form-label">Mutasi Kredit</label>
                <div class="col-sm-6">
                    <input type="text" id="sisa_debit" 
                        class="form-control" 
                        name="sisa_debit" value="<?= old('sisa_debit', $neraca['sisa_debit']); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row mt-3">
                <label for="sisa_kredit" class="col-sm-2 col-form-label">Mutasi Kredit</label>
                <div class="col-sm-6">
                    <input type="text" id="sisa_kredit" 
                        class="form-control" 
                        name="sisa_kredit" value="<?= old('sisa_kredit', $neraca['sisa_kredit']); ?>">
                </div>
            </div>



            <!-- Tombol -->
            <div class="form-group row mt-4">
                <div class="col-sm-8">
                    <button type="submit" class="btn btn-primary">Ubah Data</button>
                    <a href="/neraca" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>

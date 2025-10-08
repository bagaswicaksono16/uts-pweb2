<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="col">
        <h3>Form Tambah Neraca</h3>
        <form action="/neraca/simpan" method="post" class="mt-4" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            
            <!-- kode_rek -->
            <div class="form-group row">
                <label for="kode_rek" class="col-sm-2 col-form-label">Kode Rekening</label>
                <div class="col-sm-4">
                    <input type="text" id="kode_rek" 
                        class="form-control <?= ($validation->hasError('kode_rek')) ? 'is-invalid' : ''; ?>" 
                        name="kode_rek" value="<?= old('kode_rek'); ?>" autofocus>
                    <div class="invalid-feedback">
                        <?= $validation->getError('kode_rek'); ?>
                    </div>
                </div>
            </div>

            <!-- nama_rek -->
            <div class="form-group row">
                <label for="nama_rek" class="col-sm-2 col-form-label">Nama Rekening</label>
                <div class="col-sm-4">
                    <input type="text" id="nama_rek" class="form-control" name="nama_rek" value="<?= old('nama_rek'); ?>">
                </div>
            </div>

            <!-- debit_awal -->
            <div class="form-group row">
                <label for="debit_awal" class="col-sm-2 col-form-label">Awal Debit</label>
                <div class="col-sm-4">
                    <input type="text" id="debit_awal" class="form-control" name="debit_awal" value="<?= old('debit_awal'); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row">
                <label for="kredit_awal" class="col-sm-2 col-form-label">Awal Kredit</label>
                <div class="col-sm-4">
                    <input type="text" id="kredit_awal" class="form-control" name="kredit_awal" value="<?= old('kredit_awal'); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row">
                <label for="mutasi_debit" class="col-sm-2 col-form-label">Mutasi Debit</label>
                <div class="col-sm-4">
                    <input type="text" id="mutasi_debit" class="form-control" name="mutasi_debit" value="<?= old('mutasi_debit'); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row">
                <label for="mutasi_kredit" class="col-sm-2 col-form-label">Mutasi Kredit</label>
                <div class="col-sm-4">
                    <input type="text" id="mutasi_kredit" class="form-control" name="mutasi_kredit" value="<?= old('mutasi_kredit'); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row">
                <label for="sisa_debit" class="col-sm-2 col-form-label">Sisa Debit</label>
                <div class="col-sm-4">
                    <input type="text" id="sisa_debit" class="form-control" name="sisa_debit" value="<?= old('sisa_debit'); ?>">
                </div>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group row">
                <label for="sisa_kredit" class="col-sm-2 col-form-label">Sisa Kredit</label>
                <div class="col-sm-4">
                    <input type="text" id="sisa_kredit" class="form-control" name="sisa_kredit" value="<?= old('sisa_kredit'); ?>">
                </div>
            </div>


            <!-- Tombol -->
            <div class="form-group row">
                <div class="col-sm-4">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>

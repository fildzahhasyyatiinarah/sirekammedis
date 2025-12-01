<?php include_once('../partials/_header.php'); ?>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Tambah Data Poliklinik</h4>
                <div class="nk-block-des">
                    <p>Tentukan jumlah data poliklinik yang ingin ditambahkan.</p>
                </div>
            </div>
        </div>

        <div class="card card-bordered">
            <div class="card-inner">
                <form action="add.php" method="post">
                    <div class="form-group">
                        <label for="count_add" class="form-label">Banyaknya Record</label>
                        <input 
                            type="text" 
                            name="count_add" 
                            id="count_add" 
                            maxlength="2" 
                            pattern="[0-9]+" 
                            class="form-control" 
                            placeholder="Masukkan angka (misal: 3)" 
                            required>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" name="generate" class="btn btn-success">
                            <em class="icon ni ni-plus me-1"></em> Generate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once('../partials/_footer.php'); ?>

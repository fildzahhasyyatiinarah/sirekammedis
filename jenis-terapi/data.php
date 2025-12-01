<?php include_once('../partials/_header.php'); ?>

<style>
    .wrap-text {
        white-space: normal !important;
        word-wrap: break-word;
        max-width: 250px; /* Ubah lebar sesuai kebutuhan */
    }
</style>

<div class="components-preview wide-xl mx-auto">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Data Jenis Terapi</h4>
            </div>
        </div>
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <a href="add.php" class="btn btn-primary mb-3">
                    <span class="ni ni-plus"></span>
                    <span class="ms-1">Tambah Jenis Terapi</span>
                </a>
                <a href="" class="btn btn-outline-secondary mb-3 ms-2">
                    <em class="icon ni ni-reload"></em>
                </a>
                <form method="post" name="proses">
                    <table class="datatable-init-export table-responsive table-bordered nowrap table" data-export-title="Export" id="dokter">
                        <thead>
                            <tr class="table-light">
                                <th class="text-center">
                                    <input type="checkbox" id="select_all" value="">
                                </th>
                                <th class="text-center">No</th>
                                <th class="text-center">Jenis Terapi</th>
                                <th class="text-center wrap-text">Deskripsi Jenis Terapi</th>
                                <th class="text-center no-export"><em class="icon ni ni-setting"></em></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql_poli = mysqli_query($con, "SELECT * FROM tb_jenis_terapi") or die(mysqli_error($con));
                            while($data = mysqli_fetch_array($sql_poli)){ ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="checked[]" class="check" value="<?= $data['id_jenis_terapi']; ?>">
                                    </td>
                                    <td class="text-center"><?= $no++; ?>.</td>
                                    <td><?= $data['jenis_terapi']; ?></td>
                                    <td class="wrap-text"><?= $data['deskripsi_terapi']; ?></td>
                                    <td class="text-center align-middle">
                                        <a href="edit.php?id=<?= $data['id_jenis_terapi']; ?>" class="btn btn-warning btn-xs rounded-pill">
                                            <em class="icon ni ni-edit"></em>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </form>
                
                <div class="mt-3">
                    <button class="btn btn-danger btn-sm" onclick="hapus()">
                        <em class="ni ni-trash me-1"></em> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(function(){
    $('#select_all').on('click', function(){
        if(this.checked){
            $('.check').each(function(){
                this.checked = true;
            })
        }
        else{
            $('.check').each(function(){
                this.checked = false;
            })
        }
    });
    
    $('.check').on('click', function(){
        if($('.check:checked').length == $('.check').length){
            $('#select_all').prop('checked', true)
        }
        else{
            $('#select_all').prop('checked', false)
        }
    })
});

function hapus(){
    var conf = confirm('Yakin akan menghapus data?');
    if(conf){
        document.proses.action = 'del.php';
        document.proses.submit();
    }
};
</script>

<?php include_once('../partials/_footer.php'); ?>
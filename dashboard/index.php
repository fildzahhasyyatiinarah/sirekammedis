<?php include_once('../partials/_header.php'); ?>


<div class="col-md-12">
    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content mb-1">
                <h3 class="nk-block-title page-title">Dashboard</h3>
            </div>
            <div class="nk-block-des">
                <p>Selamat datang <?= $_SESSION['user']['nama']; ?> di website Rumah Sakit (Rekam Medis)
                </p>
            </div>
        </div>
    </div>
</div>



<?php include_once('../partials/_footer.php'); ?>
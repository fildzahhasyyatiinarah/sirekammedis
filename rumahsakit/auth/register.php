<?php 
require_once "../_config/config.php"; 

if (isset($_SESSION['user'])) { 
    echo "<script>window.location='" . base_url() . "'</script>"; 
    exit; 
} 
?>
<!DOCTYPE html>
<html lang="en" class="js">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - Rumah Sakit</title>
    <link rel="stylesheet" href="<?= base_url('_assets/assets/css/dashlite.css?ver=3.0.3'); ?>">
    <link id="skin-default" rel="stylesheet" href="<?= base_url('_assets/assets/css/theme.css?ver=3.0.3'); ?>">

    <style>
            body.nk-body.bg-white {
                background-image: url('<?= base_url('_assets/images/bg-login.jpeg'); ?>');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            .card.card-bordered {
                background-color: rgba(255, 255, 255, 0.9); /* biar form tetap terbaca */
                border-radius: 10px;
            }
    </style>
</head>

<body class="nk-body bg-white npc-general pg-auth">
    <div class="nk-app-root">
        <!-- main @s -->
        <div class="nk-main">
            <!-- wrap @s -->
            <div class="nk-wrap nk-wrap-nosidebar">
                <!-- content @s -->
                <div class="nk-content">
                    <div class="nk-block nk-block-middle nk-auth-body wide-xs">
                        <div class="card card-bordered">
                            <div class="card-inner card-inner-lg">
                                <div class="nk-block-head">
                                    <div class="nk-block-head-content">
                                        <h4 class="nk-block-title">Register</h4>
                                        <div class="nk-block-des">
                                            <p>Buat akun baru untuk mengakses sistem Rumah Sakit.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <form action="proses.php" method="post">
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="nama">Nama Lengkap</label>
                                        </div>
                                        <div class="form-control-wrap">
                                            <input type="text" name="nama" id="nama" class="form-control form-control-lg" 
                                                placeholder="Masukkan nama lengkap" required autofocus>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="username">Username</label>
                                        </div>
                                        <div class="form-control-wrap">
                                            <input type="text" name="username" id="username" class="form-control form-control-lg" 
                                                placeholder="Masukkan username" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-label-group">
                                            <label class="form-label" for="password">Password</label>
                                        </div>
                                        <div class="form-control-wrap">
                                            <a href="#" class="form-icon form-icon-right passcode-switch lg" data-target="password">
                                                <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                            </a>
                                            <input type="password" name="password" id="password" class="form-control form-control-lg" 
                                                placeholder="Masukkan password" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <button type="submit" name="register" class="btn btn-lg btn-primary btn-block">Daftar</button>
                                    </div>
                                </form>
                                
                                <div class="form-note-s2 text-center pt-4">Sudah punya akun? <a href="login.php">Login di sini</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
            </div>
            <!-- wrap @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->

    <!-- JavaScript -->
    <script src="<?= base_url('_assets/assets/js/bundle.js?ver=3.0.3'); ?>"></script>
    <script src="<?= base_url('_assets/assets/js/scripts.js?ver=3.0.3'); ?>"></script>
    
    <!-- Toggle Password Visibility -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.passcode-switch').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const iconShow = this.querySelector('.icon-show');
                    const iconHide = this.querySelector('.icon-hide');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        iconShow.style.display = 'none';
                        iconHide.style.display = 'inline';
                    } else {
                        input.type = 'password';
                        iconShow.style.display = 'inline';
                        iconHide.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
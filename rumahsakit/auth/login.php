<?php
require_once "../_config/config.php";

if (isset($_SESSION['user'])) {
    echo "<script>window.location='" . base_url() . "'</script>";
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en" class="js">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Login - Rumah Sakit</title>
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
                                            <h4 class="nk-block-title">Sign-In</h4>
                                            <div class="nk-block-des">
                                                <p>Access the Rumah Sakit system using your username and password.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    if (isset($_POST['login'])) {
                                        $user = trim(mysqli_real_escape_string($con, $_POST['user']));
                                        $pass = sha1(trim(mysqli_real_escape_string($con, $_POST['pass'])));

                                        $sql_login = mysqli_query($con, "SELECT * FROM tb_user WHERE username = '$user' AND password = '$pass'") or die(mysqli_error($con));
                                        if (mysqli_num_rows($sql_login) > 0) {
                                            $data = mysqli_fetch_assoc($sql_login);
                                            $_SESSION['user'] = [
                                                'id_user' => $data['id_user'],
                                                'nama' => $data['nama_user'],
                                                'username' => $data['username'],
                                                'role_id' => $data['role_id']
                                            ];
                                            echo "<script>window.location='" . base_url() . "'</script>";
                                        } else { ?>
                                            <div class="alert alert-danger" role="alert">
                                                <strong>Login gagal!</strong> Username atau password salah.
                                            </div>
                                        <?php }
                                    } ?>

                                    <form action="" method="post">
                                        <div class="form-group">
                                            <div class="form-label-group">
                                                <label class="form-label" for="username">Username</label>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="text" name="user" class="form-control form-control-lg"
                                                    id="username" placeholder="Enter your username" required autofocus>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="form-label-group">
                                                <label class="form-label" for="password">Password</label>
                                            </div>
                                            <div class="form-control-wrap">
                                                <a href="#" class="form-icon form-icon-right passcode-switch lg"
                                                    data-target="password">
                                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                                </a>
                                                <input type="password" name="pass" class="form-control form-control-lg"
                                                    id="password" placeholder="Enter your password" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" name="login" class="btn btn-lg btn-primary btn-block">Sign
                                                in</button>
                                        </div>
                                    </form>
                                    <div class="form-note-s2 text-center pt-4">Belum punya akun? <a
                                            href="<?= base_url('auth/register.php'); ?>">Daftar Sekarang</a></div>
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
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.passcode-switch').forEach(function (el) {
                    el.addEventListener('click', function (e) {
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
<?php } ?>
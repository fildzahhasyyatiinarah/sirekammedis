<?php
require_once "../_config/config.php";

if (!isset($_SESSION['user'])) {
    echo "<script>window.location='" . base_url('auth/login.php') . "'</script>";
}
?>

<!DOCTYPE html>
<html lang="en" class="js">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="">
    <!-- Page Title  -->
    <title>Rumah Sakit</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="<?= base_url('_assets/assets/css/dashlite.css?ver=3.0.3'); ?>">
    <link id="skin-default" rel="stylesheet" href="<?= base_url('_assets/assets/css/theme.css?ver=3.0.3'); ?> ">
    <!-- Tambahkan di <head> -->


</head>

<body class="nk-body bg-lighter npc-default has-sidebar">
    <div class="nk-app-root">
        <div class="nk-main ">
            <div class="nk-sidebar nk-sidebar-fixed is-dark " data-content="sidebarMenu">
                <div class="nk-sidebar-element nk-sidebar-head">
                    <div class="nk-menu-trigger">
                        <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em
                                class="icon ni ni-arrow-left"></em></a>
                        <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex"
                            data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
                    </div>
                    <h5 class="nk-block-title text-primary">Rumah Sakit</h5>
                </div><!-- .nk-sidebar-element -->
                <div class="nk-sidebar-element">
                    <div class="nk-sidebar-content">
                        <div class="nk-sidebar-menu" data-simplebar>
                            <ul class="nk-menu">

                                <li class="nk-menu-item">
                                    <a href="<?= base_url('dashboard'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                                        <span class="nk-menu-text">Dashboard</span>
                                    </a>
                                </li>
                                <?php if ($_SESSION['user']['role_id'] == 4): ?>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('medical-history'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-clipboard"></em></span>
                                            <span class="nk-menu-text">Riwayat Medis</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <!-- <li class="nk-menu-item has-sub">
                                    <a href="#" class="nk-menu-link nk-menu-toggle">
                                        <span class="nk-menu-icon"><em class="icon ni ni-file-text"></em></span>
                                        <span class="nk-menu-text">Dokter</span>
                                    </a>
                                </li> -->
                                <?php if ($_SESSION['user']['role_id'] == 2): ?>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('diagnosis'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-book"></em></span>
                                            <span class="nk-menu-text">Data Diagnosis</span>
                                        </a>
                                    </li>
                                    <!-- <li class="nk-menu-item">
                                        <a href="<?= base_url(url: 'terapi'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-calender-date"></em></span>
                                            <span class="nk-menu-text">Jadwal Terapi</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('tindakan-icd'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-spark"></em></span>
                                            <span class="nk-menu-text">Tindakan ICD</span>
                                        </a>
                                    </li> -->
                                <?php endif; ?>
                                <?php if ($_SESSION['user']['role_id'] == 1): ?>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('account'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-account-setting"></em></span>
                                            <span class="nk-menu-text">Kelola Akun User</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('dokter'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                            <span class="nk-menu-text">Dokter</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('obat'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-capsule"></em></span>
                                            <span class="nk-menu-text">Data Obat</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('poliklinik'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-home-alt"></em></span>
                                            <span class="nk-menu-text">Data Poliklinik</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if ($_SESSION['user']['role_id'] == 3): ?>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('pasien'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                            <span class="nk-menu-text">Pasien</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('kunjungan'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-list-check"></em></span>
                                            <span class="nk-menu-text">Kunjungan</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('anamnesis'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-list-index"></em></span>
                                            <span class="nk-menu-text">Anamnesis</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('jenis-terapi'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-plus-medi"></em></span>
                                            <span class="nk-menu-text">Data Jenis Terapi</span>
                                        </a>
                                    </li>
                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('data-tindakan'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-filter"></em></span>
                                            <span class="nk-menu-text">Data Tindakan</span>
                                        </a>
                                    </li>


                                <?php endif; ?>
                                <?php if ($_SESSION['user']['role_id'] == 3 || $_SESSION['user']['role_id'] == 2): ?>

                                    <li class="nk-menu-item">
                                        <a href="<?= base_url('rekammedis'); ?>" class="nk-menu-link">
                                            <span class="nk-menu-icon"><em class="icon ni ni-note-add"></em></span>
                                            <span class="nk-menu-text">Rekam Medis</span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nk-wrap ">
                <div class="nk-header nk-header-fixed is_light">
                    <div class="container-fluid">
                        <div class="nk-header-wrap">
                            <div class="nk-menu-trigger d-xl-none ms-n1">
                                <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em
                                        class="icon ni ni-menu"></em></a>
                            </div>
                            <div class="nk-header-tools">
                                <ul class="nk-quick-nav">
                                    <li class="dropdown user-dropdown">
                                        <a href="#" class="dropdown-toggle me-n1" data-bs-toggle="dropdown">
                                            <div class="user-toggle">
                                                <div class="user-avatar sm">
                                                    <em class="icon ni ni-user-alt"></em>
                                                </div>
                                                <div class="user-info d-none d-xl-block">
                                                    <div class="user-status user-status-role"></div>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-end">
                                            <div class="dropdown-inner">
                                                <ul class="link-list">
                                                    <li>
                                                        <a href="<?= base_url('auth/logout.php') ?>">
                                                            <em class="icon ni ni-signout"></em>
                                                            <span>Logout</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body"></div>
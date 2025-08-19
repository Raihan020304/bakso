<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?></title>

  <style>
  .main-sidebar {
    background-color:rgb(25, 117, 135) !important;
    color: white;
    min-height: 100vh !important;
  }

  .main-sidebar .nav-link,
  .main-sidebar .brand-link,
  .main-sidebar .nav-header {
    color: white !important;
  }

  .main-sidebar .nav-link.active {
    background-color:rgb(21, 117, 135) !important; 
    color: #fff !important;
  }

  .main-sidebar .nav-icon {
    color: white !important;
  }
</style>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= $main_url?>asset/AdminLTE-3.2.0/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= $main_url?>asset/AdminLTE-3.2.0/AdminLTE-3.2.0/dist/css/adminlte.min.css">
  <link rel="shortcut icon" href="<?= $main_url?>asset/image/cart.png" type="image/x-icon">
</head>
<!--
`body` tag options:

  Apply one or more of the following classes to to the body tag
  to get the desired effect

  * sidebar-collapse
  * sidebar-mini
-->
<!DOCTYPE html>
<html>
<head>
    <?php
    require_once 'genel.php';
    //error_reporting(0);
    $ayarlar_bilgi=$db->listele('ayarlar','*','durum=?',array(1));
    if(count($ayarlar_bilgi)>0)
    {
        $baslik=$ayarlar_bilgi[0]["kok_dizin"];
    }
    else
    {
        $baslik='/';
    }
    ?>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>BGYS</title>

    <link rel="icon" type="image/png" sizes="32x32" href="dist/img/firma_logo/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="dist/img/firma_logo/favicon-16x16.png">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/Ionicons/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/AdminLTE.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/jquery-ui.css">
    <!-- Morris chart -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/morris.js/morris.css">
    <!-- jvectormap -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/jvectormap/jquery-jvectormap.css">
    <!-- Date Picker -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/square/blue.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/square/green.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/square/red.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/all.css">

    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/select2/dist/css/select2.min.css">

    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>src/jquery.tagsinput.css" />

    <link href="<?php echo $baslik;?>icheck/skins/flat/red.css" rel="stylesheet">

    <link href="<?php echo $baslik;?>bower_components/month-picker/jquery-ui.css"
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/all.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <script src="<?php echo $baslik;?>dist/node_modules/sweetalert2/dist/sweetalert2.js"></script>
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/node_modules/sweetalert2/dist/sweetalert2.css">

    <link rel="stylesheet" href="<?php echo $baslik;?>vendor_toast/jquery.toast.min.css">

    <!-- To test using the original jQuery.autocomplete, uncomment the following -->
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>bower_components/DataTables/datatables.min.css"/>




    <script src="<?php echo $baslik;?>dist/js/html5shiv.min.js"></script>
    <script src="<?php echo $baslik;?>dist/js/respond.min.js"></script>

    <![endif]-->



    <!-- Google Font -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/css.css">
</head>
<?php
@session_start();

if(!isset( $_SESSION["kullanici_bilgi"]["user_id"]))
{
    ob_start();
    header('Location:cikis.php');
}
if(empty($_SESSION["kullanici_bilgi"]["yonetici"]))
{
    ob_start();
header('Location:kullanici_index.php');
}
require_once 'genel.php';
require_once 'Ldap.php';
$ayarlar=$db->listele("ayarlar","*","durum=?",array(1));
$kok_dizin=$ayarlar[0]["kok_dizin"];

$prcli_menu=explode($kok_dizin,$_SERVER['SCRIPT_NAME']);
$aktif_menu=trim($prcli_menu[1]);

?>
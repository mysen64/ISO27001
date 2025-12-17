<!DOCTYPE html>
<html>
<head>
    <?php
    require_once 'genel.php';
    //error_reporting(0);
    $ayarlar_bilgi=$db->listele('ayarlar','*','durum=?',array(1));
    if(count($ayarlar_bilgi)>0)
    {
         $baslik=$ayarlar_bilgi[0]["kok_dizin"].'ddo/';
    }
    else
    {
        $baslik='/ddo/';
    }

    ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bilgi ve İletişim Güvenliği </title>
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
    <!-- Morris chart -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/morris.js/morris.css">
    <!-- jvectormap -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/jvectormap/jquery-jvectormap.css">
    <!-- Date Picker -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.css">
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
      <link href="<?php echo $baslik;?>sweetalert/sweetalert2.all.js" type="text/css">
    <link href="<?php echo $baslik;?>icheck/skins/flat/red.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>vendor_datatable/DataTables-1.11.5/css/jquery.dataTables.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>vendor_datatable/Buttons-2.2.2/css/buttons.dataTables.css"/>
    <link href="<?php echo $baslik;?>bower_components/month-picker/jquery-ui.css"
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/all.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>dist/js/jquery-ui.css" />
<style>
    .swal-wide{
        width:400px !important;
        height: auto !important;
    }
    .swal-wide2{
        width:800px !important;
        height: auto !important;
    }
    .swal-wide3{
        width:600px !important;
        height: auto !important;
    }
</style>
    <script src="<?php echo $baslik;?>bower_components/jquery/dist/jquery.min.js"></script>


    <script src="<?php echo $baslik;?>bower_components/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo $baslik;?>sweetalert/sweetalert2.all.js"></script>

    <script>
        function adresdondur()
        {
            pathdd = window.location.pathname.split('/');
            uzunluk=pathdd.length;
            adres="";
            adres=pathdd[(uzunluk-1)];
            return adres;
        }

    </script>
    <script src="<?php echo $baslik;?>dist/js/html5shiv.min.js"></script>
    <script src="<?php echo $baslik;?>dist/js/respond.min.js"></script>
    <script src="<?php echo $baslik;?>bower_components/chart.js-3.9.0/package/dist/chart.js"></script>

</head>
<?php
@session_start();

if(!isset($_SESSION["kullanici_bilgi"]))
{
    ?>
    <script>
        window.location.href="../default.php";
    </script>
    <?php
}

$kozdizin_bilgi1=$db->listele("ayarlar","*","durum=?",array(1));

$kok_dizin=$kozdizin_bilgi1[0]["kok_dizin"].'ddo/';
if(!empty($_SESSION["kullanici_bilgi"]["rol"]))
{
    $rol_bilgi=$db->listele("roller","*","id=? AND durum=?",array($_SESSION["kullanici_bilgi"]["rol"],1));
    if($rol_bilgi[0]["menu_ddo"]!="F")
    {
        $menuler=explode("+",$rol_bilgi[0]["menu_ddo"]);
        $izinli_menu_harici[]="index.php";
        $ok=0;
        foreach($menuler as $menu_id)
        {
            $menu_bilgi=$db->listele("menu_liste","*","id=? AND durum>?",array(trim($menu_id),0));
            $mnu_script_name=$kok_dizin.$menu_bilgi[0]["menu_link"];

            if($mnu_script_name==$_SERVER['SCRIPT_NAME'])
            {
                $ok=1;
            }

        }
        foreach ($izinli_menu_harici as $izinli_menu)
        {
            $mnu_script_name=$kok_dizin.$izinli_menu;

            if($mnu_script_name==$_SERVER['SCRIPT_NAME'])
            {
                $ok=1;
            }
        }
        if($ok==0)
        {
            ?>
            <script>
                window.location.href="cikis.php";
            </script>
            <?php
        }
        else
            {
                $prcli_menu=explode($kok_dizin,$_SERVER['SCRIPT_NAME']);
                $menu_blgileri_aktif=$db->listele("menu_liste","*","menu_link=? AND durum=?",array(trim($prcli_menu[1]),1));
                $aktif_menu_bilgi=array();
                if(count($menu_blgileri_aktif)>0)
                {
                    $aktif_menu_bilgi=array('menu_id'=>$menu_blgileri_aktif[0]["id"],'menu_kat_id'=>$menu_blgileri_aktif[0]["menu_kat_id"]);
                }

            }



    }
}



?>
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
    <!-- Tell the browser to be responsive to screen width -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $baslik;?>dist/img/firma_logo/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $baslik;?>dist/img/firma_logo/favicon-16x16.png">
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
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/skins/_all-skin2.css">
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
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>/src/jquery.tagsinput.css" />

    <link href="<?php echo $baslik;?>icheck/skins/flat/red.css" rel="stylesheet">

    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.13/themes/start/jquery-ui.css"
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/iCheck/all.css">
    <link rel="stylesheet" href="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $baslik;?>dist/css/jquery-ui.css" />
    <link rel="stylesheet" href="<?php echo $baslik;?>node_modules/sweetalert2/dist/sweetalert2.css"




    <script src="<?php echo $baslik;?>dist/js/html5shiv.min.js"></script>
    <script src="<?php echo $baslik;?>dist/js/respond.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/jquery/dist/jquery.min.js"></script>


    <script src="<?php echo $baslik;?>bower_components/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo $baslik;?>node_modules/sweetalert2/dist/sweetalert2.all.js"></script>


    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/css.css">
</head>
<?php

require_once 'l_kontrol.php';
if(!isset($_SESSION["kullanici_bilgi"]))
{
?>
<script>
    window.location.href="index.php";
</script>
<?php
}


$ayarlar=$db->listele("ayarlar","*","durum=?",array(1));
$kok_dizin=$ayarlar[0]["kok_dizin"];
$kullanici_bilgi_dizi2=$db->listele("kullanici","*","id=?",array($_SESSION["kullanici_bilgi"]["kul_id"]));
$rol_bilgi=$db->listele("roller","*","id=?",array($kullanici_bilgi_dizi2[0]["rol"]));
$menuler2=explode("+",$rol_bilgi[0]["menu"]);
$menu_adresleri=array();
$menu_adresleri_sira=0;
foreach($menuler2 as $mn)
{
    if(!empty($mn))
    {
        $menu_bilgi_dizi2=$db->listele("menu_liste","*","id=?",array($mn));
        $menu_adresleri[$menu_adresleri_sira]=$kok_dizin.$menu_bilgi_dizi2[0]["menu_link"];
        $menu_adresleri_sira++;
    }

}

$menu_herkese_bilgi_dizi2=$db->listele("menu_liste","*","durum=?",array(2));

foreach($menu_herkese_bilgi_dizi2 as $mn2)
{

    $menu_adresleri[$menu_adresleri_sira]=$kok_dizin.$mn2["menu_link"];
    $menu_adresleri_sira++;
}
$menu_ictetikgorev_bilgi_dizii=$db->listele('ic_tetkik_gorev_madde','*','sorumlusu=? AND durum=?',array($_SESSION["kullanici_bilgi"]["kul_id"],1));
if(count($menu_ictetikgorev_bilgi_dizii)>0)
{
        $menu_adresleri[$menu_adresleri_sira]=$kok_dizin.'kullanici_ic_tetkik_gorevi.php';
        $menu_adresleri_sira++;
}
$menu_gorev_bilgi_dizii=$db->listele("kullanici_gorevleri_kul_gorev","*","kullanici=? AND durum=? AND bitirme_durumu_admin=?",array($_SESSION["kullanici_bilgi"]["kul_id"],1,0));
if(count($menu_gorev_bilgi_dizii)>0)
{
    foreach ($menu_gorev_bilgi_dizii as $menu_gorev_blg)
    {
        $kullanici_gorev_blg= $db->listele('kullanici_gorevleri',"*","id=? AND durum=?",array($menu_gorev_blg["gorev_id"],1));
        if(count($kullanici_gorev_blg)>0)
        {
            $gorev_menuleri=  $db->listele('gorev_menu','*','gorev_turu_id=? AND durum=?',array($kullanici_gorev_blg[0]["gorev_turu"],1));
            if(count($gorev_menuleri)>0)
            {
                foreach($gorev_menuleri as $grv_mn)
                {
                    $menu_liste_blggg=$db->listele("menu_liste","*","id=?",array($grv_mn["menu_id"]));
                    $menu_adresleri[$menu_adresleri_sira]=$kok_dizin.$menu_liste_blggg[0]["menu_link"];
                    $menu_adresleri_sira++;
                }
            }


        }
    }
}

if(!in_array($_SERVER['SCRIPT_NAME'],$menu_adresleri))
{
?>
<script>
    window.location.href="cikis2.php";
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


?>
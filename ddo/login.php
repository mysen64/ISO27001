<!DOCTYPE html>
<html>
<head>
    <?php
    @session_start();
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
    <title>BGYS</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo $baslik;?>bower_components/Ionicons/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/skins/_all-skins.min.css">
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
    <link href="<?php echo $baslik;?>sweetalert/sweetalert2.all.js" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>

    <script src="<?php echo $baslik;?>dist/js/html5shiv.min.js"></script>
    <script src="<?php echo $baslik;?>dist/js/respond.min.js"></script>
    <![endif]-->
    <script src="<?php echo $baslik;?>sweetalert/sweetalert2.all.js"></script>
    <!-- Google Font -->
    <link rel="stylesheet" href="<?php echo $baslik;?>dist/css/css.css">
</head>
<body class="hold-transition login-page" style="background-color: white;">
<?php

?>
<div class="login-box" style="width: 50%; height: auto">
    <div class="login-logo">
        <a href="login.php"><img src="dist/img/sayistay.png" width="300px" height="auto"></a>
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p ><h3 style="text-align: center">Bilgi Güvenliği Rehber Yazılımı</h3><h3 style="text-align: center">Oturum Açma Ekranı</h3></p>

        <form action="login.php" method="post">
            <div class="form-group has-feedback">
                <input type="email" class="form-control" name="email" placeholder="Mail adresi" value="">
                <span class="glyphicon glyphicon-envelope  form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" name="pass" placeholder="Şifre" value="">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>

            <div class="row">

                <!-- /.col -->
                <div class="col-xs-12">
                    <input type="submit" class="btn btn-warning btn-block btn-flat" name="giris" id="giris" value="Giriş Yap">
                </div>
                <!-- /.col -->
            </div>
        </form>
        <?php
        if(isset($_POST["giris"]))
        {
            if(empty($_POST["email"])||empty($_POST["pass"]))
            {
                echo '<div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-ban"></i> UYARI!</h4>
                Kullanıcı adı , şifre alanları boş olamaz.
              </div>';
            }
            else
            {

               $gelen_deger=$db->listele("giris","*","mail=? AND pass=? AND durum=?",array( $_POST["email"], md5($_POST["pass"]),1));

               if(count($gelen_deger)>0)
            {
                $kullnici_bilgi=$db->listele("kullanici","*","id=?",array($gelen_deger[0]["kul_id"]));

                    $_SESSION["user"]=$gelen_deger[0]["id"];
                $_SESSION["kullanici_bilgi"][""]=$kullnici_bilgi[0]["rol"];
                $_SESSION["yazilim"]="ddo";
                    ?>
                    <script>
                        window.location.href="index.php";
                    </script>
                    <?php

            }
            else
            {
                echo '<div class="alert alert-danger" style="font-size: 16px;color:black; text-align: center;margin-top:10px;"> Kullanıcı bulunamadı</div>';
            }
            }
        }

        ?>

        <!-- /.social-auth-links -->


    </div>
    <!-- /.login-box-body -->
</div>

<?php
require_once 'foot.php';
?>
<script>
    $(function () {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' /* optional */
        });
    });
</script>
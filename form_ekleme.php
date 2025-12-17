<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
           FORM EKLEME ALANI
            <small>   FORM EKLEME ALANI</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">   FORM EKLEME ALANI</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]))
    {
        switch($_GET["islem"])
        {
            case "1":
                $id=coz($_GET["id"]);
                $dokuman_bilgi=$db->listele("form","*","id=?",array($id));
                if (isset($_POST["guncelle"])) {

                    if (empty($_POST["baslik"])) {
                        warning_alert("Tüm alanları doldurunuz");
                    } else {
                        if($_POST["baslik"]!=$dokuman_bilgi[0]["baslik_id"])
                        {
                            $dokuman_bilgi2=$db->listele("form","*","baslik_id=? AND id<>?",array($_POST["baslik"],$id));
                            if(count($dokuman_bilgi2)==0)
                            {
                                $trh = date("Y-m-d H:i:s");
                                $db->ekle("deg_bilgi", "tarih,ip,kul_id", "?,?,?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                                $deg_bilgi = $db->listele("deg_bilgi", "*", "tarih=? AND ip=? AND kul_id=?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                                $guncelleme_sonuc = $db->guncelle("form", "baslik_id=?,deg_bilgi=?", array($_POST["baslik"], $deg_bilgi[0]["id"],$id), "id=?");
                                success_alert("Başarılı bir şekilde güncellendi");
                            }
                            else
                            {
                                warning_alert("Seçilen Başlığa ait form bulunmaktadır");
                            }

                        }
                        else
                        {
                            warning_alert("Başarılı bir şekilde güncellendi");
                        }

                    }
                }



                ?>
                <section class="content">
                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title"> Form Başlık Seçimi Güncelleme</h3>
                            <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">

                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="row" style="font-size: 16px;">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Başlık Seçiniz</label>
                                            <select class="form-control select2" style="width: 100%;" name="baslik" id="baslik">
                                                <?php
                                                $form_baslik_liste = $db->listele("form_basliklari", "*", "durum=?", array(1));
                                                if(count($form_baslik_liste)>0)
                                                {
                                                    foreach($form_baslik_liste as $d)
                                                    {
                                                        $ek="";
                                                        if($d["id"]==$dokuman_bilgi["baslik_id"])
                                                            {
                                                                $ek="selected";
                                                            }
                                                        $form_baslik_liste = $db->listele("form", "*", "baslik_id=?", array($d["id"]));
                                                        if(count($form_baslik_liste)==0)
                                                        {
                                                            echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["baslik"].'</option>';
                                                        }

                                                    }
                                                    ?>

                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>


                                    </div>


                                    <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                        <input type="submit" name="guncelle" value="Güncelle" class="btn btn-primary btn-block" style="font-size: large">
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>



                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->

                    </div>

                </section>
                <?php
                break;
            case "2":
                $id=coz($_GET["id"]);
                $dokuman_bilgi3=$db->listele("form","*","id=?",array($id));
                if (isset($_POST["guncelle2"]))
                {
                    if (!isset($_FILES["form_dosyasi"]["name"]) || yasakli_kontrol($_FILES["form_dosyasi"]["name"])) {
                        warning_alert("Tüm alanları doldurunuz");
                    } else {
                        $uzantilar_kabul=array("xls","xlsx","doc","docx","pdf");
                            $boyut=$_FILES["form_dosyasi"]["size"];
                            $file_name_array=explode(".",$_FILES["form_dosyasi"]["name"]);
                            $uzanti=end($file_name_array);
                            $prefix = "formlar";
                            if(in_array($uzanti,$uzantilar_kabul)) {
                                $dosyalar = glob($prefix . "\*.*");
                                do {
                                    $bugun = Date("Y-m-dTH-i-s");
                                    $fulldosya = $prefix . '/' . $bugun . "." . $uzanti;
                                } while (in_array($fulldosya, $dosyalar));

                                $fulldosya = $prefix . '/' . basename($bugun . "." . $uzanti);
                                if (move_uploaded_file($_FILES["form_dosyasi"]["tmp_name"], $fulldosya) > 0)
                                {

                                    $trh = date("Y-m-d H:i:s");
                                    $db->ekle("deg_bilgi", "tarih,ip,kul_id", "?,?,?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                                    $deg_bilgi = $db->listele("deg_bilgi", "*", "tarih=? AND ip=? AND kul_id=?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                                    $guncelleme_sonuc = $db->guncelle("form", "dokuman_adresi=?,deg_bilgi=?", array($fulldosya, $deg_bilgi[0]["id"],$id), "id=?");
                                    success_alert("Başarılı bir şekilde güncellendi");
                                }
                            }

                    }
                }



                ?>
                <section class="content">
                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title"> Form Güncelleme</h3>
                            <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">

                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                <div class="row" style="font-size: 16px;">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Form Dosyası</label>
                                            <input type="file" name="form_dosyasi" style="form-control">
                                        </div>
                                    </div>


                                    <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                        <input type="submit" name="guncelle2" value="Güncelle" class="btn btn-primary btn-block" style="font-size: large">
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>



                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->

                    </div>

                </section>
                <?php
                break;
        }
    }
    else
    {


        ?>

        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Form Ekleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php
                    if(isset($_POST["kaydet"]) )
                    {
                        if(empty($_POST["baslik"]) || !isset($_FILES["form_dosyasi"]["name"]) || yasakli_kontrol($_FILES["form_dosyasi"]["name"]))
                        {
                            warning_alert("Tüm alanları doldurunuz");
                        }


                        else
                        {
                            $uzantilar_kabul=array("xls","xlsx","doc","docx","pdf");
                            $boyut=$_FILES["form_dosyasi"]["size"];
                            $file_name_array=explode(".",$_FILES["form_dosyasi"]["name"]);
                            $uzanti=end($file_name_array);
                            $prefix = "formlar";
                            if(in_array($uzanti,$uzantilar_kabul)) {
                                $dosyalar = glob($prefix."\*.*");
                                do {
                                    $bugun = Date("Y-m-dTH-i-s");
                                    $fulldosya = $prefix .'/'. $bugun . "." . $uzanti;
                                } while (in_array($fulldosya, $dosyalar));

                                $fulldosya = $prefix .'/'. basename($bugun . "." . $uzanti);
                                if (move_uploaded_file($_FILES["form_dosyasi"]["tmp_name"], $fulldosya) > 0) {

                                    $dokuman_bilgi=$db->listele("form","*","baslik_id=? AND durum=?",array($_POST["baslik"],1));
                                    if(count($dokuman_bilgi)==0)
                                    {
                                        $trh=date("Y-m-d H:i:s");
                                        $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                        $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                        $ekleme_sonuc=$db->ekle("form","baslik_id,dokuman_adresi,kayit_bilgi,durum","?,?,?,?",array($_POST["baslik"],$fulldosya,$kayit_bilgi[0]["id"],1));
                                        if($ekleme_sonuc==1)
                                        {
                                            success_alert("Başarılı bir şekilde kayıt edildi.");
                                        }
                                        else
                                        {
                                            red_alert("Kayıt Hatası");
                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Başlığa ait form bulunmaktadır.");
                                    }

                                }
                            }

                        }
                    }
                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                        <div class="row" style="font-size: 16px;">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Başlık Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="baslik" id="baslik">
                                        <?php
                                        $form_baslik_liste = $db->listele("form_basliklari", "*", "durum=?", array(1));
                                        if(count($form_baslik_liste)>0)
                                        {
                                            foreach($form_baslik_liste as $d)
                                            {

                                                 $form_baslik_liste = $db->listele("form", "*", "baslik_id=? AND durum=?", array($d["id"],1));
                                                 if(count($form_baslik_liste)==0)
                                                 {
                                                     echo '<option value="'.$d["id"].'">'.$d["baslik"].'</option>';
                                                 }

                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>


                            </div>
                            <div class="col-md-12">
                            <div class="form-group">
                                <label>Form Dosyası</label>
                                <input type="file" name="form_dosyasi" style="form-control">
                            </div>
                        </div>


                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <input type="submit" name="kaydet" value="Kaydet" class="btn btn-primary btn-block" style="font-size: large">
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>



                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    ?>
    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Form Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>

                        <th>Form Başlığı</th>
                        <th>Form İndir</th>
                        <th>Başlık Güncelle</th>
                        <th>Dosya Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $prosedur_dokuman_bilgi=$db->listele("form","*","durum=?",array(1));

                    if(count($prosedur_dokuman_bilgi)>0)
                    {
                        foreach($prosedur_dokuman_bilgi as $st)
                        {


                            $baslik_bilgi_dizi=$db->listele("form_basliklari","*","id=?",array($st["baslik_id"]));


                            echo '<tr>';


                            echo '<td>'.$baslik_bilgi_dizi[0]["baslik"].'</td>';
                            echo '<td><a href="'.$st["dokuman_adresi"].'">İndir</a></td>';

                            echo '<td><a class="btn btn-link guncelle_link"  href="form_ekleme.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link guncelle_link"  href="form_ekleme.php?islem=2&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Form Başlığı</th>
                        <th>Form İndir</th>
                        <th>Başlık Güncelle</th>
                        <th>Dosya Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="modal fade" id="sil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Formu Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary silevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="sonuc_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme Sonucu</h4>
            </div>
            <div class="modal-body" id="ss">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary kapat">Kapat</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $("document").ready(function(){
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=form_sil",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="form_ekleme.php";
                        })

                    }

                })
            })
        })

    });

</script>



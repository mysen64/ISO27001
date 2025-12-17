<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Birimdeki Kullanıcıları Taşıma Alanı
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"></li>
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
                if (isset($_POST["guncelle2"])) {

                    if (empty($_FILES["form_dosyasi"]) || yasakli_kontrol($_FILES["form_dosyasi"])) {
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

                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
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
                        if(empty($_POST["birim"]) || empty($_POST["birim2"]))
                        {
                            warning_alert("Tüm alanları doldurunuz");
                        }


                        else
                        {
                                       $kullanicilar=$db->listele("kullanici","*","birim=?",array($_POST["birim"]));
                                       if(count($kullanicilar)>0)
                                       {
                                           foreach ($kullanicilar as $kullanici)
                                           {
                                               $db->guncelle("kullanici","birim=?",array($_POST["birim2"],$kullanici["id"]),"id=?");
                                           }
                                       }

                                            success_alert("Başarılı bir şekilde kullanıcı güncellendi.");
                                }
                            }

                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                        <div class="row" style="font-size: 16px;">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Taşınacak Birim Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $birimkontrol = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birimkontrol)>0)
                                        {
                                            foreach($birimkontrol as $d)
                                            {
                                                if(!empty($d["ust_birim_id"]))
                                                {
                                                    $birimkontrol2 = $db->listele("birim", "*", "id=?", array($d["ust_birim_id"]));
                                                    $ust_birim_adi=$birimkontrol2[0]["adi"]."/";
                                                }
                                                else
                                                {
                                                    $ust_birim_adi="";
                                                }

                                                echo '<option value="'.$d["id"].'">'.$ust_birim_adi.$d["adi"].'</option>';
                                            }

                                        }

                                        ?>


                                    </select>
                                </div>


                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hedef Birim Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim2" id="birim2">
                                        <?php
                                        $birimkontrol3 = $db->listele("birim", "*", "durum=?", array(1));
                                        if(count($birimkontrol3)>0)
                                        {
                                            foreach($birimkontrol3 as $d)
                                            {
                                                if(!empty($d["ust_birim_id"]))
                                                {
                                                    $birimkontrol4 = $db->listele("birim", "*", "id=?", array($d["ust_birim_id"]));
                                                    $ust_birim_adi2=$birimkontrol4[0]["adi"]."/";
                                                }
                                                else
                                                {
                                                    $ust_birim_adi2="";
                                                }

                                                echo '<option value="'.$d["id"].'">'.$ust_birim_adi2.$d["adi"].'</option>';
                                            }

                                        }
                                        ?>
                                    </select>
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



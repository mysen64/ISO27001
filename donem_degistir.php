<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Aktif Dönem Değiştir
            <small> Aktif Dönem Değiştirme</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Aktif Dönem Değiştirme</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]))
    {
        switch($_GET["islem"])
        {
            case "1":
                $id=coz($_GET["id"]);
                $dokuman_bilgi=$db->listele("elkitabi_dokuman","*","id=?",array($id));
                if (isset($_POST["guncelle"])) {
                    $icerik = htmlspecialchars(trim($_POST["icerik"]));
                    $revizyon_no = guvenlik(trim($_POST["revizyon_no"]));
                    $revizyon_tarihi = date("Y-m-d", strtotime(trim($_POST["revizyon_tarih"])));
                    if (empty($icerik) || empty($revizyon_no) || empty($revizyon_tarihi)) {
                        warning_alert("Tüm alanları doldurunuz");
                    } else {

                        $trh = date("Y-m-d H:i:s");
                        $db->ekle("deg_bilgi", "tarih,ip,kul_id", "?,?,?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["kul_id"]));
                        $deg_bilgi = $db->listele("deg_bilgi", "*", "tarih=? AND ip=? AND kul_id=?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["kul_id"]));
                        $guncelleme_sonuc = $db->guncelle("elkitabi_dokuman", "icerik=?,revizyon_no=?,revizyon_tarih=?,deg_bilgi=?", array($icerik, $revizyon_no, $revizyon_tarihi, $deg_bilgi[0]["id"], $id), "id=?");
                        if ($guncelleme_sonuc == 1) {
                            $ekleme_sonuc = $db->ekle("elkitabi_dokuman_revizyon", "dokuman_id,dokuman_no,yayin_tarihi,hazirlayan,onaylayan,icerik,birim_id,donem_id,kayit_bilgi,durum,revizyon_no,revizyon_tarih", "?,?,?,?,?,?,?,?,?,?,?,?", array($dokuman_bilgi[0]["id"], $dokuman_bilgi[0]["dokuman_no"], $dokuman_bilgi[0]["yayin_tarihi"], $dokuman_bilgi[0]["hazirlayan"], $dokuman_bilgi[0]["onaylayan"], $dokuman_bilgi[0]["icerik"], $dokuman_bilgi[0]["birim_id"], $dokuman_bilgi[0]["donem_id"], $dokuman_bilgi[0]["kayit_bilgi"], 1, $dokuman_bilgi[0]["revizyon_no"], $dokuman_bilgi[0]["revizyon_tarih"]));
                            if ($ekleme_sonuc == 1) {
                                success_alert("Başarılı bir şekilde güncellendi.");
                            } else {
                                red_alert("Güncelleme Hatası");
                            }
                        } else {
                            red_alert("Güncelleme Hatası");
                        }


                    }
                }



                ?>
                <section class="content">
                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title">Prosedür Dökümanı Güncelleme</h3>
                            <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">

                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="row" style="font-size: 16px;">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Revizyon No</label>
                                            <input type="text" class="form-control" name="revizyon_no">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Revizyon Tarihi</label>
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" class="form-control pull-right date-pickerr" id="revizyon_tarih" name="revizyon_tarih" value="<?php echo date("d.m.Y");?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Prosedür  İçeriği</label>
                                            <textarea id="editor1" name="icerik" rows="100" cols="80"><?php echo htmlspecialchars_decode($dokuman_bilgi[0]["icerik"]);?></textarea>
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
        }
    }
    else
    {

        ?>

        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Aktif Dönem Değiştirme</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php
                    if(isset($_POST["kaydet"]))
                    {

                        if(empty($_POST["donem"]))
                        {
                            warning_alert("Tüm alanları doldurunuz");
                        }
                        else
                        {
                            $donem_bilgi=$db->listele("donem_bilgi","*","donem=?",array($_POST["donem"]));
                            if(count($donem_bilgi)==0)
                            {
                                if($_POST["aktifpasif"])
                                {
                                    $snccc=$db->guncelle("donem_bilgi","durum=?",array(0),null);
                                }

                                $bdate = $_POST['donem']."-01-01";
                                $bas_tarih = date('Y-m-d', strtotime($bdate));
                                $bidate = $_POST['donem']."-12-31";
                                $bitis_tarih = date('Y-m-d', strtotime($bidate));
                                $ekleme_sonuc=$db->ekle("donem_bilgi","donem,bas_tarih,bitis_tarih,durum","?,?,?,?",
                                    array($_POST["donem"],$bas_tarih,$bitis_tarih,$_POST["aktifpasif"]));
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
                                warning_alert("Dönem Kayıtlıdır");
                            }
                        }
                    }
                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row" style="font-size: 16px;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Dönem Ekle</label>
                                    <input type="text" name="donem" class="form-control" data-inputmask="&quot;mask&quot;: &quot;9999&quot;" data-mask="">
                                    <small>Aktif Dönem için Yılı yazınız. Örnek: 2022</small>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Aktif Dönem Durumu</label>
                                    <select class="form-control select2" style="width: 100%;" name="aktifpasif" id="aktifpasif">
                                    <option value="1">Aktif Dönem</option>
                                        <option value="0">Pasif Dönem</option>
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

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Dönem Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>

                        <th>Dönem</th>
                        <th>Durumu</th>
                        <th>Aktif Yap</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $donem_bilgi=$db->listele("donem_bilgi","*",null,null);

                    if(count($donem_bilgi)>0)
                    {
                        foreach($donem_bilgi as $db)
                        {




                            echo '<tr>';

                            echo '<td>'.$db["donem"].'</td>';
                            if($db["durum"]==1)
                            {
                                echo  '<td><span class="badge bg-green-active">AKTİF</span></td>';

                            }
                            else
                            {
                                echo  '<td><span class="badge">PASİF</span></td>';
                            }

                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($db["id"]).'"><i class="fa fa-pencil-square" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>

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
                <h4 class="modal-title">Akitleştirme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Dönemi aktifleştirmek İstiyor musunuz?</p>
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
                    url:"sil.php?islem=donem_aktif_yap",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="donem_degistir.php";
                        })

                    }

                })
            })
        })
        $('[data-mask]').inputmask();
        $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    });

</script>


<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Kullanıcı Görevi İşlemleri
            <small>  Kullanıcı Görevi İşlemleriPaneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Kullanıcı Görevi</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);


        if (isset($_POST["guncelle"])) {
            if (empty($_POST["bgys_hedef"]) || empty($_POST["hedef_deger"]) || empty($_POST["sorumlu"]) || empty($_POST["termin"]) || empty($_POST["kaynak"]) || empty($_POST["degerlendirme"]) || empty($_POST["sonuc"]) || empty($_POST["hazirlayan"]) | empty($_POST["onaylayan"])) {
                red_alert("Lütfen tüm alanları doldurunuz");
            } else {
                $bgys_hedef = guvenlik($_POST["bgys_hedef"]);

                $hedef_deger = guvenlik($_POST["hedef_deger"]);

                $kaynak = guvenlik($_POST["kaynak"]);

                $degerlendirme = guvenlik($_POST["degerlendirme"]);


                $surec_kontrol = $db->listele("hedef", "*", "bgyshedefi=? AND durum=? AND id<>?", array($bgys_hedef, 1,$id));
                if (count($surec_kontrol) == 0) {
                    $trh = date("Y-m-d H:i:s");
                    $db->ekle("deg_bilgi", "tarih,ip,kul_id", "?,?,?", array($trh, $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                    $kayit_bilgi = $db->listele("deg_bilgi", "*", "tarih=? AND ip=? AND kul_id=?", array(date("Y-m-d H:i:s"), $_SERVER["REMOTE_ADDR"], $_SESSION["kullanici_bilgi"]["user_id"]));
                    if (count($kayit_bilgi) > 0) {

                        $ekleme_sonuc = $db->guncelle("hedef", "bgyshedefi=?,hedef_deger=?,sorumlu=?,termintarihi=?,kaynak=?,degerlendirme=?,sonuc=?,hazirlayan=?,onaylayan=?,kayit_bilgi=?,durum=?",
                            array($bgys_hedef, $hedef_deger, $_POST["sorumlu"], $_POST["termin"] . " " . $_POST["termin2"], $kaynak, $degerlendirme, $_POST["sonuc"], $_POST["hazirlayan"], $_POST["onaylayan"], $kayit_bilgi[0]["id"], 1,$id),"id=?");

                        if ($ekleme_sonuc == 0) {
                            red_alert("Hedef güncellenemedi");
                        } else {
                            success_alert("Hedef başarılı bir şekilde güncellendi");
                        }
                    }

                } else {
                    warning_alert("Aynı isimde kayıtlı bgys hedefi bulunmaktadır.");
                }

            }
        }


        $hedef_bilgi_dizi=$db->listele("hedef","*","id=?",array($id));
        if(count($hedef_bilgi_dizi)>0)
        {
            $bgyshedefi=$hedef_bilgi_dizi[0]["bgyshedefi"];
            $hedef_deger=$hedef_bilgi_dizi[0]["hedef_deger"];
            $sorumlusu=$hedef_bilgi_dizi[0]["sorumlu"];
            $termintarihi_dizi=explode(" ",$hedef_bilgi_dizi[0]["termintarihi"]);
            $kaynak=$hedef_bilgi_dizi[0]["kaynak"];
            $degerlendirme=$hedef_bilgi_dizi[0]["degerlendirme"];
            $sonuc=$hedef_bilgi_dizi[0]["sonuc"];
            $hazirlayan=$hedef_bilgi_dizi[0]["hazirlayan"];
            $onaylayan=$hedef_bilgi_dizi[0]["onaylayan"];
        }



        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Hedef Güncelleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>BGYS Hedefi </label>
                                    <textarea name="bgys_hedef" class="form-control" style="width: 100%;"><?php echo $bgyshedefi;?></textarea>
                                </div>
                            </div>
                            <!-- /.col -->

                            <!-- /.col -->
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hedef Değer:</label>
                                    <input type="text" name="hedef_deger" class="form-control" style="width: 100%;" value="<?php echo $hedef_deger;?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Sorumlu:</label>
                                    <select class="form-control select2" style="width: 100%;" name="sorumlu" id="sorumlu">

                                        <?php
                                        $tehdit_kontrol = $db->listele("kullanici", "*", "durum=?", array(1));
                                        if(count($tehdit_kontrol)>0)
                                        {
                                            foreach($tehdit_kontrol as $d)
                                            {
                                                $ek="";
                                                if($sorumlusu==$d["id"])
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["isim"].' '.$d["soyisim"].'</option>';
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
                                    <label>Termin Tarihi</label>
                                    <div class="row">
                                        <div class="col-md-6"> <input type="number" step="0.5" min="0" name="termin" id="termin" value="<?php echo $termintarihi_dizi[0];?>" class="form-control" style="width: 100%;"></div>
                                        <div class="col-md-6"><select class="form-control" name="termin2" >
                                                <?php
                                                $deger=array("yil","ay","gun");
                                                $deger2=array("Yıl","Ay","Gün");
                                                foreach($deger as $key=>$d)
                                                {
                                                    $ek="";
                                                    if(trim($termintarihi_dizi[1])==$d)
                                                    {
                                                        $ek="selected";
                                                    }
                                                    echo ' <option value="'.$d.'" '.$ek.'>'.$deger2[$key].'</option>';
                                                }
                                                ?>

                                            </select></div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kaynak</label>
                                    <input id="kaynak" name="kaynak" type="text" class="tags" value="<?php echo $kaynak;?>">
                                    <small>Her kaynaktan sonra ENTER tuşuna basın.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label> Değerlendirme</label>
                                <textarea name="degerlendirme" class="form-control" style="width: 100%;"><?php echo $degerlendirme;?></textarea>
                            </div>
                            <!-- /.col -->
                        </div>
                        <div class="row">
                            <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                <label> Sonuç</label>
                                <input type="text" id="sonuc" name="sonuc" value="<?php echo $sonuc;?>">
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Hazırlayan:</label>
                                    <select class="form-control select2" style="width: 100%;" name="hazirlayan" id="hazirlayan">

                                        <?php
                                        $tehdit_kontrol = $db->listele("kullanici", "*", "durum=?", array(1));
                                        if(count($tehdit_kontrol)>0)
                                        {
                                            foreach($tehdit_kontrol as $d)
                                            {
                                                $ek2="";
                                                if($d["id"]==$hazirlayan)
                                                {
                                                    $ek2="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek2.'>'.$d["isim"].' '.$d["soyisim"].'</option>';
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
                                    <label>Onaylayan:</label>
                                    <select class="form-control select2" style="width: 100%;" name="onaylayan" id="onaylayan">

                                        <?php
                                        $tehdit_kontrol = $db->listele("kullanici", "*", "durum=?", array(1));
                                        if(count($tehdit_kontrol)>0)
                                        {
                                            $ek3="";
                                            if($d["id"]==$onaylayan)
                                            {
                                                $ek3="selected";
                                            }
                                            foreach($tehdit_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'" '.$ek3.'>'.$d["isim"].' '.$d["soyisim"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }


                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col -->
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle" class="btn btn-warning btn-block" value="Güncelle">
                            </div>
                        </div>
                    </form>
                    <div class="callout callout-info sonuc hidden">
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    else if(isset($_GET["islem"]) && $_GET["islem"]=="2" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
    }
    else
    {
        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Kullanıcı Görevi Ekleme Alanı</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <?php
                            for($i=0;$i<10;$i++)
                            {
                                ?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>BGYS Hedefi </label>
                                        <input type="text" name="gorevler[]" class="form-control">
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                            <!-- /.col -->

                            <!-- /.col -->
                        </div>


                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
                            </div>
                        </div>
                    </form>

                    <?php
                    if(isset($_POST["kaydet"]))
                    {
                        if(count($_POST["gorevler"])==0)
                        {
                            red_alert("Lütfen tüm alanları doldurunuz");
                        }
                        else
                        {
                            $uyari="";
                            foreach($_POST["gorevler"] as $g)
                            {
                                if(!empty($g))
                                {
                                    $gorev=guvenlik($g);
                                    $gorev_kontrol=$db->listele("gorev","*","gorev=? AND durum=?",array($gorev,1));
                                    if(count($gorev_kontrol)>0)
                                    {
                                        $uyari.='<p><b>'.$gorev.'</b> Görevi kayıtlıdır.</p>';
                                    }
                                }
                            }


                            $surec_kontrol=$db->listele("hedef","*","bgyshedefi=? AND durum=?",array($bgys_hedef,1));
                            if(count($surec_kontrol)==0)
                            {
                                $trh=date("Y-m-d H:i:s");
                                $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                if(count($kayit_bilgi)>0)
                                {
                                    $ekleme_sonuc=$db->ekle("hedef","birim_id,donem_id,bgyshedefi,hedef_deger,sorumlu,termintarihi,kaynak,degerlendirme,sonuc,hazirlayan,onaylayan,kayit_bilgi,durum","?,?,?,?,?,?,?,?,?,?,?,?,?",
                                        array(1,$_SESSION["kullanici_bilgi"]["donem_id"],$bgys_hedef,$hedef_deger,$_POST["sorumlu"],$_POST["termin"]." ".$_POST["termin2"],$kaynak,$degerlendirme,$_POST["sonuc"],$_POST["hazirlayan"],$_POST["onaylayan"],$kayit_bilgi[0]["id"],1));
                                    if($ekleme_sonuc==0)
                                    {
                                        red_alert("Hedef eklenemedi");
                                    }
                                    else
                                    {
                                        success_alert("Hedef başarılı bir şekilde eklendi");
                                    }
                                }

                            }
                            else
                            {
                                warning_alert("Aynı isimde jkayıtlı bgys hedefi bulunmaktadır.");
                            }

                        }
                    }
                    ?>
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
                <h3 class="box-title">Hedef Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Dönem</th>
                        <th>BGYS Hedefi</th>
                        <th>Hedef Değeri</th>
                        <th>Sorumlusu</th>
                        <th>Termin Tarihi</th>
                        <th>Kaynak</th>
                        <th>Değerlendirme</th>
                        <th>Sonuç</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $hedef_tablo=$db->listele("hedef","*","durum=? AND donem_id=?",array(1,$_SESSION["kullanici_bilgi"]["donem_id"]));
                    if(count($hedef_tablo)>0)
                    {
                        foreach($hedef_tablo as $st)
                        {
                            $sorumlu_bilgi=$db->listele("kullanici","*","id=?",array($st["sorumlu"]));

                            echo '<tr>';
                            echo '<td>'.$_SESSION["kullanici_bilgi"]["donem_id"].'</td>';
                            echo '<td>'.$st["bgyshedefi"].'</td>';
                            echo '<td>'.$st["hedef_deger"].'</td>';
                            echo '<td>'.$sorumlu_bilgi[0]["isim"].' '.$sorumlu_bilgi[0]["soyisim"].'</td>';
                            echo '<td>'.$st["termintarihi"].'</td>';
                            echo '<td>'.$st["kaynak"].'</td>';
                            echo '<td>'.$st["degerlendirme"].'</td>';
                            echo '<td>'.$st["sonuc"].'</td>';
                            echo '<td><a class="btn btn-link" href="hedef.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                            echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }
                    ?>

                    </tbody>
                    <tfoot>
                    <tr>
                        <th>Dönem</th>
                        <th>BGYS Hedefi</th>
                        <th>Hedef Değeri</th>
                        <th>Sorumlusu</th>
                        <th>Termin Tarihi</th>
                        <th>Kaynak</th>
                        <th>Değerlendirme</th>
                        <th>Sonuç</th>
                        <th>Güncelle</th>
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
                <p>Hedefi Silmek İstiyor musunuz?</p>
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
                    url:"sil.php?islem=hedef",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="hedef.php";
                        })

                    }

                })
            })
        })

    });

</script>
<script type="text/javascript">

    $(function() {

        $('#kaynak').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
        $('#sonuc').monthpicker();

    });

</script>
<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Görev Ataması
            <small> Görev Atama Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Görev Atama işlemleri</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="1" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $gorev_bilgi=$db->listele("kullanici_gorevleri","*","id=?",array($id));
        $gorev_tarihi=date("Y/m/d",strtotime($gorev_bilgi[0]["bas_tarihi"]))." - ".date("Y/m/d",strtotime($gorev_bilgi[0]["bitis_tarihi"]));
        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Görev Güncelleme Alanı</h3>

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
                                    <label>Görev Türü</label>

                                    <select class="form-control select2" style="width: 100%;" name="gorev" id="gorev">
                                        <?php
                                        $gorev_turu_kontrol = $db->listele("gorev_turleri", "*", "durum=?", array(1));
                                        if(count($gorev_turu_kontrol)>0)
                                        {
                                            foreach($gorev_turu_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$gorev_bilgi[0]["gorev_turu"])
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["gorev"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Menüsü</label>

                                    <select class="form-control select2" style="width: 100%;" name="menu" id="menu">
                                        <?php
                                        $menu_liste_kontrol = $db->listele("menu_liste", "*", "durum=?", array(1));
                                        if(count($menu_liste_kontrol)>0)
                                        {
                                            foreach($menu_liste_kontrol as $d)
                                            {
                                                $ek="";
                                                if($d["id"]==$gorev_bilgi[0]["gorev_menu"])
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["menu_adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Görev Tarih Aralığı</label>

                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <input type="text" class="form-control pull-right" id="reservation" name="tarih" value="<?php echo $gorev_tarihi;?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Açıklaması</label>
                                    <textarea name="aciklama" class="form-control" rows="5"><?php echo $gorev_bilgi[0]["aciklama"];?></textarea>
                                </div>
                            </div>




                            <!-- /.col -->
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle" class="btn btn-success btn-block" value="Güncelle">
                            </div>
                        </div>
                    </form>
                    <?php
                    if(isset($_POST["guncelle"]))
                    {
                        if((!empty($_POST["aciklama"])) && (!empty($_POST["tarih"])) && (!empty($_POST["gorev"]))&& (!empty($_POST["menu"])))
                        {
                            $tarihler=explode("-",$_POST["tarih"]);
                            $baslangic_tarihi=trim($tarihler[0]);
                            $bitis_tarihi=trim($tarihler[1]);

                            $trh=date("Y-m-d H:i:s");
                            $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            if(count($kayit_bilgi)>0)
                            {
                                $kb=$kayit_bilgi[0]["id"];
                            }

                            $aciklama=guvenlik(trim($_POST["aciklama"]));
                            $sonuc_ekleme=$db->guncelle("kullanici_gorevleri","gorev_turu=?,aciklama=?,gorev_menu=?,bas_tarihi=?,bitis_tarihi=?,deg_bilgi=?",array($_POST["gorev"],$aciklama,$_POST["menu"],$baslangic_tarihi,$bitis_tarihi,$kb,$id),"id=?");
                            if($sonuc_ekleme==1)
                            {
                                echo success_alert("Başarılı bir şekilde gorev güncellendi");
                            }
                            else
                            {
                                echo red_alert("Görev güncellenemedi");
                            }

                        }
                        else
                        {
                            echo red_alert("Lütfen Tüm alanları doldurunuz");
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
    else if(isset($_GET["islem"]) && $_GET["islem"]=="2" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $gorev_bilgi=$db->listele("kullanici_gorevleri_kul_gorev","*","gorev_id=? AND durum=?",array($id,1));

        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Göreve Atanan Kullanıcı Güncelleme Alanı</h3>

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
                                    <label>Birimler</label>
                                    <select class="form-control select2" style="width: 100%;" name="birim" id="birim">
                                        <?php
                                        $birim_kontrol = $db->listele("birim", "*", "durum=? AND ust_birim_id>?", array(1,0));
                                        if(count($birim_kontrol)>0)
                                        {
                                            foreach($birim_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.birim_hiyerarsi_yazdir($db,$d["id"]).'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col -->
                            <div class="col-md-12" id="kullanici_alani">
                                <div class="form-group">
                                    <label>Göreve Atanacak Kullanıcı Seçimi</label>

                                    <select class="form-control select2" style="width: 100%;" name="kullanici[]" id="kullanici" multiple>
                                        <?php
                                        if(count($gorev_bilgi)>0)
                                        {
                                            foreach($gorev_bilgi as $gb)
                                            {
                                                $kullanici_kontrol = $db->listele("kullanici", "*", "id=?", array($gb["kullanici"]));
                                                echo '<option value="'.$kullanici_kontrol[0]["id"].'" selected>'.$kullanici_kontrol[0]["isim"].' '.$kullanici_kontrol[0]["soyisim"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col -->





                            <!-- /.col -->
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="guncelle2" class="btn btn-success btn-block" value="Güncelle">
                            </div>
                        </div>
                    </form>
                    <?php
                    if(isset($_POST["guncelle2"]))
                    {
                        $ksira=0;
                        foreach ($_POST["kullanici"] as $kkk)
                        {
                            $ksira++;
                        }
                        if($ksira>0)
                        {
                            $guncelleme_sonuc_sifir=$db->guncelle("kullanici_gorevleri_kul_gorev","durum=?",array(0,$id),"gorev_id=?");
                            if($guncelleme_sonuc_sifir==1)
                            {
                                foreach ($_POST["kullanici"] as $kkk)
                                {
                                    $ekleme_sonuc=$db->ekle("kullanici_gorevleri_kul_gorev","gorev_id,kullanici,durum","?,?,?",array($id,$kkk,1));
                                    if($ekleme_sonuc)
                                    {
                                        echo success_alert("Başarılı bir şekilde kullanıcı eklendi");
                                    }
                                }

                            }
                            else
                            {
                                echo red_alert("Hata!!");
                            }
                        }
                        else
                        {
                            echo red_alert("Kullanıcı seçiniz");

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
    else
    {
        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Görev Türü Ekleme</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php
                    $sql=$db->prepare("SHOW TABLES ");
                    $sql->execute();
                    $ttt=$sql->fetchAll(PDO::FETCH_ASSOC);

                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Türü</label>
                                    <input type="text" name="tur" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kontrol tablosu</label>
                                    <select class="form-control select2" name="tablo">
                                        <?php
                                        if(count($ttt)>0)
                                        {
                                            foreach ($ttt as $t)
                                            {
                                                echo '<option value="'.$t["Tables_in_bgys_gsb"].'">'.$t["Tables_in_bgys_gsb"].'</option>';
                                            }
                                        }
                                        ?> 
                                    </select>
                                    
                                </div>
                            </div>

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
                        if((!empty($_POST["tur"])) && (!empty($_POST["tablo"])))
                        {
                                $gorev_kontrol=$db->listele("gorev_turleri","*","gorev=? AND durum=?",array($_POST["tur"],1));
                                if(count($gorev_kontrol)==0)
                                {

                                    $sonuc_ekleme = $db->ekle("gorev_turleri", "gorev,tablo,durum", "?,?,?", array($_POST["tur"],$_POST["tablo"],1));

                                }
                                else
                                {
                                    echo red_alert("Görev Türü kayıtlıdır");
                                }




                        }
                        else
                        {
                            echo red_alert("Lütfen Tüm alanları doldurunuz");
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
                <h3 class="box-title">Görev Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Tür</th>
                        <th>Tablo</th>

                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $gorev_tablo=$db->listele("gorev_turleri","*","durum=?",array(1));
                    if(count($gorev_tablo)>0)
                    {
                        foreach($gorev_tablo as $st)
                        {
                            echo '<tr>';
                            echo '<td>'.$st["gorev"].'</td>';
                            echo '<td>'.$st["tablo"].'</td>';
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
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Görevi Silmek İstiyor musunuz?</p>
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
                    url:"sil.php?islem=gorev",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="gorev_ata.php";
                        })

                    }

                })
            })
        })

    });


    $("#birim").change(function(){
        $.ajax({
            url:"ajaxislemler.php?islem=kullanicibirimgetir",
            data:"birimid="+$("#birim").val(),
            method:"POST",
            success:function(e)
            {
                $("#kullanici_alani #kullanici").html();
                $("#kullanici_alani #kullanici").html(e);
            }

        })
    });
    $(".sec").click(function(){
        var ana_id= $(this).attr("value");
        $("[v-ust="+ana_id+"]").prop('checked', this.checked);


    });
    $(".sec2").click(function(){
        var ana_id= $(this).attr("value");
        $("[v-ust2="+ana_id+"]").prop('checked', this.checked);


    });
    $(".tumunusec").click(function(){
        $(".madde").prop('checked', this.checked);
        $(".madde2").prop('checked', this.checked);
    });
    $(".standartsec").click(function(){
        $(".madde").prop('checked', this.checked);

    });
    $(".ekasec").click(function(){
        $(".madde2").prop('checked', this.checked);
    });
    //daterangepicker.js

    $(function() {

        function cb(start, end) {
            $('#reservation span').html(start.format('MMMM D') + ' - ' + end.format('MMMM D'));
        }
        cb(moment().subtract(29, 'days'), moment());

        $('#reservation').daterangepicker({
            "timePicker24Hour": true,
            "opens": "left",
            "applyClass": "btn btn-xs btn-default",
            "cancelClass": "btn btn-xs btn-link",
            ranges: {
                'Bugün': [moment(), moment()],
                'Dün': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Son 7 gün': [moment().subtract(6, 'days'), moment()],
                'Son 30 gün': [moment().subtract(29, 'days'), moment()],
                'Bu ay': [moment().startOf('month'), moment().endOf('month')],
                'Geçen ay': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            "locale": {
                "format": "YYYY/MM/DD",
                "separator": " - ",
                "applyLabel": "Uygula",
                "cancelLabel": "Vazgeç",
                "fromLabel": "Dan",
                "toLabel": "a",
                "customRangeLabel": "Seç",
                "daysOfWeek": [
                    "Pt",
                    "Sl",
                    "Çr",
                    "Pr",
                    "Cm",
                    "Ct",
                    "Pz"
                ],
                "monthNames": [
                    "Ocak",
                    "Şubat",
                    "Mart",
                    "Nisan",
                    "Mayıs",
                    "Haziran",
                    "Temmuz",
                    "Ağustos",
                    "Eylül",
                    "Ekim",
                    "Kasım",
                    "Aralık"
                ],
                "firstDay": 1
            }
        }, cb);

    });
</script>
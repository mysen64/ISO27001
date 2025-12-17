<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Görev Türü Belirleme
            <small> Görev Türü Belirleme Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Görev Türü Belirleme işlemleri</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]) && $_GET["islem"]=="guncelle" && isset($_GET["id"]))
    {

        $id=coz($_GET["id"]);
        $gorev_bilgi=$db->listele("gorev_turleri","*","id=?",array($id));
        $baslik='';
        if(isset($gorev_bilgi[0]["gorev"]))
        {
            $baslik=$gorev_bilgi[0]["gorev"];
        }

        $aciklama='';
        if(isset($gorev_bilgi[0]["aciklama"]))
        {
            $aciklama=$gorev_bilgi[0]["aciklama"];
        }
        $gorev_menuler=$db->listele('gorev_menu','*','gorev_turu_id=? AND durum=?',array($id,1));
        $menuler_secili=array();
        if(count($gorev_menuler)>0)
        {
            foreach ($gorev_menuler as $grv)
            {
                $menuler_secili[]=$grv['menu_id'];
            }

        }

        ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Görev Türü Belirleme Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php
                    if(isset($_POST["guncelle"]))
                    {
                        if(!empty($_POST["baslik"]) && !empty($_POST["aciklama"]) && count($_POST["menuler"])>0)
                        {
                            $baslik_yeni=guvenlik($_POST["baslik"]);
                            $aciklama_yeni=guvenlik($_POST["aciklama"]);
                            $gorev_turleri_kontrol=$db->listele("gorev_turleri","*","gorev=? AND durum=? AND id<>?",array($baslik_yeni,1,$id));
                            if(count($gorev_turleri_kontrol)==0)
                            {
                                $db->guncelle("gorev_turleri","gorev=?,aciklama=?,deg_bilgi=?",array($baslik_yeni,$aciklama_yeni,deg_id_getir($db),$id),'id=?');
                                $db->guncelle('gorev_menu','durum=?',array(0,$id),'gorev_turu_id=?');
                                foreach($_POST["menuler"] as $menu_id)
                                {
                                    $db->ekle("gorev_menu","gorev_turu_id,menu_id,durum","?,?,?",array($id,$menu_id,1));
                                }
                                sweet_mesaj('BAŞARILI','sucess','Görev türü kaydedildi.','');

                            }
                            else
                            {
                                sweet_mesaj('UYARI','warning','Görev türü kayıtlıdır','');
                            }

                        }
                    }
                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Başlığı</label>
                                    <input type="text" name="baslik" class="form-control" value="<?php echo $baslik;?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Açıklama</label>
                                    <textarea name="aciklama" class="form-control"><?php echo $aciklama;?></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>İlgili Menüler</label>
                                    <select class="form-control select2" multiple name="menuler[]">
                                        <?php
                                        $menuler=$db->listele('menu_liste','*','durum>?',array(0));
                                        if(count($menuler)>0)
                                        {
                                            foreach($menuler as $menu)
                                            {
                                                $ek='';
                                                if(in_array($menu["id"],$menuler_secili))
                                                {
                                                    $ek='selected';
                                                }
                                                echo '<option value="'.$menu["id"].'" '.$ek.'>'.$menu["menu_adi"].'=>'.$menu["menu_link"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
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
                    <h3 class="box-title"> Görev Türü Belirleme Alanı</h3>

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
                                    <label>Görev Başlığı</label>
                                    <input type="text" name="baslik" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Açıklama</label>
                                    <textarea name="aciklama" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>İlgili Menüler</label>
                                    <select class="form-control select2" multiple name="menuler[]">
                                        <?php
                                        $menuler=$db->listele('menu_liste','*','durum>?',array(0));
                                        if(count($menuler)>0)
                                        {
                                            foreach($menuler as $menu)
                                            {
                                                echo '<option value="'.$menu["id"].'">'.$menu["menu_adi"].'=>'.$menu["menu_link"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>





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
                        if(!empty($_POST["baslik"]) && !empty($_POST["aciklama"]) && count($_POST["menuler"])>0)
                        {
                            $baslik_yeni=guvenlik($_POST["baslik"]);
                            $aciklama_yeni=guvenlik($_POST["aciklama"]);
                            $gorev_turleri_kontrol=$db->listele("gorev_turleri","*","gorev=? AND durum=?",array($baslik_yeni,1));
                            if(count($gorev_turleri_kontrol)==0)
                            {
                               $snc= $db->ekle("gorev_turleri","gorev,aciklama,kayit_bilgi,durum","?,?,?,?",array($baslik_yeni,$aciklama_yeni,kayit_bilgi_getir($db),1));
                               if($snc)
                               {
                                  $grv_bilgi= $db->listele("gorev_turleri","*","gorev=? AND durum=?",array($baslik_yeni,1));
                                  if(count($grv_bilgi)>0)
                                  {
                                      foreach($_POST["menuler"] as $menu_id)
                                      {
                                          $db->ekle("gorev_menu","gorev_turu_id,menu_id,durum","?,?,?",array($grv_bilgi[0]["id"],$menu_id,1));
                                      }
                                      sweet_mesaj('BAŞARILI','sucess','Görev türü kaydedildi.','');
                                  }
                               }


                            }
                            else
                            {
                                sweet_mesaj('UYARI','warning','Görev türü kayıtlıdır','');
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
                <h3 class="box-title">Görev Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered table-striped datatable_class">
                    <thead>
                    <tr>
                        <th>Görev</th>
                        <th>Açıklama</th>
                        <th>Menüleri</th>
                        <th>Güncelle</th>
                        <th>Sil</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $gorev_tablo=$db->listele("gorev_turleri","*","durum=?",array(1));
                    if(count($gorev_tablo)>0)
                    {
                            foreach($gorev_tablo as $gorev)
                            {
                                echo '<tr>';
                                echo '<td>'.$gorev["gorev"].'</td>';
                                echo '<td>'.$gorev["aciklama"].'</td>';
                                $gorev_menuler_brlsk='';
                                $gorev_menuleri=$db->listele('gorev_menu','*','gorev_turu_id=? AND durum=?',array($gorev["id"],1));
                                if(count($gorev_menuleri)>0)
                                {
                                    foreach ($gorev_menuleri as $gm)
                                    {
                                        $menu_bilgi=$db->listele('menu_liste','*','id=?',array($gm["menu_id"]));
                                        $gorev_menuler_brlsk.='<p>'.$menu_bilgi[0]["menu_adi"].'=>'.$menu_bilgi[0]["menu_link"].'</p>';
                                    }

                                }
                                echo '<td>'.$gorev_menuler_brlsk.'</td>';
                                echo '<td><a class="btn btn-link" href="gorev_turu_olustur.php?islem=guncelle&id='.sifrele($gorev["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                echo '<td><a class="btn btn-link" href="gorev_turu_olustur.php?islem=sil&id='.sifrele($gorev["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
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
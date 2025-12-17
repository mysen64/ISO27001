<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <?php
    if(isset($_GET["islem"]))
    {
    switch($_GET["islem"])
    {
    case 'guncelle':
    if(isset($_GET["id"]))
    {
        $id=coz($_GET["id"]);

        $anketi_bilgii=$db->listele("anket","*","id=?",array(intval($id)));
    if(count($anketi_bilgii)>0)
    {
        $anket_tarihi_eski=$anketi_bilgii[0]["anket_tarihi"];
        $anket_adi_eski=$anketi_bilgii[0]["anket_adi"];
        $anket_kodu_eski=$anketi_bilgii[0]["anket_kodu"];
        $onaylayan_eski=$anketi_bilgii[0]["onaylayan"];
        $koordinator_eski=$anketi_bilgii[0]["koordinatörü"];

    }
    else
    {
        ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Anket Güncelle
                    </h3>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["guncelle"]))
                            {      $basarili=array();
                                $hatalar=array();

                                if(!empty($_POST["tarih"]) && !empty($_POST["koordinator"]) && !empty($_POST["onaylayan"]) && !empty($_POST["anket_adi"]))
                                {
                                    $anket_kodu=md5($_POST["anket_adi"]);
                                    $anket_adi=guvenlik($_POST["anket_adi"]);
                                    $koordinator=guvenlik($_POST["koordinator"]);
                                    $onaylayan=guvenlik($_POST["onaylayan"]);
                                    $anket_kontrol=$db->listele("anket","*","anket_kodu=? AND durum>? AND id<>?",array($anket_kodu,0,$_POST["anket_id"]));
                                    if(count($anket_kontrol)==0)
                                    {
                                        $db->guncelle("anket","anket_adi=?,anket_kodu=?,koordinatörü=?,onaylayan=?,anket_tarihi=?,deg_bilgi=?",
                                            array($anket_adi,$anket_kodu,$koordinator,$onaylayan,$_POST["tarih"],deg_bilgi_getir($db),$_POST["anket_id"]),"id=?");
                                        sweet_mesaj("BAŞARILI","success","Anket başarıyla güncellendi.",htmlspecialchars($_SERVER["PHP_SELF"]));
                                    }
                                    else
                                    {
                                        sweet_mesaj("UYARI","warning","Anket ismi kayıtlıdır.","");
                                    }

                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                }

                            }
                            ?>

                            <form  action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <div class="row">
                                        <input type="hidden" name="anket_id" value="<?php echo $id;?>">
                                        <div class="col-md-12">
                                            <label>Anket Adı</label>
                                            <input type="text" name="anket_adi" class="form-control" value="<?php echo $anket_adi_eski;?>">
                                        </div>
                                        <div class="col-md-12">
                                            <label>Anket Tamamlanacağı Tarih</label>
                                            <input type="date" name="tarih" class="form-control" value="<?php echo $anket_tarihi_eski;?>">
                                        </div>
                                        <div class="col-md-12">
                                            <label>Anket Çalışma Koordinatörü</label>
                                            <input type="text" name="koordinator" class="form-control" value="<?php echo $koordinator_eski;?>">
                                        </div>
                                        <div class="col-md-12">
                                            <label>Anket Sonuçlarını Onaylayacak Yetkili</label>
                                            <input type="text" name="onaylayan" class="form-control" value="<?php echo $onaylayan_eski;?>">
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="guncelle" class=" btn btn-primary" name="guncelle" value="Güncelle">
                                </div>
                            </form>


                        </div>


                    </div>

                </section>



            </div>

        </div>
    <?php
    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    break;
    case 'sil':
    if(isset($_GET["id"]))
    {
    $id=coz($_GET["id"]);

    $anketi_bilgii=$db->listele("anket","*","id=?",array(intval($id)));
    if(count($anketi_bilgii)>0)
    {
        $anket_tarihi_eski=$anketi_bilgii[0]["anket_tarihi"];
        $anket_adi_eski=$anketi_bilgii[0]["anket_adi"];
        $anket_kodu_eski=$anketi_bilgii[0]["anket_kodu"];
        $onaylayan_eski=$anketi_bilgii[0]["onaylayan"];
        $koordinator_eski=$anketi_bilgii[0]["koordinatörü"];

    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                       Anketi Sil
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetci_sil"]))
                            {
                                $deg_id=deg_bilgi_getir($db);
                                $sonuc222=$db->guncelle("anket","durum=?,deg_bilgi=?",array(0,$deg_id,$_POST["denetci_id"]),"id=?");
                                $sonuc223=$db->guncelle("anket_degerleri","durum=?,deg_bilgi=?",array(0,$deg_id,$_POST["denetci_id"]),"anket_id=?");
                                $sonuc224=$db->guncelle("anket_bilgi","durum=?,deg_bilgi=?",array(0,$deg_id,$_POST["denetci_id"]),"anket_id=?");

                                    sweet_mesaj("Başarılı","success","Denetçi  başarılı bir şekilde anket,anket değerleri, ankete katılan personeller silindi",$_SERVER['PHP_SELF']);


                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetci_id" class="form-control" value="<?php echo $anketi_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                       <p><b> <?php echo tarih_cevir($anket_tarihi_eski);?>  tarihli <?php echo $anket_adi_eski;?> isimli anketi silmek istiyor musunuz?</b></p>
                                        <p style="font-size: 12px;">Anket değerleri ve ankete katılan personel bilgileri de silinecektir.</p>
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="denetci_sil" name="denetci_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetci_silme" name="denetci_silme" class=" btn btn-succes">SİLME</button>
                                    </div>
                                </div>

                            </form>


                            <?php

                            ?>

                        </div>

                    </div>

                </section>


            </div>
            <div class="modal fade" id="loadingmodel">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-body">
                            <div style="align:center;text-align: center;">
                                <img src="dist/img/loading.gif" width="200" height="auto">
                                <h4>Yükleniyor</h4>
                            </div>

                        </div>

                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

        </div>
    <?php
    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    break;
    case 'onayla':
    if(isset($_GET["id"]))
    {
    $id=coz($_GET["id"]);

    $anketi_bilgii=$db->listele("anket","*","id=?",array(intval($id)));
    if(count($anketi_bilgii)>0)
    {
        $anket_tarihi_eski=$anketi_bilgii[0]["anket_tarihi"];
        $anket_adi_eski=$anketi_bilgii[0]["anket_adi"];
        $anket_kodu_eski=$anketi_bilgii[0]["anket_kodu"];
        $onaylayan_eski=$anketi_bilgii[0]["onaylayan"];
        $koordinator_eski=$anketi_bilgii[0]["koordinatörü"];

    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Anketi Sil
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["anket_onayla"]))
                            {

                                $deg_id=deg_bilgi_getir($db);
                                $sonuc222=$db->guncelle("anket","durum=?,deg_bilgi=?",array(1,$deg_id,$_POST["anket_id"]),"id=?");
                                $sonuc223=$db->guncelle("anket","durum=?,deg_bilgi=?",array(2,$deg_id,$_POST["anket_id"],0),"id<>? AND durum>?");
                                $varlik_gruplari=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
                                if(count($varlik_gruplari)>0)
                                {
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Okunuyor",5,1));

                                    $sira=1;
                                    foreach( $varlik_gruplari as $vg)
                                    {
                                        $anket_bilgi=$db->listele("anket_degerleri","*","anket_id=? AND varlik_grubu_id=? AND durum=?",array($_POST["anket_id"],$vg["id"],1));
                                        if(count($anket_bilgi)>0)
                                        {
                                            $toplam_puan=0;
                                            foreach ($anket_bilgi as $ab)
                                            {
                                                $anket_secenek_bilgi=$db->listele("anket_secenek","*","id=? AND durum=?",array($ab["cevap_id"],1));
                                                $toplam_puan+=$anket_secenek_bilgi[0]["puani"];
                                            }
                                            if($toplam_puan<18)
                                            {
                                                $kritiklik_seviyesi=1;
                                            }
                                            else if($toplam_puan>=18 && $toplam_puan<28)
                                            {
                                                $kritiklik_seviyesi=2;
                                            }
                                            else
                                            {
                                                $kritiklik_seviyesi=3;
                                            }
                                            $db->guncelle("varlik_alt_gruplari","kritik_derecesi=?",array($kritiklik_seviyesi,$vg["id"]),"id=?");
                                            $oran=$sira/count($varlik_gruplari)*100;
                                            $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($vg["grup_adi"]." Grubunun değeri kritiklik seviyesi".$kritiklik_seviyesi." olarak belirlendi",$oran,1));

                                        }
                                    }
                                    sweet_mesaj("Başarılı","success","Anket Onaylandı.Varlık Kritiklik Dereceleri güncellendi.",$_SERVER['PHP_SELF']);
                                }




                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="anket_id" class="form-control" value="<?php echo $anketi_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Anketi Onaylama İşlemi</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                       <p><b><?php echo tarih_cevir($anket_tarihi_eski);?> tarihli <?php echo $anket_adi_eski;?> isimli anketi onaylamak istiyor musunuz?</b></p>
                                        <p style="color:red;">Varlık gruplarının kritiklik dereceleri bu anketin değerlerine görece güncellenecektir.</p>
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="anket_onayla" name="anket_onayla" class=" btn btn-danger">ONAYLA</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetci_silme" name="denetci_silme" class=" btn btn-succes">ONAYLAMA</button>
                                    </div>
                                </div>

                            </form>


                            <?php

                            ?>

                        </div>

                    </div>

                </section>


            </div>
            <div class="modal fade" id="loadingmodel">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-body">
                            <div style="align:center;text-align: center;">
                                <img src="dist/img/loading.gif" width="200" height="auto">
                                <h4>Yükleniyor</h4>
                            </div>

                        </div>

                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

        </div>
    <?php
    }
    else
    {
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    }
    break;
    default:
    ?>
        <script>
            var path = window.location.pathname.split('/');
            var uzunluk=path.length;
            var adres="";
            adres=path[(uzunluk-1)];
            window.location.href=adres;
        </script>
    <?php
    break;
    }
    }
    else
    {
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Anket Oluştur
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["kaydet"]))
                            {      $basarili=array();
                                $hatalar=array();

                                if(!empty($_POST["tarih"]) && !empty($_POST["koordinator"]) && !empty($_POST["onaylayan"]) && !empty($_POST["anketadi"]))
                                {
                                    $anket_kodu=md5($_POST["anketadi"]);
                                    $koordinator=guvenlik($_POST["koordinator"]);
                                    $onaylayan=guvenlik($_POST["onaylayan"]);
                                    $anket_kontrol=$db->listele("anket","*","anket_kodu=? AND durum>?",array($anket_kodu,0));
                                    if(count($anket_kontrol)==0)
                                    {
                                        $db->ekle("anket","anket_kodu,koordinatörü,onaylayan,anket_tarihi,durum,kayit_bilgi,anket_adi","?,?,?,?,?,?,?",
                                            array($anket_kodu,$koordinator,$onaylayan,$_POST["tarih"],2,kayit_bilgi_getir($db),$_POST["anketadi"]));
                                        sweet_mesaj("BAŞARILI","success","Anket başarıyla kayıt edildi.",htmlspecialchars($_SERVER["PHP_SELF"]));
                                    }
                                    else
                                    {
                                        sweet_mesaj("UYARI","warning","Anket kayıtlıdır.","");
                                    }

                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları doldurunuz","");
                                }

                            }
                            ?>

                            <form  action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <label>Anket Adı</label>
                                            <input type="text" name="anketadi" class="form-control">
                                        </div>
                                            <div class="col-md-12">
                                                <label>Anket Tamamlanacağı Tarih</label>
                                                <input type="date" name="tarih" class="form-control">
                                            </div>
                                            <div class="col-md-12">
                                                <label>Anket Çalışma Koordinatörü</label>
                                                <input type="text" name="koordinator" class="form-control">
                                           </div>
                                        <div class="col-md-12">
                                            <label>Anket Sonuçlarını Onaylayacak Yetkili</label>
                                            <input type="text" name="onaylayan" class="form-control">
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="kaydet" class=" btn btn-primary" name="kaydet" value="Kaydet">
                                </div>
                            </form>


                        </div>

                    </div>

                </section>



            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Anket Adı</th>
                                    <th>Anket Tarihi</th>
                                    <th>Koordinatörü</th>
                                    <th>Onaylayacak Yetkili</th>
                                    <th>Durumu</th>
                                    <th>Onayla</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <?php
    }
    ?>



    <!-- /.content -->
</div>





<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $(document).ready(function(){


        $('.tarih').datepicker({
            format: 'dd-mm-yyyy',
            autoclose:true,
            language:'tr'
        });
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=anket_bilgi",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'anket_adi'},
                    {data: 'anket_tarihi'},
                    {data: 'koordinatörü'},
                    {data: 'onaylayan'},
                    {data: 'durum'}
                ],
            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var drm=row.onayla_btn;
                            if(drm=="1")
                            {
                                var idd = btoa(row.id);
                                var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=onayla&id=${idd}" class="btn btn-success btn-sm"> Onayla</a>`;
                            }
                            else
                            {
                                var html = ``;
                            }


                            return html;
                        }, targets: 6
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 7
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 8
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>
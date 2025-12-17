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

        $denetim_denetci_bilgii=$db->listele("denetim_denetci","*","id=?",array(intval($id)));
    if(count($denetim_denetci_bilgii)>0)
    {
        $denetim_rolu=$denetim_denetci_bilgii[0]["denetim_rolu"];
        $gorevlendirme_turu=$denetim_denetci_bilgii[0]["gorevlendirme_turu"];
        $uzmanlik_alani=$denetim_denetci_bilgii[0]["uzmanlik_alani"];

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
                        Denetime Denetçi Atama
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetime Denetçi Atama Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetimci_guncelle"]))
                            {
                                $denetim_rolu2=$_POST["denetim_rolu"];
                                $denetim_gorevlendirme_turu2=$_POST["denetim_gorevlendirme_turu"];
                                $denetci_sertifika2=guvenlik($_POST["denetci_sertifika"]);

                                $kayit_id=deg_bilgi_getir($db);

                                    $db->guncelle("denetim_denetci","denetim_rolu=?,gorevlendirme_turu=?,uzmanlik_alani=?,deg_bilgi=?",
                                        array($denetim_rolu2,$denetim_gorevlendirme_turu2,$denetci_sertifika2,$kayit_id,$id),"id=?");
                                    sweet_mesaj("Başarılı!","success","Başarılı bir şekilde güncelleme gerçekleşti",$_SERVER['PHP_SELF']);

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Denetim Rolü Seçiniz:</label>
                                    <select name="denetim_rolu" id="denetim_rolu" class="form-control select2">
                                        <?php
                                        $denetim_rolleri=$db->listele("denetim_rolu","*","durum=?",array(1));
                                        if(count($denetim_rolleri)>0)
                                        {
                                            foreach ($denetim_rolleri as $denetim_rol)
                                            {
                                                $ek="";
                                                if($denetim_rol["id"]==$denetim_rolu)
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$denetim_rol["id"].'" '.$ek.'>'.$denetim_rol["rol"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Görevlendirilme Türü Seçiniz:</label>
                                    <select name="denetim_gorevlendirme_turu" id="denetim_gorevlendirme_turu" class="form-control select2">
                                        <?php
                                        $denetim_gorevlendirilme_turleri=$db->listele("denetim_gorevlendirilme_turu","*","durum=?",array(1));
                                        if(count($denetim_gorevlendirilme_turleri)>0)
                                        {
                                            foreach ($denetim_gorevlendirilme_turleri as $denetim_gorevlendirilme_tur)
                                            {
                                                $ek="";
                                                if($gorevlendirme_turu==$denetim_gorevlendirilme_tur["id"])
                                                    {
                                                        $ek="selected";
                                                    }
                                                echo '<option value="'.$denetim_gorevlendirilme_tur["id"].'" '.$ek.'>'.$denetim_gorevlendirilme_tur["adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Sertifika / Uzmanlık Alanı:</label>
                                    <input type="text" name="denetci_sertifika" class="form-control" value="<?php echo $uzmanlik_alani;?>">

                                    <small style="color:red;font-weight: bold;">(ISO/IEC 27001 Başdenetçi Sertifikası
                                        CISA Sertifikası
                                        TSE Tarafından Yetkilendirilen Denetçi
                                        Veri Tabanı Uzmanı
                                        Ağ ve Sistem Uzmanı vb.)</small>
                                </div>




                                <div class="form-group">
                                    <input type="submit" id="denetimci_guncelle" class=" btn btn-primary btn-block" name="denetimci_guncelle" value="GÜNCELLE">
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

    $denetim_denetci_bilgii=$db->listele("denetim_denetci","*","id=?",array(intval($id)));
    if(count($denetim_denetci_bilgii)>0)
    {
        $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetim_denetci_bilgii[0]["denetci_id"]));
        $denetim_rolu=$denetim_denetci_bilgii[0]["denetim_rolu"];
        $gorevlendirme_turu=$denetim_denetci_bilgii[0]["gorevlendirme_turu"];
        $uzmanlik_alani=$denetim_denetci_bilgii[0]["uzmanlik_alani"];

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
                        Denetimden Denetçi Çıkarma
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetimden Denetçi Çıkarma Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetci_sil"]))
                            {
                                $kayit_id=deg_bilgi_getir($db);
                                $denetci_id=guvenlik($_POST["denetci_id"]);

                                $sonuc222=$db->guncelle("denetim_denetci","durum=?,deg_bilgi=?",array(0,$kayit_id,$denetci_id),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Denetçi  başarılı bir şekilde denetimden çıkarıldı",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetci_id" class="form-control" value="<?php echo $denetim_denetci_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo $denetci_bilgi[0]["isim"].' '.$denetci_bilgi[0]["soyisim"];?> isimli denetçiyi denetimden çıkarmak  istiyor musunuz?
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
                        Denetime Denetçi Atama
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetime Denetçi Atama Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetimci_ekle"]))
                            {
                                $denetim_id=guvenlik($_POST["denetim"]);
                                $denetci_id=guvenlik($_POST["denetciler"]);
                                $denetim_rolu=$_POST["denetim_rolu"];
                                $denetim_gorevlendirme_turu=$_POST["denetim_gorevlendirme_turu"];
                                $denetci_sertifika=guvenlik($_POST["denetci_sertifika"]);

                                $kayit_id=kayit_bilgi_getir($db);
                                $denetim_kontrol=$db->listele("denetim_denetci","*","denetim_id=? AND durum=? AND denetim_id=?",array($denetim_id,1,$denetci_id));
                                if(count($denetim_kontrol)==0)
                                {
                                    $db->ekle("denetim_denetci","denetim_id,denetci_id,denetim_rolu,gorevlendirme_turu,uzmanlik_alani,kayit_bilgi,durum","?,?,?,?,?,?,?",
                                        array($denetim_id,$denetci_id,$denetim_rolu,$denetim_gorevlendirme_turu,$denetci_sertifika,$kayit_id,1));
                                    sweet_mesaj("Başarılı!","success","Başarılı bir şekilde kayıt gerçekleşti",$_SERVER['PHP_SELF']);
                                }
                                else
                                {

                                    sweet_mesaj("UYARI","warning","Denetçi Denetime kayıtlıdır.","");
                                }
                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Denetim Seçiniz:</label>
                                    <select name="denetim" id="denetim" class="form-control select2">
                                        <?php
                                        $denetimler=$db->listele("denetim","*","durum=?",array(1));
                                        if(count($denetimler)>0)
                                        {
                                            foreach ($denetimler as $denetim)
                                            {
                                                echo '<option value="'.$denetim["id"].'">'.$denetim["kurum_adi"].' ('.$denetim["denetim_tarihi"].')</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetçi Seçiniz:</label>
                                    <select name="denetciler" id="denetciler" class="form-control select2">
                                        <?php
                                        $denetciler=$db->listele("denetci_bilgi","*","durum=?",array(1));
                                        if(count($denetciler)>0)
                                        {
                                            foreach ($denetciler as $denetci)
                                            {
                                                echo '<option value="'.$denetci["id"].'">'.$denetci["isim"].' '.$denetci["soyisim"].' ('.$denetci["mail"].')</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Rolü Seçiniz:</label>
                                    <select name="denetim_rolu" id="denetim_rolu" class="form-control select2">
                                        <?php
                                        $denetim_rolleri=$db->listele("denetim_rolu","*","durum=?",array(1));
                                        if(count($denetim_rolleri)>0)
                                        {
                                            foreach ($denetim_rolleri as $denetim_rol)
                                            {
                                                echo '<option value="'.$denetim_rol["id"].'">'.$denetim_rol["rol"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Görevlendirilme Türü Seçiniz:</label>
                                    <select name="denetim_gorevlendirme_turu" id="denetim_gorevlendirme_turu" class="form-control select2">
                                        <?php
                                        $denetim_gorevlendirilme_turleri=$db->listele("denetim_gorevlendirilme_turu","*","durum=?",array(1));
                                        if(count($denetim_gorevlendirilme_turleri)>0)
                                        {
                                            foreach ($denetim_gorevlendirilme_turleri as $denetim_gorevlendirilme_tur)
                                            {
                                                echo '<option value="'.$denetim_gorevlendirilme_tur["id"].'">'.$denetim_gorevlendirilme_tur["adi"].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Sertifika / Uzmanlık Alanı:</label>
                                    <input type="text" name="denetci_sertifika" class="form-control">
                                    <small style="color:red;font-weight: bold;">(ISO/IEC 27001 Başdenetçi Sertifikası
                                        CISA Sertifikası
                                        TSE Tarafından Yetkilendirilen Denetçi
                                        Veri Tabanı Uzmanı
                                        Ağ ve Sistem Uzmanı vb.)</small>
                                </div>




                                <div class="form-group">
                                    <input type="submit" id="denetimci_ekle" class=" btn btn-primary btn-block" name="denetimci_ekle" value="Kaydet">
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
                            <th>Denetlenen Kurum</th>
                            <th>Denetleme Tarihi</th>
                            <th>Denetçi İsmi</th>
                            <th>Denetim Rolü</th>
                            <th>Görevlendirilme Türü</th>
                            <th>Sertifika / Uzmanlık Alanı</th>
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
                url: "fetch_data.php?islem=denetim_denetci",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'isim'},
                    {data: 'rol'},
                    {data: 'görevlendirilme_turu'},
                    {data: 'uzmanlik_alani'}



                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = `${row.isim} ${row.soyisim} ( ${row.mail} )`;

                            return html;
                        }, targets: 3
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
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

        $denetci_bilgii=$db->listele("denetci_bilgi","*","id=?",array(intval($id)));
    if(count($denetci_bilgii)>0)
    {
        $isim=$denetci_bilgii[0]["isim"];
        $soyisim=$denetci_bilgii[0]["soyisim"];
        $mail=$denetci_bilgii[0]["mail"];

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
                        Denetçi Bilgisi Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetçi Bilgisi Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetci_guncelle"]))
                                {
                                    $kayit_id=deg_bilgi_getir($db);
                                    $isim_yeni=guvenlik($_POST["isim"]);
                                    $soyisim_yeni=guvenlik($_POST["soyisim"]);
                                    $mail_yeni=guvenlik($_POST["mail"]);
                                    $denetci_kontrol=$db->listele("denetci_bilgi","*","durum=? AND mail=? AND id<>?",array(1,$mail_yeni,$id));
                                    if(count($denetci_kontrol)==0)
                                    {
                                        $sonuc222=$db->guncelle("denetci_bilgi","isim=?,soyisim=?,mail=?,deg_bilgi=?",array($isim_yeni,$soyisim_yeni,$mail_yeni,$kayit_id,$id),"id=?");
                                        if($sonuc222)
                                        {
                                            sweet_mesaj("Başarılı","success","Denetçi başarılı bir şekilde güncellendi",$_SERVER['PHP_SELF']);

                                        }
                                        else
                                        {
                                            sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("UYARI!","warning","Mail adresi kayıtlıdır.",$_SERVER['PHP_SELF']);
                                    }
                                }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>İsim</label>
                                    <input type="text" name="isim" class="form-control" value="<?php echo $isim;?>">
                                </div>
                                <div class="form-group">
                                    <label>Soy isim</label>
                                    <input type="text" name="soyisim" class="form-control" value="<?php echo $soyisim;?>">
                                </div>
                                <div class="form-group">
                                    <label>Mail Adresi</label>
                                    <input type="text" name="mail" class="form-control" value="<?php echo $mail;?>">
                                </div>


                                <div class="form-group">
                                    <input type="submit" id="denetci_guncelle" class=" btn btn-primary" name="denetci_guncelle" value="GÜNCELLE">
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
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>İsim-Soyisim</th>
                                <th>E-Posta Adresi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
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

    $denetci_bilgii=$db->listele("denetci_bilgi","*","id=?",array(intval($id)));
    if(count($denetci_bilgii)>0)
    {
        $isim=$denetci_bilgii[0]["isim"];
        $soyisim=$denetci_bilgii[0]["soyisim"];
        $mail=$denetci_bilgii[0]["mail"];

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
                        Denetçi Bilgisi Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetçi Bilgisi Silme Alanı</li>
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

                                    $sonuc222=$db->guncelle("denetci_bilgi","durum=?,deg_bilgi=?",array(0,$kayit_id,$denetci_id),"id=?");
                                    if($sonuc222)
                                    {
                                        sweet_mesaj("Başarılı","success","Denetçi başarılı bir şekilde silindi",$_SERVER['PHP_SELF']);

                                    }
                                    else
                                    {
                                        sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                    }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetci_id" class="form-control" value="<?php echo $denetci_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo $denetci_bilgii[0]["isim"].' '. $denetci_bilgii[0]["soyisim"];?> isimli denetçiyi silmek istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="denetci_sil" name="denetci_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetci_silme" name="tedbir_silme" class=" btn btn-succes">SİLME</button>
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
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>İsim-Soyisim</th>
                                <th>E-Posta Adresi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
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
                        Denetçi Bilgisi Ekleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetçi Bilgisi Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form id="denetci_kaydet" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>İsim Soyisim</label>
                                            <input type="text" name="denetci[]" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Mail Adresi</label>
                                            <input type="text" name="mailadresi[]" class="form-control">
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <input type="submit" id="denetci_ekle" class=" btn btn-primary" name="denetci_ekle" value="Kaydet">
                                </div>
                            </form>
                            <script>
                                $("#denetci_kaydet").submit(function(k){
                                    k.preventDefault();
                                    $.ajax({
                                        url:'ajaxislemler.php?islem=denetcikaydet',
                                        type:'POST',
                                        data:$("#denetci_kaydet").serialize(),
                                        success:function (e){
                                            Swal.fire({
                                                title: 'İşlem Sonucu',
                                                html: '<h4>'+e+'</h4>',
                                                icon: 'success',
                                                customClass: 'swal-wide',
                                                confirmButtonText: 'TAMAM',
                                            }).then((result) => {

                                            });
                                        }
                                    });
                                });

                            </script>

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
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <table class="table table-bordered table-striped datatables">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>İsim-Soyisim</th>
                                <th>E-Posta Adresi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                            </thead>


                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php
    }
    ?>



    <!-- /.content -->
</div>

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Denetim Sorusunu Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model">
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

<div class="modal fade" id="exce_tedbir">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Tedbir Yükleme</h4>
            </div>
            <div class="modal-body">
                <form id="excel_form"  enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Excel Dosyası Seçiniz</label>
                        <input type="file" name="excel_dosya" class="form-control" placeholder="">
                    </div>
                    <div class="form-group">
                        <button type="submit" id="excel_ekle_btn" name="excel_ekle_btn" class=" btn btn-primary">Gönder</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="result">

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
    $(document).ready(function() {
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=denetci",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'isim'},
                    {data: 'mail'}



                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = `${row.isim} ${row.soyisim}`;

                            return html;
                        }, targets: 1
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 4
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });


        $('.tarih').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            language: 'tr'
        });
    });

</script>
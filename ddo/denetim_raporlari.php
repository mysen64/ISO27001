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

        $denetim_bilgii=$db->listele("denetim","*","id=?",array(intval($id)));
    if(count($denetim_bilgii)>0)
    {
        $kurum_adi=$denetim_bilgii[0]["kurum_adi"];
        $denetleyen_turu=$denetim_bilgii[0]["denetleyen_turu"];
        $denetleyen=$denetim_bilgii[0]["denetleyen"];
        $denetim_tarihi=$denetim_bilgii[0]["denetim_tarihi"];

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
                        Denetim Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetim_guncelle"]))
                            {
                                if(empty($_POST["denetlenen_kurum"]) || empty($_POST["denetleyen_kurum_turu"]) ||empty($_POST["denetlenen_tarihi"]))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen Tüm alanları doldurunuz","");

                                }
                                else
                                {
                                    $kurum_adi="";
                                    if($_POST["denetleyen_kurum_turu"]=="Kurum Dışı Geçici Görevlendirme" || $_POST["denetleyen_kurum_turu"]=="Firma")
                                    {

                                        if(empty($_POST["denetleyen_kurum_adi"]))
                                        {
                                            sweet_mesaj("UYARI","warning","Kurum Adı Boş olamaz","");
                                        }
                                        else
                                        {
                                            $kurum_adi=guvenlik($_POST["denetleyen_kurum_adi"]);
                                            $denetlenen_kurum=guvenlik($_POST["denetlenen_kurum"]);
                                            $denetlenen_tarihi=$_POST["denetlenen_tarihi"];
                                            $kayit_id=kayit_bilgi_getir($db);
                                            $denetim_kontrol=$db->listele("denetim","*","kurum_adi=? AND durum=? AND denetim_tarihi=? AND id<>?",array($denetlenen_kurum,1,$denetlenen_tarihi,$id));
                                            if(count($denetim_kontrol)==0)
                                            {
                                                $db->guncelle("denetim","kurum_adi=?,denetleyen_turu=?,denetleyen=?,denetim_tarihi=?,deg_bilgi=?",array($denetlenen_kurum,$_POST["denetleyen_kurum_turu"],$kurum_adi,$denetlenen_tarihi,$kayit_id,$id),"id=?");
                                                sweet_mesaj("Başarılı!","success","Başarılı bir şekilde kayıt güncellendi","denetim_olustur.php");
                                            }
                                            else
                                            {
                                                sweet_mesaj("Uyarı!","warning","Denetim kayıtlıdır.","");
                                            }
                                        }
                                    }
                                    else
                                    {

                                        $denetlenen_kurum=guvenlik($_POST["denetlenen_kurum"]);
                                        $denetlenen_tarihi=$_POST["denetlenen_tarihi"];
                                        $kayit_id=kayit_bilgi_getir($db);
                                        $denetim_kontrol=$db->listele("denetim","*","kurum_adi=? AND durum=? AND denetim_tarihi=? AND id<>?",array($denetlenen_kurum,1,$denetlenen_tarihi,$id));
                                        if(count($denetim_kontrol)==0)
                                        {
                                            $db->guncelle("denetim","denetleyen=?,kurum_adi=?,denetleyen_turu=?,denetim_tarihi=?,deg_bilgi=?",array("",$denetlenen_kurum,$_POST["denetleyen_kurum_turu"],$denetlenen_tarihi,$kayit_id,$id),"id=?");
                                            sweet_mesaj("Başarılı!","success","Başarılı bir şekilde kayıt güncellendi","denetim_olustur.php");
                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı!","warning","Denetim kayıtlıdır.","");
                                        }
                                    }



                                }
                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Denetlenen Kurum Adı:</label>
                                    <input type="text" class="form-control" name="denetlenen_kurum" value="<?php echo $kurum_adi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Denetim Tarihi:</label>
                                    <input type="date" class="form-control" name="denetlenen_tarihi" value="<?php echo $denetim_tarihi;?>">
                                </div>
                                <div class="form-group">
                                    <label>Denetleyen Kurum Türü:</label>
                                    <select name="denetleyen_kurum_turu" id="denetleyen_kurum_turu2" class="form-control select2">
                                        <?php
                                        $elemanlar=array("Kurum Personeli","Kurum Dışı Geçici Görevlendirme","Firma");
                                        foreach($elemanlar as $eleman)
                                        {
                                            $ek="";
                                            if($eleman==$denetleyen_turu)
                                            {
                                                $ek="selected";
                                            }
                                            echo '<option value="'.$eleman.'" '.$ek.'>'.$eleman.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group" id="kurum_adi_alani2">
                                    <label>Denetleyen Kurum Adı:</label>
                                    <input type="text" name="denetleyen_kurum_adi" class="form-control" value="<?php echo $denetleyen;?>">
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="denetim_guncelle" class=" btn btn-primary btn-block" name="denetim_guncelle" value="Kaydet">
                                </div>
                            </form>

                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Denetlenen Kurum</th>
                                    <th>Denetleyen Kurum Türü</th>
                                    <th>Denetleyen Kurum</th>
                                    <th>Denetleme Tarihi</th>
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

    $denetim_bilgii=$db->listele("denetim","*","id=?",array(intval($id)));
    if(count($denetim_bilgii)>0)
    {
        $kurum_adi=$denetim_bilgii[0]["kurum_adi"];
        $denetleyen_turu=$denetim_bilgii[0]["denetleyen_turu"];
        $denetleyen=$denetim_bilgii[0]["denetleyen"];
        $denetim_tarihi=$denetim_bilgii[0]["denetim_tarihi"];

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
                        Denetim Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Bilgisi Silme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            if(isset($_POST["denetim_sil"]))
                            {
                                $kayit_id=deg_bilgi_getir($db);
                                $denetci_id=guvenlik($_POST["denetim_id"]);

                                $sonuc222=$db->guncelle("denetim","durum=?,deg_bilgi=?",array(0,$kayit_id,$denetci_id),"id=?");
                                if($sonuc222)
                                {
                                    sweet_mesaj("Başarılı","success","Denetim başarılı bir şekilde silindi",$_SERVER['PHP_SELF']);

                                }
                                else
                                {
                                    sweet_mesaj("Hata","error","HATA!",$_SERVER['PHP_SELF']);
                                }

                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">

                                    <input type="hidden" name="denetim_id" class="form-control" value="<?php echo $denetim_bilgii[0]["id"];;?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        <?php echo tarih_cevir($denetim_bilgii[0]["denetim_tarihi"]).' tarihli '. $denetim_bilgii[0]["kurum_adi"];?> kurumuna yapılan denetimi silmek istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="denetim_sil" name="denetim_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="denetim_silme" name="denetim_silme" class=" btn btn-succes">SİLME</button>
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
                        Denetim Raporları
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Denetim Raporları
                            </h3> Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div id="tblo"></div>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Denetlenen Kurum</th>
                                    <th>Denetleme Tarihi</th>
                                    <th>Ek-A</th>
                                    <th>Ek-B</th>
                                    <th>Ek-C</th>
                                    <th>Ek-E</th>
                                    <th>Ek-F</th>
                                    <th>Ek-G-EXCEL</th>
                                    <th>Ek-G-PDF</th>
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

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Denetimi Silmek İstiyor musunuz?</p>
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
                url: "fetch_data.php?islem=denetim_raporlari",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'}



                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.eka;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.ekb;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir2(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 4
                    },
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.ekc;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir3(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 5
                    },
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.eke;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir4(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 6
                    }
                    ,
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.ekf;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-success btn-sm" onclick="getir5(${idd});"> <i class="fa  fa-file-excel-o"></i> Excel İndir</button>`;
                                html+=` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-danger btn-sm" onclick="getir5_pdf(${idd});"> <i class="fa  fa-file-pdf-o"></i> PDF İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 7
                    }
                    ,
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.ekg;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir6(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 8
                    },
                    {
                        render: function (data, type, row) {
                            var idd = row.id;
                            var drm=row.ekg;
                            if(drm)
                            {
                                var html = ` <button v-data="${idd}" id="pdf_indir" type="button" class="btn btn-primary btn-sm" onclick="getir6_pdf(${idd});"> <i class="fa  fa-file-pdf-o"></i> İndir</button>`;
                            }
                            else
                            {
                                var html = ` <div>Rapor Bulunamadı</div>`;
                            }


                            return html;
                        }, targets: 9
                    }




                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });
    function getir(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_ekibi_raporu',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir2(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_varlik_raporu',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir3(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetim_programi_indir',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir4(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=rehber_uygulama_denetim_raporu',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir5(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=tedbir_etkinlik_durumu_raporu2',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir5_pdf(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=tedbir_etkinlik_durumu_raporu',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir6(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=bulgu_tablosu2',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }
    function getir6_pdf(dta)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=bulgu_tablosu',
            type: 'POST',
            data:'denetim_id='+dta,
            beforeSend:function()
            {
                Swal.fire({
                    title: 'Rapor Oluşturma',
                    html: '<div><img src="dist/img/loading.gif" width="200" height="200"><h4>Rapor Oluşturuluyor!</h4></div>',
                    customClass: 'swal-wide',
                    showCancelButton: false,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
            },
            success:function(e)
            {
                swal.close();
                Swal.fire({
                    title: 'Rapor indirme',
                    html: "<div><a class='btn btn-danger' href='"+e+"' target='_blank'>İndir</a></div>",
                    customClass: 'swal-wide'
                });

            }
        });
    }




</script>
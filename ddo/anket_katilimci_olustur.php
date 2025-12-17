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

        $anket_bilgi=$db->listele("anket_bilgi","*","id=?",array(intval($id)));
    if(count($anket_bilgi)>0)
    {
        $anket_id_eski=$anket_bilgi[0]["anket_id"];
        $katilimci_eski=$anket_bilgi[0]["katilimci"];
        $varlik_grubu_id_eski=$anket_bilgi[0]["varlik_grubu_id"];
        $gorev_eski=$anket_bilgi[0]["gorev"];
        $birim_eski=$anket_bilgi[0]["birim"];
        $irtibat_eski=$anket_bilgi[0]["irtibat"];
        $tarih_eski=$anket_bilgi[0]["tarih"];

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
                        Anket Katılımcı İşlemleri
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

                                if(!empty($_POST["varlik_grubu"]) &&!empty($_POST["tarih"]) && !empty($_POST["anket"])  && !empty($_POST["katilimci"]) && !empty($_POST["gorev"]) && !empty($_POST["kurum"]) && !empty($_POST["irtibat"]))
                                {
                                    $kontrol=$db->listele("anket_bilgi","*","anket_id=? AND varlik_grubu_id=? AND katilimci=? AND gorev=? AND birim=? AND irtibat=? AND tarih=? AND durum=? AND id<>?",array($_POST["anket"],guvenlik($_POST["varlik_grubu"]),guvenlik($_POST["katilimci"]),guvenlik($_POST["gorev"]),guvenlik($_POST["kurum"]),guvenlik($_POST["irtibat"]),$_POST["tarih"],1,$id));
                                    if(count($kontrol)==0)
                                    {
                                        $basarili[]=$db->guncelle("anket_bilgi","anket_id=?,varlik_grubu_id=?,katilimci=?,gorev=?,birim=?,irtibat=?,tarih=?,deg_bilgi=?",
                                            array($_POST["anket"],guvenlik($_POST["varlik_grubu"]),guvenlik($_POST["katilimci"]),guvenlik($_POST["gorev"]),guvenlik($_POST["kurum"]),guvenlik($_POST["irtibat"]),$_POST["tarih"],deg_bilgi_getir($db),$id),"id=?");
                                        sweet_mesaj("BAŞARILI","success","<p>Başarıyla kayıt güncellendi</p>",$_SERVER['PHP_SELF']);
                                    }
                                    else
                                    {
                                        sweet_mesaj("UYARI","warning","Katılımcı bilgisi kayıtlıdır",$_SERVER['PHP_SELF']);
                                    }


                                }
                                else
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen tüm alanları seçiniz","");
                                }

                            }
                            ?>
                            <form id="anket_guncelle" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Anket Seçiniz:</label>
                                                    <select name="anket" id="anket" class="form-control select2">
                                                        <?php
                                                        $anketler=$db->listele("anket","*","durum=?",array(2));
                                                        if(count($anketler)>0)
                                                        {

                                                            foreach ($anketler as $anket)
                                                            {
                                                                $ek="";
                                                                if($anket_id_eski==$anket["id"])
                                                                    {
                                                                        $ek='selected';
                                                                    }
                                                                echo '<option value="'.$anket["id"].'" '.$ek.'>'.tarih_cevir($anket["anket_tarihi"]).'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Varlık Grubu Seçiniz:</label>
                                                    <select name="varlik_grubu" id="varlik_grubu" class="form-control select2">
                                                        <?php
                                                        $varlik_alt_gruplari=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
                                                        if(count($varlik_alt_gruplari)>0)
                                                        {

                                                            foreach ($varlik_alt_gruplari as $varlik_alt_grubu)
                                                            {
                                                                $ek="";
                                                                if($varlik_grubu_id_eski==$varlik_alt_grubu["id"])
                                                                {
                                                                    $ek='selected';
                                                                }
                                                                echo '<option value="'.$varlik_alt_grubu["id"].'" '.$ek.'>'.$varlik_alt_grubu["grup_no"].' '.$varlik_alt_grubu["grup_adi"].'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Anket Personeli Katılım Tarihi</label>
                                                    <input type="date" name="tarih" class="form-control" value="<?php echo $tarih_eski;?>">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label>Katılımcı İsim Soy isim</label>
                                                <input type="text" name="katilimci" class="form-control" value="<?php echo $katilimci_eski;?>">
                                            </div>
                                            <div class="col-md-12">
                                                <label>Ünvanı/Görevi</label>
                                                <input type="text" name="gorev" class="form-control" value="<?php echo $gorev_eski;?>">
                                            </div>
                                            <div class="col-md-12">
                                                <label>Kurumu/Birimi</label>
                                                <input type="text" name="kurum" class="form-control" value="<?php echo $birim_eski;?>">
                                            </div>
                                            <div class="col-md-12">
                                                <label>İrtibat Bilgisi</label>
                                                <input type="text" name="irtibat" class="form-control" value="<?php echo $irtibat_eski;?>">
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

    $anket_bilgi=$db->listele("anket_bilgi","*","id=?",array(intval($id)));
    if(count($anket_bilgi)>0)
    {
        $anket_id_eski=$anket_bilgi[0]["anket_id"];
        $katilimci_eski=$anket_bilgi[0]["katilimci"];
        $gorev_eski=$anket_bilgi[0]["gorev"];
        $birim_eski=$anket_bilgi[0]["birim"];
        $irtibat_eski=$anket_bilgi[0]["irtibat"];
        $tarih_eski=$anket_bilgi[0]["tarih"];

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
                        Ankettten Anket Personeli Çıkarma
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Anket Seçiniz:</label>
                                            <select name="anket" id="anket" class="form-control select2">
                                                <?php
                                                $anket_liste=$db->listele("anket","*","durum=?",array(2));
                                                if(count($anket_liste)>0)
                                                {

                                                    foreach ($anket_liste as $ankt_blg)
                                                    {
                                                        echo '<option value="'.$ankt_blg["id"].'">'.tarih_cevir($ankt_blg["anket_tarihi"]).'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Dosya Seçiniz</label>
                                            <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                                        </div>
                                        <div class="form-group">
                                            <button  type="submit" id="varlik_ekle" name="varlik_ekle" class=" btn btn-primary btn-block">Yükle</button>
                                        </div>
                                        <div id="loading" style="align: center">

                                        </div>
                                        <div id="err"></div>
                                        <div id="durum"></div>
                                    </form>
                                </div>

                            </div>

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
                        Anket Katılımcı Bilgisi <a href="anket_katilimci_sablon_olustur.php">Şablon İndir</a>
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">

                                <div class="col-md-3">
                                    <h4 style="text-align: center;color:red">Ankete Katılımcıyı Excel Dosyası Yükleyerek Atama Ekranı</h4>
                                    <div style="border:1px solid red;padding:10px;">
                                        <p style="font-size: 16px;font-weight: bold;">Ankete katılımcıyı excel dosyası kullanarak atamak için aşağıdaki formu kullanabilirsiniz.</p>
                                        <p style="font-size: 16px;font-weight: bold;">Şablonu aşağıdan indirip,içeriğini değiştirip yükleyebilirsiniz</p>
                                        <a class="btn btn-danger" href="anket_katilimci_sablon_olustur.php">Şablon İndir</a>
                                    </div>
                                    <form id="excel_form"  method="post" enctype="multipart/form-data">

                                        <div class="form-group">
                                            <label>Anket Seçiniz</label>
                                            <select name="anket" id="anket" class="form-control select2">
                                                <?php
                                                $anketler=$db->listele("anket","*","durum=?",array(2));
                                                if(count($anketler)>0)
                                                {
                                                    foreach ($anketler as $anket)
                                                    {
                                                        echo '<option value="'.$anket["id"].'">'.tarih_cevir($anket["anket_tarihi"]).' '.$anket["anket_adi"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                            <div class="form-group">
                                                <label>Dosya Seçiniz</label>
                                                <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                                            </div>
                                            <div class="form-group">
                                                <button  type="submit" id="yukle" name="yukle" class=" btn btn-primary btn-block">Yükle</button>
                                            </div>
                                            <div id="loading" style="align: center">

                                            </div>
                                            <div id="err"></div>
                                            <div id="durum"></div>

                                    </form>
                                </div>
                                <div class="col-md-9">
                                    <h3 style="text-align: center;color:red">Ankete Katılımcı  Atama Ekranı</h3>

                                    <?php
                                    if(isset($_POST["kaydet"]))
                                    {      $basarili=array();
                                        $hatalar=array();

                                        if(!empty($_POST["tarih"]) && !empty($_POST["anket"]) && !empty($_POST["varlik_grubu"]))
                                        {
                                            foreach ($_POST["katilimci"] as $key=>$katilimci)
                                            {
                                                if(!empty($katilimci) && !empty($_POST["gorev"][$key]) && !empty($_POST["kurum"][$key]) && !empty($_POST["irtibat"][$key]))
                                                {
                                                    $kontrol=$db->listele("anket_bilgi","*","anket_id=? AND varlik_grubu_id=? AND katilimci=? AND gorev=? AND birim=? AND irtibat=? AND tarih=? AND durum=?",array($_POST["anket"],guvenlik($_POST["varlik_grubu"]),guvenlik($katilimci),guvenlik($_POST["gorev"][$key]),guvenlik($_POST["kurum"][$key]),guvenlik($_POST["irtibat"][$key]),$_POST["tarih"],1));
                                                    if(count($kontrol)==0)
                                                    {
                                                        $basarili[]=$db->ekle("anket_bilgi","anket_id,varlik_grubu_id,katilimci,gorev,birim,irtibat,tarih,durum,kayit_bilgi","?,?,?,?,?,?,?,?,?",
                                                            array($_POST["anket"],guvenlik($_POST["varlik_grubu"]),guvenlik($katilimci),guvenlik($_POST["gorev"][$key]),guvenlik($_POST["kurum"][$key]),guvenlik($_POST["irtibat"][$key]),$_POST["tarih"],1,1));
                                                    }
                                                    else
                                                    {
                                                        $hatalar[]="<p><b>".($key+1).". </b> satırdaki katılımcı bilgisi kayıtlıdır.</p>";
                                                    }

                                                }
                                                else if(empty($katilimci) && empty($_POST["gorev"][$key]) && empty($_POST["kurum"][$key]) && empty($_POST["irtibat"][$key]))
                                                {
                                                    continue;
                                                }
                                                else
                                                {
                                                    $hatalar[]="<p><b>".($key+1).". </b> satırda Boş alanlar var.</p>";
                                                }

                                            }
                                            $hatalar_metin="";
                                            if(count($hatalar)>0)
                                            {
                                                foreach($hatalar as $hata2)
                                                {
                                                    $hatalar_metin.=$hata2;
                                                }
                                            }

                                            if(count($basarili)>0)
                                            {
                                                sweet_mesaj("BAŞARILI","success","<p>Başarıyla kayıt gerçekleşti</p>".$hatalar_metin,"");
                                            }
                                            else
                                            {
                                                if(count($hatalar)>0)
                                                {
                                                    sweet_mesaj("UYARI","warning",$hatalar_metin,"");
                                                }
                                            }

                                        }
                                        else
                                        {
                                            sweet_mesaj("UYARI","warning","Lütfen tarih ve anket seçiniz","");
                                        }

                                    }
                                    ?>
                                    <form id="anket_kaydet" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Anket Seçiniz:</label>
                                                    <select name="anket" id="anket" class="form-control select2">
                                                        <?php
                                                        $anketler=$db->listele("anket","*","durum=?",array(2));
                                                        if(count($anketler)>0)
                                                        {
                                                            foreach ($anketler as $anket)
                                                            {
                                                                echo '<option value="'.$anket["id"].'">'.tarih_cevir($anket["anket_tarihi"]).' '.$anket["anket_adi"].'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Varlık Grubu Seçiniz:</label>
                                                    <select name="varlik_grubu" id="varlik_grubu" class="form-control select2">
                                                        <?php
                                                        $varlik_alt_gruplari=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
                                                        if(count($varlik_alt_gruplari)>0)
                                                        {
                                                            foreach ($varlik_alt_gruplari as $varlik_alt_grubu)
                                                            {
                                                                echo '<option value="'.$varlik_alt_grubu["id"].'">'.$varlik_alt_grubu["grup_no"].' '.$varlik_alt_grubu["grup_adi"].'</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Anket Personeli Katılım Tarihi</label>
                                                    <input type="date" name="tarih" class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        for($i=0;$i<9;$i++)
                                        {
                                            ?>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Katılımcı İsim Soy isim</label>
                                                        <input type="text" name="katilimci[<?php echo $i;?>]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Ünvanı/Görevi</label>
                                                        <input type="text" name="gorev[<?php echo $i;?>]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Kurumu/Birimi</label>
                                                        <input type="text" name="kurum[<?php echo $i;?>]" class="form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>İrtibat Bilgisi</label>
                                                        <input type="text" name="irtibat[<?php echo $i;?>]" class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>

                                        <div class="form-group">
                                            <input type="submit" id="kaydet" class=" btn btn-primary" name="kaydet" value="Kaydet">
                                        </div>
                                    </form>
                                </div>
                            </div>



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
                                    <th>Varlık Grubu</th>
                                    <th>Katılımcı</th>
                                    <th>Görevi</th>
                                    <th>Birim</th>
                                    <th>İrtibat</th>
                                    <th>Ankete Katılma Tarihi</th>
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
                url: "fetch_data.php?islem=anket_katilimci",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'anket_adi'},
                    {data: 'anket_tarihi'},
                    {data: 'grup_no'},
                    {data: 'katilimci'},
                    {data: 'gorev'},
                    {data: 'birim'},
                    {data: 'irtibat'},
                    {data: 'tarih'}



                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var grup = row.grup_no+' '+row.grup_adi;

                            var html = `${grup} `;

                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 9
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 10
                    },


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            var ss='';
            $.ajax({
                url: "ajaxislemler.php?islem=anket_katilimci_excel_kontrol",
                type: "POST",
                data:  datform,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend:function(){
                    ss=setInterval(function(){$('#durum').load('oran_oku.php');},3000);
                },
                success: function(data)
                {
                    clearInterval(ss);
                    $("#excel_form")[0].reset();
                    if(data.trim()==1)
                    {

                        $.ajax({
                            url: "ajaxislemler.php?islem=anket_katilimci_excel_kaydet",
                            type: "POST",
                            data: datform,
                            contentType: false,
                            cache: false,
                            processData: false,
                            beforeSend:function(){
                                ss=setInterval(function(){$('#durum').load('oran_oku.php');},1000);
                            },
                            success: function(data2)
                            {
                                clearInterval(ss);
                                $('#loading').html('');
                                if(data2.trim()==1)
                                {
                                    $("#loading").html("");
                                    $("#durum").html("Kayıt gerçekleşti");
                                }
                                else
                                {
                                    $("#loading").html("");
                                    $("#durum").html("Hatalar bulunmaktadır.");
                                    var data_dizi=data2.split("+");
                                    $("#err").html('');
                                    for(i=0;i<data_dizi.length;i++)
                                    {
                                        $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                                    }
                                }
                            }
                        });
                    }
                    else
                    {
                        $("#loading").html("");
                        $("#durum").html("");
                        var data_dizi=data.split("+");
                        $("#err").html('');
                        for(i=0;i<data_dizi.length;i++)
                        {
                            $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                        }

                    }


                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
                }
            });
        }));
    });




</script>
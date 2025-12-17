<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>
    .modal-dialog {
        width: 250px;
    }
    .modal-header {
        background-color: #337AB7;
        padding:16px 16px;
        color:#FFF;
        border-bottom:2px dashed #337AB7;
    }
</style>
<div class="content-wrapper">
    <?php
    if(isset($_GET["islem"]))
    {
    switch($_GET["islem"])
    {
    case 'guncelle':
    if(isset($_GET["id"]))
    {
        $id=base64_decode($_GET["id"]);
        $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array($id));
        ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Güncelleme
                    </h3>
                    <button type="button" id="excel_btn_sec" class="btn btn-primary">Excel Dosyası ile Yükle</button>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Tedbir Adı</label>
                                    <input type="text" name="tedbir_adi" class="form-control"  value="<?php echo $tedbirler_bilgi[0]["tedbir_adi"];?>">
                                </div>
                                <div class="form-group">
                                    <label>Tedbir Tanımı</label>
                                    <textarea name="tedbir_tanimi" class="form-control"><?php echo $tedbirler_bilgi[0]["tedbir_aciklama"];?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Tedbir Seviyesi</label>
                                    <select class="form-control select2" style="width: 100%;" name="tedbir_seviyesi" id="tedbir_seviyesi">
                                        <?php
                                        $degerler=array("1","2","3");
                                        foreach($degerler as $deger)
                                        {
                                            $ek="";
                                            if( $tedbirler_bilgi[0]["tedbir_seviyesi"]==$deger)
                                            {
                                                $ek="selected";
                                            }
                                            echo ' <option value="'.$deger.'" '.$ek.'>'.$deger.'</option>';
                                        }
                                        ?>


                                    </select>
                                </div>

                                <div class="form-group">
                                    <button type="submit" id="tedbir_guncelle" name="tedbir_guncelle" class=" btn btn-primary">GÜNCELLE</button>
                                </div>

                            </form>
                            <?php
                            if(isset($_POST["tedbir_guncelle"]))
                            {

                                if(empty($_POST["tedbir_adi"]) || empty($_POST["tedbir_tanimi"]) || empty($_POST["tedbir_seviyesi"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {

                                    $tedbir_adi=guvenlik($_POST["tedbir_adi"]);

                                    $tedbir_tanimi=guvenlik($_POST["tedbir_tanimi"]);
                                    $tedbir_seviyesi=$_POST["tedbir_seviyesi"];
                                    $kayit_id=kayit_bilgi_getir($db);

                                    $tedbir_kontrol=$db->listele("tedbirler","*","tedbir_adi=? AND tedbir_baslik_id=? AND id<>?",array($tedbir_adi,$tedbirler_bilgi[0]["tedbir_baslik_id"],$id));
                                    if(count($tedbir_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("tedbirler","tedbir_adi=?,tedbir_aciklama=?,tedbir_seviyesi=?,deg_bilgi=?",array( $tedbir_adi,$tedbir_tanimi,$tedbir_seviyesi,$kayit_id,$id),"id=?");
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt güncellendi","tedbir.php");

                                        }
                                        else
                                        {
                                            sweet_mesaj("Hata","error","Güncelleme işlemi başarısız","tedbir.php");
                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Hata","warning","Tedbir kayıtlıdır","");

                                    }



                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tedbir Grubu</th>
                                    <th>Tedbir No</th>
                                    <th>Tedbir Adı</th>
                                    <th>Tedbir Açıklaması</th>
                                    <th>Tedbir Seviyesi</th>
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
            window.location.href=<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>
        </script>
    <?php
    }

    break;
    case 'sil':
    if(isset($_GET["id"]))
    {
    $id=base64_decode($_GET["id"]);
    $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array($id));
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Silme
                    </h3>

                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Tedbir Silme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <input type="hidden" name="tedbir_id" value="<?php echo $tedbirler_bilgi[0]["id"];?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        Tedbiri Silmek istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="tedbir_sil" name="tedbir_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="tedbir_silme" name="tedbir_silme" class=" btn btn-succes">SİLME</button>
                                    </div>
                                </div>


                            </form>
                            <?php
                            if(isset($_POST["tedbir_sil"]))
                            {

                                if(empty($_POST["tedbir_id"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $kayit_id=kayit_bilgi_getir($db);

                                    $sonuc=$db->guncelle("tedbirler","durum=?,deg_bilgi=?",array( 0,$kayit_id,$_POST["tedbir_id"]),"id=?");
                                    if($sonuc)
                                    {
                                        sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt silindi","tedbir.php");

                                    }
                                    else
                                    {
                                        sweet_mesaj("Hata","error","Silme işlemi başarısız","tedbir.php");
                                    }




                                }
                            }
                            ?>
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tedbir Grubu</th>
                                    <th>Tedbir No</th>
                                    <th>Tedbir Adı</th>
                                    <th>Tedbir Açıklaması</th>
                                    <th>Tedbir Seviyesi</th>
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
            window.location.href=<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>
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
                        Ankete Kullanıcı Yükleme Alanı
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Ankete Kullanıcı Yükleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form id="excel_form"  enctype="multipart/form-data">

                                    <div class="form-group">
                                        <label>Anket Seçiniz:</label>
                                        <select name="anket" id="anket" class="form-control select2">
                                            <?php
                                            $anketler=$db->listele("anket","*","durum=?",array(2));
                                            if(count($anketler)>0)
                                            {
                                                foreach ($anketler as $anket)
                                                {
                                                    echo '<option value="'.$anket["id"].'">'.tarih_cevir($anket["anket_tarihi"]).'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>

                                <div class="form-group">
                                    <label>Excel Dosyası Seçiniz</label>
                                    <input type="file" name="excel_dosya" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <button type="submit" id="excel_ekle_btn" name="excel_ekle_btn" class=" btn btn-primary">Gönder</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
                <div id="result"></div>
            </div>
        </div>

        <?php
    }
    ?>



    <!-- /.content -->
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




<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $("#excel_btn_sec").click(function (){
        $("#exce_tedbir").modal();
    });
    $('#excel_form').on('submit',function(e){
        e.preventDefault();
        $.ajax({
            url: 'ajaxislemler.php?islem=excel_ankete_katilimci_ekle', // Verileri Post Ettiğimiz dosya adı
            type: 'POST', // Form Metodumuz
            data: new FormData(this), // Form ile gelen verilerimiz
            contentType: false,
            processData: false,
            beforeSend: function(){
                // Form Post edildikten sonra yapılacak işlem
                $('#result').html('<div class="progress"><div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width:100%;"><span class="sr-only">Lütfen Bekleyiniz....</span></div></div>');
            },
            success: function(data){
                // upload.php dosyamıza verilerin gönderildikten sonra işlem başarılı ise upload.php ile gelen sonuç değerini yazdıracağımız satır
                $('#result').html(data);
                $('#excel_form')[0].reset(); // İşlem başarılı olduktan sonra formu sıfırlar
            }
        });
    });


</script>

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

        $soru_bilgi=$db->listele("denetim_soru","*","id=?",array(intval($id)));
    if(count($soru_bilgi)>0)
    {
        $soru_icerik=$soru_bilgi[0]["soru"];
        $tedbir_no=$soru_bilgi[0]["tedbir_no"];
        $denetim_yontem_onerileri=explode("+",$soru_bilgi[0]["denetim_yontem_onerileri"]);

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
                        Denetleme Sorusu  Güncelleme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Denetleme Sorusu  Güncelleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">
                                    <label>Denetim Yöntemleri Seçiniz</label>
                                    <select class="form-control select2" multiple="multiple" style="width: 100%;" name="denetim_yontemleri[]" id="denetim_yontemleri">
                                        <?php
                                        $denetim_yontemleri_kontrol = $db->listele("denetim_yontemleri", "*", "durum=?", array(1));
                                        if(count($denetim_yontemleri_kontrol)>0)
                                        {
                                            foreach($denetim_yontemleri_kontrol as $d)
                                            {
                                                $ek="";
                                                if(in_array($d["id"],$denetim_yontem_onerileri))
                                                {
                                                    $ek="selected";
                                                }
                                                echo '<option value="'.$d["id"].'" '.$ek.'>'.$d["yontem"].' - '.$d["yontem_kisaltma"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru" class="form-control"><?php echo $soru_icerik;?></textarea>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="soru_guncelle" class=" btn btn-primary" name="soru_guncelle" value="Güncelle">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["soru_guncelle"]))
                            {
                                if(empty($_POST["soru"]) || empty($_POST["denetim_yontemleri"]))
                                {

                                    red_alert("Lütfen Tüm alanları doldurunuz");
                                }
                                else
                                {
                                    $soruu=guvenlik($_POST["soru"]);
                                    $d_y="";
                                    foreach($_POST["denetim_yontemleri"] as $kk=>$dy)
                                    {
                                        if($kk==0)
                                        {
                                            $d_y=$dy;
                                        }
                                        else
                                        {
                                            $d_y.="+".$dy;
                                        }
                                    }
                                    $kayit_id=deg_bilgi_getir($db);

                                    $soru_kontrol=$db->listele("denetim_soru","*","tedbir_no=? AND soru=? AND id<>?",array( $tedbir_no,$soruu,intval($id)));
                                    if(count($soru_kontrol)==0)
                                    {
                                        $sonuc=$db->guncelle("denetim_soru","soru=?,denetim_yontem_onerileri=?,deg_bilgi=?",array($soruu,$d_y,$kayit_id,intval($id)),"id=?");
                                        if($sonuc)
                                        {
                                            sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt güncellendi",$_SERVER['PHP_SELF']);

                                        }
                                        else
                                        {
                                            sweet_mesaj("Uyarı","error","Hata!","");
                                        }
                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı","warning","Soru zaten kayıtlıdır!","");
                                    }


                                }
                                ?>
                                <script>
                                    var path = window.location.pathname.split('/');
                                    var uzunluk=path.length;
                                    var adres="";
                                    adres=path[(uzunluk-1)];
                                    setTimeout(function(){ window.location.href=adres }, 2000);
                                </script>
                                <?php
                            }
                            ?>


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

    $soru_bilgi=$db->listele("denetim_soru","*","id=?",array(intval($id)));
    if(count($soru_bilgi)>0)
    {
        $soru_icerik=$soru_bilgi[0]["soru"];
        $tedbir_no=$soru_bilgi[0]["tedbir_no"];
        $denetim_yontem_onerileri=explode("+",$soru_bilgi[0]["denetim_yontem_onerileri"]);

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
                        Denetleme Sorusu  Silme
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">Denetleme Sorusu  Silme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                                <div class="form-group">

                                    <input type="hidden" name="soru_id" class="form-control" value="<?php echo $soru_bilgi[0]["id"];?>">
                                </div>
                                <div class="timeline-item" style="margin:20px;padding: 20px;border:1px solid black;">

                                    <h3 class="timeline-header">Silme Onayı</h3>

                                    <div class="timeline-body" style="font-size:16px;">
                                        Soruyu Silmek istiyor musunuz?
                                    </div>
                                    <div class="timeline-footer">
                                        <button type="submit" id="soru_sil" name="soru_sil" class=" btn btn-danger">SİL</button>
                                        <button type="button" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'];?>'" id="soru_silme" name="tedbir_silme" class=" btn btn-succes">SİLME</button>
                                    </div>
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["soru_sil"]))
                            {
                                if(empty($_POST["soru_id"]))
                                {
                                    sweet_mesaj("UYARI","warning","Lütfen Tüm alanları doldurunuz",htmlspecialchars($_SERVER["PHP_SELF"]));

                                }
                                else
                                {


                                    $kayit_id=deg_bilgi_getir($db);


                                    $sonuc=$db->guncelle("denetim_soru","durum=?,deg_bilgi=?",array(0,$kayit_id,intval($id)),"id=?");
                                    if($sonuc)
                                    {
                                        sweet_mesaj("Başarılı","success","Başarılı bir şekilde kayıt silindi",$_SERVER['PHP_SELF']);

                                    }
                                    else
                                    {
                                        sweet_mesaj("Uyarı","error","Hata!","");
                                    }



                                }
                                ?>
                                <script>
                                    var path = window.location.pathname.split('/');
                                    var uzunluk=path.length;
                                    var adres="";
                                    adres=path[(uzunluk-1)];
                                    setTimeout(function(){ window.location.href=adres }, 2000);
                                </script>
                                <?php
                            }
                            ?>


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
            <div class="col-md-3">
                <section class="content-header">
                    <h3>
                        Excel Dosyasından Soru Yükleme İşlemleri
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <div class="box-body">
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Excel Dosyası Seçiniz</label>
                                    <input type="file" name="excel_dosya" class="form-control">
                                </div>
                                <div class="form-group">
                                    <input type="submit" id="excel_btn" class=" btn btn-primary" name="excel_btn" value="Gönder">
                                </div>
                            </form>
                            <?php
                            if(isset($_POST["excel_btn"]))
                            {
                                if(!empty($_FILES['excel_dosya']["name"]) && !yasakli_kontrol($_FILES['excel_dosya']["name"])){

                                    $uploadfolder = 'excel_dosya';
                                    $file = $_FILES['excel_dosya'];
                                    $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                                    $url_decode = urldecode($file['name']);

                                    $new_name=explode(".",$url_decode);
                                    $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                                    if (in_array($file['type'], $formats)) {
                                        // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                                        $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);

                                        if(move_uploaded_file($file['tmp_name'], $upload_file))
                                        {
                                            $filename = $rand.'.'.end($new_name);
                                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                            if ( $xlsx = SimpleXLSX::parse($upload_file))
                                            {
                                                $sheets = $xlsx->sheetNames();

                                                $dim = $xlsx->dimension(0);
                                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                                $num_rows = $dim[1];//satırlar
                                                $datas = $xlsx->rows(0);
                                                $baslik_dizi=array("Sıra","Tedbir","Soru","Yöntem");
                                                $hata_dizi=array();
                                                $hata_dizi_sira=0;
                                                if($num_cols==4)
                                                {
                                                    foreach($datas[0] as $col)
                                                    {
                                                        if(empty(trim($col)))
                                                        {
                                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları boştur.</div>';
                                                            $hata_dizi_sira++;

                                                        }
                                                        else
                                                        {
                                                            if(!in_array(trim($col),$baslik_dizi))
                                                            {
                                                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hataaa.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                                                $hata_dizi_sira++;

                                                            }

                                                        }

                                                    }

                                                }
                                                else
                                                {
                                                    $hata_dizi[$hata_dizi_sira]= $num_cols.'<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                                    $hata_dizi_sira++;
                                                }

                                                if(count($hata_dizi)==0)
                                                {
                                                    $sonuc_dizi3=array();
                                                    $sonuc_dizi_sira3=0;
                                                    for($j=1;$j<$num_rows;$j++)
                                                    {

                                                        $yontem_oneri_dizi = explode(",",$datas[$j][3]);
                                                        foreach($yontem_oneri_dizi as $yod)
                                                        {
                                                            if(!empty(trim($yod)))
                                                            {
                                                                $sorgu_yontem=$db->prepare("SELECT * FROM denetim_yontemleri WHERE yontem=? AND durum=?");
                                                                $sorgu_yontem->execute(array(trim($yod),1));
                                                                $sorgu_yontem_bilgi= $sorgu_yontem->fetchAll(PDO::FETCH_ASSOC);
                                                                if(count($sorgu_yontem_bilgi)==0)
                                                                {
                                                                    $kisaltma=ilkharfal($yod);
                                                                    $sorgu_yontem2=$db->prepare("INSERT INTO denetim_yontemleri(yontem_kisaltma,yontem,durum,kayit_bilgi) VALUES(?,?,?,?)");
                                                                    $snc=$sorgu_yontem2->execute(array($kisaltma,trim($yod),1,1));
                                                                    $sonuc_dizi3[$sonuc_dizi_sira3]=$snc;
                                                                    $sonuc_dizi_sira3++;
                                                                }
                                                            }
                                                        }


                                                    }
                                                    if(in_array(0,$sonuc_dizi3))
                                                    {
                                                        echo '<div class="alert alert-danger"><strong>Hata.!</strong>Denetim Yöntem Ekleme Hatası.</div>';
                                                    }
                                                    else
                                                    {
                                                        $sonuc_dizi4=array();
                                                        $sonuc_dizi_sira4=0;
                                                        for($j=1;$j<$num_rows;$j++)
                                                        {

                                                            $yontem_oneri_dizi = explode(",",$datas[$j][3]);
                                                            $yontem_birlesik="";
                                                            foreach($yontem_oneri_dizi as $ky=>$yod)
                                                            {
                                                                if(!empty(trim($yod)))
                                                                {
                                                                    $sorgu_yontem=$db->prepare("SELECT * FROM denetim_yontemleri WHERE yontem=? AND durum=?");
                                                                    $sorgu_yontem->execute(array(trim($yod),1));
                                                                    $sorgu_yontem_bilgi= $sorgu_yontem->fetchAll(PDO::FETCH_ASSOC);
                                                                    if($ky==0)
                                                                    {
                                                                        $yontem_birlesik=$sorgu_yontem_bilgi[0]["id"];
                                                                    }
                                                                    else
                                                                    {
                                                                        $yontem_birlesik.="+".$sorgu_yontem_bilgi[0]["id"];
                                                                    }
                                                                }
                                                            }
                                                            if(!empty(trim($datas[$j][3])))
                                                            {
                                                                $sorgu_tedbir_no_sorgu=$db->prepare("SELECT * FROM tedbirler WHERE tedbir_no=? AND durum=?");
                                                                $sorgu_tedbir_no_sorgu->execute(array(trim($datas[$j][1]),1));
                                                                $sorgu_tedbir_no_bilgi= $sorgu_tedbir_no_sorgu->fetchAll(PDO::FETCH_ASSOC);
                                                                if(count($sorgu_tedbir_no_bilgi)>0)
                                                                {
                                                                    $sd=trim($datas[$j][2]);

                                                                    $sorgu_denetim_soru=$db->prepare("SELECT * FROM denetim_soru WHERE tedbir_no=? AND soru=? AND durum=?");
                                                                    $sorgu_denetim_soru->execute(array($sorgu_tedbir_no_bilgi[0]["id"],trim($sd),1));
                                                                    $sorgu_denetim_bilgi= $sorgu_denetim_soru->fetchAll(PDO::FETCH_ASSOC);
                                                                    if(count($sorgu_denetim_bilgi)==0)
                                                                    {
                                                                        $sorgu_denetim_soru2=$db->prepare("INSERT INTO denetim_soru(soru,denetim_yontem_onerileri,tedbir_no,durum,kayit_bilgi) VALUES(?,?,?,?,?)");
                                                                        $snc=$sorgu_denetim_soru2->execute(array(trim($sd),$yontem_birlesik,$sorgu_tedbir_no_bilgi[0]["id"],1,1));
                                                                        $sonuc_dizi4[$sonuc_dizi_sira4]=$snc;
                                                                        $sonuc_dizi_sira4++;
                                                                    }
                                                                    else
                                                                    {
                                                                        //warning_alert("Soru zaten kayıtıdır");
                                                                    }



                                                                }
                                                                else
                                                                {
                                                                    echo $datas[$j][1]."Bulunamadı<br>";
                                                                    continue;
                                                                }



                                                            }
                                                            else
                                                            {
                                                                warning_alert($datas[$j][0]." Tedbir No alanı boş");
                                                                continue;
                                                            }



                                                        }
                                                    }



                                                    echo '<div class="alert alert-success"><strong>Başarılı.!</strong>Başarılı bir şekilde sorular eklendi.</div>';
                                                }
                                                else
                                                {
                                                    foreach($hata_dizi as $hd)
                                                    {
                                                        echo $hd;
                                                    }
                                                }


                                                unlink($upload_file);

                                            }

                                            unlink($upload_file);
                                        }


                                    }
                                    else
                                    {
                                        echo '<div class="alert alert-danger"><strong>Hata.!</strong> Bir hata oluştu lütfen web yöneticinize başvurunuz. Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                                    }
                                }
                                else
                                {
                                    warning_alert("Lütfen dosya seçiniz");
                                }
                            }
                            ?>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-md-9">
                <section class="content-header">
                    <h3>
                        Denetim Soru İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Soru Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <form id="form_soru_kaydet" action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="form-group">
                                    <label>Tedbir Ana Başlık Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="tedbir_ana_baslik" id="tedbir_ana_baslik">
                                        <?php
                                        $tedbir_ana_baslik_kontrol = $db->listele("tedbir_ana_baslik", "*", "durum=?", array(1));
                                        if(count($tedbir_ana_baslik_kontrol)>0)
                                        {
                                            foreach($tedbir_ana_baslik_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.$d["baslik_no"].' - '.$d["baslik_adi"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tedbir Alt Başlık Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="tedbir_alt_baslik" id="tedbir_alt_baslik">

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tedbir  Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="tedbir" id="tedbir">

                                    </select>
                                </div>
                                <script>
                                    $("#tedbir_ana_baslik").change(function(){

                                        $.ajax({
                                            url:'ajaxislemler.php?islem=tedbiraltbaslikgetir',
                                            data:'anabaslik='+ $("#tedbir_ana_baslik").val(),
                                            type:'POST',
                                            beforeSend:function(){
                                                $("#tedbir_alt_baslik").html("");
                                                $("#tedbir").html("");
                                                $("#loadingmodel").modal(
                                                    {
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    }
                                                )
                                            },
                                            success:function(e){
                                                $("#loadingmodel").modal('hide');
                                                $("#tedbir_alt_baslik").html(e);
                                            }
                                        })

                                    });
                                    $("#tedbir_alt_baslik").change(function(){

                                        $.ajax({
                                            url:'ajaxislemler.php?islem=tedbirgetir',
                                            data:'altbaslik='+ $("#tedbir_alt_baslik").val(),
                                            type:'POST',
                                            beforeSend:function(){
                                                $("#tedbir").html("");
                                                $("#loadingmodel").modal(
                                                    {
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    }
                                                )
                                            },
                                            success:function(e){
                                                $("#loadingmodel").modal('hide');
                                                $("#tedbir").html(e);
                                            }
                                        })

                                    });
                                </script>
                                <div class="form-group">
                                    <label>Denetim Yöntemleri Seçiniz</label>
                                    <select class="form-control select2" multiple="multiple" style="width: 100%;" name="denetim_yontemleri[]" id="denetim_yontemleri">
                                        <?php
                                        $denetim_yontemleri_kontrol = $db->listele("denetim_yontemleri", "*", "durum=?", array(1));
                                        if(count($denetim_yontemleri_kontrol)>0)
                                        {
                                            foreach($denetim_yontemleri_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.$d["yontem"].' - '.$d["yontem_kisaltma"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru[]" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru[]" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru[]" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru[]" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Denetim Sorusu</label>
                                    <textarea name="soru[]" class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <input type="submit" id="soru_ekle" class=" btn btn-primary" name="soru_ekle" value="Kaydet">
                                </div>
                            </form>
                            <script>
                                $("#form_soru_kaydet").submit(function(k){
                                    k.preventDefault();
                                    $.ajax({
                                        url:'ajaxislemler.php?islem=denetimsorukaydet',
                                        type:'POST',
                                        data:$("#form_soru_kaydet").serialize(),
                                        success:function (e){
                                            Swal.fire({
                                                title: 'İşlem Sonucu',
                                                html: '<h4>'+e+'</h4>',
                                                icon: 'success'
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
                                <th>Tedbir No</th>
                                <th>Soru</th>
                                <th>Denetim Yöntemi</th>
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
                url: "fetch_data.php?islem=denetim_soru",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'tedbir_adi'},
                    {data: 'soru'},
                    {data: 'denetim_yontemi'}



                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = `${row.tedbir_no} ${row.tedbir_adi}`;

                            return html;
                        }, targets: 1
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        }, targets: 4
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html = ` <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?islem=sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        }, targets: 5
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
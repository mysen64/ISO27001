<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor_smtp/autoload.php';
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
                    <h3 class="box-title"> Görev Atama Alanı</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <?php
                    if(isset($_POST["kaydet"]))
                    {
                        $hatalar=array();
                        $zorunlular=array($_POST["tarihbaslangic"],$_POST["tarihbitis"],$_POST["aciklama"],$_POST["gorev"],count($_POST['kullanici']));
                        foreach($zorunlular as $zorunlu)
                        {
                            if(empty($zorunlu))
                            {
                                $hatalar[]=1;
                            }
                        }

                        if(count($hatalar)>0)
                        {
                            sweet_mesaj('UYARI','warning','Tüm alanlar zorunludur','');
                        }
                        else
                        {
                            $baslik=md5($_POST["tarihbaslangic"].$_POST["tarihbitis"].$_POST["gorev"]);
                           $kullanici_gorevleri_kontrol= $db->listele('kullanici_gorevleri','*','baslik=? AND durum=?',array($baslik,1));
                           if(count($kullanici_gorevleri_kontrol)>0)
                           {
                               sweet_mesaj('UYARI','warning',"Görev daha önceden kaydedilmiştir.",'');
                           }
                           else
                           {
                               $db->ekle('kullanici_gorevleri','baslik,aciklama,bas_tarihi,bitis_tarihi,durum,gorev_turu,kayit_bilgi,donem_id','?,?,?,?,?,?,?,?',array($baslik,guvenlik($_POST["aciklama"]),$_POST["tarihbaslangic"],$_POST["tarihbitis"],1,$_POST["gorev"],kayit_bilgi_getir($db),$_SESSION["kullanici_bilgi"]["donem_id"]));
                               $kullanici_gorevleri_bilgi= $db->listele('kullanici_gorevleri','*','baslik=? AND durum=?',array($baslik,1));
                               foreach($_POST["kullanici"] as $kulid)
                               {
                                   $db->ekle('kullanici_gorevleri_kul_gorev','gorev_id,kullanici,durum','?,?,?',array($kullanici_gorevleri_bilgi[0]["id"],$kulid,1));
                               }

                               $body=guvenlik($_POST["aciklama"]);
                             $body.='<h3>Görev Türü Açıklaması</h3>';
                               $body.='<hr>';

                            $gorev_tur_bilgi= $db->listele('gorev_turleri','*','id=?',array($_POST["gorev"]));
                               $body.=$gorev_tur_bilgi[0]["aciklama"];
                               $body.='<h4>Görev Menüleri</h4>';
                            $gorev_meuleri=$db->listele('gorev_menu','*','gorev_turu_id=? AND durum=?',array($gorev_tur_bilgi[0]["id"],1));
                            if(count($gorev_meuleri)>0)
                            {
                                foreach ($gorev_meuleri as $menublg)
                                {
                                    $menubilgi=$db->listele('menu_liste','*','id=?',array($menublg["menu_id"]));
                                    $body.='<a href="'.$menubilgi[0]["menu_link"].'">'.$menubilgi[0]["menu_adi"].'</a><br>';
                                }
                            }

                           $smtp_data_kontrol= $db->listele('smtp_data','*','durum=? AND yazilim_turu=?',array(1,1));

                            if(count($smtp_data_kontrol)>0)
                            {
                                $mail = new PHPMailer(true);
$mail->SMTPOptions = array(
'ssl' => array(
'verify_peer' => false,
'verify_peer_name' => false,
'allow_self_signed' => true
)
);
                                try {
                                    $mail->CharSet = 'utf-8';

                                    $mail->SMTPDebug = 0; // Ayrıntılı hata ayıklama çıktısını etkinleştir
                                    $mail->isSMTP(); // Mailler'ı SMTP kullanacak şekilde ayarla
                                    $mail->Host = $smtp_data_kontrol[0]["host"]; // Ana SMTP sunucusunu belirtin

$mail->SMTPAuth = true; // SMTP kimlik doğrulamasını etkinleştir
                                    $mail->Username = $smtp_data_kontrol[0]["gonderen_mail"]; // SMTP kullanıcı adı
                                    $mail->Password = $smtp_data_kontrol[0]["gonderen_sifre"]; // SMTP şifresi
                                    $mail->SMTPSecure = 'tls';  // TLS şifrelemesini etkinleştir, 'ssl' de kabul edildi
                                    $mail->Port = $smtp_data_kontrol[0]["port"];

                                    $mail->setFrom($smtp_data_kontrol[0]["goruntulenecek_eposta"], $smtp_data_kontrol[0]["goruntulenecek_isim"]); // Mailin göndericisini ayarla
                                    foreach($_POST["kullanici"] as $kulid)
                                    {
                                        $kul_bilgi=$db->listele('kullanici','*','id=?',array($kulid));
                                        $mail->addAddress($kul_bilgi[0]["mail"],$kul_bilgi[0]['isim'].' '.$kul_bilgi[0]['soyisim']); // Bir alıcı ekle
                                    }
                                    $mail->isHTML(true);
                                    $mail->Subject = 'Görev Ataması';
                                    $mail->Body = $body;
                                    $mail->AltBody = $body;
                                    $mail->send();
                                    echo 'Mesaj gönderildi';
                                }
                                catch (Exception $e) {
                                    echo "Mesaj gönderilemedi: {$mail->ErrorInfo}";
                                }
                            }

                           }
                        }
                    }
                    ?>
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Görev Başlangıç Tarihi</label>
                                    <input type="date" class="form-control" name="tarihbaslangic" value="<?php echo date('Y-m-d');?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Görev Bitiş Tarihi</label>
                                    <input type="date" class="form-control" name="tarihbitis" value="<?php echo date('Y-m-d');?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kullanıcılara gönderilecek mesaj</label>
                                    <textarea name="aciklama" class="form-control" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Türü Seçiniz</label>

                                    <select class="form-control select2" style="width: 100%;" name="gorev" id="gorev">
                                        <?php
                                        $gorev_turu_kontrol = $db->listele("gorev_turleri", "*", "durum=?", array(1));
                                        if(count($gorev_turu_kontrol)>0)
                                        {
                                            foreach($gorev_turu_kontrol as $d)
                                            {
                                                if(!empty($d["aciklama"]))
                                                {
                                                    echo '<option value="'.$d["id"].'">'.$d["gorev"].'</option>';
                                                }

                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kullanıcılar</label>
                                    <select class="form-control select2" style="width: 100%;" name="kullanici[]" multiple>
                                        <?php
                                        $kullanici_kontrol = $db->listele("kullanici", "*", "durum=? AND rol>?", array(1,0));
                                        if(count($kullanici_kontrol)>0)
                                        {
                                            foreach($kullanici_kontrol as $d)
                                            {
                                                $giris_kontrol = $db->listele("giris", "*", "durum=? AND kul_id=?", array(1,$d["id"]));
                                                if(count($giris_kontrol)>0)
                                                {
                                                    $birim_kontrol=$db->listele('birim','*','id=?',array($d["birim"]));
                                                    echo '<option value="'.$d["id"].'">'.$birim_kontrol[0]["adi"].' - '.$d["isim"].' '.$d["soyisim"].'</option>';
                                                }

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
                                <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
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
    ?>
    <section class="content">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title"> Görevler</h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
    <div class="box-body">
        <form method="post" action="gorev_ata.php">
            <div class="col-md-2">
                <select class="form-control select2" name="birim">
                    <option value="0">Birim Seçiniz</option>
                    <?php
                    $birimler=$db->listele('birim','*','durum=?',array(1));
                    if(count($birimler)>0)
                    {
                        foreach($birimler as $birim)
                        {
                            echo '<option value="'.$birim["id"].'">'.$birim["adi"].'</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control select2" name="kullanici">
                    <option value="0">Kullanıcı Seçiniz</option>
                    <?php
                    $sorgu= $db->prepare('SELECT kullanici FROM kullanici_gorevleri_kul_gorev GROUP BY kullanici');
                    $sorgu->execute();
                    $kullanicilar=$sorgu->fetchAll(PDO::FETCH_ASSOC);

                    if(count($kullanicilar)>0)
                    {
                        foreach($kullanicilar as $kullanici)
                        {
                            $kulalnici_blgi= $db->listele('kullanici','*','id=?',array($kullanici["kullanici"]));
                            echo '<option value="'.$kulalnici_blgi[0]["id"].'">'.$kulalnici_blgi[0]["isim"].' '.$kulalnici_blgi[0]["soyisim"].'</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control select2" name="gorev_tamamlayan_kullanici">
                    <option value="">Seçiniz</option>
                    <option value="0">Görevi Devam Eden Kullanıcılar</option>
                    <option value="1">Görevi Tamamlayan Kullanıcılar</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control select2" name="gorev_onaylama_durumu">
                    <option value="">Seçiniz</option>
                    <option value="0">Görevi Onaylamadıklarım</option>
                    <option value="1">Görevi Onayladıklarım</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="submit" class="btn btn-success" value="SEÇ" name="sec">
            </div>
        </form>
        <?php
        $start=0;
        $length=2;
        $birim='';
        $kulid='';
        $where='durum=? ';
        $gorev_tamam_kullanici='';
        $gorev_onay_kullanici='';
        $wheredizi=array(1);
        if(isset($_GET["start"]))
        {
            $start=$_GET["start"];
        }
        if(isset($_POST["birim"]) && !empty($_POST["birim"]) && is_numeric($_POST["birim"]))
        {
            $birim=$_POST["birim"];
        }
        if(isset($_GET["birim"]) && !empty($_GET["birim"]) && is_numeric($_GET["birim"]))
        {
            $birim=$_GET["birim"];
        }
        if(isset($_POST["kullanici"]) && !empty($_POST["kullanici"]) && is_numeric($_POST["kullanici"]))
        {
            $kulid=$_POST["kullanici"];
        }
        if(isset($_GET["kullanici"]) && !empty($_GET["kullanici"]) && is_numeric($_GET["kullanici"]))
        {
            $kulid=$_GET["kullanici"];
        }
        if(isset($_POST["gorev_tamamlayan_kullanici"]) && is_numeric($_POST["gorev_tamamlayan_kullanici"]))
        {
            $gorev_tamam_kullanici=$_POST["gorev_tamamlayan_kullanici"];
        }
        if(isset($_GET["gorev_tamamlayan_kullanici"]) && is_numeric($_GET["gorev_tamamlayan_kullanici"]))
        {
            $gorev_tamam_kullanici=$_GET["gorev_tamamlayan_kullanici"];
        }
        if(isset($_POST["gorev_onaylama_durumu"]) && is_numeric($_POST["gorev_onaylama_durumu"]))
        {
            $gorev_onay_kullanici=$_POST["gorev_onaylama_durumu"];
        }
        if(isset($_GET["gorev_onaylama_durumu"]) && is_numeric($_GET["gorev_onaylama_durumu"]))
        {
            $gorev_onay_kullanici=$_GET["gorev_onaylama_durumu"];
        }

        $get='';
        if(is_numeric($birim))
        {
            $get.='&birim='.$birim;
            $kullanicilar_birime_gore=$db->listele('kullanici','*','birim=?',array($birim));
            if(count($kullanicilar_birime_gore)>0)
            {
                $where.='AND ( ';
                foreach($kullanicilar_birime_gore as $s=>$kul_brm)
                {
                    if($s==0)
                    {
                        $where.='kullanici=? ';
                    }
                    else
                    {
                        $where.=' OR kullanici=? ';
                    }
                    $wheredizi[]=$kul_brm["id"];

                }
                $where.=' ) ';
            }
            else
            {
                $where.=' AND kullanici=? ';
                $wheredizi[]=0;
            }
        }

        if(is_numeric($kulid))
        {
            $get.='&kullanici='.$kulid;

            $where.='AND kullanici=? ';
            $wheredizi[]=$kulid;
        }
        if(is_numeric($gorev_tamam_kullanici))
        {
            $get.='&gorev_tamamlayan_kullanici='.$gorev_tamam_kullanici;

            $where.='AND bitirme_durumu_kullanici=? ';
            $wheredizi[]=$gorev_tamam_kullanici;
        }
        if(is_numeric($gorev_onay_kullanici))
        {
            $get.='&gorev_onaylama_durumu='.$gorev_onay_kullanici;

            $where.='AND bitirme_durumu_admin=? ';
            $wheredizi[]=$gorev_onay_kullanici;
        }
        $kullanici_gorevleri2 = $db->listele('kullanici_gorevleri_kul_gorev', '*', $where.' ORDER BY id DESC', $wheredizi);
        $kullanici_gorevleri = $db->listele('kullanici_gorevleri_kul_gorev', '*', $where.' ORDER BY id DESC LIMIT '.$start.','.$length, $wheredizi);


        if (count($kullanici_gorevleri) > 0) {
            echo '<table class="table table-bordered table-striped">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>#</th>';
            echo '<th>Görev</th>';
            echo '<th>Görev Başlama Tarihi</th>';
            echo '<th>Görev Bitiş Tarihi</th>';
            echo '<th>Göreve Atanan Kullanıcı</th>';
            echo '<th>Görev Mesajı</th>';
            echo '<th>Görev Açıklaması</th>';
            echo '<th>Görev Bağlantıları</th>';
            echo '<th>Görevi Bitir</th>';
            echo '<th>Admin Onay Durumu</th>';
            echo '</tr>';
            echo '<thead>';
            $sira=1+$start;

            foreach ($kullanici_gorevleri as $key => $kul_gorev) {

                $kullanici_bilgi=$db->listele('kullanici','*','id=?',array($kul_gorev["kullanici"]));
                $birim_bilgi=$db->listele('birim','*','id=?',array($kullanici_bilgi[0]["birim"]));
                $kullanici_bitirme_durumu = '<span class="badge bg-green text-white text-uppercase text-lg-center" >Kullanıcı Görevi Bitirdi</span>';
                if (empty($kul_gorev["bitirme_durumu_kullanici"])) {
                    $kullanici_bitirme_durumu = '<span class="badge bg-red text-white text-uppercase text-lg-center" >Görev Devam Ediyor</span>';
                }
                $admin_bitirme_durumu = '<span class="badge bg-green text-white text-uppercase text-lg-center" >Görev Bitirildi</span>';
                if (empty($kul_gorev["bitirme_durumu_admin"])) {
                    $admin_bitirme_durumu = '<button type="button" class="btn btn-primary" onclick="gorev_bitir('.$kul_gorev["id"].')">Bitir</button>';
                }
                $gorev_bilgi = $db->listele('kullanici_gorevleri', '*', 'id=?', array($kul_gorev["gorev_id"]));
                $gorev_turu_bilgi = $db->listele('gorev_turleri', '*', 'id=?', array($gorev_bilgi[0]["gorev_turu"]));
                $gorev_menu_bilgi = $db->listele('gorev_menu', '*', 'gorev_turu_id=?', array($gorev_bilgi[0]["gorev_turu"]));
                if (count($gorev_menu_bilgi) > 0) {
                    $menuler = '';
                    foreach ($gorev_menu_bilgi as $gmb) {
                        $menu_bilgi = $db->listele('menu_liste', '*', 'id=?', array($gmb["menu_id"]));
                        $menuler .= '<p><a href="' . $menu_bilgi[0]["menu_link"] . '">' . $menu_bilgi[0]["menu_adi"] . '</a></p>';
                    }
                }

                echo '<tr>';
                echo '<td>' . $sira . '</td>';
                echo '<td>' . $gorev_turu_bilgi[0]["gorev"] . '</td>';
                echo '<td>' . tarih_cevir($gorev_bilgi[0]["bas_tarihi"]) . '</td>';
                echo '<td>' . tarih_cevir($gorev_bilgi[0]["bitis_tarihi"]) . '</td>';
                echo '<td>' . $birim_bilgi[0]["adi"].' - '.$kullanici_bilgi[0]["isim"].' '.$kullanici_bilgi[0]["soyisim"]. '</td>';
                echo '<td>' . $gorev_bilgi[0]["aciklama"] . '</td>';
                echo '<td>' . $gorev_turu_bilgi[0]["aciklama"] . '</td>';
                echo '<td>' . $menuler . '</td>';
                echo '<td>' . $kullanici_bitirme_durumu . '</td>';
                echo '<td>' . $admin_bitirme_durumu . '</td>';
                echo '</tr>';
                $sira++;
            }
            echo '</table>';
            echo '<div class="left">Toplam Veri Sayısı: '.count($kullanici_gorevleri2).'</div>';
            echo '<nav aria-label="Page navigation example"><ul class="pagination">';

            $safyasayisi=(int)(count($kullanici_gorevleri2)/$length);
            echo' <li class="page-item"><a class="page-link" href="gorev_ata.php?start=0'.$get.'">İlk</a></li>';
            if($start>0)
            {
                $sayfa_sira=$start/$length;
                $sayfa_sira=$sayfa_sira-1;
                echo ' <li class="page-item">
      <a class="page-link" href="gorev_ata.php?start='.($sayfa_sira*$length).$get.'" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
        <span class="sr-only">Önceki</span>
      </a>
    </li>';
            }
            $sayfa_sira=$start/$length;
            $sayfa_sira=$sayfa_sira+1;
            if(count($kullanici_gorevleri2)>($sayfa_sira*$length))
            {

                echo ' <li class="page-item">
      <a class="page-link" href="gorev_ata.php?start='.($sayfa_sira*$length).$get.'" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
        <span class="sr-only">Sonraki</span>
      </a>
    </li>';
                echo' <li class="page-item"><a class="page-link" href="gorev_ata.php?start='.($sayfa_sira*$length).$get.'">Son</a></li>';
            }



            echo ' </ul></nav>';


        }

        ?>

    </div>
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
            url:"ajaxislemler.php?islem=kullanicibirimtablolugetir",
            data:"birimid="+$("#birim").val(),
            method:"POST",
            success:function(e)
            {

                $("#kullanici_alani table").html(e);
            }

        })
    });

    function kullaniciekle(id)
    {

        $.ajax({
            url:"ajaxislemler.php?islem=kullanici_secilene_ekle",
            data:"kulid="+id,
            method:"POST",
            success:function(e)
            {
               $('#secilmis_kullanici').load("kullanici_getir.php");
            }

        })
    }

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
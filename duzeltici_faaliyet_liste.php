<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Düzeltici  Faaliyet
            <small> Düzeltici  Faaliyet  Paneli</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Düzeltici  Faaliyet  İşlemleri</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]))
    {
        switch ($_GET["islem"])
        {
            case '1':
                $id=coz($_GET["id"]);
                $faaliyet_bilgi_dizi= $db->listele("onleyici_faaliyet","*","id=?",array($id));
                $faaliyet_dokuman_dizi_eski= $db->listele("onleyici_faaliyet_dokuman","*","dof_id=? AND durum=?",array($id,1));

                $faaliyet_no_eski = $faaliyet_bilgi_dizi[0]["faaliyet_no"];
                $uygunsuzluk_konu_eski = $faaliyet_bilgi_dizi[0]["uygunsuzluk_konu"];
                $faaliyet_cinsi_eski = $faaliyet_bilgi_dizi[0]["faaliyet_cinsi"];
                $onleyici_faaliyet_cikis_sekli_eski = $faaliyet_bilgi_dizi[0]["onleyici_faaliyet_cikis_sekli"];
                $uygunsuzluk_tanimi_eski = $faaliyet_bilgi_dizi[0]["uygunsuzluk_tanimi"];
                $uygunsuzluk_ortaya_koyan_eski = $faaliyet_bilgi_dizi[0]["uygunsuzluk_ortaya_koyan"];
                $uygunsuzluk_onay_tarihi_eski = $faaliyet_bilgi_dizi[0]["uygunsuzluk_onay_tarihi"];
                $uygunsuzluk_kok_nedeni_eski = $faaliyet_bilgi_dizi[0]["uygunsuzluk_kok_nedeni"];
                $uygulama_sorumlusu_eski = $faaliyet_bilgi_dizi[0]["uygulama_sorumlusu"];
                $kok_neden_tarihi_eski =$faaliyet_bilgi_dizi[0]["kok_neden_tarihi"];
                $termin_tarihi_eski = $faaliyet_bilgi_dizi[0]["termin_tarihi"];
                $uygulanacak_duzeltici_faaliyet_eski = $faaliyet_bilgi_dizi[0]["uygulanacak_duzeltici_faaliyet"];
                $duzeltici_faaliyet_tarihi_eski = $faaliyet_bilgi_dizi[0]["duzeltici_faaliyet_tarihi"];
                $duzeltici_termin_tarihi_eski = $faaliyet_bilgi_dizi[0]["duzeltici_termin_tarihi"];
                $takip_islemi_eski = $faaliyet_bilgi_dizi[0]["takip_islemi"];
                $faaliyet_takip_notu_eski = $faaliyet_bilgi_dizi[0]["faaliyet_takip_notu"];
                $faaliyet_onay_tarihi_eski = $faaliyet_bilgi_dizi[0]["faaliyet_onay_tarihi"];
                $faaliyet_hazirlayan_eski = $faaliyet_bilgi_dizi[0]["faaliyet_hazirlayan"];
                $faaliyet_onaylayan_eski = $faaliyet_bilgi_dizi[0]["faaliyet_onaylayan"];
                $fdurum_eski=$faaliyet_bilgi_dizi[0]["durum"];
                $fkayit_bilgi_eski=$faaliyet_bilgi_dizi[0]["kayit_id"];
                $fdeg_bilgi_eski=$faaliyet_bilgi_dizi[0]["deg_id"];
                $fdonem_id_eski=$faaliyet_bilgi_dizi[0]["donem_id"];

                $eski_dof_alanlar= "faaliyet_no,uygunsuzluk_konu,faaliyet_cinsi,onleyici_faaliyet_cikis_sekli,uygunsuzluk_tanimi,uygunsuzluk_ortaya_koyan,uygunsuzluk_onay_tarihi,
                                    uygunsuzluk_kok_nedeni,uygulama_sorumlusu,kok_neden_tarihi,termin_tarihi,uygulanacak_duzeltici_faaliyet,duzeltici_faaliyet_tarihi,duzeltici_termin_tarihi,
                                    takip_islemi,faaliyet_takip_notu,faaliyet_onay_tarihi,faaliyet_hazirlayan,faaliyet_onaylayan,durum,kayit_id,deg_id,donem_id,dof_id";
                $eski_dof_veriler=array($faaliyet_no_eski,$uygunsuzluk_konu_eski,$faaliyet_cinsi_eski,$onleyici_faaliyet_cikis_sekli_eski,$uygunsuzluk_tanimi_eski,$uygunsuzluk_ortaya_koyan_eski,
                    $uygunsuzluk_onay_tarihi_eski,$uygunsuzluk_kok_nedeni_eski,$uygulama_sorumlusu_eski,$kok_neden_tarihi_eski,$termin_tarihi_eski,$uygulanacak_duzeltici_faaliyet_eski,$duzeltici_faaliyet_tarihi_eski,
                    $duzeltici_termin_tarihi_eski,$takip_islemi_eski,$faaliyet_takip_notu_eski,$faaliyet_onay_tarihi_eski,$faaliyet_hazirlayan_eski,$faaliyet_onaylayan_eski,$fdurum_eski,$fkayit_bilgi_eski,$fdeg_bilgi_eski,$fdonem_id_eski,$id);


                $logo_eski=$faaliyet_dokuman_dizi_eski[0]["logo"];
                $dokuman_no_eski=$faaliyet_dokuman_dizi_eski[0]["dokuman_no"];
                $dof_id_eski=$faaliyet_dokuman_dizi_eski[0]["dof_id"];
                $yururluk_tarihi_eski=$faaliyet_dokuman_dizi_eski[0]["yururluk_tarihi"];
                $revizyon_tarihi_eski=$faaliyet_dokuman_dizi_eski[0]["revizyon_tarihi"];
                $revizyon_no_eski=$faaliyet_dokuman_dizi_eski[0]["revizyon_no"];
                $durum_eski=$faaliyet_dokuman_dizi_eski[0]["durum"];
                $kayit_bilgi_eski=$faaliyet_dokuman_dizi_eski[0]["kayit_bilgi"];
                $deg_bilgi_eski=$faaliyet_dokuman_dizi_eski[0]["deg_bilgi"];
                $donem_id=$faaliyet_dokuman_dizi_eski[0]["donem_id"];
                $dok_id=$faaliyet_dokuman_dizi_eski[0]["id"];

                $eski_dofdok_alanlar="logo,dokuman_no,dof_id,yururluk_tarihi,revizyon_tarihi,revizyon_no,donem_id,durum,kayit_bilgi,deg_bilgi,dok_id";
                $eski_dofdok_veriler=array($logo_eski,$dokuman_no_eski,$dof_id_eski,$yururluk_tarihi_eski,$revizyon_tarihi_eski,$revizyon_no_eski,$donem_id,$durum_eski,$kayit_bilgi_eski,$deg_bilgi_eski,$dok_id);

                ?>
                <section class="content">
                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title">Düzeltici  Faaliyet Güncelleme</h3>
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

                                if(empty($_POST["faaliyet_no"]) || empty($_POST["uygunsuzluk_konu"]) || empty($_POST["uygunsuzluk_tanimi"]) || empty($_POST["uygunsuzluk_ortaya_koyan"])
                                    || empty($_POST["uygunsuzluk_onay_tarihi"]) || empty($_POST["uygunsuzluk_kok_nedeni"]) || empty($_POST["uygulama_sorumlusu"]) || empty($_POST["kok_neden_tarihi"])
                                    || empty($_POST["termin_tarihi"]) || empty($_POST["uygulanacak_duzeltici_faaliyet"]) || empty($_POST["duzeltici_faaliyet_tarihi"]) || empty($_POST["duzeltici_termin_tarihi"])
                                    || empty($_POST["takip_islemi"]) || empty($_POST["faaliyet_takip_notu"]) || empty($_POST["faaliyet_onay_tarihi"]) || empty($_POST["faaliyet_hazirlayan"])
                                    || empty($_POST["revizyon_no"]) || empty($_POST["revizyon_tarihi"])
                                )
                                {
                                    warning_alert("Lütfen tüm alanları doldurunuz");
                                }
                                else
                                {


                                    $faaliyet_no = guvenlik(trim($_POST["faaliyet_no"]));
                                    $kontrol_bilgi=$db->listele("onleyici_faaliyet","*","faaliyet_no=? AND durum=? AND id<>?",array($faaliyet_no,1));
                                    if(count($kontrol_bilgi)==0)
                                    {
                                        $revizyon_no=guvenlik($_POST["revizyon_no"]);
                                        $revizyon_tarihi=date("Y-m-d", strtotime($_POST["revizyon_tarihi"]));
                                        $uygunsuzluk_konu = guvenlik(trim($_POST["uygunsuzluk_konu"]));
                                        $faaliyet_cinsi = $_POST["faaliyet_cinsi"];
                                        $onleyici_faaliyet_cikis_sekli = $_POST["onleyici_faaliyet_cikis_sekli"];
                                        $uygunsuzluk_tanimi = guvenlik(trim($_POST["uygunsuzluk_tanimi"]));
                                        $uygunsuzluk_ortaya_koyan = guvenlik(trim($_POST["uygunsuzluk_ortaya_koyan"]));
                                        $uygunsuzluk_onay_tarihi = date("Y-m-d", strtotime($_POST["uygunsuzluk_onay_tarihi"]));
                                        $uygunsuzluk_kok_nedeni = guvenlik($_POST["uygunsuzluk_kok_nedeni"]);
                                        $uygulama_sorumlusu = $_POST["uygulama_sorumlusu"];
                                        $kok_neden_tarihi = date("Y-m-d", strtotime($_POST["kok_neden_tarihi"]));
                                        $termin_tarihi = date("Y-m-d", strtotime($_POST["termin_tarihi"]));
                                        $uygulanacak_duzeltici_faaliyet = guvenlik($_POST["uygulanacak_duzeltici_faaliyet"]);
                                        $duzeltici_faaliyet_tarihi = date("Y-m-d", strtotime($_POST["duzeltici_faaliyet_tarihi"]));
                                        $duzeltici_termin_tarihi = date("Y-m-d", strtotime($_POST["duzeltici_termin_tarihi"]));
                                        $takip_islemi = guvenlik($_POST["takip_islemi"]);
                                        $faaliyet_takip_notu = guvenlik($_POST["faaliyet_takip_notu"]);
                                        $faaliyet_onay_tarihi = date("Y-m-d", strtotime($_POST["faaliyet_onay_tarihi"]));
                                        $faaliyet_hazirlayan = $_POST["faaliyet_hazirlayan"];
                                        $faaliyet_onaylayan = $_POST["faaliyet_onaylayan"];

                                        $trhh=date("Y-m-d H:i:s");
                                        $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                        $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                                        if(count($kayit_bilgi)>0)
                                        {

                                            $alanlar="faaliyet_no=?,uygunsuzluk_konu=?,faaliyet_cinsi=?,onleyici_faaliyet_cikis_sekli=?,uygunsuzluk_tanimi=?,uygunsuzluk_ortaya_koyan=?,uygunsuzluk_onay_tarihi=?,
                                    uygunsuzluk_kok_nedeni=?,uygulama_sorumlusu=?,kok_neden_tarihi=?,termin_tarihi=?,uygulanacak_duzeltici_faaliyet=?,duzeltici_faaliyet_tarihi=?,duzeltici_termin_tarihi=?,
                                    takip_islemi=?,faaliyet_takip_notu=?,faaliyet_onay_tarihi=?,faaliyet_hazirlayan=?,faaliyet_onaylayan=?,durum=?,deg_id=?";

                                            $deger_dizi=array($faaliyet_no,$uygunsuzluk_konu,$faaliyet_cinsi,$onleyici_faaliyet_cikis_sekli,$uygunsuzluk_tanimi,$uygunsuzluk_ortaya_koyan,$uygunsuzluk_onay_tarihi,
                                                $uygunsuzluk_kok_nedeni,$uygulama_sorumlusu,$kok_neden_tarihi,$termin_tarihi,$uygulanacak_duzeltici_faaliyet,$duzeltici_faaliyet_tarihi,$duzeltici_termin_tarihi,$takip_islemi,$faaliyet_takip_notu,$faaliyet_onay_tarihi,
                                                $faaliyet_hazirlayan,$faaliyet_onaylayan,1,$kayit_bilgi[0]["id"],$id);

                                            $snc=$db->guncelle("onleyici_faaliyet",$alanlar,$deger_dizi,"id=?");
                                            if($snc==1)
                                                {
                                                    $onleyici_faaliyet_dokuman_bilgi= $db->listele("onleyici_faaliyet_dokuman","*","dof_id=? AND durum=?",array($id,1));
                                                  $snc2=$db->guncelle("onleyici_faaliyet_dokuman","revizyon_tarihi=?,revizyon_no=?",array($revizyon_tarihi,$revizyon_no,$onleyici_faaliyet_dokuman_bilgi[0]["id"]),"id=?");
                                                  if($snc2==1)
                                                      {
                                                          $snc3=$db->ekle("onleyici_faaliyet_revizyon",$eski_dof_alanlar,"?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",$eski_dof_veriler);
                                                          if($snc3==1)
                                                              {
                                                                  $snc4=$db->ekle("onleyici_faaliyet_dokuman_revizyon",$eski_dofdok_alanlar,"?,?,?,?,?,?,?,?,?,?,?",$eski_dofdok_veriler);
                                                                  if($snc4==1)
                                                                  {
                                                                      success_alert("Güncelleme Başarılı");
                                                                  }
                                                                  else
                                                                  {
                                                                      red_alert("Faaliyet Döküman Revizyonu eklenemedi");
                                                                  }
                                                              }
                                                              else
                                                              {
                                                                  red_alert("Faaliyet Revizyonu eklenemedi");
                                                              }

                                                      }
                                                  else
                                                      {
                                                          red_alert("Faaliyet Dökümanı güncellenemedi");
                                                      }
                                                }
                                            else
                                            {
                                                red_alert("Faaliyet  güncellenemedi");
                                            }

                                        }
                                    }
                                    else
                                    {
                                        warning_alert("Faaliyet  Numarası kayıtlıdır");
                                    }

                                }


                            }
                            ?>
                            <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                <div class="row" style="font-size: 16px;">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Revizyon No:</label>
                                            <input type="text" class="form-control" name="revizyon_no" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label> Uygunsuzluk Onay Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="revizyon_tarihi" class="form-control pull-right date-pickerr">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Düzenleyi Faaliyet No:</label>
                                            <input type="text" class="form-control" name="faaliyet_no" value="<?php echo $faaliyet_bilgi_dizi[0]["faaliyet_no"];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Uygunsuzluğun Konusu</label>
                                            <input type="text" class="form-control" name="uygunsuzluk_konu" value="<?php echo $faaliyet_bilgi_dizi[0]["uygunsuzluk_konu"];?>">

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Faaliyet Cinsi</label>
                                            <select name="faaliyet_cinsi" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("onleyici_faaliyet_cinsi","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {

                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {    $selected="";
                                                        if($faaliyet_bilgi_dizi[0]["faaliyet_cinsi"]==$fcd["id"])
                                                            {
                                                                $selected="selected";
                                                            }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["faaliyet"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Faaliyetin Ortaya Çıkış Şekli</label>
                                            <select name="onleyici_faaliyet_cikis_sekli" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("onleyici_faaliyet_cikis_sekli","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {

                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {  $selected="";
                                                        if($faaliyet_bilgi_dizi[0]["onleyici_faaliyet_cikis_sekli"]==$fcd["id"])
                                                            {
                                                                $selected="selected";
                                                            }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["sekil"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="font-size: 16px;">

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Uygunsuzluğun Tanımı</label>
                                            <textarea class="form-control" name="uygunsuzluk_tanimi" rows="5"><?php echo $faaliyet_bilgi_dizi[0]["uygunsuzluk_tanimi"];?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Uygunsuzluğu Ortaya Koyan</label>
                                            <input type="text" class="form-control" name="uygunsuzluk_ortaya_koyan" value="<?php echo $faaliyet_bilgi_dizi[0]["uygunsuzluk_ortaya_koyan"];?>">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label> Uygunsuzluk Onay Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="uygunsuzluk_onay_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["uygunsuzluk_onay_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Uygunsuzluğun Kök Nedenleri</label>
                                            <textarea class="form-control" name="uygunsuzluk_kok_nedeni" rows="5"><?php echo $faaliyet_bilgi_dizi[0]["uygunsuzluk_kok_nedeni"];?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Uygulama Sorumlusu</label>
                                            <select name="uygulama_sorumlusu" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("kullanici","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {

                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {  $selected="";
                                                        if($faaliyet_bilgi_dizi[0]["uygulama_sorumlusu"]==$fcd["id"])
                                                            {
                                                                $selected="selected";
                                                            }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["isim"].' '.$fcd["soyisim"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Kök Neden Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="kok_neden_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["kok_neden_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Termin Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="termin_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["termin_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Uygulanacak Düzeltici Faaliyet</label>
                                            <textarea class="form-control" name="uygulanacak_duzeltici_faaliyet" rows="5"><?php echo $faaliyet_bilgi_dizi[0]["uygulanacak_duzeltici_faaliyet"];?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Düzeltici Faaliyet Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="duzeltici_faaliyet_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["duzeltici_faaliyet_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Düzeltici Faaliyet Termin Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="duzeltici_termin_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["duzeltici_termin_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Faaliyetin Takip İşlemi</label>
                                            <select name="takip_islemi" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("onleyici_faaliyet_takip_islemleri","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {
                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {  $selected="";
                                                        if($faaliyet_bilgi_dizi[0]["takip_islemi"]==$fcd["id"])
                                                            {
                                                                $selected="selected";
                                                                    }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["islem"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Faaliyetin Takip Notu</label>
                                            <textarea class="form-control" name="faaliyet_takip_notu" rows="5"><?php echo $faaliyet_bilgi_dizi[0]["faaliyet_takip_notu"];?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Faaliyet Onay Tarihi</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" name="faaliyet_onay_tarihi" class="form-control pull-right date-pickerr" value="<?php echo tarih_cevir($faaliyet_bilgi_dizi[0]["faaliyet_onay_tarihi"]);?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Hazırlayan</label>
                                            <select name="faaliyet_hazirlayan" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("kullanici","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {
                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {
                                                        $selected="";
                                                        if($fcd["id"]==$faaliyet_bilgi_dizi[0]["faaliyet_hazirlayan"])
                                                            {
                                                                $selected="selected";
                                                            }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["isim"].' '.$fcd["soyisim"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Onaylayan</label>
                                            <select name="faaliyet_onaylayan" class="form-control select2">
                                                <?php
                                                $faaliyet_cins_dizi=$db->listele("kullanici","*","durum=?",array(1));
                                                if(count($faaliyet_cins_dizi)>0)
                                                {
                                                    foreach ($faaliyet_cins_dizi as $fcd)
                                                    {
                                                        $selected="";
                                                        if($fcd["id"]==$faaliyet_bilgi_dizi[0]["faaliyet_onaylayan"])
                                                        {
                                                            $selected="selected";
                                                        }
                                                        echo '<option value="'.$fcd["id"].'" '.$selected.'>'.$fcd["isim"].' '.$fcd["soyisim"].'</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
                                        <input type="submit" name="guncelle" value="Güncelle" class="btn btn-warning btn-block" style="font-size: large">
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>


                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->

                    </div>

                </section>
             <?php
                break;
        }
    }
    else
    {
?>
        <section class="content">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">DÖF Listesi</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table class="table table-bordered table-striped datatable_class">
                        <thead>
                        <tr>

                            <th>Faaliyet No</th>
                            <th>Faaliyet Cinsi</th>
                            <th>Uygunsuzluk Konusu</th>
                            <th>Güncelle</th>
                            <th>Sil</th>
                            <th>Döküman Formu Oluştur</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php

                        $surec_tablo=$db->listele("onleyici_faaliyet","*","durum=?",array(1));

                        if(count($surec_tablo)>0)
                        {
                            foreach($surec_tablo as $st)
                            {
                                $faaliyet_cinsi_dizi= $db->listele("onleyici_faaliyet_cinsi","*","id=?",array($st["faaliyet_cinsi"]));
                                $faaliyet_cinsi="";
                                if(count($faaliyet_cinsi_dizi)>0)
                                {
                                    $faaliyet_cinsi=$faaliyet_cinsi_dizi[0]["faaliyet"];
                                }
                                echo '<tr>';

                                echo '<td>'.$st["faaliyet_no"].'</td>';
                                echo '<td>'.$faaliyet_cinsi.'</td>';
                                echo '<td>'.$st["uygunsuzluk_konu"].'</td>';
                                echo '<td><a class="btn btn-link" href="duzeltici_faaliyet_liste.php?islem=1&id='.sifrele($st["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                echo '<td><a class="btn btn-link sil" data-id="'.sifrele($st["id"]).'"><i class="fa fa-trash" style="font-size: 18px;"></i></a></td>';
                                echo '<td><a class="btn btn-link" href="dokuman_faaliyet.php?id='.sifrele($st["id"]).'"><i class="fa fa-file" style="font-size: 18px;"></i></a></td>';
                                echo '</tr>';
                            }
                        }
                        ?>

                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Tehdit No</th>
                            <th>Tehdit</th>
                            <th>Güncelle</th>
                            <th>Sil</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <!-- /.box-body -->
            </div>
        </section>
    <?php
    }
    ?>




    <!-- Main content -->


    <!-- /.content -->
</div>


<?php
require_once 'footer.php';
require_once 'foot.php';
?>

<script type="text/javascript">

    $(function() {

        $('#uygulamalar').tagsInput({width:'auto'});
        $('[data-mask]').inputmask();
    });

</script>


<?php
namespace Tramasec\Util\EvalMath;
require_once 'head.php';
require_once 'menu.php';
if(isset($_GET["islem"]))
{


    switch($_GET["islem"])
    {
        case "risk":

             $id=trim(coz($_GET["id"]));
            $baslik="Risk Bilgileri";
            $tablo_basliklari=array("Varlık Kategorisi","Varlık Değeri","Risk No","Tehdit No","Tehdit","Açıklık","Olasılık","Etki","Risk Değeri","Risk Derecesi"
            ,"Risk İşleme Stratejisi","Risk Değerlendirme Tarihi","Artık Risk Onayı","Uygunlanan Kontrol Kriteri","Mevcut Durum","Alınacak Tedbir","Finansman","Sorumlusu");

            $tablo_basliklari2=array("Başlangıç Tarihi","Aksiyon Planı","Plan Sorumlusu","Süre","Bütçe Değeri");

            $tablo_basliklari3=array("Olasılık Değeri","Etki Değeri ","Risk Değeri","Risk Derecesi","Risk İşleme Stratejisi");


            $risk_bilgi_dizi=$db->listele("risk_tanimlama","*","id=?",array($id));
            if(count($risk_bilgi_dizi)>0) {
                $risk_id = $risk_bilgi_dizi[0]["id"];
                $riskno = $risk_bilgi_dizi[0]["risk_no"];
                $varlik_id = $risk_bilgi_dizi[0]["varlik_id"];
                $varlik_bilgi_dizi = $db->listele("varlik_kategorileri", "*", "id=?", array($varlik_id));


                $varlik_dgeri = $risk_bilgi_dizi[0]["varlik_degeri"];

                $tehdit_id = $risk_bilgi_dizi[0]["tehdit_id"];

                $tehdit_bilgi_dizi = $db->listele("tehdit", "*", "id=?", array($tehdit_id));

                $kontrol_kriterleri_dizi=explode(",",$tehdit_bilgi_dizi[0]["kontrol_kriterleri"]);
                $kkriter="";
                foreach($kontrol_kriterleri_dizi as $kkd)
                {
                    $kontrol_kiter_bilgi=$db->listele("tehdit_kontrol_listesi","kriter","id=?",array("$kkd"));
                    $kkriter.="<p>".$kontrol_kiter_bilgi[0]["kriter"]."</p>";
                }

                $olasilik = $risk_bilgi_dizi[0]["olasilik"];
                $etki = $risk_bilgi_dizi[0]["etki"];
                $risk_degeri = $risk_bilgi_dizi[0]["risk_degeri"];
                $risk_derecesi = $risk_bilgi_dizi[0]["risk_derecesi"];
                $risk_isleme_stratejisi = $risk_bilgi_dizi[0]["risk_isleme_stratejisi"];
                $risk_isleme_stratejisi_bilgi = $db->listele("risk_isleme_stratejileri", "*","id=?", array($risk_isleme_stratejisi));
                $risk_degerlendirme_tarihi = $risk_bilgi_dizi[0]["risk_degerlendirme_tarihi"];
                $artik_risk_onayi = $risk_bilgi_dizi[0]["artik_risk_onayi"];
                $mevcut_durum = $risk_bilgi_dizi[0]["mevcut_durum"];
                $alinacak_tedbir = $risk_bilgi_dizi[0]["alinacak_tedbir"];
                $finansman = $risk_bilgi_dizi[0]["finansman"];
                $sorumlu = $risk_bilgi_dizi[0]["sorumlu"];
                $sorumlu_bilgi_dizi = $db->listele("kullanici", "*", "id=?", array($sorumlu));
                $sorumlu_adi = $sorumlu_bilgi_dizi[0]["isim"] . " " . $sorumlu_bilgi_dizi[0]["soyisim"];
                $tablo_degerleri = array($varlik_bilgi_dizi[0]["adi"], $varlik_dgeri, $riskno, $tehdit_bilgi_dizi[0]["tehdit_no"], $tehdit_bilgi_dizi[0]["tehdit"], $tehdit_bilgi_dizi[0]["aciklik"],
                    $olasilik, $etki, $risk_degeri, $risk_derecesi, $risk_isleme_stratejisi_bilgi[0]["strateji"], tarih_cevir($risk_degerlendirme_tarihi), $artik_risk_onayi, $kkriter, $mevcut_durum, $alinacak_tedbir, $finansman, $sorumlu_adi);
            }

            $risk_aksiyon_bilgi_dizi=$db->listele("risk_aksiyon","*","risk_id=? AND durum=? ORDER BY id DESC",array($id,1));
            if(count($risk_aksiyon_bilgi_dizi)>0)
            {

                    $baslangic_tarihi=tarih_cevir($risk_aksiyon_bilgi_dizi[0]["baslangic_tarihi"]);
                $aksiyon_plani=$risk_aksiyon_bilgi_dizi[0]["aksiyon_plani"];
                $sorumlu_plan_bilgi=$db->listele("kullanici","*","id=?",array($risk_aksiyon_bilgi_dizi[0]["sorumlu"]));
                $sorumlu_plan="";
                if(count($sorumlu_plan_bilgi)>0)
                {
                    $sorumlu_plan=$sorumlu_plan_bilgi[0]["isim"]." ".$sorumlu_plan_bilgi[0]["soyisim"];
                }
                $sure_plan=$risk_aksiyon_bilgi_dizi[0]["sure"]." ".$risk_aksiyon_bilgi_dizi[0]["sure_ek"];
                $butce_plan=$risk_aksiyon_bilgi_dizi[0]["butce"];

                $tablo_degerleri2=array($baslangic_tarihi,$aksiyon_plani,$sorumlu_plan,$sure_plan,$butce_plan);




            }
            else
            {
                $tablo_degerleri2=array();
            }

            $risk_sonrasi_dizi=$db->listele("risk_onlem_sonrasi","*","risk_id=? AND durum=? ORDER BY id DESC",array($id,1));

            if(count($risk_sonrasi_dizi)>0)
            {

                $olasilik_degeri=$risk_sonrasi_dizi[0]["olasilik"];
                $etki_degeri=$risk_sonrasi_dizi[0]["etki"];
                $risk_degeri=$risk_sonrasi_dizi[0]["risk_degeri"];
                $risk_derecesi=$risk_sonrasi_dizi[0]["risk_derecesi"];

                $risk_isleme_strateji_bilgi=$db->listele("risk_isleme_stratejileri","*","id=?",array($risk_sonrasi_dizi[0]["risk_isleme"]));
                $risk_isleme_strateji=$risk_isleme_strateji_bilgi[0]["strateji"];

                $tablo_degerleri3=array($olasilik_degeri,$etki_degeri,$risk_degeri,$risk_derecesi,$risk_isleme_strateji);




            }
            else
            {
                $tablo_degerleri3=array();
            }
            break;
    }

?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo $baslik;?>
        </h1>
    </section>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><?php echo $baslik;?></h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>

                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-12 table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                 <?php
                                 foreach ($tablo_basliklari as $tb)
                                 {
                                     echo '<th>'.$tb.'</th>';
                                 }
                                 ?>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach ($tablo_degerleri as $td)
                                {
                                    echo '<td>'.$td.'</td>';
                                }
                                ?>
                                </tbody>
                            </table>
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <?php
                                    foreach ($tablo_basliklari2 as $tb)
                                    {
                                        echo '<th>'.$tb.'</th>';
                                    }
                                    ?>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if(count($tablo_degerleri2)>0)
                                {
                                    foreach ($tablo_degerleri2 as $td)
                                    {
                                        echo '<td>'.$td.'</td>';
                                    }
                                }

                                ?>
                                </tbody>
                            </table>
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <?php
                                    foreach ($tablo_basliklari3 as $tb)
                                    {
                                        echo '<th>'.$tb.'</th>';
                                    }
                                    ?>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
    if(count($tablo_degerleri3)>0)
    {
        foreach ($tablo_degerleri3 as $td)
        {
            echo '<td>'.$td.'</td>';
        }
    }

                                ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.col -->
                    </div>
                </div>


            </div>

        </section>

    <!-- Main content -->


    <!-- /.content -->
</div>
    <?php
}

?>
    <?php
require_once 'footer.php';
require_once 'foot.php';
?>
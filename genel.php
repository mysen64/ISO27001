<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor_smtp/autoload.php';
require_once 'Database.php';
$db=new Database();
@session_start();
function red_alert($mesaj)
{
    echo '<div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-ban"></i> UYARI!</h4>
              '.$mesaj.'
              </div>';
}

function guvenlik($icerik)
{
    return strip_tags(htmlspecialchars(trim($icerik),ENT_QUOTES,'UTF-8'));
}

function success_alert($mesaj)
{
    echo '<div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> BAŞARILI</h4>
              '.$mesaj.'
              </div>';
}
function warning_alert($mesaj)
{
    echo '<div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-warning"></i> UYARI</h4>
              '.$mesaj.'
              </div>';
}
function sifrele($deger)
{
    return strtr(base64_encode($deger), '+/=', '._-');
}
function coz($deger)
{
    return base64_decode(strtr($deger, '._-', '+/='));
}
function tarih_cevir($tarih,$seperator='-')
{
    if(!empty($tarih))
    {
        $dzi=explode($seperator,$tarih);
        return  trim($dzi[2])."-".trim($dzi[1])."-".trim($dzi[0]);
    }

    return $tarih;

}
function tarih_saat_cevir($tarih)
{
    $tarih_parcali=explode(" ",$tarih);
    $dzi=explode("-",$tarih_parcali[0]);
    return trim($dzi[2])."-".trim($dzi[1])."-".trim($dzi[0])." ".$tarih_parcali[1];
}
function ortalama_al($degerler,$formul)
{
    require_once 'formula/vendor/autoload.php';
    $parser = new \socialist\formula\Formula($formul);


    $parser->setVariable('g',$degerler[0]);
    $parser->setVariable('b',$degerler[1]);
    $parser->setVariable('r',$degerler[2]);

    return((float) $parser->calculate());
}
function randomPassword() {
    $alphabet1 = "abcdefghijklmnopqrstuwxyz";
    $alphabet2="ABCDEFGHIJKLMNOPQRSTUWXYZ";
    $alphabet3="0123456789";
    $alphabet4="@#$%+=!,;";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength1 = strlen($alphabet1) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength1);
        $pass[] = $alphabet1[$n];
    }
    $alphaLength2 = strlen($alphabet2) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength2);
        $pass[] = $alphabet2[$n];
    }
    $alphaLength3 = strlen($alphabet3) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength3);
        $pass[] = $alphabet3[$n];
    }
    $alphaLength4 = strlen($alphabet4) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength4);
        $pass[] = $alphabet4[$n];
    }
    shuffle($pass);
    return implode($pass); //turn the array into a string
}

function sifrekontrol($sifre)
{
    $regex = '/^(?=.{8,32}$)(?=.*[A-Z])(?=.*[a-z])(?=.*[,-.!])(?=.*[0-9]).*/'; // küçük harf
    //$regex_uppercase = '/[A-Z]/'; // büyük harf
    //$regex_number = '/[0-9]/'; //sayı
    //$regex_special = '/[!,.]/'; // özel karakter
    $npw=$sifre;
    if(!preg_match_all($regex,$npw)) {
        return 0;
    }
    return 1;
}
function buyukharf2($metin){
    return ltrim(mb_convert_case(str_replace('i', 'İ',$metin), MB_CASE_TITLE, 'UTF-8'));
}
function buyukharf($metin){
    return mb_convert_case(str_replace('i', 'İ',$metin), MB_CASE_UPPER, 'UTF-8');
}
function dokuman_listele($db,$tablo,$donem,$tablo_baslik,$dokuman_baslik_sutun_adi,$indirme_linki,$dokuman_turu)
{

    $dokuman_bilgi=$db->listele($tablo,"*","durum=? AND donem_id=?",array(1,$donem));
    if(count($dokuman_bilgi)>0)
    {
        foreach($dokuman_bilgi as $st)
        {

            if($tablo_baslik==null)
            {
                $baslik_bilgi_dizi[0]["baslik"]="El Kitabı";
            }
            else
            {
                $baslik_bilgi_dizi=$db->listele($tablo_baslik,"*","id=?",array($st[$dokuman_baslik_sutun_adi]));
             }
            $birim_bilgi=$db->listele("birim","*","id=?",array($st["birim_id"]));



            echo '<tr>';
            echo '<td>'.$dokuman_turu.'</td>';
            echo '<td>'.$baslik_bilgi_dizi[0]["baslik"].'</td>';
            if(isset($st["dokuman_no"]))
            {
                echo '<td>'.$st["dokuman_no"].'</td>';
            }
            else
            {
                echo '<td></td>';
            }

            echo '<td>'.$birim_bilgi[0]["adi"].'</td>';
            echo '<td><a class="btn btn-link" href="'.$indirme_linki.'?id='.sifrele($st["id"]).'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
            echo '</tr>';
        }
    }
}

function indirilebilir_getir($db,$donem,$tur)
{
    switch($tur)
    {
        case 'taahhutname':
            $liste_bilgi=$db->listele("taahhutnameler","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="taahhutname_baslik";
            $tr="Taahhutname";
            break;
        case 'liste':
            $liste_bilgi=$db->listele("listeler","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="liste_baslik";
            $tr="Liste";
            break;
        case 'form':
            $liste_bilgi=$db->listele("form","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="form_basliklari";
            $tr="Form";
            break;
        case 'rapor':
            $liste_bilgi=$db->listele("raporlar","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="rapor_baslik";
            $tr="Rapor";
            break;
        case 'plan':
            $liste_bilgi=$db->listele("planlar","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="plan_baslik";
            $tr="Plan";
            break;
        case 'geneldokuman':
            $liste_bilgi=$db->listele("genel_dokumanlar","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="genel_dokuman_baslik";
            $tr="Genel Dokümanlar";
            break;
        case 'kayit':
            $liste_bilgi=$db->listele("kayitlar","*","durum=? AND donem_id=?",array(1,$donem));
            $baslik_adres="kayit_baslik";
            $tr="Kayıtlar";
            break;
        case 'ic_tetkik_soru_liste':
            $birimler_izinli=$db->listele("birim","*","durum=? AND ust_birim_id >?",array(1,0));
            if(count($birimler_izinli)>0)
            {
                foreach($birimler_izinli as $bi)
                {

                    $standart_madde_dizi=array();
                    $eka_madde_dizi=array();
                    $madde_tablo=$db->listele("ic_tetkik_gorev","*","durum=? AND donem_id=? AND birim_id=?",array(1,$donem,$bi["id"]));
                    if(count($madde_tablo)>0)
                    {
                        foreach($madde_tablo as $st)
                        {


                            $standart_cevap=0;
                            $eka_cevap=0;
                            $madde_gorev_tablo_standart=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND durum=? AND soru_tipi=?",array($st["id"],1,1));
                            if(count($madde_gorev_tablo_standart)>0)
                            {
                                foreach($madde_gorev_tablo_standart as $mgt)
                                {
                                    $madde_gorev_stnadart_cevap=$db->listele("ic_tetkik_gorev_cevap","*","gorev_madde_id=? AND gorev_id=? AND durum=?",array($mgt["id"],$st["id"],1));
                                    if(count($madde_gorev_stnadart_cevap)>0)
                                    {
                                        $standart_cevap++;
                                    }
                                }
                            }
                            $madde_gorev_tablo_eka=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND durum=? AND soru_tipi=?",array($st["id"],1,2));
                            if(count($madde_gorev_tablo_eka)>0)
                            {
                                foreach($madde_gorev_tablo_eka as $mge)
                                {
                                    $madde_gorev_eka_cevap=$db->listele("ic_tetkik_gorev_cevap_eka","*","gorev_madde_id=? AND gorev_id=? AND durum=?",array($mge["id"],$st["id"],1));
                                    if(count($madde_gorev_eka_cevap)>0)
                                    {
                                        $eka_cevap++;
                                    }
                                }
                            }


                            $madde_tablo_gorev=$db->listele("ic_tetkik_gorev_madde","*","durum=? AND gorev_id=? AND soru_tipi=? GROUP BY madde",array(1,$st["id"],1));
                            foreach($madde_tablo_gorev as $mtg)
                            {

                                $madde_s_dizi=explode("-",$mtg["madde"]);
                                switch($madde_s_dizi[0])
                                {
                                    case '1':
                                        $tble_name="ic_tetkik_standart_ana_madde";
                                        break;
                                    case '2':
                                        $tble_name="ic_tetkik_standart_alt_madde";
                                        break;
                                    case '3':
                                        $tble_name="ic_tetkik_standart_alt_madde_son";
                                        break;


                                }
                                $madde_bilgileri=$db->listele($tble_name,"*","durum=? AND id=?",array(1,$madde_s_dizi[1]));
                                $standart_madde_dizi[]=$madde_bilgileri[0]["madde"];
                            }
                            $madde_tablo_gorev2=$db->listele("ic_tetkik_gorev_madde","*","durum=? AND gorev_id=? AND soru_tipi=? GROUP BY madde",array(1,$st["id"],2));
                            foreach($madde_tablo_gorev2 as $mtg2)
                            {
                                $madde_s_dizi2=explode("-",$mtg2["madde"]);
                                switch($madde_s_dizi2[0])
                                {
                                    case '1':
                                        $tble_name2="ic_tetkik_standart_eka_ana_madde";
                                        break;
                                    case '2':
                                        $tble_name2="ic_tetkik_standart_eka_orta_madde";
                                        break;
                                    case '3':
                                        $tble_name2="ic_tetkik_standart_eka_alt_madde";
                                        break;


                                }
                                $madde_bilgileri2=$db->listele($tble_name2,"*","durum=? AND id=?",array(1,$madde_s_dizi2[1]));
                                $eka_madde_dizi[]=$madde_bilgileri2[0]["madde"];
                            }




                            $birim_bilgi=$db->listele("birim","*","id=?",array($bi["id"]));
                            $brm_adi="";
                            $brm_adi=birim_hiyerarsi_yazdir($db, $birim_bilgi[0]["id"]);
                            echo '<tr>';
                            echo '<td>Liste</td>';
                            echo '<td>İç Tetkik Soru Listesi</td>';
                            echo '<td></td>';
                            echo '<td>'.$brm_adi.'</td>';
                            echo '<td><a  class="btn btn-link" href="ic_tetkik_soru_listesi.php?g_id='.sifrele($st["id"]).'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }


                }
                $liste_bilgi=array();
            }
            break;
        case 'iletisim_liste':
            $iletisim_dizi=$db->listele("iletisim_liste_dokuman","*","durum=? AND donem_id=?",array(1,$donem));
           if(count($iletisim_dizi)>0)
           {
               foreach($iletisim_dizi as $id)
               {
                   $birim_bilgi=$db->listele("birim","*","id=?",array($id["birim_id"]));
                   $brm_adi="";
                   $brm_adi=birim_hiyerarsi_yazdir($db, $id["birim_id"]);

                   $indirme_linki="iletisim_liste_indir.php?iletisim_id=".sifrele($id["id"]);
                   echo '<tr>';
                   echo '<td>Liste</td>';
                   echo '<td>İletişim Listesi</td>';
                   echo '<td>LS.04</td>';
                   echo '<td>'.$brm_adi.'</td>';
                   echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                   echo '</tr>';
               }
           }
            $liste_bilgi=array();
            break;
        case 'uygulanabilirlik_liste':
            $uygulanabilirlik_bildirgesi_dizi=$db->listele("uygulanabilirlik_bildirgesi","*","durum=? AND donem_id=?",array(1,$donem));
            if(count($uygulanabilirlik_bildirgesi_dizi)>0)
            {
                foreach($uygulanabilirlik_bildirgesi_dizi as $ubd)
                {

                    $brm_adi="";
                    $brm_adi=birim_hiyerarsi_yazdir($db, $ubd["birim_id"]);

                    $indirme_linki="kullanici_uyg_bildirge_indir.php?id=".sifrele($ubd["id"]);
                    echo '<tr>';
                    echo '<td>Bildirge</td>';
                    echo '<td>Uygulanabilirlik Bildirgesi</td>';
                    echo '<td>UB.01</td>';
                    echo '<td>'.$brm_adi.'</td>';
                    echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                    echo '</tr>';
                }
            }
            $liste_bilgi=array();
            break;
        case 'risk_degerlendirme_liste':
            $risk_degerlendirme_liste_dizi=$db->listele("risk_tanimlama","birim_id","durum=? AND donem_id=? GROUP BY birim_id",array(1,$donem));
            if(count($risk_degerlendirme_liste_dizi)>0)
            {
                foreach($risk_degerlendirme_liste_dizi as $rdld)
                {
                    $birim_bilgi=$db->listele("birim","*","id=?",array($rdld["birim_id"]));
                    $brm_adi="";
                    $brm_adi=birim_hiyerarsi_yazdir($db, $rdld["birim_id"]);

                    $indirme_linki="risk_degerlendirme_raporu.php?birim_id=".sifrele($rdld["birim_id"])."&donem_id=".sifrele($donem);
                    echo '<tr>';
                    echo '<td>Liste</td>';
                    echo '<td>Risk Değerlendirme Listesi</td>';
                    echo '<td>LS.14</td>';
                    echo '<td>'.$brm_adi.'</td>';
                    echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                    echo '</tr>';
                }
            }
            $liste_bilgi=array();
            break;


        case 'varlik_liste':
            $risk_degerlendirme_liste_dizi=$db->listele("varlik_envanteri","*","durum=? AND donem_id=? GROUP BY birim_id",array(1,$donem));
            if(count($risk_degerlendirme_liste_dizi)>0)
            {
                foreach($risk_degerlendirme_liste_dizi as $rdld)
                {
                    $birim_bilgi=$db->listele("birim","*","id=?",array($rdld["birim_id"]));
                    $brm_adi="";
                    $brm_adi=birim_hiyerarsi_yazdir($db, $rdld["birim_id"]);

                    $indirme_linki="varlik_raporu.php?birim_id=".sifrele($rdld["birim_id"])."&donem_id=".sifrele($donem);
                    echo '<tr>';
                    echo '<td>Liste</td>';
                    echo '<td>Varlık Listesi</td>';
                    echo '<td>LS.14</td>';
                    echo '<td>'.$brm_adi.'</td>';
                    echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                    echo '</tr>';
                }
            }
            $liste_bilgi=array();
            break;
        case 'ic_tetkik_raporu':
            $risk_degerlendirme_liste_dizi=$db->listele("ic_tetkik_gorev","birim_id","durum=? AND donem_id=? GROUP BY birim_id",array(1,$donem));
            if(count($risk_degerlendirme_liste_dizi)>0)
            {
                foreach($risk_degerlendirme_liste_dizi as $rdld)
                {
                    $birim_bilgi=$db->listele("birim","*","id=?",array($rdld["birim_id"]));
                    $brm_adi="";
                    $brm_adi=birim_hiyerarsi_yazdir($db, $rdld["birim_id"]);

                    $risk_degerlendirme_liste_dizi2=$db->listele("ic_tetkik_gorev","*","durum=? AND birim_id=? AND donem_id=?",array(1,$rdld["birim_id"],$donem));
                    if(count($risk_degerlendirme_liste_dizi2)>0)
                    {
                        foreach ($risk_degerlendirme_liste_dizi2 as $rdld2)
                        {
                            $indirme_linki="ic_tetkik_raporu_indir.php?id=".sifrele($rdld2["id"]);
                            echo '<tr>';
                            echo '<td>Rapor</td>';
                            echo '<td>İç Tetkik Raporu</td>';
                            echo '<td>RP.01</td>';
                            echo '<td>'.$brm_adi.'</td>';
                            echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                            echo '</tr>';
                        }
                    }

                }
            }
            $liste_bilgi=array();
            break;
        case 'ic_tetkik_plani':
            $ic_tetkik_plani_dizi=$db->listele("ic_tetkik_plani","*","durum=? AND donem_id=?",array(1,$donem));
            if(count($ic_tetkik_plani_dizi)>0)
            {
                foreach($ic_tetkik_plani_dizi as $id)
                {
                    $birim_bilgi=$db->listele("birim","*","id=?",array($id["birim_id"]));
                    $brm_adi="";
                    $brm_adi=birim_hiyerarsi_yazdir($db, $id["birim_id"]);

                    $indirme_linki="ic_tetkik_plani_indir.php?id=".sifrele($id["id"]);
                    echo '<tr>';
                    echo '<td>Plan</td>';
                    echo '<td>İç Tetkik Planı</td>';
                    echo '<td>PLN.01</td>';
                    echo '<td>'.$brm_adi.'</td>';
                    echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
                    echo '</tr>';
                }
            }
            $liste_bilgi=array();
            break;

    }



    if(count($liste_bilgi)>0)
    {
        foreach($liste_bilgi as $lb)
        {

            $brm_adi="";
            $brm_adi=birim_hiyerarsi_yazdir($db, $lb["birim_id"]);
            $baslik_bilgi_dizi=$db->listele($baslik_adres,"*","id=? AND durum=?",array($lb["baslik_id"],1));

            if($tur=="form")
            {
                $indirme_linki=$lb["dokuman_adresi"];
            }
            else
            {
                $indirme_linki=$lb["dosya_adresi"];
            }

            echo '<tr>';
            echo '<td>'.$tr.'</td>';
            echo '<td>'.$baslik_bilgi_dizi[0]["baslik"].'</td>';
            echo '<td></td>';
            echo '<td>'.$brm_adi.'</td>';
            echo '<td><a class="btn btn-link" href="'.$indirme_linki.'"><i class="fa fa-download" style="font-size: 18px;"></i></a></td>';
            echo '</tr>';
        }
    }


}



function ucwords_tr($deger)
{
    return str_replace('i̇','i',ltrim(mb_convert_case(str_replace(array('i','I'),array('İ','ı'),$deger),MB_CASE_TITLE,'UTF-8')));
}

function birim_hiyerarsi($db, $birimmm_id)
{
    $birim_dizi=array();
    $birim_dizi_sira=0;

    do
    {
        $birim_kontrol=$db->listele("birim", "*", "id=?", array($birimmm_id));
        if(count($birim_kontrol)>0)
        {
            $birim_dizi[$birim_dizi_sira++]=$birim_kontrol[0]["adi"];
            $birimmm_id=$birim_kontrol[0]["ust_birim_id"];
        }


    }
    while($birimmm_id>0);
   return array_reverse($birim_dizi);
}
function birim_hiyerarsi_yazdir($db, $birimmm_id)
{
    $birim_dizi=array();
    $birim_dizi_sira=0;

    do
    {
        $birim_kontrol=$db->listele("birim", "*", "id=?", array($birimmm_id));
        if(count($birim_kontrol)>0)
        {
            $birim_dizi[$birim_dizi_sira++]=$birim_kontrol[0]["adi"];
            $birimmm_id=$birim_kontrol[0]["ust_birim_id"];
        }


    }
    while($birimmm_id>0);
    $birim_dizi=array_reverse($birim_dizi);
    $brm_adi="";
    foreach($birim_dizi as $key=>$bd)
    {
        if($key==0)
        {
            $brm_adi=$bd;
        }
        else
        {
            $brm_adi.=" / ".$bd;
        }
    }

    return $brm_adi;
}
function birim_hiyerarsi2($db, $birimmm_id)
{
    $birim_dizi=array();
    $birim_dizi_sira=0;

    do
    {
        $birim_kontrol=$db->listele("birim", "*", "id=?", array($birimmm_id));
        if(count($birim_kontrol)>0)
        {
            $birim_dizi[$birim_dizi_sira++]=$birim_kontrol[0]["id"];
            $birimmm_id=$birim_kontrol[0]["ust_birim_id"];
        }


    }
    while($birimmm_id>0);
    return array_reverse($birim_dizi);
}
function birim_bagli_birimler($db,$parent_id)
{    $output=array($parent_id);
    $altbirimler2=array();
    $datas=$db->listele('birim','*','ust_birim_id=?',array($parent_id));
    if(count($datas)>0)
    {
        foreach($datas as $data)
        {
        $altbirimler2[]=$data["id"];
        $output[]=$data["id"];
        }
    }

while(count($altbirimler2)>0)
{
    $altbirimler=$altbirimler2;
    $altbirimler2=array();

    foreach($altbirimler as $altbirim)
    {
        $datas2=$db->listele('birim','*','ust_birim_id=?',array($altbirim));
        if(count($datas2)>0)
        {
            foreach($datas2 as $data2)
            {
                $altbirimler2[]=$data2["id"];
                $output[]=$data2["id"];
            }
        }
    }


}


    return $output;

}
function ic_tetkik_bitme_orani_hesapla($db,$gorevid)
{
    $ic_tetkik_gorev_liste=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND durum=?",array($gorevid,1));
   $toplam_madde=count($ic_tetkik_gorev_liste);
    if(count($ic_tetkik_gorev_liste)>0)
    {
        $cevaplanan=0;
        foreach($ic_tetkik_gorev_liste as $itgl)
        {
            $ic_tetkik_cevap_liste=$db->listele("ic_tetkik_gorev_cevap","*","gorev_id=? AND gorev_madde_id=? AND durum=?",array($gorevid,$itgl["id"],1));
            $ic_tetkik_cevap_liste2=$db->listele("ic_tetkik_gorev_cevap_eka","*","gorev_id=? AND gorev_madde_id=? AND durum=?",array($gorevid,$itgl["id"],1));
            if(count($ic_tetkik_cevap_liste)>0 || count($ic_tetkik_cevap_liste2)>0)
            {
                $cevaplanan++;
            }
        }
        return number_format((float)($cevaplanan/$toplam_madde*100),"2",".",",");
    }
    else
    {
        return 0;
    }


}
function ic_tetkik_bitme_orani_kullanici_bazli_hesapla($db,$gorevid,$kullanici)
{ $tamamlanan_standart=0;
    $tamamlanan_eka=0;
    $ic_tetkik_gorev_liste2=$db->listele("ic_tetkik_gorev_madde","*","durum=? AND sorumlusu=? AND soru_tipi=? AND gorev_id=?",array(1,$kullanici,1,$gorevid));
    if(count($ic_tetkik_gorev_liste2)>0)
    {

        foreach($ic_tetkik_gorev_liste2 as $itgl2)
        {
            $ic_tetkik_gorev_cevap=$db->listele("ic_tetkik_gorev_cevap","*","durum=? AND gorev_madde_id=? ",array(1,$itgl2["id"]));
            if(count($ic_tetkik_gorev_cevap)>0)
            {
                $tamamlanan_standart++;
            }
        }

    }
    $ic_tetkik_gorev_liste3=$db->listele("ic_tetkik_gorev_madde","*","durum=? AND sorumlusu=? AND soru_tipi=? AND gorev_id=?",array(1,$kullanici,2,$gorevid));

    if(count($ic_tetkik_gorev_liste3)>0)
    {

        foreach($ic_tetkik_gorev_liste3 as $itgl3)
        {
            $ic_tetkik_gorev_cevap2=$db->listele("ic_tetkik_gorev_cevap_eka","*","durum=? AND gorev_madde_id=?",array(1,$itgl3["id"]));

            if(count($ic_tetkik_gorev_cevap2)>0)
            {
                $tamamlanan_eka++;
            }
        }

    }

    $toplam_soru=count($ic_tetkik_gorev_liste2)+count($ic_tetkik_gorev_liste3);
    $toplam_cevaplanan=$tamamlanan_standart+$tamamlanan_eka;
    if($toplam_soru==0)
    {
        $oran=0;
    }
    else
    {
        $oran=number_format((float)($toplam_cevaplanan/$toplam_soru*100),"2",".",",");
    }

    return $oran;


}

function kayit_id_getir($db)
{
    $tarih=date("Y-m-d H:i:s");
    $s=$db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
    if($s)
    {
        $kayit_bilgiler=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
        return $kayit_bilgiler[0]["id"];
    }
    return 0;


}
function deg_id_getir($db)
{
    $tarih=date("Y-m-d H:i:s");
    $s=$db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
    if($s)
    {
        $kayit_bilgiler=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
        return $kayit_bilgiler[0]["id"];
    }
    return 0;


}
function sweet_mesaj($title,$icon,$icerik,$donus_adresi)
{
    ?>
    <script>
        Swal.fire({
            title: '<?php echo $title;?>',
            html: '<h4><?php echo $icerik;?></h4>',
            icon: '<?php echo $icon;?>',
            customClass: 'swal-wide',
            confirmButtonText: 'TAMAM',
        }).then((result) => {
            <?php
            if(!empty($donus_adresi))
            {
            ?>
            if (result.isConfirmed) {
                window.location.href='<?php echo $donus_adresi;?>';
            } else if (result.isDenied) {
                Swal.fire('Changes are not saved', '', 'info')
            }
            <?php
            }
            ?>


        });
    </script>
    <?php
}
function toast_mesaj($icerik)
{
    ?>
    <script>
        $.toast({
            text : "<?php echo $icerik;?>",
            showHideTransition : 'slide',  // It can be plain, fade or slide
            allowToastClose : false,       // Show the close button or not
            hideAfter : 5000,              // `false` to make it sticky or time in miliseconds to hide after
            stack : 5,                     // `fakse` to show one stack at a time count showing the number of toasts that can be shown at once
            textAlign : 'left',            // Alignment of text i.e. left, right, center
            position : 'top-center'       // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values to position the toast on page
        });
    </script>
<?php
}
function eposta_kontrol($eposta)
{
    if ( filter_var($eposta, FILTER_VALIDATE_EMAIL) ){
       return $eposta;
    } else {
       return 0;
    }
}
function eka_alt_maddeleri_getir($db,$madde_id)
{
    $maddeler=array();
$orta_maddeler=$db->listele("ic_tetkik_standart_eka_orta_madde","*","ana_madde_id=? AND durum=?",array($madde_id,1));
if(count($orta_maddeler)>0)
{
    foreach($orta_maddeler as $ortmadde)
    {
        $maddeler[0][]=$ortmadde["id"];
        $alt_maddeler=$db->listele("ic_tetkik_standart_eka_alt_madde","*","orta_madde_id=? AND durum=?",array($ortmadde["id"],1));
        if(count($alt_maddeler)>0)
        {
            foreach ($alt_maddeler as $altmadde)
            {
                $maddeler[1][]=$altmadde["id"];
            }

        }
    }
}
return $maddeler;
}
function gap_analizi_anamadde_soru_getir($db,$madde_id='')
{
    if(!empty($madde_id))
    {
        $ic_tetkik_standart_ana_maddeler=$db->listele("ic_tetkik_standart_ana_madde","*","durum=? AND id=?",array(1,$madde_id));
    }
    else
    {
        $ic_tetkik_standart_ana_maddeler=$db->listele("ic_tetkik_standart_ana_madde","*","durum=?",array(1));
    }

    $toplam_soru=0;
    $sorular=array();
    if(count($ic_tetkik_standart_ana_maddeler)>0)
    {
        foreach ($ic_tetkik_standart_ana_maddeler as $anamadde)
        {
            $sira=0;
            if(!isset($sorular[$anamadde["id"]]))
            {
                $sorular[$anamadde["id"]]=array();
            }
            $anamadde_sorular= $db->listele("ic_tetkik_denetim_soru_listesi","*","durum=? AND maddeler=? AND tur=?",array(1,$anamadde["id"],1));
            if(count($anamadde_sorular)>0)
            {
                foreach ($anamadde_sorular as $ana_soru)
                {
                    $sorular[$anamadde["id"]][]=$ana_soru["id"];
                    $sira++;
                }
            }

            $ic_tetkik_standart_orta_maddeler=$db->listele("ic_tetkik_standart_alt_madde","*","durum=? AND ana_madde_id=?",array(1,$anamadde["id"]));
            if(count($ic_tetkik_standart_orta_maddeler)>0)
            {
                foreach($ic_tetkik_standart_orta_maddeler as $ortamadde)
                {

                    $anamadde_sorular2= $db->listele("ic_tetkik_denetim_soru_listesi","*","durum=? AND maddeler=? AND tur=?",array(1,$ortamadde["id"],2));
                    if(count($anamadde_sorular2)>0)
                    {
                        foreach ($anamadde_sorular2 as $ana_soru2)
                        {
                            $sorular[$anamadde["id"]][]=$ana_soru2["id"];
                            $sira++;
                        }
                    }



                    $ic_tetkik_standart_son_maddeler=$db->listele("ic_tetkik_standart_alt_madde_son","*","durum=? AND alt_madde_id=?",array(1,$ortamadde["id"]));
                    if(count($ic_tetkik_standart_son_maddeler)>0)
                    {
                        foreach($ic_tetkik_standart_son_maddeler as $sonmadde)
                        {
                            $anamadde_sorular3= $db->listele("ic_tetkik_denetim_soru_listesi","*","durum=? AND maddeler=? AND tur=?",array(1,$sonmadde["id"],3));
                            if(count($anamadde_sorular3)>0)
                            {
                                foreach ($anamadde_sorular3 as $ana_soru3)
                                {
                                    $sorular[$anamadde["id"]][]=$ana_soru3["id"];
                                    $sira++;
                                }
                            }

                        }
                    }
                }
            }
            $sorular[$anamadde["id"]]["toplam"]=($sira-1);
            $toplam_soru+=$sorular[$anamadde["id"]]["toplam"];

        }
        $sorular["toplam"]=$toplam_soru;
    }
    else
    {
        return 0;
    }

    return $sorular;

}

function gap_analizi_eka_soru_getir($db,$madde_id)
{

   $sorular=array();


   $eka_sorular= $db->listele("ic_tetkik_denetim_eka_soru_listesi","*","durum=?",array(1));
   if(count($eka_sorular)>0)
   {
       foreach($eka_sorular as $esoru)
       {
           $mddeler_parcali=explode("+",$esoru["maddeler"]);
           $tur_parcali=explode("+",$esoru["tur"]);
           foreach($mddeler_parcali as $kyy=>$mp)
           {
               if($tur_parcali[$kyy]=="3")
               {
                   $altmadde_bilgi=$db->listele("ic_tetkik_standart_eka_alt_madde","*","id=? AND durum=?",array($mp,1));
                   $ortamadde_bilgi2=$db->listele("ic_tetkik_standart_eka_orta_madde","*","id=? AND durum=?",array($altmadde_bilgi[0]["orta_madde_id"],1));
                   $ana_madde_id=$ortamadde_bilgi2[0]["ana_madde_id"];

               }
               else   if($tur_parcali[$kyy]=="2")
               {
                   $ortamadde_bilgi=$db->listele("ic_tetkik_standart_eka_orta_madde","*","id=? AND durum=?",array($mp,1));
                   $ana_madde_id=$ortamadde_bilgi[0]["ana_madde_id"];
               }
               else
               {
                   $ana_madde_id=$mp;
               }

               if(!isset($sorular[$ana_madde_id]))
               {
                   $sorular[$ana_madde_id]=array();
               }
               if(!in_array($esoru["id"], $sorular[$ana_madde_id]))
               {
                   $sorular[$ana_madde_id][]=$esoru["id"];
               }

           }

       }
   }
  return $sorular[$madde_id];

}


function kayit_bilgi_getir($db)
{
    $trh=date("Y-m-d H:i:s");
    $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
    $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
    if(count($kayit_bilgi)>0)
    {
        return $kayit_bilgi[0]["id"];
    }
    return 0;
}
function deg_bilgi_getir2($db)
{
    $trh=date("Y-m-d H:i:s");
    $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
    $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["user"]));
    if(count($kayit_bilgi)>0)
    {
        return $kayit_bilgi[0]["id"];
    }
    return 0;
}
function rndRGBColorCode_grafik() {
    return "'rgb(" . rand(0, 255) . "," . rand(0, 255) . "," . rand(0, 255) . ")'";
}
function rndRGBColorCode_grafik_sabit($adet) {
    $renkler=array("'rgb(255, 99, 132)'","'rgb(54, 162, 235)'","'rgb(255, 205, 86)'","'rgb(254,204,255)'","'rgb(153,153,255)'","'rgb(153,204,255)'");
    $donecek="";
    for($t=0;$t<$adet;$t++)
    {
        if($t==0)
        {
            $donecek=$renkler[$t];
        }
        else
        {
            $donecek.=",".$renkler[$t];
        }
    }
    return $donecek;
}
function oran_oku($dosyaadi,$mesaj,$oran)
{
    $dosya= fopen($dosyaadi,"w");
    fwrite($dosya,($mesaj.'-'.$oran));
    fclose($dosya);
}

function ilk_harf_buyuk_yap($data)
{
   return Transliterator::create('tr-title')->transliterate($data);

}
function hepsi_buyuk_yap($data)
{
    return Transliterator::create('tr-Upper')->transliterate($data);

}
function tarih_veritabaninagore($tarih)
{
    return date('Y-m-d', strtotime($tarih));
}

function isValidDate($date, $format = 'Y-m-d') {
    $dateTime = DateTime::createFromFormat($format, $date);
    return $dateTime && $dateTime->format($format) === $date;
}

function mail_at($db,$tur=2,$body,$subject,$alicimail,$alicisim)
{
    $smtp_data_kontrol= $db->listele('smtp_data','*','durum=? AND tur=?',array(1,$tur));

    if(count($smtp_data_kontrol)>0)
    {
        $mail = new PHPMailer(true);
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => false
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
            if($smtp_data_kontrol[0]["ssl_use"])
            {
                $mail->SMTPSecure= $mail::ENCRYPTION_SMTPS;
            }
            else
            {
                $mail->SMTPSecure = 'tls';
            }

            $mail->Port = $smtp_data_kontrol[0]["port"];

            $mail->setFrom($smtp_data_kontrol[0]["gosterilecek_mail"], $smtp_data_kontrol[0]["gosterilecek_isim"]); // Mailin göndericisini ayarla
            $mail->addAddress($alicimail,$alicisim); // Bir alıcı ekle
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = $body;
            $mail->send();
            echo $alicisim.' isimli kullanıcıya Mesaj gönderildi';
        }
        catch (Exception $e) {
            echo $alicisim." isimli kullanıcıya Mesaj gönderilemedi: {$mail->ErrorInfo}";
        }
    }
    else
    {
        echo 'SMTP Verileri bulunamadı';
    }
}
function yasakli_kontrol($dosya_adi)
{
    $yasaklilar=array('.php','.asp','aspx','.js','.java','.exe');
    $ss=array();
    foreach ($yasaklilar as $yasakli)
    {
        if(strpos($dosya_adi,$yasakli))
        {
            $ss[]=1;
        }
    }
    if(in_array(1,$ss))
    {
        return 1;
    }
    else
    {
        return 0;
    }
}
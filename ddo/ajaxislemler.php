<?php
use Tramasec\Util\EvalMath\EvalMath;
require __DIR__.'/../vendor_phpexcel/autoload.php';
session_start();
if(isset( $_GET["islem"]))
{
    require_once 'genel.php';
    function is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no)
    {
        $uyarilar="";
        $paket_ayhedef_bilgi=$db->listele("paket_hedef","*","denetim_id=? AND paket_id=? AND durum=? AND ay=? AND hedef=?",array($denetim,$paket_id,1,$ay,$hedef));
        if(count($paket_ayhedef_bilgi)==0)
        {
            $db->ekle("paket_hedef","denetim_id,paket_id,ay,hedef,kayit_bilgi,durum","?,?,?,?,?,?",
                array($denetim,$paket_id,$ay,$hedef,$kayit_id,1));
            $uyarilar.="<p style='font-weight: bold'>".$sira_no." sıra numaralı iş paket hedefi kayıt edildi.</p>";
        }
        else
        {
            $uyarilar.="<p style='font-weight: bold'>".$hedef." sıra numaralı ".$ay." iş paket hedefi kayıtlıdır.</p>";
        }
        return $uyarilar;
    }
    switch($_GET["islem"])
    {
        case 'bgys_gec':
            if(isset($_SESSION["yazilim"]) && $_SESSION["yazilim"]=="ddo")
            {

                $_SESSION["yazilim"]="bgys";
                if(isset($_SESSION["kullanici_bilgi"]["user_id"]))
                {
                    $giris_deger=$db->listele("giris","*","id=? AND durum=?",array( $_SESSION["kullanici_bilgi"]["user_id"],1));
                    $kullnici_bilgi=$db->listele("kullanici","*","id=? AND durum=?",array( $giris_deger[0]["kul_id"],1));
                    unset($_SESSION["kullanici_bilgi"]["user_id"]);
                    unset(     $_SESSION["kullanici_bilgi"]["rol"]);

                    if($kullnici_bilgi[0]["rol"]==0)
                    {
                        $_SESSION["kullanici_bilgi"]["user_id"]= $giris_deger[0]["kul_id"];
                        $_SESSION["kullanici_bilgi"]["rol"]=$kullnici_bilgi[0]["rol"];
                    }
                    else
                    {
                        $birim_bilgi_liste=$db->listele("birim","*","id=?",array($kullnici_bilgi[0]["birim"]));
                        unset($_SESSION["kullanici_bilgi"]["user_id"]);
                        unset(     $_SESSION["kullanici_bilgi"]["rol"]);
                        unset($_SESSION["kullanici_bilgi"]);
                        $donem_bilgi=$db->listele("donem_bilgi","*","durum=?",array(1));
                        $donem_id=$donem_bilgi[0]["id"];
                        $_SESSION["kullanici_bilgi"]=array("kul_id"=>$kullnici_bilgi[0]["id"],"kul_ismi"=>$kullnici_bilgi[0]["isim"],"kul_soyismi"=>$kullnici_bilgi[0]["soyisim"],"kul_mail"=>$kullnici_bilgi[0]["mail"],"kul_photo"=>$kullnici_bilgi[0]["photo"],
                            "kul_birim"=>$birim_bilgi_liste[0]["adi"],"kul_birim_id"=>$birim_bilgi_liste[0]["id"],"donem_id"=>$donem_id,"birimler"=>birim_hiyerarsi2($db,$birim_bilgi_liste[0]["id"]));
                    }

                }

                echo "1";
            }
            break;

        case 'alt_kat':
            if(isset($_POST["ust_kat_id"]))
            {
                $ust_kat_id=$_POST["ust_kat_id"];
                if($ust_kat_id!="0")
                {
                    $kategoriler= $db->listele("varlik_kategorileri","*","ust_kat_id=? AND durum=?",array($ust_kat_id,1));
                    if(count($kategoriler)>0)
                    {
                        $return_arr=array();
                        foreach ($kategoriler as $kat)
                        {
                            $return_arr[]=array("id"=>$kat["id"],"ad"=>$kat["adi"]);
                        }
                        echo json_encode($return_arr);
                    }
                    else
                    {
                        echo "0";
                    }
                }
                else
                {
                    echo "0";
                }

            }
            else
            {
                echo "0";
            }
            break;
        case 'tehdit':
            if(isset($_POST["id"]))
            {

                $tehditler= $db->listele("tehdit","*","id=? AND durum=?",array($_POST["id"],1));
                if(count($tehditler)>0)
                {
                    $return_arr=array();

                    $kontrol_kriterleri_dizi=explode(",",$tehditler[0]["kontrol_kriterleri"]);
                    $kkriter="";

                    foreach($kontrol_kriterleri_dizi as $kkd)
                    {
                        $kontrol_kiter_bilgi=$db->listele("tehdit_kontrol_listesi","kriter","id=?",array("$kkd"));
                        $kkriter.="<p>".$kontrol_kiter_bilgi[0]["kriter"]."</p>";
                       
                    }
                        $return_arr[]=array("aciklik"=>$tehditler[0]["aciklik"],"kontrol"=>$kkriter);

                    echo json_encode($return_arr);
                }
                else
                {
                    echo "0";
                }
            }
            break;
        case 'varlik':
            if(isset($_POST["id"]))
            {

                $tehditler= $db->listele("varlik_envanteri","*","id=? AND durum=?",array($_POST["id"],1));
                if(count($tehditler)>0)
                {
                    $gizlilik=$tehditler[0]["gizlilik"];
                    $butunluk=$tehditler[0]["butunluk"];
                    $erisilebilirlik=$tehditler[0]["erisilebilirlik"];

                    $formul_bilgi=$db->listele("formuller","formul","id=?",array(1));
                    require_once 'eval_math/vendor/autoload.php';
                    $m = new EvalMath;
                    $ff='f('.$gizlilik.','.$butunluk.','.$erisilebilirlik.')';
                    @$m->evaluate($formul_bilgi[0]["formul"]);
                    $result=$m->evaluate($ff);


                    $return_arr=array();

                    $return_arr[]=array("deger"=>number_format($result, 2, '.', ''));

                    echo json_encode($return_arr);
                }
                else
                {
                    echo "0";
                }
            }
            break;
        case 'riskhesapla':
            if(isset($_POST["olasilik"]) && isset($_POST["etki"]) && isset($_POST["varlik_degeri"]))
            {

                $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=?",array(1));
                if(count($risk_seviyeleri)>0)
                {
                    (float)$rslt=(float)$_POST["olasilik"]*(float)$_POST["etki"]*(float)$_POST["varlik_degeri"];
                        foreach ($risk_seviyeleri as $rs)
                        {
                            $seviye="";
                            if($rs["max"]>=$rslt && $rs["min"]<=$rslt)
                            {
                                $seviye=$rs["seviye"];
                                break;
                            }


                        }
                    $return_arr=array();
                    $return_arr[]=array("sonuc"=>number_format($rslt, 2, '.', ''),"sonuc2"=>$seviye);


                    echo json_encode($return_arr);
                }
                else
                {
                    echo "0";
                }
            }
            else
            {
                $return_arr=array();
                $return_arr[]=array("sonuc"=>0,"sonuc2=>'Bilinmiyor'");

                echo json_encode($return_arr);
            }

            break;
        case 'riskhesapla2':

          if(isset($_POST["olasilik"]) && isset($_POST["etki"]) && isset($_POST["riskid"]))
            {


                $risk_tanimlama_bilgi=$db->listele("risk_tanimlama","*","id=?",array($_POST["riskid"]));

                $varlik_envanteri_bilgi=$db->listele("varlik_envanteri","*","id=?",array($risk_tanimlama_bilgi[0]["varlik_id"]));
                $gizlilik=$varlik_envanteri_bilgi[0]["gizlilik"];
                $butunluk=$varlik_envanteri_bilgi[0]["butunluk"];
                 $erisilebilirlik=$varlik_envanteri_bilgi[0]["erisilebilirlik"];

                $formul_bilgi=$db->listele("formuller","formul","id=?",array(1));
                require_once 'eval_math/vendor/autoload.php';
                $m = new EvalMath;
                $ff='f('.$gizlilik.','.$butunluk.','.$erisilebilirlik.')';
                @$m->evaluate($formul_bilgi[0]["formul"]);
                 $varlik_degeri=$m->evaluate($ff);
                $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=?",array(1));
                if(count($risk_seviyeleri)>0)
                {
                    (float)$rslt=(float)$_POST["olasilik"]*(float)$_POST["etki"]*(float)$varlik_degeri;
                    foreach ($risk_seviyeleri as $rs)
                    {
                        $seviye="";
                        if($rs["max"]>=$rslt && $rs["min"]<=$rslt)
                        {
                            $seviye=$rs["seviye"];
                            break;
                        }


                    }
                    $return_arr=array();
                    $return_arr[]=array("sonuc"=>number_format($rslt, 2, '.', ''),"sonuc2"=>$seviye,"varlik"=>$varlik_degeri);


                    echo json_encode($return_arr);
                }
                else
                {
                    echo "0";
                }


            }
            else
            {
                $return_arr=array();
                $return_arr[]=array("sonuc"=>0,"sonuc2=>'Bilinmiyor'");

                echo json_encode($return_arr);
            }

            break;
        case 'varlik_degeri':
            if(isset($_POST["riskid"]))
            {

                $risk_tanimlama_bilgi=$db->listele("risk_tanimlama","*","id=?",array($_POST["riskid"]));
                if(count($risk_tanimlama_bilgi)>0)
                {
                    $varlik_envanteri_bilgi=$db->listele("varlik_envanteri","*","id=?",array($risk_tanimlama_bilgi[0]["varlik_id"]));
                    $gizlilik=$varlik_envanteri_bilgi[0]["gizlilik"];
                    $butunluk=$varlik_envanteri_bilgi[0]["butunluk"];
                    $erisilebilirlik=$varlik_envanteri_bilgi[0]["erisilebilirlik"];

                    $formul_bilgi=$db->listele("formuller","formul","id=?",array(1));
                    require_once 'eval_math/vendor/autoload.php';
                    $m = new EvalMath;
                    $ff='f('.$gizlilik.','.$butunluk.','.$erisilebilirlik.')';
                    @$m->evaluate($formul_bilgi[0]["formul"]);
                    $varlik_degeri=$m->evaluate($ff);
                    echo $varlik_degeri;

                }
                else
                {
                    echo 0;
                }

            }
            break;
        case 'rol':

            $tkl_dizi = $db->listele("menu_liste", "*", "durum=? AND menu_kat_id=?", array(1,$_POST["kat_id"]));
            if (count($tkl_dizi) > 0) {
                $opt="";
                foreach ($tkl_dizi as $td) {
                    $opt.='<option value="' . $td["id"] . '" v-isim="'.$td["menu_adi"].'">' . $td["menu_adi"] . '</option>';
                }
                echo $opt;
            }

            break;
        case 'altmaddegetir':
            if(isset($_POST["anamaddeid"]))
            {
                $tkl_dizi = $db->listele("ic_tetkik_standart_alt_madde", "*", "durum=? AND ana_madde_id=?", array(1,$_POST["anamaddeid"]));
                if (count($tkl_dizi) > 0) {
                    $opt="";
                    foreach ($tkl_dizi as $td) {
                        $opt.='<option value="' . $td["id"] . '">' . $td["madde"] . '</option>';
                    }
                    echo $opt;
                }
            }

            break;
        case 'ortamaddegetir':
            if(isset($_POST["anamaddeid"]))
            {
                $tkl_dizi = $db->listele("ic_tetkik_standart_eka_orta_madde", "*", "durum=? AND ana_madde_id=?", array(1,$_POST["anamaddeid"]));
                if (count($tkl_dizi) > 0) {
                    $opt='<option value="">Seçiniz</option>';
                    foreach ($tkl_dizi as $td) {
                        $opt.='<option value="' . $td["id"] . '">' . $td["madde"] . '</option>';
                    }
                    echo $opt;
                }
            }

            break;
        case 'sorumaddegetir':
            if(isset($_POST["ortamaddeid"]))
            {
                $tkl_dizi = $db->listele("ic_tetkik_standart_eka_alt_madde", "*", "durum=? AND orta_madde_id=?", array(1,$_POST["ortamaddeid"]));
                if (count($tkl_dizi) > 0) {
                    $opt="";
                    foreach ($tkl_dizi as $td) {
                        $opt.='<option value="' . $td["id"] . '">' . $td["madde"] . '</option>';
                    }
                    echo $opt;
                }
            }

            break;
        case 'altmaddegetir2':
            if(isset($_POST["anamaddeid"]))
            {
                $datas=array();
                $tkl_dizi2 = $db->listele("ic_tetkik_standart_alt_madde", "*", "durum=? AND ana_madde_id=?", array(1,$_POST["anamaddeid"]));
                if (count($tkl_dizi2) > 0) {
                    $opt="";
                    foreach ($tkl_dizi2 as $key=>$td) {
                        $opt.='<div style="font-size: 18px;width: 150px;"><label><input type="checkbox" value="' . $td["id"] . '">' . $td["madde"] . '</label></div>';
                    }
                    echo $opt;
                }
            }

            break;
        case 'kullanici_kayit':

               if(empty($_POST["kul_ad"]) || empty($_POST["kul_soyad"]) || empty($_POST["kul_birim"]) || empty($_POST["kul_mail"]) || empty($_POST["kul_pass"]) || empty($_POST["kul_rol"]))
                {
                    red_alert("Tüm alanları doldurunuz");
                }
                else
                {
                    if(sifrekontrol($_POST["kul_pass"]))
                    {
                        $kulad=guvenlik($_POST["kul_ad"]);
                        $kulsoyad=guvenlik($_POST["kul_soyad"]);
                        $kulbirim=guvenlik($_POST["kul_birim"]);
                        $kulmail=guvenlik($_POST["kul_mail"]);
                        $kulrol=guvenlik($_POST["kul_rol"]);
                        $kulpass=md5($_POST["kul_pass"]);

                        $kullanici_kontrol=$db->listele("kullanici","*","mail=? AND durum=?",array($kulmail,1));
                        if(count($kullanici_kontrol)==0)
                        {   $trhh=date("Y-m-d H:i:s");
                            $db->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            $kayit_bilgi=$db->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trhh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
                            if(count($kayit_bilgi)>0)
                            {
                                $ekleme_sonuc=$db->ekle("kullanici","isim,soyisim,mail,birim,durum,kayit_id,rol,photo","?,?,?,?,?,?,?,?",array($kulad,$kulsoyad,$kulmail,$kulbirim,1,$kayit_bilgi[0]["id"],$kulrol,"avatar5.png"));
                                if($ekleme_sonuc==0)
                                {

                                    echo "Kullanıcı eklenemedi";
                                }
                                else
                                {
                                    $kullanici_bilgi=$db->listele("kullanici","*","mail=? AND durum=?",array($kulmail,1));
                                    $ekleme_sonuc2=$db->ekle("giris","mail,pass,kul_id,kayit_bilgi,durum","?,?,?,?,?",array($kulmail,$kulpass,$kullanici_bilgi[0]["id"],$kayit_bilgi[0]["id"],1));
                                    if($ekleme_sonuc2==1){echo "Kullanıcı başarılı bir şekilde eklendi";}
                                }
                            }

                        }
                        else
                        {
                            echo "Mail adresi sistemimizde kayıtlıdır.";
                        }
                    }
                    else
                    {
                        echo "Şifre geçersiz.";
                    }


                }

            break;
        case 'gorev_madde_getir':

            $gorev_madde_bilgi=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND durum=?",array($_POST["id"],1));

            if(count($gorev_madde_bilgi)>0)
            {
                $standart_maddeler=array();
                $standart_madde_sira=0;
                $eka_maddeler=array();
                $eka_madde_sira=0;
                foreach($gorev_madde_bilgi as $gmb)
                {   $standart_madde_dizi=null;
                    $standart_madde_dizi=explode("+",$gmb["standartsoru"]);
                    foreach($standart_madde_dizi as $sad)
                    {
                        $standart_maddeler[$standart_madde_sira]=$sad;
                        $standart_madde_sira++;
                    }
                    $eka_madde_dizi=null;
                    $eka_madde_dizi=explode("+",$gmb["ekasoru"]);
                    foreach($eka_madde_dizi as $emd)
                    {
                        $eka_maddeler[$eka_madde_sira]=$emd;
                        $eka_madde_sira++;
                    }

                }

                $soru_kontrol = $db->listele("ic_tetkik_denetim_soru_listesi", "*", "durum=?", array(1));
                if(count($soru_kontrol)>0)
                {
                    echo '<table class="table table-bordered">';
                        $ss=0;
                    foreach($soru_kontrol as $key=>$d)
                    {
                        if(!in_array($d["id"],$standart_maddeler))
                        {
                        $maddeler=explode("+",$d["maddeler"]);
                        $turler=explode("+",$d["tur"]);

                        foreach ($maddeler as $s=>$md)
                        {
                            switch ($turler[$s])
                            {

                                case '1':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_ana_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="1";
                                    break;
                                case '2':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_alt_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="2";
                                    break;
                                case '3':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_alt_madde_son","*","id=? AND durum=?",array($md,1));
                                    $tur_db="3";
                                    break;
                            }


                        }

                            if($ss%3==0)
                            {
                                echo '<tr>';
                            }
                            echo '<td>';
                            echo '<div class="col-md-12">';
                            echo '<div><h4>'.$madde_kontrol[0]["madde"].'</h4></div>';
                            echo '<div><label><input type="checkbox" class="madde" name="madde[]" v-ust="'.$tur_db.'" value="'.$d["id"].'"> '.$d["soru"].' </label></div>';


                            echo '</div>';
                            echo '</td>';
                            if($ss%3==2)
                            {

                                echo '</tr>';
                            }
                            $ss++;
                        }




                    }
                    echo '</table>';
                }

                $soru_kontrol2 = $db->listele("ic_tetkik_denetim_eka_soru_listesi", "*", "durum=?", array(1));
                if(count($soru_kontrol2)>0)
                {
                    echo '<table class="table table-bordered">';
                    $ss2=0;
                    foreach($soru_kontrol2 as $key=>$d)
                    {
                        if(!in_array($d["id"],$eka_maddeler))
                        {
                            $maddeler=explode("+",$d["maddeler"]);
                            $turler=explode("+",$d["tur"]);

                            foreach ($maddeler as $s=>$md)
                            {
                                switch ($turler[$s])
                                {

                                    case '1':
                                        $madde_kontrol=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=? AND durum=?",array($md,1));
                                        $tur_db="1";
                                        break;
                                    case '2':
                                        $madde_kontrol=$db->listele("ic_tetkik_standart_eka_orta_madde","*","id=? AND durum=?",array($md,1));
                                        $tur_db="2";
                                        break;
                                    case '3':
                                        $madde_kontrol=$db->listele("ic_tetkik_standart_eka_alt_madde","*","id=? AND durum=?",array($md,1));
                                        $tur_db="3";
                                        break;
                                }


                            }

                            if($ss2%3==0)
                            {
                                echo '<tr>';
                            }
                            echo '<td>';
                            echo '<div class="col-md-12">';
                            echo '<div><h4>'.$madde_kontrol[0]["madde"].'</h4></div>';
                            echo '<div><label><input type="checkbox" class="madde2" name="madde2[]" v-ust="'.$tur_db.'" value="'.$d["id"].'"> '.$d["soru"].' </label></div>';


                            echo '</div>';
                            echo '</td>';
                            if($ss2%3==2)
                            {

                                echo '</tr>';
                            }
                            $ss2++;
                        }




                    }
                    echo '</table>';
                }

            }
            else
            {
                $soru_kontrol3 = $db->listele("ic_tetkik_denetim_soru_listesi", "*", "durum=?", array(1));
                if(count($soru_kontrol3)>0)
                {
                    echo '<table class="table table-bordered">';

                    foreach($soru_kontrol3 as $key=>$d)
                    {
                        $maddeler=explode("+",$d["maddeler"]);
                        $turler=explode("+",$d["tur"]);

                        foreach ($maddeler as $s=>$md)
                        {
                            switch ($turler[$s])
                            {

                                case '1':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_ana_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="1";
                                    break;
                                case '2':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_alt_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="2";
                                    break;
                                case '3':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_alt_madde_son","*","id=? AND durum=?",array($md,1));
                                    $tur_db="3";
                                    break;
                            }


                        }
                        if($key%3==0)
                        {
                            echo '<tr>';
                        }
                        echo '<td>';
                        echo '<div class="col-md-12">';
                        echo '<div><h4>'.$madde_kontrol[0]["madde"].'</h4></div>';
                        echo '<div><label><input type="checkbox" class="madde" name="madde[]" v-ust="'.$tur_db.'" value="'.$d["id"].'"> '.$d["soru"].' </label></div>';


                        echo '</div>';
                        echo '</td>';
                        if($key%3==2)
                        {

                            echo '</tr>';
                        }



                    }
                    echo '</table>';
                }

                $soru_kontrol4 = $db->listele("ic_tetkik_denetim_eka_soru_listesi", "*", "durum=?", array(1));
                if(count($soru_kontrol4)>0)
                {
                    echo '<table class="table table-bordered">';

                    foreach($soru_kontrol4 as $key=>$d)
                    {
                        $maddeler=explode("+",$d["maddeler"]);
                        $turler=explode("+",$d["tur"]);
$maddeler_string="";
                        foreach ($maddeler as $s=>$md)
                        {
                            switch ($turler[$s])
                            {

                                case '1':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="1";
                                    break;
                                case '2':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_eka_orta_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="2";
                                    break;
                                case '3':
                                    $madde_kontrol=$db->listele("ic_tetkik_standart_eka_alt_madde","*","id=? AND durum=?",array($md,1));
                                    $tur_db="3";
                                    break;
                            }
                            if($s==0)
                            {
                                $maddeler_string=$madde_kontrol[0]["madde"];
                            }
                            else
                            {
                                $maddeler_string.=" ".$madde_kontrol[0]["madde"];
                            }


                        }
                        if($key%3==0)
                        {
                            echo '<tr>';
                        }
                        echo '<td>';
                        echo '<div class="col-md-12">';
                        echo '<div><h4>'.$maddeler_string.'</h4></div>';
                        echo '<div><label><input type="checkbox" class="madde2" name="madde2[]" v-ust="'.$tur_db.'" value="'.$d["id"].'"> '.$d["soru"].' </label></div>';


                        echo '</div>';
                        echo '</td>';
                        if($key%3==2)
                        {
                            echo '</tr>';
                        }



                    }
                    echo '</table>';
                }
            }
            break;
        case 'excel_tedbir':
            if((!empty($_FILES["excel_dosya"]["name"])) && isset($_POST["tedbir_ana_baslik2"]) && isset($_POST["tedbir_alt_baslik2"]) && (!yasakli_kontrol($_FILES["excel_dosya"]["name"]))){
                /* Dosya Adını Düzeltme Fonksiyonu */
                // Yüklenen dosya adındaki türkçe karakterleri değiştirir
                function renamefile($filename) {
                    $find = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
                    $replace = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
                    $filename = strtolower(str_replace($find, $replace, $filename)); // str_replace() ile türkçe karakterleri değiştiriyoruz. strtolower() ile büyük harfleri küçük harfe dönüştürüyoruz.
                    $filename = str_replace(' ', '-', $filename); // str_replace() fonksiyonu ile boşlukları - yapıyoruz.
                    return $filename;
                }
                /* Dosya Adını Düzeltme Fonksiyonu */
             $uploadfolder = 'excel_dosya'; // Dosyanın yükleneceği klasörü yolunu yazıyoruz.
                $file = $_FILES['excel_dosya'];
                $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                $url_decode = urldecode($file['name']);

                $new_name=explode(".",$url_decode);
                $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                if (in_array($file['type'], $formats)) {
                    // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                    $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);

                    $filename = $rand.'.'.end($new_name);
                    require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                    if( move_uploaded_file($file['tmp_name'], $upload_file))
                    {
                        if ( $xlsx = SimpleXLSX::parse($upload_file))
                        {
                            $sheets = $xlsx->sheetNames();

                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $baslik_dizi=array("Sıra No.","Tedbir No.","Tedbir Seviyesi","Tedbir Adı","Tedbir Tanımı");
                            $hata_dizi=array();
                            $hata_dizi_sira=0;
                            if($num_cols==5)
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
                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                            $hata_dizi_sira++;

                                        }

                                    }

                                }

                            }
                            else
                            {
                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                $hata_dizi_sira++;
                            }

                            if(count($hata_dizi)==0)
                            {
                                $hatalar=array();

                                for($i=1;$i<$num_rows;$i++)
                                {
                                    if(empty($datas[$i][1]) || empty($datas[$i][2]) || empty($datas[$i][3]) || empty($datas[$i][4]))
                                    {
                                        $hatalar[]=$datas[$i][0]." sıra numarasında boş alanlar bulunmaktadır.";
                                    }
                                }
                                if(count($hatalar)==0)
                                {
                                    $uyarilar="";
                                    $sss="";
                                    $kayit_id=kayit_bilgi_getir($db);
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $tedbir_kontrol= $db->listele("tedbirler","*","tedbir_no=? AND durum=?",array(guvenlik($datas[$i][1]),1));
                                        if(count($tedbir_kontrol)==0)
                                        {
                                            $db->ekle("tedbirler","tedbir_baslik_id,tedbir_no,tedbir_adi,tedbir_aciklama,tedbir_seviyesi,kayit_bilgi,durum","?,?,?,?,?,?,?",
                                                array($_POST["tedbir_alt_baslik2"],guvenlik($datas[$i][1]),guvenlik($datas[$i][3]),guvenlik($datas[$i][4]),guvenlik($datas[$i][2]),$kayit_id,1));
                                            $uyarilar.="<p style='font-weight: bold'>".$datas[$i][0]." sıra numaralı tedbir kayıt edildi.</p>";
                                        }
                                        else
                                        {
                                            $uyarilar.="<p style='color:red'>".$datas[$i][0]." sıra numaralı tedbir kayıtlıdır.</p>";
                                        }

                                    }
                                    echo $uyarilar;

                                }
                                else
                                {
                                    $hatalar_metin="";
                                    foreach($hatalar as $hata)
                                    {
                                        $hatalar_metin.="<p>".$hata."</p>";
                                    }
                                    echo $hatalar_metin;
                                }


                            }
                            else
                            {
                                $hatalar_metin="";
                                foreach($hata_dizi as $hata)
                                {
                                    $hatalar_metin.="<p>".$hata."</p>";
                                }
                                echo $hatalar_metin;
                            }





                        }
                        unlink($upload_file);
                    }

                }
                else
                {
                    echo '<div class="alert alert-danger"><strong>Hata.!</strong> Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                }

            }
            else
            {
                echo "Tüm alanları seçiniz";
            }
            break;
        case 'excel_tedbir_hepsi':
            if((!empty($_FILES["excel_dosya"]["name"])) && (!yasakli_kontrol($_FILES["excel_dosya"]["name"]))){
                /* Dosya Adını Düzeltme Fonksiyonu */
                // Yüklenen dosya adındaki türkçe karakterleri değiştirir
                function renamefile($filename) {
                    $find = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
                    $replace = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
                    $filename = strtolower(str_replace($find, $replace, $filename)); // str_replace() ile türkçe karakterleri değiştiriyoruz. strtolower() ile büyük harfleri küçük harfe dönüştürüyoruz.
                    $filename = str_replace(' ', '-', $filename); // str_replace() fonksiyonu ile boşlukları - yapıyoruz.
                    return $filename;
                }
                /* Dosya Adını Düzeltme Fonksiyonu */
                $uploadfolder = 'excel_dosya'; // Dosyanın yükleneceği klasörü yolunu yazıyoruz.
                $file = $_FILES['excel_dosya'];
                $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                $url_decode = urldecode($file['name']);

                $new_name=explode(".",$url_decode);
                $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                if (in_array($file['type'], $formats)) {
                    // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                    $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);

                    $filename = $rand.'.'.end($new_name);
                    require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                    if(      move_uploaded_file($file['tmp_name'], $upload_file))
                    {
                        if ( $xlsx = SimpleXLSX::parse($upload_file))
                        {
                            $sheets = $xlsx->sheetNames();

                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $baslik_dizi=array("Sıra No.","Tedbir Alt Başlık No","Tedbir No.","Tedbir Seviyesi","Tedbir Adı","Tedbir Tanımı");
                            $hata_dizi=array();
                            $hata_dizi_sira=0;
                            if($num_cols==6)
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
                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                            $hata_dizi_sira++;

                                        }

                                    }

                                }

                            }
                            else
                            {
                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                $hata_dizi_sira++;
                            }

                            if(count($hata_dizi)==0)
                            {
                                $hatalar=array();

                                for($i=1;$i<$num_rows;$i++)
                                {
                                    if(empty($datas[$i][1]) || empty($datas[$i][2]) || empty($datas[$i][3]) || empty($datas[$i][4]) || empty($datas[$i][5]))
                                    {
                                        $hatalar[]=$datas[$i][0]." sıra numarasında boş alanlar bulunmaktadır.";
                                    }
                                }
                                if(count($hatalar)==0)
                                {
                                    $uyarilar="";
                                    $sss="";
                                    $kayit_id=kayit_bilgi_getir($db);
                                    for($i=1;$i<$num_rows;$i++)
                                    {

                                        $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","baslik_no=? AND durum=?",array(trim(guvenlik($datas[$i][1])),1));
                                        if(count($tedbir_baslik_bilgi)>0)
                                        {
                                            $tedbir_baslik_id=$tedbir_baslik_bilgi[0]["id"];
                                            $tedbir_kontrol= $db->listele("tedbirler","*","tedbir_no=? AND durum=?",array(guvenlik($datas[$i][2]),1));
                                            if(count($tedbir_kontrol)==0)
                                            {
                                                $db->ekle("tedbirler","tedbir_baslik_id,tedbir_no,tedbir_adi,tedbir_aciklama,tedbir_seviyesi,kayit_bilgi,durum","?,?,?,?,?,?,?",
                                                    array($tedbir_baslik_id,guvenlik($datas[$i][2]),guvenlik($datas[$i][4]),guvenlik($datas[$i][5]),guvenlik($datas[$i][3]),$kayit_id,1));
                                                $uyarilar.="<p style='font-weight: bold'>".$datas[$i][0]." sıra numaralı tedbir kayıt edildi.</p>";
                                            }
                                            else
                                            {
                                                $uyarilar.="<p style='color:red'>".$datas[$i][0]." sıra numaralı tedbir kayıtlıdır.</p>";
                                            }
                                        }
                                        else
                                        {
                                            $uyarilar.="<p style='color:orangered'>".$datas[$i][0]." sıra numaralı tedbir alt başlığı bulunamamıştır.</p>";
                                        }


                                    }
                                    echo $uyarilar;

                                }
                                else
                                {
                                    $hatalar_metin="";
                                    foreach($hatalar as $hata)
                                    {
                                        $hatalar_metin.="<p>".$hata."</p>";
                                    }
                                    echo $hatalar_metin;
                                }


                            }
                            else
                            {
                                $hatalar_metin="";
                                foreach($hata_dizi as $hata)
                                {
                                    $hatalar_metin.="<p>".$hata."</p>";
                                }
                                echo $hatalar_metin;
                            }





                        }
                        unlink($upload_file);
                    }

                }
                else
                {
                    echo '<div class="alert alert-danger"><strong>Hata.!</strong> Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                }

            }
            else
            {
                echo "Tüm alanları seçiniz";
            }
            break;
        case 'tedbir_getir':
            if($_POST["tedbir_baslik"]!="0")
            {
                $tedbirler_dizi = $db->listele("tedbirler", "*", "tedbir_baslik_id=?", array($_POST["tedbir_baslik"]));
                if(count($tedbirler_dizi)>0)
                {
                    foreach ($tedbirler_dizi as $td)
                    {

                        $denetim_bilgi_tedbir_kontrol = $db->listele("denetim_bilgi_tedbir", "*", "denetim_id=? AND tedbir_id=? AND durum=?", array($_POST["denetim_id"],$td["id"],1));
                        $ek="";
                        if(count($denetim_bilgi_tedbir_kontrol)>0)
                        {
                            $ek="checked";
                        }
                        echo '<div class="form-check">
  <input class="form-check-input" type="checkbox" name="tedbirler[]" value="'.$td["id"].'" id="t'.$td["id"].'" '.$ek.'>
  <label class="form-check-label" for="t'.$td["id"].'">
   '.$td["tedbir_no"].' - '.$td["tedbir_adi"].'
  </label>
</div>';
                    }
                }
                else
                {
                    echo "Bulunamadı";
                }
            }
            else
            {
                echo "Bulunamadı";
            }

            break;
        case 'denetim_tedbir_getir':
            $denetim_id=$_POST["id"];
            $denetim_tedbir_kontrol = $db->listele("denetim_bilgi_tedbir", "*", "denetim_id=? AND durum=? GROUP BY tedbir_baslik_id", array($denetim_id,1));
            if(count($denetim_tedbir_kontrol)>0)
            {
                foreach($denetim_tedbir_kontrol as $dtk)
                {
                    $tedbir_baslik_kontrol = $db->listele("tedbir_baslik", "*", "id=?", array($dtk["tedbir_baslik_id"]));
                    if (count($tedbir_baslik_kontrol) > 0)
                    {
                            echo '<option value="' . $tedbir_baslik_kontrol[0]["id"] . '">' . $tedbir_baslik_kontrol[0]["baslik_no"] . ' - ' . $tedbir_baslik_kontrol[0]["baslik"] . '</option>';

                    }
                }
            }
            else
            {
                echo '<option value="0">Seçiniz</option>';
            }


            break;
        case 'varlikgrupgetir':

            $tedbir_baslik_kontrol = $db->listele("tedbir_baslik", "*", "ana_baslik_id=?", array(intval($_POST["id"])));
            if(count($tedbir_baslik_kontrol)>0)
            {
                $strng="";
                foreach($tedbir_baslik_kontrol as $tbk)
                {
                    $strng.= '<option value="'.$tbk["id"].'">'.$tbk["baslik_no"].' - '.$tbk["baslik"].'</option>';
                }
                echo $strng;
            }
            break;
        case 'altgrupgetir':

            $varlik_alt_gruplari_kontrol = $db->listele("varlik_alt_gruplari", "*", "ana_grup_id=?", array(intval($_POST["id"])));
            if(count($varlik_alt_gruplari_kontrol)>0)
            {
                $strng='<option value="-1">Seçiniz</option><option value="0">Üst Grubu Yok</option>';

                foreach($varlik_alt_gruplari_kontrol as $tbk)
                {
                    $strng.= '<option value="'.$tbk["id"].'">'.$tbk["grup_no"].' - '.$tbk["grup_adi"].'</option>';
                }
                echo $strng;
            }
            else
            {
                echo $strng='<option value="-1">Seçiniz</option><option value="0">Üst Grubu Yok</option>';
            }
            break;
        case 'altgrupgetir2':

            $varlik_alt_gruplari_kontrol = $db->listele("varlik_alt_gruplari", "*", "ana_grup_id=?", array(intval($_POST["id"])));
            if(count($varlik_alt_gruplari_kontrol)>0)
            {
                $strng='';

                foreach($varlik_alt_gruplari_kontrol as $tbk)
                {
                    $strng.= '<option value="'.$tbk["id"].'">'.$tbk["grup_no"].' - '.$tbk["grup_adi"].'</option>';
                }
                echo $strng;
            }
            else
            {
                echo $strng='<option value="-1">Seçiniz</option><option value="0">Üst Grubu Yok</option>';
            }
            break;
        case 'varlik_altgrup_getir':
            $strng='';
            $varlik_alt_gruplari_kontrol = $db->listele("varlik_alt_gruplari", "*", "ana_grup_id=?", array(intval($_POST["id"])));
            if(count($varlik_alt_gruplari_kontrol)>0)
            {
                foreach($varlik_alt_gruplari_kontrol as $tbk)
                {
                    $strng.= '<option value="'.$tbk["id"].'">'.$tbk["grup_no"].' - '.$tbk["grup_adi"].'</option>';
                }

            }
            echo $strng;

            break;
        case 'altgrupgetir_son':

            $varlik_alt_gruplari_kontrol = $db->listele("denetim_varlik", "*", "ana_grup_id=? AND denetim_id=? AND durum=?", array(intval($_POST["ana_grup_id"]),$_SESSION["denetim_id"],1));
            if(count($varlik_alt_gruplari_kontrol)>0)
            {
                $strng='<option value="0">Seçiniz</option>';

                foreach($varlik_alt_gruplari_kontrol as $tbk)
                {
                      $ek='';
                    if(isset($_POST["alt_grup_selected"]) && $_POST["alt_grup_selected"]==$tbk["grup_id"])
                        {
                            $ek='selected';
                        }
                   $altgrup_bilgi= $db->listele("varlik_alt_gruplari","*","id=?",array($tbk["grup_id"]));
                    $strng.= '<option value="'.$altgrup_bilgi[0]["id"].'" '.$ek.'>'.$altgrup_bilgi[0]["grup_no"].' - '.$altgrup_bilgi[0]["grup_adi"].'</option>';
                }
                echo $strng;
            }
            else
            {
                echo $strng='<option value="-1">Seçiniz</option><option value="0">Üst Grubu Yok</option>';
            }
            break;
        case 'grupnogetir':
            if(isset($_POST["id"]) && isset($_POST["ana_id"]))
            {
                if($_POST["id"]==0)
                {
                    $varlik_ana_grup_kontrol = $db->listele("varlik_ana_grup", "*", "id=?", array(intval($_POST["ana_id"])));
                    if(count($varlik_ana_grup_kontrol)>0)
                    {
                        $grup_no=$varlik_ana_grup_kontrol[0]["baslik_no"].'.1';
                        $grup_sira_no=1;
                    }
                }
                else
                {
                    $ust_grup_kontrol = $db->listele("varlik_alt_gruplari", "*", "id=?", array(intval($_POST["id"])));
                    if(count($ust_grup_kontrol)>0)
                    {
                    $ust_grup_no=$ust_grup_kontrol[0]["grup_no"];
                    }

                    $ust_grubu_olana_gruplar = $db->listele("varlik_alt_gruplari", "grup_sira_no", "ust_grup_id=? AND durum=? ORDER BY grup_sira_no DESC", array(intval($_POST["id"]),1));
                    $grup_no=$ust_grup_no.".".($ust_grubu_olana_gruplar[0]["grup_sira_no"]+1);
                    $grup_sira_no=($ust_grubu_olana_gruplar[0]["grup_sira_no"]+1);
                }
                echo $grup_no.'+'.$grup_sira_no;

            }
            break;
        case 'varlik_grubu_ekle':
            if($_POST["ust_grupp"]!=-1 && !empty($_POST["anagrup_id"]) && !empty($_POST["grup_adi"]) && !empty($_POST["grup_no"]))
            {
                $grup_adi=guvenlik($_POST["grup_adi"]);
                $grup_no=guvenlik($_POST["grup_no"]);

                $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*"," (grup_adi=? OR grup_no=?) AND durum=?",array($grup_adi,$grup_no,1));
                if(count($varlik_alt_gruplari_kontrol)==0)
                {
                    $kayit_id= kayit_bilgi_getir($db);

                    $db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,durum,kayit_bilgi,grup_no","?,?,?,?,?,?",
                        array($grup_adi,$_POST["ust_grupp"],$_POST["anagrup_id"],1,$kayit_id,$grup_no));

                    echo "1";
                }
                else
                {
                    echo "Grup No veya Grup Adı kayıtlıdır!";
                }

            }
            else
            {
                echo "Tüm alanları doldurunuz";
            }
            break;
        case 'grupgetir':
            if(isset($_POST["ana_grup_id"]))
            {

            $varlik_alt_gruplari=$db->listele("varlik_alt_gruplari","*","ana_grup_id=? AND durum=?",array($_POST["ana_grup_id"],1));
                if(count($varlik_alt_gruplari)>0)
                {
                    $cvp="";
                    foreach($varlik_alt_gruplari as $vag)
                    {
                        if($vag["ust_grup_id"]==0)
                        {
                            $cvp.='<option value="'.$vag["id"].'">'.$vag["grup_adi"].'</option>';
                        }
                        else
                        {
                            $ust_gruplar_dizi=array();
                            $ust_grp_id=$vag["ust_grup_id"];
                            $ust_gruplar_dizi[]=$vag["id"];
                            $ust_gruplar_dizi[]=$ust_grp_id;

                            do{
                                $bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($ust_grp_id));
                                $ust_grp_id=$bilgi[0]["ust_grup_id"];
                                $ust_gruplar_dizi[]=$bilgi[0]["ust_grup_id"];
                            }
                            while($ust_grp_id>0);

                            $ust_gruplar_dizi=array_reverse($ust_gruplar_dizi);
                            $brlesik="";
                            if(count($ust_gruplar_dizi)>0)
                            {
                                $s=0;
                                foreach($ust_gruplar_dizi as $ugd)
                                {
                                    if(!empty($ugd))
                                    {
                                        $bilgi_ustgrupp=$db->listele("varlik_alt_gruplari","*","id=?",array($ugd));
                                        if($s==0)
                                        {
                                            $brlesik=$bilgi_ustgrupp[0]["grup_adi"];
                                        }
                                        else
                                        {
                                            $brlesik.=' / '.$bilgi_ustgrupp[0]["grup_adi"];
                                        }
                                        $s++;
                                    }

                                }
                            }
                            $cvp.='<option value="'.$vag["id"].'">'.$brlesik.'</option>';
                        }
                    }
                    echo $cvp;
                }

            }
            break;
        case'varligi_olan_alt_grup':
            if(isset($_POST["ana_grup_id"]))
            {

                $varliklar=$db->listele("varlik","*","ana_grup_id=? AND durum=?",array($_POST["ana_grup_id"],1));
                if(count($varliklar)>0)
                {
                    $varlik_gruplari_dizi=array();
                    foreach($varliklar as $varlik)
                    {
                        if(!in_array($varlik["grup_id"],$varlik_gruplari_dizi))
                        {
                            $varlik_gruplari_dizi[]=$varlik["grup_id"];
                        }
                    }
                    array_unique($varlik_gruplari_dizi);
                    if(count($varlik_gruplari_dizi)>0)
                    {
                        $cvp="";
                        foreach ($varlik_gruplari_dizi as $varlik_grup_id)
                        {
                            $grup_adi_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($varlik_grup_id));
                            $cvp.='<div class="form-group" id="alt_grup"><label><input type="checkbox" class="flat-red" value="'.$varlik_grup_id.'">'.$grup_adi_bilgi[0]["grup_adi"].'</label></div>';
                            

                        }
                    }
                    $cvp.=" <script>$('input[type=\"checkbox\"].flat-red, input[type=\"radio\"].flat-red').iCheck({
                                                checkboxClass: 'icheckbox_flat-green',
                                                radioClass   : 'iradio_flat-green'
                                            });</script>";
                    echo $cvp;

                }


            }
            break;
        case'varligi_olan_alt_grup_select':
            if(isset($_POST["ana_grup_id"]))
            {
                $varliklar=$db->listele("varlik","*","ana_grup_id=? AND durum=?",array($_POST["ana_grup_id"],1));
                if(count($varliklar)>0)
                {
                    $varlik_gruplari_dizi=array();
                    foreach($varliklar as $varlik)
                    {
                        if(!in_array($varlik["grup_id"],$varlik_gruplari_dizi))
                        {
                            $varlik_gruplari_dizi[]=$varlik["grup_id"];
                        }
                    }
                    array_unique($varlik_gruplari_dizi);
                    if(count($varlik_gruplari_dizi)>0)
                    {
                        $cvp="";
                        foreach ($varlik_gruplari_dizi as $varlik_grup_id)
                        {
                            $grup_adi_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($varlik_grup_id));
                            $cvp.='<option value="'.$varlik_grup_id.'">'.$grup_adi_bilgi[0]["grup_adi"].'</option>';


                        }
                    }

                    echo $cvp;

                }


            }
            break;
        case 'denetim_ana_gruplari_getir':
            if(isset($_POST["denetim_id"]))
            {
                $_SESSION["denetim_id"]=$_POST["denetim_id"];
                $cvp="";
                $denetim_varlik=$db->listele("denetim_varlik","ana_grup_id","denetim_id=? AND durum=? GROUP BY ana_grup_id",array($_POST["denetim_id"],1));
                if(count($denetim_varlik)>0)
                {   $cvp.='<option value="0">Seçiniz</option>';
                    foreach ($denetim_varlik as $dv)
                    {
                        $ek='';
                        if(isset($_POST["ana_grup_selected"]) && $_POST["ana_grup_selected"]==$dv["ana_grup_id"])
                        {
                            $ek='selected';
                        }
                        $varlik_ana_grup_bilgi= $db->listele("varlik_ana_grup","*","id=?",array($dv["ana_grup_id"]));
                        $cvp.= '<option value="'.$varlik_ana_grup_bilgi[0]["id"].'" '.$ek.'>'.$varlik_ana_grup_bilgi[0]["baslik_no"].' '.$varlik_ana_grup_bilgi[0]["adi"].'</option>';
                    }
                }

                echo $cvp;

            }
            break;
        case 'varligi_olan_alt_grup_select2':
            if(isset($_POST["ana_grup_id"]) && isset($_POST["denetim_id"]))
            {

                $varlik_grubu_tedbir=$db->listele("varlik_grubu_tedbir","grup_id","ana_grup_id=? AND denetim_id=? AND durum=? GROUP BY grup_id",array($_POST["ana_grup_id"],$_POST["denetim_id"],1));
                if(count($varlik_grubu_tedbir)>0)
                {

                        $cvp='<option value="">Seçiniz</option>';
                        foreach ($varlik_grubu_tedbir as $varlik_grup_id)
                        {
                            $grup_adi_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($varlik_grup_id["grup_id"]));
                            $cvp.='<option value="'.$varlik_grup_id.'">'.$grup_adi_bilgi[0]["grup_adi"].'</option>';
                        }

                    echo $cvp;

                }


            }
            break;
        case 'excel_varlik':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                    $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                    $izin_verilen_boyut=4*1024*1024;
                    if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                    {
                        echo "Boyutu Büyük";
                    }
                    else
                    {
                        if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                        {
                            $s=0;
                            $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                            do{
                                $dosya_adi=uniqid().'.'.$uzanti;
                                $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                                if(count($dosya_isimleri)==0)
                                {
                                    $s1=1;
                                }
                            }
                            while($s=0);
                            if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                            {


                                require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                    $sheets = $xlsx->sheetNames();
                                    $dim = $xlsx->dimension(0);
                                    $num_cols = $dim[0];//tablo başlığı sütunlar
                                    $num_rows = $dim[1];//satırlar
                                    $datas = $xlsx->rows(0);



                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem başladı",0,1));
                                    sleep(2);

                                    $kayit_id=kayit_bilgi_getir($db);

                                    switch($_POST["sablon"])
                                    {
                                        case '1':
                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][4]);
                                                $varlik=guvenlik($datas[$i][3]);
                                                $ip_adresi=guvenlik($datas[$i][6]);
                                                $isletim_sistemi=guvenlik($datas[$i][7]);
                                                $adet=guvenlik($datas[$i][8]);
                                                $varlik_sahibi=guvenlik($datas[$i][9]);
                                                $varlik_sorumlu_birimi=guvenlik($datas[$i][10]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][11]);
                                                $lokasyon=guvenlik($datas[$i][12]);
                                                $kullanim_durumu=guvenlik($datas[$i][13]);
                                                $varlik_sinifi=guvenlik($datas[$i][14]);
                                                $varlik_sinifi_id=null;
                                                if(!empty($varlik_sinifi))
                                                {
                                                    $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                    $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                }
                                                $gizlilik=guvenlik($datas[$i][15]);
                                                $butunluk=guvenlik($datas[$i][16]);
                                                $erisebilirlik=guvenlik($datas[$i][17]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $destek_sozlesme_turu=guvenlik($datas[$i][19]);
                                                $destek_sozlesme_sure=guvenlik($datas[$i][20]);
                                                $mac=guvenlik($datas[$i][21]);
                                                $seri_no=guvenlik($datas[$i][22]);
                                                $aciklama=guvenlik($datas[$i][23]);

                                                $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];

                                                $varlik_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND grup_no=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                                $grup_id=$varlik_grup_kontrol[0]["id"];
                                                $varlik_id=md5($ana_grup_id.$grup_id.$varlik);


                                                $varlik_kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                                                if(count($varlik_kontrol)==0)
                                                {
                                                    $db->ekle("varlik",
                                                        "ana_grup_id,grup_id,varlik_id,varlik,lokasyon,aciklama,gizlilik,butunluk,erisilebilirlik,varlik_degeri,miktar,varlik_sahibi,kayit_bilgi,durum,
                                                ip_adresi,isletim_sistemi,varlik_birimi,varligin_operasyonel_sorumlusu,kullanim_durumu,varlik_sinifi,destek_alinan_sozlesme_turu,destek_alinan_sozlesme_suresi,
                                                mac_adresi,seri_no
                                                ","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                                                        array($ana_grup_id,$grup_id,$varlik_id,$varlik,$lokasyon,$aciklama,$gizlilik,$butunluk,$erisebilirlik,$varlik_degeri,$adet,$varlik_sahibi,$kayit_id,1,
                                                            $ip_adresi,$isletim_sistemi,$varlik_sorumlu_birimi,$varlik_opersayonel_sorumlusu,$kullanim_durumu,$varlik_sinifi_id,$destek_sozlesme_turu,$destek_sozlesme_sure,
                                                            $mac,$seri_no
                                                        ));

                                                }
                                                $or=(int)(100/$num_rows);

                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array(($i+1)." satır işlendi.",$or,1));

                                            }
                                            $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                            echo "1";
                                            break;
                                        case '2':

                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $surumu=guvenlik($datas[$i][5]);
                                                $yayincisi=guvenlik($datas[$i][6]);
                                                $lisans=guvenlik($datas[$i][7]);
                                                $destek_sozlesme_turu=guvenlik($datas[$i][9]);
                                                $destek_sozlesme_sure=guvenlik($datas[$i][8]);
                                                $sunucu=guvenlik($datas[$i][10]);
                                                $yazilim_edinim_tarihi=guvenlik($datas[$i][11]);
                                                $kullanim_amaci=guvenlik($datas[$i][12]);
                                                $uretici_destegi=guvenlik($datas[$i][13]);
                                                $varlik_sahibi=guvenlik($datas[$i][14]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][15]);
                                                $varlik_sinifi=guvenlik($datas[$i][16]);
                                                $gizlilik=guvenlik($datas[$i][17]);
                                                $butunluk=guvenlik($datas[$i][18]);
                                                $erisebilirlik=guvenlik($datas[$i][19]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $aciklama=guvenlik($datas[$i][21]);
                                                $varlik_sinifi_id=null;
                                                if(!empty($varlik_sinifi))
                                                {
                                                    $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                    if(count($varlik_sinifi_kontrol)>0)
                                                    {
                                                        $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                    }

                                                }


                                                $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];

                                                $varlik_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND grup_no=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                                $grup_id=$varlik_grup_kontrol[0]["id"];
                                                $varlik_id=md5($ana_grup_id.$grup_id.$varlik);


                                                $varlik_kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                                                if(count($varlik_kontrol)==0)
                                                {
                                                    $db->ekle("varlik",
                                                        "ana_grup_id,grup_id,varlik_id,varlik,aciklama,gizlilik,butunluk,erisilebilirlik,varlik_degeri,varlik_sahibi,kayit_bilgi,durum,
                                               varligin_operasyonel_sorumlusu,varlik_sinifi,destek_alinan_sozlesme_turu,destek_alinan_sozlesme_suresi,
                                                surumu,yayincisi,lisans_bilgileri,yazilim_sunucusu,yazilim_edinim_tarihi,kullanim_amaci,uretici_destegi
                                                ","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                                                        array($ana_grup_id,$grup_id,$varlik_id,$varlik,$aciklama,$gizlilik,$butunluk,$erisebilirlik,$varlik_degeri,$varlik_sahibi,$kayit_id,1,
                                                           $varlik_opersayonel_sorumlusu,$varlik_sinifi_id,$destek_sozlesme_turu,$destek_sozlesme_sure,$surumu,$yayincisi,$lisans,$sunucu,$yazilim_edinim_tarihi,$kullanim_amaci,$uretici_destegi
                                                        ));

                                                }

                                                $or=(int)(100/$num_rows);

                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array(($i+1)." satır işlendi.",$or,1));

                                            }
                                            $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                            echo "1";
                                            break;
                                        case '3':

                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $varlik_sahibi=guvenlik($datas[$i][5]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][6]);
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik($datas[$i][8]);
                                                $gizlilik=guvenlik($datas[$i][9]);
                                                $butunluk=guvenlik($datas[$i][10]);
                                                $erisebilirlik=guvenlik($datas[$i][11]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $varlik_sinifi=guvenlik($datas[$i][13]);
                                                $aciklama=guvenlik($datas[$i][14]);



                                                $varlik_sinifi_id=null;
                                                if(!empty($varlik_sinifi))
                                                {
                                                    $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                    if(count($varlik_sinifi_kontrol)>0)
                                                    {
                                                        $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                    }

                                                }


                                                $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];

                                                $varlik_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND grup_no=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                                $grup_id=$varlik_grup_kontrol[0]["id"];
                                                $varlik_id=md5($ana_grup_id.$grup_id.$varlik);


                                                $varlik_kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                                                if(count($varlik_kontrol)==0)
                                                {
                                                    $db->ekle("varlik",
                                                        "ana_grup_id,grup_id,varlik_id,varlik,aciklama,gizlilik,butunluk,erisilebilirlik,varlik_degeri,varlik_sahibi,kayit_bilgi,durum,
                                               varligin_operasyonel_sorumlusu,varlik_sinifi,miktar,lokasyon
                                                ","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                                                        array($ana_grup_id,$grup_id,$varlik_id,$varlik,$aciklama,$gizlilik,$butunluk,$erisebilirlik,$varlik_degeri,$varlik_sahibi,$kayit_id,1,
                                                            $varlik_opersayonel_sorumlusu,$varlik_sinifi_id,$adet,$lokasyon
                                                        ));

                                                }

                                                $or=(int)(100/$num_rows);

                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array(($i+1)." satır işlendi.",$or,1));

                                            }
                                            $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                            echo "1";
                                            break;
                                        case '4':
                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $kullanim_amaci=guvenlik($datas[$i][5]);
                                                $varlik_sahibi=guvenlik($datas[$i][6]);
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik($datas[$i][8]);
                                                $gizlilik=guvenlik($datas[$i][9]);
                                                $butunluk=guvenlik($datas[$i][10]);
                                                $erisebilirlik=guvenlik($datas[$i][11]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $varlik_sinifi=guvenlik($datas[$i][13]);
                                                $varlik_sinifi_id=null;
                                                if(!empty($varlik_sinifi))
                                                {
                                                    $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                    if(count($varlik_sinifi_kontrol)>0)
                                                    {
                                                        $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                    }

                                                }
                                                $aciklama=guvenlik($datas[$i][14]);

                                                $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];

                                                $varlik_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND grup_no=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                                $grup_id=$varlik_grup_kontrol[0]["id"];
                                                $varlik_id=md5($ana_grup_id.$grup_id.$varlik);


                                                $varlik_kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                                                if(count($varlik_kontrol)==0)
                                                {
                                                    $db->ekle("varlik", "ana_grup_id,grup_id,varlik_id,varlik,lokasyon,aciklama,gizlilik,butunluk,erisilebilirlik,varlik_degeri,miktar,varlik_sahibi,kayit_bilgi,durum,
                                                kullanim_amaci,varlik_sinifi",
                                                "?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                                                        array($ana_grup_id,$grup_id,$varlik_id,$varlik,$lokasyon,$aciklama,$gizlilik,$butunluk,$erisebilirlik,$varlik_degeri,$adet,$varlik_sahibi,$kayit_id,1,
                                                            $kullanim_amaci,$varlik_sinifi_id
                                                        ));

                                                }
                                                $or=(int)(100/$num_rows);

                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array(($i+1)." satır işlendi.",$or,1));

                                            }
                                            $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                            echo "1";
                                            break;
                                    }

                                }

                                unlink('excel_dosya/'.$dosya_adi);

                            }

                        }
                        else
                        {
                            echo "Uygun Değil";
                        }
                    }



            }
            break;
        case 'excel_varlik_grubu':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {


                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);


                                $dosya = fopen($_POST["dosya_okuma_ismi"],'a');
                                $sonuc = fwrite($dosya, 'Varlık Grupları Oluşturuluyor + ');
                                fclose($dosya);
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Oluşturuluyor",5,1));
                                sleep(2);
                                $ana_sira=0;

                                $baslama_orani=0;
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_grubu1=guvenlik($datas[$i][1]);
                                    $varlik_grubu_no1=guvenlik($datas[$i][4]);
                                    $varlik_grubu2=guvenlik($datas[$i][2]);
                                    $varlik_grubu_no2=guvenlik($datas[$i][5]);
                                    $varlik_grubu3=guvenlik($datas[$i][3]);
                                    $varlik_grubu_no3=guvenlik($datas[$i][6]);

                                    if(!empty($varlik_grubu1) && !empty($varlik_grubu_no1))
                                    {
                                    $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","(grup_adi=? OR grup_no=?) AND durum=?",array($varlik_grubu1,$varlik_grubu_no1,1));
                                    if(count($varlik_alt_gruplari_kontrol)==0)
                                    {
                                        $ilk_varlik_grubu_ekleme_sonuc=$db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,durum,grup_no","?,?,?,?,?",array($varlik_grubu1,0,$_POST["ana_grupp"],1,$varlik_grubu_no1));
                                    }

                                    }

                                    $oran=(int)($i/$num_rows*33)+$baslama_orani;
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır Varlık Grupları Oluşturuldu",$oran,1));

                                }
                                $baslama_orani=50;
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_grubu1=guvenlik($datas[$i][1]);
                                    $varlik_grubu_no1=guvenlik($datas[$i][4]);
                                    $varlik_grubu2=guvenlik($datas[$i][2]);
                                    $varlik_grubu_no2=guvenlik($datas[$i][5]);
                                    $varlik_grubu3=guvenlik($datas[$i][3]);
                                    $varlik_grubu_no3=guvenlik($datas[$i][6]);
                                    if(!empty($varlik_grubu2) && !empty($varlik_grubu_no2))
                                    {
                                        $ust_grup_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND grup_adi=? AND durum=?",array($varlik_grubu_no1,$varlik_grubu1,1));
                                        $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","(grup_adi=? OR grup_no=?) AND durum=?",array($varlik_grubu2,$varlik_grubu_no2,1));
                                        if(count($varlik_alt_gruplari_kontrol)==0)
                                        {
                                            $ilk_varlik_grubu_ekleme_sonuc2=$db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,durum,grup_no","?,?,?,?,?",array($varlik_grubu2,$ust_grup_bilgi[0]["id"],$_POST["ana_grupp"],1,$varlik_grubu_no2));
                                        }
                                    }

                                    $oran=(int)($i/$num_rows*33)+$baslama_orani;
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır 2.Varlık Grupları Oluşturuldu",$oran,1));



                                }
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_grubu1=guvenlik($datas[$i][1]);
                                    $varlik_grubu_no1=guvenlik($datas[$i][4]);
                                    $varlik_grubu2=guvenlik($datas[$i][2]);
                                    $varlik_grubu_no2=guvenlik($datas[$i][5]);
                                    $varlik_grubu3=guvenlik($datas[$i][3]);
                                    $varlik_grubu_no3=guvenlik($datas[$i][6]);
                                    if(!empty($varlik_grubu3) && !empty($varlik_grubu_no3))
                                    {
                                        $ust_grup_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND grup_adi=? AND durum=?",array($varlik_grubu_no2,$varlik_grubu2,1));
                                        $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*","(grup_adi=? OR grup_no=?) AND durum=?",array($varlik_grubu3,$varlik_grubu_no3,1));
                                        if(count($varlik_alt_gruplari_kontrol)==0)
                                        {
                                            $ilk_varlik_grubu_ekleme_sonuc2=$db->ekle("varlik_alt_gruplari","grup_adi,ust_grup_id,ana_grup_id,durum,grup_no","?,?,?,?,?",array($varlik_grubu3,$ust_grup_bilgi[0]["id"],$_POST["ana_grupp"],1,$varlik_grubu_no3));
                                        }
                                    }

                                    $oran=(int)($i/$num_rows*34)+$baslama_orani;
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır 2.Varlık Grupları Oluşturuldu",$oran,1));



                                }


                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'excel_tedbir_ekleme':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {
                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);


                                $dosya = fopen($_POST["dosya_okuma_ismi"],'a');
                                $sonuc = fwrite($dosya, 'Varlık Grupları Oluşturuluyor + ');
                                fclose($dosya);
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Oluşturuluyor",5,1));
                                sleep(2);
                                $ana_sira=0;

                                    $baslama_orani=0;

                                    $kayit_id=kayit_bilgi_getir($db);
                                $deg_id=deg_bilgi_getir($db);
                                    for($i=3;$i<$num_rows;$i++)
                                    {
                                        $tedbir_no=guvenlik($datas[$i][0]);

                                        $tedbirler_kontrol=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_kontrol)>0)
                                        {
                                            $varlik_grubu_tedbir_id="";
                                               $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND tedbir_id=? AND durum=?",array($_POST["denetim"],$_POST["alt_grup"],$tedbirler_kontrol[0]["id"],1));
                                               if(count($varlik_grubu_tedbir_kontrol)==0)
                                               {
                                                   $snc_ekle=$db->ekle("varlik_grubu_tedbir","denetim_id,ana_grup_id,grup_id,tedbir_id,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["denetim"],$_POST["ana_grup"],$_POST["alt_grup"],$tedbirler_kontrol[0]["id"],1,$kayit_id));
                                                   if($snc_ekle)
                                                   {
                                                       $varlik_grubu_tedbir_kontrol2=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND tedbir_id=? AND durum=?",array($_POST["denetim"],$_POST["alt_grup"],$tedbirler_kontrol[0]["id"],1));
                                                       $varlik_grubu_tedbir_id=$varlik_grubu_tedbir_kontrol2[0]["id"];
                                                   }
                                               }
                                               else
                                               {
                                                   $varlik_grubu_tedbir_id=$varlik_grubu_tedbir_kontrol[0]["id"];
                                               }
                                            $uygulanma_durumu=guvenlik($datas[$i][4]);
                                            $aciklama=guvenlik($datas[$i][5]);
                                            $hedef_durum=guvenlik($datas[$i][6]);
                                            $telafi_edici_durum=guvenlik($datas[$i][7]);
                                            $telafi_edici_kontrol_id="";
                                            if(!empty($telafi_edici_durum))
                                            {
                                                $telafi_edici_kontrol_kontrol=$db->listele("telafi_edici_kontrol","*","tanim LIKE ? AND durum=?",array($telafi_edici_durum,1));
                                               if(count($telafi_edici_kontrol_kontrol)>0)
                                               {
                                                   $telafi_edici_kontrol_id=$telafi_edici_kontrol_kontrol[0]["id"];
                                               }
                                               else
                                               {
                                                   $e_s=$db->ekle("telafi_edici_kontrol","tanim,durum,kayit_bilgi","?,?,?",array($telafi_edici_durum,1,$kayit_id));
                                                   if($e_s)
                                                   {
                                                       $telafi_edici_kontrol_kontrol2=$db->listele("telafi_edici_kontrol","*","tanim LIKE ? AND durum=?",array($telafi_edici_durum,1));
                                                       if(count($telafi_edici_kontrol_kontrol2)>0)
                                                       {
                                                           $telafi_edici_kontrol_id=$telafi_edici_kontrol_kontrol2[0]["id"];
                                                       }
                                                   }
                                               }
                                            }
                                            $calisma=guvenlik($datas[$i][8]);
                                               $varlik_grubu_mevcut_durum_analizi_kontrol=$db->listele("varlik_grubu_mevcut_durum_analizi","*","varlik_grubu_tedbir_id=? AND durum=?",array($varlik_grubu_tedbir_id,1));

                                               if(count($varlik_grubu_mevcut_durum_analizi_kontrol)==0)
                                               {
                                                   $db->ekle("varlik_grubu_mevcut_durum_analizi","varlik_grubu_tedbir_id,uygulanma_durumu,aciklama,hedef_durum,telafi_edici_durum,calisma,durum,kayit_bilgi","?,?,?,?,?,?,?,?",array($varlik_grubu_tedbir_id,$uygulanma_durumu,$aciklama,$hedef_durum,$telafi_edici_kontrol_id,$calisma,1,$kayit_id));
                                               }
                                               else
                                               {
                                                   $db->guncelle("varlik_grubu_mevcut_durum_analizi","uygulanma_durumu=?,aciklama=?,hedef_durum=?,telafi_edici_durum=?,calisma=?,deg_bilgi=?",array($uygulanma_durumu,$aciklama,$hedef_durum,$telafi_edici_kontrol_id,$calisma,$deg_id,$varlik_grubu_mevcut_durum_analizi_kontrol[0]["id"]),"id=?");
                                               }
                                               $oran=(int)($i/$num_rows*100)+$baslama_orani;
                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır Varlık ".$tedbir_no." Tebiri yüklendi.",$oran,1));



                                        }
                                        else
                                        {
                                            echo '<p style="color:red;">'.$datas[$i][0].' ) '.$tedbir_no.' tedbir numarası bulunamadı</p><br>';
                                        }

                                        if(empty($tedbir_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu Tedbir No alanı boş olamaz. + ";
                                        }
                                    }
                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'excel_anket':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {


                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);

                               $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Anket Değerleri Okunuyor",5,1));
                                sleep(1);
                                $ana_sira=0;

                                $baslama_orani=0;
                                $kayit_id=kayit_bilgi_getir($db);
                                $deg_id=deg_bilgi_getir($db);
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_grubu1=guvenlik($datas[$i][1]);
                                    $varlik_grubu2=guvenlik($datas[$i][2]);
                                    $varlik_grubu3=guvenlik($datas[$i][3]);

                                    if(!empty($varlik_grubu1))
                                    {
                                   $varlik_alt_gruplari=$db->listele('varlik_alt_gruplari','*','grup_no=? AND durum=?',array($varlik_grubu1,1));
                                 //  $alt_grup_id=$datas[$i][1];
                                        $alt_grup_id=$varlik_alt_gruplari[0]["id"];
                                            $satir_cvplar="";

                                            $anket_soru_kontrol=$db->listele("anket_soru","*","durum=?",array(1));
                                            if(count($anket_soru_kontrol)>0)
                                            {

                                                foreach ($anket_soru_kontrol as $key=>$soru)
                                                {
                                                    $j=2*$key+3;
                                                    $soru_id=$soru["id"];
                                                    $cevap_aciklama=guvenlik($datas[$i][$j]);
                                                    $j++;
                                                    $cevap_puani=guvenlik($datas[$i][$j]);
                                                    $anket_secenek_bilgi=$db->listele("anket_secenek","*","soru_id=? AND puani=? AND durum=?",array($soru_id,$cevap_puani,1));

                                                    $anket_degerleri_kontrol=$db->listele("anket_degerleri","*","anket_id=? AND varlik_grubu_id=? AND durum=? AND soru_id=?",array($_POST["anket"],$alt_grup_id,1,$soru_id));
                                                    if(count($anket_degerleri_kontrol)==0)
                                                    {
                                                        $db->ekle("anket_degerleri","anket_id,varlik_grubu_id,soru_id,cevap_id,gerekce,kayit_bilgi,durum","?,?,?,?,?,?,?",array($_POST["anket"],$alt_grup_id,$soru_id,$anket_secenek_bilgi[0]["id"],$cevap_aciklama,$kayit_id,1));

                                                    }
                                                    else
                                                    {
                                                        $db->guncelle("anket_degerleri","cevap_id=?,deg_bilgi=?,gerekce=?",array($anket_secenek_bilgi[0]["id"],$deg_id,$cevap_aciklama,$anket_degerleri_kontrol[0]["id"]),"id=?");
                                                    }

                                                }
                                                $oran=$i/$num_rows*100;

                                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i." satırdaki anket değerleri oluşturuldu.",$oran,1));
                                                sleep(1);

                                            }




                                    }

                                }

                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'varlik_kritiklik_dereceleri_guncelle':
            $varlik_gruplari=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
            if(count($varlik_gruplari)>0)
            {
                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Okunuyor",5,1));
                sleep(1);
                $sira=1;
                foreach( $varlik_gruplari as $vg)
                {
                    $anket_bilgi=$db->listele("anket_degerleri","*","varlik_grubu_id=? AND durum=?",array($vg["id"],1));
                    if(count($anket_bilgi)>0)
                    {
                        $toplam_puan=0;
                        foreach ($anket_bilgi as $ab)
                        {
                            $anket_secenek_bilgi=$db->listele("anket_secenek","*","id=? AND durum=?",array($ab["cevap_id"],1));
                            $toplam_puan+=$anket_secenek_bilgi[0]["puani"];
                        }
                        if($toplam_puan<18)
                        {
                            $kritiklik_seviyesi=1;
                        }
                        else if($toplam_puan>=18 && $toplam_puan<28)
                        {
                            $kritiklik_seviyesi=2;
                        }
                        else
                        {
                            $kritiklik_seviyesi=3;
                        }
                        $db->guncelle("varlik_alt_gruplari","kritik_derecesi=?",array($kritiklik_seviyesi,$vg["id"]),"id=?");
                        $oran=$sira/count($varlik_gruplari)*100;
                        $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($vg["grup_adi"]." Grubunun değeri kritiklik seviyesi".$kritiklik_seviyesi." olarak belirlendi",$oran,1));
                        sleep(1);
                        $sira++;
                    }
                }
                echo "1";
            }
            break;
        case 'dosyaoku':
            if(isset($_POST["dosya"]))
            {
                $dosya_satirlari="";
                    $dosya = fopen($_POST["dosya"],'r');
                    while($oku = fgets($dosya)){
                        $dosya_satirlari.=$oku.'<br>';
                    }
                    fclose($dosya);
                    echo $dosya_satirlari;

            }
            break;
        case 'dosyasil':
            unlink($_POST["dosya"]);
            touch($_POST["dosya"]);
            break;
            
            case 'excel_kontrol':
                if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
                {
                    $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                    $hatalar_metin="";
                    $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                    $izin_verilen_boyut=4*1024*1024;
                    if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                    {
                        $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                    }
                    else
                    {
                        if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                        {
                            $s=0;
                            $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);
    
                            do{
                                $dosya_adi=uniqid().'.'.$uzanti;
                                $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                                if(count($dosya_isimleri)==0)
                                {
                                    $s1=1;
                                }
                            }
                            while($s=0);
                            if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                            {
    
                                require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                                if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                    $sheets = $xlsx->sheetNames();
                                    $dim = $xlsx->dimension(0);
                                    $num_cols = $dim[0];//tablo başlığı sütunlar
                                    $num_rows = $dim[1];//satırlar
                                    $datas = $xlsx->rows(0);
                                    switch ($_POST["sablon"])
                                    {
                                        case '1':
                                            if($num_cols==24)
                                            {
                                                $basliklar=array();
                                                for($j=0;$j<$num_cols;$j++)
                                                {
                                                    $basliklar[]=$datas[0][$j];
                                                }
                                                for($i=1;$i<$num_rows;$i++)
                                                {


                                                    $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                    $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                    $varlik_alt_grubu=guvenlik($datas[$i][4]);
                                                    $varlik=guvenlik($datas[$i][3]);
                                                    $ip_adresi=guvenlik($datas[$i][6]);
                                                    $isletim_sistemi=guvenlik($datas[$i][7]);
                                                    $adet=guvenlik($datas[$i][8]);
                                                    $varlik_sahibi=guvenlik($datas[$i][9]);
                                                    $varlik_sorumlu_birimi=guvenlik($datas[$i][10]);
                                                    $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][11]);
                                                    $lokasyon=guvenlik($datas[$i][12]);
                                                    $kullanim_durumu=guvenlik($datas[$i][13]);
                                                    $varlik_sinifi=guvenlik($datas[$i][14]);
                                                    $gizlilik=guvenlik($datas[$i][15]);
                                                    $butunluk=guvenlik($datas[$i][16]);
                                                    $erisebilirlik=guvenlik($datas[$i][17]);
                                                    $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                    $destek_sozlesme_turu=guvenlik($datas[$i][19]);
                                                    $destek_sozlesme_sure=guvenlik($datas[$i][20]);
                                                    $mac=guvenlik($datas[$i][21]);
                                                    $seri_no=guvenlik($datas[$i][22]);
                                                    $aciklama=guvenlik($datas[$i][23]);

                                                    
    
    
    
                                                    if(empty($varlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                    }
                                                    if(empty($varlik_ana_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                        if(count($varlik_ana_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu_no))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                        if(count($varlik_alt_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                        if(count($varlik_alt_grup_kontrol2)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($gizlilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[15]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($gizlilik>5 || $gizlilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($butunluk))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[16]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($butunluk>5 || $butunluk<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($erisebilirlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[17]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($erisebilirlik>5 || $erisebilirlik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
    
    
    
                                                }
                                            }
                                            else
                                            {
                                                $hatalar_metin.=" 24 adet sütun başlığı olmalıdır. + ";
                                            }
                                            break;
                                        case '2':
                                            if($num_cols==22)
                                            {
                                                $basliklar=array();
                                                for($j=0;$j<$num_cols;$j++)
                                                {
                                                    $basliklar[]=$datas[0][$j];
                                                }
                                                for($i=1;$i<$num_rows;$i++)
                                                {
    
                                                    $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                    $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                    $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                    $varlik=guvenlik($datas[$i][4]);
                                                    $surumu=guvenlik($datas[$i][5]);
                                                    $yayincisi=guvenlik($datas[$i][6]);
                                                    $lisans=guvenlik($datas[$i][7]);
                                                    $destek_sozlesme_turu=guvenlik($datas[$i][9]);
                                                    $destek_sozlesme_sure=guvenlik($datas[$i][8]);
                                                    $sunucu=guvenlik($datas[$i][10]);
                                                    $yazilim_edinim_tarihi=guvenlik($datas[$i][11]);
                                                    $kullanim_amaci=guvenlik($datas[$i][12]);
                                                    $uretici_destegi=guvenlik($datas[$i][13]);
                                                    $varlik_sahibi=guvenlik($datas[$i][14]);
                                                    $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][15]);
                                                    $varlik_sinifi=guvenlik($datas[$i][16]);
                                                    $gizlilik=guvenlik($datas[$i][17]);
                                                    $butunluk=guvenlik($datas[$i][18]);
                                                    $erisebilirlik=guvenlik($datas[$i][19]);
                                                    $aciklama=guvenlik($datas[$i][21]);
    
    
                                                    if(empty($varlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                    }
                                                    if(empty($varlik_ana_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                        if(count($varlik_ana_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu_no))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                        if(count($varlik_alt_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                        if(count($varlik_alt_grup_kontrol2)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($gizlilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($gizlilik>5 || $gizlilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($butunluk))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($butunluk>5 || $butunluk<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($erisebilirlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($erisebilirlik>5 || $erisebilirlik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
    
    
    
                                                }
                                            }
                                            else
                                            {
                                                $hatalar_metin.=" 22 adet sütun başlığı olmalıdır. + ";
                                            }
                                            break;
                                        case '3':
                                            if($num_cols==15)
                                            {
                                                $basliklar=array();
                                                for($j=0;$j<$num_cols;$j++)
                                                {
                                                    $basliklar[]=$datas[0][$j];
                                                }
                                                for($i=1;$i<$num_rows;$i++)
                                                {
    
                                                    $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                    $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                    $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                    $varlik=guvenlik($datas[$i][4]);
                                                    $varlik_sahibi=guvenlik($datas[$i][5]);
                                                    $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][6]);
                                                    $adet=guvenlik($datas[$i][7]);
                                                    $lokasyon=guvenlik($datas[$i][8]);
                                                    $gizlilik=guvenlik($datas[$i][9]);
                                                    $butunluk=guvenlik($datas[$i][10]);
                                                    $erisebilirlik=guvenlik($datas[$i][11]);
                                                    $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                    $varlik_sinifi=guvenlik($datas[$i][13]);
                                                    $aciklama=guvenlik($datas[$i][14]);
    
    
                                                    if(empty($varlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                    }
                                                    if(empty($varlik_ana_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                        if(count($varlik_ana_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu_no))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                        if(count($varlik_alt_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                        if(count($varlik_alt_grup_kontrol2)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($gizlilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($gizlilik>5 || $gizlilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($butunluk))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($butunluk>5 || $butunluk<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($erisebilirlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($erisebilirlik>5 || $erisebilirlik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
    
    
    
                                                }
                                            }
                                            else
                                            {
                                                $hatalar_metin.=" 15 adet sütun başlığı olmalıdır. + ";
                                            }
                                            break;
                                        case '4':
                                            if($num_cols==15)
                                            {
                                                $basliklar=array();
                                                for($j=0;$j<$num_cols;$j++)
                                                {
                                                    $basliklar[]=$datas[0][$j];
                                                }
                                                for($i=1;$i<$num_rows;$i++)
                                                {
    
                                                    $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                    $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                    $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                    $varlik=guvenlik($datas[$i][4]);
                                                    $kullanim_amaci=guvenlik($datas[$i][5]);
                                                    $varlik_sahibi=guvenlik($datas[$i][6]);
                                                    $adet=guvenlik($datas[$i][7]);
                                                    $lokasyon=guvenlik($datas[$i][8]);
                                                    $gizlilik=guvenlik($datas[$i][9]);
                                                    $butunluk=guvenlik($datas[$i][10]);
                                                    $erisebilirlik=guvenlik($datas[$i][11]);
                                                    $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                    $varlik_sinifi=guvenlik($datas[$i][13]);
                                                    $varlik_sinifi_id=null;
                                                    if(!empty($varlik_sinifi))
                                                    {
                                                        $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                        if(count($varlik_sinifi_kontrol)>0)
                                                        {
                                                            $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                        }
    
                                                    }
                                                    $aciklama=guvenlik($datas[$i][14]);
    
    
    
                                                    if(empty($varlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                    }
                                                    if(empty($varlik_ana_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                        if(count($varlik_ana_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu_no))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                        if(count($varlik_alt_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($varlik_alt_grubu))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                        if(count($varlik_alt_grup_kontrol2)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                        }
                                                    }
                                                    if(empty($gizlilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($gizlilik>5 || $gizlilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($butunluk))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($butunluk>5 || $butunluk<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                    if(empty($erisebilirlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                    }
                                                    else
                                                    {
                                                        if($erisebilirlik>5 || $erisebilirlik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
    
    
    
                                                }
                                            }
                                            else
                                            {
                                                $hatalar_metin.=" 15 adet sütun başlığı olmalıdır. + ";
                                            }
                                            break;
    
                                    }
    
    
    
                                }
                                unlink('excel_dosya/'.$dosya_adi);
                            }
    
                        }
                        else
                        {
                            $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                        }
                    }
                    if($hatalar_metin=="")
                    {
                        echo 1;
                    }
                    else
                    {
                        echo $hatalar_metin;
                    }
    
                }
                break;

        case 'excel_kontrol_test':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                switch ($_POST["sablon"])
                                {
                                    case '1':
                                        if($num_cols==24)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][4]);
                                                $varlik=guvenlik($datas[$i][3]);
                                                $ip_adresi=guvenlik($datas[$i][6]);
                                                $isletim_sistemi=guvenlik($datas[$i][7]);
                                                $adet=guvenlik($datas[$i][8]);
                                                $varlik_sahibi=guvenlik($datas[$i][9]);
                                                $varlik_sorumlu_birimi=guvenlik($datas[$i][10]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][11]);
                                                $lokasyon=guvenlik($datas[$i][12]);
                                                $kullanim_durumu=guvenlik($datas[$i][13]);
                                                $varlik_sinifi=guvenlik($datas[$i][14]);
                                                $gizlilik=guvenlik($datas[$i][15]);
                                                $butunluk=guvenlik($datas[$i][16]);
                                                $erisebilirlik=guvenlik($datas[$i][17]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $destek_sozlesme_turu=guvenlik($datas[$i][19]);
                                                $destek_sozlesme_sure=guvenlik($datas[$i][20]);
                                                $mac=guvenlik($datas[$i][21]);
                                                $seri_no=guvenlik($datas[$i][22]);
                                                $aciklama=guvenlik($datas[$i][23]);



                                                if(empty($varlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                }
                                                if(empty($varlik_ana_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu_no))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                    if(count($varlik_alt_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($gizlilik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($gizlilik>5 || $gizlilik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($butunluk))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($butunluk>5 || $butunluk<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($erisebilirlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($erisebilirlik>5 || $erisebilirlik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }



                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 24 adet sütun başlığı olmalıdır. + ";
                                        }
                                        break;
                                    case '2':
                                        if($num_cols==22)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            $msg='<table class="table table-bordered table-striped">';
                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $surumu=guvenlik($datas[$i][5]);
                                                $yayincisi=guvenlik($datas[$i][6]);
                                                $lisans=guvenlik($datas[$i][7]);
                                                $destek_sozlesme_turu=guvenlik($datas[$i][9]);
                                                $destek_sozlesme_sure=guvenlik($datas[$i][8]);
                                                $sunucu=guvenlik($datas[$i][10]);
                                                $yazilim_edinim_tarihi=guvenlik($datas[$i][11]);
                                                $kullanim_amaci=guvenlik($datas[$i][12]);
                                                $uretici_destegi=guvenlik($datas[$i][13]);
                                                $varlik_sahibi=guvenlik($datas[$i][14]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][15]);
                                                $varlik_sinifi=guvenlik($datas[$i][16]);
                                                $gizlilik=guvenlik($datas[$i][17]);
                                                $butunluk=guvenlik($datas[$i][18]);
                                                $erisebilirlik=guvenlik($datas[$i][19]);
                                                $aciklama=guvenlik($datas[$i][21]);


                                                $msg.='<tr>';

                                                $msg.='<td>'.$varlik_ana_grubu.'</td>';
                                                $msg.='<td>'.$varlik_alt_grubu_no.'</td>';
                                                $msg.='<td>'.$varlik_alt_grubu.'</td>';
                                                $msg.='<td>'.$varlik.'</td>';
                                                $msg.='<td>'.$surumu.'</td>';
                                                $msg.='<td>'. $yayincisi.'</td>';
                                                $msg.='<td>'. $lisans.'</td>';
                                                $msg.='<td>'. $destek_sozlesme_turu.'</td>';
                                                $msg.='<td>'.$destek_sozlesme_sure.'</td>';
                                                $msg.='<td>'.$sunucu.'</td>';
                                                $msg.='<td>'.$yazilim_edinim_tarihi.'</td>';
                                                $msg.='<td>'.$kullanim_amaci.'</td>';
                                                $msg.='<td>'.$uretici_destegi.'</td>';
                                                $msg.='<td>'.$varlik_sahibi.'</td>';
                                                $msg.='<td>'.$varlik_opersayonel_sorumlusu.'</td>';
                                                $msg.='<td>'.$varlik_sinifi.'</td>';
                                                $msg.='<td>'.$gizlilik.'</td>';
                                                $msg.='<td>'.$butunluk.'</td>';
                                                $msg.='<td>'. $erisebilirlik.'</td>';
                                                $msg.='<td>'.$aciklama.'</td>';
                                                
                                                $msg.='</tr>';


                                                if(empty($varlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                }
                                                if(empty($varlik_ana_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu_no))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                    if(count($varlik_alt_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($gizlilik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($gizlilik>5 || $gizlilik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($butunluk))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($butunluk>5 || $butunluk<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($erisebilirlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($erisebilirlik>5 || $erisebilirlik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }



                                            }
                                            $msg.='</table>';
                                            $hatalar_metin.= $msg;

                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 22 adet sütun başlığı olmalıdır. + ";
                                        }
                                        break;
                                    case '3':
                                        if($num_cols==15)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $varlik_sahibi=guvenlik($datas[$i][5]);
                                                $varlik_opersayonel_sorumlusu=guvenlik($datas[$i][6]);
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik($datas[$i][8]);
                                                $gizlilik=guvenlik($datas[$i][9]);
                                                $butunluk=guvenlik($datas[$i][10]);
                                                $erisebilirlik=guvenlik($datas[$i][11]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $varlik_sinifi=guvenlik($datas[$i][13]);
                                                $aciklama=guvenlik($datas[$i][14]);


                                                if(empty($varlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                }
                                                if(empty($varlik_ana_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu_no))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                    if(count($varlik_alt_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($gizlilik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($gizlilik>5 || $gizlilik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($butunluk))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($butunluk>5 || $butunluk<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($erisebilirlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($erisebilirlik>5 || $erisebilirlik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }



                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 15 adet sütun başlığı olmalıdır. + ";
                                        }
                                        break;
                                    case '4':
                                        if($num_cols==15)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                                $varlik=guvenlik($datas[$i][4]);
                                                $kullanim_amaci=guvenlik($datas[$i][5]);
                                                $varlik_sahibi=guvenlik($datas[$i][6]);
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik($datas[$i][8]);
                                                $gizlilik=guvenlik($datas[$i][9]);
                                                $butunluk=guvenlik($datas[$i][10]);
                                                $erisebilirlik=guvenlik($datas[$i][11]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $varlik_sinifi=guvenlik($datas[$i][13]);
                                                $varlik_sinifi_id=null;
                                                if(!empty($varlik_sinifi))
                                                {
                                                    $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                    if(count($varlik_sinifi_kontrol)>0)
                                                    {
                                                        $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                    }

                                                }
                                                $aciklama=guvenlik($datas[$i][14]);



                                                if(empty($varlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                }
                                                if(empty($varlik_ana_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_ana_grup","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu_no))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_alt_grubu_no,1));
                                                    if(count($varlik_alt_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu_no." alt grubu no kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($gizlilik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[9]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($gizlilik>5 || $gizlilik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu gizlilik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($butunluk))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[10]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($butunluk>5 || $butunluk<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu bütünlük değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($erisebilirlik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if($erisebilirlik>5 || $erisebilirlik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu erişilebilirlik değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }



                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 15 adet sütun başlığı olmalıdır. + ";
                                        }
                                        break;

                                }



                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
               /* if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {*/
                    echo $hatalar_metin;
                //}

            }
            break;
        
            case 'excel_kontrol_varlik_grubu':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {
                            $islem_durum=0;
                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==7)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[1][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $varlik_adi1=guvenlik($datas[$i][1]);
                                        $varlik_adi1_no=guvenlik($datas[$i][4]);
                                        $varlik_adi2=guvenlik($datas[$i][2]);
                                        $varlik_adi2_no=guvenlik($datas[$i][5]);
                                        $varlik_adi3=guvenlik($datas[$i][3]);
                                        $varlik_adi3_no=guvenlik($datas[$i][6]);

                                        if(empty($varlik_adi1) || empty($varlik_adi1_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[0]." alanı veya ".$basliklar[3]." boş olamaz. + ";
                                        }
                                        if(empty($varlik_adi2) && !empty($varlik_adi2_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı veya ".$basliklar[4]." boş olamaz. + ";
                                        }
                                        if(!empty($varlik_adi2) && empty($varlik_adi2_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[1]." alanı veya ".$basliklar[4]." boş olamaz. + ";
                                        }
                                        if(empty($varlik_adi3) && !empty($varlik_adi3_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı veya ".$basliklar[5]." boş olamaz. + ";
                                        }
                                        if(!empty($varlik_adi3) && empty($varlik_adi3_no))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı veya ".$basliklar[5]." boş olamaz. + ";
                                        }

                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 7 adet sütun başlığı olmalıdır. + ";
                                }

                            $islem_durum=1;
                            }


                            unlink('excel_dosya/'.$dosya_adi);


                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;

                }

            }
            break;
        
            case 'excel_kontrol_tedbir_ekleme':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==10 || $num_cols==9)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[2][$j];
                                    }
                                    for($i=3;$i<$num_rows;$i++)
                                    {
                                        $tedbir_no=guvenlik($datas[$i][0]);
                                        $uygulama_durumu=guvenlik($datas[$i][4]);
                                        $mevcut_durum_aciklama=guvenlik($datas[$i][5]);
                                        if(empty($tedbir_no))
                                        {
                                            $hatalar_metin.=$i." sıra nolu ".$basliklar[0]." alanı boş olamaz. + ";
                                        }
                                        if(empty($uygulama_durumu))
                                        {
                                            $hatalar_metin.=$i." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                        }




                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 10 sütun olmalıdır. + ";
                                }





                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            break;
        case 'excel_kontrol_kritiklik_derecesi':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST["anket"]) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==19)
                                {
                                    $puan_1235=array(1,2,3,5);
                                    $puan_12345=array(1,2,3,4,5);
                                    $puan_12356=array(1,2,3,5,6);
                                    $puan_123=array(1,2,3);
                                    $basliklar=array();
                                    for($j=1;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=2;$i<$num_rows;$i++)
                                    {
                                        $varlik_id=guvenlik($datas[$i][1]);
                                        $varlik_id=guvenlik($datas[$i][2]);
                                        $aciklama1=guvenlik($datas[$i][3]);
                                        $aciklama2=guvenlik($datas[$i][5]);
                                        $aciklama3=guvenlik($datas[$i][7]);
                                        $aciklama4=guvenlik($datas[$i][9]);
                                        $aciklama5=guvenlik($datas[$i][11]);
                                        $aciklama6=guvenlik($datas[$i][13]);
                                        $aciklama7=guvenlik($datas[$i][15]);
                                        $aciklama8=guvenlik($datas[$i][17]);

                                        $puan1=guvenlik($datas[$i][4]);

                                        $puan2=guvenlik($datas[$i][6]);

                                        $puan3=guvenlik($datas[$i][8]);

                                        $puan4=guvenlik($datas[$i][10]);

                                        $puan5=guvenlik($datas[$i][12]);

                                        $puan6=guvenlik($datas[$i][14]);

                                        $puan7=guvenlik($datas[$i][16]);

                                        $puan8=guvenlik($datas[$i][18]);

                                        if(is_numeric($puan1) && is_numeric($puan2) && is_numeric($puan3) && is_numeric($puan4) && is_numeric($puan5) && is_numeric($puan6) && is_numeric($puan7) && is_numeric($puan8))
                                        {
                                           
                                            if(empty($puan1) && $puan1!=0 && !in_array($puan1,$puan_1235))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 5. sütundaki soru alanı altındaki veri boş olamaz. 1,2,3,5 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan2) && $puan2!=0 && !in_array($puan2,$puan_1235))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 7. sütundaki soru alanı altındaki veri boş olamaz. 1,2,3,5 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan3) && $puan3!=0 && !in_array($puan3,$puan_1235))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 9. sütundaki soru alanı altındaki veri boş olamaz. 1,2,3,5 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan4) && $puan4!=0 && !in_array($puan4,$puan_12345))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 11. sütundaki. soru alanı altındaki veri boş olamaz. 1,2,3,4,5 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan5) && $puan5!=0 && !in_array($puan5,$puan_12356))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 13. sütundaki soru alanı altındaki veri boş olamaz. 1,2,3,5,6 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan6) && $puan6!=0 && !in_array($puan6,$puan_123))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 15. sütundaki  soru alanı altındaki veri boş olamaz. 1,2,3 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan7) && $puan7!=0  && !in_array($puan7,$puan_1235))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 17. sütundaki  soru alanı altındaki veri boş olamaz. 1,2,3,5 değerlerini almalıdır + ";
                                            }
                                            if(empty($puan8) && $puan8!=0 && !in_array($puan8,$puan_12356))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 19. sütundaki  soru alanı altındaki veri boş olamaz. 1,2,3,5,6 değerlerini almalıdır + ";
                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.="Soru alanları sayısal bir değer almalıdır +";
                                        }

                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 19 adet sütun başlığı olmalıdır. + ";
                                }


                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            else
            {
                echo "Tüm alanları kontrol ediniz";
            }
            break;
        case 'excel_kontrol_uygulanabilirlik':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST["anket"]) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==12)
                                {
                                    $puanlar=array("U","UD");

                                    $basliklar=array();
                                    for($j=1;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $varlik_id=guvenlik($datas[$i][1]);
                                        $varlik_id=guvenlik($datas[$i][2]);
                                        $kisisel_veri_puani=guvenlik($datas[$i][3]);
                                        $anlik_mesajlasma_puani=guvenlik($datas[$i][4]);
                                        $bulut_puan=guvenlik($datas[$i][5]);
                                        $kripto_uyg_puan=guvenlik($datas[$i][6]);
                                        $kritik_altyapi=guvenlik($datas[$i][7]);
                                        $yeni_gelistirme_tedarik_puani=guvenlik($datas[$i][8]);
                                        $isletim_sistemi_sklastirma_puani=guvenlik($datas[$i][9]);
                                        $veritabani_sklastirma_puani=guvenlik($datas[$i][10]);
                                        $sunucu_sklastirma_puani=guvenlik($datas[$i][11]);

                                            if(empty($kisisel_veri_puani) && $kisisel_veri_puani!=0 && !in_array($kisisel_veri_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 4. sütundaki soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($anlik_mesajlasma_puani) && $anlik_mesajlasma_puani!=0 && !in_array($anlik_mesajlasma_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 5. sütundaki soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($bulut_puan) && $bulut_puan!=0 && !in_array($bulut_puan,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 6. sütundaki soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($kripto_uyg_puan) && $kripto_uyg_puan!=0 && !in_array($kripto_uyg_puan,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 7. sütundaki. soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($kritik_altyapi) && $kritik_altyapi!=0 && !in_array($kritik_altyapi,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 8. sütundaki soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($yeni_gelistirme_tedarik_puani) && $yeni_gelistirme_tedarik_puani!=0 && !in_array($yeni_gelistirme_tedarik_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 9. sütundaki  soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($isletim_sistemi_sklastirma_puani) && $isletim_sistemi_sklastirma_puani!=0  && !in_array($isletim_sistemi_sklastirma_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 10. sütundaki  soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($veritabani_sklastirma_puani) && $veritabani_sklastirma_puani!=0 && !in_array($veritabani_sklastirma_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 11. sütundaki  soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }
                                            if(empty($sunucu_sklastirma_puani) && $sunucu_sklastirma_puani!=0 && !in_array($sunucu_sklastirma_puani,$puanlar))
                                            {
                                                $hatalar_metin.=$datas[$i][0]." sıra nolu 12. sütundaki  soru alanı altındaki veri boş olamaz. U,UD değerlerini almalıdır + ";
                                            }


                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 12 adet sütun başlığı olmalıdır. + ";
                                }


                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            else
            {
                echo "Tüm alanları kontrol ediniz";
            }
            break;
        case 'excel_uygulanabilirlik':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {


                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);

                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Anket Değerleri Okunuyor",5,1));
                                sleep(1);
                                $ana_sira=0;

                                $baslama_orani=0;
                                $kayit_id=kayit_bilgi_getir($db);
                                $deg_id=deg_bilgi_getir($db);
                                $tedbir_baslik_id_dizi=array();
                                for($h=3;$h<12;$h++)
                                {

                                    $tedbir_ana_basliklar= $db->listele("tedbir_ana_baslik","*","baslik_adi LIKE ? AND durum=?",array(trim($datas[0][$h]),1));
                                    if(count($tedbir_ana_basliklar)>0)
                                    {
                                        $tedbir_baslik_id_dizi[]=$tedbir_ana_basliklar[0]["id"];
                                    }

                                }
if(count($tedbir_baslik_id_dizi)==9)
{
    for($i=1;$i<$num_rows;$i++)
    {
        $varlik_grup_no=guvenlik($datas[$i][1]);
        $varlik_grubu=guvenlik($datas[$i][2]);
        $alt_grup_id=0;

        if(!empty($varlik_grup_no)) {

            $varlik_bilgi = $db->listele('varlik_alt_gruplari', '*', 'grup_no=? AND durum=?', array($varlik_grup_no, 1));
            if (count($varlik_bilgi) > 0) {
                $alt_grup_id = $varlik_bilgi[0]["id"];
            } else {
                $varlik_bilgi2 = $db->listele('varlik_alt_gruplari', '*', 'grup_adi=? AND durum=?', array($varlik_grubu, 1));
                if (count($varlik_bilgi2) > 0) {
                    $alt_grup_id = $varlik_bilgi2[0]["id"];
                }
            }
        }
        else
        {
            $varlik_bilgi2 = $db->listele('varlik_alt_gruplari', '*', 'grup_adi=? AND durum=?', array($varlik_grubu, 1));
            if (count($varlik_bilgi2) > 0) {
                $alt_grup_id = $varlik_bilgi2[0]["id"];
            }
        }
            $satir_cvplar="";

foreach($tedbir_baslik_id_dizi as $sira=>$tedbir_baslik_id)
{
    $cols=$sira+3;
    $dgr=$datas[$i][$cols];
    $anket_degerleri_kontrol=$db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND varlik_grubu_id=? AND durum=? AND tedbir_ana_baslik=?",array($_POST["anket"],$alt_grup_id,1,$tedbir_baslik_id));
    if(count($anket_degerleri_kontrol)==0)
    {
        $db->ekle("varlik_tedbir_uygulanabilirlik","anket_id,varlik_grubu_id,tedbir_ana_baslik,uygunluk,kayit_bilgi,durum","?,?,?,?,?,?",array($_POST["anket"],$alt_grup_id,$tedbir_baslik_id,$dgr,$kayit_id,1));

    }
    else
    {
        $db->guncelle("varlik_tedbir_uygulanabilirlik","uygunluk=?,deg_bilgi=?",array($dgr,$deg_id,$anket_degerleri_kontrol[0]["id"]),"id=?");
    }

}
    $oran=$i/$num_rows*100;

    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i." satırdaki anket değerleri oluşturuldu.",$oran,1));



    }
}
else
{
    echo "Şablon Uygun Değil";
}


                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'tedbiraltbaslikgetir':
            if(isset($_POST["anabaslik"]))
            {

                $tedbir_alt_basliklari=$db->listele("tedbir_baslik","*","ana_baslik_id=? AND durum=?",array($_POST["anabaslik"],1));
                if(count($tedbir_alt_basliklari)>0)
                {
                    foreach($tedbir_alt_basliklari as $tab)
                    {
                        echo '<option value="'.$tab["id"].'">'.$tab["baslik_no"].' '.$tab["baslik"].'</option>';
                    }
                }

            }
            break;
        case 'tedbirgetir':
            if(isset($_POST["altbaslik"]))
            {

                $tedbirler=$db->listele("tedbirler","*","tedbir_baslik_id=? AND durum=?",array($_POST["altbaslik"],1));
                if(count($tedbirler)>0)
                {
                    foreach($tedbirler as $tab)
                    {
                        echo '<option value="'.$tab["id"].'">'.$tab["tedbir_no"].' '.$tab["tedbir_adi"].'</option>';
                    }
                }

            }
            break;
        case 'denetimsorukaydet':

                $bos_sayisi=0;
                foreach($_POST["soru"] as $soru)
                {
                    if(empty($soru))
                    {
                        $bos_sayisi++;
                    }
                }

                if(empty($_POST["tedbir"]) || empty($_POST["denetim_yontemleri"]) || (count($_POST["soru"])==$bos_sayisi))
                {
                    echo "Lütfen Tüm alanları doldurunuz<br>";
                }
                else
                {
                    $denetim_yontemlerii="";
                    foreach($_POST["denetim_yontemleri"] as $k=>$dy)
                    {
                        if($k==0)
                        {
                            $denetim_yontemlerii=$dy;
                        }
                        else
                        {
                            $denetim_yontemlerii.="+".$dy;
                        }

                    }

                    $tedbir_no=$_POST["tedbir"];
                    $kayit_id=kayit_bilgi_getir($db);

                    foreach($_POST["soru"] as $s)
                    {
                        if(!empty(guvenlik($s)))
                        {
                            $soru_kontrol=$db->listele("denetim_soru","*","soru=? AND tedbir_no=? AND durum=?",array(guvenlik($s),$tedbir_no,1));
                            if(count($soru_kontrol)==0)
                            {
                                $sonuc=$db->ekle("denetim_soru","soru,denetim_yontem_onerileri,tedbir_no,kayit_bilgi,durum","?,?,?,?,?",array(guvenlik($s),$denetim_yontemlerii,$tedbir_no,$kayit_id,1));
                                if($sonuc)
                                {
                                    echo guvenlik($s)." sorusu başarılı bir şekilde kaydedildi<br>";
                                }
                                else
                                {
                                    echo"Ekleme işlemi başarısız<br>";
                                }
                            }
                            else
                            {
                               echo guvenlik($s)." sorusu zaten kayıtlıdır<br>";
                            }
                        }

                    }

                }





            break;
        case 'denetcikaydet':

            $bos_sayisi=0;
            $bos_sayisi2=0;
            foreach($_POST["denetci"] as $denetci)
            {
                if(empty($denetci))
                {
                    $bos_sayisi++;
                }
            }
            foreach($_POST["mailadresi"] as $mailadresi)
            {
                if(empty($mailadresi))
                {
                    $bos_sayisi2++;
                }
            }

            $sonuc="";
if(count($_POST["denetci"])==$bos_sayisi && count($_POST["mailadresi"])==$bos_sayisi2)
{
    $sonuc.="Lütfen en az bir denetçi bilgisi giriniz";
}
else
{
    $sonuc222=1;
    foreach($_POST["denetci"] as $sira=>$dtci)
    {
        if($sira==0)
        {
            $sonuc222=1;
        }
        else
        {
            $sonuc222=0;
        }
        if((!empty(guvenlik($dtci))) && (!empty(guvenlik($_POST["mailadresi"][$sira]))))
        {
            $isim_bilgi_dizi=explode(" ",guvenlik($dtci));
            $soyisim=end($isim_bilgi_dizi);
            $isim="";
            for($t=0;$t<(count($isim_bilgi_dizi)-1);$t++)
            {

                $isim.=" ".$isim_bilgi_dizi[$t];
            }
            $isim=trim($isim);
            $soyisim=trim($soyisim);
            if(empty($isim) || empty($soyisim))
            {
                $sonuc.="İsim ve soyisim bilgileri arasında boşluk bırakınız<br>";
            }
            else
            {
                $kayit_id=kayit_bilgi_getir($db);

                if(!empty(guvenlik($dtci)))
                {

                    $mail=guvenlik($_POST["mailadresi"][$sira]);

                    $denetci_kontrol=$db->listele("denetci_bilgi","*","durum=? AND mail=?",array(1,$mail));
                    if(count($denetci_kontrol)==0)
                    {
                        $sonuc222=$db->ekle("denetci_bilgi","isim,soyisim,mail,kayit_bilgi,durum","?,?,?,?,?",array($isim,$soyisim,$mail,$kayit_id,1));
                        if($sonuc222)
                        {
                            $sonuc.= guvenlik($dtci)." isimli denetçi başarılı bir şekilde kaydedildi<br>";
                        }
                        else
                        {
                            $sonuc.=" Ekleme işlemi başarısız<br>";
                        }
                    }
                    else
                    {
                        $sonuc.= guvenlik($dtci)." denetçisi zaten kayıtlıdır<br>";
                    }
                }
            }



        }
        else
        {
            if(empty(guvenlik($dtci)) && (!empty(guvenlik($_POST["mailadresi"][$sira]))))
            {
                $sonuc.= ($sira+1)." sıradaki isim soyisim alanını doldurunuz<br>";
            }
            if((!empty(guvenlik($dtci))) && empty(guvenlik($_POST["mailadresi"][$sira])))
            {
                $sonuc.= ($sira+1)." sıradaki mail adresi alanını doldurunuz<br>";
            }

        }

    }
}


echo $sonuc;
            break;
            case 'denetim_ekibi_raporu':

                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $dentim_bilgi=$db->listele("denetim","*","id=?",array($_POST["denetim_id"]));
                $dentim_denetci_bilgi=$db->listele("denetim_denetci","*","denetim_id=? AND durum=?",array($_POST["denetim_id"],1));
                $denetleyen_personel_kurum_turu_bilgi=$db->listele("denetleyen_personel_kurum_turu","*","durum=?",array(1));
            $html="<h4 style='text-align: left;'>EK – A: DENETİM EKİBİ BİLGİSİ</h4>";
                $html.='<table>';
                $html.='<tr>';
                $html.='<td>Kurum Adı:</td>';
                $html.='<td colspan="4">'.$dentim_bilgi[0]["kurum_adi"].'</td>';
                $html.='<tr>';
    foreach ($denetleyen_personel_kurum_turu_bilgi as $key=>$dpktb)
            {
                $ek="";
                $krm_adi="";
                if($dentim_bilgi[0]["denetleyen_turu"]==$dpktb["adi"])
                {
                    $ek="checked='checked'";
                    $krm_adi=$dentim_bilgi[0]["denetleyen"];
                }
    
        $html.='<tr>';
        if($key==0)
        {
            $html.='<td rowspan="3">Denetleyen:</td>';
            $html.='<td>'.$dpktb["adi"].'</td>';
            $html.='<td colspan="3"><input class="big" type="checkbox" '.$ek.'></td>';
        }
        else  if($key==1)
        {
            $html.='<td>'.$dpktb["adi"].'</td>';
            $html.='<td><input class="big" type="checkbox" '.$ek.'></td>';
            $html.='<td>Kurum Adı: </td>';
            $html.='<td>'.$krm_adi.'</td>';
        }
        else
        {
            $html.='<td>'.$dpktb["adi"].'</td>';
            $html.='<td><input class="big" type="checkbox" '.$ek.'></td>';
            $html.='<td>Firma Adı: </td>';
            $html.='<td>'.$krm_adi.'</td>';
        }
        $html.='</tr>';
    
    }
                $html.='<tr>';
                $html.='<td><b>Sıra No</b></td>';
                $html.='<td><b>Denetim Rolü</b><p style="font-size: 8px;">
    (Denetçi – D
    Başdenetçi – BD
    Uzman – U
    Denetim Koordinatörü – DK)
    </p></td>';
                $html.='<td><b>Adı ve Soyadı</b></td>';
                $html.='<td><b>Görevlendirilme Türü</b><p style="font-size: 8px;">
    (Kurum Personeli – KP
    Geçici Görevlendirme – GG
    Hizmet Alımı – HA)
    </p></td>';
                $html.='<td><b>Sertifika / Uzmanlık Alanı</b><p style="font-size: 8px;">
    ISO/IEC 27001 Başdenetçi Sertifikası
    CISA Sertifikası
    TSE Tarafından Yetkilendirilen Denetçi
    Veri Tabanı Uzmanı
    Ağ ve Sistem Uzmanı vb.)
    </p></td>';
                $html.='</tr>';
    
                if(count($dentim_denetci_bilgi)>0)
                {
                    $sira=1;
                    foreach ($dentim_denetci_bilgi as $denetci_row)
                    {
                        $html.='<tr>';
                        $dentim_rolu_bilgi=$db->listele("denetim_rolu","*","id=?",array($denetci_row["denetim_rolu"]));
                        $dentci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetci_row["denetci_id"]));
                        $denetim_gorevlendirilme_turu_bilgi=$db->listele("denetim_gorevlendirilme_turu","*","id=?",array($denetci_row["gorevlendirme_turu"]));
                        $html.='<td>'.$sira++.'</td>';
                        $html.='<td>'.$dentim_rolu_bilgi[0]["rol"].' - '.$dentim_rolu_bilgi[0]["rol_kisaltma"].'</td>';
                        $html.='<td>'.$dentci_bilgi[0]["isim"].' '.$dentci_bilgi[0]["soyisim"].'</td>';
                        $html.='<td>'.$denetim_gorevlendirilme_turu_bilgi[0]["adi"].'</td>';
                        $html.='<td>'.$denetci_row["uzmanlik_alani"].'</td>';
                        $html.='</tr>';
                    }
                }
    
    
                $html.='</table>';
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-A-denetim_ekibi_bilgisi.pdf");
                echo "dokumanlar/EK-A-denetim_ekibi_bilgisi.pdf";
                break;
                case 'denetim_varlik_raporu':

                    $denetim_varlik=$db->listele("denetim_varlik","*","denetim_id=? AND durum=?",array($_POST["denetim_id"],1));
                    $denetimdeki_varlik_gruplari=array();
                    if(count($denetim_varlik)>0)
                    {
                        foreach($denetim_varlik as $dv)
                        {
                            if(!in_array($dv["grup_id"],$denetimdeki_varlik_gruplari))
                            {
                                $denetimdeki_varlik_gruplari[]=$dv["grup_id"];
                            }
        
                        }
                    }
                    $varlik_gruplari_diziii=array();
                    $varlik_ana_grup=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                    if(count($varlik_ana_grup)>0)
                    {
                        foreach ($varlik_ana_grup as $ana_grup)
                        {
                            $varlik_alt_gruplari=$db->listele("varlik_alt_gruplari","*","ana_grup_id=? AND durum=?",array($ana_grup["id"],1));
                            if(count($varlik_alt_gruplari)>0)
                            {
                                foreach ($varlik_alt_gruplari as $dvg)
                                {
                                    if(in_array($dvg["id"],$denetimdeki_varlik_gruplari))
                                    {
                                        $kapsamdami="<b>Evet</b>";
                                    }
                                    else
                                    {
                                        $kapsamdami="Hayır";
                                    }
                                    $varlik_bilgi=$db->listele("varlik","*","durum=? AND grup_id=? AND ana_grup_id=?",array(1,$dvg["id"],$ana_grup["id"]));
                                    $varlik_gruplari_diziii[$ana_grup["id"]][]=array("ana_grup_adi"=>$ana_grup["adi"],"id"=>$dvg["id"],"grup_no"=>$dvg["grup_no"],"grup_adi"=>$dvg["grup_adi"],"kritik_derecesi"=>$dvg["kritik_derecesi"],"varlik_sayisi"=>count($varlik_bilgi),"kapsamdami"=>$kapsamdami);
                                }
                            }
        
                        }
        
                    }
        
        
                    sleep(2);
        
                    try {
                        require_once 'vendor2/autoload.php';
                        $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
        
                    } catch (Exception $e) {
                        echo $e->getMessage();
                    }
                    $basliklar=array("Varlık Grubu Ana Başlığı","Varlık Grubu No","Varlık Sayısı","Varlık Grubu Adı","Kritiklik Derecesi 1 / 2 / 3","Denetim Kapsamında mı? Evet – E Hayır – H");
                    $html="<h4 style='text-align: left;'>EK – B: VARLIK GRUPLARI VE DENETİM KAPSAMI</h4>";
                    $html.="<p style='text-align: left;'>Denetim ekibi tarafından denetim kapsamına alınan varlıklar aşağıdaki tabloda kayıt altına alınmalıdır.</p>";
                    $html.='<table>';
                    $html.='<tr>';
                    foreach ($basliklar as $baslik)
                    {
                        $html.= '<th style="background-color:#f5f5f5;">'.$baslik.'</th>';
                    }
                    $html.='</tr>';
                    if(count($varlik_gruplari_diziii)>0)
                    {
                        foreach($varlik_gruplari_diziii as $key=>$vgd)
                        {
                            if(count($vgd)>0)
                            {
                                foreach($vgd as $vg)
                                {
                                    $html.='<tr>';
                                    $html.='<td>'.$vg["ana_grup_adi"].'</td>';
                                    $html.='<td>'.$vg["grup_no"].'</td>';
                                    $html.='<td>'.$vg["varlik_sayisi"].'</td>';
                                    $html.='<td>'.$vg["grup_adi"].'</td>';
                                    $html.='<td>'.$vg["kritik_derecesi"].'</td>';
                                    $html.='<td>'.$vg["kapsamdami"].'</td>';
                                    $html.='</tr>';
                                }
                            }
        
                        }
                    }
                    $html.='</table>';
        
                    $mpdf->use_kwt = true;
                    $mpdf->shrink_tables_to_fit = 1;
                    $mpdf->setFooter('{PAGENO}');
                    $mpdf->WriteHTML($html);
                    $mpdf->Output("dokumanlar/EK-B-varlik_gruplari_denetim_kapsami.pdf");
                    echo "dokumanlar/EK-B-varlik_gruplari_denetim_kapsami.pdf";
                    break;
                case 'denetim_varlik_raporu2':
        case 'denetim_programi_kaydet':

            $uyarilar=array();
            foreach($_POST["denetim2"] as $key=>$dentim_id)
            {

                if(isset($_POST["denetci_bilgi"][$key])==0 || empty($_POST["personel"][$key]) || empty($_POST["dokuman"][$key]) || empty($_POST["denetimzamani"][$key]))
                {
                    $uyarilar[]=($key+1).' sıradaki alanda boş alanlar bulunmaktadır';
                }
            }
            if(count($uyarilar)==0)
            {

               $kayit_id=kayit_bilgi_getir($db);
                foreach($_POST["denetim2"] as $key=>$dentim_id)
                {
                    $hedef_id=$_POST["hedef"][$key];
                    $surec_id=$_POST["surec"][$key];
                    $personel2=guvenlik($_POST["personel"][$key]);
                  $per_bilgi=$db->listele("bilgi_alinan_personel","*","id=?",array($personel2));
                    $personel='';
                    if(count($per_bilgi)>0)
                    {
                        $personel=$per_bilgi[0]["unvan"].'/'.$per_bilgi[0]["isim"].' '.$per_bilgi[0]["soyisim"];
                    }

                    $dokuman=guvenlik($_POST["dokuman"][$key]);
                    $denetimzamani=guvenlik($_POST["denetimzamani"][$key]);
                    $denetciler_metin="";
                    foreach($_POST["denetci_bilgi"][$key] as $s=>$denetciler)
                    {
                        if($s==0)
                        {
                            $denetciler_metin=$denetciler;
                        }
                        else
                        {
                            $denetciler_metin.="+".$denetciler;
                        }
                    }
                    $denetim_programi_kontrol=$db->listele("denetim_programi","*","denetim_id=? AND durum=? AND hedef_id=? AND surec_id=?",array($dentim_id,1,$hedef_id,$surec_id));
                    if(count($denetim_programi_kontrol)==0)
                    {
                        $db->ekle("denetim_programi","denetim_id,hedef_id,surec_id,denetci_id,bilgi_alinacak_personel,hazirlanmasi_gereken_belge,denetim_zamani,durum,kayit_bilgi","?,?,?,?,?,?,?,?,?",
                            array($dentim_id,$hedef_id,$surec_id,$denetciler_metin,$personel,$dokuman,$denetimzamani,1,$kayit_id));
                    }
                    else
                    {
                        $uyarilar[]=($key+1).' sıradaki süreç için program verileri girilmiştir.';
                    }

                }

                if(count($uyarilar)==0)
                {
                    echo "1";
                }
                else
                {
                    $uayri_msj="";
                    foreach($uyarilar as $uyari)
                    {
                        $uayri_msj.="<p style='font-size: 12px;'>".$uyari."</p>";
                    }
                    echo $uayri_msj;
                }



            }
            else
            {
                $uayri_msj="";
                foreach($uyarilar as $uyari)
                {
                    $uayri_msj.="<p style='font-size: 12px;'>".$uyari."</p>";
                }
                echo $uayri_msj;
            }
            break;
            case 'denetim_programi_indir':
                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $id=$_POST["denetim_id"];
               $denetim_programi_hedef_bilgileri=$db->listele("denetim_programi_hedef","*","durum=?",array(1));
            
                                    $html='<h4 style="text-align: left;">EK – C: DENETİM PROGRAMI</h4><table class="table table-bordered">';
                                    
                                        if(count($denetim_programi_hedef_bilgileri)>0)
                                        {
    
                                            foreach($denetim_programi_hedef_bilgileri as $kyy=>$hedef_bilgi)
                                            {
    
                                                $denetim_programi_bilgileri=$db->listele("denetim_programi","*","denetim_id=? AND durum=? AND hedef_id=?",array($id,1,$hedef_bilgi["id"]));
                                                if(count($denetim_programi_bilgileri)>0)
                                                {
    
                                                    $s=0;
                                                    $html.= '<tr><td colspan="5" style="text-align: center;"><h4 style="font-weight: bold;">HEDEF'.($kyy+1).': '.$hedef_bilgi["hedef"].'</h4></td></tr>';
                                                    if($s==0)
                                                    {
                                                        $html.= '<tr style="background: #f5f5f5">
                          <th>Denetlenecek Süreç</th><th>Denetçi(ler) / Uzman(lar)</th><th>Bilgi Alınacak Birim / Personel</th><th>Hazırlanması Gereken Bilgi,
                                                                    Belge, Doküman</th><th>Öngörülen Denetim Zamanı</th></tr>';
                                                    }
                                                    foreach($denetim_programi_bilgileri as $dpb)
                                                    {
                                                        $denetim_programi_hedef_surec_bilgileri=$db->listele("denetim_programi_hedef_surec","*"," id=? AND hedef_id=? AND durum=?",array($dpb["surec_id"],$dpb["hedef_id"],1));
                                                        $denetciler_id_dizi=explode("+",$dpb["denetci_id"]);
                                                        $denetciler_metin="";
                                                        foreach($denetciler_id_dizi as $key=>$denetci_id)
                                                        {
                                                            $denetci_bilgi=$db->listele("denetci_bilgi","*","id=?",array($denetci_id));
                                                            if($key==0)
                                                            {
                                                                $denetciler_metin=$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"];
                                                            }
                                                            else
                                                            {
                                                                $denetciler_metin.= "<br>".$denetci_bilgi[0]["isim"]." ".$denetci_bilgi[0]["soyisim"];
                                                            }
                                                        }
                                                        $html.= '<tr>';
                                                        $html.= '<td>'.$denetim_programi_hedef_surec_bilgileri[0]["surec"].'</td>';
                                                        $html.= '<td>'.$denetciler_metin.'</td>';
                                                        $html.= '<td>'.$dpb["bilgi_alinacak_personel"].'</td>';
                                                        $html.= '<td>'.$dpb["hazirlanmasi_gereken_belge"].'</td>';
                                                        $html.= '<td>'.$dpb["denetim_zamani"].'</td>';
                                                        $html.= '</tr>';
                                                    }
    
                                                }
                                            }
                                        }
    
    
                $html.='</table>';
                sleep(2);
    
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-C-denetim_programi.pdf");
                echo "dokumanlar/EK-C-denetim_programi.pdf";
                break;
        case 'denetim_tedbir_ekle':

                if(isset($_POST["tedbirler"]) && isset($_POST["denetim2"]) && isset($_POST["varlik_ana_grubu2"]) && isset($_POST["varlik_alt_grubu2"]))
                {

                    $varlik_grubu_tedbir_kontrol2=$db->listele("varlik_grubu_tedbir","*","durum=? AND grup_id=? AND denetim_id=?",array(1,$_POST["varlik_alt_grubu2"],$_POST["denetim2"]));
                    $silme_hepsi_sonuc=0;
                    if(count($varlik_grubu_tedbir_kontrol2)>0)
                    {
                        foreach($varlik_grubu_tedbir_kontrol2 as $vgtk2)
                        {
                            $db->guncelle("varlik_grubu_tedbir","durum=?",array(0,$vgtk2["id"]),"id=?");
                            $silme_hepsi_sonuc=1;
                        }
                    }
                    else
                    {
                        $silme_hepsi_sonuc=1;
                    }

                    if($silme_hepsi_sonuc)
                    {
                        $kayit_id=kayit_bilgi_getir($db);
                        $deg_id=deg_bilgi_getir($db);
                        $uyarilar=array();
                        $basari=0;
                        foreach ($_POST["tedbirler"] as $tdbr)
                        {
                            $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","tedbir_id=? AND grup_id=? AND denetim_id=?",array($tdbr,$_POST["varlik_alt_grubu2"],$_POST["denetim2"]));
                            if(count($varlik_grubu_tedbir_kontrol)==0)
                            {
                                $sss= $db->ekle("varlik_grubu_tedbir","denetim_id,ana_grup_id,grup_id,tedbir_id,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["denetim2"],$_POST["varlik_ana_grubu2"],$_POST["varlik_alt_grubu2"],$tdbr,1,$kayit_id));
                                if($sss)
                                {
                                    $basari++;
                                }
                            }
                            else
                            {

                                $sssw= $db->guncelle("varlik_grubu_tedbir","denetim_id=?,ana_grup_id=?,grup_id=?,tedbir_id=?,deg_bilgi=?,durum=?",array($_POST["denetim2"],$_POST["varlik_ana_grubu2"],$_POST["varlik_alt_grubu2"],$tdbr,$deg_id,1,$varlik_grubu_tedbir_kontrol[0]["id"]),"id=?");
                                $basari++;
                            }
                        }

                        if($basari>0)
                        {
                           echo "Başarılı bir şekilde varlık grubuna tedbir atandı.";
                        }
                    }





                }
                else
                {
                    sweet_mesaj("UYARI!","warning","En az bir tedbir seçiniz.","");
                }


            break;
        case 'denetim_cevap_ekle':
        if(isset($_POST["sorular"]))
        {
            $kayit_id=kayit_bilgi_getir($db);
            $sorular_birlesik="";
            $hata=array();
            foreach ($_POST["sorular"] as $key=>$soru)
            {
                $hata_metin="";
                if(empty($_POST["bulgu"][$key]) &&  empty($_POST["kritiklik_seviyesi"][$key]))
                {
                    $bulgu="";
                    $kritiklik_seviyesi="";
                }
                else if((!empty($_POST["bulgu"][$key])) && empty($_POST["kritiklik_seviyesi"][$key]))
                {
                    $hata[]=($key+1)." soru için bulgu girdiniz.Lütfen kritiklik derecesi seçiniz.";
                    $bulgu="";
                    $kritiklik_seviyesi="";
                }
                else if((!empty($_POST["kritiklik_seviyesi"][$key])) && empty($_POST["bulgu"][$key]))
                {
                    $hata[]=($key+1)." soru için kritiklik derecesi  seçtiniz.Lütfen bulgu değeri giriniz.";
                    $bulgu="";
                    $kritiklik_seviyesi="";
                }
                else
                {
                    $bulgu=$_POST["bulgu"][$key];
                    $kritiklik_seviyesi=$_POST["kritiklik_seviyesi"][$key];
                }

                if(empty($hata_metin))
                {
                    $uygunluk=$_POST["uygulanma_durumu"][$key];

                    $tedbir_id=$_POST["tedbirler"][$key];
                    $tedbir_baslik_id=$_POST["tedbir_baslik"][$key];
                    $denetim=$_POST["denetim2"];
                    $varlik_alt_grubu2=$_POST["varlik_alt_grubu2"];
                    $varlik_ana_grubu2=$_POST["varlik_ana_grubu2"];


                    $denetim_cevap_kontrol=$db->listele("denetim_cevap","*","denetim_id=? AND tedbir_id=? AND soru_id=? AND varlik_alt_grup_id=? AND durum=?",array($denetim,$tedbir_id,$soru,$varlik_alt_grubu2,1));
                    if(count($denetim_cevap_kontrol)==0)
                    {
                        $db->ekle("denetim_cevap","bulgu_kritiklik_seviyesi,denetim_id,tedbir_id,soru_id,varlik_ana_grup_id,varlik_alt_grup_id,uygunluk,bulgu,durum,kayit_bilgi,tedbir_baslik_id","?,?,?,?,?,?,?,?,?,?,?",
                            array($kritiklik_seviyesi,$denetim,$tedbir_id,$soru,$varlik_ana_grubu2,$varlik_alt_grubu2,$uygunluk,$bulgu,1,$kayit_id,$tedbir_baslik_id));
                    }
                    else
                    {
                        $db->guncelle("denetim_cevap","uygunluk=?,bulgu=?,bulgu_kritiklik_seviyesi=?",array($uygunluk,$bulgu,$kritiklik_seviyesi,$denetim_cevap_kontrol[0]["id"]),"id=?");
                    }
                }

            }
            $hta_mtn="";
            if(count($hata)>0)
            {
                foreach($hata as $hta)
                {
                    $hta_mtn.="<div>".$hta."</div>";
                }
            }
            echo $hta_mtn;
            echo "Başarıyla denetim cevapları oluşturuldu.";
        }
            break;
        case 'denetim_bitme_orani':
            if(isset($_GET["denetim_id"]))
            {
                $denetim_varlik_gruplari=$db->listele("denetim_varlik","grup_id","denetim_id=? GROUP BY grup_id ",array($_GET["denetim_id"]));
                $olmayan_gruplar=array();
                if(count($denetim_varlik_gruplari)>0)
                {
                    foreach($denetim_varlik_gruplari as $dvg)
                    {
                        $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_GET["denetim_id"],$dvg["grup_id"],1));
                        if(count($varlik_grubu_tedbir_kontrol)==0)
                        {
                            $olmayan_gruplar[]=$dvg["grup_id"];
                        }
                    }
                }
                if(count($olmayan_gruplar)==0)
                {
                    $toplam_soru_sayisi=0;
                    $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND durum=?",array($_GET["denetim_id"],1));
                    if(count($varlik_grubu_tedbir_kontrol)>0)
                    {

                        foreach ($varlik_grubu_tedbir_kontrol as $vgtk)
                        {
                            $denetim_soru=$db->listele("denetim_soru","*","tedbir_no=? AND durum=?",array($vgtk["tedbir_id"],1));
                            $toplam_soru_sayisi+=count($denetim_soru);
                        }
                    }
                    $denetim_cevap=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($_GET["denetim_id"],1));
                    echo intval((count($denetim_cevap)/$toplam_soru_sayisi*100));
                }
                else
                {
                    echo 0;
                }

            }
            break;
        case 'calisma_formu_kaydet':
if(isset($_POST["denetim_turu"]) && $_POST["denetim_turu"]==1)
{
    if(isset($_POST["tedbirler"]) && isset($_POST["gruplar"]) && isset($_POST["olusturan"]) && isset($_POST["gozdengeciren"]) && isset($_POST["olusturma_tarihi"]) && isset($_POST["gozdengecirme_tarihi"])  && isset($_POST["baslangic_tarihi"]) && isset($_POST["bitis_tarihi"])
        && isset($_POST["orneklem_hakkinda_bilgi"]) && isset($_POST["degerlendirme"]) && isset($_POST["kanit"]))
    {
        $olusturma_tarihi=tarih_veritabaninagore($_POST["olusturma_tarihi"]);
        $gozdengecirme_tarihi=tarih_veritabaninagore($_POST["gozdengecirme_tarihi"]);
        $baslangic_tarihi=tarih_veritabaninagore($_POST["baslangic_tarihi"]);
        $bitis_tarihi=tarih_veritabaninagore($_POST["bitis_tarihi"]);
        $orneklem_hakkinda_bilgi=guvenlik($_POST["orneklem_hakkinda_bilgi"]);
        $degerlendirme=guvenlik($_POST["degerlendirme"]);
        $kanit=guvenlik($_POST["kanit"]);
        $calisma_formu="";
        if(isset($_POST["referans_calisma_formlari"]) && count($_POST["referans_calisma_formlari"])>0)
        {
            foreach($_POST["referans_calisma_formlari"] as $key=>$rcf)
            {
                if($key==0)
                {
                    $calisma_formu=$rcf;
                }
                else
                {
                    $calisma_formu.=" , ".$rcf;
                }

            }

        }

        $calisma_formu_form_no_kontrol=$db->listele("calisma_formu","form_no","durum=? ORDER BY form_no DESC",array(1));
        if(count($calisma_formu_form_no_kontrol)==0)
        {
            $form_no=1;
        }
        else
        {
            $form_no=intval($calisma_formu_form_no_kontrol[0]["form_no"])+1;
        }
        $calisma_formu_kontrol=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=?",array(
            $_POST["denetim_turu"],$_POST["denetim"],$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1
        ));
        if(count($calisma_formu_kontrol)==0)
        {
            $sonuc=$db->ekle("calisma_formu","form_turu,denetim_id,form_no,olusturan_denetci,olusturma_tarihi,gozden_geciren_denetci,gozden_gecirme_tarihi,baslangic_tarihi,bitis_tarihi,orneklem_secimi_hakkinda_bilgi,referans_calisma_formlari,kanitlar,degerlendirmeler,durum,kayit_bilgi","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                array( $_POST["denetim_turu"],$_POST["denetim"],$form_no,$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1,kayit_bilgi_getir($db)));
            if($sonuc==1)
            {
                $calisma_formu_kontrol2=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND form_no=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=?",array(
                    $_POST["denetim_turu"], $_POST["denetim"],$form_no,$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1
                ));
                if(count($calisma_formu_kontrol2)>0)
                {
                    foreach($_POST["gruplar"] as $grup_id)
                    {
                        $calisma_formu_varlik_grubu_kontrol=$db->listele("calisma_formu_varlik_grubu","*","form_id=? AND varlik_grubu_id=? AND durum=?",array($calisma_formu_kontrol2[0]["id"],$grup_id,1));
                        if(count($calisma_formu_varlik_grubu_kontrol)==0)
                        {
                            $db->ekle("calisma_formu_varlik_grubu","form_id,varlik_grubu_id,durum","?,?,?",array($calisma_formu_kontrol2[0]["id"],$grup_id,1));
                        }
                    }
                        foreach($_POST["tedbirler"] as $tedbir_id)
                        {
                            $calisma_formu_tedbir_kontrol=$db->listele("calisma_formu_tedbir","*","form_id=? AND tedbir_id=? AND durum=?",array($calisma_formu_kontrol2[0]["id"],$tedbir_id,1));
                            if(count($calisma_formu_tedbir_kontrol)==0)
                            {
                                $db->ekle("calisma_formu_tedbir","form_id,tedbir_id,durum","?,?,?",array($calisma_formu_kontrol2[0]["id"],$tedbir_id,1));
                            }
                        }


                    if(isset($_FILES))
                    {
                        $mime_types=array("jpg"=>"image/jpeg","doc"=>"application/msword","docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                            "xls"=>"application/vnd.ms-excel","xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","pdf"=>"application/pdf");
                        $hatalar=array();
                        $dosyalar=array();
                        $dosya_adi="";
                        foreach($_FILES["ekler"]["name"] as $key=>$ekbilgi)
                        {
                           if(!yasakli_kontrol($ekbilgi))
                           {
                               if(!in_array($_FILES["ekler"]["type"][$key],$mime_types))
                               {
                                   $hatalar[]="Dosya tipiniz jpeg,pdf,MS Word, MS Excel olmalıdır";

                               }
                               else
                               {
                                   $dosya_uzantisi=array_search($_FILES["ekler"]["type"][$key], $mime_types);
                                   if($_FILES["ekler"]["size"]>1024*1024*1)
                                   {
                                       $hatalar[]="Dosya boyutu max 1MB olmalıdır.";
                                   }
                                   $s=0;
                                   do{
                                       $dosya_adi2=md5($ekbilgi).md5(uniqid()).'.'.$dosya_uzantisi;
                                       $dizi_donen=glob("calisma_formu_dokuman/".$dosya_adi2);
                                       if(count($dizi_donen)==0)
                                       {
                                           $s=1;

                                       }

                                   }
                                   while($s==0);

                                   if(move_uploaded_file($_FILES["ekler"]["tmp_name"][$key],"calisma_formu_dokuman/".$dosya_adi2))
                                   {
                                       $dosyalar[]=$dosya_adi2;
                                       $calisma_formu_ek_kontrol=$db->listele("calisma_formu_ek","*","form_id=? AND ek=? AND durum=?",array($calisma_formu_kontrol2[0]["id"],$dosya_adi2,1));
                                       if(count($calisma_formu_ek_kontrol)==0)
                                       {
                                           $db->ekle("calisma_formu_ek","form_id,ek,durum","?,?,?",array($calisma_formu_kontrol2[0]["id"],$dosya_adi2,1));
                                       }


                                   }


                               }
                           }
                        }

                    }
                    echo "1";
                }

            }

        }
        else
        {
            echo "Çalışma Formu kayıtlıdır.";
        }

    }
    else
    {
        echo "Lütfen Tüm alanları doldurunuz";
    }
}

if(isset($_POST["denetim_turu"]) && $_POST["denetim_turu"]==2)
            {
                if(isset($_POST["surecler"]) && isset($_POST["olusturan"]) && isset($_POST["gozdengeciren"]) && isset($_POST["olusturma_tarihi"]) && isset($_POST["gozdengecirme_tarihi"])  && isset($_POST["baslangic_tarihi"]) && isset($_POST["bitis_tarihi"])
                    && isset($_POST["orneklem_hakkinda_bilgi"]) && isset($_POST["degerlendirme"]) && isset($_POST["kanit"]))
                {
                    $olusturma_tarihi=tarih_veritabaninagore($_POST["olusturma_tarihi"]);
                    $gozdengecirme_tarihi=tarih_veritabaninagore($_POST["gozdengecirme_tarihi"]);
                    $baslangic_tarihi=tarih_veritabaninagore($_POST["baslangic_tarihi"]);
                    $bitis_tarihi=tarih_veritabaninagore($_POST["bitis_tarihi"]);
                    $orneklem_hakkinda_bilgi=guvenlik($_POST["orneklem_hakkinda_bilgi"]);
                    $degerlendirme=guvenlik($_POST["degerlendirme"]);
                    $kanit=guvenlik($_POST["kanit"]);
                    $calisma_formu="";
                    if(isset($_POST["referans_calisma_formlari"]) && count($_POST["referans_calisma_formlari"])>0)
                    {
                        foreach($_POST["referans_calisma_formlari"] as $key=>$rcf)
                        {
                            if($key==0)
                            {
                                $calisma_formu=$rcf;
                            }
                            else
                            {
                                $calisma_formu.=" , ".$rcf;
                            }

                        }

                    }

                    $calisma_formu_form_no_kontrol=$db->listele("calisma_formu","form_no","durum=? ORDER BY form_no DESC",array(1));
                    if(count($calisma_formu_form_no_kontrol)==0)
                    {
                        $form_no=1;
                    }
                    else
                    {
                        $form_no=intval($calisma_formu_form_no_kontrol[0]["form_no"])+1;
                    }
                    $calisma_formu_kontrol=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=?",array(
                        $_POST["denetim_turu"],$_POST["denetim"],$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1
                    ));
                    if(count($calisma_formu_kontrol)==0)
                    {
                        $sonuc=$db->ekle("calisma_formu","form_turu,denetim_id,form_no,olusturan_denetci,olusturma_tarihi,gozden_geciren_denetci,gozden_gecirme_tarihi,baslangic_tarihi,bitis_tarihi,orneklem_secimi_hakkinda_bilgi,referans_calisma_formlari,kanitlar,degerlendirmeler,durum,kayit_bilgi","?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",
                            array( $_POST["denetim_turu"],$_POST["denetim"],$form_no,$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1,kayit_bilgi_getir($db)));
                        if($sonuc==1)
                        {
                            $calisma_formu_kontrol2=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND form_no=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=?",array(
                                $_POST["denetim_turu"],$_POST["denetim"],$form_no,$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1
                            ));
                            if(count($calisma_formu_kontrol2)>0)
                            {

                                    foreach($_POST["surecler"] as $surec_id)
                                    {
                                        $calisma_formu_surec_kontrol=$db->listele("calisma_formu_surec","*","form_id=? AND surec_id=? AND durum=?",array($calisma_formu_kontrol2[0]["id"],$surec_id,1));
                                        if(count($calisma_formu_surec_kontrol)==0)
                                        {
                                            $db->ekle("calisma_formu_surec","form_id,surec_id,durum","?,?,?",array($calisma_formu_kontrol2[0]["id"],$surec_id,1));
                                        }
                                    }


                                if(isset($_FILES))
                                {
                                    $mime_types=array("jpg"=>"image/jpeg","doc"=>"application/msword","docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                                        "xls"=>"application/vnd.ms-excel","xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","pdf"=>"application/pdf");
                                    $hatalar=array();
                                    $dosyalar=array();
                                    $dosya_adi="";
                                    foreach($_FILES["ekler"]["name"] as $key=>$ekbilgi)
                                    {
                                        if(!yasakli_kontrol($ekbilgi))
                                        {
                                            if(!in_array($_FILES["ekler"]["type"][$key],$mime_types))
                                            {
                                                $hatalar[]="Dosya tipiniz jpeg,pdf,MS Word, MS Excel olmalıdır";

                                            }
                                            else
                                            {
                                                $dosya_uzantisi=array_search($_FILES["ekler"]["type"][$key], $mime_types);
                                                if($_FILES["ekler"]["size"]>1024*1024*1)
                                                {
                                                    $hatalar[]="Dosya boyutu max 1MB olmalıdır.";
                                                }
                                                $s=0;
                                                do{
                                                    $dosya_adi2=md5($ekbilgi).md5(uniqid()).'.'.$dosya_uzantisi;
                                                    $dizi_donen=glob("calisma_formu_dokuman/".$dosya_adi2);
                                                    if(count($dizi_donen)==0)
                                                    {
                                                        $s=1;

                                                    }

                                                }
                                                while($s==0);

                                                if(move_uploaded_file($_FILES["ekler"]["tmp_name"][$key],"calisma_formu_dokuman/".$dosya_adi2))
                                                {
                                                    $dosyalar[]=$dosya_adi2;
                                                    $calisma_formu_ek_kontrol=$db->listele("calisma_formu_ek","*","form_id=? AND ek=? AND durum=?",array($calisma_formu_kontrol2[0]["id"],$dosya_adi2,1));
                                                    if(count($calisma_formu_ek_kontrol)==0)
                                                    {
                                                        $db->ekle("calisma_formu_ek","form_id,ek,durum","?,?,?",array($calisma_formu_kontrol2[0]["id"],$dosya_adi2,1));
                                                    }


                                                }


                                            }
                                        }

                                    }

                                }
                                echo "1";
                            }

                        }

                    }
                    else
                    {
                        echo "Çalışma Formu kayıtlıdır.";
                    }

                }
                else
                {
                    echo "Lütfen Tüm alanları doldurunuz";
                }
            }


            break;
        case 'calisma_formu_guncelle':

            if($_POST["denetim_turu"]==1)
            {
                if( isset($_POST["tedbirler"]) && isset($_POST["form_id"]) && isset($_POST["gruplar"]) && isset($_POST["olusturan"]) && isset($_POST["gozdengeciren"]) && isset($_POST["olusturma_tarihi"]) && isset($_POST["gozdengecirme_tarihi"])  && isset($_POST["baslangic_tarihi"]) && isset($_POST["bitis_tarihi"])
                    && isset($_POST["orneklem_hakkinda_bilgi"]) && isset($_POST["degerlendirme"]) && isset($_POST["kanit"]))
                {
                    $olusturma_tarihi=tarih_veritabaninagore($_POST["olusturma_tarihi"]);
                    $gozdengecirme_tarihi=tarih_veritabaninagore($_POST["gozdengecirme_tarihi"]);
                    $baslangic_tarihi=tarih_veritabaninagore($_POST["baslangic_tarihi"]);
                    $bitis_tarihi=tarih_veritabaninagore($_POST["bitis_tarihi"]);
                    $orneklem_hakkinda_bilgi=guvenlik($_POST["orneklem_hakkinda_bilgi"]);
                    $degerlendirme=guvenlik($_POST["degerlendirme"]);
                    $kanit=guvenlik($_POST["kanit"]);
                    $calisma_formu="";
                    if(isset($_POST["referans_calisma_formlari"]) && count($_POST["referans_calisma_formlari"])>0)
                    {
                        foreach($_POST["referans_calisma_formlari"] as $key=>$rcf)
                        {
                            if($key==0)
                            {
                                $calisma_formu=$rcf;
                            }
                            else
                            {
                                $calisma_formu.=" , ".$rcf;
                            }

                        }

                    }

                    $calisma_formu_kontrol=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=? AND id<>?",array(
                        $_POST["denetim_turu"], $_POST["denetim"],$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1,$_POST["form_id"]
                    ));
                    if(count($calisma_formu_kontrol)==0)
                    {
                        $sonuc=$db->guncelle("calisma_formu","olusturan_denetci=?,olusturma_tarihi=?,gozden_geciren_denetci=?,gozden_gecirme_tarihi=?,baslangic_tarihi=?,bitis_tarihi=?,orneklem_secimi_hakkinda_bilgi=?,referans_calisma_formlari=?,kanitlar=?,degerlendirmeler=?,deg_bilgi=?",
                            array( $_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,deg_bilgi_getir($db),$_POST["form_id"]),"id=?");
                        if($sonuc==1)
                        {
                            $grup_silme= $db->guncelle("calisma_formu_varlik_grubu","durum=?",array(0,$_POST["form_id"]),"form_id=?");
                            if($grup_silme)
                            {
                                foreach($_POST["gruplar"] as $grup_id)
                                {
                                    $calisma_formu_varlik_grubu_kontrol=$db->listele("calisma_formu_varlik_grubu","*","form_id=? AND varlik_grubu_id=?",array($_POST["form_id"],$grup_id));
                                    if(count($calisma_formu_varlik_grubu_kontrol)==0)
                                    {
                                        $db->ekle("calisma_formu_varlik_grubu","form_id,varlik_grubu_id,durum","?,?,?",array($_POST["form_id"],$grup_id,1));
                                    }
                                    else
                                    {
                                        $db->guncelle("calisma_formu_varlik_grubu","durum=?",array(1,$calisma_formu_varlik_grubu_kontrol[0]["id"]),"id=?");
                                    }
                                }
                            }
                            $tedbir_silme=$db->guncelle("calisma_formu_tedbir","durum=?",array(0,$_POST["form_id"]),"form_id=?");
                            foreach($_POST["tedbirler"] as $tedbir_id)
                            {
                                $calisma_formu_tedbir_kontrol=$db->listele("calisma_formu_tedbir","*","form_id=? AND tedbir_id=?",array($_POST["form_id"],$tedbir_id));
                                if(count($calisma_formu_tedbir_kontrol)==0)
                                {
                                    $db->ekle("calisma_formu_tedbir","form_id,tedbir_id,durum","?,?,?",array($_POST["form_id"],$tedbir_id,1));
                                }
                                else
                                {
                                    $db->guncelle("calisma_formu_tedbir","durum=?",array(1,$calisma_formu_tedbir_kontrol[0]["id"]),"id=?");
                                }
                            }

                            echo "1";


                        }

                    }
                    else
                    {
                        echo "Çalışma Formu kayıtlıdır.";
                    }

                }
                else
                {
                    echo "Tüm alanları doldurunuz";
                }

            }
            if($_POST["denetim_turu"]==2)
            {
                if( isset($_POST["form_id"]) && isset($_POST["surecler"]) && isset($_POST["olusturan"]) && isset($_POST["gozdengeciren"]) && isset($_POST["olusturma_tarihi"]) && isset($_POST["gozdengecirme_tarihi"])  && isset($_POST["baslangic_tarihi"]) && isset($_POST["bitis_tarihi"])
                    && isset($_POST["orneklem_hakkinda_bilgi"]) && isset($_POST["degerlendirme"]) && isset($_POST["kanit"]))
                {
                    $olusturma_tarihi=tarih_veritabaninagore($_POST["olusturma_tarihi"]);
                    $gozdengecirme_tarihi=tarih_veritabaninagore($_POST["gozdengecirme_tarihi"]);
                    $baslangic_tarihi=tarih_veritabaninagore($_POST["baslangic_tarihi"]);
                    $bitis_tarihi=tarih_veritabaninagore($_POST["bitis_tarihi"]);
                    $orneklem_hakkinda_bilgi=guvenlik($_POST["orneklem_hakkinda_bilgi"]);
                    $degerlendirme=guvenlik($_POST["degerlendirme"]);
                    $kanit=guvenlik($_POST["kanit"]);
                    $calisma_formu="";
                    if(isset($_POST["referans_calisma_formlari"]) && count($_POST["referans_calisma_formlari"])>0)
                    {
                        foreach($_POST["referans_calisma_formlari"] as $key=>$rcf)
                        {
                            if($key==0)
                            {
                                $calisma_formu=$rcf;
                            }
                            else
                            {
                                $calisma_formu.=" , ".$rcf;
                            }

                        }

                    }

                    $calisma_formu_kontrol=$db->listele("calisma_formu","*","form_turu=? AND denetim_id=? AND olusturan_denetci=? AND olusturma_tarihi=? AND gozden_geciren_denetci=? AND gozden_gecirme_tarihi=? AND baslangic_tarihi=? AND bitis_tarihi=?
              AND orneklem_secimi_hakkinda_bilgi=? AND referans_calisma_formlari=? AND kanitlar=? AND degerlendirmeler=? AND durum=? AND id<>?",array(
                        $_POST["denetim_turu"],$_POST["denetim"],$_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,1,$_POST["form_id"]
                    ));
                    if(count($calisma_formu_kontrol)==0)
                    {
                        $sonuc=$db->guncelle("calisma_formu","olusturan_denetci=?,olusturma_tarihi=?,gozden_geciren_denetci=?,gozden_gecirme_tarihi=?,baslangic_tarihi=?,bitis_tarihi=?,orneklem_secimi_hakkinda_bilgi=?,referans_calisma_formlari=?,kanitlar=?,degerlendirmeler=?,deg_bilgi=?",
                            array( $_POST["olusturan"],$olusturma_tarihi,$_POST["gozdengeciren"],$gozdengecirme_tarihi,$baslangic_tarihi,$bitis_tarihi,$orneklem_hakkinda_bilgi,$calisma_formu,$kanit,$degerlendirme,deg_bilgi_getir($db),$_POST["form_id"]),"id=?");
                        if($sonuc==1)
                        {
                            $surec_silme=$db->guncelle("calisma_formu_surec","durum=?",array(0,$_POST["form_id"]),"form_id=?");
                            if(isset($_POST["surecler"]))
                            {


                                foreach($_POST["surecler"] as $surec_id)
                                {
                                    $calisma_formu_surec_kontrol=$db->listele("calisma_formu_surec","*","form_id=? AND surec_id=?",array($_POST["form_id"],$surec_id));
                                    if(count($calisma_formu_surec_kontrol)==0)
                                    {
                                        $db->ekle("calisma_formu_surec","form_id,surec_id,durum","?,?,?",array($_POST["form_id"],$surec_id,1));
                                    }
                                    else
                                    {
                                        $db->guncelle("calisma_formu_surec","durum=?",array(1,$calisma_formu_surec_kontrol[0]["id"]),"id=?");
                                    }
                                }



                            }


                            echo "1";


                        }

                    }
                    else
                    {
                        echo "Çalışma Formu kayıtlıdır.";
                    }

                }
                else
                {
                    echo "Tüm alanları doldurunuz";
                }

            }

            break;
        case 'ekcikar':
            $db->guncelle("calisma_formu_ek","durum=?",array(0,$_POST["id"]),"id=?");
           echo 1;
            break;
        case 'ekekle':
            $form_id=coz($_POST["form_id"]);
            if(isset($_FILES))
            {
                $mime_types=array("jpg"=>"image/jpeg","doc"=>"application/msword","docx"=>"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                    "xls"=>"application/vnd.ms-excel","xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","pdf"=>"application/pdf");
                $hatalar=array();
                $dosyalar=array();
                $dosya_adi="";
                $hata_metin="";
                foreach($_FILES["ekler"]["name"] as $key=>$ekbilgi)
                {
                    if(!yasakli_kontrol($ekbilgi))
                    {
                        if(in_array($_FILES["ekler"]["type"][$key],$mime_types) && ($_FILES["ekler"]["size"][$key]<=(1024*1024*10)))
                        {
                            $dosya_uzantisi=array_search($_FILES["ekler"]["type"][$key], $mime_types);

                            $s=0;
                            do{
                                $dosya_adi2=md5($ekbilgi).md5(uniqid()).'.'.$dosya_uzantisi;
                                $dizi_donen=glob("calisma_formu_dokuman/".$dosya_adi2);
                                if(count($dizi_donen)==0)
                                {
                                    $s=1;

                                }

                            }
                            while($s==0);

                            if(move_uploaded_file($_FILES["ekler"]["tmp_name"][$key],"calisma_formu_dokuman/".$dosya_adi2))
                            {
                                $dosyalar[]=$_FILES["ekler"]["name"][$key];
                                $calisma_formu_ek_kontrol=$db->listele("calisma_formu_ek","*","form_id=? AND ek=? AND durum=?",array($form_id,$dosya_adi2,1));
                                if(count($calisma_formu_ek_kontrol)==0)
                                {
                                    $db->ekle("calisma_formu_ek","form_id,ek,durum","?,?,?",array($form_id,$dosya_adi2,1));
                                }


                            }
                        }
                        else
                        {
                            if(!in_array($_FILES["ekler"]["type"][$key],$mime_types))
                            {
                                $hatalar[]=$_FILES["ekler"]["name"][$key]." Dosya tipiniz jpeg,pdf,MS Word, MS Excel olmalıdır";

                            }
                            if($_FILES["ekler"]["size"][$key]>(1024*1024*10))
                            {
                                $hatalar[]=$_FILES["ekler"]["name"][$key]." Dosyanızın boyutu max 1MB olmalıdır.";
                            }
                        }
                    }
                }
                if(count($hatalar)>0)
                {
                    foreach ($hatalar as $hata)
                    {
                        $hata_metin.="<p style='color:red;'>".$hata."</p>";

                    }
                }
                if(count($dosyalar)>0)
                {
                    foreach ($dosyalar as $dosya) {
                        $hata_metin .= "<p>" . $dosya . " dosyanız başarıyla eklendi</p>";
                    }

                }
                echo $hata_metin;




            }

            break;
            case 'rehber_uygulama_denetim_raporu':
                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $denetim_id=$_POST["denetim_id"];
                $dentim_bilgi=$db->listele("denetim","*","id=?",array($denetim_id));
    
                $dentim_denetci_bilgi=$db->listele("denetim_denetci","*","denetim_id=? AND durum=?",array($denetim_id,1));
    
                $denetim_personel_bilgi_bilgi=$db->listele("denetim_personel_bilgi","*","denetim_id=? AND durum=?",array($denetim_id,1));
                if(count($denetim_personel_bilgi_bilgi)>=count($dentim_denetci_bilgi))
                {
                    $max=count($denetim_personel_bilgi_bilgi);
                }
                else
                    {
                        $max=count($dentim_denetci_bilgi);
                    }
                if($max<4)
                {
                    $max=4;
                }
    
    
               $denetimsss= $db->listele("denetim","*","durum=? ORDER BY id ASC",array(1));
                $rhbr_no=1;
                foreach($denetimsss as $ds)
                {
                    if($ds["id"]==$dentim_bilgi[0]["id"])
                    {
                       break;
                    }
                    $rhbr_no++;
                }
                $html="<h5>EK – E: REHBER UYGULAMA SÜRECİ ETKİNLİK DURUMU</h5><p>Denetim yöntemleri alanında yer alan “Diğer” denetçinin aşağıdaki tabloda yer verilen denetim yöntemleri dışında kullandığı denetim yöntemini ifade
    etmektedir.</p>";
                $html.='<table>';
                $html.='<tr>';
                $html.='<td>Kurum Adı:</td>';
                $html.='<td colspan="'.$max.'">'.$dentim_bilgi[0]["kurum_adi"].'</td>';
                $html.='</tr>';
                $html.='<tr>';
                $html.='<td>Rehber Sürümü:</td>';
                $html.='<td>'.$rhbr_no.'</td>';
                $html.='<td>Tarih:</td>';
                $html.='<td colspan="'.($max-2).'">'.tarih_cevir($dentim_bilgi[0]["denetim_tarihi"]).'</td>';
                $html.='</tr>';
                $html.='<tr class="gri_arkaplan">';
                $html.='<td colspan="'.($max+1).'" class="ortala"><h4>Denetçi / Uzman Bilgisi </h4></td>';
                $html.='</tr>';
                $html.='<tr>';
                for($i=0;$i<($max+1);$i++)
                {
                        if($i==0)
                    {
                        $html.='<td></td>';
                    }
                        else
                        {
                            $html.='<td>'.$i.'</td>';
                        }
    
                }
                $html.='</tr>';
    
                $html.='<tr>';
                $t=0;
                $html.='<td class="ortala_kalin">Denetim Rolü</td>';
                foreach ($dentim_denetci_bilgi as $ddb)
                {
                    $rol=$db->listele("denetim_rolu","*","id=?",array($ddb["denetim_rolu"]));
                    $html.='<td>'.$rol[0]["rol"].'</td>';
                    $t++;
                }
                if($t<$max)
                {
                    for($i=$t;$i<$max;$i++)
                    {
                        $html.='<td></td>';
                    }
                }
    
                $html.='</tr>';
    $u=0;
                $html.='<tr>';
                $html.='<td class="ortala_kalin">Ad - Soyad</td>';
                foreach ($dentim_denetci_bilgi as $ddb)
                {
                    $denetci=$db->listele("denetci_bilgi","*","id=?",array($ddb["denetci_id"]));
                    $html.='<td>'.$denetci[0]["isim"].' '.$denetci[0]["soyisim"].'</td>';
                    $u++;
                }
                if($u<$max)
                {
                    for($i=$u;$i<$max;$i++)
                    {
                        $html.='<td></td>';
                    }
                }
    
                $html.='</tr>';
    
    
                $html.='<tr class="gri_arkaplan">';
                $html.='<td colspan="'.($max+1).'" class="ortala"><h4>Bilgi Alınan Kurum Personeli</h4></td>';
                $html.='</tr>';
    
                $html.='<tr>';
                for($i=0;$i<($max+1);$i++)
                {
                    if($i==0)
                    {
                        $html.='<td></td>';
                    }
                    else
                    {
                        $html.='<td>'.$i.'</td>';
                    }
    
                }
    
                $html.='</tr>';
    
    
                $html.='<tr>';
                $html.='<td class="ortala_kalin">Ünvan</td>';
                $v=0;
                foreach ($denetim_personel_bilgi_bilgi as $ddb)
                {
                    $pesonel=$db->listele("bilgi_alinan_personel","*","id=?",array($ddb["personel_id"]));
                    $html.='<td>'.$pesonel[0]["unvan"].'</td>';
                    $v++;
                }
                if($v<$max)
                {
                    for($i=$v;$i<$max;$i++)
                    {
                        $html.='<td></td>';
                    }
                }
    
                $html.='</tr>';
                $html.='<tr>';
                $y=0;
                $html.='<td class="ortala_kalin">Ad - Soyad</td>';
                foreach ($denetim_personel_bilgi_bilgi as $ddb)
                {
                    $pesonel=$db->listele("bilgi_alinan_personel","*","id=?",array($ddb["personel_id"]));
                    $html.='<td>'.$pesonel[0]["isim"].' '.$pesonel[0]["soyisim"].'</td>';
                    $y++;
                }
                if($y<$max)
                {
                    for($i=$y;$i<$max;$i++)
                    {
                        $html.='<td></td>';
                    }
                }
    
    
                $html.='</tr>';
    
    
    $denetim_uygulama_sureci=$db->listele("denetim_uygulama_sureci","*","denetim_id=? AND durum=?",array($denetim_id,1));
                $html.='</table>';
                $html.='<br><table>';
                $html.='<tr class="gri_arkaplan">';
                $html.='<th>Soru No</th>';
                $html.='<th>Denetim Sorusu</th>';
                $html.='<th>Denetim Yöntem(ler)i</th>';
                $html.='<th>Çalışma Formu No</th>';
                $html.='<th>Etkinlik Durumu</th>';
                $html.='</tr>';
                foreach($denetim_uygulama_sureci as $ky=>$dus)
                {
                    $calisma_formlari_parcali=explode("+",$dus["calisma_formlari"]);
                    $form_birlesik="";
                    foreach($calisma_formlari_parcali as $cfp)
                    {
                        if(!empty($cfp))
                        {
                            $calisma_formu_bilgi=$db->listele("calisma_formu","*","id=?",array($cfp));
                            $form_birlesik.="<div>".$calisma_formu_bilgi[0]["form_no"]."</div>";
                        }
    
                    }
                    $uygulama_sureci_sorulari=$db->listele("uygulama_sureci_sorulari","*","id=?",array($dus["soru_id"]));
                    $html.='<tr>';
                    $html.='<td>'.($ky+1).'</td>';
                    $html.='<td>'.$uygulama_sureci_sorulari[0]["soru"].'</td>';
                    $html.='<td>'.$dus["denetim_yontemleri"].'</td>';
                    $html.='<td>'.$form_birlesik.'</td>';
                    $html.='<td>'.$dus["etkinlik_durumu"].'</td>';
                    $html.='</tr>';
                }
                $html.='</table>';
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-E-rehber_uygulama_sureci_denetim.pdf");
                echo "dokumanlar/EK-E-rehber_uygulama_sureci_denetim.pdf";
                break;
                case 'tedbir_etkinlik_durumu_raporu':
                    try {
                        require_once 'vendor2/autoload.php';
                        $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
        
                    } catch (Exception $e) {
                        echo $e->getMessage();
                    }
                    $denetim_id=$_POST["denetim_id"];
                    $dentim_bilgi=$db->listele("denetim","*","id=?",array($denetim_id));
        
                    $dentim_denetci_bilgi=$db->listele("denetim_denetci","*","denetim_id=? AND durum=?",array($denetim_id,1));
        
                    $denetim_personel_bilgi_bilgi=$db->listele("denetim_personel_bilgi","*","denetim_id=? AND durum=?",array($denetim_id,1));
                    if(count($denetim_personel_bilgi_bilgi)>=count($dentim_denetci_bilgi))
                    {
                        $max=count($denetim_personel_bilgi_bilgi);
                    }
                    else
                    {
                        $max=count($dentim_denetci_bilgi);
                    }
                    if($max<4)
                    {
                        $max=4;
                    }
        
        
                    $denetimsss= $db->listele("denetim","*","durum=? ORDER BY id ASC",array(1));
                    $rhbr_no=1;
                    foreach($denetimsss as $ds)
                    {
                        if($ds["id"]==$dentim_bilgi[0]["id"])
                        {
                            break;
                        }
                        $rhbr_no++;
                    }
                    $html="<h5>EK – F: TEDBİR ETKİNLİK DURUMU</h5><p>Denetim yöntemleri alanında yer alan “Diğer” denetçinin aşağıdaki tabloda yer verilen denetim yöntemleri dışında kullandığı denetim yöntemini ifade
        etmektedir.</p>";
                    $html.='<table>';
                    $html.='<tr>';
                    $html.='<td><b>Kurum Adı:</b></td>';
                    $html.='<td colspan="'.$max.'">'.$dentim_bilgi[0]["kurum_adi"].'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>Rehber Sürümü:</b></td>';
                    $html.='<td>'.$rhbr_no.'</td>';
                    $html.='<td><b>Tarih:</b></td>';
                    $html.='<td colspan="'.($max-2).'">'.tarih_cevir($dentim_bilgi[0]["denetim_tarihi"]).'</td>';
                    $html.='</tr>';
                    $html.='<tr class="gri_arkaplan">';
                    $html.='<td colspan="'.($max+1).'" class="ortala"><h4>Denetçi / Uzman Bilgisi </h4></td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    for($i=0;$i<($max+1);$i++)
                    {
                        if($i==0)
                        {
                            $html.='<td></td>';
                        }
                        else
                        {
                            $html.='<td>'.$i.'</td>';
                        }
        
                    }
                    $html.='</tr>';
        
                    $html.='<tr>';
                    $t=0;
                    $html.='<td class="ortala_kalin">Denetim Rolü</td>';
                    foreach ($dentim_denetci_bilgi as $ddb)
                    {
                        $rol=$db->listele("denetim_rolu","*","id=?",array($ddb["denetim_rolu"]));
                        $html.='<td>'.$rol[0]["rol"].'</td>';
                        $t++;
                    }
                    if($t<$max)
                    {
                        for($i=$t;$i<$max;$i++)
                        {
                            $html.='<td></td>';
                        }
                    }
        
                    $html.='</tr>';
                    $u=0;
                    $html.='<tr>';
                    $html.='<td class="ortala_kalin">Ad - Soyad</td>';
                    foreach ($dentim_denetci_bilgi as $ddb)
                    {
                        $denetci=$db->listele("denetci_bilgi","*","id=?",array($ddb["denetci_id"]));
                        $html.='<td>'.$denetci[0]["isim"].' '.$denetci[0]["soyisim"].'</td>';
                        $u++;
                    }
                    if($u<$max)
                    {
                        for($i=$u;$i<$max;$i++)
                        {
                            $html.='<td></td>';
                        }
                    }
        
                    $html.='</tr>';
        
        
                    $html.='<tr class="gri_arkaplan">';
                    $html.='<td colspan="'.($max+1).'" class="ortala"><h4>Bilgi Alınan Kurum Personeli</h4></td>';
                    $html.='</tr>';
        
                    $html.='<tr>';
                    for($i=0;$i<($max+1);$i++)
                    {
                        if($i==0)
                        {
                            $html.='<td></td>';
                        }
                        else
                        {
                            $html.='<td>'.$i.'</td>';
                        }
        
                    }
        
                    $html.='</tr>';
        
        
                    $html.='<tr>';
                    $html.='<td class="ortala_kalin">Ünvan</td>';
                    $v=0;
                    foreach ($denetim_personel_bilgi_bilgi as $ddb)
                    {
                        $pesonel=$db->listele("bilgi_alinan_personel","*","id=?",array($ddb["personel_id"]));
                        $html.='<td>'.$pesonel[0]["unvan"].'</td>';
                        $v++;
                    }
                    if($v<$max)
                    {
                        for($i=$v;$i<$max;$i++)
                        {
                            $html.='<td></td>';
                        }
                    }
        
                    $html.='</tr>';
                    $html.='<tr>';
                    $y=0;
                    $html.='<td class="ortala_kalin">Ad - Soyad</td>';
                    foreach ($denetim_personel_bilgi_bilgi as $ddb)
                    {
                        $pesonel=$db->listele("bilgi_alinan_personel","*","id=?",array($ddb["personel_id"]));
                        $html.='<td>'.$pesonel[0]["isim"].' '.$pesonel[0]["soyisim"].'</td>';
                        $y++;
                    }
                    if($y<$max)
                    {
                        for($i=$y;$i<$max;$i++)
                        {
                            $html.='<td></td>';
                        }
                    }
        
        
                    $html.='</tr>';
        
        
                    $tedbir_etkinlik_durumu=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=?",array($denetim_id,1));
                    $html.='</table>';
                    $html.='<br><table>';
                    $html.='<tr class="gri_arkaplan">';
                    $html.='<th>Varlık Grubu Ana Başlığı No</th>';
                    $html.='<th>Varlık Grubu No</th>';
                    $html.='<th>Tedbir No</th>';
                    $html.='<th>Tedbirin Uygulanma Durumu</th>';
                    $html.='<th>Telafi Edici Kontrol No</th>';
                    $html.='<th>Tedbirin Etkinlik Durumu</th>';
                    $html.='<th>Denetim Yöntem(ler)i</th>';
                    $html.='<th>Çalışma Formu No</th>';
                    $html.='</tr>';
                    foreach($tedbir_etkinlik_durumu as $ky=>$ted)
                    {
                        $form_birlesik=$ted["calisma_formu_no"];
        
                        $denetim_yontemleri_birlesik="";
                        if(!empty($ted["denetim_yontemleri"]))
                        {
                            $denetim_yontemleri_parcali=explode("+",$ted["denetim_yontemleri"]);
        
                            foreach($denetim_yontemleri_parcali as $dyp)
                            {
                                if(!empty($dyp))
                                {
                                    $denetim_yontemleri_birlesik.=";".$dyp;
                                }
        
                            }
                        }
                        if(!empty($denetim_yontemleri_birlesik))
                        {
                            $denetim_yontemleri_birlesik2=substr($denetim_yontemleri_birlesik,1,strlen($denetim_yontemleri_birlesik));
                        }
        
                        $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
                        $dizi_etkinlik_durumu=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
        
                        $tedbirin_uygulanma_durumu=dizide_arama($ted["tedbirin_uygulanma_durumu"],$dizi_uygulanma);
                        $etkinlik_durumu=dizide_arama($ted["tedbirin_etkinlik_durumu"],$dizi_etkinlik_durumu);
        
                        $ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($ted["ana_grup_id"]));
                        $grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($ted["varlik_grup_id"]));
                        $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array($ted["tedbir_id"]));
                        $html.='<tr>';
                        $html.='<td>'.$ana_grup_bilgi[0]["baslik_no"].' '.$ana_grup_bilgi[0]["adi"].'</td>';
                        $html.='<td>'.$grup_bilgi[0]["grup_no"].' '.$grup_bilgi[0]["grup_adi"].'</td>';
                        $html.='<td>'.$tedbirler_bilgi[0]["tedbir_no"].' '.$tedbirler_bilgi[0]["tedbir_adi"].'</td>';
                        $html.='<td>'.$ted["tedbirin_uygulanma_durumu"].'</td>';
                        $html.='<td>'.$ted["telafi_edici_kontrol_no"].'</td>';
                        $html.='<td>'.$ted["tedbirin_etkinlik_durumu"].'</td>';
                        $html.='<td>'.$denetim_yontemleri_birlesik2.'</td>';
                        $html.='<td>'.$form_birlesik.'</td>';
                        $html.='</tr>';
                    }
                    $html.='</table>';
        
                    $mpdf->use_kwt = true;
                    $mpdf->shrink_tables_to_fit = 1;
                    $mpdf->setFooter('{PAGENO}');
                    $mpdf->WriteHTML($html);
                    $mpdf->Output("dokumanlar/EK-F-tedbir_etkinlik_durumu_raporu2.pdf");
                    echo "dokumanlar/EK-F-tedbir_etkinlik_durumu_raporu2.pdf";
                    break;
                case 'tedbir_etkinlik_durumu_raporu2':
        
        
                    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
                    $activeWorksheet = $spreadsheet->getActiveSheet();
                    $activeWorksheet->mergeCells('A1:H1');
                    $activeWorksheet->setCellValue('A1','TEDBİR ETKİNLİK DURUMU');
                    $styleArray2 = [
                        'font' => [
                            'bold' => true,
                        ],
                        'borders' => [
                            'allBorders'=>[
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => '00000000'],
                            ]
                        ],
                        'alignment' => [
                            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                            'wrapText' => true
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => [
                                'argb' => 'FF808080',
                            ]
                        ],
                    ];
                    $spreadsheet->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray2);
                    $activeWorksheet->getRowDimension('1')->setRowHeight(38.25);
                    $activeWorksheet->getRowDimension('2')->setRowHeight(166.5);
                    $activeWorksheet->setCellValue('A2','Varlık Grubu Ana Başlığı No');
                    $activeWorksheet->setCellValue('B2','Varlık Grubu No');
                    $activeWorksheet->setCellValue('C2','Tedbir No');
                    $activeWorksheet->setCellValue('D2',"Tedbir Uygulanma Durumu \n (Uygulandı, Kısmen  \n Uygulandı, Çoğunlukla \n Uygulandı, Telafi Edici Kontrol \n Uygulandı, \n Uygulanmadı, Uygulanabilir Değil)");
                    $activeWorksheet->setCellValue('E2',"Telafi Edici Kontrol No (Varsa) \n (Bu alan 25 karakter ile sınırlandırılmalıdır.)");
                    $activeWorksheet->setCellValue('F2',"Tedbir Etkinlik Durumu \n (Etkin, Kısmen Etkin, Etkin Değil)");
                    $activeWorksheet->setCellValue('G2',"Denetim Yöntemleri  \n ((Mülakat, Gözden Geçirme, \n Güvenlik Denetimi, Sızma \n Testi, Kaynak Kod Analizi, \n Diğer) \n (Birden fazla denetim yönteminin \n uygulanması durumunda, bilgi \n girişleri boşluk olmaksızın noktalı \n virgül ile ayrılmalıdır.)");
                    $activeWorksheet->setCellValue('H2',"Çalışma Formu No \n (Bu alan 25 karakter ile \n sınırlandırılmalıdır.)");
        
                    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(21.14);
                    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(24.43);
                    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(34.71);
                    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(26.14);
                    $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(28.43);
                    $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(29.71);
                    $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(25);
                    $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(28.29);
                    $styleArray = [
                        'font' => [
                            'bold' => true,
                        ],
                        'borders' => [
                            'allBorders'=>[
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => '00000000'],
                            ]
                        ],
                        'alignment' => [
                            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                            'wrapText' => true
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => [
                                'argb' => 'FFD9D9D9',
                            ]
                        ],
                    ];
        
                    $spreadsheet->getActiveSheet()->getStyle('A2:H2')->applyFromArray($styleArray);
        
        
        
                    $denetim_id=$_POST["denetim_id"];
        
                    $tedbir_etkinlik_durumu=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=?",array($denetim_id,1));
        $row=3;
                    foreach($tedbir_etkinlik_durumu as $ky=>$ted)
                    {
                        $form_birlesik="";
                        if(!empty($ted["calisma_formu_no"]))
                        {
                            $form_birlesik=substr($ted["calisma_formu_no"], 0, 25);
                        }
                        $sira2=0;
                        $denetim_yontemleri_birlesik="";
                        if(!empty($ted["denetim_yontemleri"]))
                        {
                            $denetim_yontemleri_parcali=explode("+",$ted["denetim_yontemleri"]);
        
                            foreach($denetim_yontemleri_parcali as $dyp)
                            {
                                if(!empty($dyp))
                                {
                                    if( $sira2==0)
                                    {
                                        $denetim_yontemleri_birlesik=$dyp;
                                    }
                                    else
                                    {
                                        $denetim_yontemleri_birlesik.=';'.$dyp;
                                    }
                                    $sira2++;
        
                                }
        
                            }
                        }
                        $telafi_edici_k='';
        if(!empty($ted["telafi_edici_kontrol_no"]))
        {
            $telafi_edici_k=substr($ted["telafi_edici_kontrol_no"], 0, 25);
        }
        
        
                        $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
                        $dizi_etkinlik_durumu=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
        
                        $tedbirin_uygulanma_durumu=dizide_arama($ted["tedbirin_uygulanma_durumu"],$dizi_uygulanma);
                        $etkinlik_durumu=dizide_arama($ted["tedbirin_etkinlik_durumu"],$dizi_etkinlik_durumu);
        
                        $ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($ted["ana_grup_id"]));
                        $grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($ted["varlik_grup_id"]));
                        $tedbirler_bilgi=$db->listele("tedbirler","*","id=?",array($ted["tedbir_id"]));
        
                        $activeWorksheet->setCellValue('A'.$row,$ana_grup_bilgi[0]["adi"]);
                        $activeWorksheet->setCellValue('B'.$row,$grup_bilgi[0]["grup_adi"]);
                        $activeWorksheet->setCellValue('C'.$row,$tedbirler_bilgi[0]["tedbir_no"]);
                        $activeWorksheet->setCellValue('D'.$row,$ted["tedbirin_uygulanma_durumu"]);
                        $activeWorksheet->setCellValue('E'.$row,$telafi_edici_k);
                        $activeWorksheet->setCellValue('F'.$row,$ted["tedbirin_etkinlik_durumu"]);
                        $activeWorksheet->setCellValue('G'.$row,$denetim_yontemleri_birlesik);
                        $activeWorksheet->setCellValue('H'.$row,$form_birlesik);
        
                        $styleArray3 = [
                            'borders' => [
                                'allBorders'=>[
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['argb' => '00000000'],
                                ]
                            ],
                            'alignment' => [
                                'wrapText' => true
                            ]
                        ];
        
                        $spreadsheet->getActiveSheet()->getStyle('A'.$row.':H'.$row)->applyFromArray($styleArray3);
        
                        $row++;
                    }
        
                    $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                    $writer->save('dokumanlar/EK-F-tedbir_etkinlik_durumu_tablosu.xlsx');
                    echo 'dokumanlar/EK-F-tedbir_etkinlik_durumu_tablosu.xlsx';
        
                    break;
        case 'tedbir_etkinlik_durumu_kaydet':
            if(isset($_POST["denetim_id"]) && isset($_POST["denetim_yontemleri"]))
            {

                $birlesik="";
                $kayit_id=kayit_bilgi_getir($db);
                foreach($_POST["ana_grup_id"] as $key=>$ana_grup_id)
                {
                    $denetim_yontemi_birlesik="";
                    if(isset($_POST["denetim_yontemleri"][$key]))
                    {
                        foreach($_POST["denetim_yontemleri"][$key] as $s=>$dentim_yontemi)
                        {
                            if($s==0)
                            {
                                $denetim_yontemi_birlesik=$dentim_yontemi;
                            }
                            else
                            {
                                $denetim_yontemi_birlesik.=";".$dentim_yontemi;
                            }

                        }
                    }

                    $calisma_formu_birlesik="";
                    if(isset($_POST["calisma_formlari"][$key]))
                    {
                        foreach($_POST["calisma_formlari"][$key] as $s=>$calisma_formu)
                        {
                            if($s==0)
                            {
                                $calisma_formu_birlesik=$calisma_formu;
                            }
                            else
                            {
                                $calisma_formu_birlesik.=",".$calisma_formu;
                            }

                        }
                    }

                    $tedbir_etkinlik_durumu_kontrol=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbir_id=? AND durum=?",array($_POST["denetim_id"],$ana_grup_id,$_POST["grup_id"][$key],$_POST["tedbir_id"][$key],1));
                    if(count($tedbir_etkinlik_durumu_kontrol)==0)
                    {
                        $db->ekle("tedbir_etkinlik_durumu","denetim_id,ana_grup_id,varlik_grup_id,tedbir_id,tedbirin_uygulanma_durumu,telafi_edici_kontrol_no,tedbirin_etkinlik_durumu,denetim_yontemleri,calisma_formu_no,kayit_bilgi,durum",
                            "?,?,?,?,?,?,?,?,?,?,?",array($_POST["denetim_id"],$ana_grup_id,$_POST["grup_id"][$key],$_POST["tedbir_id"][$key],$_POST["uygulanma_durumu"][$key],$_POST["telafi_edici_kontrol_no"][$key],$_POST["etkinlik_durumu"][$key],$denetim_yontemi_birlesik,$calisma_formu_birlesik,$kayit_id,1));
                    }
                    else
                    {
                        $db->guncelle("tedbir_etkinlik_durumu","tedbirin_uygulanma_durumu=?,telafi_edici_kontrol_no=?,tedbirin_etkinlik_durumu=?,denetim_yontemleri=?,calisma_formu_no=?,deg_bilgi=?",array($_POST["uygulanma_durumu"][$key],$_POST["telafi_edici_kontrol_no"][$key],$_POST["etkinlik_durumu"][$key],$denetim_yontemi_birlesik,$calisma_formu_birlesik,$kayit_id,$tedbir_etkinlik_durumu_kontrol[0]["id"]),"id=?");
                    }

                }

                echo "1";



            }
            else
            {
                echo "Denetim yöntemleri zorunlu alandır.";
            }


            break;
        case 'bulgu_kaydet':
            if(isset($_POST["denetim_id"]))
            {
                $kayit_id=kayit_bilgi_getir($db);
                $birlesik="";
                $kayit_id=kayit_bilgi_getir($db);


                $denetim_bilgi=$db->listele("denetim","*","id=?",array($_POST["denetim_id"]));
                $denetim_tarihi_parcali=explode("-",$denetim_bilgi[0]["denetim_tarihi"]);

                 $baslangic=strtotime($denetim_tarihi_parcali[0]."-01-01");
                 $bitis=strtotime($denetim_tarihi_parcali[0]."-12-31");

                $denetim_yili=$denetim_tarihi_parcali[0];
                $denetimler=$db->listele("denetim","*","durum=? ORDER BY id ASC",array(1));

                $denetimler_dizi=array();
                if(count($denetimler)>0)
                {
                    foreach($denetimler as $dab)
                    {
                        $dntm_tarihi=strtotime($dab["denetim_tarihi"]);
                        if($dntm_tarihi>=$baslangic && $dntm_tarihi<=$bitis)
                        {
                            $denetimler_dizi[]=array($dab["id"]=>$dntm_tarihi);
                        }
                    }
                }
                sort($denetimler_dizi,1);
                $denetim_donemi=1;
                foreach($denetimler_dizi as $sira=>$dd)
                {
                        foreach($dd as $dd_key=>$dd2)
                    {
                        if($dd_key==$_POST["denetim_id"])
                        {
                            $denetim_donemi=($sira+1);
                        }
                    }

                }

                 foreach($_POST["bulgular"] as $key=>$bulgu)
                 {
                     $kritiklik_seviyesi=$_POST["kritiklik_seviyesi"][$key];
                     $bulgu_kritiklik_seviyeleri=$db->listele("bulgu_kritiklik_seviyeleri","*","id=?",array($_POST["kritiklik_seviyesi"][$key]));
                     $sorgu=$db->prepare("SELECT tedbir_ana_baslik.bulgu_kisaltmasi FROM tedbir_ana_baslik WHERE id=(SELECT tedbir_baslik.ana_baslik_id FROM tedbir_baslik WHERE tedbir_baslik.id= (SELECT tedbirler.tedbir_baslik_id FROM tedbirler WHERE tedbirler.id=?))");
                     $sorgu->execute(array($_POST["tedbir_id"][$key]));
                     $tedbir_ana_baslik_bilgi=$sorgu->fetch(PDO::FETCH_ASSOC);
                     $denetim_unsuru=$tedbir_ana_baslik_bilgi["bulgu_kisaltmasi"];


                     $birlesik.= $denetim_yili.".".$denetim_donemi.".".($key+1).".".$denetim_unsuru.".".$bulgu_kritiklik_seviyeleri[0]["kisaltma"]."<br>";

                     $bulgu_bilgileri_kontrol=$db->listele("bulgu_bilgileri","*","denetim_id=? AND bulgu=? AND denetim_unsuru=? AND denetim_yili=? AND denetim_donemi=? AND sira_no=? AND durum=?",
                         array($_POST["denetim_id"],$_POST["bulgular"][$key],$denetim_unsuru,$denetim_yili,$denetim_donemi,($key+1),1));
                     if(count($bulgu_bilgileri_kontrol)==0)
                      {
                          $db->ekle("bulgu_bilgileri","denetim_id,bulgu,bulgu_seviyesi,denetim_unsuru,denetim_yili,denetim_donemi,sira_no,kayit_bilgi,durum",
                              "?,?,?,?,?,?,?,?,?",array($_POST["denetim_id"],$_POST["bulgular"][$key],$_POST["kritiklik_seviyesi"][$key],$denetim_unsuru,$denetim_yili,$denetim_donemi,($key+1),$kayit_id,1));
                      }
                      else
                      {
                          $db->guncelle("bulgu_bilgileri","bulgu_seviyesi=?",array($_POST["kritiklik_seviyesi"][$key],$bulgu_bilgileri_kontrol[0]["id"]),"id=?");
                      }

                 }

                 echo "1";



            }
            else
            {
                echo "Denetim yöntemleri zorunlu alandır.";
            }


            break;
            case'bulgu_tablosu':

                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $denetim_id=$_POST["denetim_id"];
                $denetim_bilgi=$db->listele("denetim","*","id=?",array($denetim_id));
                $denetim_tarihi_parcali=explode("-",$denetim_bilgi[0]["denetim_tarihi"]);
    
                $baslangic=strtotime($denetim_tarihi_parcali[0]."-01-01");
                $bitis=strtotime($denetim_tarihi_parcali[0]."-12-31");
    
                $denetim_yili=$denetim_tarihi_parcali[0];
                $denetimler=$db->listele("denetim","*","durum=? ORDER BY id ASC",array(1));
    
                $denetimler_dizi=array();
                if(count($denetimler)>0)
                {
                    foreach($denetimler as $dab)
                    {
                        $dntm_tarihi=strtotime($dab["denetim_tarihi"]);
                        if($dntm_tarihi>=$baslangic && $dntm_tarihi<=$bitis)
                        {
                            $denetimler_dizi[]=array($dab["id"]=>$dntm_tarihi);
                        }
                    }
                }
                sort($denetimler_dizi,1);
                $denetim_donemi=1;
                foreach($denetimler_dizi as $sira=>$dd)
                {
                    foreach($dd as $dd_key=>$dd2)
                    {
                        if($dd_key==$denetim_id)
                        {
                            $denetim_donemi=($sira+1);
                        }
                    }
    
                }
                $html="";
                $denetim_cevap_bilgi=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($denetim_id,1));
                if(count($denetim_cevap_bilgi)>0)
                {
                    $html.="<h5>EK – G: BULGU TABLOSU</h5>";
                    $html.="<table>";
                    $html.='<tr class="gri_arkaplan">';
                    $html.='<td>Sıra No</td><td>Bulgu Kodu</td><td>İlgili Olduğu Tedbir Maddeleri</td>';
    $sira=1;
                    foreach ($denetim_cevap_bilgi as $dcb)
                    {
                        if(!empty($dcb["bulgu"]))
                        {
                            $sorgu=$db->prepare("SELECT tedbir_ana_baslik.bulgu_kisaltmasi FROM tedbir_ana_baslik WHERE id=(SELECT tedbir_baslik.ana_baslik_id FROM tedbir_baslik WHERE tedbir_baslik.id= (SELECT tedbirler.tedbir_baslik_id FROM tedbirler WHERE tedbirler.id=?))");
                            $sorgu->execute(array($dcb["tedbir_id"]));
                            $tedbir_ana_baslik_bilgi=$sorgu->fetch(PDO::FETCH_ASSOC);
    
                            $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($dcb["tedbir_id"]));
    
                            $bulgu_kritiklik_seviyesi=$db->listele("bulgu_kritiklik_seviyeleri","*","id=?",array($dcb["bulgu_kritiklik_seviyesi"]));
                            $bulgu_kodu=$denetim_tarihi_parcali[0].".".$denetim_donemi.".".$sira.".".$tedbir_ana_baslik_bilgi["bulgu_kisaltmasi"].".".$bulgu_kritiklik_seviyesi[0]["kisaltma"];
                            $html.='<tr>';
                            $html.='<td>'.$sira.'</td>';
                            $html.='<td>'.$bulgu_kodu.'</td>';
                            $html.='<td>'.$tedbir_bilgi[0]["tedbir_no"].' '.$tedbir_bilgi[0]["tedbir_adi"].'</td>';
                            $html.='</tr>';
    
                            $sira++;
                        }
                    }
                    $html.='</table>';
                }
    
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-G-bulgu_tablosu.pdf");
                echo "dokumanlar/EK-G-bulgu_tablosu.pdf";
    
                break;
            case'bulgu_tablosu2':
    
                $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();
                $activeWorksheet->mergeCells('A1:C1');
                $activeWorksheet->setCellValue('A1','EK - G: BULGU TABLOSU');
                $styleArray2 = [
                    'font' => [
                        'bold' => true,
                    ]];
                $spreadsheet->getActiveSheet()->getStyle('A1:C1')->applyFromArray($styleArray2);
                $activeWorksheet->setCellValue('A3','Sıra No');
                $activeWorksheet->setCellValue('B3','Bulgu Kodu');
                $activeWorksheet->setCellValue('C3','İlgili Olduğu Tedbir Maddeleri');
                $activeWorksheet->getRowDimension('3')->setRowHeight(75);
                $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(7.57);
                $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(36);
                $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(40.14);
                $styleArray = [
                    'font' => [
                        'bold' => true,
                    ],
                    'borders' => [
                        'allBorders'=>[
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ]
                    ],
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'wrapText' => true
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'FFD9E1F2',
                        ]
                    ],
                ];
    
                $spreadsheet->getActiveSheet()->getStyle('A3:C3')->applyFromArray($styleArray);
                $denetim_id=$_POST["denetim_id"];
                $denetim_bilgi=$db->listele("denetim","*","id=?",array($denetim_id));
                $denetim_tarihi_parcali=explode("-",$denetim_bilgi[0]["denetim_tarihi"]);
    
                $baslangic=strtotime($denetim_tarihi_parcali[0]."-01-01");
                $bitis=strtotime($denetim_tarihi_parcali[0]."-12-31");
    
                $denetim_yili=$denetim_tarihi_parcali[0];
                $denetimler=$db->listele("denetim","*","durum=? ORDER BY id ASC",array(1));
    
                $denetimler_dizi=array();
                if(count($denetimler)>0)
                {
                    foreach($denetimler as $dab)
                    {
                        $dntm_tarihi=strtotime($dab["denetim_tarihi"]);
                        if($dntm_tarihi>=$baslangic && $dntm_tarihi<=$bitis)
                        {
                            $denetimler_dizi[]=array($dab["id"]=>$dntm_tarihi);
                        }
                    }
                }
                sort($denetimler_dizi,1);
                $denetim_donemi=1;
                foreach($denetimler_dizi as $sira=>$dd)
                {
                    foreach($dd as $dd_key=>$dd2)
                    {
                        if($dd_key==$denetim_id)
                        {
                            $denetim_donemi=($sira+1);
                        }
                    }
    
                }
    
                $denetim_cevap_bilgi=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($denetim_id,1));
                if(count($denetim_cevap_bilgi)>0)
                {
                    $sira=1;
                    $bulgu_kodlari_dizi=array();
                    foreach ($denetim_cevap_bilgi as $dcb)
                    {
                        if(!empty($dcb["bulgu"]))
                        {
                            $sorgu=$db->prepare("SELECT tedbir_ana_baslik.bulgu_kisaltmasi FROM tedbir_ana_baslik WHERE id=(SELECT tedbir_baslik.ana_baslik_id FROM tedbir_baslik WHERE tedbir_baslik.id= (SELECT tedbirler.tedbir_baslik_id FROM tedbirler WHERE tedbirler.id=?))");
                            $sorgu->execute(array($dcb["tedbir_id"]));
                            $tedbir_ana_baslik_bilgi=$sorgu->fetch(PDO::FETCH_ASSOC);
    
                            $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($dcb["tedbir_id"]));
    
                            $bulgu_kritiklik_seviyesi=$db->listele("bulgu_kritiklik_seviyeleri","*","id=?",array($dcb["bulgu_kritiklik_seviyesi"]));
                            $bulgu_kodu=$denetim_tarihi_parcali[0].".".$denetim_donemi.'.'.$tedbir_ana_baslik_bilgi["bulgu_kisaltmasi"].".".$bulgu_kritiklik_seviyesi[0]["kisaltma"];
                            if(!isset( $bulgu_kodlari_dizi[$bulgu_kodu]))
                            {
                                $bulgu_kodlari_dizi[$bulgu_kodu]=array();
                            }
                            $bulgu_kodlari_dizi[$bulgu_kodu][]=$tedbir_bilgi[0]["tedbir_no"];
                            $sira++;
                        }
                    }
    
                }
                $bulgularrr=array();
               foreach($bulgu_kodlari_dizi as $kod=>$bulgutedbirler)
                {
                    $kod_parcali_dizi=explode('.',$kod);
                   $yeni_kod=$kod_parcali_dizi[0].'.'.$kod_parcali_dizi[1];
                    $tehdit_kodu=trim($kod_parcali_dizi[2]);
                       if(!isset($bulgularrr[$tehdit_kodu]))
                       {
                           $bulgularrr[$tehdit_kodu]=array();
                       }
                       if(!isset($bulgularrr[$tehdit_kodu][$kod_parcali_dizi[3]]))
                       {
                           $bulgularrr[$tehdit_kodu][$kod_parcali_dizi[3]]=array();
                       }
                    $bulgularrr[$tehdit_kodu][$kod_parcali_dizi[3]]=array('tedbirler'=>$bulgutedbirler,'ilkkod'=>$yeni_kod);
                }
    
                $row=4;
                ksort($bulgularrr);
                foreach($bulgularrr as $tehdit_kodu=>$bulgutedbirler)
                {
                    $activeWorksheet->getRowDimension($row)->setRowHeight(75);
    ksort($bulgutedbirler);
                    foreach($bulgutedbirler as $uygunluk_kodu=>$bulgutedbir2)
                    {
                        $blg_brlsk='';
                        $key=0;
    
                        $kodd=$bulgutedbir2["ilkkod"].'.'.($row-3).'.'.$tehdit_kodu.'.'.$uygunluk_kodu;
                        foreach($bulgutedbir2["tedbirler"] as $bulgutedbir)
                        {
                            if($key==0)
                            {
                                $blg_brlsk.=$bulgutedbir;
                            }
                            else
                            {
                                $blg_brlsk.=','.$bulgutedbir;
                            }
                            if($key>0 && ($key%4)==0)
                            {
                                $blg_brlsk.=" \n ";
                                $key=-1;
                            }
                            $key++;
                        }
    
                        $activeWorksheet->setCellValue('A'.$row,($row-3));
                        $activeWorksheet->setCellValue('B'.$row,' '.$kodd);
                        $activeWorksheet->setCellValue('C'.$row,' '.$blg_brlsk);
                        $styleArray = [
                            'borders' => [
                                'allBorders'=>[
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['argb' => '00000000'],
                                ]
                            ],
                            'alignment' => [
                                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                                'wrapText' => true,
                            ],
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => [
                                    'argb' => 'FFFFFFFF',
                                ]
                            ],
                        ];
    
                        $spreadsheet->getActiveSheet()->getStyle('A'.$row.':C'.$row)->applyFromArray($styleArray);
                        $row++;
    
    
                    }
    
    
                }
    
    $sorgu=$db->prepare('SELECT denetim.id,denetim.denetim_tarihi,uygulama_sureci_basliklari.bulgu_kodu,uygulama_sureci_basliklari.baslik,bulgu_kritiklik_seviyeleri.kisaltma FROM `denetim_uygulama_sureci` 
    LEFT JOIN uygulama_sureci_sorulari ON uygulama_sureci_sorulari.id=denetim_uygulama_sureci.soru_id
    LEFT JOIN uygulama_sureci_basliklari ON uygulama_sureci_basliklari.id=uygulama_sureci_sorulari.baslik_id
    LEFT JOIN bulgu_kritiklik_seviyeleri ON bulgu_kritiklik_seviyeleri.id=denetim_uygulama_sureci.bulgu_derecesi
    LEFT JOIN denetim ON denetim.id=denetim_uygulama_sureci.denetim_id
    WHERE denetim_uygulama_sureci.denetim_id=?');
                $sorgu->execute(array($_POST["denetim_id"]));
                $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
                if(count($datas)>0)
                {
                    foreach($datas as $data)
                    {
                        $kodd=$denetim_tarihi_parcali[0].".".$denetim_donemi.'.'.($row-3).'.'.$data["bulgu_kodu"].'.'.$data["kisaltma"];
                        $activeWorksheet->setCellValue('A'.$row,($row-3));
                        $activeWorksheet->setCellValue('B'.$row,' '.$kodd);
                        $activeWorksheet->setCellValue('C'.$row,' ');
                        $styleArray = [
                            'borders' => [
                                'allBorders'=>[
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['argb' => '00000000'],
                                ]
                            ],
                            'alignment' => [
                                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                                'wrapText' => true,
                            ],
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => [
                                    'argb' => 'FFFFFFFF',
                                ]
                            ],
                        ];
    
                        $spreadsheet->getActiveSheet()->getStyle('A'.$row.':C'.$row)->applyFromArray($styleArray);
                        $row++;
                    }
                }
    
    
                $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $writer->save('dokumanlar/EK-G-bulgu_tablosu.xlsx');
                echo 'dokumanlar/EK-G-bulgu_tablosu.xlsx';
    
                break;
        case 'anket_kaydet':
            $varlik_grubu_id=$_POST["varlik_alt_grubu"];
            $anket_id=$_POST["anket_bilgi"];
            $kontrol=$db->listele("anket_degerleri","*","anket_id=? AND varlik_grubu_id=? AND durum=?",array($anket_id,$varlik_grubu_id,1));
            if(count($kontrol)==0)
            {
                $toplam_puan=0;
                $kritiklik_seviyesi="";
                $kayit_id=kayit_bilgi_getir($db);
                foreach ($_POST["sorular"] as $key=>$soru)
                {
                    $soru_id=$soru;
                    $secenek=$_POST["secenekler"][$key];
                    $secenek_cevap=$db->listele("anket_secenek","*","id=?",array($secenek));
                    $toplam_puan+=$secenek_cevap[0]["puani"];
                    $aciklama=guvenlik($_POST["acikalamalar"][$key]);
                    $db->ekle("anket_degerleri","anket_id,soru_id,cevap_id,gerekce,varlik_grubu_id,kayit_bilgi,durum","?,?,?,?,?,?,?",array($anket_id,$soru_id,$secenek,$aciklama,$varlik_grubu_id,$kayit_id,1));
                }
                if($toplam_puan<18)
                {
                    $kritiklik_seviyesi=1;
                }
                else if($toplam_puan>=18 && $toplam_puan<28)
                {
                    $kritiklik_seviyesi=2;
                }
                else
                {
                    $kritiklik_seviyesi=3;
                }

            }
            else
            {
                $toplam_puan=0;
                $kritiklik_seviyesi="";
                $deg_id=deg_bilgi_getir($db);
                foreach ($_POST["sorular"] as $key=>$soru)
                {
                    $kontrol2=$db->listele("anket_degerleri","*","anket_id=? AND varlik_grubu_id=? AND durum=? AND soru_id=?",array($anket_id,$varlik_grubu_id,1,$soru));
                    $soru_id=$soru;
                    $secenek=$_POST["secenekler"][$key];
                    $secenek_cevap=$db->listele("anket_secenek","*","id=?",array($secenek));
                    $toplam_puan+=$secenek_cevap[0]["puani"];
                    $aciklama=guvenlik($_POST["acikalamalar"][$key]);
                    $db->guncelle("anket_degerleri","cevap_id=?,deg_bilgi=?,gerekce=?",array($secenek,$deg_id,$aciklama,$kontrol2[0]["id"]),"id=?");
                }
                if($toplam_puan<18)
                {
                    $kritiklik_seviyesi=1;
                }
                else if($toplam_puan>=18 && $toplam_puan<28)
                {
                    $kritiklik_seviyesi=2;
                }
                else
                {
                    $kritiklik_seviyesi=3;
                }


            }

            $db->guncelle("varlik_alt_gruplari","kritik_derecesi=?",array($kritiklik_seviyesi,$varlik_grubu_id),"id=?");
echo 1;
            break;
        case 'denetim_tedbirleri_getir':
            if(isset($_POST["denetim_id"]))
            {
                $cvp='';
                if($_POST["denetim_id"]!="0")
                {
                    $tedbirler=$db->listele("varlik_grubu_tedbir","tedbir_id","durum=? AND denetim_id=? GROUP BY tedbir_id",array(1,$_POST["denetim_id"]));
                    if(count($tedbirler)>0)
                    {
                        foreach ($tedbirler as $tedbir)
                        {
                            $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($tedbir["tedbir_id"]));

                            $cvp.= '<option value="'.$tedbir_bilgi[0]["id"].'">'.$tedbir_bilgi[0]["tedbir_no"].'  '.$tedbir_bilgi[0]["tedbir_adi"].'</option>';

                        }

                   }
               }
                 echo  $cvp;

            }
            break;
        case 'excel_kontrol_tedbir_etkinlik_durumu':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==4)
                                {
                                    $basliklar=array();
                                    for($j=1;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                          $tedbir=guvenlik($datas[$i][1]);
                                        $uygulanma_durumu=guvenlik($datas[$i][2]);

                                        $telafi_edici_kontrol=guvenlik($datas[$i][3]);


                                        if(empty($tedbir)) {
                                            $hatalar_metin .= $datas[$i][0] . " sıra nolu " . $basliklar[0] . " alanı boş olamaz. + ";

                                            if (empty($uygulanma_durumu)) {
                                                $hatalar_metin .= $datas[$i][0] . " sıra nolu " . $basliklar[1] . " alanı boş olamaz. + ";
                                            }
                                            if (empty($telafi_edici_kontrol)) {
                                                $hatalar_metin .= $datas[$i][0] . " sıra nolu " . $basliklar[2] . " alanı boş olamaz. + ";
                                            }

                                        }
                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 4 adet sütun başlığı olmalıdır. + ";
                                }


                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            break;
        case 'excel_tedbir_etkinlik_durumu':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {


                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);


                                $dosya = fopen($_POST["dosya_okuma_ismi"],'a');
                                $sonuc = fwrite($dosya, 'Varlık Grupları Oluşturuluyor + ');
                                fclose($dosya);
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Tedbirler Okunuyor",5,1));
                                sleep(2);
                                $ana_sira=0;

                                $kayit_id=kayit_bilgi_getir($db);
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $tedbir=guvenlik($datas[$i][1]);

                                    $tedbir_bilgi=$db->listele("tedbirler","*","tedbir_no=?",array($tedbir));
                                    $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
                                    $uygulanma_durumu=guvenlik($datas[$i][2]);

                                    $telafi_edici_kontrol=guvenlik($datas[$i][3]);

                                    $gruplar_bilgi=$db->listele("varlik_grubu_tedbir","*","ana_grup_id=? AND denetim_id=? AND durum=? AND tedbir_id=?",array($_POST["ana_grup"],$_POST["denetim"],1,$tedbir_bilgi[0]["id"]));
                                    if(count($gruplar_bilgi)>0)
                                    {
                                        $sss=1;
                                        foreach($gruplar_bilgi as $grup_bilgi)
                                        {
                                            $grp_blg=$db->listele("varlik_alt_gruplari","*","id=?",array($grup_bilgi["grup_id"]));
                                            $varlik_kontrol=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=? AND durum=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbir_id=?",
                                                array($_POST["denetim"],1,$_POST["ana_grup"],$grup_bilgi["grup_id"],$tedbir_bilgi[0]["id"]));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                $db->ekle("tedbir_etkinlik_durumu","denetim_id,ana_grup_id,varlik_grup_id,tedbir_id,tedbirin_uygulanma_durumu,telafi_edici_kontrol_no,kayit_bilgi,durum","?,?,?,?,?,?,?,?",
                                                    array($_POST["denetim"],$_POST["ana_grup"],$grup_bilgi["grup_id"],$tedbir_bilgi[0]["id"],$uygulanma_durumu,$telafi_edici_kontrol,$kayit_id,1));

                                            }
                                            else
                                            {
                                                $db->guncelle("tedbir_etkinlik_durumu","tedbirin_uygulanma_durumu=?,telafi_edici_kontrol_no=?,deg_bilgi=?",
                                                    array($uygulanma_durumu,$telafi_edici_kontrol,$deg_id,$varlik_kontrol[0]["id"]),"id=?");
                                            }

                                            $sss++;
                                        }

                                        $oran=$i/$num_rows*100;
                                        $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($tedbir." tedbiri için değerler Oluşturuldu",$oran,1));
sleep(2);
                                    }


                                }


                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'excel_kontrol_denetim_cevap':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                $hatalar_metin="";
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $hatalar_metin.="Boyut en fazla MB olabilir. + ";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {

                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                if($num_cols==4)
                                {
                                    $basliklar=array();
                                    for($j=1;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $soru=guvenlik($datas[$i][3]);
                                        $tedbir_no=guvenlik($datas[$i][1]);
                                        $cevap=guvenlik($datas[$i][2]);




                                        if(empty($tedbir_no)) {
                                            $hatalar_metin .= $datas[$i][0] . " sıra nolu " . $basliklar[0] . " alanı boş olamaz. + ";}

                                            if (empty($soru)) {
                                                $hatalar_metin .= $datas[$i][0] . " sıra nolu " . $basliklar[2] . " alanı boş olamaz. + ";
                                            }


                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 4 adet sütun başlığı olmalıdır. + ";
                                }


                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        $hatalar_metin.="Dosya tipi Microsoft Excel Olmalıdır. + ";
                    }
                }
                if($hatalar_metin=="")
                {
                    echo 1;
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            break;
        case 'excel_denetim_cevap':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {


                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);


                                $dosya = fopen($_POST["dosya_okuma_ismi"],'a');
                                $sonuc = fwrite($dosya, 'Varlık Grupları Oluşturuluyor + ');
                                fclose($dosya);
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Tedbirler Okunuyor",5,1));
                                sleep(2);
                                $ana_sira=0;

                                $kayit_id=kayit_bilgi_getir($db);
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $tedbir=guvenlik($datas[$i][1]);

                                    $tedbir_bilgi=$db->listele("tedbirler","*","tedbir_no=?",array($tedbir));
                                    $dizi_uygulanma=array("T"=>"Tamamen","Ç"=>"Çoğunlukla","Ç"=>"Çoğunlukla Uygulandı","H"=>"Hiç","K"=>"Kısmen","UD"=>"Uygulanamaz","?"=>"?");
                                    $uygulanma_durumu=guvenlik($datas[$i][2]);

                                    $soru=guvenlik($datas[$i][3]);
                                    $soru_bilgi=$db->listele("denetim_soru","*","soru=? AND durum=?",array($soru,1));
                                    if(count($soru_bilgi)>0)
                                    {
                                        $soru_id=$soru_bilgi[0]["id"];
                                    }
                                    if(count($tedbir_bilgi)>0)
                                    {
                                        $tedbir_id=$tedbir_bilgi[0]["id"];
                                    }


                                    $gruplar_bilgi=$db->listele("varlik_grubu_tedbir","*","ana_grup_id=? AND denetim_id=? AND durum=? AND tedbir_id=?",array($_POST["ana_grup"],$_POST["denetim"],1,$tedbir_bilgi[0]["id"]));
                                    if(count($gruplar_bilgi)>0)
                                    {
                                        $sss=1;
                                        foreach($gruplar_bilgi as $grup_bilgi)
                                        {
                                            $grp_blg=$db->listele("varlik_alt_gruplari","*","id=?",array($grup_bilgi["grup_id"]));

                                            $varlik_kontrol=$db->listele("denetim_cevap","*","denetim_id=? AND durum=? AND varlik_ana_grup_id=? AND varlik_alt_grup_id=? AND tedbir_id=? AND soru_id=?",
                                                array($_POST["denetim"],1,$_POST["ana_grup"],$grup_bilgi["grup_id"],$tedbir_id,$soru_id));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                $db->ekle("denetim_cevap","denetim_id,varlik_ana_grup_id,varlik_alt_grup_id,tedbir_id,soru_id,uygunluk,kayit_bilgi,durum","?,?,?,?,?,?,?,?",
                                                    array($_POST["denetim"],$_POST["ana_grup"],$grup_bilgi["grup_id"],$tedbir_bilgi[0]["id"],$soru_id,$uygulanma_durumu,$kayit_id,1));

                                            }
                                            else
                                            {
                                                $db->guncelle("denetim_cevap","uygunluk=?,deg_bilgi=?",
                                                    array($uygulanma_durumu,$deg_id,$varlik_kontrol[0]["id"]),"id=?");
                                            }

                                            $sss++;
                                        }

                                        $oran=$i/$num_rows*100;
                                        $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($tedbir." tedbiri için değerler Oluşturuldu",$oran,1));

                                    }


                                }


                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem Bitti",100,1));
                                echo "1";
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;
        case 'denetim_cevap_degerlendir':

           if(isset($_GET["denetim"]))
           {
               $denetim_id=$_GET["denetim"];
               $ana_gruplar=$db->listele("denetim_cevap","varlik_ana_grup_id","denetim_id=? AND durum=? GROUP BY varlik_ana_grup_id",array($denetim_id,1));
               $tedbirler=$db->listele("denetim_cevap","tedbir_id","denetim_id=? AND durum=? GROUP BY tedbir_id",array($denetim_id,1));
               if(count($ana_gruplar)>0 && count($tedbirler)>0)
               {
                   foreach($ana_gruplar as $ana_grup)
                   {
                       foreach($tedbirler as $tedbir)
                       {
                           $cevaplar_dizi=array();
                           $denetim_yontem_onerileri_dizi=array();
                           $denetim_cevap=$db->listele("denetim_cevap","*","denetim_id=? AND durum=? AND varlik_ana_grup_id=? AND tedbir_id=?",
                               array($denetim_id,1,$ana_grup["varlik_ana_grup_id"],$tedbir["tedbir_id"]));
                           if(count($denetim_cevap)>0)
                           {

                               foreach($denetim_cevap as $dc)
                               {
                                   $cevaplar_dizi[]=$dc["uygunluk"];
                                   if(!empty($dc["soru_id"]))
                                   {
                                       $soru_bilgi=$db->listele("denetim_soru","*","id=?",array($dc["soru_id"]));
                                       $sorular_dzi=explode("+",$soru_bilgi[0]["denetim_yontem_onerileri"]);
                                       foreach($sorular_dzi as $s_id)
                                       {
                                           $denetim_yontem_onerileri_dizi[]=$s_id;
                                       }

                                   }
                               }
                               $denetim_yontem_onerileri_dizi2=array_unique($denetim_yontem_onerileri_dizi);
                               $birlesik_yontem="";
                               foreach($denetim_yontem_onerileri_dizi2 as $ssss=>$yontem_id)
                               {
                                   $yontem_bilgi=$db->listele("denetim_yontemleri","*","id=?",array($yontem_id));
                                   if($ssss==0)
                                   {
                                       $birlesik_yontem=$yontem_bilgi[0]["yontem"];
                                   }
                                   else
                                   {
                                       $birlesik_yontem.=",".$yontem_bilgi[0]["yontem"];
                                   }
                               }

                               $deger_buyuk= dizide_encok_tekrar_eden($cevaplar_dizi);
                               if(!empty($deger_buyuk))
                               {


                                   if($deger_buyuk=="Tamamen" || $deger_buyuk=="Çoğunlukla")
                                   {
                                       $deger="Etkin";
                                   }
                                   if($deger_buyuk=="Kısmen")
                                   {
                                       $deger="Kısmen Etkin";
                                   }
                                   if($deger_buyuk=="Hiç" || $deger_buyuk=="Uygulanamaz" || empty($deger_buyuk))
                                   {
                                       $deger="Etkin Değil";
                                   }

                               }

                               $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($tedbir["tedbir_id"]));
$db->guncelle("tedbir_etkinlik_durumu","tedbirin_etkinlik_durumu=?,denetim_yontemleri=?",array($deger,$birlesik_yontem,$denetim_id,$ana_grup["varlik_ana_grup_id"],$tedbir["tedbir_id"]),"denetim_id=? AND ana_grup_id=? AND tedbir_id=?");



                           }



                       }
                   }
               }
              echo "Başarılı";


           }
            break;
        case 'denetim_gorus_raporu':
            try {
                require_once 'vendor2/autoload.php';
                $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);

            } catch (Exception $e) {
                echo $e->getMessage();
            }
            $denetim_id=$_POST["denetim_id"];

            $denetim_gorusu_bilgi=$db->listele("denetim_gorusu","*","id=? AND durum=?",array($denetim_id,1));
            $icerik="";
            if(count($denetim_gorusu_bilgi)>0)
            {
                $icerik=html_entity_decode($denetim_gorusu_bilgi[0]["icerik"]);
            }
            $html="<h5>EK – H: DENETİM GÖRÜŞÜ</h5>";
            $html.=$icerik;
            $mpdf->use_kwt = true;
            $mpdf->shrink_tables_to_fit = 1;
            $mpdf->setFooter('{PAGENO}');
            $mpdf->WriteHTML($html);
            $mpdf->Output("dokumanlar/denetim_gorusu.pdf");
            echo "dokumanlar/denetim_gorusu.pdf";
            break;
        case 'excel_denetim_cevap_listesi':
            $denetim_id=$_GET["id"];
            $ana_grup_id=$_GET["varlik_anagrubu_id"];
            $denetim_cevaplar=$db->listele("denetim_cevap","*","denetim_id=? AND varlik_ana_grup_id=? AND durum=?",array($denetim_id,$ana_grup_id,1));
            if(count($denetim_cevaplar)>0)
            {
                echo '<table border="1">';
                foreach ($denetim_cevaplar as $denetim_cevap)
                {
                    $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($denetim_cevap["tedbir_id"]));
                    $soru_bilgi=$db->listele("denetim_soru","*","id=?",array($denetim_cevap["soru_id"]));
                    echo '<tr>';
                    echo '<td>'.$tedbir_bilgi[0]["tedbir_no"].'</td>';
                    echo '<td>'.$soru_bilgi[0]["soru"].'</td>';
                    echo '</tr>';

                }
                echo '</table>';
            }
            break;
            case 'ek-c1':
                if(isset($_GET["anket"]) && isset($_GET["varlik_grubu"]))
                {
                    try {
                        require_once 'vendor2/autoload.php';
                        $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4']);
    
                    } catch (Exception $e) {
                        echo $e->getMessage();
                    }
                    $varlik_grubu_id=$_GET["varlik_grubu"];
                    $varlik_grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($varlik_grubu_id));
                    $anket_id=$_GET["anket"];
                    $anket_onaylayan=$db->listele("anket","*","id=?",array($anket_id));
                    $onaylayankisi='';
                    if(count($anket_onaylayan)>0)
                    {
                        $onaylayankisi=$anket_onaylayan[0]["onaylayan"];
                    }
                    $anket_bilgi=$db->listele("anket_bilgi","*","varlik_grubu_id=? AND anket_id=? AND durum=?",array($varlik_grubu_id,$anket_id,1));
    
                    $html='<h5 style="font-size: 11px">Varlık Grubu No / Adı: '.$varlik_grup_bilgi[0]["grup_no"].' / '.$varlik_grup_bilgi[0]["grup_adi"].'</h5>';
                    $html.='<p style="font-size: 11px">a) Anket çalışmasına katılan ve anketi dolduran kişilerle ilgili bilgiyi aşağıdaki tabloya yazınız.</p>';
                    $html.='<table style="font-size: 10px">';
                    $html.='<thead>';
                    $html.='<tr style="background-color: #E7E6E6">';
                    $html.='<td>No.</td>';
                    $html.='<td>Anket Katılımcısı</td>';
                    $html.='<td>Görevi / Unvanı</td>';
                    $html.='<td>Birimi / Kurumu</td>';
                    $html.='<td>İrtibat</td>';
                    $html.='<td>Tarih</td>';
                    $html.='</tr>';
                    $html.='</thead>';
                    $html.='<tbody>';
                    if(count($anket_bilgi)>0)
                    {
                        $sira=1;
                        foreach($anket_bilgi as $ab)
                        {
                            $html.='<tr>';
                            $html.='<td>'.$sira.'</td>';
                            $html.='<td>'.$ab["katilimci"].'</td>';
                            $html.='<td>'.$ab["gorev"].'</td>';
                            $html.='<td>'.$ab["birim"].'</td>';
                            $html.='<td>'.$ab["irtibat"].'</td>';
                            $html.='<td>'.tarih_cevir($ab["tarih"]).'</td>';
                            $html.='</tr>';
                            $sira++;
                        }
                    }
                    $html.='</tbody>';
                    $html.='</table>';
                    $html.='<p style="font-size: 11px">b) Her soru için anket cevaplarını aşağıdaki tabloya işaretleyerek anket puanını hesaplayınız.</p>';
                    $html.='<table style="font-size: 10px;margin-top:10px;">';
                    $html.='<thead>';
                    $html.='<tr style="background-color: #E7E6E6">';
                    $html.='<td rowspan="2"><b>Boyut</b></td>';
                    $html.='<td rowspan="2"><b>Soru No.</b></td>';
                    $html.='<td colspan="5"><b>Şıkların Puanları</b></td>';
                    $html.='<td rowspan="2"><b>Soru Puanı</b></td>';
                    $html.='</tr>';
                    $html.='<tr style="background-color: #E7E6E6">';
                    $html.='<td><b>a</b></td>';
                    $html.='<td><b>b</b></td>';
                    $html.='<td><b>c</b></td>';
                    $html.='<td><b>d</b></td>';
                    $html.='<td><b>e</b></td>';
                    $html.='</tr>';
                    $html.='</thead>';
                    $html.='<tbody>';
                    $anket_ana_boyut_dizi=$db->listele("anket_ana_boyut","*","durum=?",array(1));
                    $soru_no=1;
                    $total_puan=0;
                    if(count($anket_ana_boyut_dizi)>0)
                    {
                        foreach ($anket_ana_boyut_dizi as $anaboyutbilgi)
                        {
                            $html.='<tr>';
                            $html.='<td colspan="8"><b>'.$anaboyutbilgi["boyut"].'</b></td>';
                            $html.='</tr>';
                            $anket_alt_boyut_dizi=$db->listele("anket_alt_boyut","*","ana_boyut_id=?",array($anaboyutbilgi["id"]));
                            if(count($anket_alt_boyut_dizi)>0)
                            {
    
                                foreach ($anket_alt_boyut_dizi as $anket_alt_boyut)
                                {
                                    $html.='<tr><td>'.$anket_alt_boyut["boyut"].'</td>';
                                    $anket_soru_dizi=$db->listele("anket_soru","*","ana_boyut=? AND alt_boyut=? AND durum=?",array($anaboyutbilgi["id"],$anket_alt_boyut["id"],1));
                                    $anket_secenek_dizi=$db->listele("anket_secenek","*","soru_id=? AND durum=?",array($anket_soru_dizi[0]["id"],1));
                                    $anket_degerleri=$db->listele("anket_degerleri","*","anket_id=? AND soru_id=? AND varlik_grubu_id=? AND durum=?",array($anket_id,$anket_soru_dizi[0]["id"],$varlik_grubu_id,1));
                                    $html.='<td>'.$soru_no.'</td>';
                                    if(count($anket_secenek_dizi)>0)
                                    {
                                        $puan_dizi=array();
                                        foreach($anket_secenek_dizi as $secenekbilgi)
                                        {
                                            if(!empty($secenekbilgi["secenek"]))
                                            {
                                                $secenek_turu=substr($secenekbilgi["secenek"], 0, 1);
                                                if(count($anket_secenek_dizi)==5)
                                                {
                                                    switch(trim($secenek_turu))
                                                    {
                                                        case 'a':
                                                            $puan_dizi[0]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'b':
                                                            $puan_dizi[1]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'c':
                                                            $puan_dizi[2]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'd':
                                                            $puan_dizi[3]=$secenekbilgi["puani"].' puan';
                                                            break;
    
    
                                                    }
                                                    $puan_dizi[4]=' ';
                                                }
                                                else if(count($anket_secenek_dizi)==4)
                                                {
                                                    switch(trim($secenek_turu))
                                                    {
                                                        case 'a':
                                                            $puan_dizi[0]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'b':
                                                            $puan_dizi[1]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'c':
                                                            $puan_dizi[2]=$secenekbilgi["puani"].' puan';
                                                            break;
    
    
                                                    }
                                                    $puan_dizi[3]=' ';
                                                    $puan_dizi[4]=' ';
                                                }
                                                else
                                                {
                                                    switch(trim($secenek_turu))
                                                    {
                                                        case 'a':
                                                            $puan_dizi[0]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'b':
                                                            $puan_dizi[1]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'c':
                                                            $puan_dizi[2]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'd':
                                                            $puan_dizi[3]=$secenekbilgi["puani"].' puan';
                                                            break;
                                                        case 'e':
                                                            $puan_dizi[4]=$secenekbilgi["puani"].' puan';
                                                            break;
    
                                                    }
                                                }
                                            }
    
    
    
                                        }
                                        for($i=0;$i<5;$i++)
                                        {
                                            $html.='<td>'.$puan_dizi[$i].'</td>';
                                        }
                                        if(count($anket_degerleri)>0)
                                        {
                                            $anket_cevap=$db->listele("anket_secenek","*","id=?",array($anket_degerleri[0]["cevap_id"]));
                                            $html.='<td>'.$anket_cevap[0]["puani"].'</td>';
                                            $total_puan+=$anket_cevap[0]["puani"];
                                        }
                                        else
                                        {
                                            $html.='<td>0</td>';
                                        }
    
    
                                    }
                                    $soru_no++;
                                    $html.='</tr>';
                                }
                            }
                        }
                        $html.='<tr><td colspan="7">Anket Puanı (Tüm soruların puanlarının toplamı)</td>';
                        $html.='<td>'.$total_puan.'</td></tr>';
                    }
    
    
                    $html.='</tbody>';
    
                    $html.='</table>';
                    $html.='<p style="font-size: 11px">c) Her soru için işaretlediğiniz cevap şıkkını, olası senaryoyu da belirterek, gerekçelendiriniz.</p>';
                    $srlar=$db->listele("anket_soru","*","durum=?",array(1));
                    $html.='<table style="font-size: 10px">';
                    $html.='<thead>';
                    $html.='<tr style="background-color: #E7E6E6">';
                    $html.='<td><b>Soru No</b></td>';
                    $html.='<td><b>Açıklama Gerekçe</b></td>';
                    $html.='</tr>';
                    $html.='</thead>';
                    $html.='<tbody>';
                    $soru_no2=1;
                    foreach($srlar as $sru)
                    {
                        $dgrler=$db->listele("anket_degerleri","*","anket_id=? AND soru_id=? AND varlik_grubu_id=?",array($anket_id,$sru["id"],$varlik_grubu_id));
                        $html.='<tr>';
                        $html.='<td>'.$soru_no2.'</td>';
                        $html.='<td>'.$dgrler[0]["gerekce"].'</td>';
                        $html.='</tr>';
                        $soru_no2++;
                    }
                    $html.='</tbody>';
                    $html.='</table>';
                    $html.='<p style="font-size: 11px">d) Anket puanına göre varlık grubunun kritiklik derecesini aşağıdaki tablodan faydalanarak belirleyiniz.</p>';
                    $html.='<table style="font-size: 10px">';
                    $html.='<thead>';
                    $html.='<tr style="background-color: #E7E6E6">';
                    $html.='<td><b>Anket Puanı</b></td>';
                    $html.='<td><b>Varlık Grubu Kritiklik Derecesi</b></td>';
                    $html.='</tr>';
                    $html.='</thead>';
                    $html.='<tbody>';
                    $html.='<tr>';
                    $html.='<td>Anket puanı 18’den küçük ise</td>';
                    $html.='<td>Derece 1</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td>Anket puanı 18 (dâhil) ile 28 arasında ise</td>';
                    $html.='<td>Derece 2</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td>Anket puanı 28 ve daha yüksek ise</td>';
                    $html.='<td>Derece 3</td>';
                    $html.='</tr>';
                    $html.='</tbody>';
                    $html.='</table>';
                    $html.='<p style="font-size: 11px">e) Varlık Grubu için Kritiklik Derecelendirme Anketi sonuçlarını aşağıdaki tabloda özetleyiniz.</p>';
    
                    $anket_bilgileri=$db->listele("anket","*","id=?",array($anket_id));
    
                    $anket_katilimcibilgileri=$db->listele("anket_bilgi","*","anket_id=? AND varlik_grubu_id=? AND durum=?",array($anket_id,$varlik_grubu_id,1));
                    $anket_tamamlama_tarihi=tarih_cevir($anket_katilimcibilgileri[0]["tarih"]);
                    $anket_koordinatoru=$anket_bilgileri[0]["koordinatörü"];
                    $varlik_blgilerii=$db->listele("varlik_alt_gruplari","*","id=?",array($varlik_grubu_id));
                    $varlik_grp_blgi=$varlik_blgilerii[0]["grup_no"]." / ".$varlik_blgilerii[0]["grup_adi"];
    
                    if(count($anket_katilimcibilgileri)>0 && count($anket_katilimcibilgileri)>0)
                    {
                        $html.='<table style="font-size: 10px">';
                        $html.='<thead>';
                        $html.='<tr style="background-color: #E7E6E6">';
                        $html.='<td><b>Varlık Grubu No/Adı</b></td>';
                        $html.='<td><b>'.$varlik_grp_blgi.'</b></td>';
                        $html.='</tr>';
                        $html.='</thead>';
                        $html.='<tbody>';
                        $html.='<tr>';
                        $html.='<td>Anket Tamamlanma Tarihi</td>';
                        $html.='<td>'.$anket_tamamlama_tarihi.'</td>';
                        $html.='</tr>';
                        $html.='<tr>';
                        $html.='<td>Anket Çalışması Koordinatörü</td>';
                        $html.='<td>'.$anket_koordinatoru.'</td>';
                        $html.='</tr>';
                        $html.='<tr>';
                        $html.='<td>Anket Puanı (Tüm soruların puanlarının toplamı)</td>';
                        $html.='<td>'.$total_puan.'</td>';
                        $html.='</tr>';
                        $html.='<tr>';
    
                        if($total_puan<18)
                        {
                            $kritiklik_derecesi="Derece 1";
                        }
                        else if($total_puan>=18 && $total_puan<28)
                        {
                            $kritiklik_derecesi="Derece 2";
                        }
                        else
                        {
                            $kritiklik_derecesi="Derece 3";
                        }
                        $html.='<td>Varlık Grubu Kritiklik Derecesi</td>';
                        $html.='<td>'.$kritiklik_derecesi.'</td>';
                        $html.='</tr>';
                        $html.='</tbody>';
                        $html.='</table>';
                        $html.='<p style="font-size: 11px">f) Anket sonuçlarını onaylayan yetkililerin bilgilerini yazınız.</p>';
                        $html.='<table style="font-size: 10px">';
                        $html.='<tbody>';
                        $html.='<tr>';
                        $html.='<td style="width: 30%">Anket Sonucu Onay Tarihi</td>';
                        $html.='<td ></td>';
                        $html.='</tr>';
                        $html.='<tr>';
                        $html.='<td style="width: 30%">Anket Sonuçlarını Onaylayan Yetkili</td>';
                        $html.='<td>'.$onaylayankisi.'</td>';
                        $html.='</tr>';
                        $html.='<tr>';
                        $html.='<td style="width: 30%">Anket Sonuçlarını Onaylayan Yetkilinin İmzası</td>';
                        $html.='<td></td>';
                        $html.='</tr>';
                        $html.='</tbody>';
                        $html.='</table>';
                    }
    
    
                    $mpdf->use_kwt = true;
                    $mpdf->shrink_tables_to_fit = 1;
                    $mpdf->setFooter('{PAGENO}');
                    $mpdf->WriteHTML($html);
                    $mpdf->Output("dokumanlar/EK-C1-".$_GET["anket"]."-".$_GET["varlik_grubu"].".pdf");
                    echo "dokumanlar/EK-C1-".$_GET["anket"]."-".$_GET["varlik_grubu"].".pdf";
                }
                break;
        case 'varlik_tedbir_uygunluk_sil':
            if(isset($_POST["anketid"]))
            {
            $db->guncelle("varlik_tedbir_uygulanabilirlik","durum=?",array(0,$_POST["anketid"]),"anket_id=?");
            echo "1";
            }
           break;
           case 'varlik_tedbir_uygunluk_excel':
            if(isset($_POST["anketid"]))
            {
            try {
                require_once 'vendor2/autoload.php';
                $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);

            } catch (Exception $e) {
                echo $e->getMessage();
            }

                $ana_gruplu_dizi=array();
            $varlik_gruplari=$db->listele("varlik_tedbir_uygulanabilirlik","varlik_grubu_id","anket_id=? AND durum=? GROUP BY varlik_grubu_id",array($_POST["anketid"],1));
            if(count($varlik_gruplari)>0)
            {
                foreach($varlik_gruplari as $varlikgrubu)
                {
                    $ana_grpblg=$db->listele("varlik_alt_gruplari","*","id=?",array($varlikgrubu["varlik_grubu_id"]));
                    $anagrup_id=$ana_grpblg[0]["ana_grup_id"];
                    if(!isset($ana_gruplu_dizi[$anagrup_id]))
                    {
                        $ana_gruplu_dizi[$anagrup_id]=array();
                    }
                    $ana_gruplu_dizi[$anagrup_id][]=$varlikgrubu["varlik_grubu_id"];

                }
            }
            $html='<h4>EK-C.2: VARLIK GRUBU VE KRİTİKLİK DERECESİ TANIMLAMA FORMU</h4>';
            if(count($ana_gruplu_dizi)>0)
            {
                $uygulama_tedbir_basliklari=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?,?,?,?) AND durum=?",array('4.1','4.2','4.3','4.4','4.5','4.6',1));

                $uygulama_tedbir_basliklari2=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?) AND durum=?",array('5.1','5.2','5.3',1));

                $html.='<table>
                    <thead>
    <tr>
        <th colspan="3">Varlık Grubu Bilgileri</th>
        <th colspan="6">Uygulama ve Teknoloji Alanlarına Yönelik Güvenlik Tedbirleri</th>
        <th colspan="3">Sıkılaştırma Tedbirleri</th>
        <th rowspan="2">Kritiklik Derecesi</th>
    </tr>
    <tr>
        <th>Sıra</th>
        <th>Varlık Grubu No</th>
        <th>Varlık Grubu</th>';

                $uygulama_tedbir_basliklari=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?,?,?,?) AND durum=?",array('4.1','4.2','4.3','4.4','4.5','4.6',1));
                if(count($uygulama_tedbir_basliklari)>0)
                {
                    foreach($uygulama_tedbir_basliklari as $tedbir_anabaslik)
                    {
                        $html.= '<th>'.$tedbir_anabaslik["baslik_adi"].'</th>';
                    }
                }


                $uygulama_tedbir_basliklari2=$db->listele("tedbir_ana_baslik","*","baslik_no IN(?,?,?) AND durum=?",array('5.1','5.2','5.3',1));
                if(count($uygulama_tedbir_basliklari2)>0)
                {
                    foreach($uygulama_tedbir_basliklari2 as $tedbir_anabaslik2)
                    {
                        $html.= '<th>'.$tedbir_anabaslik2["baslik_adi"].'</th>';
                    }
                }

                $html.='</tr>';
                $html.='</thead><tbody>';

                foreach ($ana_gruplu_dizi as $ana_grp=>$altgruplar)
                {
                    $ana_grup_bilgi=$db->listele("varlik_ana_grup","*","id=?",array($ana_grp));
                    $ana_grup_adi="";
                    if(count($ana_grup_bilgi)>0)
                    {
                        $ana_grup_adi=$ana_grup_bilgi[0]["adi"];
                    }



                    if(count($altgruplar)>0)
                    {
                        foreach($altgruplar as $altgrup)
                        {
                            $html.='<tr>';
                            $html.='<td>'.$ana_grup_adi.'</td>';
                            $alt_grup_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($altgrup));
                            $html.='<td>'.$alt_grup_bilgi[0]["grup_no"].'</td>';
                            $html.='<td>'.$alt_grup_bilgi[0]["grup_adi"].'</td>';
                            if(count($uygulama_tedbir_basliklari)>0)
                            {
                                foreach($uygulama_tedbir_basliklari as $tedbir_anabaslik)
                                {
                                    $varlik_tedbir_uygulanabilirlik2=$db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND durum=? AND varlik_grubu_id=? AND tedbir_ana_baslik=?",array($_POST["anketid"],1,$altgrup,$tedbir_anabaslik["id"]));
                                    $html.= '<td>'.$varlik_tedbir_uygulanabilirlik2[0]["uygunluk"].'</td>';
                                }
                            }
                            if(count($uygulama_tedbir_basliklari2)>0)
                            {
                                foreach($uygulama_tedbir_basliklari2 as $tedbir_anabaslik2)
                                {
                                    $varlik_tedbir_uygulanabilirlik3=$db->listele("varlik_tedbir_uygulanabilirlik","*","anket_id=? AND durum=? AND varlik_grubu_id=? AND tedbir_ana_baslik=?",array($_POST["anketid"],1,$altgrup,$tedbir_anabaslik2["id"]));
                                    $html.= '<td>'.$varlik_tedbir_uygulanabilirlik3[0]["uygunluk"].'</td>';
                                }
                            }
                            $html.='<td>'.$alt_grup_bilgi[0]["kritik_derecesi"].'</td>';
                            $html.='</tr>';

                        }

                    }

                }
                $html.='</tbody></table>';

            }


                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-C2-varlik_grubu_tedbir_uygunluk.pdf");
                echo "dokumanlar/EK-C2-varlik_grubu_tedbir_uygunluk.pdf";
            }
            break;
        case 'bosluk_analizi_sil':
            if(isset($_POST["varlikgrubuid"]) && isset($_POST["denetimid"]))
            {
               $varlik_grubu_tedbirleri= $db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_POST["denetimid"],$_POST["varlikgrubuid"],1));
           if(count($varlik_grubu_tedbirleri)>0)
           {
               foreach($varlik_grubu_tedbirleri as $varlik_grubu_tedbiri)
               {
                   $db->guncelle("varlik_grubu_mevcut_durum_analizi","durum=?",array(0,$varlik_grubu_tedbiri["id"]),"varlik_grubu_tedbir_id=?");
               }
           }
            }
            echo "1";
            break;

            case 'bosluk_analizi_excel':
                if(isset($_POST["denetimid"]) && isset($_POST["varlikgrubuid"]))
                {
                    try {
                        require_once 'vendor2/autoload.php';
                        $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                    } catch (Exception $e) {
                        echo $e->getMessage();
                    }
                    $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($_POST["varlikgrubuid"]));
                    $html='<table>';
                    $html.='<tr style="background-color: #E0E0E0;">';
                    $html.='<td><h3>Varlık Grubu Adı / Kodu:</h3></td>';
                    $html.='<td><h3>'.$varlik_alt_gruplari_bilgi[0]["grup_no"].' '.$varlik_alt_gruplari_bilgi[0]["grup_adi"].'</h3></td>';
                    $html.='</tr>';
                    $html.='</table>';
                    $html.='<p></p>';
                    $html.='<table>';
                    $html.='<tr style="background-color: #E0E0E0;">';
                    $html.='<td><h3>Tedbir No</td></h3>';
                    $html.='<td><h3>Uygulanma Durumu *(T/Ç/K/H/UD)</h3></td>';
                    $html.='<td><h3>Mevcut Duruma Yönelik Açıklama</h3></td>';
                    $html.='<td><h3>Hedeflenen Durum (T/Ç/K/H/UD)</h3></td>';
                    $html.='<td><h3>Telafi Edici Kontrol ** (Tedbirin Birebir Uygulanamadığı Durumda)</h3></td>';
                    $html.='<td><h3>Hedeflenen Durum İçin Yapılması Gereken Çalışmalar</h3></td>';
                    $html.='</tr>';
                    $varlik_grubu_tedbir_bilgileri= $db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($_POST["denetimid"],$_POST["varlikgrubuid"],1));
                    if(count($varlik_grubu_tedbir_bilgileri)>0)
                    {
                        $uygulanma_durumu_dizi=array("T"=>"Tamamen","K"=>"Kısmen","Ç"=>"Çoğunlukla","H"=>"Hiç","UD"=>"Uygulanamaz");
                        foreach($varlik_grubu_tedbir_bilgileri as $varlik_grubu)
                        {
                            $varlik_grubu_mevcut_durum_analizi_bilgileri= $db->listele("varlik_grubu_mevcut_durum_analizi","*","varlik_grubu_tedbir_id=? AND durum=?",array($varlik_grubu["id"],1));
                            if(count($varlik_grubu_mevcut_durum_analizi_bilgileri)>0)
                            {
                                $hdf_drm="";
                                if(!empty($uygulanma_durumu_dizi[$varlik_grubu_mevcut_durum_analizi_bilgileri[0]["hedef_durum"]]))
                                {
                                    $hdf_drm=$uygulanma_durumu_dizi[$varlik_grubu_mevcut_durum_analizi_bilgileri[0]["hedef_durum"]];
                                }
                                $html.='<tr>';
                                $tedbir_bilgi=$db->listele("tedbirler","*","id=?",array($varlik_grubu["tedbir_id"]));
                                $html.='<td>'.$tedbir_bilgi[0]["tedbir_no"].'</td>';
                                $html.='<td>'.$uygulanma_durumu_dizi[$varlik_grubu_mevcut_durum_analizi_bilgileri[0]["uygulanma_durumu"]].'</td>';
                                $html.='<td>'.$varlik_grubu_mevcut_durum_analizi_bilgileri[0]["aciklama"].'</td>';
                                $html.='<td>'.$hdf_drm.'</td>';
                                $telafi_edici_kontrol_bilgi=$db->listele("telafi_edici_kontrol","*","id=?",array($varlik_grubu_mevcut_durum_analizi_bilgileri[0]["telafi_edici_durum"]));
                                if(!empty($varlik_grubu_mevcut_durum_analizi_bilgileri[0]["telafi_edici_durum"]))
                                {
                                    $html.='<td>'.$telafi_edici_kontrol_bilgi[0]["tanim"].'</td>';
                                }
                                else
                                {
                                    $html.='<td></td>';
                                }
    
                                $html.='<td>'.$varlik_grubu_mevcut_durum_analizi_bilgileri[0]["calisma"].'</td>';
                            }
    
                            $html.='</tr>';
                        }
                    }
                    $html.='</table>';
    
                    $mpdf->use_kwt = true;
                    $mpdf->shrink_tables_to_fit = 1;
                    $mpdf->setFooter('{PAGENO}');
                    $mpdf->WriteHTML($html);
                    $mpdf->Output("dokumanlar/EK-C3-".$_POST["denetimid"]."-".$_POST["varlikgrubuid"].".pdf");
                    echo "dokumanlar/EK-C3-".$_POST["denetimid"]."-".$_POST["varlikgrubuid"].".pdf";
    
                }
                break;

                case 'bosluk_analizi_excel_yukle':

            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['varlik_anagrubu']) || empty($_POST['denetim']) || empty($_POST['varlik_grubu']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["user"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);

                            if($num_cols==10 && $num_rows>3)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);

                                $hatalar_metin="";
                                for($i=3;$i<$num_rows;$i++)
                                {
                                    $tedbir_no=guvenlik($datas[$i][0]);
                                    $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                    if(count($tedbirler_bilgi)>0)
                                    {
                                        $tedbirler_bilgi[0]["id"]."<br>";
                                    }
                                    else
                                    {
                                        $hatalar_metin.=$tedbir_no." tedbir numarası bilinmiyor <br>";
                                    }
                                }
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Tedbirler Kontrol Ediliyor",15,1));
                                sleep(2);
                                $uygulanma_durumlari=array("T","Ç","K","H","UD");
                                for($i=3;$i<$num_rows;$i++)
                                {
                                    $uygulanma_durumu=guvenlik($datas[$i][4]);

                                    if(!in_array($uygulanma_durumu,$uygulanma_durumlari))
                                    {
                                        if(empty($uygulanma_durumu))
                                        {
                                            $hatalar_metin.=$i." satırındaki Uygulanma Durumu Boş Bırakılamaz <br>";
                                        }
                                        else
                                        {
                                            $hatalar_metin.=$i." satırındaki Uygulanma Durumu alanındaki değer Uygun Değil <br>";
                                        }
                                    }

                                }
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Uygulama Durumları Kontrol Ediliyor",30,1));
                                sleep(2);
                                for($i=3;$i<$num_rows;$i++)
                                {
                                    $hedef_durumu=guvenlik($datas[$i][6]);
                                    if(!empty($hedef_durumu))
                                    {
                                        if(!in_array($hedef_durumu,$uygulanma_durumlari))
                                        {
                                            $hatalar_metin.=$i." satırıdaki Hedeflenen Durum alanındaki değer uygun değil <br>";
                                        }
                                    }


                                }
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Hedef Durumları Kontrol Ediliyor",40,1));
                                sleep(2);
                                for($i=3;$i<$num_rows;$i++)
                                {
                                    $tedbir_no=guvenlik($datas[$i][0]);
                                    $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                    if(count($tedbirler_bilgi)>0)
                                    {
                                        $telafi_edici_kontrol=guvenlik($datas[$i][7]);
                                        if(!empty($telafi_edici_kontrol))
                                        {
                                            $telafi_edici_kontrol_kontrol=$db->listele("telafi_edici_kontrol","*","durum=? AND tanim=? AND tedbir_id=?",array(1,$telafi_edici_kontrol,$tedbirler_bilgi[0]["id"]));
                                            if(count($telafi_edici_kontrol_kontrol)==0)
                                            {
                                                $db->ekle("telafi_edici_kontrol","tanim,tedbir_id,durum,kayit_bilgi","?,?,?,?",array($telafi_edici_kontrol,$tedbirler_bilgi[0]["id"],1,$kayit_bilgi));
                                            }
                                        }

                                    }

                                }
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Telafi Edici Kontroller Oluşturuluyor",50,1));
                                sleep(2);


                                if($hatalar_metin=="")
                                {
                                    for($i=3;$i<$num_rows;$i++)
                                    {
                                        $tedbir_no=guvenlik($datas[$i][0]);
                                        $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_bilgi)>0)
                                        {
                                            $varlik_grubu_tedbir_bilgi= $db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND tedbir_id=? AND durum=?",array($_POST['denetim'],$_POST['varlik_grubu'],$tedbirler_bilgi[0]["id"],1));
                                            if(count($varlik_grubu_tedbir_bilgi)>0)
                                            {
                                                $varlik_grubu_mevcut_durum_analizi_kontrol=$db->listele("varlik_grubu_mevcut_durum_analizi","*","varlik_grubu_tedbir_id=? AND durum=?",array($varlik_grubu_tedbir_bilgi[0]["id"],1));
                                                if(count($varlik_grubu_mevcut_durum_analizi_kontrol)>0)
                                                {
                                                    $hatalar_metin.="Varlık grubunun  ".$tedbir_no." tedbir numarası için durum analizi yapılmıştır <br>";
                                                }
                                                else
                                                {
                                                    $telafi_id="";
                                                    if(!empty(guvenlik($datas[$i][7])))
                                                    {
                                                        $telafi_edici_kontrol_kontrol=$db->listele("telafi_edici_kontrol","*","durum=? AND tanim=? AND tedbir_id=?",array(1,$telafi_edici_kontrol,$tedbirler_bilgi[0]["id"]));
                                                        if(count($telafi_edici_kontrol_kontrol)>0)
                                                        {
                                                            $telafi_id=$telafi_edici_kontrol_kontrol[0]["id"];
                                                        }
                                                    }

                                                    $db->ekle("varlik_grubu_mevcut_durum_analizi","varlik_grubu_tedbir_id,uygulanma_durumu,aciklama,hedef_durum,telafi_edici_durum,calisma,durum,kayit_bilgi","?,?,?,?,?,?,?,?",array($varlik_grubu_tedbir_bilgi[0]["id"],guvenlik($datas[$i][4]),guvenlik($datas[$i][5]),guvenlik($datas[$i][6]),$telafi_id,guvenlik($datas[$i][8]),1,$kayit_id));
                                                }

                                            }
                                            else
                                            {
                                                $varlik_grubu_tedbir_bilgi= $db->ekle("varlik_grubu_tedbir","denetim_id,ana_grup_id,grup_id,tedbir_id,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST['denetim'],$_POST['varlik_anagrubu'],$_POST['varlik_grubu'],$tedbirler_bilgi[0]["id"],1,$kayit_id));
                                            }
                                        }

                                    }


                                }
                                if($hatalar_metin!="")
                                {
                                    echo $hatalar_metin;
                                }
                                else
                                {
                                    echo "Başarılı";
                                }

                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("İşlem tamamlandı",100,1));
                                sleep(2);
                            }
                            else
                            {
                                echo "Hata Var";
                            }

                        }
                            unlink('excel_dosya/'.$dosya_adi);
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;

            case 'ekc4_raporu':
                sleep(2);
    
                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $html="<h4 style='text-align: left;'>EK-C.4: REHBER UYGULAMA YOL HARİTASI BELİRLEME FORMU</h4>";
                $html.='<table>';
                $html.='<tr style="text-align: center">';
                $html.='<td><h4>İş Paketi No</h4></td><td><h4>İş Paketi Adı</h4></td><td><h4>İş Paketinin Kapsadığı Faaliyetler</h4></td><td colspan="2"><h4>İş Paketi Hedefleri</h4></td>';
                $html.='</tr>';
                $paket_hedef_bilgi=$db->listele("paket_hedef","paket_id","denetim_id=? AND durum=? GROUP BY paket_id",array($_POST["denetim_id"],1));
                if(count($paket_hedef_bilgi)>0)
                {
                    foreach($paket_hedef_bilgi as $hedef_blg)
                    {
                        $is_paketleri_bilgi=$db->listele("is_paketleri","*","id=?",array($hedef_blg["paket_id"]));
                        $paket_hedef_bilgi2=array("3.Ay","6.Ay","9.Ay","12.Ay","15.Ay","18.Ay","21.Ay","24.Ay");
                        if(count($paket_hedef_bilgi2)>0)
                        {
                           foreach($paket_hedef_bilgi2 as $hedef_blg2)
                            {
                                $paket_hedef_bilgi3=$db->listele("paket_hedef","*","denetim_id=? AND durum=? AND paket_id=? AND ay=?",array($_POST["denetim_id"],1,$hedef_blg["paket_id"],$hedef_blg2));
                                if(count($paket_hedef_bilgi3)>0)
                                {
                                      $hedefler_birlesik='';
                                    $html.='<tr>';
                                      foreach($paket_hedef_bilgi3 as $hedef_blg3)
                                    {
                                        $hedefler_birlesik.='<p>'.$hedef_blg3["hedef"].'</p>';
                                    }
                                    $html.='<td>'.$is_paketleri_bilgi[0]["paket_no"].'</td>';
                                    $html.='<td>'.$is_paketleri_bilgi[0]["paket_adi"].'</td>';
                                    $html.='<td>'.$is_paketleri_bilgi[0]["paket_faaliyet"].'</td>';
                                    $html.='<td>'.$hedef_blg2.'</td>';
                                    $html.='<td>'.$hedefler_birlesik.'</td>';
                                    $html.='</tr>';
    
                                }
                            }
                        }
                    }
                }
                $html.='</table>';
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-C4-yol_haritasi.pdf");
                echo "dokumanlar/EK-C4-yol_haritasi.pdf";
                break;
        case 'ilkharfbuyukyap':
           echo ucwords_tr(trim($_POST["metin"]));
            break;
            case 'ekc5_raporu':
                sleep(2);
    
                try {
                    require_once 'vendor2/autoload.php';
                    $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);
    
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                $html="<h4 style='text-align: left;'>EK-C.5: TELAFİ EDİCİ KONTROL KAYIT FORMU</h4>";
                $html.='<table>';
                $html.='<tr style="text-align: center">';
                $html.='<td colspan="2"><h4>TELAFİ EDİCİ KONTROLE YÖNELİK BİLGİ</h4></td><td><h4>AÇIKLAMA</h4></td>';
                $html.='</tr>';
    
                $telafi_edici_kontrol_bilgi=$db->listele("telafi_edici_kontrol","*","durum=?",array(1));
                if(count($telafi_edici_kontrol_bilgi)>0)
                {
                    $sira=1;
                    $asil_sira=0;
                    foreach($telafi_edici_kontrol_bilgi as $blg)
                    {
                        if($blg["id"]==$_POST["id"])
                        {
                            $asil_sira=$sira;
                        }
                        $sira++;
                    }
                }
                $sql='SELECT telafi_edici_kontrol.id,tedbirler.tedbir_no,tedbirler.tedbir_adi,telafi_edici_kontrol.tanim ,telafi_edici_kontrol.nitelik,telafi_edici_kontrol.tekrar_zaman_aralik,telafi_edici_kontrol.guvenlik_tedbir,telafi_edici_kontrol.riskler,telafi_edici_kontrol.gerekcesi,telafi_edici_kontrol.dogrulama_yontemi FROM telafi_edici_kontrol LEFT JOIN tedbirler ON tedbirler.id=telafi_edici_kontrol.tedbir_id WHERE telafi_edici_kontrol.id=?';
                $sorgu=$db->prepare($sql);
                $sorgu->execute(array($_POST["id"]));
                $telafi_edici_kontrol=$sorgu->fetchAll(PDO::FETCH_ASSOC);
                if(count($telafi_edici_kontrol)>0)
                {
                    $tanim=$telafi_edici_kontrol[0]["tanim"];
                    $nitelik=$telafi_edici_kontrol[0]["nitelik"];
                    $tekrar_zaman_aralik=$telafi_edici_kontrol[0]["tekrar_zaman_aralik"];
                    $tedbir_no=$telafi_edici_kontrol[0]["tedbir_no"];
                    $guvenlik_tedbir=$telafi_edici_kontrol[0]["guvenlik_tedbir"];
                    $riskler=$telafi_edici_kontrol[0]["riskler"];
                    $gerekcesi=$telafi_edici_kontrol[0]["gerekcesi"];
                    $dogrulama_yontemi=$telafi_edici_kontrol[0]["dogrulama_yontemi"];
    
                    $html.='<tr>';
                    $html.='<td><b>Telafi Edici Kontrolün Numarası</b></td><td><b>Telafi edici kontrole ait numara bilgisi</b></td><td>'.$asil_sira.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>Telafi Edici Kontrolün Tanımı</b></td><td>Güvenlik tedbir maddesi yerine uygulanan telafi edici kontrolün tanımının yapıldığı alan</td><td>'.$tanim.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>Telafi Edici Kontrolün Niteliği (Geçici / Kalıcı)</b></td><td>Telafi edici kontrolün geçici ya da kalıcı nitelikte olduğunun tanımlandığı alan</td><td>'.$nitelik.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>Telafi Edici Kontrolün Geçici Olması Durumunda Planlanan Uygulama Zaman Aralığı</b></td><td>Telafi edici kontrolün geçici nitelikte olması durumunda, kontrolün planlanan uygulama zaman aralığı</td><td>'.$tekrar_zaman_aralik.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>İlişkili Güvenlik Tedbiri Madde Numarası</b></td><td>Telafi edici kontrolün hangi güvenlik tedbiri yerine uygulanacağının tanımlandığı alan</td><td>'.$tedbir_no.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>İlişkili Güvenlik Tedbiri Gereklilikleri</b></td><td>Telafi edici kontrolün ilişkili olduğu güvenlik tedbir maddesinin gerekliliklerinin tanımlandığı alan</td><td>'.$guvenlik_tedbir.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>İlişkili Güvenlik Tedbirinin Uygulanamamasından Kaynaklanan Riskler</b></td><td>Güvenlik tedbir maddesinin uygulanmaması durumunda ortaya çıkacak risklere yönelik açıklamaların yapıldığı alan</td><td>'.$riskler.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>İlişkili Güvenlik Tedbirinin Uygulanamamasının Gerekçeleri</b></td><td>Güvenlik tedbir maddesinin mevcut durumda uygulanamamasının nedenlerinin, uygulama kısıtlarının ve gerekçelerinin tanımlandığı alan</td><td>'.$gerekcesi.'</td>';
                    $html.='</tr>';
                    $html.='<tr>';
                    $html.='<td><b>Telafi Edici Kontrolün Doğrulama Yöntemi</b></td><td>Telafi edici kontrolün etkinliği ve yeterliliğine yönelik yapılan doğrulama ve test faaliyetlerinin açıklandığı alan</td><td>'.$dogrulama_yontemi.'</td>';
                    $html.='</tr>';
                }
                $html.='</table>';
    
                $mpdf->use_kwt = true;
                $mpdf->shrink_tables_to_fit = 1;
                $mpdf->setFooter('{PAGENO}');
                $mpdf->WriteHTML($html);
                $mpdf->Output("dokumanlar/EK-C5-telafi_edici_kontrol.pdf");
                echo "dokumanlar/EK-C5-telafi_edici_kontrol.pdf";
                break;
        case 'excel_ankete_katilimci_ekle':
            if((!empty($_FILES["excel_dosya"]["name"])) && !empty($_POST["anket"]) && (!yasakli_kontrol($_FILES["excel_dosya"]["name"])))
            {
                /* Dosya Adını Düzeltme Fonksiyonu */
                // Yüklenen dosya adındaki türkçe karakterleri değiştirir
                function renamefile($filename) {
                    $find = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
                    $replace = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
                    $filename = strtolower(str_replace($find, $replace, $filename)); // str_replace() ile türkçe karakterleri değiştiriyoruz. strtolower() ile büyük harfleri küçük harfe dönüştürüyoruz.
                    $filename = str_replace(' ', '-', $filename); // str_replace() fonksiyonu ile boşlukları - yapıyoruz.
                    return $filename;
                }
                /* Dosya Adını Düzeltme Fonksiyonu */
                $uploadfolder = 'excel_dosya'; // Dosyanın yükleneceği klasörü yolunu yazıyoruz.
                $file = $_FILES['excel_dosya'];
                $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                $url_decode = urldecode($file['name']);

                $new_name=explode(".",$url_decode);
                $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                if (in_array($file['type'], $formats)) {
                    // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                    $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);
                    move_uploaded_file($file['tmp_name'], $upload_file);
                    $filename = $rand.'.'.end($new_name);
                    if(move_uploaded_file($file['tmp_name'], $upload_file))
                    {
                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse($upload_file))
                        {
                            $sheets = $xlsx->sheetNames();

                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $baslik_dizi=array("Sıra","Varlık Alt Grubu","Katılımcı","Görevi / Unvanı","Birimi / Kurumu","İrtibat","Tarih");
                            $hata_dizi=array();
                            $hata_dizi_sira=0;
                            if($num_cols==7)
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
                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                            $hata_dizi_sira++;

                                        }

                                    }

                                }

                            }
                            else
                            {
                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                $hata_dizi_sira++;
                            }

                            if(count($hata_dizi)==0)
                            {
                                $hatalar=array();

                                for($i=1;$i<$num_rows;$i++)
                                {
                                    if(empty($datas[$i][1]) || empty($datas[$i][2]) || empty($datas[$i][3]) || empty($datas[$i][4]) || empty($datas[$i][5]) || empty($datas[$i][6]))
                                    {
                                        $hatalar[]=$datas[$i][0]." sıra numarasında boş alanlar bulunmaktadır.";
                                    }
                                }
                                if(count($hatalar)==0)
                                {
                                    $uyarilar="";
                                    $sss="";
                                    $kayit_id=kayit_bilgi_getir($db);
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_adi=? AND durum=?",array(trim(guvenlik($datas[$i][1])),1));
                                        if(count($varlik_alt_gruplari_bilgi)>0)
                                        {
                                            $varlik_alt_grup_id=$varlik_alt_gruplari_bilgi[0]["id"];
                                            $anket_bilgi_kontrol= $db->listele("anket_bilgi","*","anket_id=? AND varlik_grubu_id=? AND katilimci=? AND durum=?",array($_POST["anket"],$varlik_alt_grup_id,trim(guvenlik($datas[$i][2])),1));
                                            if(count($anket_bilgi_kontrol)==0)
                                            {
                                                $db->ekle("anket_bilgi","anket_id,varlik_grubu_id,katilimci,gorev,birim,irtibat,tarih,kayit_bilgi,durum","?,?,?,?,?,?,?,?,?",
                                                    array($_POST["anket"],$varlik_alt_grup_id,guvenlik($datas[$i][2]),guvenlik($datas[$i][3]),guvenlik($datas[$i][4]),guvenlik($datas[$i][5]),guvenlik($datas[$i][6]),$kayit_id,1));
                                                $uyarilar.="<p style='font-weight: bold'>".$datas[$i][0]." sıra numaralı katılımcı kayıt edildi.</p>";
                                            }
                                            else
                                            {
                                                $uyarilar.="<p style='color:red'>".$datas[$i][0]." sıra numaralı katılımcı kayıtlıdır.</p>";
                                            }
                                        }
                                        else
                                        {
                                            $uyarilar.="<p style='color:orangered'>".$datas[$i][0]." sıra numaralı varlık alt grubu bulunamamıştır.</p>";
                                        }


                                    }
                                    echo $uyarilar;

                                }
                                else
                                {
                                    $hatalar_metin="";
                                    foreach($hatalar as $hata)
                                    {
                                        $hatalar_metin.="<p>".$hata."</p>";
                                    }
                                    echo $hatalar_metin;
                                }


                            }
                            else
                            {
                                $hatalar_metin="";
                                foreach($hata_dizi as $hata)
                                {
                                    $hatalar_metin.="<p>".$hata."</p>";
                                }
                                echo $hatalar_metin;
                            }



                            unlink($upload_file);

                        }
                        unlink($upload_file);
                    }

                }
                else
                {
                    echo '<div class="alert alert-danger"><strong>Hata.!</strong> Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                }

            }
            else
            {
                echo "Tüm alanları seçiniz";
            }
            break;

        case 'excel_varlik_tedbir_atama':
            if(isset($_FILES['excel_dosya']['name']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {
                $hatalar_metin="";
                $hatalar_metin="";
                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Başladı",1,1));
                $izinverilenler=array("xls"=>'application/vnd.ms-excel',"xlsx"=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                $izin_verilen_boyut=4*1024*1024;
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    echo "Boyutu Büyük";
                }
                else
                {
                    if(in_array($_FILES['excel_dosya']['type'],$izinverilenler))
                    {
                        $s=0;
                        $uzanti=array_search($_FILES['excel_dosya']['type'],$izinverilenler);

                        do{
                            $dosya_adi=uniqid().'.'.$uzanti;
                            $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                            if(count($dosya_isimleri)==0)
                            {
                                $s1=1;
                            }
                        }
                        while($s=0);
                        if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                        {
                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $oran_artis=100/count($sheets);
                                $oran=0;



                                $kayit_id=kayit_bilgi_getir($db);
                                $deg_id=deg_bilgi_getir($db);
                                foreach ($sheets as $sheetindex=>$sheet)
                                {
                                    $oran+=(int)$oran_artis;
                                    $dim = $xlsx->dimension($sheetindex);
                                    $num_cols = $dim[0];//tablo başlığı sütunlar
                                    $num_rows = $dim[1];//satırlar
                                    $datas = $xlsx->rows($sheetindex);

                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array(($sheetindex+1).' sıradaki varlık grubu için tedbirler oluşturuluyor',$oran,1));
                                    sleep(2);
                                    $ana_sira=0;

                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $tedbir_no=guvenlik($datas[$i][2]);
                                        $varlik_grubu_no=guvenlik($datas[$i][1]);

                                        $tedbirler_kontrol=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        $varlik_grubu_kontrol=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));
                                        if(count($tedbirler_kontrol)>0 && count($varlik_grubu_kontrol)>0)
                                        {
                                            $varlik_grup_id=$varlik_grubu_kontrol[0]["id"];
                                            $varlik_ana_grup_id=$varlik_grubu_kontrol[0]["ana_grup_id"];
                                           $tedbir_id= $tedbirler_kontrol[0]["id"];
                                            $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND tedbir_id=? AND durum=?",array($_POST["denetim"],$varlik_grup_id,$tedbir_id,1));
                                            if(count($varlik_grubu_tedbir_kontrol)==0)
                                            {
                                                $snc_ekle=$db->ekle("varlik_grubu_tedbir","denetim_id,ana_grup_id,grup_id,tedbir_id,durum,kayit_bilgi","?,?,?,?,?,?",array($_POST["denetim"],$varlik_ana_grup_id,$varlik_grup_id,$tedbir_id,1,$kayit_id));
                                            }
                                            else
                                            {
                                                $hatalar_metin.='<p>'.$sheet.' sayfasında '.$datas[$i][0]." sıra nolu varlık grubuna tedbir atanmıştır. + </p><br>";
                                            }



                                        }
                                        else
                                        {
                                            if(count($tedbirler_kontrol)==0)
                                            {
                                                $hatalar_metin.='<p style="color:red;">'.$datas[$i][0].' ) '.$tedbir_no.' tedbir numarası bulunamadı.</p><br>';
                                            }
                                            if(count($varlik_grubu_kontrol)==0)
                                            {
                                                $hatalar_metin.='<p style="color:red;">'.$datas[$i][0].' ) '.$varlik_grubu_no.' varlık grubu numarası bulunamadı</p><br>';
                                            }

                                        }

                                        if(empty($tedbir_no))
                                        {
                                            $hatalar_metin.='<p>'.$datas[$i][0].' sıra nolu Tedbir No alanı boş olamaz. </p> ';
                                        }
                                    }

                                }
                                $oran=100;
                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array('Varlık Gruplarına tedbirler atandı',$oran,1));
                                sleep(2);
                                $hatalar_metin.='<p> İşlem Başarıyla tamamlandı. </p> ';
                                echo $hatalar_metin;
                            }
                            unlink('excel_dosya/'.$dosya_adi);
                        }

                    }
                    else
                    {
                        echo "Uygun Değil";
                    }
                }



            }
            break;

        case 'is_paketi':
            if(!empty($_FILES["excel_dosya"]["name"])){
                /* Dosya Adını Düzeltme Fonksiyonu */
                // Yüklenen dosya adındaki türkçe karakterleri değiştirir
                function renamefile($filename) {
                    $find = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
                    $replace = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
                    $filename = strtolower(str_replace($find, $replace, $filename)); // str_replace() ile türkçe karakterleri değiştiriyoruz. strtolower() ile büyük harfleri küçük harfe dönüştürüyoruz.
                    $filename = str_replace(' ', '-', $filename); // str_replace() fonksiyonu ile boşlukları - yapıyoruz.
                    return $filename;
                }
                /* Dosya Adını Düzeltme Fonksiyonu */
                $uploadfolder = 'excel_dosya'; // Dosyanın yükleneceği klasörü yolunu yazıyoruz.
                $file = $_FILES['excel_dosya'];
                $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                $url_decode = urldecode($file['name']);

                $new_name=explode(".",$url_decode);
                $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                if (in_array($file['type'], $formats)) {
                    // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                    $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);

                    $filename = $rand.'.'.end($new_name);
                    if(move_uploaded_file($file['tmp_name'], $upload_file))
                    {
                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse($upload_file))
                        {
                            $sheets = $xlsx->sheetNames();

                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $baslik_dizi=array("Sıra","Paket No","İş Paketi Adı","İş Paketinin Kapsadığı Faaliyetler");
                            $hata_dizi=array();
                            $hata_dizi_sira=0;
                            if($num_cols==4)
                            {
                                foreach($datas[0] as $col)
                                {
                                    if(!empty(trim($col)))
                                    {
                                        if(!in_array(trim($col),$baslik_dizi))
                                        {
                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                            $hata_dizi_sira++;

                                        }

                                    }


                                }

                            }
                            else
                            {
                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                $hata_dizi_sira++;
                            }

                            if(count($hata_dizi)==0)
                            {
                                $hatalar=array();

                                for($i=1;$i<$num_rows;$i++)
                                {
                                    if(empty($datas[$i][1]) || empty($datas[$i][2]))
                                    {
                                        $hatalar[]=$datas[$i][0]." sıra numarasında boş alanlar bulunmaktadır.";
                                    }
                                }
                                if(count($hatalar)==0)
                                {
                                    $uyarilar="";
                                    $sss="";
                                    $kayit_id=kayit_bilgi_getir($db);
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $is_paketleri_bilgi=$db->listele("is_paketleri","*","(paket_adi=? OR paket_no=?) AND durum=?",array(trim(guvenlik($datas[$i][2])),trim(guvenlik($datas[$i][1])),1));
                                        if(count($is_paketleri_bilgi)==0)
                                        {
                                            $db->ekle("is_paketleri","paket_no,paket_adi,paket_faaliyet,kayit_bilgi,durum","?,?,?,?,?",
                                                array(trim(guvenlik($datas[$i][1])),trim(guvenlik($datas[$i][2])),trim(guvenlik($datas[$i][3])),$kayit_id,1));
                                            $uyarilar.="<p style='font-weight: bold'>".$datas[$i][0]." sıra numaralı iş paketi kayıt edildi.</p>";
                                        }
                                        else
                                        {
                                            $uyarilar.="<p style='color:orangered'>".$datas[$i][0]." sıra numaralı iş paketi kayıtlıdır.</p>";
                                        }


                                    }
                                    echo $uyarilar;

                                }
                                else
                                {
                                    $hatalar_metin="";
                                    foreach($hatalar as $hata)
                                    {
                                        $hatalar_metin.="<p>".$hata."</p>";
                                    }
                                    echo $hatalar_metin;
                                }


                            }
                            else
                            {
                                $hatalar_metin="";
                                foreach($hata_dizi as $hata)
                                {
                                    $hatalar_metin.="<p>".$hata."</p>";
                                }
                                echo $hatalar_metin;
                            }



                            unlink($upload_file);

                        }
                        unlink($upload_file);
                    }

                }
                else
                {
                    echo '<div class="alert alert-danger"><strong>Hata.!</strong> Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                }

            }
            else
            {
                echo "Tüm alanları seçiniz";
            }
            break;
        case 'is_paketi_hedef':
            if(!empty($_FILES["excel_dosya"]["name"]) && !yasakli_kontrol($_FILES["excel_dosya"]["name"])){
                /* Dosya Adını Düzeltme Fonksiyonu */
                // Yüklenen dosya adındaki türkçe karakterleri değiştirir
                function renamefile($filename) {
                    $find = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '-');
                    $replace = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', ' ');
                    $filename = strtolower(str_replace($find, $replace, $filename)); // str_replace() ile türkçe karakterleri değiştiriyoruz. strtolower() ile büyük harfleri küçük harfe dönüştürüyoruz.
                    $filename = str_replace(' ', '-', $filename); // str_replace() fonksiyonu ile boşlukları - yapıyoruz.
                    return $filename;
                }
                /* Dosya Adını Düzeltme Fonksiyonu */
                $uploadfolder = 'excel_dosya'; // Dosyanın yükleneceği klasörü yolunu yazıyoruz.
                $file = $_FILES['excel_dosya'];
                $formats = array("application/xlsx","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

                $url_decode = urldecode($file['name']);

                $new_name=explode(".",$url_decode);
                $rand = time(); // Random bir değer atamak için burada zamanı alıyoruz.

                if (in_array($file['type'], $formats)) {
                    // Yüklemek istenilen dosyanın izin verilen dosya formatlarına uygunluğunu kontrol ediyoruz.
                    $upload_file = $uploadfolder.'/'.$rand.'.'.end($new_name);

                    $filename = $rand.'.'.end($new_name);
                    if(  move_uploaded_file($file['tmp_name'], $upload_file))
                    {
                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse($upload_file))
                        {
                            $sheets = $xlsx->sheetNames();

                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $baslik_dizi=array("Sıra","Paket No","3.Ay","6.Ay","9.Ay","12.Ay","15.Ay","18.Ay","21.Ay","24.Ay");
                            $hata_dizi=array();
                            $hata_dizi_sira=0;
                            if($num_cols==10)
                            {
                                foreach($datas[0] as $col)
                                {
                                    if(!empty(trim($col)))
                                    {
                                        if(!in_array(trim($col),$baslik_dizi))
                                        {
                                            $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> sütun başlıkları istenilen formata uygun değil.</div>';
                                            $hata_dizi_sira++;

                                        }

                                    }


                                }

                            }
                            else
                            {
                                $hata_dizi[$hata_dizi_sira]= '<div class="alert alert-danger"><strong>Hata.!</strong> Dosya formatı uygun değil.</div>';
                                $hata_dizi_sira++;
                            }

                            if(count($hata_dizi)==0)
                            {
                                $hatalar=array();

                                for($i=1;$i<$num_rows;$i++)
                                {
                                    if(empty($datas[$i][1]))
                                    {
                                        $hatalar[]=$datas[$i][0]." sıra numarasında boş alanlar bulunmaktadır.";
                                    }
                                }
                                if(count($hatalar)==0)
                                {
                                    $uyarilar="";
                                    $sss="";
                                    $kayit_id=kayit_bilgi_getir($db);
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $is_paketleri_bilgi=$db->listele("is_paketleri","*","paket_no=?",array(trim(guvenlik($datas[$i][1]))));
                                        if(count($is_paketleri_bilgi)>0)
                                        {
                                            $paket_id=$is_paketleri_bilgi[0]["id"];
                                            $denetim=$_POST["denetim"];
                                            $sira_no=$datas[$i][0];
                                            $ay='3.Ay';
                                            $hedef=trim(guvenlik($datas[$i][2]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='6.Ay';
                                            $hedef=trim(guvenlik($datas[$i][3]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='9.Ay';
                                            $hedef=trim(guvenlik($datas[$i][4]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='12.Ay';
                                            $hedef=trim(guvenlik($datas[$i][5]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='15.Ay';
                                            $hedef=trim(guvenlik($datas[$i][6]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='18.Ay';
                                            $hedef=trim(guvenlik($datas[$i][7]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='21.Ay';
                                            $hedef=trim(guvenlik($datas[$i][8]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                            $ay='24.Ay';
                                            $hedef=trim(guvenlik($datas[$i][9]));
                                            if(!empty($hedef))
                                            {
                                                $uyarilar.=is_paket_hedefi_kayit($db,$hedef,$ay,$paket_id,$denetim,$kayit_id,$sira_no);
                                            }

                                        }
                                        else
                                        {
                                            $uyarilar.="<p style='color:orangered'>".$datas[$i][0]." sıra numaralı iş paketi kayıtlı değildir.</p>";
                                        }


                                    }
                                    echo $uyarilar;

                                }
                                else
                                {
                                    $hatalar_metin="";
                                    foreach($hatalar as $hata)
                                    {
                                        $hatalar_metin.="<p>".$hata."</p>";
                                    }
                                    echo $hatalar_metin;
                                }


                            }
                            else
                            {
                                $hatalar_metin="";
                                foreach($hata_dizi as $hata)
                                {
                                    $hatalar_metin.="<p>".$hata."</p>";
                                }
                                echo $hatalar_metin;
                            }





                        }
                        unlink($upload_file);
                    }

                }
                else
                {
                    echo '<div class="alert alert-danger"><strong>Hata.!</strong> Yanlış Dosya Formatı veya boyut sınırı aşıyor.</div>'; // Eğer dosya formatı izin verdiğimiz formatlara uygun değilse hata mesajını ekrana yazdırıyoruz.
                }

            }
            else
            {
                echo "Tüm alanları seçiniz";
            }
            break;

        case 'varlik_olustur':
            $donck="";
            if(!empty($_POST["ana_grup_id"]) && !empty($_POST["grup_id"])  && !empty($_POST["varlik"]) && !empty($_POST["gizlilik"]) && $_POST["gizlilik"]>0 && $_POST["gizlilik"]<6 && !empty($_POST["butunluk"]) && $_POST["butunluk"]>0 && $_POST["butunluk"]<6 && !empty($_POST["erisilebilirlik"]) && $_POST["erisilebilirlik"]>0 && $_POST["erisilebilirlik"]<6)
            {
                $varlik_id=md5($_POST["ana_grup_id"].$_POST["grup_id"].$_POST["varlik"]);
                $kontrol=$db->listele("varlik","*","varlik_id=? AND durum=?",array($varlik_id,1));
                if(count($kontrol)>0)
                {
                    echo $_POST["varlik"].' Varlığı kayıtlıdır. ';
                }
                else
                {
                    $alanlar='';
                    $degerler=array();
                    $fake='';
                    $varlik_degeri=max(array($_POST["gizlilik"],$_POST["butunluk"],$_POST["erisilebilirlik"]));
                    $sira=0;
                    foreach($_POST as $postkey=>$postval)
                    {

                        if($sira==0)
                        {
                            $alanlar=$postkey;
                            $fake='?';
                        }
                        else
                        {
                            $alanlar.=','.$postkey;
                            $fake.=',?';
                        }
                        $degerler[]=guvenlik($postval);
                        $sira++;
                    }
                    $alanlar.=',varlik_id,varlik_degeri,kayit_bilgi,durum';
                    $fake.=',?,?,?,?';
                    $degerler[]=$varlik_id;
                    $degerler[]= $varlik_degeri;
                    $degerler[]= 1;
                    $degerler[]= 1;
                    $alanlar_dizi=explode(',',$alanlar);
                    $fake_dizi=explode(',',$fake);


                      echo $db->ekle('varlik',$alanlar,$fake,$degerler);


                }

            }
            else
            {
                echo 'Ana Grup,Grup,Varlık,Gizlilik,Bütünlük,Erişilebilirlik alanları zorunludur ';
            }


            break;
        case 'varlik_guncelle':
            $donck="";

            if(isset($_POST["id"]) && is_numeric($_POST["id"]) && !empty($_POST["ana_grup_id"]) && !empty($_POST["grup_id"])  && !empty($_POST["varlik"]) && !empty($_POST["gizlilik"]) && $_POST["gizlilik"]>0 && $_POST["gizlilik"]<6 && !empty($_POST["butunluk"]) && $_POST["butunluk"]>0 && $_POST["butunluk"]<6 && !empty($_POST["erisilebilirlik"]) && $_POST["erisilebilirlik"]>0 && $_POST["erisilebilirlik"]<6)
            {
                $varlik_id=md5($_POST["ana_grup_id"].$_POST["grup_id"].$_POST["varlik"]);
                $kontrol=$db->listele("varlik","*","varlik_id=? AND durum=? AND id<>?",array($varlik_id,1,$_POST["id"]));
                if(count($kontrol)>0)
                {
                    echo $_POST["varlik"].' Varlığı kayıtlıdır. ';
                }
                else
                {
                    $alanlar='';
                    $degerler=array();

                    $varlik_degeri=max(array($_POST["gizlilik"],$_POST["butunluk"],$_POST["erisilebilirlik"]));
                    $sira=0;
                    foreach($_POST as $postkey=>$postval)
                    {

                        if($sira==0)
                        {
                            $alanlar=$postkey.'=?';

                        }
                        else
                        {
                            $alanlar.=','.$postkey.'=?';

                        }
                        $degerler[]=guvenlik($postval);
                        $sira++;
                    }
                    $alanlar.=',varlik_id=?,varlik_degeri=?,deg_bilgi=?,durum=?';
                    $degerler[]=$varlik_id;
                    $degerler[]= $varlik_degeri;
                    $degerler[]= deg_bilgi_getir($db);
                    $degerler[]= 1;
                    $degerler[]= $_POST["id"];
                    echo $db->guncelle('varlik',$alanlar,$degerler,'id=?');


                }

            }
            else
            {
                echo 'Ana Grup,Grup,Varlık,Gizlilik,Bütünlük,Erişilebilirlik alanları zorunludur ';
            }


            break;

        case 'varlik_grubu_guncelle':
            if($_POST["ust_grupp"]!=-1 && !empty($_POST["anagrup_id"]) && !empty($_POST["grup_adi"]) && !empty($_POST["grup_no"]))
            {
                $grup_adi=guvenlik($_POST["grup_adi"]);
                $grup_no=guvenlik($_POST["grup_no"]);

                $varlik_alt_gruplari_kontrol=$db->listele("varlik_alt_gruplari","*"," (grup_adi=? OR grup_no=?) AND durum=? AND id<>?",array($grup_adi,$grup_no,1,$_POST["id"]));
                if(count($varlik_alt_gruplari_kontrol)==0)
                {
                    $kayit_id= deg_bilgi_getir($db);

                    $db->guncelle("varlik_alt_gruplari","grup_adi=?,ust_grup_id=?,ana_grup_id=?,deg_bilgi=?,grup_no=?",
                        array($grup_adi,$_POST["ust_grupp"],$_POST["anagrup_id"],$kayit_id,$grup_no,$_POST["id"]),'id=?');

                    echo "1";
                }
                else
                {
                    echo "Grup No veya Grup Adı kayıtlıdır!";
                }

            }
            else
            {
                echo "Tüm alanları doldurunuz";
            }
            break;
        case 'tedbir_etkinlik_durumu_excel':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['denetim']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==8)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);


                                for($i=2;$i<$num_rows;$i++)
                                {
                                    $ana_varlik_no=guvenlik($datas[$i][0]);
                                    $anavarlik_id='';
                                    $varlik_grubu_no=guvenlik($datas[$i][1]);
                                    if(empty($ana_varlik_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Varlık Grubu Ana Başlığı No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","baslik_no=? AND durum=?",array($ana_varlik_no,1));
                                        if(count($varlik_ana_grup_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$ana_varlik_no." Varlık Grubu Ana Başlığı  numarası bilinmiyor +";
                                        }
                                        else
                                        {
                                            $anavarlik_id=$varlik_ana_grup_bilgi[0]["id"];
                                        }

                                    }
                                    if(empty($varlik_grubu_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Varlık Grubu No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));
                                        if(count($varlik_alt_gruplari_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$varlik_grubu_no." Varlık Grubu No bilinmiyor +";
                                        }
                                        else
                                        {
                                            if($anavarlik_id!=$varlik_alt_gruplari_bilgi[0]["ana_grup_id"])
                                            {
                                                $hatalar_metin.=($i+1)." satırında ".$varlik_grubu_no." Varlık Grubu No  Varlık Grubu Ana Başlığı altında değildir. +";
                                            }
                                        }
                                    }
                                    $tedbir_no=guvenlik($datas[$i][2]);
                                    if(empty($tedbir_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Tedbir No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$tedbir_no." tedbir numarası bilinmiyor +";
                                        }

                                    }

                                    $uygulanma_durumu_dizi=array('Uygulandı', 'Kısmen Uygulandı', 'Çoğunlukla Uygulandı', 'Telafi Edici Kontrol Uygulandı', 'Uygulanmadı', 'Uygulanabilir Değil');
                                    $tedbir_uygulanma_durumu=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][3]));
                                    if(!in_array($tedbir_uygulanma_durumu,$uygulanma_durumu_dizi))
                                    {
                                        $hatalar_metin.=($i+1)." satırında ".$tedbir_uygulanma_durumu." tedbir uygulanma durumu bilinmiyor +";
                                    }

                                    $telafi_edici_kontrol=guvenlik($datas[$i][4]);
                                    if(!empty($telafi_edici_kontrol))
                                    {
                                        $telafi_edici_kontrol_dizi=explode(',',$telafi_edici_kontrol);
                                        if(count($telafi_edici_kontrol_dizi)>0)
                                        {
                                            $total_kar=0;
                                            foreach($telafi_edici_kontrol_dizi as $telafi_edici_kontrol_dizi)
                                            {

                                                $total_kar+=strlen($telafi_edici_kontrol);

                                            }
                                            if($total_kar>25)
                                            {
                                                $hatalar_metin.=($i+1)." satırı ".$total_kar." karakterden oluşmaktadır.25 karakterden fazla olmamalıdır+";

                                            }
                                        }

                                    }
                                    $tedbir_etkinlik_durumu_dizi=array('Etkin', 'Kısmen Etkin', 'Etkin Değil');
                                    $tedbir_etkinlik_durumu=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                    if(!in_array($tedbir_etkinlik_durumu,$tedbir_etkinlik_durumu_dizi))
                                    {
                                        $hatalar_metin.=($i+1)." satırında ".$tedbir_etkinlik_durumu." tedbir uygulanma durumu bilinmiyor +";
                                    }

                                    $calisma_formu=guvenlik($datas[$i][7]);
                                    if(!empty($calisma_formu))
                                    {
                                        $calisma_formu_dizi=explode(',',$calisma_formu);
                                        if(count($calisma_formu_dizi)>0)
                                        {
                                            $total_kar1=0;
                                            foreach($calisma_formu_dizi as $cfd)
                                            {

                                                $total_kar1+=strlen($cfd);

                                            }
                                            if($total_kar1>25)
                                            {
                                                $hatalar_metin.=($i+1)." satırı ".$total_kar1." karakterden oluşmaktadır.25 karakterden fazla olmamalıdır+";

                                            }
                                        }

                                    }
                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır kontrolü Tamamlandı',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='8 adet sütun olmalıdır. +';
                            }

                        }
                        unlink('excel_dosya/'.$dosya_adi);
                    }
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'tedbir_etkinlik_durumu_excel_kaydet':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['denetim']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==8)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);


                                for($i=2;$i<$num_rows;$i++)
                                {
                                    $ana_varlik_no=guvenlik($datas[$i][0]);
                                    $anavarlik_id=0;
                                    $tedbir_id=0;
                                    $tedbirin_uygulanma_durumu='';
                                    $varlik_grubu_no=guvenlik($datas[$i][1]);
                                    if(!empty($ana_varlik_no))
                                        {
                                            $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","baslik_no=? AND durum=?",array($ana_varlik_no,1));
                                            if(count($varlik_ana_grup_bilgi)>0)
                                            {
                                                $anavarlik_id=$varlik_ana_grup_bilgi[0]["id"];
                                            }
                                        }

                                    if(!empty($varlik_grubu_no))
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=? AND ana_grup_id=?",array($varlik_grubu_no,1,$anavarlik_id));
                                        if(count($varlik_alt_gruplari_bilgi)>0)
                                        {
                                            $alt_varlik_id=$varlik_alt_gruplari_bilgi[0]["id"];
                                        }
                                    }
                                    $tedbir_no=guvenlik($datas[$i][2]);
                                    if(!empty($tedbir_no))
                                    {
                                        $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_bilgi)>0)
                                        {
                                          $tedbir_id=$tedbirler_bilgi[0]["id"];
                                        }

                                    }

                                    $uygulanma_durumu_dizi=array('Uygulandı', 'Kısmen Uygulandı', 'Çoğunlukla Uygulandı', 'Telafi Edici Kontrol Uygulandı', 'Uygulanmadı', 'Uygulanabilir Değil');
                                    $tedbir_uygulanma_durumu=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][3]));
                                    if(in_array($tedbir_uygulanma_durumu,$uygulanma_durumu_dizi))
                                    {
                                        $tedbirin_uygulanma_durumu=$tedbir_uygulanma_durumu;
                                    }

                                    $telafi_edici_kontrol=guvenlik($datas[$i][4]);
                                    $telafi_edici_kontrol_no='';
                                    if(!empty($telafi_edici_kontrol))
                                    {
                                        $telafi_edici_kontrol_dizi=explode(',',$telafi_edici_kontrol);

                                        if(count($telafi_edici_kontrol_dizi)>0)
                                        {
                                            $total_kar=0;
                                            $sr=0;
                                            foreach($telafi_edici_kontrol_dizi as $telafi_edici_kontroll)
                                            {
                                                $total_kar+=strlen($telafi_edici_kontroll);
                                                if($total_kar<=25)
                                                {
                                                    if($sr==0)
                                                    {
                                                        $telafi_edici_kontrol_no=$telafi_edici_kontroll;
                                                    }
                                                    else
                                                    {
                                                        $telafi_edici_kontrol_no.=','.$telafi_edici_kontroll;
                                                    }
                                                    $sr++;


                                                 }
                                            }

                                        }

                                    }
                                    $tedbir_etkinlik_durumu_dizi=array('Etkin', 'Kısmen Etkin', 'Etkin Değil');
                                    $tedbir_etkinlik_durumu=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                    if(in_array($tedbir_etkinlik_durumu,$tedbir_etkinlik_durumu_dizi))
                                    {
                                        $tedbirin_etkinlik_durumu=$tedbir_etkinlik_durumu;
                                    }


                                    $denetim_yontemi=guvenlik($datas[$i][6]);
                                    $denetim_yontemi_brlsk='';
                                    $denetim_yontemi_dizi=explode(';',$denetim_yontemi);
                                    $sr3=0;
                                    foreach($denetim_yontemi_dizi as $denetim_yontm_elemani)
                                    {
                                        if(!empty($denetim_yontm_elemani))
                                        {
                                            if($sr3==0)
                                            {
                                                $denetim_yontemi_brlsk=  Transliterator::create('tr-title')->transliterate($denetim_yontm_elemani);
                                            }
                                            else
                                            {
                                                $denetim_yontemi_brlsk.=';'.Transliterator::create('tr-title')->transliterate($denetim_yontm_elemani);
                                            }
                                            $sr3++;
                                        }
                                    }



                                    $calisma_formu=guvenlik($datas[$i][7]);
                                    $calisma_formu_no='';


                                    if(!empty($calisma_formu))
                                    {
                                        $calisma_formu_dizi=explode(',',$calisma_formu);

                                        if(count($calisma_formu_dizi)>0)
                                        {
                                            $total_kar2=0;
                                            $sr2=0;
                                            foreach($calisma_formu_dizi as $calisma_formuu)
                                            {
                                                $total_kar2+=strlen($calisma_formuu);
                                                if($total_kar<=25)
                                                {
                                                    if($sr2==0)
                                                    {
                                                        $calisma_formu_no=$calisma_formuu;
                                                    }
                                                    else
                                                    {
                                                        $calisma_formu_no.=','.$calisma_formuu;
                                                    }
                                                    $sr2++;

                                                }
                                            }

                                        }

                                    }


                                    $varlik_grubu_tedbir_kontrol=$db->listele('varlik_grubu_tedbir','*','denetim_id=? AND ana_grup_id=? AND grup_id=? AND tedbir_id=? AND durum=?',array($_POST["denetim"],$anavarlik_id,$alt_varlik_id,$tedbir_id,1));

                                    if(count($varlik_grubu_tedbir_kontrol)==0)
                                    {
                                        $db->ekle('varlik_grubu_tedbir',
                                            'denetim_id,ana_grup_id,grup_id,tedbir_id,durum,kayit_bilgi',
                                            '?,?,?,?,?,?',
                                            array($_POST["denetim"],$anavarlik_id,$alt_varlik_id,$tedbir_id,1,$kayit_bilgi)
                                        );
                                    }
                                    $tedbir_etkinlik_durumu_kontrol=$db->listele('tedbir_etkinlik_durumu','*','denetim_id=? AND ana_grup_id=? AND varlik_grup_id=? AND tedbir_id=? AND durum=?',array($_POST["denetim"],$anavarlik_id,$alt_varlik_id,$tedbir_id,1));
                                    if(count($tedbir_etkinlik_durumu_kontrol)==0)
                                    {
                                        $db->ekle('tedbir_etkinlik_durumu',
                                            'denetim_id,ana_grup_id,varlik_grup_id,tedbir_id,tedbirin_uygulanma_durumu,telafi_edici_kontrol_no,tedbirin_etkinlik_durumu,denetim_yontemleri,calisma_formu_no,durum,kayit_bilgi',
                                            '?,?,?,?,?,?,?,?,?,?,?',
                                            array($_POST["denetim"],$anavarlik_id,$alt_varlik_id,$tedbir_id,$tedbirin_uygulanma_durumu,$telafi_edici_kontrol_no,$tedbirin_etkinlik_durumu,$denetim_yontemi_brlsk,$calisma_formu_no,1,$kayit_bilgi)
                                        );
                                       $sorular= $db->listele('denetim_soru','*','tedbir_no=? AND durum=?',array($tedbir_id,1));

                                      $tedbirler_blgi= $db->listele('tedbirler','*','id=? AND durum=?',array($tedbir_id,1));
                                        $tedbirler_baslikblgi= $db->listele('tedbir_baslik','*','id=? AND durum=?',array($tedbirler_blgi[0]["tedbir_baslik_id"],1));

                                       if(count($sorular)>0)
                                       {
                                           foreach($sorular as $soru)
                                           {
                                               $db->ekle('denetim_cevap',
                                                   'denetim_id,varlik_ana_grup_id,varlik_alt_grup_id,tedbir_id,tedbir_baslik_id,soru_id,uygunluk,durum,kayit_bilgi',
                                                   '?,?,?,?,?,?,?,?,?',
                                                   array($_POST["denetim"],$anavarlik_id,$alt_varlik_id,$tedbir_id,$tedbirler_baslikblgi[0]["ana_baslik_id"],$soru["id"],$tedbirin_uygulanma_durumu,1,$kayit_bilgi)
                                               );
                                           }
                                       }
                                    }


                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır Yüklendi',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='8 adet sütun olmalıdır. +';
                            }

                        }
                        unlink('excel_dosya/'.$dosya_adi);

                    }
                    oran_oku('dosya.txt',($i+1).' Tüm satırlar Yüklendi',100);
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'bulgu_durumu_excel':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['denetim']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==6)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);


                                for($i=2;$i<$num_rows;$i++)
                                {
                                    $ana_varlik_no=guvenlik($datas[$i][0]);
                                    $anavarlik_id='';
                                    $varlik_grubu_no=guvenlik($datas[$i][1]);
                                    if(empty($ana_varlik_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Varlık Grubu Ana Başlığı No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","baslik_no=? AND durum=?",array($ana_varlik_no,1));
                                        if(count($varlik_ana_grup_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$ana_varlik_no." Varlık Grubu Ana Başlığı  numarası bilinmiyor +";
                                        }
                                        else
                                        {
                                            $anavarlik_id=$varlik_ana_grup_bilgi[0]["id"];
                                        }

                                    }
                                    if(empty($varlik_grubu_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Varlık Grubu No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));
                                        if(count($varlik_alt_gruplari_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$varlik_grubu_no." Varlık Grubu No bilinmiyor +";
                                        }
                                        else
                                        {
                                            if($anavarlik_id!=$varlik_alt_gruplari_bilgi[0]["ana_grup_id"])
                                            {
                                                $hatalar_metin.=($i+1)." satırında ".$varlik_grubu_no." Varlık Grubu No  Varlık Grubu Ana Başlığı altında değildir. +";
                                            }
                                        }
                                    }
                                    $tedbir_no=guvenlik($datas[$i][2]);
                                    if(empty($tedbir_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Tedbir No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$tedbir_no." tedbir numarası bilinmiyor +";
                                        }

                                    }
                                    $bulgu_seviyesi=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                   if(!empty($bulgu_seviyesi))
                                   {
                                       $bulgu_kritiklik_seviyeleri_kontrol=$db->listele('bulgu_kritiklik_seviyeleri','*','durum=? AND (seviye=? OR kisaltma=?)',array(1,$bulgu_seviyesi,$bulgu_seviyesi));
                                       if(count($bulgu_kritiklik_seviyeleri_kontrol)==0)
                                       {
                                           $hatalar_metin.=($i+1)." satırında ".$datas[$i][5]." bulgu seviyesi bilinmiyor +";
                                       }
                                   }
                                   else
                                   {
                                       $hatalar_metin.=($i+1)." satırında ".$datas[$i][5]." bulgu seviyesi boş bırakılmıştır +";
                                   }

                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır kontrolü Tamamlandı',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='6 adet sütun olmalıdır. +';
                            }

                        }
                            unlink('excel_dosya/'.$dosya_adi);
                    }
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'bulgu_kaydet_excel':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['denetim']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==6)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);

                                for($i=2;$i<$num_rows;$i++)
                                {
                                    $ana_varlik_no=guvenlik($datas[$i][0]);
                                    $anavarlik_id='';
                                    $varlik_grubu_no=guvenlik($datas[$i][1]);
                                    if(!empty($ana_varlik_no))
                                    {
                                        $varlik_ana_grup_bilgi=$db->listele("varlik_ana_grup","*","baslik_no=? AND durum=?",array($ana_varlik_no,1));
                                        if(count($varlik_ana_grup_bilgi)>0)
                                        {
                                            $anavarlik_id=$varlik_ana_grup_bilgi[0]["id"];
                                        }

                                    }
                                    if(!empty($varlik_grubu_no))
                                    {

                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));
                                        if(count($varlik_alt_gruplari_bilgi)>0)
                                        {
                                            if($anavarlik_id==$varlik_alt_gruplari_bilgi[0]["ana_grup_id"])
                                            {
                                                $altvarlik_id=$varlik_alt_gruplari_bilgi[0]["id"];
                                            }
                                        }
                                    }
                                    $tedbir_no=guvenlik($datas[$i][2]);
                                    $bulgu_kisaltmasi='';

                                    if(!empty($tedbir_no))
                                    {
                                        $tedbirler_bilgi=$db->listele("tedbirler","*","tedbir_no=? AND durum=?",array($tedbir_no,1));
                                        if(count($tedbirler_bilgi)>0)
                                        {
                                            $tedbir_id=$tedbirler_bilgi[0]["id"];
                                            $tedbir_baslik_id=$tedbirler_bilgi[0]["tedbir_baslik_id"];

                                            $tedbir_baslik_bilgi=$db->listele("tedbir_baslik","*","id=?",array($tedbir_baslik_id));
                                            if(count($tedbir_baslik_bilgi)>0)
                                            {
                                                $tedbir_anabaslik_bilgi=$db->listele("tedbir_ana_baslik","*","id=?",array($tedbir_baslik_bilgi[0]["ana_baslik_id"]));
                                                $bulgu_kisaltmasi=$tedbir_anabaslik_bilgi[0]["bulgu_kisaltmasi"];
                                            }

                                        }
                                        else
                                        {
                                            $hatalar_metin.=($i+1).'.sıradaki tedbir bulunamadı. +';
                                        }

                                    }
                                    else
                                    {
                                        $hatalar_metin.=($i+1).'.sıradaki tedbir boş. +';
                                    }
                                    $bulgu_seviyesi=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                    $bulgu=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][4]));
                                    if(!empty($bulgu_seviyesi))
                                    {
                                        $bulgu_kritiklik_seviyeleri_kontrol=$db->listele('bulgu_kritiklik_seviyeleri','*','durum=? AND (seviye=? OR kisaltma=?)',array(1,$bulgu_seviyesi,$bulgu_seviyesi));
                                        if(count($bulgu_kritiklik_seviyeleri_kontrol)>0)
                                        {
                                            $bulgu_seviye_id=$bulgu_kritiklik_seviyeleri_kontrol[0]["id"];

                                           $denetim_cevap_kontrol=$db->listele('denetim_cevap','*','denetim_id=? AND varlik_ana_grup_id=? AND varlik_alt_grup_id=? AND tedbir_id=? AND durum=?',array($_POST['denetim'],$anavarlik_id,$altvarlik_id,$tedbir_id,1));
                                            if(count($denetim_cevap_kontrol)>0)
                                            {
                                                $eklenen_soru=array();
                                                foreach($denetim_cevap_kontrol as $key=>$dck)
                                                {
                                                    if(!in_array($dck["soru_id"],$eklenen_soru))
                                                    {
                                                        $eklenen_soru[]=$dck["soru_id"];
                                                    }
                                                }
                                                if(count($eklenen_soru)>0)
                                                {
                                                    $denetim_cevap_kontrol2=$db->listele('denetim_cevap','*','denetim_id=? AND varlik_ana_grup_id=? AND varlik_alt_grup_id=? AND tedbir_id=? AND durum=? AND soru_id=?',array($_POST['denetim'],$anavarlik_id,$altvarlik_id,$tedbir_id,1,$eklenen_soru[0]));
                                                    if(count($denetim_cevap_kontrol2)>0)
                                                    {
                                                        if(empty($bulgu))
                                                        {
                                                            $bulgu='Belirtilmedi';
                                                        }
                                                       $r= $db->guncelle('denetim_cevap','bulgu=?,bulgu_kritiklik_seviyesi=?',array($bulgu,$bulgu_seviye_id,$denetim_cevap_kontrol2[0]["id"]),'id=?');

                                                    }
                                                }
                                            }
                                            else
                                            {
                                                $hatalar_metin.=($i+1).'.sıradaki bulunamadı. +';
                                            }

                                        }
                                        else
                                        {
                                            $hatalar_metin.=($i+1).' bulgu kritiklil Bulunamadı +';
                                        }

                                    }

                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır kontrolü Tamamlandı',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='6 adet sütun olmalıdır. +';
                            }

                        }
                        unlink('excel_dosya/'.$dosya_adi);
                    }
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'anket_katilimci_excel_kontrol':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['anket']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==8)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);


                                for($i=2;$i<$num_rows;$i++)
                                {

                                    $varlik_grubu_no=guvenlik($datas[$i][1]);

                                    if(empty($varlik_grubu_no))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Varlık Grubu No boş bırakılmıştır. +";
                                    }
                                    else
                                    {
                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));
                                        if(count($varlik_alt_gruplari_bilgi)==0)
                                        {
                                            $hatalar_metin.=($i+1)." satırında ".$varlik_grubu_no." Varlık Grubu No bilinmiyor +";
                                        }

                                    }
                                    $katilimci=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][3]));
                                    $gorev=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][4]));
                                    $birim=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                    $irtibat=guvenlik($datas[$i][6]);
                                    $tarih=guvenlik($datas[$i][7]);

                                    if(empty($katilimci))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Katılımcı sütunu boş bırakılmıştır. +";
                                    }
                                    if(empty($gorev))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Görev sütunu boş bırakılmıştır. +";
                                    }
                                    if(empty($birim))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Birim sütunu boş bırakılmıştır. +";
                                    }
                                    if(empty($tarih))
                                    {
                                        $hatalar_metin.=($i+1)." satırında Tarih sütunu boş bırakılmıştır. +";
                                    }


                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır kontrolü Tamamlandı',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='8 adet sütun olmalıdır. +';
                            }

                        }
                        unlink('excel_dosya/'.$dosya_adi);
                    }
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'anket_katilimci_excel_kaydet':
            $mime_types=array("xlsx"=>"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","xls"=>"application/vnd.ms-excel");
            $path = 'excel_dosya/'; // upload directory
            $izin_verilen_boyut=4*1024*1024*1024;

            if(empty($_POST['anket']) || !isset($_FILES['excel_dosya']["name"]) || yasakli_kontrol($_FILES['excel_dosya']["name"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                $uyarilar="";
                if($izin_verilen_boyut < $_FILES['excel_dosya']['size'])
                {
                    $uyarilar.="<p>Dosya Boyutu 4 MB dan büyük</p>";
                }
                if(!array_search($_FILES['excel_dosya']['type'],$mime_types))
                {
                    $uyarilar.="<p>Dosya Türü Desteklenmiyor</p>";
                }
                if($uyarilar=="")
                {
                    $hatalar_metin="";
                    $uzanti=array_search($_FILES['excel_dosya']['type'],$mime_types);
                    do{
                        $dosya_adi=$_SESSION["kullanici_bilgi"]["user_id"].uniqid().'.'.$uzanti;
                        $dosya_isimleri=glob('excel_dosya/'.$dosya_adi);
                        if(count($dosya_isimleri)==0)
                        {
                            $s=1;
                        }
                    }
                    while($s=0);
                    if(move_uploaded_file($_FILES['excel_dosya']['tmp_name'],'excel_dosya/'.$dosya_adi))
                    {

                        require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                        if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                            $sheets = $xlsx->sheetNames();
                            $dim = $xlsx->dimension(0);
                            $num_cols = $dim[0];//tablo başlığı sütunlar
                            $num_rows = $dim[1];//satırlar
                            $datas = $xlsx->rows(0);
                            $kayit_id=kayit_bilgi_getir($db);
                            $hatalar_metin="";
                            if($num_cols==8)
                            {
                                $kayit_bilgi=kayit_bilgi_getir($db);


                                for($i=2;$i<$num_rows;$i++)
                                {

                                    $varlik_grubu_no=guvenlik($datas[$i][1]);

                                        $varlik_alt_gruplari_bilgi=$db->listele("varlik_alt_gruplari","*","grup_no=? AND durum=?",array($varlik_grubu_no,1));


                                    $katilimci=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][3]));
                                    $gorev=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][4]));
                                    $birim=guvenlik(Transliterator::create('tr-title')->transliterate($datas[$i][5]));
                                    $irtibat=guvenlik($datas[$i][6]);
                                    $tarih=tarih_veritabaninagore($datas[$i][7]);

                                    $db->ekle('anket_bilgi','anket_id,varlik_grubu_id,katilimci,gorev,birim,irtibat,tarih,durum,kayit_bilgi',
                                    '?,?,?,?,?,?,?,?,?',
                                    array($_POST["anket"],$varlik_alt_gruplari_bilgi[0]["id"],$katilimci,$gorev,$birim,$irtibat,$tarih,1,$kayit_id));
                                    $oran=(int)(($i/$num_rows)*100);
                                    oran_oku('dosya.txt',($i+1).' satır kontrolü Tamamlandı',$oran);
                                }


                            }
                            else
                            {
                                $hatalar_metin.='8 adet sütun olmalıdır. +';
                            }

                        }
                        unlink('excel_dosya/'.$dosya_adi);
                    }
                    if($hatalar_metin!="")
                    {
                        echo $hatalar_metin;
                    }
                    else
                    {
                        echo "1";
                    }
                }
                else
                {
                    echo $uyarilar;
                }
            }
            break;
        case 'varlik_uygunluk_sablon':

            $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
            $activeWorksheet = $spreadsheet->getActiveSheet();

            $activeWorksheet->getRowDimension('1')->setRowHeight(15);

            $activeWorksheet->setCellValue('A1','Sıra');
            $activeWorksheet->setCellValue('B1','Varlık Alt Grubu No');
            $activeWorksheet->setCellValue('C1','Varlık Alt Grubu');
            $activeWorksheet->setCellValue('D1',"Kişisel Verilerin Güvenliği");
            $activeWorksheet->setCellValue('E1',"Anlık Mesajlaşma Güvenliği");
            $activeWorksheet->setCellValue('F1',"Bulut Bilişim Güvenliği");
            $activeWorksheet->setCellValue('G1',"Kripto Uygulamaları Güvenliği");
            $activeWorksheet->setCellValue('H1',"Kritik Altyapılar Güvenliği");
            $activeWorksheet->setCellValue('I1',"Yeni Geliştirmeler ve Tedarik");
            $activeWorksheet->setCellValue('J1',"İşletim Sistemi Sıkılaştırma Tedbirleri");
            $activeWorksheet->setCellValue('K1',"Veri Tabanı Sıkılaştırma Tedbirleri");
            $activeWorksheet->setCellValue('L1',"Sunucu Sıkılaştırma Tedbirleri");

            $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
            $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(58);
            $spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(58);
            $styleArray = [
                'font' => [
                    'bold' => true,
                ],
                'borders' => [
                    'allBorders'=>[
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '00000000'],
                    ]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'wrapText' => true
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FFD9D9D9',
                    ]
                ],
            ];

            $spreadsheet->getActiveSheet()->getStyle('A1:L1')->applyFromArray($styleArray);




            $varliklar=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
            $row=2;
            $datas=array("U","UD");
            foreach($varliklar as $ky=>$ted)
            {


                $activeWorksheet->setCellValue('A'.$row,($row-1));
                $activeWorksheet->setCellValue('B'.$row,$ted["grup_no"]);
                $activeWorksheet->setCellValue('C'.$row,$ted["grup_adi"]);

                $activeWorksheet->setCellValue('D'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('E'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('F'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('G'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('H'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('I'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('J'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('K'.$row,$datas[random_int(0,1)]);
                $activeWorksheet->setCellValue('L'.$row,$datas[random_int(0,1)]);
                $styleArray3 = [
                    'borders' => [
                        'allBorders'=>[
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ]
                    ],
                    'alignment' => [
                        'wrapText' => true
                    ]
                ];

                $spreadsheet->getActiveSheet()->getStyle('A'.$row.':L'.$row)->applyFromArray($styleArray3);

                $row++;
            }

            $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('dokumanlar/varlikgrubu_uygulanabilirlik_sablon.xlsx');
            echo 'dokumanlar/varlikgrubu_uygulanabilirlik_sablon.xlsx';


            break;
        case 'denetime_atanan_varlik_gruplari_getir':

            break;

    }




}
else
{
    echo "0";
}

?>

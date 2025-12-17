<?php
use Tramasec\Util\EvalMath\EvalMath;
session_start();
if(isset( $_GET["islem"]))
{
    require_once 'genel.php';
    switch($_GET["islem"])
    {
        case 'amac_hedef_kaydet':
            $msj='';
            $amac=guvenlik($_POST["amac_hedef"]);
            $hedef_amac_kontrol=$db->listele('hedef_amac','*','amac=? AND durum=?',array($amac,1));
            if(count($hedef_amac_kontrol)==0)
            {
                $s =$db->ekle('hedef_amac','amac,durum,kayit_id','?,?,?',array($amac,1,1));
                if($s)
                {
                    $hedef_amac_bilgi=$db->listele('hedef_amac','*','amac=? AND durum=?',array($amac,1));
                    $amac_id=0;
                    if(count($hedef_amac_bilgi)>0)
                    {
                        $amac_id=$hedef_amac_bilgi[0]["id"];
                    }
                    $hedef_amaclar=$db->listele('hedef_amac','*','durum=?',array(1));
                    if(count($hedef_amaclar)>0)
                    {
                        foreach ($hedef_amaclar as $h_amac)
                        {
                            $ek='';
                            if($amac_id==$h_amac["id"])
                            {
                                $ek='selected';
                            }
                            $msj.='<option value="'.$h_amac["id"].'" '.$ek.'>'.$h_amac["amac"].'</option>';
                        }
                    }
                }
                echo $msj;
            }
            else
            {
                echo '0';
            }
            break;
        case 'random_gap_cevaplandir':

           if(isset($_POST["gap"]))
           {
               $secenekler=$db->listele("gap_analizi_secenekler","*","durum=?",array(1));
               $cevaplar=$db->listele("gap_analizi_cevap","*","gap_id=? AND cevap IS ?",array($_POST["gap"],NULL));
               if(count($cevaplar)>0)
               {
                   foreach ($cevaplar as $cevap)
                   {

                       $sayi= rand(0,(count($secenekler)-1));
                       $s=$secenekler[$sayi]["id"];
                    $db->guncelle("gap_analizi_cevap","cevap=?",array($s,$cevap["id"]),"id=?");
                   }
               }

           }
            break;
        case 'gap_standart_ekle':
            if(isset($_POST["v_id"]) && isset($_POST["gap_id"]) )
            {
                $maddeler=NULL;
                if(!empty($_POST["madde"]))
                {

                    $madde_dizi=explode("-",$_POST["madde"]);
                    foreach($madde_dizi as $t=>$md)
                    {
                        if($t==0)
                        {
                            $maddeler=$md;
                        }
                        else
                        {
                            $maddeler.='+'.$md;
                        }
                    }
                }


                $db->guncelle("gap_analizi_bgys_kullanici","standart=?",array($maddeler,$_POST["gap_id"],$_POST["v_id"],1),'gap_id=? AND user_id=? AND durum=?');

            }
            break;
        case 'gap_eka_ekle':
            if(isset($_POST["v_id"]) && isset($_POST["gap_id"]) && !empty($_POST["madde"]))
            {
                $maddeler=NULL;
                if(!empty($_POST["madde"]))
                {
                $madde_dizi=explode("-",$_POST["madde"]);
                foreach($madde_dizi as $t=>$md)
                {
                    if($t==0)
                    {
                        $maddeler=$md;
                    }
                    else
                    {
                        $maddeler.='+'.$md;
                    }
                }
                }
                $db->guncelle("gap_analizi_bgys_kullanici","eka=?",array($maddeler,$_POST["gap_id"],$_POST["v_id"],1),'gap_id=? AND user_id=? AND durum=?');

            }
            break;
        case 'gap_standart':
            if(isset($_POST["v_id"]) && isset($_POST["gap_id"]))
            {
                $diger_kullanici_standart_dizi=array();
                $diger_kullanici_eka_dizi=array();
                $diger_kullanicilarim_ekliler=$db->listele("gap_analizi_bgys_kullanici","*","user_id<>? AND gap_id=? AND durum=?",array($_POST["v_id"],$_POST["gap_id"],1));
                if(count($diger_kullanicilarim_ekliler)>0)
                {
                    foreach($diger_kullanicilarim_ekliler as $dke)
                    {
                        if(!empty($dke["standart"]))
                        {
                            $a=explode("+",$dke["standart"]);
                            foreach($a as $tt)
                            {
                                $diger_kullanici_standart_dizi[]= $tt;
                            }
                        }
                        if(!empty($dke["eka"]))
                        {
                            $b=explode("+",$dke["eka"]);
                            foreach($b as $td)
                            {
                                $diger_kullanici_eka_dizi[]= $td;
                            }
                        }
                    }
                }

                $standart_ekliler_dizi=array();
                $eka_ekliler_dizi=array();
                $kullanici_ekliler=$db->listele("gap_analizi_bgys_kullanici","*","user_id=? AND gap_id=? AND durum=?",array($_POST["v_id"],$_POST["gap_id"],1));
                if(count($kullanici_ekliler)>0)
                {
                    if(!empty($kullanici_ekliler[0]["standart"]))
                    {
                        $standart_ekliler_dizi=explode("+",$kullanici_ekliler[0]["standart"]);

                    }
                    if(!empty($kullanici_ekliler[0]["eka"]))
                    {
                        $eka_ekliler_dizi=explode("+",$kullanici_ekliler[0]["eka"]);
                    }
                }

              $standart_anamaddeler=  $db->listele("ic_tetkik_standart_ana_madde","*","durum=?",array(1));
              if(count($standart_anamaddeler)>0)
              {
                  foreach ($standart_anamaddeler as $sam)
                  {
                      if(!in_array($sam["id"],$diger_kullanici_standart_dizi))
                      {
                          $durumu="";
                          if(in_array($sam["id"],$standart_ekliler_dizi))
                          {
                              $durumu="checked";
                          }
                          $soruslar=gap_analizi_anamadde_soru_getir($db,$sam["id"]);

                          $result[0][]=array("id"=>$sam["id"],"madde"=>$sam["madde"],"kontrol_ismi"=>$sam["kontrol_ismi"],"checked"=>$durumu,'toplamsoru'=>$soruslar["toplam"]);
                      }

                  }
              }

                $eka_anamaddeler=  $db->listele("ic_tetkik_standart_eka_ana_madde","*","durum=?",array(1));
                if(count($eka_anamaddeler)>0)
                {
                    foreach ($eka_anamaddeler as $eam)
                    {

                        if(!in_array($eam["id"],$diger_kullanici_eka_dizi))
                        {
                            $durumu2 = "";
                            if (in_array($eam["id"], $eka_ekliler_dizi)) {
                                $durumu2 = "checked";
                            }
                            $soruslar2=gap_analizi_eka_soru_getir($db,$eam["id"]);
                            $result[1][] = array("id" => $eam["id"], "madde" => $eam["madde"], "kontrol_ismi" => $eam["kontrol_ismi"], "checked" => $durumu2,'toplamsoru'=>count($soruslar2));
                        }
                    }
                }

                echo json_encode($result);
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
            if(isset($_POST["olasilik"]) && isset($_POST["etki"]) )
            {

                $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=?",array(1));
                if(count($risk_seviyeleri)>0)
                {
                    (float)$rslt=(float)$_POST["olasilik"]*(float)$_POST["etki"];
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
        case 'riskdegeri':
            if(isset($_POST["deger"]))
            {

                $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=? AND min<=? AND max>=?",array(1,(int)$_POST["deger"],(int)$_POST["deger"]));

                if(count($risk_seviyeleri)>0)
                {

                    echo $risk_seviyeleri[0]["seviye"];
                }
                else
                {
                    echo "Bilinmiyor";
                }
            }
            else
            {
                echo 0;
            }

            break;
        case 'risk_sonrasi_degerler':
            if(isset($_POST["id"]))
            {

                $risk_bilgileri= $db->listele("risk_tanimlama","*","durum=? AND id=?",array(1,$_POST["id"]));

                if(count($risk_bilgileri)>0)
                {

                    echo number_format($risk_bilgileri[0]["varlik_degeri"],"2",".",",");
                }
                else
                {
                    echo 0;
                }
            }
            else
            {
                echo 0;
            }
            break;
        case 'varlik_degeri':
            if(isset($_POST["riskid"]))
            {

                $risk_tanimlama_bilgi=$db->listele("risk_tanimlama","*","id=?",array($_POST["riskid"]));
                if(count($risk_tanimlama_bilgi)>0)
                {


                    $varlik_degeri=$risk_tanimlama_bilgi[0]["varlik_degeri"];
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
        case 'dokuman_baslik_getir':
                                echo'<div class="form-group">
                                <label>Başlık Seçiniz</label>
                                <select class="form-control select2" style="width: 100%;" name="baslik" id="baslik">';

                                    $liste_baslik_kontrol = $db->listele($_POST["tur"], "*", "durum=?", array(1));
                                    if(count($liste_baslik_kontrol)>0)
                                    {
                                        foreach($liste_baslik_kontrol as $d)
                                        {
                                            echo '<option value="'.$d["id"].'">'.$d["baslik"].'</option>';
                                        }

                                    }
                                echo '</select>
                                  </div>';
            break;
        case 'kullanicibirimgetir':
            if(isset($_POST["birimid"]))
            {

                $kullanici_kontrol = $db->listele("kullanici", "*", "durum=? AND rol>? AND birim=?", array(1,0,$_POST["birimid"]));
                if(count($kullanici_kontrol)>0)
                {
                    foreach($kullanici_kontrol as $d)
                    {
                        $giris_kontrol = $db->listele("giris", "*", "durum=? AND kul_id=?", array(1,$d["id"]));
                        if(count($giris_kontrol)>0)
                        {
                            echo '<option value="'.$d["id"].'">'.$d["isim"].' '.$d["soyisim"].'</option>';
                        }

                    }
                }

            }
            break;
        case 'gap_cevap_kaydet':
            if(!empty($_POST["soru_id"]) && !empty($_POST["gap_id"]) && !empty($_POST["sorutur"]) && !empty($_POST["madde_bilgi"]) && !empty($_POST["cevap"]))
            {
                $soru_kontrol=$db->listele("gap_analizi_cevap","*","gap_id=? AND soru_id=? AND soru_turu=? AND durum=?",array($_POST["gap_id"],$_POST["soru_id"],$_POST["sorutur"],1));
                if(count($soru_kontrol)>0)
                {
                    $db->guncelle("gap_analizi_cevap","cevap=?,bulgu=?,dokuman=?,deg_id=?",array($_POST["cevap"],$_POST["bulgu"],$_POST["dokuman"],deg_id_getir($db),$soru_kontrol[0]["id"]),"id=?");
                }
                else
                {
                    $db->ekle("gap_analizi_cevap","gap_id,soru_id,soru_turu,cevap,bulgu,dokuman,kayit_id,durum","?,?,?,?,?,?,?,?",array($_POST["gap_id"],$_POST["soru_id"],$_POST["sorutur"],$_POST["cevap"],guvenlik($_POST["bulgu"]),guvenlik($_POST["dokuman"]),kayit_id_getir($db),1));
                }
                $_SESSION["gap_soru_sira"]++;

       if($_SESSION["gap_soru_sira"]<$_POST["soru_adeti"])
       {
        echo "kullanici_gap_bgys.php?gap=".$_POST["gap_id"]."&madde=".$_POST["madde_bilgi"]."&tur=".$_POST["sorutur"];
       }
       else
       {
           $_SESSION["gap_soru_sira"]=0;
           echo "2";
       }

            }
            else
            {
                echo "0";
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
                    $hatalar_metin.="Boyut en fazla 4 MB olabilir. + ";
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
                                if($num_cols==5)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[1][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $varlik_ana_kategori=guvenlik(ilk_harf_buyuk_yap($datas[$i][0]));

                                        $varlik_adi1=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                        $varlik_adi1_no=guvenlik($datas[$i][3]);
                                        $varlik_adi2=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                        $varlik_adi2_no=guvenlik($datas[$i][4]);

                                        if(empty($varlik_ana_kategori))
                                        {
                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[0]." alanı  boş olamaz. + ";
                                        }
                                        else
                                        {
                                            $varlik_ana_kategori_kontrol= $db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_kategori,1));
                                               if(count($varlik_ana_kategori_kontrol)==0)
                                               {
                                                   $hatalar_metin.=($i+1)." sıra nolu ".$varlik_ana_kategori." ana kategorisi  kayıtlı değildir. + ";
                                               }
                                        }
                                        if(empty($varlik_adi1) || empty($varlik_adi1_no))
                                        {
                                            $hatalar_metin.=($i+1)." sıra nolu ".$basliklar[0]." alanı veya ".$basliklar[3]." boş olamaz. + ";
                                        }
                                        if(empty($varlik_adi2) && !empty($varlik_adi2_no))
                                        {
                                            $hatalar_metin.=($i+1)." sıra nolu ".$basliklar[1]." alanı veya ".$basliklar[4]." boş olamaz. + ";
                                        }
                                        if(!empty($varlik_adi2) && empty($varlik_adi2_no))
                                        {
                                            $hatalar_metin.=($i+1)." sıra nolu ".$basliklar[1]." alanı veya ".$basliklar[4]." boş olamaz. + ";
                                        }


                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 5 adet sütun başlığı olmalıdır. + ";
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
                    echo "1";
                }
                else
                {
                    echo $hatalar_metin;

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

                                $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array("Varlık Grupları Oluşturuluyor",5,1));
                                sleep(2);
                                $ana_sira=0;

                                $baslama_orani=0;
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_ana_kategori=guvenlik(ilk_harf_buyuk_yap($datas[$i][0]));
                                    $varlik_ana_kategori_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_kategori,1));
                                    $varlik_adi1=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                    $varlik_adi1_no=guvenlik($datas[$i][3]);
                                    $varlik_adi2=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                    $varlik_adi2_no=guvenlik($datas[$i][4]);

                                    if(!empty($varlik_adi1) && !empty($varlik_adi1_no))
                                    {
                                        $varlik_alt_gruplari_kontrol=$db->listele("varlik_kategorileri","*","(adi=? OR kod=?) AND durum=?",array($varlik_adi1,$varlik_adi1_no,1));
                                        if(count($varlik_alt_gruplari_kontrol)==0)
                                        {
                                            $ilk_varlik_grubu_ekleme_sonuc=$db->ekle("varlik_kategorileri","adi,ust_kat_id,kod,durum","?,?,?,?",array($varlik_adi1,$varlik_ana_kategori_kontrol[0]["id"],$varlik_adi1_no,1));
                                        }

                                    }

                                    $oran=(int)($i/$num_rows*50)+$baslama_orani;
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır Varlık Grupları Oluşturuldu",$oran,1));

                                }
                                $baslama_orani=50;
                                for($i=1;$i<$num_rows;$i++)
                                {
                                    $varlik_ana_kategori=guvenlik($datas[$i][0]);

                                    $varlik_adi1=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                    $varlik_adi1_no=guvenlik($datas[$i][3]);
                                    $varlik_altt_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=? AND kod=?",array($varlik_adi1,1,$varlik_adi1_no));
                                    $varlik_adi2=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                    $varlik_adi2_no=guvenlik($datas[$i][4]);

                                    if(!empty($varlik_adi2) && !empty($varlik_adi2_no))
                                    {
                                        $varlik_alt_gruplari_kontrol=$db->listele("varlik_kategorileri","*","(adi=? OR kod=?) AND durum=?",array($varlik_adi2,$varlik_adi2_no,1));
                                        if(count($varlik_alt_gruplari_kontrol)==0)
                                        {
                                            $ilk_varlik_grubu_ekleme_sonuc=$db->ekle("varlik_kategorileri","adi,ust_kat_id,kod,durum","?,?,?,?",array($varlik_adi2,$varlik_altt_kontrol[0]["id"],$varlik_adi2_no,1));
                                        }

                                    }

                                    $oran=(int)($i/$num_rows*50)+$baslama_orani;
                                    $db->ekle("varlik_bilgi","aciklama,oran,durum","?,?,?",array($i.". Satır Varlık Grupları Oluşturuldu",$oran,1));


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
        case 'varlik_olustur':
            $donck="";
            if(!empty($_POST["birim_id"]) && !empty($_POST["ana_kat_id"]) && !empty($_POST["alt_kat_id"])  && !empty($_POST["varlik"]) && !empty($_POST["gizlilik"]) && $_POST["gizlilik"]>0 && $_POST["gizlilik"]<6 && !empty($_POST["butunluk"]) && $_POST["butunluk"]>0 && $_POST["butunluk"]<6 && !empty($_POST["erisilebilirlik"]) && $_POST["erisilebilirlik"]>0 && $_POST["erisilebilirlik"]<6)
            {
                $varlik_id=md5($_POST["birim_id"].$_POST["ana_kat_id"].$_POST["alt_kat_id"].$_POST["varlik"]);
                $kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=?",array($varlik_id,1));
                if(count($kontrol)>0)
                {
                    echo $_POST["varlik"].' Varlığı seçilen birimde kayıtlıdır. ';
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
                        $degerler[]=guvenlik(ilk_harf_buyuk_yap($postval));
                        $sira++;
                    }
                    $alanlar.=',sicilno,varlik_degeri,kayit_id,durum,donem_id';
                    $fake.=',?,?,?,?,?';
                    $degerler[]=$varlik_id;
                    $degerler[]= $varlik_degeri;
                    $degerler[]= kayit_id_getir($db);
                    $degerler[]= 1;
                    $degerler[]= $_SESSION["kullanici_bilgi"]['donem_id'];
                    $alanlar_dizi=explode(',',$alanlar);
                    $fake_dizi=explode(',',$fake);


                  echo $db->ekle('varlik_envanteri',$alanlar,$fake,$degerler);


                }

            }
            else
            {
                echo 'Ana Grup,Grup,Varlık,Gizlilik,Bütünlük,Erişilebilirlik,Birim alanları zorunludur ';
            }


            break;
        case 'grupgetir':
            if(isset($_POST["ana_grup_id"]))
            {

                $varlik_alt_gruplari=$db->listele("varlik_kategorileri","*","ust_kat_id=? AND durum=?",array($_POST["ana_grup_id"],1));
                if(count($varlik_alt_gruplari)>0)
                {
                    $cvp="";
                    foreach($varlik_alt_gruplari as $vag)
                    {
                        if($vag["ust_kat_id"]==0)
                        {
                            $cvp.='<option value="'.$vag["id"].'">'.$vag["adi"].' - '.$vag["kod"].'</option>';
                        }
                        else
                        {
                            $ust_gruplar_dizi=array();
                            $ust_grp_id=$vag["ust_kat_id"];
                            $ust_gruplar_dizi[]=$vag["id"];
                            $ust_gruplar_dizi[]=$ust_grp_id;

                            do{
                                $bilgi=$db->listele("varlik_kategorileri","*","id=?",array($ust_grp_id));
                                $ust_grp_id=$bilgi[0]["ust_kat_id"];
                                $ust_gruplar_dizi[]=$bilgi[0]["ust_kat_id"];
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
                                        $bilgi_ustgrupp=$db->listele("varlik_kategorileri","*","id=?",array($ugd));
                                        if($s==0)
                                        {
                                            $brlesik=$bilgi_ustgrupp[0]["adi"];
                                        }
                                        else
                                        {
                                            $brlesik.=' / '.$bilgi_ustgrupp[0]["adi"];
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
        case 'varlik_guncelle':
            $donck="";
            if(!empty($_POST["birim_id"]) && !empty($_POST["ana_kat_id"]) && !empty($_POST["alt_kat_id"])  && !empty($_POST["varlik"]) && !empty($_POST["gizlilik"]) && $_POST["gizlilik"]>0 && $_POST["gizlilik"]<6 && !empty($_POST["butunluk"]) && $_POST["butunluk"]>0 && $_POST["butunluk"]<6 && !empty($_POST["erisilebilirlik"]) && $_POST["erisilebilirlik"]>0 && $_POST["erisilebilirlik"]<6)
            {
                $varlik_id=md5($_POST["birim_id"].$_POST["ana_kat_id"].$_POST["alt_kat_id"].$_POST["varlik"]);
                $kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=? AND id<>?",array($varlik_id,1,$_POST["id"]));
                if(count($kontrol)>0)
                {
                    echo $_POST["varlik"].' Varlığı seçilen birimde kayıtlıdır. ';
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
                        $degerler[]=guvenlik(ilk_harf_buyuk_yap($postval));
                        $sira++;
                    }
                    $alanlar.=',sicilno=?,varlik_degeri=?,deg_id=?';

                    $degerler[]=$varlik_id;
                    $degerler[]= $varlik_degeri;
                    $degerler[]= deg_id_getir($db);
                    $degerler[]=$_POST["id"];




                    echo $db->guncelle('varlik_envanteri',$alanlar,$degerler,'id=?');


                }

            }
            else
            {
                echo 'Ana Grup,Grup,Varlık,Gizlilik,Bütünlük,Erişilebilirlik,Birim alanları zorunludur ';
            }
            break;
        case 'excel_kontrol':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST['birim']) && isset($_POST['sablon']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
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
                                        $hatalar_metin='';
                                        if($num_cols==24)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $ip_adresi=guvenlik($datas[$i][6]);
                                                $isletim_sistemi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                                $adet=guvenlik($datas[$i][8]);
                                                $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                                $varlik_sorumlu_birimi=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));

                                                $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][11]));
                                                $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][12]));
                                                $kullanim_durumu=guvenlik(ilk_harf_buyuk_yap($datas[$i][13]));
                                                $varlik_sinifi=guvenlik($datas[$i][14]);
                                                $gizlilik=guvenlik($datas[$i][15]);
                                                $butunluk=guvenlik($datas[$i][16]);
                                                $erisebilirlik=guvenlik($datas[$i][17]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $destek_sozlesme_turu=guvenlik(ilk_harf_buyuk_yap($datas[$i][19]));
                                                $destek_sozlesme_sure=guvenlik(ilk_harf_buyuk_yap($datas[$i][20]));
                                                $mac=guvenlik($datas[$i][21]);
                                                $seri_no=guvenlik(ilk_harf_buyuk_yap($datas[$i][22]));
                                                $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][23]));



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
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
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
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_kategorileri","*","kod=?  AND durum=?",array($varlik_alt_grubu_no,1));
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
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                               /* if(empty($gizlilik))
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
                                                }*/



                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 24 adet sütun başlığı olmalıdır. + ";
                                        }
                                        if($hatalar_metin=='')
                                        {
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $ip_adresi=guvenlik($datas[$i][6]);
                                                $isletim_sistemi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                                $adet=guvenlik($datas[$i][8]);
                                                $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                                $varlik_sorumlu_birimi=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));

                                                $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][11]));
                                                $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][12]));
                                                $kullanim_durumu=guvenlik(ilk_harf_buyuk_yap($datas[$i][13]));
                                                $varlik_sinifi=guvenlik($datas[$i][14]);
                                                $gizlilik=guvenlik($datas[$i][15]);
                                                $butunluk=guvenlik($datas[$i][16]);
                                                $erisebilirlik=guvenlik($datas[$i][17]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $destek_sozlesme_turu=guvenlik(ilk_harf_buyuk_yap($datas[$i][19]));
                                                $destek_sozlesme_sure=guvenlik(ilk_harf_buyuk_yap($datas[$i][20]));
                                                $mac=guvenlik($datas[$i][21]);
                                                $seri_no=guvenlik(ilk_harf_buyuk_yap($datas[$i][22]));
                                                $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][23]));



                                            }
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

                                                $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $surumu=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                                $yayincisi=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                                $lisans=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                                $destek_sozlesme_turu=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                                $destek_sozlesme_sure=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                                $sunucu=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                                $yazilim_edinim_tarihi=guvenlik(ilk_harf_buyuk_yap($datas[$i][11]));
                                                $kullanim_amaci=guvenlik(ilk_harf_buyuk_yap($datas[$i][12]));
                                                $uretici_destegi=guvenlik(ilk_harf_buyuk_yap($datas[$i][13]));
                                                $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));
                                                $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][15]));
                                                $varlik_sinifi=guvenlik($datas[$i][16]);
                                                $gizlilik=guvenlik($datas[$i][17]);
                                                $butunluk=guvenlik($datas[$i][18]);
                                                $erisebilirlik=guvenlik($datas[$i][19]);
                                                $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][21]));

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
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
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
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_kategorileri","*","kod=? AND durum=?",array($varlik_alt_grubu_no,1));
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
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                               /* if(empty($gizlilik))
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
                                                }*/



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

                                                $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                                $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                                $gizlilik=guvenlik($datas[$i][9]);
                                                $butunluk=guvenlik($datas[$i][10]);
                                                $erisebilirlik=guvenlik($datas[$i][11]);
                                                $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                                $varlik_sinifi=guvenlik($datas[$i][13]);
                                                $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));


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
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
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
                                                    $varlik_alt_grup_kontrol=$db->listele("varlik_kategorileri","*","kod=? AND durum=?",array($varlik_alt_grubu_no,1));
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
                                                    $varlik_alt_grup_kontrol2=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_alt_grubu,1));
                                                    if(count($varlik_alt_grup_kontrol2)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_alt_grubu." alt grubu adı kayıtlı değildir.  + ";
                                                    }
                                                }
                                              /*  if(empty($gizlilik))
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
                                                }*/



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

                                                $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                                $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $kullanim_amaci=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                                $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                                $adet=guvenlik($datas[$i][7]);
                                                $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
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
                                                $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));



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
                                                    $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                                    if(count($varlik_ana_grup_kontrol)==0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$varlik_ana_grubu." ana grubu kayıtlı değildir.  + ";
                                                    }
                                                }
                                                if(empty($varlik_alt_grubu_no))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[2]." alanı boş olamaz. + ";
                                                }

                                                if(empty($varlik_alt_grubu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }

                                                if(!empty($varlik_alt_grubu_no) && !empty($varlik_alt_grubu))
                                                {
                                                        $varlik_alt_grup_kontrol=$db->listele("varlik_kategorileri","*","kod=? AND durum=? AND adi=?",array($varlik_alt_grubu_no,1,$varlik_alt_grubu));
                                                        if(count($varlik_alt_grup_kontrol)==0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu <b>".$varlik_alt_grubu_no." </b> alt grubu no ve <b>".$varlik_alt_grubu."</b> alt grubu isimleri uyumlu değildir.  + ";
                                                        }
                                                }
                                               /* if(empty($gizlilik))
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
                                                }*/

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
        case 'birim_yukle':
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

                                        if($num_cols==4)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $ilkbirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                if(!empty($ilkbirim))
                                                {
                                                    $birim_kontrol=$db->listele("birim","*","adi=? AND durum=?",array($ilkbirim,1));
                                                    if(count($birim_kontrol)==0)
                                                    {
                                                        $db->ekle("birim","adi,durum,ust_birim_id","?,?,?",array($ilkbirim,1,1));
                                                    }
                                                }

                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $ilkbirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                                $ikincibirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                                if(!empty($ilkbirim) && !empty($ikincibirim))
                                                {
                                                    $ilkbirim_bilgi=$db->listele("birim","*","adi=? AND durum=?",array($ilkbirim,1));
                                                    if(count($ilkbirim_bilgi)>0)
                                                    {
                                                        $ikincibirim_bilgi=$db->listele("birim","*","adi=? AND durum=? AND ust_birim_id=?",array($ikincibirim,1,$ilkbirim_bilgi[0]["id"]));
                                                        if(count($ikincibirim_bilgi)==0)
                                                        {
                                                            $db->ekle("birim","adi,durum,ust_birim_id","?,?,?",array($ikincibirim,1,$ilkbirim_bilgi[0]["id"]));
                                                        }

                                                    }
                                                }

                                            }
                                            for($i=1;$i<$num_rows;$i++)
                                            {

                                                $ilkbirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));

                                                    $ikincibirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                                    $ucuncubirim=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                    if(!empty($ilkbirim) && !empty($ikincibirim) && !empty($ucuncubirim))
                                                    {
                                                        $birincibirim_blgi=$db->listele("birim","*","adi=? AND durum=? AND ust_birim_id=?",array($ilkbirim,1,1));
                                                        if(count($birincibirim_blgi)>0)
                                                        {
                                                            $ikincibirim_blgi=$db->listele("birim","*","adi=? AND durum=? AND ust_birim_id=?",array($ikincibirim,1,$birincibirim_blgi[0]["id"]));
                                                            if(count($ikincibirim_blgi)>0)
                                                            {
                                                                $ucuncubirim_bilgi=$db->listele("birim","*","adi=? AND durum=? AND ust_birim_id=?",array($ucuncubirim,1,$ikincibirim_blgi[0]["id"]));
                                                                if(count($ucuncubirim_bilgi)==0)
                                                                {
                                                                    $db->ekle("birim","adi,durum,ust_birim_id","?,?,?",array($ucuncubirim,1,$ikincibirim_blgi[0]["id"]));
                                                                }

                                                            }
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
        case 'excel_varlik':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST["birim"]) && isset($_POST["sablon"]) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

                $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");

                oran_oku("dosya.txt","İşlem başladı","1");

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
                                oran_oku("dosya.txt","Dosya yüklendi","2");
                                $kayit_id=kayit_bilgi_getir($db);
                                switch($_POST["sablon"])
                                {
                                    case '1':
                                        $veritabani_gidecek=array();
                                        for($i=1;$i<$num_rows;$i++)
                                        {
                                            sleep(1);
                                            $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                            $varlik_ana_grubu_bilgi= $db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                            $veritabani_gidecek['ana_kat_id']=$varlik_ana_grubu_bilgi[0]["id"];
                                            $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                            $varlik_alt_grubu=guvenlik($datas[$i][4]);
                                            $varlik_alt_grubu_bilgi= $db->listele("varlik_kategorileri","*","adi=? AND  kod=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                            $veritabani_gidecek['alt_kat_id']=$varlik_alt_grubu_bilgi[0]["id"];

                                            $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                            $veritabani_gidecek['varlik']=$varlik;

                                            $ip_adresi=guvenlik($datas[$i][6]);
                                            $veritabani_gidecek['ip']=$ip_adresi;

                                            $isletim_sistemi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                            $veritabani_gidecek['isletim']=$isletim_sistemi;

                                            $adet=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                            $veritabani_gidecek['miktar']=$adet;

                                            $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                            $veritabani_gidecek['varlik_sahibi']=$varlik_sahibi;

                                            $varlik_sorumlu_birimi=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                            $veritabani_gidecek['sorumlu_birim']=$varlik_sorumlu_birimi;

                                            $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][11]));
                                            $veritabani_gidecek['sorumlu_metin']=$varlik_opersayonel_sorumlusu;

                                            $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][12]));
                                            $veritabani_gidecek['konum']=$lokasyon;

                                            $kullanim_durumu=guvenlik(ilk_harf_buyuk_yap($datas[$i][13]));
                                            $veritabani_gidecek['kullanim_durumu']=$kullanim_durumu;

                                            $varlik_sinifi=guvenlik($datas[$i][14]);
                                            $varlik_sinifi_id=null;
                                            if(!empty($varlik_sinifi))
                                            {
                                                $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];

                                            }
                                            $veritabani_gidecek['varlik_sinifi']=$varlik_sinifi_id;

                                            $gizlilik=guvenlik($datas[$i][15]);
                                            $veritabani_gidecek['gizlilik']=$gizlilik;

                                            $butunluk=guvenlik($datas[$i][16]);
                                            $veritabani_gidecek['butunluk']=$butunluk;

                                            $erisebilirlik=guvenlik($datas[$i][17]);
                                            $veritabani_gidecek['erisilebilirlik']=$erisebilirlik;

                                            $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                            $veritabani_gidecek['varlik_degeri']=$varlik_degeri;

                                            $destek_sozlesme_turu=guvenlik(ilk_harf_buyuk_yap($datas[$i][19]));
                                            $veritabani_gidecek['destek_alinan_sozlesme_turu']=$destek_sozlesme_turu;

                                            $destek_sozlesme_sure=guvenlik(ilk_harf_buyuk_yap($datas[$i][20]));
                                            $veritabani_gidecek['destek_alinan_sozlesme_sure']=$destek_sozlesme_sure;

                                            $mac=guvenlik($datas[$i][21]);
                                            $veritabani_gidecek['mac_adresi']=$mac;

                                            $seri_no=guvenlik(ilk_harf_buyuk_yap($datas[$i][22]));
                                            $veritabani_gidecek['seri_no']=$seri_no;

                                            $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][23]));
                                            $veritabani_gidecek['aciklama']=$aciklama;

                                            $varlik_id=md5($varlik_ana_grubu_bilgi[0]["id"].$varlik_alt_grubu_bilgi[0]["id"].$varlik.$_POST["birim"]);
                                            $veritabani_gidecek['sicilno']=$varlik_id;

                                            $varlik_kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=?",array($varlik_id,1));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                if(count($veritabani_gidecek)>0)
                                                {
                                                    $alanlar='';
                                                    $fake='';
                                                    $degerler=array();
                                                    $sira=0;
                                                    foreach($veritabani_gidecek as $baslik=>$deger)
                                                    {
                                                        if($sira==0)
                                                        {
                                                            $alanlar=$baslik;
                                                            $fake='?';
                                                        }
                                                        else
                                                        {
                                                            $alanlar.=','.$baslik;
                                                            $fake.=',?';
                                                        }
                                                        $degerler[]=$deger;

                                                        $sira++;
                                                    }
                                                }
                                                $alanlar.=',kayit_id,donem_id,birim_id,durum';
                                                $fake.=',?,?,?,?';
                                                $degerler[]=kayit_bilgi_getir($db);
                                                $degerler[]=$_SESSION["kullanici_bilgi"]["donem_id"];
                                                $degerler[]=$_POST["birim"];
                                                $degerler[]=1;
                                                $db->ekle("varlik_envanteri",$alanlar,$fake,$degerler);


                                            }
                                            $or=(int)(100/$num_rows*($i+1));
                                            oran_oku("dosya.txt",($i+1)." satır işlendi",$or);


                                        }


                                        $or=100;
                                        oran_oku("dosya.txt","İşlem bitti","100");
                                        echo "1";
                                        break;
                                    case '2':
                                        $veritabani_gidecek=array();
                                        for($i=1;$i<$num_rows;$i++)
                                        {
                                            $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                            $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                            $varlik_alt_grubu=guvenlik($datas[$i][3]);


                                            $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                            $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                            $veritabani_gidecek["ana_kat_id"]=$ana_grup_id;

                                            $varlik_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND kod=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                            $grup_id=$varlik_grup_kontrol[0]["id"];
                                            $veritabani_gidecek["alt_kat_id"]=$grup_id;

                                            $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));

                                            $varlik_id=md5($ana_grup_id.$grup_id.$varlik.$_POST["birim"]);
                                            $veritabani_gidecek["sicilno"]=$varlik_id;



                                            $veritabani_gidecek["varlik"]=$varlik;

                                            $surumu=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                            $veritabani_gidecek["surumu"]=$surumu;

                                            $yayincisi=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                            $veritabani_gidecek["yayincisi"]=$yayincisi;

                                            $lisans=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                            $veritabani_gidecek["lisans"]=$lisans;

                                            $destek_sozlesme_turu=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                            $veritabani_gidecek["destek_alinan_sozlesme_turu"]=$destek_sozlesme_turu;

                                            $destek_sozlesme_sure=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                            $veritabani_gidecek["destek_alinan_sozlesme_sure"]=$destek_sozlesme_sure;

                                            $sunucu=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                            $veritabani_gidecek["yazilim_sunucu_adresi"]=$sunucu;

                                            $yazilim_edinim_tarihi=guvenlik(ilk_harf_buyuk_yap($datas[$i][11]));
                                            $veritabani_gidecek["yazilim_edinim_tarihi"]=$yazilim_edinim_tarihi;

                                            $kullanim_amaci=guvenlik(ilk_harf_buyuk_yap($datas[$i][12]));
                                            $veritabani_gidecek["kullanim_amaci"]=$kullanim_amaci;

                                            $uretici_destegi=guvenlik(ilk_harf_buyuk_yap($datas[$i][13]));
                                            $veritabani_gidecek["uretici_destegi"]=$uretici_destegi;

                                            $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));
                                            $veritabani_gidecek["varlik_sahibi"]=$varlik_sahibi;

                                            $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][15]));
                                            $veritabani_gidecek["sorumlu_metin"]=$varlik_opersayonel_sorumlusu;

                                            $varlik_sinifi=guvenlik($datas[$i][16]);
                                            $gizlilik=guvenlik($datas[$i][17]);
                                            $veritabani_gidecek["gizlilik"]=$gizlilik;

                                            $butunluk=guvenlik($datas[$i][18]);
                                            $veritabani_gidecek["butunluk"]=$butunluk;

                                            $erisebilirlik=guvenlik($datas[$i][19]);
                                            $veritabani_gidecek["erisilebilirlik"]=$erisebilirlik;

                                            $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                            $veritabani_gidecek["varlik_degeri"]=$varlik_degeri;

                                            $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][21]));
                                            $veritabani_gidecek["aciklama"]=$aciklama;

                                            $varlik_sinifi_id=null;
                                            if(!empty($varlik_sinifi))
                                            {
                                                $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                if(count($varlik_sinifi_kontrol)>0)
                                                {
                                                    $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                }

                                            }
                                            $veritabani_gidecek["varlik_sinifi"]=$varlik_sinifi_id;





                                            $varlik_kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=?",array($varlik_id,1));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                if(count($veritabani_gidecek)>0)
                                                {
                                                    $alanlar='';
                                                    $fake='';
                                                    $degerler=array();
                                                    $sira=0;
                                                    foreach($veritabani_gidecek as $baslik=>$deger)
                                                    {
                                                        if($sira==0)
                                                        {
                                                            $alanlar=$baslik;
                                                            $fake='?';
                                                        }
                                                        else
                                                        {
                                                            $alanlar.=','.$baslik;
                                                            $fake.=',?';
                                                        }
                                                        $degerler[]=$deger;

                                                        $sira++;
                                                    }
                                                }
                                                $alanlar.=',kayit_id,donem_id,birim_id,durum';
                                                $fake.=',?,?,?,?';
                                                $degerler[]=kayit_bilgi_getir($db);
                                                $degerler[]=$_SESSION["kullanici_bilgi"]["donem_id"];
                                                $degerler[]=$_POST["birim"];
                                                $degerler[]=1;
                                                $db->ekle("varlik_envanteri",$alanlar,$fake,$degerler);

                                            }

                                            $or=(int)(100/$num_rows*($i+1));
                                            oran_oku("dosya.txt",($i+1)." satır işlendi.",$or);
                                            sleep(1);

                                        }
                                        oran_oku("dosya.txt","İşlem Bitti","100");

                                        echo "1";
                                        break;
                                    case '3':
                                        $veritabani_gidecek=array();
                                        for($i=1;$i<$num_rows;$i++)
                                        {
                                            $varlik_ana_grubu=guvenlik($datas[$i][1]);
                                            $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                            $varlik_alt_grubu=guvenlik($datas[$i][3]);
                                            $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                            $veritabani_gidecek["varlik"]=$varlik;

                                            $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                            $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                            $veritabani_gidecek["ana_kat_id"]=$ana_grup_id;
                                            $varlik_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND kod=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                            $grup_id=$varlik_grup_kontrol[0]["id"];
                                            $veritabani_gidecek["alt_kat_id"]=$grup_id;
                                            $varlik_id=md5($ana_grup_id.$grup_id.$varlik.$_POST["birim"]);
                                            $veritabani_gidecek["sicilno"]=$varlik_id;




                                            $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                            $veritabani_gidecek["varlik_sahibi"]=$varlik_sahibi;

                                            $varlik_opersayonel_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                            $veritabani_gidecek["sorumlu_metin"]=$varlik_opersayonel_sorumlusu;

                                            $adet=guvenlik($datas[$i][7]);
                                            $veritabani_gidecek["miktar"]=$adet;

                                            $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                            $veritabani_gidecek["konum"]=$lokasyon;

                                            $gizlilik=guvenlik($datas[$i][9]);
                                            $veritabani_gidecek["gizlilik"]=$gizlilik;

                                            $butunluk=guvenlik($datas[$i][10]);
                                            $veritabani_gidecek["butunluk"]=$butunluk;

                                            $erisebilirlik=guvenlik($datas[$i][11]);
                                            $veritabani_gidecek["erisilebilirlik"]=$erisebilirlik;

                                            $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                            $veritabani_gidecek["varlik_degeri"]=$varlik_degeri;

                                            $varlik_sinifi=guvenlik($datas[$i][13]);
                                            $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));



                                            $varlik_sinifi_id=null;
                                            if(!empty($varlik_sinifi))
                                            {
                                                $varlik_sinifi_kontrol=$db->listele("varlik_sinifi","*","gizlilik_sinifi=? AND durum=?",array($varlik_sinifi,1));
                                                if(count($varlik_sinifi_kontrol)>0)
                                                {
                                                    $varlik_sinifi_id=$varlik_sinifi_kontrol[0]["id"];
                                                }

                                            }
                                            $veritabani_gidecek["varlik_sinifi"]=$varlik_sinifi_id;
                                            $varlik_kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=?",array($varlik_id,1));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                if(count($veritabani_gidecek)>0)
                                                {
                                                    $alanlar='';
                                                    $fake='';
                                                    $degerler=array();
                                                    $sira=0;
                                                    foreach($veritabani_gidecek as $baslik=>$deger)
                                                    {
                                                        if($sira==0)
                                                        {
                                                            $alanlar=$baslik;
                                                            $fake='?';
                                                        }
                                                        else
                                                        {
                                                            $alanlar.=','.$baslik;
                                                            $fake.=',?';
                                                        }
                                                        $degerler[]=$deger;

                                                        $sira++;
                                                    }
                                                }
                                                $alanlar.=',kayit_id,donem_id,birim_id,durum';
                                                $fake.=',?,?,?,?';
                                                $degerler[]=kayit_bilgi_getir($db);
                                                $degerler[]=$_SESSION["kullanici_bilgi"]["donem_id"];
                                                $degerler[]=$_POST["birim"];
                                                $degerler[]=1;
                                                $db->ekle("varlik_envanteri",$alanlar,$fake,$degerler);

                                            }

                                            $or=(int)(100/$num_rows*($i+1));
                                            oran_oku('dosya.txt',($i+1)." satır işlendi.",$or);
                                            sleep(1);


                                        }
                                        oran_oku('dosya.txt',"İşlem Bitti",100);
                                        echo "1";
                                        break;
                                    case '4':
                                        for($i=1;$i<$num_rows;$i++)
                                        {   $veritabani_gidecek=array();
                                            $varlik_ana_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][1]));
                                            $varlik_alt_grubu_no=guvenlik($datas[$i][2]);
                                            $varlik_alt_grubu=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                            $varlik=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                            $veritabani_gidecek['varlik']=$varlik;

                                            $varlik_ana_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND durum=?",array($varlik_ana_grubu,1));
                                            $ana_grup_id=$varlik_ana_grup_kontrol[0]["id"];
                                            $veritabani_gidecek['ana_kat_id']=$ana_grup_id;

                                            $varlik_grup_kontrol=$db->listele("varlik_kategorileri","*","adi=? AND kod=? AND durum=?",array($varlik_alt_grubu,$varlik_alt_grubu_no,1));
                                            $grup_id=$varlik_grup_kontrol[0]["id"];
                                            $veritabani_gidecek['alt_kat_id']=$grup_id;
                                            $varlik_id=md5($ana_grup_id.$grup_id.$varlik.$_POST["birim"]);
                                            $veritabani_gidecek['sicilno']=$varlik_id;

                                            $kullanim_amaci=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                            $veritabani_gidecek['kullanim_amaci']=$kullanim_amaci;

                                            $varlik_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                            $veritabani_gidecek['varlik_sahibi']=$varlik_sahibi;

                                            $adet=guvenlik($datas[$i][7]);
                                            $veritabani_gidecek['miktar']=$adet;

                                            $lokasyon=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                            $veritabani_gidecek['konum']=$lokasyon;

                                            $gizlilik=guvenlik($datas[$i][9]);
                                            $veritabani_gidecek['gizlilik']=$gizlilik;

                                            $butunluk=guvenlik($datas[$i][10]);
                                            $veritabani_gidecek['butunluk']=$butunluk;

                                            $erisebilirlik=guvenlik($datas[$i][11]);
                                            $veritabani_gidecek['erisilebilirlik']=$erisebilirlik;

                                            $varlik_degeri=max(array($gizlilik,$butunluk,$erisebilirlik));
                                            $veritabani_gidecek['varlik_degeri']=$varlik_degeri;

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
                                            $veritabani_gidecek['varlik_sinifi']=$varlik_sinifi_id;
                                            $aciklama=guvenlik(ilk_harf_buyuk_yap($datas[$i][14]));
                                            $veritabani_gidecek['aciklama']=$aciklama;



                                            $varlik_kontrol=$db->listele("varlik_envanteri","*","sicilno=? AND durum=?",array($varlik_id,1));
                                            if(count($varlik_kontrol)==0)
                                            {
                                                if(count($veritabani_gidecek)>0)
                                                {
                                                    $alanlar='';
                                                    $fake='';
                                                    $degerler=array();
                                                    $sira=0;
                                                    foreach($veritabani_gidecek as $baslik=>$deger)
                                                    {
                                                        if($sira==0)
                                                        {
                                                            $alanlar=$baslik;
                                                            $fake='?';
                                                        }
                                                        else
                                                        {
                                                            $alanlar.=','.$baslik;
                                                            $fake.=',?';
                                                        }
                                                        $degerler[]=$deger;

                                                        $sira++;
                                                    }
                                                }
                                                $alanlar.=',kayit_id,donem_id,birim_id,durum';
                                                $fake.=',?,?,?,?';
                                                $degerler[]=kayit_bilgi_getir($db);
                                                $degerler[]=$_SESSION["kullanici_bilgi"]["donem_id"];
                                                $degerler[]=$_POST["birim"];
                                                $degerler[]=1;
                                                $db->ekle("varlik_envanteri",$alanlar,$fake,$degerler);

                                            }
                                            $or=(int)(100/$num_rows);
                                            oran_oku('dosya.txt',($i+1)." satır işlendi.",$or);
                                        sleep(1);

                                        }
                                        oran_oku('dosya.txt',"İşlem bitti.",100);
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
        case 'excel_risk_kontrol':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST['birim']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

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

                                        if($num_cols==37)
                                        {
                                            $basliklar=array();
                                            for($j=0;$j<$num_cols;$j++)
                                            {
                                                $basliklar[]=$datas[0][$j];
                                            }
                                            $oran=1;
                                            oran_oku("dosya.txt","Excel dosyası kontrole başladı",$oran);
                                            for($i=1;$i<$num_rows;$i++)
                                            {
                                                $risk_tespit_tarihi=guvenlik($datas[$i][1]);
                                                $risk_sorusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                                $risk=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                                $surec=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                                $risk_sinifi=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                                $birim=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                                $risk_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                                $zaafiyet=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                                $uygulanan_kontroller=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                                $tehdit=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                                $gizlilik=guvenlik($datas[$i][11]);
                                                $butunluk=guvenlik($datas[$i][12]);
                                                $eriselebilirlik=guvenlik($datas[$i][13]);
                                                $etki=guvenlik($datas[$i][14]);
                                                $olasilik=guvenlik($datas[$i][15]);
                                                $risk_karari=guvenlik($datas[$i][19]);
                                                $risk_durumu=guvenlik($datas[$i][20]);
                                                $aksiyon=guvenlik($datas[$i][21]);
                                                $firsatlar=guvenlik($datas[$i][22]);
                                                $hedeflenen_aksiyon_baslangic_tarihi=guvenlik($datas[$i][23]);
                                                $aksiyon_baslangic_tarihi=guvenlik($datas[$i][24]);
                                                $hedeflenen_aksiyon_bitis_tarihi=guvenlik($datas[$i][25]);
                                                $aksiyon_bitis_tarihi=guvenlik($datas[$i][26]);
                                                $aksiyon_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][27]));
                                                $etkinlik_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][28]));
                                                $etkinlik_degerlendirme_tarihi=guvenlik($datas[$i][29]);
                                                $kontrol_maddesi=guvenlik($datas[$i][30]);
                                                $risk_gozdengecirme_sonrasi_etki=guvenlik($datas[$i][31]);
                                                $risk_gozdengecirme_olasilik=guvenlik($datas[$i][32]);
                                                $risk_gozdengecirme_tarihi=guvenlik($datas[$i][34]);
                                                $risk_gozdengecirme_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][35]));


                                                if(empty($risk))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[3]." alanı boş olamaz. + ";
                                                }
                                                if(empty($surec))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[4]." alanı boş olamaz. + ";
                                                }
                                                if(empty($olasilik))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[15]." alanı boş olamaz. + ";
                                                }
                                                else
                                                {
                                                    if(!is_numeric($olasilik) )
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[15]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    if($olasilik>5 || $olasilik<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[15]." alanı değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }
                                                if(empty($etki))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[14]." alanı boş olamaz. + ";
                                                }

                                                else
                                                {
                                                    if(!is_numeric($etki) )
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[14]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    if($etki>5 || $etki<=0)
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[14]." alanı değeri 1-5 arasına olmalıdır. + ";
                                                    }
                                                }


                                                if(!empty($gizlilik))
                                                {
                                                    if(!is_numeric($gizlilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    else
                                                    {
                                                        if($gizlilik>5 || $gizlilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[11]." alanı  1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                }

                                                if(!empty($butunluk))
                                                {
                                                    if(!is_numeric($butunluk))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[12]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    else
                                                    {
                                                        if($butunluk>5 || $butunluk<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[12]." alanı  1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                }

                                                if(!empty($erisebilirlik))
                                                {
                                                    if(!is_numeric($erisebilirlik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[13]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    else
                                                    {
                                                        if($erisebilirlik>5 || $erisebilirlik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[13]." alanı  1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                }

                                                if(empty($risk_karari))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[19]." alanı  boş olamaz. + ";
                                                }
                                                if(empty($risk_durumu))
                                                {
                                                    $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[20]." alanı  boş olamaz. + ";
                                                }

                                                if(!empty($risk_gozdengecirme_sonrasi_etki))
                                                {
                                                    if(!is_numeric($risk_gozdengecirme_sonrasi_etki))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[31]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    else
                                                    {
                                                        if($risk_gozdengecirme_sonrasi_etki>5 || $risk_gozdengecirme_sonrasi_etki<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[31]." alanı  1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                }
                                                if(!empty($risk_gozdengecirme_olasilik))
                                                {
                                                    if(!is_numeric($risk_gozdengecirme_olasilik))
                                                    {
                                                        $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[32]." alanı sayısal bir değer almalıdır. + ";
                                                    }
                                                    else
                                                    {
                                                        if($risk_gozdengecirme_olasilik>5 || $risk_gozdengecirme_olasilik<=0)
                                                        {
                                                            $hatalar_metin.=$datas[$i][0]." sıra nolu ".$basliklar[32]." alanı  1-5 arasına olmalıdır. + ";
                                                        }
                                                    }
                                                }


                                                $oran=(int)($i/$num_rows*100);
                                                oran_oku("dosya.txt",$i.".satır Excel dosyası verileri kontrol edildi.",$oran);


                                            }
                                        }
                                        else
                                        {
                                            $hatalar_metin.=" 37 adet sütun başlığı olmalıdır. + ";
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
        case 'excel_risk':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST['birim'])   && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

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


                            oran_oku("dosya.txt","Alanlar kayda başladı","1");
                            require_once __DIR__."/excel_sinif/SimpleXLSX.php";
                            if ( $xlsx = SimpleXLSX::parse('excel_dosya/'.$dosya_adi)) {
                                $sheets = $xlsx->sheetNames();
                                $dim = $xlsx->dimension(0);
                                $num_cols = $dim[0];//tablo başlığı sütunlar
                                $num_rows = $dim[1];//satırlar
                                $datas = $xlsx->rows(0);
                                $kayit_id=kayit_bilgi_getir($db);
                                if($num_cols==37)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=1;$i<$num_rows;$i++)
                                    {
                                        $risk_tespit_tarihi=guvenlik($datas[$i][1]);
                                        $risk_sorusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                        $risk=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                        $surec=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                        if(!empty($surec))
                                        {
                                            $surec_kontrol=$db->listele("surec","*","surec=? AND durum=?",array($surec,1));
                                            if(count($surec_kontrol)==0)
                                            {
                                                $db->ekle("surec","surec,durum,kayit_id",'?,?,?',array($surec,1,$kayit_id));
                                            }
                                        }
                                        $risk_sinifi=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                        $birim=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                        $risk_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                        $zaafiyet=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                        if(!empty($zaafiyet))
                                        {
                                            $zaafiyet_kontrol=$db->listele("zaafiyetler","*","adi=? AND durum=?",array($zaafiyet,1));
                                            if(count($zaafiyet_kontrol)==0)
                                            {
                                                $zaafiyet_no_dizi=$db->listele("zaafiyetler","*","durum >= ? ORDER BY sira DESC ",array(0));
                                                if(count($zaafiyet_no_dizi)>0)
                                                {
                                                    $sira=(int)$zaafiyet_no_dizi[0]["sira"]+1;
                                                    if(in_array($sira,array(1,2,3,4,5,6,7,8,9)))
                                                    {
                                                        $zaafiyet_no='Z-0'.$sira;
                                                    }
                                                    else
                                                    {
                                                        $zaafiyet_no='Z-'.$sira;
                                                    }
                                                }
                                                else
                                                {
                                                    $sira=1;
                                                    $zaafiyet_no='Z-0'.$sira;
                                                }


                                                $db->ekle("zaafiyetler","adi,sira,zaafiyet_no,durum,kayit_id",'?,?,?,?,?',array($zaafiyet,$sira,$zaafiyet_no,1,$kayit_id));
                                            }
                                        }
                                        $uygulanan_kontroller=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                        $tehdit=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                        if(!empty($tehdit))
                                        {
                                            $tehdit_kontrol=$db->listele("tehdit","*","tehdit=? AND durum=?",array($tehdit,1));
                                            if(count($tehdit_kontrol)==0)
                                            {
                                                $tehdit_no_dizi=$db->listele("tehdit","*","durum >= ? ORDER BY sira DESC ",array(0));
                                                if(count($tehdit_no_dizi)>0)
                                                {
                                                    $sira=(int)$tehdit_no_dizi[0]["sira"]+1;
                                                    if(in_array($sira,array(1,2,3,4,5,6,7,8,9)))
                                                    {
                                                        $tehdit_no='T-0'.$sira;
                                                    }
                                                    else
                                                    {
                                                        $tehdit_no='T-'.$sira;
                                                    }
                                                }
                                                else
                                                {
                                                    $sira=1;
                                                    $tehdit_no='T-0'.$sira;
                                                }


                                                $db->ekle("tehdit","tehdit,sira,tehdit_no,durum,kayit_bilgi",'?,?,?,?,?',array($tehdit,$sira,$tehdit_no,1,$kayit_id));
                                            }
                                        }
                                        $gizlilik=guvenlik($datas[$i][11]);
                                        $butunluk=guvenlik($datas[$i][12]);
                                        $eriselebilirlik=guvenlik($datas[$i][13]);

                                        $etki=guvenlik($datas[$i][14]);
                                        $olasilik=guvenlik($datas[$i][15]);
                                        $risk_karari=guvenlik($datas[$i][19]);
                                        if(!empty($risk_karari))
                                        {
                                            $risk_isleme_stratejileri_kontrol=$db->listele("risk_isleme_stratejileri","*","strateji=? AND durum=?",array($risk_karari,1));
                                            if(count($risk_isleme_stratejileri_kontrol)==0)
                                            {
                                                $db->ekle("risk_isleme_stratejileri","strateji,durum,kayit_bilgi","?,?,?",array($risk_karari,1,$kayit_id));
                                            }
                                        }

                                        $risk_durumu=guvenlik($datas[$i][20]);


                                        $aksiyon=guvenlik($datas[$i][21]);
                                        $firsatlar=guvenlik($datas[$i][22]);
                                        $hedeflenen_aksiyon_baslangic_tarihi=guvenlik($datas[$i][23]);
                                        $aksiyon_baslangic_tarihi=guvenlik($datas[$i][24]);
                                        $hedeflenen_aksiyon_bitis_tarihi=guvenlik($datas[$i][25]);
                                        $aksiyon_bitis_tarihi=guvenlik($datas[$i][26]);
                                        $aksiyon_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][27]));
                                        $etkinlik_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][28]));
                                        $etkinlik_degerlendirme_tarihi=guvenlik($datas[$i][29]);
                                        $kontrol_maddesi=guvenlik(ilk_harf_buyuk_yap($datas[$i][30]));
                                        if(!empty($kontrol_maddesi))
                                        {
                                            $kontrol_maddesi_dizi= explode(',',$kontrol_maddesi);
                                            foreach($kontrol_maddesi_dizi as $kmd)
                                            {
                                                if(!empty($kmd))
                                                {
                                                   $kontrol= $db->listele('tehdit_kontrol_listesi','*','kriter=? AND durum=?',array(ilk_harf_buyuk_yap($kmd),1));
                                                   if(count($kontrol)==0)
                                                   {
                                                       $db->ekle('tehdit_kontrol_listesi','kriter,durum','?,?',array(ilk_harf_buyuk_yap($kmd),1));
                                                   }

                                                }

                                            }
                                        }


                                        $risk_gozdengecirme_sonrasi_etki=guvenlik($datas[$i][31]);
                                        $risk_gozdengecirme_olasilik=guvenlik($datas[$i][32]);
                                        $risk_gozdengecirme_tarihi=guvenlik($datas[$i][34]);
                                        $risk_gozdengecirme_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][35]));
                                         $oran=(int)($i/$num_rows*100);
                                        oran_oku("dosya.txt",$i.".satır verileri ilgili alanlara kaydedildi.",$oran);
                                    }

                                    for($i=1;$i<$num_rows;$i++)
                                    {

                                        $risk_tespit_tarihi=tarih_veritabaninagore($datas[$i][1]);

                                        $risk_sorusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][2]));
                                        $risk=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                        $surec=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));

                                        $risk_sinifi=guvenlik(ilk_harf_buyuk_yap($datas[$i][5]));
                                        //$birim=guvenlik(ilk_harf_buyuk_yap($datas[$i][6]));
                                        $risk_sahibi=guvenlik(ilk_harf_buyuk_yap($datas[$i][7]));
                                        $zaafiyet=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                        if(!empty($zaafiyet))
                                        {
                                            $zaafiyet_kontrol=$db->listele("zaafiyetler","*","adi=? AND durum=?",array($zaafiyet,1));
                                            if(count($zaafiyet_kontrol)==0)
                                            {
                                                $zaafiyet_no_dizi=$db->listele("zaafiyetler","*","durum >= ? ORDER BY sira DESC ",array(0));
                                                if(count($zaafiyet_no_dizi)>0)
                                                {
                                                    $sira=(int)$zaafiyet_no_dizi[0]["sira"]+1;
                                                    if(in_array($sira,array(1,2,3,4,5,6,7,8,9)))
                                                    {
                                                        $zaafiyet_no='Z-0'.$sira;
                                                    }
                                                    else
                                                    {
                                                        $zaafiyet_no='Z-'.$sira;
                                                    }
                                                }
                                                else
                                                {
                                                    $sira=1;
                                                    $zaafiyet_no='Z-0'.$sira;
                                                }


                                                $db->ekle("zaafiyetler","adi,sira,zaafiyet_no,durum,kayit_id",'?,?,?,?,?',array($zaafiyet,$sira,$zaafiyet_no,1,$kayit_id));
                                            }
                                        }
                                        $uygulanan_kontroller=guvenlik(ilk_harf_buyuk_yap($datas[$i][9]));
                                        $tehdit=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                        if(!empty($tehdit))
                                        {
                                            $tehdit_kontrol=$db->listele("tehdit","*","tehdit=? AND durum=?",array($tehdit,1));
                                            if(count($tehdit_kontrol)==0)
                                            {
                                                $tehdit_no_dizi=$db->listele("tehdit","*","durum >= ? ORDER BY sira DESC ",array(0));
                                                if(count($tehdit_no_dizi)>0)
                                                {
                                                    $sira=(int)$tehdit_no_dizi[0]["sira"]+1;
                                                    if(in_array($sira,array(1,2,3,4,5,6,7,8,9)))
                                                    {
                                                        $tehdit_no='T-0'.$sira;
                                                    }
                                                    else
                                                    {
                                                        $tehdit_no='T-'.$sira;
                                                    }
                                                }
                                                else
                                                {
                                                    $sira=1;
                                                    $tehdit_no='T-0'.$sira;
                                                }


                                                $db->ekle("tehdit","tehdit,sira,tehdit_no,durum,kayit_bilgi",'?,?,?,?,?',array($tehdit,$sira,$tehdit_no,1,$kayit_id));
                                            }
                                        }
                                        $gizlilik=guvenlik($datas[$i][11]);
                                        $butunluk=guvenlik($datas[$i][12]);
                                        $eriselebilirlik=guvenlik($datas[$i][13]);

                                        $etki=guvenlik($datas[$i][14]);
                                        $olasilik=guvenlik($datas[$i][15]);
                                        $risk_karari=guvenlik($datas[$i][19]);
                                        if(!empty($risk_karari))
                                        {
                                            $risk_isleme_stratejileri_kontrol=$db->listele("risk_isleme_stratejileri","*","strateji=? AND durum=?",array($risk_karari,1));
                                            if(count($risk_isleme_stratejileri_kontrol)==0)
                                            {
                                                $db->ekle("risk_isleme_stratejileri","strateji,durum,kayit_bilgi","?,?,?",array($risk_karari,1,$kayit_id));
                                            }
                                        }

                                        $risk_durumu=guvenlik($datas[$i][20]);


                                        $aksiyon=guvenlik($datas[$i][21]);
                                        $firsatlar=guvenlik($datas[$i][22]);
                                        $hedeflenen_aksiyon_baslangic_tarihi=guvenlik($datas[$i][23]);
                                        $aksiyon_baslangic_tarihi=guvenlik($datas[$i][24]);
                                        $hedeflenen_aksiyon_bitis_tarihi=guvenlik($datas[$i][25]);
                                        $aksiyon_bitis_tarihi=guvenlik($datas[$i][26]);
                                        $aksiyon_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][27]));
                                        $etkinlik_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][28]));
                                        $etkinlik_degerlendirme_tarihi=guvenlik($datas[$i][29]);
                                        $kontrol_maddesi=guvenlik(ilk_harf_buyuk_yap($datas[$i][30]));
                                        if(!empty($kontrol_maddesi))
                                        {
                                            $kontrol_maddesi_dizi= explode(',',$kontrol_maddesi);
                                            foreach($kontrol_maddesi_dizi as $kmd)
                                            {
                                                if(!empty($kmd))
                                                {
                                                    $db->ekle('tehdit_kontrol_listesi','kriter,durum','?,?',array(ilk_harf_buyuk_yap($kmd),1));
                                                }

                                            }
                                        }


                                        $risk_gozdengecirme_sonrasi_etki=guvenlik($datas[$i][31]);
                                        $risk_gozdengecirme_olasilik=guvenlik($datas[$i][32]);
                                        $risk_gozdengecirme_tarihi=guvenlik($datas[$i][34]);
                                        $risk_gozdengecirme_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][35]));



                                        if(!empty($surec))
                                        {
                                            $surec_kontrol=$db->listele("surec","*","surec=? AND durum=?",array($surec,1));
                                            if(count($surec_kontrol)>0)
                                            {
                                                $surec_id=$surec_kontrol[0]["id"];
                                            }

                                        }
                                        $varlik_degeri='';
                                        $gizlilik_yeni='';
                                        $etki_yeni='';
                                        $olasilik_yeni='';
                                        $risk_puani='';
                                        if(!empty($gizlilik) && is_numeric($gizlilik) && $gizlilik>0 && $gizlilik<6)
                                        {
                                            $gizlilik_yeni=$gizlilik;
                                        }
                                        if(!empty($butunluk) && is_numeric($butunluk) && $butunluk>0 && $butunluk<6)
                                        {
                                            $butunluk_yeni=$butunluk;
                                        }
                                        if(!empty($eriselebilirlik) && is_numeric($eriselebilirlik) && $eriselebilirlik>0 && $eriselebilirlik<6)
                                        {
                                            $eriselebilirlik_yeni=$eriselebilirlik;
                                        }
                                        if(!empty($etki) && is_numeric($etki) && $etki>0 && $etki<6)
                                        {
                                            $etki_yeni=$etki;
                                        }
                                        if(!empty($olasilik) && is_numeric($olasilik) && $olasilik>0 && $olasilik<6)
                                        {
                                            $olasilik_yeni=$olasilik;
                                        }

                                        if($gizlilik_yeni!='' && $butunluk_yeni!='' && $eriselebilirlik_yeni!='')
                                        {
                                            $varlik_degeri=max($gizlilik_yeni,$butunluk_yeni,$eriselebilirlik_yeni);
                                        }
                                        if($olasilik_yeni!='' && $etki_yeni!='')
                                        {
                                            $risk_puani=$olasilik_yeni*$etki_yeni;
                                        }
                                        $risk_derecesi='';
                                        $risk_onceliklendirme='';
                                        $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=?",array(1));
                                        if(count($risk_seviyeleri)>0)
                                        {
                                            foreach ($risk_seviyeleri as $rs)
                                            {
                                                if($rs["max"]>=$risk_puani && $rs["min"]<=$risk_puani)
                                                {
                                                    $risk_derecesi=$rs["seviye"];
                                                    $risk_onceliklendirme=$rs["onceliklendirme"];
                                                    break;
                                                }
                                            }
                                        }
                                        $risk_isleme_stratejisi='';
                                        if(!empty($risk_karari))
                                        {
                                           $risk_isleme_stratejileri_kontrol2= $db->listele('risk_isleme_stratejileri','*','strateji=? AND durum=?',array($risk_karari,1));
                                           if(count($risk_isleme_stratejileri_kontrol2)>0)
                                           {
                                               $risk_isleme_stratejisi=$risk_isleme_stratejileri_kontrol2[0]["id"];
                                           }
                                        }

                                        $risk_no=md5($_POST["birim"].$surec_id.$risk);
                                       $degerler=array(
                                            'risk_tespit_tarihi'=>$risk_tespit_tarihi,
                                            'risk_sorusu'=>$risk_sorusu,
                                             'risk'=>$risk,
                                             'surec_id'=>$surec_id,
                                             'birim_id'=>$_POST["birim"],
                                              'risk_no'=>$risk_no,
                                           'risk_sinifi'=>$risk_sinifi,
                                            'sorumlu'=>$risk_sahibi,
                                           'uygulanan_kontrol'=>$uygulanan_kontroller,
                                           'gizlilik'=>$gizlilik_yeni,
                                           'butunluk'=>$butunluk_yeni,
                                           'erisilebilirlik'=>$eriselebilirlik_yeni,
                                           'varlik_degeri'=>$varlik_degeri,
                                           'olasilik'=>$olasilik_yeni,
                                           'etki'=>$etki_yeni,
                                           'risk_degeri'=>$risk_puani,
                                           'risk_derecesi'=>$risk_derecesi,
                                           'risk_onceliklendirme'=>$risk_onceliklendirme,
                                           'risk_isleme_stratejisi'=>$risk_isleme_stratejisi,
                                           'risk_durumu'=>$risk_durumu,
                                           'durum'=>1,
                                           'kayit_bilgi'=>$kayit_id,
                                           'donem_id'=>$_SESSION["kullanici_bilgi"]["donem_id"]
                                        );
                                      $risk_kontrol= $db->listele("risk_tanimlama","*","risk_no=? AND durum=?",array($risk_no,1));
                                      if(count($risk_kontrol)==0)
                                      {
                                          $alanlar='';
                                          $fake='';
                                          $data=array();
                                          $key_sira=0;
                                          foreach ($degerler as $alan=>$dgr)
                                          {
                                              if($key_sira==0)
                                              {
                                                  $alanlar=$alan;
                                                  $fake='?';
                                              }
                                              else
                                              {
                                                  $alanlar.=','.$alan;
                                                  $fake.=',?';
                                              }
                                              $data[]=$dgr;
                                                  $key_sira++;
                                          }

                                          $db->ekle("risk_tanimlama",$alanlar,$fake,$data);

                                      }

                                        $oran=(int)($i/$num_rows*100);
                                        oran_oku("dosya.txt",$i." satır riski kaydedildi.",$oran);

                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 37 adet sütun başlığı olmalıdır. + ";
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
                    echo "1";
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            break;
        case 'excel_risk_kayit':
            if(isset($_FILES['excel_dosya']['name']) && isset($_POST['birim']) && !yasakli_kontrol($_FILES['excel_dosya']['name']))
            {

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
                                $kayit_id=kayit_bilgi_getir($db);
                                if($num_cols==37)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    $oran=1;
                                    oran_oku("dosya.txt","Risk sonrası değerlendirme ve aksiyon planı yüklenmeye başladı",$oran);
                                    for($i=1;$i<$num_rows;$i++)
                                    {


                                        $risk=guvenlik(ilk_harf_buyuk_yap($datas[$i][3]));
                                        $surec=guvenlik(ilk_harf_buyuk_yap($datas[$i][4]));
                                        if(!empty($surec))
                                        {
                                            $surec_kontrol=$db->listele("surec","*","surec=? AND durum=?",array($surec,1));
                                            if(count($surec_kontrol)>0)
                                            {
                                                $surec_id=$surec_kontrol[0]["id"];
                                            }

                                        }
                                        $risk_no=md5($_POST["birim"].$surec_id.$risk);

                                        $risk_kontrol= $db->listele("risk_tanimlama","*","risk_no=? AND durum=?",array($risk_no,1));
                                        if(count($risk_kontrol)>0)
                                        {
                                            $risk_id=$risk_kontrol[0]["id"];
                                            $zaafiyet=guvenlik(ilk_harf_buyuk_yap($datas[$i][8]));
                                            if(!empty($zaafiyet))
                                            {
                                                $zaafiyet_kontrol=$db->listele("zaafiyetler","*","adi=? AND durum=?",array($zaafiyet,1));
                                                if(count($zaafiyet_kontrol)>0)
                                                {
                                                   $risk_zaafiyet_kontrol= $db->listele("risk_zaafiyet",'*','risk_id=? AND durum=?',array($risk_id,1));
                                                   if(count($risk_zaafiyet_kontrol)>0)
                                                   {
                                                       $db->guncelle("risk_zaafiyet","durum=?",array(0,$risk_id),"risk_id=?");
                                                   }

                                                    $db->ekle('risk_zaafiyet',"durum,risk_id,zaafiyet_id",'?,?,?',array(1,$risk_id,$zaafiyet_kontrol[0]["id"]));

                                                }
                                            }
                                            $tehdit=guvenlik(ilk_harf_buyuk_yap($datas[$i][10]));
                                            if(!empty($tehdit))
                                            {
                                                $tehdit_kontrol=$db->listele("tehdit","*","tehdit=? AND durum=?",array($tehdit,1));
                                                if(count($tehdit_kontrol)>0)
                                                {

                                                    $risk_tehdit_kontrol= $db->listele("risk_tehdit",'*','risk_id=? AND durum=?',array($risk_id,1));
                                                    if(count($risk_tehdit_kontrol)>0)
                                                    {
                                                        $db->guncelle("risk_tehdit","durum=?",array(0,$risk_id),"risk_id=?");
                                                    }

                                                    $db->ekle("risk_tehdit","risk_id,tehdit_id,durum",'?,?,?',array($risk_id,$tehdit_kontrol[0]["id"],1));
                                                }
                                            }
                                            $kontrol_maddesi=guvenlik(ilk_harf_buyuk_yap($datas[$i][30]));
                                            if(!empty($kontrol_maddesi))
                                            {
                                                $tehdit_kontrol_listesi_kontrol=$db->listele("tehdit_kontrol_listesi","*","kriter=? AND durum=?",array($kontrol_maddesi,1));
                                                if(count($tehdit_kontrol_listesi_kontrol)>0)
                                                {

                                                    $risk_kontrol_madde_kontrol= $db->listele("risk_kontrol_madde",'*','risk_id=? AND durum=?',array($risk_id,1));
                                                    if(count($risk_kontrol_madde_kontrol)>0)
                                                    {
                                                        $db->guncelle("risk_kontrol_madde","durum=?",array(0,$risk_id),"risk_id=?");
                                                    }

                                                    $db->ekle("risk_kontrol_madde","risk_id,madde_id,durum",'?,?,?',array($risk_id,$tehdit_kontrol_listesi_kontrol[0]["id"],1));
                                                }
                                            }

                                            $aksiyon=guvenlik($datas[$i][21]);
                                            $firsatlar=guvenlik($datas[$i][22]);
                                            $hedeflenen_aksiyon_baslangic_tarihi=tarih_veritabaninagore(guvenlik($datas[$i][23]));
                                            $aksiyon_baslangic_tarihi=tarih_veritabaninagore(guvenlik($datas[$i][24]));
                                            $hedeflenen_aksiyon_bitis_tarihi=tarih_veritabaninagore(guvenlik($datas[$i][25]));
                                            $aksiyon_bitis_tarihi=tarih_veritabaninagore(guvenlik($datas[$i][26]));
                                            $aksiyon_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][27]));

                                                if(!empty($aksiyon) && !empty($hedeflenen_aksiyon_baslangic_tarihi) && !empty($aksiyon_baslangic_tarihi)  && !empty($hedeflenen_aksiyon_bitis_tarihi)  && !empty($aksiyon_bitis_tarihi))
                                                {
                                                    $risk_aksiyon_kontrol=$db->listele('risk_aksiyon','*',"risk_id=? AND durum=?",array($risk_id,1));
                                                    if(count($risk_aksiyon_kontrol)>0)
                                                    {
                                                        $db->guncelle('risk_aksiyon','durum=?',array(0,$risk_id),'risk_id=?');
                                                    }
                                                    $db->ekle('risk_aksiyon',
                                                        'risk_id,baslangic_tarihi,bitis_tarihi,hedeflenen_baslangic_tarihi,hedeflenen_bitis_tarihi,aksiyon_plani,yaratacagi_etki,sorumlu,durum,kayit_bilgi',
                                                    '?,?,?,?,?,?,?,?,?,?',
                                                    array($risk_id,$aksiyon_baslangic_tarihi,$aksiyon_bitis_tarihi,$hedeflenen_aksiyon_baslangic_tarihi,$hedeflenen_aksiyon_bitis_tarihi,$aksiyon,$firsatlar,$aksiyon_sorumlusu,1,$kayit_id)
                                                    );
                                                }

                                            $etkinlik_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][28]));
                                            $etkinlik_degerlendirme_tarihi=guvenlik($datas[$i][29]);
                                            $risk_gozdengecirme_sonrasi_etki=guvenlik($datas[$i][31]);
                                            $risk_gozdengecirme_olasilik=guvenlik($datas[$i][32]);
                                            $risk_gozdengecirme_tarihi=guvenlik($datas[$i][34]);
                                            $risk_gozdengecirme_sorumlusu=guvenlik(ilk_harf_buyuk_yap($datas[$i][35]));

                                            if(!empty($etkinlik_sorumlusu) || !empty($etkinlik_degerlendirme_tarihi) || !empty($risk_gozdengecirme_sonrasi_etki) || !empty($risk_gozdengecirme_olasilik) || !empty($risk_gozdengecirme_tarihi) || !empty($risk_gozdengecirme_sorumlusu))
                                            {
                                                if(!empty($etkinlik_degerlendirme_tarihi))
                                                {
                                                    $etkinlik_degerlendirme_tarihi=tarih_veritabaninagore($etkinlik_degerlendirme_tarihi);
                                                }
                                                if(!empty($risk_gozdengecirme_tarihi))
                                                {
                                                    $risk_gozdengecirme_tarihi=tarih_veritabaninagore($risk_gozdengecirme_tarihi);
                                                }



                                                $yeni_olasilik='';
                                                $yeni_etki='';
                                                $yeni_risk_degeri='';
                                                $yeni_risk_derecesi='';
                                                if(!empty($risk_gozdengecirme_sonrasi_etki) && is_numeric($risk_gozdengecirme_sonrasi_etki) && $risk_gozdengecirme_sonrasi_etki>0 && $risk_gozdengecirme_sonrasi_etki<6)
                                                {
                                                    $yeni_etki=$risk_gozdengecirme_sonrasi_etki;
                                                }
                                                if(!empty($risk_gozdengecirme_olasilik) && is_numeric($risk_gozdengecirme_olasilik) && $risk_gozdengecirme_olasilik>0 && $risk_gozdengecirme_olasilik<6)
                                                {
                                                    $yeni_olasilik=$risk_gozdengecirme_olasilik;
                                                }
                                                if($yeni_olasilik!='' && $yeni_etki!='')
                                                {
                                                    $yeni_risk_degeri=$yeni_olasilik*$yeni_etki;
                                                    $risk_seviyeleri= $db->listele("risk_seviyeleri","*","durum=?",array(1));
                                                    if(count($risk_seviyeleri)>0)
                                                    {
                                                        foreach ($risk_seviyeleri as $rs)
                                                        {
                                                            if($rs["max"]>=$yeni_risk_degeri && $rs["min"]<=$yeni_risk_degeri)
                                                            {
                                                                $yeni_risk_derecesi=$rs["seviye"];
                                                                break;
                                                            }


                                                        }

                                                    }

                                                }
                                              $risk_onlem_sonrasi_kontrol=$db->listele('risk_onlem_sonrasi','*','risk_id=? AND durum=?',array($risk_id,1));
                                                if(count($risk_onlem_sonrasi_kontrol)>0)
                                                {
                                                    $db->guncelle('risk_onlem_sonrasi','durum=?',array(0,$risk_id),'risk_id=?');
                                                }
                                                $db->ekle('risk_onlem_sonrasi',
                                                    'risk_id,olasilik,etki,risk_degeri,risk_derecesi,sorumlu,degerlendirme_tarihi,gozden_gecirme_sorumlusu,gozden_gecirme_tarihi,durum,	kayit_bilgi',
                                                '?,?,?,?,?,?,?,?,?,?,?',
                                                    array($risk_id,$yeni_olasilik,$yeni_etki,$yeni_risk_degeri,$yeni_risk_derecesi,$etkinlik_sorumlusu,$etkinlik_degerlendirme_tarihi,$risk_gozdengecirme_sorumlusu,$risk_gozdengecirme_tarihi,1,$kayit_id)
                                                );

                                            }



                                        }
                                        $oran=(int)($i/$num_rows*100);
                                        oran_oku("dosya.txt",$i. ".satır Risk sonrası değerlendirme ve aksiyon planı yüklendi",$oran);
                                    }
                                }
                                else
                                {
                                    $hatalar_metin.=" 37 adet sütun başlığı olmalıdır. + ";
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
                    echo "1";
                }
                else
                {
                    echo $hatalar_metin;
                }

            }
            break;
        case 'db_risk_veri_sil':
            $db->test_risk_verilerini_temizle();
            echo 'BAŞARILI';
            break;
        case 'deneme':
            require_once 'Tablo.php';
            $tablo=new Tablo();
            $tablo->setAnatablo('risk_tanimlama');
            $tablo->setSqlSorgu('SELECT
risk_tanimlama.id,
risk_tanimlama.risk_tespit_tarihi,
risk_tanimlama.risk,
risk_tanimlama.risk_sorusu,
risk_tanimlama.risk_sinifi,
risk_tanimlama.varlik_degeri,
risk_tanimlama.olasilik,
risk_tanimlama.etki,
risk_tanimlama.risk_degeri,
risk_tanimlama.risk_derecesi,
risk_tanimlama.uygulanan_kontrol,
surec.surec,
birim.adi AS birim,
risk_isleme_stratejileri.strateji
FROM `risk_tanimlama`
LEFT JOIN surec ON surec.id=risk_tanimlama.surec_id
LEFT JOIN birim ON birim.id=risk_tanimlama.birim_id
LEFT JOIN risk_isleme_stratejileri ON risk_isleme_stratejileri.id=risk_tanimlama.risk_isleme_stratejisi 

');
$izinverilen_birimler=birim_bagli_birimler($db, $_SESSION["kullanici_bilgi"]["kul_birim_id"]);

            $tablo->setGosterilecekalanlar(array('id','risk_tespit_tarihi','risk','risk_sorusu','risk_sinifi','varlik_degeri','surec','olasilik','etki','risk_degeri'));
            $tablo->setTablobasliklari(array('#','Risk Tespit Tarihi','Risk','Risk Sorusu','Risk Sınıfı','Varlık Değeri','Süreç','Olasılık','Etki','Risk Değeri'));
            $eklenecek='';
           if(isset($_POST['durum']) && !empty($_POST['durum']))
           {
               $tablo->addwhere(array('risk_tanimlama.durum'=>1));
               $eklenecek.="'".$_POST['durum']."',";
           }
           else
           {
               $eklenecek.="'0',";
           }


            if(isset($_POST['birim_id']) && !empty($_POST['birim_id']))
            {
                $tablo->addwhere(array('risk_tanimlama.birim_id'=>$_POST['birim_id']));
                $eklenecek.="'".$_POST['birim_id']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['surec_id']) && !empty($_POST['surec_id']))
            {
                $tablo->addwhere(array('risk_tanimlama.surec_id'=>$_POST['surec_id']));
                $eklenecek.="'".$_POST['surec_id']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk_sinifi']) && !empty($_POST['risk_sinifi']))
                {
                    $tablo->addwhere(array('risk_sinifi'=>$_POST['risk_sinifi']));
                    $eklenecek.="'".$_POST['risk_sinifi']."',";
                }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk']) && !empty($_POST['risk']))
            {
                $tablo->addwhere(array('risk'=>$_POST['risk']));
                $eklenecek.="'".$_POST['risk']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk_derecesi']) && !empty($_POST['risk_derecesi']))
            {
                $tablo->addwhere(array('risk_derecesi'=>$_POST['risk_derecesi']));
                $eklenecek.="'".$_POST['risk_derecesi']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['tespit_tarihi']) && !empty($_POST['tespit_tarihi']))
            {
                $tablo->addwhere(array('risk_tespit_tarihi'=>$_POST['tespit_tarihi']));
                $eklenecek.="'".$_POST['tespit_tarihi']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['strateji']) && !empty($_POST['strateji']))
            {
                $tablo->addwhere(array('risk_isleme_stratejisi'=>$_POST['strateji']));
                $eklenecek.="'".$_POST['strateji']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(count($izinverilen_birimler)>0)
            {
                foreach ($izinverilen_birimler as $brm)
                {
                    $tablo->addorwhere(array('risk_tanimlama.birim_id'=>$brm));
                }
            }



            if(isset($_POST["start"]) && is_numeric($_POST["start"]))
            {
                $tablo->setStart($_POST["start"]);
                $aktifsira=$_POST["start"]/$tablo->getLength();
                $tablo->setAktiflink(($aktifsira));
            }
            if(isset($_POST["order"]))
            {
                $tablo->setOrder($_POST["order"]);
            }
            $alldatas=$tablo->get_alldatas();
            $donecek='';
            if(count($alldatas)>0)
            {     $sira=0;
                foreach($alldatas as $alldata)
                {
                    $sira++;
                    $tehdit_kontrol=$db->listele("risk_tehdit","*","durum=? AND risk_id=?",array(1,$alldata["id"]));
                    $tehditler_birlesik="";
                    if(count($tehdit_kontrol)>0)
                    {
                        foreach($tehdit_kontrol as $tk)
                        {
                            $tehdit_bilgi_kontrol=$db->listele("tehdit","*","id=?",array($tk["tehdit_id"]));
                            $tehditler_birlesik.='<p>'.$tehdit_bilgi_kontrol[0]["tehdit"].'</p>';
                        }
                    }
                    $donecek.='<tr>';
                    $donecek.='<td>'.($sira+$tablo->getStart()).'</td>';
                    $donecek.='<td>'.$alldata["birim"].'</td>';
                    $donecek.='<td>'.$alldata["surec"].'</td>';
                    $donecek.='<td>'.tarih_cevir($alldata["risk_tespit_tarihi"]).'</td>';
                    $donecek.='<td>'.$alldata["risk"].'</td>';
                    $donecek.='<td>'.$alldata["risk_sorusu"].'</td>';
                    $donecek.='<td>'.$alldata["risk_sinifi"].'</td>';
                    $donecek.='<td>'.$alldata["strateji"].'</td>';
                    $donecek.='<td>'.$alldata["risk_derecesi"].'</td>';
                    $donecek.='<td>'.$tehditler_birlesik.'</td>';

                  if(!isset($_POST["islemsiz"]))
                  {
                      $donecek.='<td><a class="btn btn-secondary"  href="'.$_POST["type"].'risk.php?islem=ayrinti&id='.base64_encode($alldata["id"]).'"><i class="fa fa-info"></i></a></td>';
                      $donecek.='<td><a class="btn btn-warning"  href="'.$_POST["type"].'risk.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-edit"></i></a></td>';
                      $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-trash"></i></a></td>';
                      $donecek.='<td><a class="btn btn-info"  href="'.$_POST["type"].'risk_aksiyon.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-plus"></i></a></td>';
                      $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk_aksiyon.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-minus"></i></a></td>';
                      $donecek.='<td><a class="btn btn-success"  href="'.$_POST["type"].'risk_gozden_gecirme.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-edit"></i></a></td>';
                      $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk_gozden_gecirme.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-trash"></i></a></td>';
                  }
                  else
                  {
                      $donecek.='<td><a class="btn btn-secondary" href="'.$_POST["type"].'risk_listesi.php?islem=ayrinti&id='.base64_encode($alldata["id"]).'"><i class="fa fa-info"></i></a></td>';
                  }

                    $donecek.='</tr>';
                }
            }
            $response['tablo']=$donecek;
            $response['order']=$tablo->getOrder();
            $response['start']=$tablo->getStart();
            $response['aktif']=$tablo->getAktiflink();
            $response['toplam']=$tablo->get_total();
            $response['toplam_searchsonrasi']=$tablo->get_total_for_pagination();
            $response['toplam_where']=count($tablo->getWhere());


            $start='';


            $pag='<nav aria-label="Page navigation example"><ul class="pagination">';

            $toplam=ceil(($tablo->get_total_for_pagination()/$tablo->getLength()));

            if(count($tablo->getWhere()))

            if($toplam<=10)
            {
                if($tablo->getAktiflink()>0)
                {
                    $start=(($tablo->getAktiflink() - 1) * $tablo->getLength());
                    $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                    $pag .= '<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link">Önceki</a></li>';
                }
                for($i=0;$i<$toplam;$i++)
                {
                    if($tablo->getAktiflink()==$i)
                    {
                        $start=$i*$tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";

                        $pag.='<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link"><b>'.($i+1).'</b></a></li>';
                    }
                    else
                    {
                        $start=$i*$tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag.='<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link">'.($i+1).'</a></li>';
                    }

                }
                if($tablo->getAktiflink()<($toplam-1))
                {
                    $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                    $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                    $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'" >Sonraki</a></li>';
                }
            }
            else if($toplam>10)
            {
                if($tablo->getAktiflink()<10)
                {
                    if($tablo->getAktiflink()>0)
                    {
                        $start=($tablo->getAktiflink() - 1) * $tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag .= '<li  class="page-item"><a onclick="'.$metot.'" onclick="'.$metot.'" onclick="'.$metot.'"  class="page-link"  v-data="'.$start.'" >Önceki</a></li>';
                    }
                    for($i=0;$i<11;$i++)
                    {
                        if($tablo->getAktiflink()==$i)
                        {
                            $start=$i*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag.='<li class="page-item"><a onclick="'.$metot.'"  class="page-link" v-data="'.$start.'" ><b>'.($i+1).'</b></a></li>';
                        }
                        else
                        {
                            $start=$i*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'">'.($i+1).'</a></li>';
                        }

                    }
                    if($tablo->getAktiflink()<($toplam-1))
                    {
                        $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'" >Sonraki</a></li>';
                    }
                }
                else
                {
                    if($tablo->getAktiflink()>0)
                    {
                        $start=($tablo->getAktiflink() - 1) * $tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag .= '<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'">Önceki</a></li>';
                    }
                    for($i=($tablo->getAktiflink()-3);$i<=$tablo->getAktiflink()+3;$i++)
                    {
                        if($i>0 && $i<$toplam)
                        {
                            if($tablo->getAktiflink()==$i)
                            {
                                $start=$i*$tablo->getLength();
                                $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'" ><b>'.($i+1).'</b></a></li>';
                            }
                            else
                            {    $start=$i*$tablo->getLength();
                                $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'">'.($i+1).'</a></li>';
                            }
                        }


                    }
                    if($tablo->getAktiflink()<($toplam-1))
                    {
                        $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'">Sonraki</a></li>';
                    }

                }



            }

            $pag.='<nav aria-label="Page navigation example">  <ul class="pagination">';
            $response['pagination']=$pag;


            echo json_encode($response);
            break;
        case 'deneme_kullanici':
            break;
        case 'deneme_admin':
            require_once 'Tablo.php';
            $tablo=new Tablo();
            $tablo->setAnatablo('risk_tanimlama');
            $tablo->setSqlSorgu('SELECT
risk_tanimlama.id,
risk_tanimlama.risk_tespit_tarihi,
risk_tanimlama.risk,
risk_tanimlama.risk_sorusu,
risk_tanimlama.risk_sinifi,
risk_tanimlama.varlik_degeri,
risk_tanimlama.olasilik,
risk_tanimlama.etki,
risk_tanimlama.risk_degeri,
risk_tanimlama.risk_derecesi,
risk_tanimlama.uygulanan_kontrol,
surec.surec,
birim.adi AS birim,
risk_isleme_stratejileri.strateji
FROM `risk_tanimlama`
LEFT JOIN surec ON surec.id=risk_tanimlama.surec_id
LEFT JOIN birim ON birim.id=risk_tanimlama.birim_id
LEFT JOIN risk_isleme_stratejileri ON risk_isleme_stratejileri.id=risk_tanimlama.risk_isleme_stratejisi 

');


            $tablo->setGosterilecekalanlar(array('id','risk_tespit_tarihi','risk','risk_sorusu','risk_sinifi','varlik_degeri','surec','olasilik','etki','risk_degeri'));
            $tablo->setTablobasliklari(array('#','Risk Tespit Tarihi','Risk','Risk Sorusu','Risk Sınıfı','Varlık Değeri','Süreç','Olasılık','Etki','Risk Değeri'));
            $eklenecek='';
            if(isset($_POST['durum']) && !empty($_POST['durum']))
            {
                $tablo->addwhere(array('risk_tanimlama.durum'=>1));
                $eklenecek.="'".$_POST['durum']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }


            if(isset($_POST['birim_id']) && !empty($_POST['birim_id']))
            {
                $tablo->addwhere(array('risk_tanimlama.birim_id'=>$_POST['birim_id']));
                $eklenecek.="'".$_POST['birim_id']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['surec_id']) && !empty($_POST['surec_id']))
            {
                $tablo->addwhere(array('risk_tanimlama.surec_id'=>$_POST['surec_id']));
                $eklenecek.="'".$_POST['surec_id']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk_sinifi']) && !empty($_POST['risk_sinifi']))
            {
                $tablo->addwhere(array('risk_sinifi'=>$_POST['risk_sinifi']));
                $eklenecek.="'".$_POST['risk_sinifi']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk']) && !empty($_POST['risk']))
            {
                $tablo->addwhere(array('risk'=>$_POST['risk']));
                $eklenecek.="'".$_POST['risk']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['risk_derecesi']) && !empty($_POST['risk_derecesi']))
            {
                $tablo->addwhere(array('risk_derecesi'=>$_POST['risk_derecesi']));
                $eklenecek.="'".$_POST['risk_derecesi']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['tespit_tarihi']) && !empty($_POST['tespit_tarihi']))
            {
                $tablo->addwhere(array('risk_tespit_tarihi'=>$_POST['tespit_tarihi']));
                $eklenecek.="'".$_POST['tespit_tarihi']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }
            if(isset($_POST['strateji']) && !empty($_POST['strateji']))
            {
                $tablo->addwhere(array('risk_isleme_stratejisi'=>$_POST['strateji']));
                $eklenecek.="'".$_POST['strateji']."',";
            }
            else
            {
                $eklenecek.="'0',";
            }




            if(isset($_POST["start"]) && is_numeric($_POST["start"]))
            {
                $tablo->setStart($_POST["start"]);
                $aktifsira=$_POST["start"]/$tablo->getLength();
                $tablo->setAktiflink(($aktifsira));
            }
            if(isset($_POST["order"]))
            {
                $tablo->setOrder($_POST["order"]);
            }

            $alldatas=$tablo->get_alldatas();
            $donecek='';
            if(count($alldatas)>0)
            {     $sira=0;
                foreach($alldatas as $alldata)
                {
                    $sira++;
                    $tehdit_kontrol=$db->listele("risk_tehdit","*","durum=? AND risk_id=?",array(1,$alldata["id"]));
                    $tehditler_birlesik="";
                    if(count($tehdit_kontrol)>0)
                    {
                        foreach($tehdit_kontrol as $tk)
                        {
                            $tehdit_bilgi_kontrol=$db->listele("tehdit","*","id=?",array($tk["tehdit_id"]));
                            $tehditler_birlesik.='<p>'.$tehdit_bilgi_kontrol[0]["tehdit"].'</p>';
                        }
                    }
                    $donecek.='<tr>';
                    $donecek.='<td>'.($sira+$tablo->getStart()).'</td>';
                    $donecek.='<td>'.$alldata["birim"].'</td>';
                    $donecek.='<td>'.$alldata["surec"].'</td>';
                    $donecek.='<td>'.tarih_cevir($alldata["risk_tespit_tarihi"]).'</td>';
                    $donecek.='<td>'.$alldata["risk"].'</td>';
                    $donecek.='<td>'.$alldata["risk_sorusu"].'</td>';
                    $donecek.='<td>'.$alldata["risk_sinifi"].'</td>';
                    $donecek.='<td>'.$alldata["strateji"].'</td>';
                    $donecek.='<td>'.$alldata["risk_derecesi"].'</td>';
                    $donecek.='<td>'.$tehditler_birlesik.'</td>';

                    if(!isset($_POST["islemsiz"]))
                    {
                        $donecek.='<td><a class="btn btn-secondary"  href="'.$_POST["type"].'risk.php?islem=ayrinti&id='.base64_encode($alldata["id"]).'"><i class="fa fa-info"></i></a></td>';
                        $donecek.='<td><a class="btn btn-warning"  href="'.$_POST["type"].'risk.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-edit"></i></a></td>';
                        $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-trash"></i></a></td>';
                        $donecek.='<td><a class="btn btn-info"  href="'.$_POST["type"].'risk_aksiyon.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-plus"></i></a></td>';
                        $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk_aksiyon.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-minus"></i></a></td>';
                        $donecek.='<td><a class="btn btn-success"  href="'.$_POST["type"].'risk_gozden_gecirme.php?islem=guncelle&id='.base64_encode($alldata["id"]).'"><i class="fa fa-edit"></i></a></td>';
                        $donecek.='<td><a class="btn btn-danger"  href="'.$_POST["type"].'risk_gozden_gecirme.php?islem=sil&id='.base64_encode($alldata["id"]).'"><i class="fa fa-trash"></i></a></td>';
                    }
                    else
                    {
                        $donecek.='<td><a class="btn btn-secondary" href="'.$_POST["type"].'risk_listesi.php?islem=ayrinti&id='.base64_encode($alldata["id"]).'"><i class="fa fa-info"></i></a></td>';
                    }

                    $donecek.='</tr>';
                }
            }
            $response['tablo']=$donecek;
            $response['order']=$tablo->getOrder();
            $response['start']=$tablo->getStart();
            $response['aktif']=$tablo->getAktiflink();
            $response['toplam']=$tablo->get_total();
            $response['toplam_searchsonrasi']=$tablo->get_total_for_pagination();
            $response['toplam_where']=count($tablo->getWhere());


            $start='';


            $pag='<nav aria-label="Page navigation example"><ul class="pagination">';

            $toplam=ceil(($tablo->get_total_for_pagination()/$tablo->getLength()));

            if(count($tablo->getWhere()))

                if($toplam<=10)
                {
                    if($tablo->getAktiflink()>0)
                    {
                        $start=(($tablo->getAktiflink() - 1) * $tablo->getLength());
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag .= '<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link">Önceki</a></li>';
                    }
                    for($i=0;$i<$toplam;$i++)
                    {
                        if($tablo->getAktiflink()==$i)
                        {
                            $start=$i*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";

                            $pag.='<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link"><b>'.($i+1).'</b></a></li>';
                        }
                        else
                        {
                            $start=$i*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag.='<li class="page-item"><a onclick="'.$metot.'" v-data="'.$start.'" class="page-link">'.($i+1).'</a></li>';
                        }

                    }
                    if($tablo->getAktiflink()<($toplam-1))
                    {
                        $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                        $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                        $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'" >Sonraki</a></li>';
                    }
                }
                else if($toplam>10)
                {
                    if($tablo->getAktiflink()<10)
                    {
                        if($tablo->getAktiflink()>0)
                        {
                            $start=($tablo->getAktiflink() - 1) * $tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag .= '<li  class="page-item"><a onclick="'.$metot.'" onclick="'.$metot.'" onclick="'.$metot.'"  class="page-link"  v-data="'.$start.'" >Önceki</a></li>';
                        }
                        for($i=0;$i<11;$i++)
                        {
                            if($tablo->getAktiflink()==$i)
                            {
                                $start=$i*$tablo->getLength();
                                $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                $pag.='<li class="page-item"><a onclick="'.$metot.'"  class="page-link" v-data="'.$start.'" ><b>'.($i+1).'</b></a></li>';
                            }
                            else
                            {
                                $start=$i*$tablo->getLength();
                                $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'">'.($i+1).'</a></li>';
                            }

                        }
                        if($tablo->getAktiflink()<($toplam-1))
                        {
                            $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'" >Sonraki</a></li>';
                        }
                    }
                    else
                    {
                        if($tablo->getAktiflink()>0)
                        {
                            $start=($tablo->getAktiflink() - 1) * $tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag .= '<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'">Önceki</a></li>';
                        }
                        for($i=($tablo->getAktiflink()-3);$i<=$tablo->getAktiflink()+3;$i++)
                        {
                            if($i>0 && $i<$toplam)
                            {
                                if($tablo->getAktiflink()==$i)
                                {
                                    $start=$i*$tablo->getLength();
                                    $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                    $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'" ><b>'.($i+1).'</b></a></li>';
                                }
                                else
                                {    $start=$i*$tablo->getLength();
                                    $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                                    $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link"  v-data="'.$start.'">'.($i+1).'</a></li>';
                                }
                            }


                        }
                        if($tablo->getAktiflink()<($toplam-1))
                        {
                            $start=($tablo->getAktiflink()+1)*$tablo->getLength();
                            $metot="getir('".$start."','".$tablo->getOrder()."',$eklenecek)";
                            $pag.='<li class="page-item"><a onclick="'.$metot.'" class="page-link" v-data="'.$start.'">Sonraki</a></li>';
                        }

                    }



                }

            $pag.='<nav aria-label="Page navigation example">  <ul class="pagination">';
            $response['pagination']=$pag;


            echo json_encode($response);
            break;
        case 'gorevbitir':
            if(isset($_POST["id"]))
            {
                $db->guncelle('kullanici_gorevleri_kul_gorev','bitirme_durumu_kullanici=?',array(1,$_POST["id"]),'id=?');
                echo '1';
            }
            break;
        case 'gorevbitiradmin':
            if(isset($_POST["id"]))
            {
                $db->guncelle('kullanici_gorevleri_kul_gorev','bitirme_durumu_admin=?,bitirme_durumu_kullanici=?',array(1,1,$_POST["id"]),'id=?');
                echo '1';
            }
            break;
        case 'hedef_yukle':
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
$kayit_bilgi=kayit_bilgi_getir($db);
                                if($num_cols==16)
                                {
                                    $basliklar=array();
                                    for($j=0;$j<$num_cols;$j++)
                                    {
                                        $basliklar[]=$datas[0][$j];
                                    }
                                    for($i=2;$i<$num_rows;$i++)
                                    {

                                        $amac=guvenlik($datas[$i][0]);
                                        if(!empty($amac))
                                        {
                                            $hedef_amac_kontrol=$db->listele("hedef_amac","*","amac=? AND durum=?",array($amac,1));
                                            if(count($hedef_amac_kontrol)==0)
                                            {
                                                $db->ekle("hedef_amac","amac,durum,kayit_id","?,?,?",array($amac,1,$kayit_bilgi));
                                            }
                                        }

                                    }
                                    $birim_id=$_SESSION["kullanici_bilgi"]["kul_birim_id"];
                                    $donem_id=$_SESSION["kullanici_bilgi"]["donem_id"];
                                    $durum=1;
                                    $msg='';
                                    for($i=2;$i<$num_rows;$i++)
                                    {
                                        $amac2=guvenlik($datas[$i][0]);
                                        $hedef_amac_bilgi=$db->listele("hedef_amac","*","amac=? AND durum=?",array($amac2,1));
                                        $amac=$hedef_amac_bilgi[0]["id"];
                                        $hedef_tanimi=guvenlik($datas[$i][2]);
                                        $olcum_metodu=guvenlik($datas[$i][3]);
                                        $degerlendirme_sorumlusu=guvenlik($datas[$i][10]);
                                        $degerlendirme_periyodu=guvenlik($datas[$i][11]);
                                        $aksiyon=guvenlik($datas[$i][4]);
                                        $kaynak=guvenlik($datas[$i][5]);
                                        $sorumlu=guvenlik($datas[$i][6]);
                                        $hedef_tarihi=guvenlik(tarih_veritabaninagore($datas[$i][7]));
                                        $degerlendirme_tarihi=guvenlik(tarih_veritabaninagore($datas[$i][8]));
                                        $olcum_periyodu=guvenlik($datas[$i][9]);
                                        $gerceklesme_tarihi=guvenlik(tarih_veritabaninagore($datas[$i][12]));
                                        $basari_hedefi=guvenlik($datas[$i][13]);
                                        $olcum_sonucu=guvenlik($datas[$i][14]);
                                        $degerlendirme_sonucu=guvenlik($datas[$i][15]);
                                        $alanlar='amac,hedef_tanimi,olcum_metodu,degerlendirme_sorumlusu,degerlendirme_periyodu,aksiyon,kaynak,sorumlu,hedef_tarihi,degerlendirme_tarihi,olcum_periyodu,gerceklesme_tarihi,basari_hedefi,olcum_sonucu,degerlendirme_sonucu,durum,birim_id,donem_id,kayit_bilgi';
                                        $dat=array();
                                        foreach(explode(',',$alanlar) as $kt=>$r)
                                        {
                                            if($kt==0)
                                            {
                                                $fake='?';
                                            }
                                            else
                                            {
                                                $fake.=',?';
                                            }
                                            $dat[]=$$r;
                                        }
                                        $hedef_kontrol=$db->listele('hedef','*','amac=? AND hedef_tanimi=? AND durum=?',array($amac,$hedef_tanimi,1));
                                        if(count($hedef_kontrol)>0)
                                        {
                                            $hatalar_metin.='<p>'.$hedef_tanimi.' zaten kayıtlıdır!</p>';
                                        }
                                        else
                                        {
                                            $db->ekle('hedef',$alanlar,$fake,$dat);
                                        }


                                    }


                                }
                                else
                                {
                                    $hatalar_metin.=" 16 adet sütun başlığı olmalıdır. + ";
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
            case 'gorev_getir':
                $cvp='';
                $gorevler_dizi=array();
                if(!empty($_POST["menu_kat_id"]))
                {
                    $gorev_turleri=$db->listele('gorev_turleri','*','durum=? AND gorev_cesit=?',array(1,$_POST["menu_kat_id"]));
                    if(count($gorev_turleri)>0)
                    {
                        foreach ($gorev_turleri as $gorev_tur)
                        {
                            $cvp.='<option value="'.$gorev_tur["id"].'">'.$gorev_tur["gorev"].'</option>';
                        }
                    }
                }



                echo $cvp;
            break;
        case 'gapmaddeekle':
            if(isset($_POST["madde_id"]) && isset($_POST["gorev_id"]) && isset($_POST["gap_kul_id"]))
            {


                require_once 'Gap.php';
                require_once 'Crypt.php';
                $crpty=new Crypt($_POST["gorev_id"]);
                $gorev_id=$crpty->decrypt();
                $crpty->setData($_POST["gap_kul_id"]);
                $gorev_kullanici_id=$crpty->decrypt();
                $gap_obj=new Gap();
                $gap_obj->setGapGorevKulId($gorev_kullanici_id);
                    $gap_obj->madde_ekle($_POST["madde_id"]);
                echo '1';
            }
            else
            {
                echo '0';
            }


            break;
        case 'gapmaddecikar':
            if(isset($_POST["madde_id"]) && isset($_POST["gorev_id"]) && isset($_POST["gap_kul_id"]) && isset($_POST["tur"]) && isset($_POST["anatur"]))
            {
                require_once 'Gap.php';
                require_once 'Crypt.php';
                $crpty=new Crypt($_POST["gorev_id"]);
                $gorev_id=$crpty->decrypt();
                $crpty->setData($_POST["gap_kul_id"]);
                $gorev_kullanici_id=$crpty->decrypt();
                $gap_obj=new Gap();
                $gap_obj->setGapGorevKulId($gorev_kullanici_id);
                if($_POST["anatur"]=='standart')
                {
                    $gap_obj->gorev_kullanici_standart_madde_cikar($_POST["madde_id"], $_POST["tur"]);
                }
                if($_POST["anatur"]=='eka')
                {
                    $gap_obj->gorev_kullanici_eka_madde_cikar($_POST["madde_id"], $_POST["tur"]);
                }
                echo '1';
            }
            else
            {
                echo '0';
            }


            break;
        case 'gap_eklenen_toplusil':
            if(isset($_POST["kul_id"]) && isset($_POST["tur"]))
            {
                require_once 'Crypt.php';
                $crpty=new Crypt($_POST["kul_id"]);
                $kul_id=$crpty->decrypt();
                if($_POST["tur"]=='hepsi')
                {
                    $db->guncelle('gap_analizi_bgys_kullanici_madde','durum=?',array(0,$kul_id),'gap_analizi_bgys_kullanici_id=?');
                }
                else if($_POST["tur"]=='standart')
                {
                    $maddeler=$db->listele('gap_maddeler','*','turu=? AND durum=?',array('standart',1));
                    if(count($maddeler)>0)
                    {
                        foreach ($maddeler as $madde)
                        {
                            $db->guncelle('gap_analizi_bgys_kullanici_madde','durum=?',array(0,$kul_id,$madde["id"]),'gap_analizi_bgys_kullanici_id=? AND madde_id=?');
                        }
                    }

                }
                else if($_POST["tur"]=='eka')
                {
                    $maddeler=$db->listele('gap_maddeler','*','turu=? AND durum=?',array('eka',1));
                    if(count($maddeler)>0)
                    {
                        foreach ($maddeler as $madde)
                        {
                            $db->guncelle('gap_analizi_bgys_kullanici_madde','durum=?',array(0,$kul_id,$madde["id"]),'gap_analizi_bgys_kullanici_id=? AND madde_id=?');
                        }
                    }

                }
                echo '1';

            }

            break;

        case 'gap_toplu_ekle':
            if(isset($_POST["kul_id"]) && isset($_POST["tur"]) && isset($_POST["gorev_id"]))
            {
                require_once 'Crypt.php';
                require_once 'Gap.php';
                $crpty=new Crypt($_POST["kul_id"]);
                $kul_id=$crpty->decrypt();
                $crpty=new Crypt($_POST["gorev_id"]);
                $gorev_id=$crpty->decrypt();
                $gap_obj=new Gap();
                $gap_obj->setGorevId($gorev_id);
                $gap_obj->setGapGorevKulId($kul_id);
                if($_POST["tur"]=='hepsi')
                {
                    echo $gap_obj->tum_maddeleri_yukle();

                }
                else if($_POST["tur"]=='standart')
                {
                    echo $gap_obj->standart_maddeleri_yukle();
                }
                else if($_POST["tur"]=='eka')
                {
                    echo $gap_obj->eka_maddeleri_yukle();
                }
                else
                {
                    echo '0';
                }


            }
            break;

    }


}
else
{
    echo "0";
}

?>

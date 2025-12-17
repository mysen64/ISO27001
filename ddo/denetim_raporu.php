<?php
session_start();
require_once 'genel.php';
if(isset($_GET["id"]) && is_numeric(coz($_GET["id"])) && isset($_GET["islem"]) && is_numeric($_GET["islem"]))
{
    switch ($_GET["islem"])
    {
        case '1':

$filename="denetim_raporu_".date("Y-m-d-H-i-s");
header("Content-Encoding: UTF-8");
header('Content-Type: text/plain; charset=utf-8');
header('Content-disposition: attachment; filename='.$filename.'.xls');

$dt = fopen($filename.'.xls', 'w');
fwrite($dt, '1');
fwrite($dt, '23');
fclose($dt);

echo "\xEF\xBB\xBF";
?>
<table border="1">

    <thead>
    <tr>
        <td colspan="5" bgcolor="orange"><h2 style="text-align: center;vertical-align: middle;">Denetim Tedbir Raporu </h2></td>
    </tr>
    <tr>
        <th>Varlık Grubu Ana Başlığı No</th>
        <th>Varlık Grubu No</th>
        <th>Tedbir No</th>
        <th>Tedbirin Uygulanma Durumu</th>
        <th>Bulgu </th>

    </tr>

    </thead>
    <tbody>
    <?php
    $denetim_cevap_tablo=$db->listele("denetim_cevap","*","denetim_id=?",array(coz($_GET["id"])));
    if(count($denetim_cevap_tablo)>0)
    {
        foreach($denetim_cevap_tablo as $st)
        {
            $tedbir_baslik=$db->listele("tedbir_baslik","*","id=?",array($st["tedbir_baslik_id"]));
            $ana_baslik=$db->listele("varlik_ana_grup","*","id=?",array($tedbir_baslik[0]["ana_baslik_id"]));
            $tedbirler=$db->listele("tedbirler","*","id=?",array($st["tedbir_id"]));
$tedbir_ugulanma_dizi=array("U"=>"Uygulandı",
"K"=>"Kısmen Uygulandı",
"Ç"=>"Çoğunlukla Uygulandı",
"T"=>"Telafi Edici Kontrol Uygulandı",
"Y"=>"Uygulanmadı",
    "UD"=>"Uygulanabilir Değil");

            echo '<tr>';
            echo '<td>'.$ana_baslik[0]["baslik_no"].' - '.$ana_baslik[0]["adi"].'</td>';
            echo '<td>'.$tedbir_baslik[0]["baslik_no"].' - '.$tedbir_baslik[0]["baslik"].'</td>';
            echo '<td>'.$tedbirler[0]["tedbir_no"].'</td>';
            echo '<td>'.$st["uygunluk"].' '.$tedbir_ugulanma_dizi[$st["uygunluk"]].'</td>';
            echo '<td>'.$st["bulgu"].'</td>';

            echo '</tr>';
        }
    }
    ?>

    </tbody>

</table>

<?php
    break;
    case '2':
        try {
            require_once 'vendor2/autoload.php';
            $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);

        } catch (Exception $e) {
            echo $e->getMessage();
        }
        $denetim_bilgi_tablo=$db->listele("denetim_bilgi","*","id=?",array(coz($_GET["id"])));
        $denetciler=explode("+",$denetim_bilgi_tablo[0]["denetci"]);
        $personeller=explode("+",$denetim_bilgi_tablo[0]["personel"]);
$icerik='<h4>EK – F: TEDBİR ETKİNLİK DURUMU</h4>
        <table border="1" style="margin-botton:10px;">
            <tr>
                <td width="100px">Kurum Adı:</td>
                <td colspan="7" width="100px">'.$denetim_bilgi_tablo[0]["kurum"].'</td>
            </tr>
            <tr>
                <td width="100px">Rehber Sürümü:</td>
                <td colspan="3" width="100px">'.$denetim_bilgi_tablo[0]["rehber_surumu"].'</td>
                <td width="100px">Tarih:</td>
                <td colspan="3" width="100px">'.tarih_cevir($denetim_bilgi_tablo[0]["tarih"]).'</td>
            </tr>
            <tr style="background-color: #a0a6ad;">
                <td colspan="8" width="100px" style="text-align: center;"><h3>Denetçi / Uzman Bilgisi</h3></td>
            </tr>
            <tr  style="text-align: center;">
                <td></td>';

                for($i=1;$i<8;$i++)
                {
                    $icerik.= '<td width="100px">'.$i.'</td>';
                }


        $icerik.='</tr>';
        $icerik.='<tr>';
        $denetci_Sayi=count($denetciler);
                foreach($denetciler as $denetci)
                {
                    $denetciler_bilgi_tablo=$db->listele("denetciler","*","id=?",array($denetci));
                    $icerik.='<td>'.$denetciler_bilgi_tablo[0]["denetim_rolu"].'</td>';
                }
                for($i=$denetci_Sayi;$i<8;$i++)
                {
                    $icerik.='<td></td>';
                }

        $icerik.='</tr>';
        $icerik.='<tr>';
        $denetci_Sayi=count($denetciler);
        foreach($denetciler as $denetci)
        {
            $denetciler_bilgi_tablo=$db->listele("denetciler","*","id=?",array($denetci));
            $icerik.='<td>'.$denetciler_bilgi_tablo[0]["denetci"].'</td>';
        }
        for($i=$denetci_Sayi;$i<8;$i++)
        {
            $icerik.='<td></td>';
        }

        $icerik.='</tr>';


        $icerik.='<tr style="background-color: #a0a6ad;">
                <td colspan="8" width="100px" style="text-align: center;"><h3>Bilgi Alınan Kurum Personeli</h3></td>
            </tr>
            <tr  style="text-align: center;">
                <td></td>';

                for($i=1;$i<8;$i++)
                {
                    $icerik.= '<td width="100px">'.$i.'</td>';
                }


        $icerik.='</tr>';
        $icerik.='<tr>';
        $personel_Sayi=count($personeller);
                foreach($personeller as $personel)
                {
                    $kurum_personel_bilgi_tablo=$db->listele("kurum_personel","*","id=?",array($personel));
                    $icerik.='<td>'.$kurum_personel_bilgi_tablo[0]["unvan"].'</td>';
                }
                for($i=$personel_Sayi;$i<8;$i++)
                {
                    $icerik.='<td></td>';
                }

        $icerik.='</tr>';
        $icerik.='<tr>';
        $personel_Sayi=count($personeller);
        foreach($personeller as $personel)
        {
            $kurum_personel_bilgi_tablo=$db->listele("kurum_personel","*","id=?",array($personel));
            $icerik.='<td>'.$kurum_personel_bilgi_tablo[0]["personel"].'</td>';
        }
        for($i=$denetci_Sayi;$i<8;$i++)
        {
            $icerik.='<td></td>';
        }

        $icerik.='</tr>';

        $icerik.='</table>
        <table border="1" style="margin-top:20px;">

            <thead>
          
            <tr style="background-color: #aeb3b9">
                <th width="100px">Varlık Grubu Ana Başlığı No</th>
                <th width="100px">Varlık Grubu No</th>
                <th width="100px">Tedbir No</th>
                <th width="100px">Tedbirin Uygulanma Durumu</th>
                <th width="100px">Telafi Edici Kontrol No  </th>
                <th width="100px">Tedbirin Etkinlik Durumu </th>
                <th width="100px">Denetim Yöntem(ler)i</th>
                <th width="100px">Çalışma Formu No</th>
            </tr>

            </thead>
            <tbody>';

            $tedbir_etkinlik_durumu_tablo=$db->listele("tedbir_etkinlik_durumu","*","denetim_id=?",array(coz($_GET["id"])));
            if(count($tedbir_etkinlik_durumu_tablo)>0)
            {
                foreach($tedbir_etkinlik_durumu_tablo as $st)
                {
                    $tedbir_baslik=$db->listele("tedbir_baslik","*","id=?",array($st["varlik_grup_id"]));
                    $ana_baslik=$db->listele("varlik_ana_grup","*","id=?",array($st["ana_grup_id"]));
                    $tedbirler=$db->listele("tedbirler","*","id=?",array($st["tedbir_id"]));
                    $tedbir_ugulanma_dizi=array("U"=>"Uygulandı",
                        "K"=>"Kısmen Uygulandı",
                        "Ç"=>"Çoğunlukla Uygulandı",
                        "T"=>"Telafi Edici Kontrol Uygulandı",
                        "Y"=>"Uygulanmadı",
                        "UD"=>"Uygulanabilir Değil");
                    $etkinlik_durumu_dizi=array( "E"=>"Etkin",
 "K"=>"Kısmen Etkin",
"ED"=>"Etkin Değil");


                    $icerik.= '<tr>';
                    $icerik.= '<td>'.$ana_baslik[0]["baslik_no"].' - '.$ana_baslik[0]["adi"].'</td>';
                    $icerik.='<td>'.$tedbir_baslik[0]["baslik_no"].' - '.$tedbir_baslik[0]["baslik"].'</td>';
                    $icerik.='<td>'.$tedbirler[0]["tedbir_no"].'</td>';
                    $icerik.='<td>'.$st["tedbirin_uygulanma_durumu"].' '.$tedbir_ugulanma_dizi[$st["tedbirin_uygulanma_durumu"]].'</td>';
                    $icerik.='<td>'.$st["telafi_edici_kontrol_no"].'</td>';
                    $icerik.='<td>'.$st["tedbirin_etkinlik_durumu"].' '.$etkinlik_durumu_dizi[$st["tedbirin_etkinlik_durumu"]].'</td>';
                    $denetim_yontemleri_parcali=explode(",",$st["denetim_yontemleri"]);
                    $denetimm="";
                    foreach($denetim_yontemleri_parcali as $ss=>$dyp)
                    {
                        $denetim_yontemleri=$db->listele("denetim_yontemleri","*","yontem_kisaltma=?",array($dyp));
                        if($ss==0)
                        {
                            $denetimm=$denetim_yontemleri[0]["yontem"];
                        }
                        else
                        {
                            $denetimm.=" , ".$denetim_yontemleri[0]["yontem"];
                        }
                    }
                    $icerik.='<td>'.$denetimm.'</td>';
                    $icerik.='<td>'.$st["calisma_formu_no"].'</td>';
                    $icerik.='</tr>';
                }
            }


        $icerik.='</tbody>';

    $icerik.='</table>';

    $mpdf->use_kwt = true;
    $mpdf->shrink_tables_to_fit = 1;
        $mpdf->setFooter('{PAGENO}');
    $mpdf->WriteHTML($icerik);
    $mpdf->Output();
        break;
        case '3':
            try {
                require_once 'vendor2/autoload.php';
                $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);

            } catch (Exception $e) {
                echo $e->getMessage();
            }
            $denetim_bilgi_tedbir_tablo=$db->listele("denetim_bilgi_tedbir","*","denetim_id=? GROUP BY tedbir_baslik_id",array(coz($_GET["id"])));
            $icerik='<h4>EK – B: VARLIK GRUPLARI VE DENETİM KAPSAMI</h4>
        <table border="1" style="margin-botton:10px;">
            <tr>
                
                <td>Varlık Grubu Ana Başlığı</td><td>Varlık Grubu No</td>	<td>Varlık Sayısı</td>	<td>Varlık Grubu Adı</td>	<td>Kritiklik Derecesi
1 / 2 / 3</td>	<td>Denetim Kapsamında mı?</td>
</td>
            </tr>';

            $varlik_ana_grup_dizi2=$db->listele("varlik_ana_grup","*","durum=?",array(1));
            if(count($varlik_ana_grup_dizi2)>0)
            {
                foreach($varlik_ana_grup_dizi2 as $vad)
                {
                    $varlik_grup_dizi2=$db->listele("tedbir_baslik","*","durum=? AND ana_baslik_id=?",array(1,$vad["id"]));
                    if(count($varlik_grup_dizi2)>0)
                    {
                        foreach($varlik_grup_dizi2 as $vgd)
                        {
                            $varlik_bilgi_dizi=$db->listele("varlik","*","ana_grup_id=? AND grup_id=? AND durum=?",array($vad["id"],$vgd["id"],1));
                            $varlik_sayisi=count($varlik_bilgi_dizi);

                            $denetim_bilgi_tedbir_dizi2=$db->listele("denetim_bilgi_tedbir","*","denetim_id=? AND tedbir_baslik_id=? AND durum=?",array(coz($_GET["id"]),$vgd["id"],1));
                            $kapsam="Hayır";
                            if(count($denetim_bilgi_tedbir_dizi2)>0)
                            {
                                $kapsam="Evet";
                            }

                            $icerik.= '<tr>';
                            $icerik.= '<td>'.$vad["adi"].'</td>';
                            $icerik.= '<td>'.$vgd["baslik_no"].'</td>';
                            $icerik.= '<td>'.$varlik_sayisi.'</td>';
                            $icerik.= '<td>'.$vgd["baslik"].'</td>';
                            $icerik.='<td>'.$vgd["kritik_derecesi"].'</td>';
                            $icerik.= '<td>'.$kapsam.'</td>';
                            $icerik.= '</tr>';
                        }
                    }
                }

            }

            $icerik.="</table>";



            $mpdf->use_kwt = true;
            $mpdf->shrink_tables_to_fit = 1;
            $mpdf->setFooter('{PAGENO}');
            $mpdf->WriteHTML($icerik);
            $mpdf->Output();
            break;

        case '4':
            try {
                require_once 'vendor2/autoload.php';
                $mpdf = new \Mpdf\Mpdf(['setAutoTopMargin' => 'pad', 'setAutoBottomMargin' => 'pad','mode' => 'utf-8', 'format' => 'A4-L']);

            } catch (Exception $e) {
                echo $e->getMessage();
            }
            $denetim_cevap_tablo_bulgulu=$db->listele("denetim_cevap","*","denetim_id=? AND durum=? GROUP BY bulgu",array(coz($_GET["id"]),1));
            if(count($denetim_cevap_tablo_bulgulu)>0)
            {
                $tedbirler_dizi=array();
                $tedbirler_dizi_sira=0;
                foreach($denetim_cevap_tablo_bulgulu as $dctb)
                {
                    $denetim_cevap_tablo=$db->listele("denetim_cevap","*","bulgu=? AND denetim_id=? AND durum=?",array($dctb["bulgu"],coz($_GET["id"]),1));
                    if(count($denetim_cevap_tablo)>0)
                    {
                        foreach ($denetim_cevap_tablo as $dct)
                        {
                            if(isset($tedbirler_dizi[$dctb["bulgu"]]))
                            {
                                $eski_dizi=$tedbirler_dizi[$dctb["bulgu"]];
                                $yeni_dizi=array_merge($eski_dizi,array($dct["tedbir_id"]));
                                $tedbirler_dizi[$dctb["bulgu"]]=array_unique($yeni_dizi);
                            }
                            else
                            {
                                $tedbirler_dizi[$dctb["bulgu"]]=array($dct["tedbir_id"]);
                            }
                        }
                    }
                }
            }
            $icerik='<h4>EK – G: BULGU TABLOSU</h4>
        <table border="1" style="margin-botton:10px;">
            <tr>
                
                <th>Sıra No</th>	<th>Bulgu Kodu</th>	<th>İlgili Olduğu Tedbir Maddeleri</th>
            </tr>';
$sira=0;
           foreach($tedbirler_dizi as $key=>$td)
           {

               $tedbirler_metin="";
               foreach($td as $s=>$t)
               {
                   $tedbir_listesi=$db->listele("tedbirler","*","id=?",array($t));
                   if($s==0)
                   {
                       $tedbirler_metin=$tedbir_listesi[0]["tedbir_no"];
                   }
                   else
                   {
                       $tedbirler_metin.=" , ".$tedbir_listesi[0]["tedbir_no"];
                   }
               }
$icerik.='<tr>
               <td>'.++$sira.'</td>	<td>'.$key.'</td>	
               
               <td>'.$tedbirler_metin.'</td>
            </tr>';
           }

            $icerik.="</table>";



            $mpdf->use_kwt = true;
            $mpdf->shrink_tables_to_fit = 1;
            $mpdf->setFooter('{PAGENO}');
            $mpdf->WriteHTML($icerik);
            $mpdf->Output();
            break;
    }
}

?>
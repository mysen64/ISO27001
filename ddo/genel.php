<?php
require_once 'Database.php';
@session_start();
$db=new Database();
function ilkharfal($metin)
{
    $parcali=explode(" ",$metin);
    $metin_son="";
    foreach($parcali as $p)
    {
        if(!empty($p))
        {
            $metin_son.=$p[0];
        }
    }

    return $metin_son;
}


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
    return strip_tags(htmlspecialchars(trim($icerik)));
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
function deg_bilgi_getir($db)
{
    $trh=date("Y-m-d H:i:s");
    $db->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
    $kayit_bilgi=$db->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($trh,$_SERVER["REMOTE_ADDR"],$_SESSION["kullanici_bilgi"]["user_id"]));
    if(count($kayit_bilgi)>0)
    {
        return $kayit_bilgi[0]["id"];
    }
    return 0;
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
    if(!is_numeric($deger))
    {
        return 0;
    }
    else
    {
        return strtr(base64_encode($deger), "+/=", '._-');
    }


}
function coz($deger)
{
  $yeni_deger=base64_decode(strtr($deger, '._-', '+/='));
  if(!is_numeric($yeni_deger))
  {
      return 0;
  }
  else
  {
      return $yeni_deger;
  }
}
function tarih_cevir($tarih)
{
    $dzi=explode("-",$tarih);
    if(count($dzi)==3)
    {
        return $dzi[2]."-".$dzi[1]."-".$dzi[0];
    }
    else
    {
        return $tarih;
    }

}
function tarih_cevir_noktali($tarih)
{
    $dzi=explode("-",$tarih);
    return $dzi[2].".".$dzi[1].".".$dzi[0];
}
function tarih_veritabaninagore($tarih)
{
    return date('Y-m-d', strtotime($tarih));
}
function tarih_saat_cevir($tarih)
{
    $tarih_parcali=explode(" ",$tarih);
    $dzi=explode("-",$tarih_parcali[0]);
    return $dzi[2]."-".$dzi[1]."-".$dzi[0]." ".$tarih_parcali[1];
}
function ortalama_al($degerler,$formul)
{
    require_once 'formula/vendor/autoload.php';
    $parser = new \socialist\formula\Formula($formul);


    $parser->setVariable('g',$degerler[0]);
    $parser->setVariable('b',$degerler[1]);
    $parser->setVariable('e',$degerler[2]);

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
function buyukharf($metin){
    //diğer karakterler de bu şekilde eklenebilir.

    $metin=str_replace('i', 'İ', $metin);
    $metin=str_replace('ç', 'Ç', $metin);
    $metin=str_replace('ş', 'Ş', $metin);
    $metin=str_replace('ğ', 'Ğ', $metin);
    $metin=str_replace('Ğ', 'Ğ', $metin);
    return mb_strtoupper($metin,'UTF8');
}
function kucukharf($metin){
    $metin=str_replace('İ', 'i', $metin);
    $metin=str_replace('Ğ', 'ğ', $metin);
    return  mb_strtolower($metin,'UTF8');
}

function strtoupper_tr($text) {
$search = ['ç', 'ğ', 'ı', 'i', 'ö', 'ş', 'ü'];
$replace = ['Ç', 'Ğ', 'I', 'İ', 'Ö', 'Ş', 'Ü'];
$text = str_replace($search, $replace, $text);
$text = mb_strtoupper($text);

return $text;
}

function strtolower_tr($text) {
$search = ['Ç', 'Ğ', 'I', 'İ', 'Ö', 'Ş', 'Ü'];
$replace = ['ç', 'ğ', 'ı', 'i', 'ö', 'ş', 'ü'];
$text = str_replace($search, $replace, $text);
$text = mb_strtolower($text);

return $text;
}

function ucfirst_tr($text) {
$ftxt = mb_substr($text, 0, 1, mb_detect_encoding($text));
$rtxt = mb_substr($text, 1, (strlen($text)-1), mb_detect_encoding($text));
$text = strtoupper_tr($ftxt).strtolower_tr($rtxt);

return $text;
}

function ucwords_tr($text) {
$text_list = "";
$words = explode(" ", $text);
for ($i=0; $i<count($words);$i++)
    {
        if($words[$i])
        {
            $text_list.=($i> 0 ? " ":""). ucfirst_tr($words[$i]);
        }

    }
    return $text_list;
}




function birim_hiyerarsi($db, $birimmm_id)
{
    $birim_dizi=array();
    $birim_dizi_sira=0;

    do
    {
        $birim_kontrol=$db->listele("birim", "*", "id=?", array($birimmm_id));
        $birim_dizi[$birim_dizi_sira++]=$birim_kontrol[0]["adi"];
        $birimmm_id=$birim_kontrol[0]["ust_birim_id"];

    }
    while(is_null($birimmm_id)==0);
   return array_reverse($birim_dizi);
}

function ic_tetkik_bitme_orani_hesapla($db,$gorevid)
{
    $ic_tetkik_gorev_liste=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND durum=?",array($gorevid,1));
   $standart_liste2="";
   $eka_liste2="";
    foreach($ic_tetkik_gorev_liste as $ky=>$itgl)
   {
       if($ky==0)
       {
           $standart_liste2=$itgl["standartsoru"];
           $eka_liste2=$itgl["ekasoru"];
       }
       else
       {
           $standart_liste2.="+".$itgl["standartsoru"];
           $eka_liste2.="+".$itgl["ekasoru"];
       }

   }
    if($standart_liste2=="")
    {
        $standart_liste=array();
    }
    else
    {
        $standart_liste=explode("+",$standart_liste2);
    }
    if($eka_liste2=="")
    {
        $eka_liste=array();
    }
    else
    {
        $eka_liste=explode("+",$eka_liste2);
    }


    $eka_toplam_soru_sayisi=0;
    $eka_cevaplanan_soru_sayisi=0;
    if(count($eka_liste)>0)
    {
        foreach($eka_liste as $ekl)
        {

                        $eka_cevap_dizi= $db->listele("ic_tetkik_gorev_cevap_eka","*","gorev_id=? AND durum=? AND soru_id=?",array($gorevid,1,$ekl));
                        if(count($eka_cevap_dizi)>0)
                        {
                            $eka_cevaplanan_soru_sayisi++;
                        }

        }
    }

    $standart_toplam_soru_sayisi=0;
    $standart_cevaplanan_soru_sayisi=0;
    if(count($standart_liste)>0)
    {
        foreach($standart_liste as $sl)
        {

                        $standart_cevap_dizi= $db->listele("ic_tetkik_gorev_cevap","*","gorev_id=? AND durum=? AND soru_id=?",array($gorevid,1,$sl));
                        if(count($standart_cevap_dizi)>0)
                        {
                            $standart_cevaplanan_soru_sayisi++;
                        }

        }
    }


    $full_total=$standart_toplam_soru_sayisi+$eka_toplam_soru_sayisi;
    $full_cevap=$standart_cevaplanan_soru_sayisi+$eka_cevaplanan_soru_sayisi;
    if($full_cevap ==0 || $full_total==0)
    {
        $oran=0;
    }
    else
    {
        $oran=number_format((float)($full_cevap/$full_total*100),2,".",",");
    }


    return $oran;
}
function ic_tetkik_bitme_orani_kullanici_bazli_hesapla($db,$gorevid,$kullanici)
{
    $ic_tetkik_gorev_madde_liste=$db->listele("ic_tetkik_gorev_madde","*","gorev_id=? AND sorumlusu=?",array($gorevid,$kullanici));
    if(count($ic_tetkik_gorev_madde_liste)>0)
    {
        $soru_dizi=explode("+",$ic_tetkik_gorev_madde_liste[0]["standartsoru"]);
        $soru_adeti=0;
        $cevaplanan_soru_adeti=0;
        if(count($soru_dizi)>1)
        {
            $soru_adeti+=count($soru_dizi);
            foreach ($soru_dizi as $soru)
            {
                    $soru_cevap_dizi=$db->listele("ic_tetkik_gorev_cevap","*","gorev_id=? AND soru_id=? AND durum=?",array($gorevid,$soru,1));
                    if(count($soru_cevap_dizi)>0)
                    {
                        $cevaplanan_soru_adeti++;

                    }

            }
        }
        else
        {
            $cevaplanan_soru_adeti=0;
        }

        $soru_dizi2=explode("+",$ic_tetkik_gorev_madde_liste[0]["ekasoru"]);
        $soru_adeti2=0;
        $cevaplanan_soru_adeti2=0;
        if(count($soru_dizi2)>1)
        {
            $soru_adeti2+=count($soru_dizi2);
            foreach($soru_dizi2 as $soru2)
            {
                $soru_cevap_dizi2=$db->listele("ic_tetkik_gorev_cevap_eka","*","gorev_id=? AND soru_id=? AND durum=?",array($gorevid,$soru2,1));
                if(count($soru_cevap_dizi2)>0)
                {
                    $cevaplanan_soru_adeti2++;

                }


            }
        }
        else
        {
            $cevaplanan_soru_adeti2=0;
        }


if($soru_adeti==0)
{
    $standart_soru_sayisi=0;
    $standart_cevap_sayisi=0;
    $standart_oran=0;
}
else
{
    $standart_soru_sayisi=$soru_adeti;
    $standart_cevap_sayisi=$cevaplanan_soru_adeti;
    $standart_oran=number_format((float)$standart_cevap_sayisi/$standart_soru_sayisi*100,2,".",",");
}

        if($soru_adeti2==0)
        {
            $eka_soru_sayisi=0;
            $eka_cevap_sayisi=0;
            $eka_oran=0;
        }
        else
        {
            $eka_soru_sayisi=$soru_adeti2;
            $eka_cevap_sayisi=$cevaplanan_soru_adeti2;
            $eka_oran=number_format((float)$eka_cevap_sayisi/$eka_soru_sayisi*100,2,".",",");
        }


        $total_soru=$soru_adeti+$soru_adeti2;
        $cevaplanan_soru_total=$cevaplanan_soru_adeti2+$cevaplanan_soru_adeti;
        if($total_soru==0 || $cevaplanan_soru_total==0)
        {
            $toplam_soru_sayisi=0;
            $toplam_cevap_sayisi=0;
            $toplam_oran=0;
        }
        else
        {
            $toplam_soru_sayisi=$total_soru;
            $toplam_cevap_sayisi=$cevaplanan_soru_total;
            $toplam_oran=number_format((float)$toplam_cevap_sayisi/$toplam_soru_sayisi*100,2,".",",");

        }

        return array(
            [$standart_soru_sayisi,$standart_cevap_sayisi,$standart_oran],
            [$eka_soru_sayisi,$eka_cevap_sayisi,$eka_oran],
            [$toplam_soru_sayisi,$toplam_cevap_sayisi,$toplam_oran]
        );
    }
    else
    {
        return 0;
    }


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
function sifre_kontrol($sifre)
{    $buyukharf_dizi=array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z",);
    $kucukharf_dizi=array("a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z");
    $rakamlar_dizi=array("0","1","2","3","4","5","6","7","8","9");
    $simge_dizi=array(".",",",";","#","-","_","@");
    $birlesik=array_merge($buyukharf_dizi,$kucukharf_dizi,$rakamlar_dizi,$simge_dizi);
    $sifre_parcali=str_split($sifre);

    foreach($sifre_parcali as $kar)
    {
        if(!in_array($kar,$birlesik))
        {
            return -1;
        }

    }
    if(count($sifre_parcali)<6 || count($sifre_parcali)>12)
    {
        return 0;
    }
    else
    {
        return 1;
    }




}

function dizide_arama($key,$array)
{
    foreach($array as $ky=>$arr)
    {
        if($ky==$key)
        {
            return $array[$key];
        }
    }
}

function dizide_encok_tekrar_eden($dizi)
{
    $degerler=array("Tamamen","Çoğunlukla","Hiç","Kısmen","Uygulanamaz","T","Ç","K","H","UD");
    $elemanlar_dizi=array();
    $sayilar_dizi=array();
    foreach($dizi as $eleman)
    {
        if(in_array($eleman,$degerler))
        {
            $key=array_search($eleman,$degerler);
            if(isset($sayilar_dizi[$key]))
            {
                $eski_deger=$sayilar_dizi[$key];
                $sayilar_dizi[$key]=($eski_deger+1);
            }
            else
            {
                $sayilar_dizi[]=1;
            }

        }

    }
    $enbuyuk_Sayi=-1;
    $enbuyuk_eleman="";
    foreach($sayilar_dizi as $sira=>$sayi)
    {
        if($sayi>=$enbuyuk_Sayi)
        {
            $enbuyuk_Sayi=$sayi;
            $enbuyuk_eleman=$degerler[$sira];
        }
    }


return $enbuyuk_eleman;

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

function oran_oku($dosyaadi,$mesaj,$oran)
{
    $dosya= fopen($dosyaadi,"w");
    fwrite($dosya,($mesaj.'-'.$oran));
    fclose($dosya);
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
<?php
$doc = new DOMDocument();
$doc->loadHTMLFile('deneme_datas.php');
$xpath = new DOMXPath($doc);

$options = $xpath->query('*/select[@id="cmbKurum1"]/option');

$values = array();
foreach ($options as $option) {
 $icerik=$option->textContent;
 $icerik_parcali=explode("-",$icerik);
    $ilce=trim($icerik_parcali[0]);
    $okul=trim($icerik_parcali[1]);
    $hizmet_alani=trim($icerik_parcali[2]);
    $hizmet_alani_dizi=explode("(",$hizmet_alani);
    $hizmet_alani=trim($hizmet_alani_dizi[1]);
    $hizmet_bolgesi=trim($icerik_parcali[3]);
    $hizmet_bolgesi_dizi=explode(")",$hizmet_bolgesi);
    $hizmet_bolgesi=trim($hizmet_bolgesi_dizi[0]);
    if(!isset($values[$ilce]))
    {
        $values[$ilce]=array();
    }

   $okul_parcali= explode(')',$okul);
   $sadece_okul=trim($okul_parcali[1]);
   $okul_kodlu_parcali=explode('(',trim($okul_parcali[0]));
   $okul_kodu=trim($okul_kodlu_parcali[1]);
    $values[$ilce][]=$sadece_okul;
 echo   $ilce.' '.$okul_kodu.' '.$sadece_okul.' '.$hizmet_alani.' '.$hizmet_bolgesi.'<br>';
}


?>

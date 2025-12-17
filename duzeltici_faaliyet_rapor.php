<?php
require_once 'genel.php';
require 'vendor_phpexcel/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require_once 'genel.php';
$spreadsheet = new Spreadsheet();
$myexcel = $spreadsheet->getActiveSheet();
ob_clean();
$surec_tablo=$db->listele("onleyici_faaliyet","*","durum=? AND donem_id=?",array(1,$_SESSION["kullanici_bilgi"]["donem_id"]));

$myexcel->setCellValue("A1", "Sıra");
$myexcel->setCellValue("B1", "Birimi");
$myexcel->setCellValue("C1", "Faaliyet No");
$myexcel->setCellValue("D1", "Faaliyet Cinsi");
$myexcel->setCellValue("E1", "Uygunsuzluk Konusu");
$myexcel->setCellValue("F1", "Faaliyet Çıkış Şekli");
$myexcel->setCellValue("G1", "Uygunsuzluk Tanımı");
$myexcel->setCellValue("H1", "Uygunsuzluğu Ortaya Koyan");
$myexcel->setCellValue("I1", "Uygunsuzluk Onay Tarihi");
$myexcel->setCellValue("J1", "Uygunsuzluk Kök Nedeni");
$myexcel->setCellValue("K1", "Uygulama Sorumlusu");
$myexcel->setCellValue("L1", "Kök Neden Tarihi");
$myexcel->setCellValue("M1", "Termin Tarihi");
$myexcel->setCellValue("N1", "Uygulanacak Düzeltici Faaliyet");
$myexcel->setCellValue("O1", "Uygulanacak Düzeltici Faaliyet Tarihi");
$myexcel->setCellValue("P1", "Uygulanacak Düzeltici Faaliyet Termin Tarihi");
$myexcel->setCellValue("Q1", "Takip İşlemi");
$myexcel->setCellValue("R1", "Faaliyet Takip Notu");
$myexcel->setCellValue("S1", "Faaliyet Onay Tarihi");
$myexcel->setCellValue("T1", "Faaliyeti Hazırlayan");
$myexcel->setCellValue("U1", "Faaliyeti Onaylayan");

$myexcel->getColumnDimension('A')->setAutoSize(true);
$myexcel->getColumnDimension('B')->setAutoSize(true);
$myexcel->getColumnDimension('C')->setAutoSize(true);
$myexcel->getColumnDimension('D')->setAutoSize(true);
$myexcel->getColumnDimension('E')->setAutoSize(true);
$myexcel->getColumnDimension('F')->setAutoSize(true);
$myexcel->getColumnDimension('G')->setAutoSize(true);
$myexcel->getColumnDimension('H')->setAutoSize(true);
$myexcel->getColumnDimension('I')->setAutoSize(true);
$myexcel->getColumnDimension('J')->setAutoSize(true);
$myexcel->getColumnDimension('K')->setAutoSize(true);
$myexcel->getColumnDimension('L')->setAutoSize(true);
$myexcel->getColumnDimension('M')->setAutoSize(true);
$myexcel->getColumnDimension('N')->setAutoSize(true);
$myexcel->getColumnDimension('O')->setAutoSize(true);
$myexcel->getColumnDimension('P')->setAutoSize(true);
$myexcel->getColumnDimension('Q')->setAutoSize(true);
$myexcel->getColumnDimension('R')->setAutoSize(true);
$myexcel->getColumnDimension('S')->setAutoSize(true);
$myexcel->getColumnDimension('T')->setAutoSize(true);
$myexcel->getColumnDimension('U')->setAutoSize(true);
$myexcel->getRowDimension(1)->setRowHeight(20);


$styleArray = [
    'font' => [
        'bold' => true,
        'size'=>12
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    ],

    'borders' => [
        'top' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
        ],
        'bottom' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
        ],
        'left' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
        ],
        'right' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
        ],
    ],
    'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => [
            'argb' => 'F2F2F2',
        ]
    ],
];


$header_style = $myexcel->getStyle('A1:U1')->applyFromArray($styleArray);
if(count($surec_tablo)>0)
{$row=2;
    foreach($surec_tablo as $kry=>$st)
    {
        $kry2=$kry+1;
        $stil="";
        if($kry2 %2==0)
        {
            $stil='style="background-color:#F9F9F9"';
        }
        $birim_dizi= $db->listele("birim","*","id=?",array($st["birim_id"]));
        $onleyici_faaliyet_cikis_sekli_dizi= $db->listele("onleyici_faaliyet_cikis_sekli","*","id=?",array($st["onleyici_faaliyet_cikis_sekli"]));
        $uygulama_sorumlusu_dizi= $db->listele("kullanici","*","id=?",array($st["uygulama_sorumlusu"]));
        $uyg_sorumlu='';
        if(count($uygulama_sorumlusu_dizi)>0)
        {
            $uyg_sorumlu=$uygulama_sorumlusu_dizi[0]["isim"]." ".$uygulama_sorumlusu_dizi[0]["soyisim"];
        }
        $faaliyet_hazirlayan='';
        $faaliyet_hazirlayan_dizi= $db->listele("kullanici","*","id=?",array($st["faaliyet_hazirlayan"]));
        if(count($faaliyet_hazirlayan_dizi)>0)
        {
            $faaliyet_hazirlayan=$faaliyet_hazirlayan_dizi[0]["isim"]." ".$faaliyet_hazirlayan_dizi[0]["soyisim"];
        }
        $faaliyet_onaylayan='';
        $faaliyet_onaylayan_dizi= $db->listele("kullanici","*","id=?",array($st["faaliyet_onaylayan"]));
        if(count($faaliyet_onaylayan_dizi)>0)
        {
            $faaliyet_onaylayan=$faaliyet_onaylayan_dizi[0]["isim"]." ".$faaliyet_onaylayan_dizi[0]["soyisim"];
        }


        $onleyici_faaliyet_takip_islemleri=$db->listele("onleyici_faaliyet_takip_islemleri","*","id=?",array($st["takip_islemi"]));


        $faaliyet_cinsi_dizi= $db->listele("onleyici_faaliyet_cinsi","*","id=?",array($st["faaliyet_cinsi"]));
        $faaliyet_cinsi="";
        if(count($faaliyet_cinsi_dizi)>0)
        {
            $faaliyet_cinsi=$faaliyet_cinsi_dizi[0]["faaliyet"];
        }

        $myexcel->setCellValue("A".$row, $kry2);
        $myexcel->setCellValue("B".$row, $birim_dizi[0]["adi"]);
        $myexcel->setCellValue("C".$row, $st["faaliyet_no"]);
        $myexcel->setCellValue("D".$row, $faaliyet_cinsi);
        $myexcel->setCellValue("E".$row, $st["uygunsuzluk_konu"]);
        $myexcel->setCellValue("F".$row, $onleyici_faaliyet_cikis_sekli_dizi[0]["sekil"]);
        $myexcel->setCellValue("G".$row, $st["uygunsuzluk_tanimi"]);
        $myexcel->setCellValue("H".$row, $st["uygunsuzluk_ortaya_koyan"]);
        $myexcel->setCellValue("I".$row, tarih_cevir($st["uygunsuzluk_onay_tarihi"]));
        $myexcel->setCellValue("J".$row, $st["uygunsuzluk_kok_nedeni"]);
        $myexcel->setCellValue("K".$row, $uyg_sorumlu);
        $myexcel->setCellValue("L".$row, tarih_cevir($st["kok_neden_tarihi"]));
        $myexcel->setCellValue("M".$row, tarih_cevir($st["termin_tarihi"]));
        $myexcel->setCellValue("N".$row, $st["uygulanacak_duzeltici_faaliyet"]);
        $myexcel->setCellValue("O".$row, tarih_cevir($st["duzeltici_faaliyet_tarihi"]));
        $myexcel->setCellValue("P".$row, tarih_cevir($st["duzeltici_termin_tarihi"]));
        $myexcel->setCellValue("Q".$row, $onleyici_faaliyet_takip_islemleri[0]["islem"]);
        $myexcel->setCellValue("R".$row, $st["faaliyet_takip_notu"]);
        $myexcel->setCellValue("S".$row, tarih_cevir($st["faaliyet_onay_tarihi"]));
        $myexcel->setCellValue("T".$row, $faaliyet_hazirlayan);
        $myexcel->setCellValue("U".$row, $faaliyet_onaylayan);


    }
}
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="DOF_listesi.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

## Oluşturduğumuz tabloyu "Xlsx" formatına çeviriyoruz. ##


$writer->save('php://output');
exit;
exit();
?>



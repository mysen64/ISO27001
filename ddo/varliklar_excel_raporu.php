<?php
require_once 'genel.php';
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    $sorgu=$db->prepare("SELECT * FROM varlik WHERE varlik.durum=?");
    $sorgu->execute(array(1));
    $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
    ob_clean();

$spreadsheet = new Spreadsheet();

## Aktif çalışma sayfasını seçiyoruz. ##
$myexcel = $spreadsheet->getActiveSheet();

    $myexcel->setCellValue("A1","Varlık Ana Grubu");
    $myexcel->setCellValue("B1","Varlık Grubu");
    $myexcel->setCellValue("C1","Varlık");
    $myexcel->setCellValue("D1","IP Adresi");
    $myexcel->setCellValue("E1","İşletim Sistemi");
    $myexcel->setCellValue("F1","Miktar");
    $myexcel->setCellValue("G1","Varlığın Sahibi");
    $myexcel->setCellValue("H1","Varlığın Sorumlu Birimi");
    $myexcel->setCellValue("I1","Varlığın Operasyonel Sorumlusu");
    $myexcel->setCellValue("J1","Konum/Lokasyon");
    $myexcel->setCellValue("K1","Kullanım Durumu");
    $myexcel->setCellValue("L1","Varlık Sınıfı ve Etiketi");
    $myexcel->setCellValue("M1","Gizlilik");
    $myexcel->setCellValue("N1","Bütünlük");
    $myexcel->setCellValue("O1","Erişebilirlik");
    $myexcel->setCellValue("P1","Varlık Değeri");
    $myexcel->setCellValue("Q1","Destek Alınan Sözleşme Bilgileri (Kapsamı)");
    $myexcel->setCellValue("R1","Destek Alınan Sözleşme Bilgileri (Süresi)");
    $myexcel->setCellValue("S1","MAC Adresi");
    $myexcel->setCellValue("T1","Seri Numarası");
    $myexcel->setCellValue("U1","Açıklama");
    $myexcel->setCellValue("V1","Sürümü");
    $myexcel->setCellValue("W1","Yayıncısı");
    $myexcel->setCellValue("X1","Lisans Bilgileri");
    $myexcel->setCellValue("Y1","Yazılımın Yüklü Olduğu Sunucu Bilgisi/URL");
    $myexcel->setCellValue("Z1","Yazılım Edinim Tarihi");
    $myexcel->setCellValue("AA1","Varlığın Kullanım Amacı");
    $myexcel->setCellValue("AB1","Üretici Tarafından Destek Veriliyor Mu?");

$header_style = $myexcel->getStyle('A1:AB1');
## Seçilen hücrelerin yazı rengini beyaz yapıyoruz. ##
$header_style->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);

## Seçilen hücrelerin yazılarını bold yapıyoruz. ##
$header_style->getFont()->setBold(true);

## Seçilen hücrelerin arkaplanını siyah olarak belirliyoruz. ##
$header_style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
$header_style->getFill()->getStartColor()->setARGB('366092');

## Seçilen hücrelerdeki yazıları ortalıyoruz. ##
$header_style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    if(count($datas)>0)
    {
        $row=2;
        $row2=1;
        foreach($datas as $data)
        {



            $anagrupbilgi=$db->listele("varlik_ana_grup","*","id=?",array($data["ana_grup_id"]));
            $myexcel->setCellValue("A".$row,$anagrupbilgi[0]["adi"]);
            
            if(!empty($data["grup_id"]))
            {
                 $altgrupbilgi=$db->listele("varlik_alt_gruplari","*","id=?",array($data["grup_id"]));
            $myexcel->setCellValue("B".$row,$altgrupbilgi[0]["grup_adi"]);
            }
           

            $myexcel->setCellValue("C".$row,$data["varlik"]);
            $myexcel->setCellValue("D".$row,$data["ip_adresi"]);
            $myexcel->setCellValue("E".$row,$data["isletim_sistemi"]);
            $myexcel->setCellValue("F".$row,$data["miktar"]);
            $myexcel->setCellValue("G".$row,$data["varlik_sahibi"]);

            $myexcel->setCellValue("H".$row,$data["varlik_birimi"]);
            $myexcel->setCellValue("I".$row,$data["varligin_operasyonel_sorumlusu"]);
            $myexcel->setCellValue("J".$row,$data["lokasyon"]);
            $myexcel->setCellValue("K".$row,$data["kullanim_durumu"]);
            $varlik_sinifi_bilgi=$db->listele("varlik_sinifi","*","id=?",array($data["varlik_sinifi"]));
            if(count($varlik_sinifi_bilgi)>0)
            {
                $myexcel->setCellValue("L".$row,$varlik_sinifi_bilgi[0]["gizlilik_sinifi"]);
            }

            $myexcel->setCellValue("M".$row,$data["gizlilik"]);
            $myexcel->setCellValue("N".$row,$data["butunluk"]);
            $myexcel->setCellValue("O".$row,$data["erisilebilirlik"]);
            $myexcel->setCellValue("P".$row,$data["varlik_degeri"]);
            $myexcel->setCellValue("Q".$row,$data["destek_alinan_sozlesme_turu"]);
            $myexcel->setCellValue("R".$row,$data["destek_alinan_sozlesme_suresi"]);
            $myexcel->setCellValue("S".$row,$data["mac_adresi"]);
            $myexcel->setCellValue("T".$row,$data["seri_no"]);
            $myexcel->setCellValue("U".$row,$data["aciklama"]);
            $myexcel->setCellValue("V".$row,$data["surumu"]);
            $myexcel->setCellValue("W".$row,$data["yayincisi"]);
            $myexcel->setCellValue("X".$row,$data["lisans_bilgileri"]);
            $myexcel->setCellValue("Y".$row,$data["yazilim_sunucusu"]);
            $myexcel->setCellValue("Z".$row,$data["yazilim_edinim_tarihi"]);
            $myexcel->setCellValue("AA".$row,$data["kullanim_amaci"]);
            $myexcel->setCellValue("AB".$row,$data["uretici_destegi"]);


            $row++;
            $row2++;
        }

    }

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
$myexcel->getColumnDimension('V')->setAutoSize(true);
$myexcel->getColumnDimension('W')->setAutoSize(true);
$myexcel->getColumnDimension('X')->setAutoSize(true);
$myexcel->getColumnDimension('Y')->setAutoSize(true);
$myexcel->getColumnDimension('Z')->setAutoSize(true);
$myexcel->getColumnDimension('AA')->setAutoSize(true);
$myexcel->getColumnDimension('AB')->setAutoSize(true);
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="varliklar.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

## Oluşturduğumuz tabloyu "Xlsx" formatına çeviriyoruz. ##
$writer = new Xlsx($spreadsheet);

$writer->save('php://output');
exit;

?>

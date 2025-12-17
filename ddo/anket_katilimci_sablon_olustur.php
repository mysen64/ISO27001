<?php
require 'vendor/autoload.php';
require 'genel.php';
## db.php dosyasında veritabanı bağlantımızı yapıyoruz. ##

## Spreadsheet kütüphanesini sayfaya çağırıyoruz. ##
use PhpOffice\PhpSpreadsheet\Spreadsheet;

## Xlsx dosya yazma kütüphanemizi çağırıyoruz. (Diğer uzantılar için => https://phpspreadsheet.readthedocs.io/en/latest/topics/reading-and-writing-to-file/) ##
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

## Yeni bir Spreadsheet nesnesi oluşturuyoruz. ##
$spreadsheet = new Spreadsheet();

## Aktif çalışma sayfasını seçiyoruz. ##
$sheet = $spreadsheet->getActiveSheet();

/**
 * Başlıklarımızı hücrelere ekliyoruz. (1.parametre hücre kordinatı, 2.parametre hücreye yazılacak değer.)
 * (Yaptığımız örnekte kolon sayısı az olduğu için ve kolonlar sabit olacağı için tek tek yazdık, fakat çok fazla kolon değişiklikliği, ekleme, çıkarma gibi işlemler olacaksa kolon verileri dizide depolanıp döndürülebilir.)
 */
$sheet->setCellValue('A1', 'Sıra');
$sheet->setCellValue('B1', 'Varlık Alt Grubu No');
$sheet->setCellValue('C1', 'Varlık Alt Grubu');
$sheet->setCellValue('D1', 'Katılımcı');
$sheet->setCellValue('E1', 'Görevi/ünvanı');
$sheet->setCellValue('F1', 'Birimi/Kurumu');
$sheet->setCellValue('G1', 'İrtibat');
$sheet->setCellValue('H1', 'Tarih');

## Üst başlık alanı stil işlemleri başlangıç.##
## A1 - G1 Sütünları ve arasındaki tüm hücreleri seçiyoruz. Bu hücrelere toplu olarak stillendirme yapacağız. ##
## (Daha fazla stil işlemleri için => https://phpspreadsheet.readthedocs.io/en/latest/topics/recipes/#styles )##
$header_style = $sheet->getStyle('A1:H1');

## Seçilen hücrelerin yazı rengini beyaz yapıyoruz. ##
$header_style->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);

## Seçilen hücrelerin yazılarını bold yapıyoruz. ##
$header_style->getFont()->setBold(true);

## Seçilen hücrelerin arkaplanını siyah olarak belirliyoruz. ##
$header_style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
$header_style->getFill()->getStartColor()->setARGB('366092');

## Seçilen hücrelerdeki yazıları ortalıyoruz. ##
$header_style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
## Üst başlık alanı stil işlemleri bitiş.##

## Veritabanından ürünlerimizi çekiyoruz. Kategoriler tablosu ile ilişkili olduğu için join kullanarak kategoriler tablosu ile ilişkilendirme yapıyoruz. ##


## Satır sayısını bu değişkende depolayacağız. Döngüde içerisinde 1 artacak ve bize dönen ürüne ait satır numarasını verecek. ##




## A,B,C,D,E,F,G sütunlarında genişliği otomatik yap. ##
$sheet->getColumnDimension('A')->setAutoSize(true);
$sheet->getColumnDimension('B')->setAutoSize(true);
$sheet->getColumnDimension('C')->setAutoSize(true);
$sheet->getColumnDimension('D')->setAutoSize(true);
$sheet->getColumnDimension('E')->setAutoSize(true);
$sheet->getColumnDimension('F')->setAutoSize(true);
$sheet->getColumnDimension('G')->setAutoSize(true);
$sheet->getColumnDimension('H')->setAutoSize(true);

$varlik_alt_gruplari=$db->listele('varlik_alt_gruplari','*','durum=?',array(1));
if(count($varlik_alt_gruplari)>0)
{  $row=2;
    foreach($varlik_alt_gruplari as $vag)
    {
        for($k=0;$k<1;$k++)
        {
            $sira=$row-1;
            $sheet->setCellValue('A'.$row,$sira);
            $sheet->setCellValue('B'.$row, $vag["grup_no"]);
            $sheet->setCellValue('C'.$row, $vag["grup_adi"]);
            $sheet->setCellValue('D'.$row, '');
            $sheet->setCellValue('E'.$row, '');
            $sheet->setCellValue('F'.$row, '');
            $sheet->setCellValue('G'.$row, '');
            $sheet->setCellValue('H'.$row, ''.date('d-m-Y'));
            $row++;
        }

    }
}

## Oluşturduğumuz tabloyu "Xlsx" formatına çeviriyoruz. ##
$writer = new Xlsx($spreadsheet);


ob_end_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="anket_katilimci_sablon.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
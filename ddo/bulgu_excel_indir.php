<?php
require 'vendor/autoload.php';
require 'genel.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;

## Xlsx dosya yazma kütüphanemizi çağırıyoruz. (Diğer uzantılar için => https://phpspreadsheet.readthedocs.io/en/latest/topics/reading-and-writing-to-file/) ##
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
if(isset($_GET["denetim"]) && !empty($_GET["denetim"]) && is_numeric($_GET["denetim"]))
{
$datas=$db->listele('tedbir_etkinlik_durumu','*','durum=? AND denetim_id=? AND tedbirin_uygulanma_durumu IN(?,?)',array(1,$_GET["denetim"],'Uygulanmadı','Kısmen Uygulandı'));
if(count($datas)>0)
{
    $spreadsheet = new Spreadsheet();

## Aktif çalışma sayfasını seçiyoruz. ##
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A2', 'Varlık Grubu Ana Başlığı No');
    $sheet->setCellValue('B2', 'Varlık Grubu No');
    $sheet->setCellValue('C2', 'Tedbir No');
    $sheet->setCellValue('D2', 'Tedbir Uygulanma Durumu');
    $sheet->setCellValue('E2', "Bulgu Açıklaması Giriniz   \n * Zorunlu değildir.");
    $sheet->setCellValue('F2', "Çok Yüksek=>Ç Yüksek=>Y Orta=>O Düşük=> D \n * Zorunludur");
## Üst başlık alanı stil işlemleri başlangıç.##
## A1 - G1 Sütünları ve arasındaki tüm hücreleri seçiyoruz. Bu hücrelere toplu olarak stillendirme yapacağız. ##
## (Daha fazla stil işlemleri için => https://phpspreadsheet.readthedocs.io/en/latest/topics/recipes/#styles )##
    $header_style = $sheet->getStyle('A2:F2');

## Seçilen hücrelerin yazı rengini beyaz yapıyoruz. ##
    $header_style->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_BLACK);

## Seçilen hücrelerin yazılarını bold yapıyoruz. ##
    $header_style->getFont()->setBold(true);

## Seçilen hücrelerin arkaplanını siyah olarak belirliyoruz. ##
    $header_style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    $header_style->getFill()->getStartColor()->setARGB('D9D9D9');

## Seçilen hücrelerdeki yazıları ortalıyoruz. ##
    $header_style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getFill()->getStartColor()->setARGB('D9D9D9');
    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A2:F2')
        ->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(30);

    $sheet->getColumnDimension('A')->setAutoSize(true);
    $sheet->getColumnDimension('B')->setAutoSize(true);
    $sheet->getColumnDimension('C')->setAutoSize(true);
    $sheet->getColumnDimension('D')->setAutoSize(true);
    $sheet->getColumnDimension('E')->setAutoSize(true);
    $sheet->getColumnDimension('F')->setAutoSize(true);

$row2=3;
foreach($datas as $data)
{
    if(!empty($data['ana_grup_id']) && !empty($data['varlik_grup_id']) && !empty($data['tedbir_id']))
    {
         $varlik_ana_grup_kontrol=$db->listele('varlik_ana_grup','*','id=?',array($data['ana_grup_id']));
          if(count($varlik_ana_grup_kontrol)>0 )
          {
              $sheet->setCellValue('A'.$row2, ' '.$varlik_ana_grup_kontrol[0]["baslik_no"]);
          }
        $varlik_alt_gruplari_kontrol=$db->listele('varlik_alt_gruplari','*','id=?',array($data['varlik_grup_id']));
        if(count($varlik_alt_gruplari_kontrol)>0 )
        {
            $sheet->setCellValue('B'.$row2, ' '.$varlik_alt_gruplari_kontrol[0]["grup_no"]);
        }
        $tehditler_kontrol=$db->listele('tedbirler','*','id=?',array($data['tedbir_id']));
        if(count($tehditler_kontrol)>0 )
        {
            $sheet->setCellValue('C'.$row2, $tehditler_kontrol[0]["tedbir_no"]);
        }
         $sheet->setCellValue('D'.$row2, $data['tedbirin_uygulanma_durumu']);
        $sheet->setCellValue('E'.$row2, '');
        $arr_bseviye=array('Ç','O','Y','D');
        $blg=$arr_bseviye[random_int(0,3)];
        $sheet->setCellValue('F'.$row2, $blg);
         $row2++;
    }


}

    $writer = new Xlsx($spreadsheet);

    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="bulgu_excel_yukle.xlsx"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit();
}
else
{
    echo 'Veri Bulunamadı';
}

}

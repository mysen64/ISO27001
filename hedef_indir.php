<?php
require __DIR__.'/vendor_phpexcel/autoload.php';
require_once 'genel.php';
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();

$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
    'font' => [
        'bold' => true,
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ],
    'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => [
            'argb' => 'FFA6A6A6',
        ]
    ]
];
$styleArray2 = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
    'font' => [
        'bold' => false,
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
    ]
];
$styleArray3 = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
    'font' => [
        'bold' => true,
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ]
];

$activeWorksheet->mergeCells('A1:P1');
$activeWorksheet->setCellValue('A1','HEDEF TAKİP LİSTESİ');
$activeWorksheet->getStyle('A1:P1')->applyFromArray($styleArray3);
$activeWorksheet->getStyle('A2:P2')->applyFromArray($styleArray);
$activeWorksheet->getRowDimension(1)->setRowHeight(30);
$activeWorksheet->getRowDimension(2)->setRowHeight(30);

$activeWorksheet->setCellValue('A2','İlişkili Amaç');
$activeWorksheet->setCellValue('B2','Hedef No');
$activeWorksheet->setCellValue('C2','Hedef Tanımı');
$activeWorksheet->setCellValue('D2','Ölçüm Metodu');
$activeWorksheet->setCellValue('E2','Alınması Planlanan Aksiyonlar');
$activeWorksheet->setCellValue('F2','Gerekli Kaynaklar');
$activeWorksheet->setCellValue('G2','Sorumlusu');
$activeWorksheet->setCellValue('H2','Hedef Oluşturma Tarihi');
$activeWorksheet->setCellValue('I2','PLanlanan Hedef Değerlendirme Tarihi');
$activeWorksheet->setCellValue('J2','Ölçüm periyodu');
$activeWorksheet->setCellValue('K2','Değerlendirme Sorumlusu');
$activeWorksheet->setCellValue('L2','Değerlendirme Periyodu');
$activeWorksheet->setCellValue('M2','Gerçekleşen Hedef Değerlendirme Tarihi');
$activeWorksheet->setCellValue('N2','Başarı Hedefi');
$activeWorksheet->setCellValue('O2','Ölçüm Sonucu');
$activeWorksheet->setCellValue('P2','Değerlendirme Sonucu');
$activeWorksheet->getStyle('A2:P2')->getAlignment()->setWrapText(true);
$activeWorksheet->getColumnDimension('A')->setWidth(25);
$activeWorksheet->getColumnDimension('B')->setWidth(25);
$activeWorksheet->getColumnDimension('C')->setWidth(25);
$activeWorksheet->getColumnDimension('D')->setWidth(25);
$activeWorksheet->getColumnDimension('E')->setWidth(25);
$activeWorksheet->getColumnDimension('F')->setWidth(25);
$activeWorksheet->getColumnDimension('G')->setWidth(25);
$activeWorksheet->getColumnDimension('H')->setWidth(25);
$activeWorksheet->getColumnDimension('I')->setWidth(25);
$activeWorksheet->getColumnDimension('J')->setWidth(25);
$activeWorksheet->getColumnDimension('K')->setWidth(25);
$activeWorksheet->getColumnDimension('L')->setWidth(25);
$activeWorksheet->getColumnDimension('M')->setWidth(25);
$activeWorksheet->getColumnDimension('N')->setWidth(25);
$activeWorksheet->getColumnDimension('O')->setWidth(25);
$activeWorksheet->getColumnDimension('P')->setWidth(25);
$hedefler=$db->listele('hedef','*','durum=? AND donem_id=?',array(1,$_SESSION["kullanici_bilgi"]["donem_id"]));
if(count($hedefler)>0)
{
    $row=3;
    foreach ($hedefler as $hedef)
    {
       $hedef_amac_bilgi= $db->listele('hedef_amac','*','id=?',array($hedef["amac"]));
       $amac='';
       if(count($hedef_amac_bilgi)>0)
       {
           $amac=$hedef_amac_bilgi[0]["amac"];
       }
        $activeWorksheet->getRowDimension($row)->setRowHeight(40);

        $activeWorksheet->setCellValue('A'.$row,$amac);
        $activeWorksheet->setCellValue('B'.$row,($row-2));

        $activeWorksheet->setCellValue('C'.$row,$hedef["hedef_tanimi"]);

        $activeWorksheet->setCellValue('D'.$row,$hedef["olcum_metodu"]);

        $activeWorksheet->setCellValue('E'.$row,$hedef["aksiyon"]);

        $activeWorksheet->setCellValue('F'.$row,$hedef["kaynak"]);

        $activeWorksheet->setCellValue('G'.$row,$hedef["sorumlu"]);

        $activeWorksheet->setCellValue('H'.$row,tarih_cevir($hedef["hedef_tarihi"]));

        $activeWorksheet->setCellValue('I'.$row,tarih_cevir($hedef["degerlendirme_tarihi"]));

        $activeWorksheet->setCellValue('J'.$row,$hedef["olcum_periyodu"]);

        $activeWorksheet->setCellValue('K'.$row,$hedef["degerlendirme_sorumlusu"]);

        $activeWorksheet->setCellValue('L'.$row,$hedef["degerlendirme_periyodu"]);

        $activeWorksheet->setCellValue('M'.$row,tarih_cevir($hedef["gerceklesme_tarihi"]));

        $activeWorksheet->setCellValue('N'.$row,$hedef["basari_hedefi"]);

        $activeWorksheet->setCellValue('O'.$row,$hedef["olcum_sonucu"]);

        $activeWorksheet->setCellValue('P'.$row,$hedef["degerlendirme_sonucu"]);
        $activeWorksheet->getStyle('A'.$row.':P'.$row)->applyFromArray($styleArray2);
        $activeWorksheet->getStyle('A'.$row.':P'.$row)->getAlignment()->setWrapText(true);

        $row++;
    }

}


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="hedef_listesi.xlsx"');
header('Cache-Control: max-age=0');

$writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
<?php
if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
{
    require_once 'genel.php';
    require_once 'vendor_phpexcel/autoload.php';


    ;
    $sorgu=$db->prepare("
    SELECT denetim_cevap.uygunluk AS uygunluk,denetim_cevap.bulgu AS bulgu,denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi,tedbirler.tedbir_adi AS tedbir,tedbir_baslik.baslik AS tedbir_baslik,varlik_ana_grup.adi AS varlik_ana_grup,varlik_alt_gruplari.grup_adi AS varlik_alt_grup,denetim_soru.soru AS soru FROM denetim_cevap 
LEFT JOIN denetim ON  denetim_cevap.denetim_id=denetim.id 
LEFT JOIN tedbirler ON  denetim_cevap.tedbir_id=tedbirler.id
LEFT JOIN tedbir_baslik ON  denetim_cevap.tedbir_baslik_id=tedbir_baslik.id
LEFT JOIN denetim_soru ON  denetim_cevap.soru_id=denetim_soru.id
LEFT JOIN varlik_ana_grup ON  denetim_cevap.varlik_ana_grup_id=varlik_ana_grup.id
LEFT JOIN varlik_alt_gruplari ON  denetim_cevap.varlik_alt_grup_id=varlik_alt_gruplari.id
WHERE denetim_cevap.durum=? AND denetim_cevap.denetim_id=?;");
    $sorgu->execute(array(1,base64_decode($_GET["id"])));
    $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);

    $myexcel=new PhpOffice\PhpSpreadsheet\Spreadsheet();
    ob_clean();
    $myexcel->getActiveSheet()->setTitle("Denetim Cevapları");

    $myexcel->getActiveSheet()->setCellValue("A1","Varlık Ana Grubu");
    $myexcel->getActiveSheet()->setCellValue("B1","Varlık Alt Grubu");
    $myexcel->getActiveSheet()->setCellValue("C1","Tedbir Başlığı");
    $myexcel->getActiveSheet()->setCellValue("D1","Tedbir");
    $myexcel->getActiveSheet()->setCellValue("E1","Soru");
    $myexcel->getActiveSheet()->setCellValue("F1","Uygunluk");
    $myexcel->getActiveSheet()->setCellValue("G1","Bulgu");
    $myexcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    $myexcel->getActiveSheet()->getRowDimension(1)->setRowHeight(20);
    $myexcel->getActiveSheet()->getStyle('A1:G1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('DBDBDB');

    $styleArray = array(
        'borders' => array(
            'allborders' => array(
                'style' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => array('argb' => '000008'),
            ),

        )
    );
    $styleArray2 = array(
        'font' => array(
            'bold' => true,
        ),
    );

    $myexcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($styleArray2);
    if(count($datas)>0)
    {
        $row=2;
        $row2=1;
        foreach($datas as $data)
        {
            $myexcel->getActiveSheet()->setCellValue("A".$row,$data["varlik_ana_grup"]);

            $myexcel->getActiveSheet()->setCellValue("B".$row,$data["varlik_alt_grup"]);
            $myexcel->getActiveSheet()->setCellValue("C".$row,$data["tedbir_baslik"]);
            $myexcel->getActiveSheet()->setCellValue("D".$row,$data["tedbir"]);
            $myexcel->getActiveSheet()->setCellValue("E".$row,$data["soru"]);
            $myexcel->getActiveSheet()->setCellValue("F".$row,$data["uygunluk"]);
            $myexcel->getActiveSheet()->setCellValue("G".$row,$data["bulgu"]);
            $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
            $myexcel->getActiveSheet()->getStyle('A'.$row2.':G'.$row2)->applyFromArray($styleArray);
            $row++;
            $row2++;
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="denetim_cevaplar.xlsx"');
        header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
        header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
        header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header ('Pragma: public'); // HTTP/1.0

        $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($myexcel);
        $writer->save('php://output');

    }
}


?>

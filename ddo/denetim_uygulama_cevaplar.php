<?php
if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
{
    require_once 'genel.php';
    require_once 'vendor_phpexcel/autoload.php';
    $sorgu=$db->prepare("
    SELECT denetim.id AS id, denetim.kurum_adi,denetim.denetim_tarihi,uygulama_sureci_sorulari.soru,denetim_uygulama_sureci.denetim_yontemleri,denetim_uygulama_sureci.etkinlik_durumu,denetim_uygulama_sureci.bulgu FROM denetim_uygulama_sureci
LEFT JOIN denetim ON denetim.id=denetim_uygulama_sureci.denetim_id
LEFT JOIN uygulama_sureci_sorulari ON uygulama_sureci_sorulari.id=denetim_uygulama_sureci.soru_id
 WHERE denetim_uygulama_sureci.durum=? AND denetim_uygulama_sureci.denetim_id=?");
    $sorgu->execute(array(1,base64_decode($_GET["id"])));
    $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);



    $myexcel = new PhpOffice\PhpSpreadsheet\Spreadsheet();

    ob_clean();
    $myexcel->getActiveSheet()->setTitle("Denetim Cevapları");
    $myexcel->getActiveSheet()->mergeCells("A1:D1");
    $myexcel->getActiveSheet()->mergeCells("A2:D2");
    $myexcel->getActiveSheet()->setCellValue("A1","Kurum: ".$datas[0]["kurum_adi"]);
    $myexcel->getActiveSheet()->setCellValue("A2","Tarih: ".tarih_cevir($datas[0]["denetim_tarihi"]));
    $myexcel->getActiveSheet()->setCellValue("A3","Soru");
    $myexcel->getActiveSheet()->setCellValue("B3","Denetim Yöntemleri");
    $myexcel->getActiveSheet()->setCellValue("C3","Etkinlik Durumları");
    $myexcel->getActiveSheet()->setCellValue("D3","Bulgu");

    $myexcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    $myexcel->getActiveSheet()->getRowDimension(1)->setRowHeight(20);
    //$myexcel->getActiveSheet()->getStyle('A1:G1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('DBDBDB');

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
    $styleArray3 = array(
        'font' => array(
            'bold' => true,
            'size'=>12,
        ),
        'borders' => array(
            'allborders' => array(
                'style' =>  \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => array('argb' => '000008'),
            ),

        )
    );
    $myexcel->getActiveSheet()->getStyle('A1:D1')->applyFromArray($styleArray3);
    $myexcel->getActiveSheet()->getStyle('A2:D2')->applyFromArray($styleArray3);
    $myexcel->getActiveSheet()->getStyle('A3:D3')->applyFromArray($styleArray3);
    if(count($datas)>0)
    {
        $row=4;
        $row2=3;
        foreach($datas as $data)
        {
            $myexcel->getActiveSheet()->setCellValue("A".$row,$data["soru"]);

            $myexcel->getActiveSheet()->setCellValue("B".$row,$data["denetim_yontemleri"]);
            $myexcel->getActiveSheet()->setCellValue("C".$row,$data["etkinlik_durumu"]);
            $myexcel->getActiveSheet()->setCellValue("D".$row,$data["bulgu"]);

            $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
            $myexcel->getActiveSheet()->getStyle('A'.$row2.':D'.$row2)->applyFromArray($styleArray);
            $row++;
            $row2++;
        }
        $myexcel->getActiveSheet()->getStyle('A'.$row2.':D'.$row2)->applyFromArray($styleArray);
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

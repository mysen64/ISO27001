<?php
if(isset($_GET["id"]) && is_numeric(base64_decode($_GET["id"])))
{
    require_once 'genel.php';
    require 'vendor/autoload.php';

    $sorgu=$db->prepare("SELECT (SELECT CONCAT (tedbir_ana_baslik.baslik_adi,' / ',tedbir_baslik.baslik) AS baslikadii FROM tedbir_baslik LEFT JOIN tedbir_ana_baslik ON tedbir_baslik.ana_baslik_id=tedbir_ana_baslik.id WHERE tedbir_baslik.id=tedbirler.tedbir_baslik_id) AS tedbirbaslik ,tedbirler.tedbir_no AS tedbirno,tedbirler.tedbir_adi AS tedbiradi,varlik_ana_grup.baslik_no AS anagrupbasno , varlik_ana_grup.adi AS anagrupadi, varlik_alt_gruplari.grup_no AS altgrupno, varlik_alt_gruplari.grup_adi AS altgrupadi FROM varlik_grubu_tedbir 
LEFT JOIN denetim ON denetim.id=varlik_grubu_tedbir.denetim_id 
LEFT JOIN varlik_ana_grup ON varlik_ana_grup.id=varlik_grubu_tedbir.ana_grup_id
LEFT JOIN varlik_alt_gruplari ON varlik_alt_gruplari.id=varlik_grubu_tedbir.grup_id
LEFT JOIN tedbirler ON tedbirler.id=varlik_grubu_tedbir.tedbir_id
WHERE varlik_grubu_tedbir.durum=? AND varlik_grubu_tedbir.denetim_id=?");
    $sorgu->execute(array(1,base64_decode($_GET["id"])));
    $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);

    $myexcel = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    ob_end_clean();
    $myexcel->getActiveSheet()->setTitle("Grup Tedbirleri");

    $myexcel->getActiveSheet()->setCellValue("A1","Varlık Ana Grup Başlık No");
    $myexcel->getActiveSheet()->setCellValue("B1","Varlık Grup Başlık No");
    $myexcel->getActiveSheet()->setCellValue("C1","Varlık Grup Başlık Adı");
    $myexcel->getActiveSheet()->setCellValue("D1","Tedbir Başlık");
    $myexcel->getActiveSheet()->setCellValue("E1","Tedbir No");
    $myexcel->getActiveSheet()->setCellValue("F1","Tedbir Adı");
    $myexcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $myexcel->getActiveSheet()->getRowDimension(1)->setRowHeight(20);
    $myexcel->getActiveSheet()->getStyle('A1:F1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('DBDBDB');

    $styleArray = array(
        'borders' => array(
            'allborders' => array(
                'style' =>PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => array('argb' => '000008'),
            ),

        )
    );
    $styleArray2 = array(
        'font' => array(
            'bold' => true,
        ),
    );

    $myexcel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($styleArray2);
    if(count($datas)>0)
    {
        $row=2;
        $row2=1;
        foreach($datas as $data)
        {
            $myexcel->getActiveSheet()->setCellValue("A".$row,$data["anagrupbasno"].' '.$data["anagrupadi"]);

            $myexcel->getActiveSheet()->setCellValue("B".$row,$data["altgrupno"]);
            $myexcel->getActiveSheet()->setCellValue("C".$row,$data["altgrupadi"]);
            $myexcel->getActiveSheet()->setCellValue("D".$row,$data["tedbirbaslik"]);
            $myexcel->getActiveSheet()->setCellValue("E".$row,$data["tedbirno"]);
            $myexcel->getActiveSheet()->setCellValue("F".$row,$data["tedbiradi"]);
            $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
            $myexcel->getActiveSheet()->getStyle('A'.$row2.':F'.$row2)->applyFromArray($styleArray);
            $row++;
            $row2++;
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="varlik_grubu_tedbir.xlsx"');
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

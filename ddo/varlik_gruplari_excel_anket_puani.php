<?php
    require_once 'genel.php';
    require_once 'phpoffice-excel/PHPExcel.php';
    $varlik_gruplari=$db->listele("varlik_alt_gruplari","*","durum=?",array(1));
    $anket_soru=$db->listele("anket_soru","*","durum=?",array(1));
    $myexcel=new PHPExcel();
    ob_end_clean();
    $myexcel->getActiveSheet()->setTitle("Anket Değerleri");
    $myexcel->getActiveSheet()->setCellValue("A1","sıra");
    $myexcel->getActiveSheet()->setCellValue("B1","varlık");
    $sutun_sirasi=array("C1","D1","E1","F1","G1","H1","I1","J1");
$sutun_sirasi2=array("C2","D2","E2","F2","G2","H2","I2","J2");
$csklari=array();
$dsklari=array();
$esklari=array();
$fsklari=array();
$gsklari=array();
$hsklari=array();
$isklari=array();
$jsklari=array();
    if(count($anket_soru)>0)
    {
        foreach($anket_soru as $key=>$as)
        {
                $soru_baslik=$db->listele("anket_alt_boyut","*","id=?",array($as["alt_boyut"]));
              $anket_secenekleriiii=$db->listele("anket_secenek","*","soru_id=? AND durum=?",array($as["id"],1));
              $secenekdgerleri="";
              foreach($anket_secenekleriiii as $r=>$ascnkk)
              {

                  $basharf = trim($ascnkk["puani"]);
                  if($key==0)
                  {
                      $csklari[]=$basharf;
                  }
                  if($key==1)
                  {
                      $dsklari[]=$basharf;
                  }
                  if($key==2)
                  {
                      $esklari[]=$basharf;
                  }
                  if($key==3)
                  {
                      $fsklari[]=$basharf;
                  }
                  if($key==4)
                  {
                      $gsklari[]=$basharf;
                  }
                  if($key==5)
                  {
                      $hsklari[]=$basharf;
                  }
                  if($key==6)
                  {
                      $isklari[]=$basharf;
                  }
                  if($key==7)
                  {
                      $jsklari[]=$basharf;
                  }
                  if($r==0)
                  {
                      $secenekdgerleri.=$basharf;
                  }
                  else
                      $secenekdgerleri.=" , ".$basharf;

              }
            $secenekdgerleri.=" seçeneklerinden birini giriniz.";

            $myexcel->getActiveSheet()->setCellValue($sutun_sirasi[$key],"Soru".$as["id"]." ".$soru_baslik[0]["boyut"]);
            $myexcel->getActiveSheet()->setCellValue($sutun_sirasi2[$key],$secenekdgerleri);
        }
    }

    $myexcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
$myexcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
$myexcel->getActiveSheet()->getRowDimension(2)->setRowHeight(25);
    $myexcel->getActiveSheet()->getStyle('A1:J1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('DBDBDB');
    $styleArray = array(
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => array('argb' => '000008'),
            ),

        )
    );
    $styleArray2 = array(
        'font' => array(
            'bold' => true,
        ),
    );

    $myexcel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray2);
$myexcel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray);
    if(count($varlik_gruplari)>0)
    {
        $row=3;
        $row2=1;
        $myexcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray($styleArray);
        foreach($varlik_gruplari as $key=>$data)
        {
            $myexcel->getActiveSheet()->setCellValue("A".$row,$data["id"]);
            $myexcel->getActiveSheet()->setCellValue("B".$row,$data["grup_adi"]);

            $cval=rand(0,(count($csklari)-1));
            $myexcel->getActiveSheet()->setCellValue("C".$row,$csklari[$cval]);

            $dval=rand(0,(count($dsklari)-1));
            $myexcel->getActiveSheet()->setCellValue("D".$row,$csklari[$dval]);

            $eval=rand(0,(count($esklari)-1));
            $myexcel->getActiveSheet()->setCellValue("E".$row,$esklari[$eval]);

            $fval=rand(0,(count($fsklari)-1));
            $myexcel->getActiveSheet()->setCellValue("F".$row,$fsklari[$fval]);

            $gval=rand(0,(count($gsklari)-1));
            $myexcel->getActiveSheet()->setCellValue("G".$row,$gsklari[$gval]);

            $hval=rand(0,(count($hsklari)-1));
            $myexcel->getActiveSheet()->setCellValue("H".$row,$hsklari[$hval]);

            $ival=rand(0,(count($isklari)-1));
            $myexcel->getActiveSheet()->setCellValue("I".$row,$isklari[$ival]);

            $jval=rand(0,(count($jsklari)-1));
            $myexcel->getActiveSheet()->setCellValue("J".$row,$jsklari[$jval]);

            $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
            $myexcel->getActiveSheet()->getStyle('A'.$row.':J'.$row)->applyFromArray($styleArray);
            $row++;
            $row2++;
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="sablon_anket_puan.xlsx"');
        header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
        header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
        header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header ('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($myexcel, 'Excel2007');
        $objWriter->save('php://output');
    }
?>

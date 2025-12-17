<?php
require 'phpoffice/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
if(isset($_GET["id"]) && is_numeric($_GET["id"]))
{
    require_once 'genel.php';
    $spreadsheet = new Spreadsheet();
    $activeWorksheet = $spreadsheet->getActiveSheet();
    $activeWorksheet->setCellValue('A1', 'Hello World !');

    $writer = new Xlsx($spreadsheet);
    $writer->save('hello world.xlsx');
    $myexcel->getActiveSheet()->setTitle("GAP Analiz Raporu");
    $myexcel->getActiveSheet()->setCellValue("A1","Madde No");
    $myexcel->getActiveSheet()->setCellValue("B1","Kontrol Başlığı");
    $myexcel->getActiveSheet()->setCellValue("C1","Uygulanmaktadır ve Dokümantedir.");
    $myexcel->getActiveSheet()->setCellValue("D1","Uygulanmaktadır geliştirilmelidir");
    $myexcel->getActiveSheet()->setCellValue("E1","Uygulanmaktadır dokümante değildir");
    $myexcel->getActiveSheet()->setCellValue("F1","Uygun Tanımlanmamıştır.");
    $myexcel->getActiveSheet()->setCellValue("G1","Uygulanmamaktadır. dokümante değildir");
    $myexcel->getActiveSheet()->setCellValue("H1","Uygulanabilir Değildir");
    $myexcel->getActiveSheet()->setCellValue("I1","Bşarı Oranı");
    $myexcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
    $myexcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
    $myexcel->getActiveSheet()->getRowDimension(1)->setRowHeight(20);
    $myexcel->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('DBDBDB');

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

    $myexcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray2);
    $gap_analizi_bgys_kullanici2=$db->listele("gap_analizi_bgys_kullanici","*","durum=? AND gap_id=?",array(1,$_GET["id"]));
    $row=2;
    $row2=1;
    foreach ($gap_analizi_bgys_kullanici2 as $gap_analizi_bgys_kullanici) {
        if (!empty($gap_analizi_bgys_kullanici["standart"])) {
            $standartmaddeler_dizi = explode("+", $gap_analizi_bgys_kullanici["standart"]);

            $ss = "";
            foreach ($standartmaddeler_dizi as $s_madde) {
                $puan_4 = 0;
                $puan_3 = 0;
                $puan_2 = 0;
                $puan_1 = 0;
                $adet_0 = 0;
                $adet_ud = 0;


                $madde_bilgi = $db->listele("ic_tetkik_standart_ana_madde", "*", "id=?", array($s_madde));
                $maddeler = gap_analizi_anamadde_soru_getir($db, $s_madde);
                $standart_madde_sorulari = $maddeler[$s_madde];

                foreach ($standart_madde_sorulari as $ky => $sms) {
                    if ($ky != "toplam") {
                        $gap_analizi_cevap = $db->listele("gap_analizi_cevap", "*", "gap_id=? AND soru_id=? AND soru_turu=? AND durum=?", array($_GET["id"], $sms, 'standart', 1));
                        if (count($gap_analizi_cevap) > 0) {
                            $secenek_bilgi = $db->listele("gap_analizi_secenekler", "*", "id=?", array($gap_analizi_cevap[0]["cevap"]));
                            switch ($secenek_bilgi[0]["puan"]) {
                                case 0:
                                    $adet_0++;
                                    break;
                                case 1:
                                    $puan_1 += 1;
                                    break;
                                case 2:
                                    $puan_2 += 2;
                                    break;
                                case 3:
                                    $puan_3 += 3;
                                    $ss .= ',' . $sms;
                                    break;
                                case 4:
                                    $puan_4 += 4;
                                    break;
                                default:
                                    $adet_ud++;
                                    break;
                            }
                        }
                    }

                }
                $total = $puan_4 + $puan_3 + $puan_2 + $puan_1;
                $ortalama = $total / (($puan_4 / 4) + ($puan_3 / 3) + ($puan_2 / 2) + $puan_1 + $adet_0);
                $myexcel->getActiveSheet()->setCellValue("A".$row,$madde_bilgi[0]["madde"]);
                $myexcel->getActiveSheet()->setCellValue("B".$row,$madde_bilgi[0]["kontrol_ismi"]);
                $myexcel->getActiveSheet()->setCellValue("C".$row,($puan_4 / 4));
                $myexcel->getActiveSheet()->setCellValue("D".$row,($puan_3 / 3));
                $myexcel->getActiveSheet()->setCellValue("E".$row,($puan_2 / 2));
                $myexcel->getActiveSheet()->setCellValue("F".$row,$puan_1);
                $myexcel->getActiveSheet()->setCellValue("G".$row,$adet_0);
                $myexcel->getActiveSheet()->setCellValue("H".$row,$adet_ud);
                $myexcel->getActiveSheet()->setCellValue("I".$row,($ortalama * 25));
                $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
                $myexcel->getActiveSheet()->getStyle('A'.$row2.':I'.$row2)->applyFromArray($styleArray);
                $row++;
                $row2++;
            }

        }

        if (!empty($gap_analizi_bgys_kullanici["eka"])) {
            $ekamaddeler_dizi = explode("+", $gap_analizi_bgys_kullanici["eka"]);

            $ss = "";
            foreach ($ekamaddeler_dizi as $s_madde) {
                $puan_4 = 0;
                $puan_3 = 0;
                $puan_2 = 0;
                $puan_1 = 0;
                $adet_0 = 0;
                $adet_ud = 0;
                $madde_bilgi = $db->listele("ic_tetkik_standart_eka_ana_madde", "*", "id=?", array($s_madde));
                $eka_madde_sorulari = gap_analizi_eka_soru_getir($db, $s_madde);


                foreach ($eka_madde_sorulari as $ky => $sms) {

                    $gap_analizi_cevap = $db->listele("gap_analizi_cevap", "*", "gap_id=? AND soru_id=? AND soru_turu=? AND durum=?", array($_GET["id"], $sms, 'eka', 1));
                    if (count($gap_analizi_cevap) > 0) {
                        $secenek_bilgi = $db->listele("gap_analizi_secenekler", "*", "id=?", array($gap_analizi_cevap[0]["cevap"]));
                        switch ($secenek_bilgi[0]["puan"]) {
                            case 0:
                                $adet_0++;
                                break;
                            case 1:
                                $puan_1 += 1;
                                break;
                            case 2:
                                $puan_2 += 2;
                                break;
                            case 3:
                                $puan_3 += 3;
                                $ss .= ',' . $sms;
                                break;
                            case 4:
                                $puan_4 += 4;
                                break;
                            default:
                                $adet_ud++;
                                break;
                        }
                    }


                }
                $total = $puan_4 + $puan_3 + $puan_2 + $puan_1;
                $ortalama = $total / (($puan_4 / 4) + ($puan_3 / 3) + ($puan_2 / 2) + $puan_1 + $adet_0);
                $myexcel->getActiveSheet()->setCellValue("A".$row,$madde_bilgi[0]["madde"]);
                $myexcel->getActiveSheet()->setCellValue("B".$row,$madde_bilgi[0]["kontrol_ismi"]);
                $myexcel->getActiveSheet()->setCellValue("C".$row,($puan_4 / 4));
                $myexcel->getActiveSheet()->setCellValue("D".$row,($puan_3 / 3));
                $myexcel->getActiveSheet()->setCellValue("E".$row,($puan_2 / 2));
                $myexcel->getActiveSheet()->setCellValue("F".$row,$puan_1);
                $myexcel->getActiveSheet()->setCellValue("G".$row,$adet_0);
                $myexcel->getActiveSheet()->setCellValue("H".$row,$adet_ud);
                $myexcel->getActiveSheet()->setCellValue("I".$row,($ortalama * 25));
                $myexcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
                $myexcel->getActiveSheet()->getStyle('A'.$row2.':I'.$row2)->applyFromArray($styleArray);
                $row++;
                $row2++;

            }

        }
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

    $objWriter = PHPExcel_IOFactory::createWriter($myexcel, 'Excel2007');
    $objWriter->save('php://output');


}


?>

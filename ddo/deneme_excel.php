<?php

## Composer autoload dosyamızı çağırıyoruz. ##
require 'vendor/autoload.php';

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
$sheet->setCellValue('A1', 'İd');
$sheet->setCellValue('B1', 'Başlık');
$sheet->setCellValue('C1', 'Açıklama');
$sheet->setCellValue('D1', 'Fiyat');
$sheet->setCellValue('E1', 'Stok durumu');
$sheet->setCellValue('F1', 'Kategori');
$sheet->setCellValue('G1', 'Eklenme tarihi');

## Üst başlık alanı stil işlemleri başlangıç.##
## A1 - G1 Sütünları ve arasındaki tüm hücreleri seçiyoruz. Bu hücrelere toplu olarak stillendirme yapacağız. ##
## (Daha fazla stil işlemleri için => https://phpspreadsheet.readthedocs.io/en/latest/topics/recipes/#styles )##
$header_style = $sheet->getStyle('A1:G1');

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

## Oluşturduğumuz tabloyu "Xlsx" formatına çeviriyoruz. ##
$writer = new Xlsx($spreadsheet);

## Dosyayı sunucuya kaydediyoruz. ##
$writer->save('abc.xlsx');
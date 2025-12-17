<?php
session_start();
@unlink(dirname(__FILE__) . '/json/gorevler.json');
//--------------------------------------------------------------------------------------------------
// This script reads event data from a JSON file and outputs those events which are within the range
// supplied by the "start" and "end" GET parameters.
//
// An optional "timeZone" GET parameter will force all ISO8601 date stings to a given timeZone.
//
// Requires PHP 5.2.0 or higher.
//--------------------------------------------------------------------------------------------------

// Require our Event class and datetime utilities
require dirname(__FILE__) . '/utils.php';
require_once 'genel.php';
// Short-circuit if the client did not give us a date range.
if (!isset($_GET['start']) || !isset($_GET['end'])) {
  die("Görev Aralığı Seçiniz");
}

// Parse the start/end parameters.
// These are assumed to be ISO8601 strings with no time nor timeZone, like "2013-12-29".
// Since no timeZone will be present, they will parsed as UTC.
$range_start = parseDateTime($_GET['start']);
$range_end = parseDateTime($_GET['end']);

// Parse the timeZone parameter if it is present.
$time_zone = null;
if (isset($_GET['timeZone'])) {
  $time_zone = new DateTimeZone($_GET['timeZone']);
}
$gorevler_kullanici=$db->listele("kullanici_gorevleri_kul_gorev","*","durum=? AND kullanici=?",array(1,$_SESSION["kullanici_bilgi"]["kul_id"]));
if(count($gorevler_kullanici)>0)
{
    foreach($gorevler_kullanici as $gk)
    {
        $gorevler=$db->listele("kullanici_gorevleri","*","id=? AND durum=? AND donem_id=?",array($gk["gorev_id"],1,$_SESSION["kullanici_bilgi"]["donem_id"]));
        if (count($gorevler)>0)
        {    $data=array();
            foreach($gorevler as $key=>$gorev)
            {
                $gorev_turu=$db->listele("gorev_turleri","*","id=?",array($gorev["gorev_turu"]));
                $data[$key]=array("id"=>$key,"title"=>trim($gorev_turu[0]["gorev"]),"start"=>$gorev["bas_tarihi"],"end"=>$gorev["bitis_tarihi"]);
            }


        }
    }

    $json_veri = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    file_put_contents('json/gorevler.json', $json_veri);

}


// Read and parse our events JSON file into an array of event data arrays.
$json = file_get_contents(dirname(__FILE__) . '/json/gorevler.json');
$input_arrays = json_decode($json, true);

// Accumulate an output array of event data arrays.
$output_arrays = array();
foreach ($input_arrays as $array) {

  // Convert the input array into a useful Event object
  $event = new Event($array, $time_zone);

  // If the event is in-bounds, add it to the output
  if ($event->isWithinDayRange($range_start, $range_end)) {
    $output_arrays[] = $event->toArray();
  }
}

// Send JSON to the client.
echo json_encode($output_arrays);

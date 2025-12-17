<?php
require_once 'Datatable.php';
require_once 'Crypt.php';
class GAPMaddeleriDatatable extends Datatable
{
    private $gosterilecek_sayfa_adresi;
    private $gosterilmeyenler;
    public function __construct($gosterilmeyenler,$gosterilecek_sayfa_adresi,$activepage, $showdata, array $orderdatas, $searchdatas=0)
    {
        $this->gosterilmeyenler=$gosterilmeyenler;
        $this->gosterilecek_sayfa_adresi=$gosterilecek_sayfa_adresi;
        $db_table_name='tum_maddeler';
        $headers=array('o_id'=>'#','Seç','o_madde'=>'Madde Numarası','o_kontrolismi'=>'Kontrol ismi');
        if(count($gosterilmeyenler)>0)
        {
            $basesql='SELECT * FROM gap_maddeler WHERE gap_maddeler.durum=? AND id NOT IN('.implode(",",$gosterilmeyenler).')';
        }
        else
        {
            $basesql='SELECT * FROM gap_maddeler WHERE gap_maddeler.durum=? ';
        }

        $search_headers=array('s_madde'=>'gap_maddeler.madde','s_kontrol_ismi'=>'gap_maddeler.kontrol_ismi');
        $order_headers=array('o_id'=>'gap_maddeler.id','o_madde'=>'gap_maddeler.madde','o_kontrolismi'=>'gap_maddeler.kontrol_ismi');

        parent::__construct(array(1),$db_table_name, $headers, $activepage, $showdata, $orderdatas, $searchdatas, 'OR',$basesql,$gosterilecek_sayfa_adresi,$search_headers,$order_headers);
    }

    public function get_datas_formsql()
    {

        $sqlsorgu=$this->getBasesql().' '.$this->searchsql().' '.$this->ordersql().' '.$this->limitsql();

        $sorgu=$this->prepare($sqlsorgu);

        $sorgu->execute($this->searchsql_data());

        $datas= $sorgu->fetchAll(PDO::FETCH_ASSOC);

        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;

    }

    public function datas()
    {

        $response=array();

        $datas=$this->get_datas_formsql();
        if(is_array($datas))
        {
            foreach ($datas as $data)
            {
                    $ek='';
                    $check='<input class="maddeler" type="checkbox" name="maddeler[]" value="'.$data["id"].'" '.$ek.'>';
                    $response[]=array($check,Transliterator::create('tr-title')->transliterate($data["madde"]),Transliterator::create('tr-title')->transliterate($data["kontrol_ismi"]));
            }
        }
        return $response;
    }

    /**
     * @return mixed
     */
    public function getGosterilecekSayfaAdresi()
    {
        return $this->gosterilecek_sayfa_adresi;
    }

    /**
     * @param mixed $gosterilecek_sayfa_adresi
     */
    public function setGosterilecekSayfaAdresi($gosterilecek_sayfa_adresi): void
    {
        $this->gosterilecek_sayfa_adresi = $gosterilecek_sayfa_adresi;
    }

    /**
     * @return mixed
     */
    public function getGosterilmeyenler()
    {
        return $this->gosterilmeyenler;
    }

    /**
     * @param mixed $gosterilmeyenler
     */
    public function setGosterilmeyenler($gosterilmeyenler): void
    {
        $this->gosterilmeyenler = $gosterilmeyenler;
    }


}
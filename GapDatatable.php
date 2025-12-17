<?php
require_once 'Datatable.php';
require_once 'Crypt.php';
class GapDatatable extends Datatable
{
    public function __construct($activepage, $showdata, array $orderdatas, $searchdatas=0)
    {

        $db_table_name='gap_analizi_bgys';
        $headers=array('o_id'=>'#','o_donem'=>'Dönemi','o_gorevadi'=>'Görev Adı','o_bitistarihi'=>'Bitiş Tarihi','Bitme Durumu','Toplam Puan','Tamamlanma Oranı','Güncelle','Sil','Kullanıcı Ekle/Sil');
        $basesql='SELECT donem_bilgi.donem,gap_analizi_bgys.* FROM `gap_analizi_bgys` 
LEFT JOIN donem_bilgi ON donem_bilgi.id=gap_analizi_bgys.donem_id
WHERE gap_analizi_bgys.durum=? ';
        $search_headers=array('s_donem'=>'gap_analizi_bgys.donem_id','s_bitistarihi'=>'gap_analizi_bgys.bitis_tarihi','s_gorevadi'=>'gap_analizi_bgys.gorev_adi','s_bitmedurumu'=>'gap_analizi_bgys.bitme_durumu');
        $order_headers=array('o_id'=>'gap_analizi_bgys.id','o_donem'=>'donem_bilgi.donem','o_gorevadi'=>'gap_analizi_bgys.gorev_adi');

        parent::__construct(array(1),$db_table_name, $headers, $activepage, $showdata, $orderdatas, $searchdatas, 'OR',$basesql,'gap_analizi_olustur.php',$search_headers,$order_headers);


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
                $toplam_soru=0;
                $cevaplanan_soru=0;
                $total=0;
                $kullanicilar=$this->listele('gap_analizi_bgys_kullanici','*','gap_id=? AND durum=?',array($data["id"],1));
                if(count($kullanicilar)>0)
                {
                    foreach ($kullanicilar as $kullanici)
                    {
                        $kullanici_maddeler= $this->listele('gap_analizi_bgys_kullanici_madde','*','gap_analizi_bgys_kullanici_id=? AND durum=?',array($kullanici["id"],1));
                        if(count($kullanici_maddeler)>0)
                        {
                            foreach ($kullanici_maddeler as $kullanici_madde)
                            {
                                $kullanici_madde_sorulari= $this->listele('gap_analizi_bgys_kullanici_madde_soru','*','gap_analizi_bgys_kullanici_madde_id=? AND durum=?',array($kullanici_madde["id"],1));
                                if(count($kullanici_madde_sorulari)>0)
                                {
                                    foreach ($kullanici_madde_sorulari as $kullanici_madde_soru)
                                    {
                                        $toplam_soru++;
                                        if(!empty($kullanici_madde_soru["cevap_id"]))
                                        {
                                            $cevap_bilgi=$this->listele('gap_analizi_secenekler','*','id=?',array($kullanici_madde_soru["cevap_id"]));
                                            if(count($cevap_bilgi)>0)
                                            {
                                                $total+=$cevap_bilgi[0]["puan"];
                                                $cevaplanan_soru++;

                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }





                $crypt=new Crypt($data["id"]);
                $crypted_id=$crypt->encrypt();
                $bitme_durumu='<span class="badge" style="background-color: green;color:white;">AKTİF</span>';
                if($data["bitme_durumu"]==1)
                {
                    $bitme_durumu='<span class="badge" style="background-color: red;color:white;">SONLANDIRILMIŞ</span>';
                }
                $btn2 = '<a class="btn btn-danger" href="gap_analizi_olustur.php?islem=guncelle&id=' . $crypted_id . '">Güncelle</a>';
                if($data["bitme_durumu"]==1)
                {
                    $btn2 = '<span class="badge" style="background-color: red;color:white;">Görev Bitmiş.Güncelleme Yapılamaz</span>';
                }
                $btn3='<a class="btn btn-warning" href="gap_analizi_olustur.php?islem=sil&id='.$crypted_id.'">Sil</a>';
                if($data["bitme_durumu"]==1)
                {
                    $btn3 = '<span class="badge" style="background-color: red;color:white;">Görev Bitmiş.Silme Yapılamaz</span>';
                }
                $btn4='<a class="btn btn-info" href="gap_analizi_kullanici_islemleri.php?id='.$crypted_id.'">Kullanıcı İşlemleri</a>';
                $total_html='<span class="badge" style="background-color: orange;color:black;">'.$total.'</span>';
                $oran=$toplam_soru==0 ? 0 : ceil(($cevaplanan_soru/$toplam_soru*100));
                $oran_html='<div class="progress">
  <div class="progress-bar bg-success" role="progressbar" style="width: '.$oran.'%;color:black;" aria-valuenow="'.$oran.'" aria-valuemin="0" aria-valuemax="100" >%'.$oran.'</div>
</div>';
                $response[]=array($data["donem"],$data["gorev_adi"],$data["bitis_tarihi"],$bitme_durumu,$total_html,$oran_html,$btn2,$btn3,$btn4);
            }
        }
        return $response;
    }
}
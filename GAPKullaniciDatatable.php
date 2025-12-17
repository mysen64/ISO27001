<?php
require_once 'Datatable.php';
require_once 'Crypt.php';
class GAPKullaniciDatatable extends Datatable
{
    private $gorev_id;
    public function __construct($gorev_id,$activepage, $showdata, array $orderdatas, $searchdatas=0)
    {
        $this->gorev_id=$gorev_id;
        $db_table_name='gap_analizi_bgys_kullanici';
        $headers=array('o_id'=>'#','Görev Adı','Görev Bitiş Tarihi','o_isim'=>'İsim','o_soyisim'=>'Soy İsim','o_mail'=>'Mail Adresi','o_birim'=>'Birimi','Uygunluk Oranı','Tamamlanma Oranı','Sil','Madde Ekle/Çıkar');
        $basesql='SELECT gap_analizi_bgys.gorev_adi,gap_analizi_bgys.bitis_tarihi,gap_analizi_bgys_kullanici.*,kullanici.isim,kullanici.soyisim,kullanici.mail,birim.adi AS birim FROM `gap_analizi_bgys_kullanici` 
LEFT JOIN kullanici ON kullanici.id=gap_analizi_bgys_kullanici.user_id
LEFT JOIN birim ON birim.id=kullanici.birim
LEFT JOIN gap_analizi_bgys ON gap_analizi_bgys.id=gap_analizi_bgys_kullanici.gap_id                                                                                                     
WHERE  gap_analizi_bgys_kullanici.durum=? AND  gap_analizi_bgys_kullanici.gap_id=? ';
        $search_headers=array('s_isim'=>'kullanici.isim','s_soyisim'=>'kullanici.soyisim','s_mail'=>'kullanici.mail','s_birim'=>'birim.adi');
        $order_headers=array('o_id'=>'gap_analizi_bgys_kullanici.id','o_isim'=>'kullanici.isim','o_soyisim,'=>'kullanici.soyisim','o_mail'=>'kullanici.mail','o_birim'=>'birim.adi');
        $crypt_obj=new Crypt($gorev_id);
        parent::__construct(array(1,$gorev_id),$db_table_name, $headers, $activepage, $showdata, $orderdatas, $searchdatas, 'OR',$basesql,'gap_analizi_kullanici_islemleri.php?id='.$crypt_obj->encrypt(),$search_headers,$order_headers);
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
                $total=0;
                $cevaplanan_soru=0;
                $toplam_soru=0;
                $sayilacak_soru=0;
               $kullanici_maddeler= $this->listele('gap_analizi_bgys_kullanici_madde','*','gap_analizi_bgys_kullanici_id=? AND durum=?',array($data["id"],1));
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
                                        if(is_numeric($cevap_bilgi[0]["puan"]))
                                        {
                                            $total+=$cevap_bilgi[0]["puan"];
                                            $sayilacak_soru++;
                                        }

                                        $cevaplanan_soru++;
                                    }
                                }
                            }
                        }
                    }
                }
                $crypt=new Crypt($data["id"]);
                $crypted_id=$crypt->encrypt();
                $crypt->setData($data["gap_id"]);
                $crypted_gap_id=$crypt->encrypt();
                require_once 'Gap.php';
                $gap_obj=new Gap();
                $gap_obj->setGorevId($data["gap_id"]);
                $gorev_bilgi=$gap_obj->gorev_getir_from_id();
                $btn='<span class="badge" style="background-color: red;color:white;">Görev Bitirilmiş.Kullanıcı Görevden Çıkarılamaz</span>';


                if($cevaplanan_soru==0)
                {
                    $total_html='Değerlendirme Yapılmamıştır';
                }
                else
                {
                    $basari_orani=$sayilacak_soru==0 ? 0 :(int)($total/$sayilacak_soru*25);
                    $color='orange';
                    if($basari_orani<50)
                    {
                        $color='red';
                    }
                    $total_html='<span class="badge" style="background-color: '.$color.';font-size:20px;color:black;">%'.$basari_orani.'</span>';
                }
                $oran=$toplam_soru==0 ? 0 : ceil($cevaplanan_soru/$toplam_soru*100);
                $oran_html='<div class="progress" style="background-color: #ECF0F5;">
  <div class="progress-bar bg-success" role="progressbar" style="width: '.$oran.'%;color:black;" aria-valuenow="'.$oran.'" aria-valuemin="0" aria-valuemax="100">%'.$oran.'</div>
</div>';

                if(is_array($gorev_bilgi) && $gorev_bilgi[0]["bitme_durumu"]==0)
                {
                    $btn='<a class="btn btn-danger" href="gap_analizi_kullanici_islemleri.php?id='.$crypted_gap_id.'&islem=sil&gap_kul_id='.$crypted_id.'">Kullanıcıyı Çıkar</a>';

                }
                $btn2='<a class="btn btn-primary" href="gap_analizi_kullanici_islemleri.php?id='.$crypted_gap_id.'&islem=maddeekle&gap_kul_id='.$crypted_id.'">GAP Madde Ekle/Çıkar</a>';

                $response[]=array($data["gorev_adi"],$data["bitis_tarihi"],$data["isim"],$data["soyisim"],$data["mail"],$data["birim"],$total_html,$oran_html,$btn,$btn2);
            }
        }
        return $response;
    }
}
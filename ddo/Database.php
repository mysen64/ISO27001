<?php
class Database extends PDO
{
    public function __construct($dsn="mysql:dbname=ticaret_bgys_ddo;host=localhost", $username = "bgys_dbuser", $passwd = "Guk69^w8", $options = null)
    {
        parent::__construct($dsn, $username, $passwd, $options);
    }

    public function listele($tablo_adi,$alanlar,$sart,$sartdegerleri)
    {

        $sorgu=$this->prepare("SELECT ".$alanlar." FROM ".$tablo_adi." WHERE ".$sart);
        $sorgu->execute($sartdegerleri);
        $gelen_degerler=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        return $gelen_degerler;
    }
    public function ekle($tablo_adi,$alanlar,$fake_degerler,$degerler)
    {

            $alan_dizi=explode(',',$alanlar);
            $fakedeger_dizi=explode(',',$fake_degerler);
            if((count($alan_dizi)==count($fakedeger_dizi)) AND (count($alan_dizi)==count($degerler)))
                {
                    foreach($fakedeger_dizi as $d)
                        if($d!='?')
                        {
                            return 0;
                        }
                }
        $sorgu=$this->prepare("INSERT INTO  ".$tablo_adi."(".$alanlar.") VALUES(".$fake_degerler.")");
        $sorgu->execute($degerler);

        if($sorgu->rowCount()>0)
        {
            return 1;
        }
        else
        {
            return 0;
        }
    }
    public function guncelle($tablo_adi,$alanlar,$degerler,$sart)
    {

         $sorgu=$this->prepare("UPDATE ".$tablo_adi." SET ".$alanlar." WHERE ".$sart);
        $sorgu->execute($degerler);
        if($sorgu->rowCount()>0)
        {
            return 1;
        }
        else
        {
            return 0;
        }

    }

    public function kategori_getir($sart,$sart_degerleri)
    {
        $sorgu=$this->prepare("SELECT * FROM varlik_gruplari WHERE ".$sart);
        $sorgu->execute($sart_degerleri);
        $items=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        return $items;
    }

    public function tablolari_sifirla()
    {
        $sorgu=$this->prepare("TRUNCATE TABLE `bulgu_bilgileri`;
TRUNCATE TABLE `calisma_formu`;
TRUNCATE TABLE `calisma_formu_ek`;
TRUNCATE TABLE `calisma_formu_surec`;
TRUNCATE TABLE `calisma_formu_tedbir`;
TRUNCATE TABLE `calisma_formu_varlik_grubu`;
TRUNCATE TABLE `denetciler`;
TRUNCATE TABLE `denetci_bilgi`;
TRUNCATE TABLE `denetim`;
TRUNCATE TABLE `denetim_bilgi`;
TRUNCATE TABLE `denetim_bilgi_tedbir`;
TRUNCATE TABLE `denetim_cevap`;
TRUNCATE TABLE `denetim_denetci`;
TRUNCATE TABLE `denetim_personel`;
TRUNCATE TABLE `denetim_personel_bilgi`;
TRUNCATE TABLE `denetim_programi`;
TRUNCATE TABLE `denetim_uygulama_sureci`;
TRUNCATE TABLE `denetim_varlik`;
TRUNCATE TABLE `kurum_personel`;
TRUNCATE TABLE `tedbir_etkinlik_durumu`;
TRUNCATE TABLE `varlik`;
TRUNCATE TABLE `varlik_alt_gruplari`;
TRUNCATE TABLE `varlik_bilgi`;
TRUNCATE TABLE `varlik_grubu`;
TRUNCATE TABLE `varlik_grubu_tedbir`;
TRUNCATE TABLE `varlik_gruplari`;
TRUNCATE TABLE `varlik_tedbir_iliskisi`; TRUNCATE TABLE `bilgi_alinan_personel`;TRUNCATE TABLE `anket`;TRUNCATE TABLE `anket_bilgi`;TRUNCATE TABLE `anket_degerleri`;TRUNCATE TABLE denetim_gorusu");
        $sorgu->execute();
    }
}
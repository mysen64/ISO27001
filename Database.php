<?php
class Database extends PDO
{
    public function __construct($dsn="mysql:dbname=ticaret_bgys_ddo;host=localhost", $username = "bgys_dbuser", $passwd = "Guk69^w8", $options = null)
    {
        parent::__construct($dsn, $username, $passwd, $options);

        $this->exec("SET NAMES 'utf8'");
        $this->exec("SET CHARSET 'utf8'");

    }

    public function listele($tablo_adi,$alanlar,$sart,$sartdegerleri)
    {

        if($sart==null && $sartdegerleri==null)
        {
            $sorgu=$this->prepare("SELECT ".$alanlar." FROM ".$tablo_adi);
            $sorgu->execute();
        }
        else
        {
            $sorgu=$this->prepare("SELECT ".$alanlar." FROM ".$tablo_adi." WHERE ".$sart);
            $sorgu->execute($sartdegerleri);
        }


        $gelen_degerler=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        return $gelen_degerler;
    }

public function test_risk_verilerini_temizle()
{
   $sorgu= $this->prepare('TRUNCATE TABLE `risk_aksiyon`;
TRUNCATE TABLE `risk_kontrol_madde`;
TRUNCATE TABLE `risk_onlem_sonrasi`;
TRUNCATE TABLE `risk_tanimlama`;
TRUNCATE TABLE `risk_tehdit`;
TRUNCATE TABLE `risk_zaafiyet`');
    $sorgu->execute();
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
        if($sart==null)
        {
            $sorgu=$this->prepare("UPDATE ".$tablo_adi." SET ".$alanlar);
        }
        else
        {
            $sorgu=$this->prepare("UPDATE ".$tablo_adi." SET ".$alanlar." WHERE ".$sart);
        }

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
}
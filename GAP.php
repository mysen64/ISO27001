<?php
@session_start();
require_once 'Database.php';
class GAP extends Database
{
    private $gorev_adi;
    private $bitis_tarihi;
    private $aciklama;
    private $kullanicilar;
    private $gorev_id;
    private $gap_gorev_kul_id;

   public function __construct()
   {
       $dsn = "mysql:dbname=ticaret_bgys_ddo;host=localhost";
       $username = "bgys_dbuser";
       $passwd = "Guk69^w8";
       $options = null;
       parent::__construct($dsn, $username, $passwd, $options);
   }

    public function kayit_bilgi_getir()
    {
        $tarih=date("Y-m-d H:i:s");
        $s=$this->ekle("kayit_bilgi","tarih,ip,kul_id","?,?,?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
        if($s)
        {
            $kayit_bilgiler=$this->listele("kayit_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
            return $kayit_bilgiler[0]["id"];
        }
        return 0;
    }
    public function deg_bilgi_getir()
    {
        $tarih=date("Y-m-d H:i:s");
        $s=$this->ekle("deg_bilgi","tarih,ip,kul_id","?,?,?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
        if($s)
        {
            $kayit_bilgiler=$this->listele("deg_bilgi","*","tarih=? AND ip=? AND kul_id=?",array($tarih,$_SERVER['REMOTE_ADDR'], $_SESSION["kullanici_bilgi"]["user_id"]));
            return $kayit_bilgiler[0]["id"];
        }
        return 0;
    }
    public function aktif_gorev_kontrolu()
    {
       $datas= $this->listele('gap_analizi_bgys','*','bitme_durumu=? AND durum=? AND donem_id=?',array(0,1,$_SESSION["kullanici_bilgi"]["donem_id"]));
       if(count($datas)>0)
       {
           return $datas[0]["id"];
       }
       return 0;
    }
    public function guvenlik($icerik)
    {
        return strip_tags(htmlspecialchars(trim($icerik)));
    }
    public function gorevadi_kontrol()
    {
        $datas=$this->listele('gap_analizi_bgys','*','gorev_adi=? AND durum=?',array($this->getGorevAdi(),1));
        if(count($datas)>0)
        {
            return 1;
        }
        return 0;
    }
    public function gorevadi_kontrol_guncelleme_icin()
    {
        $datas=$this->listele('gap_analizi_bgys','*','gorev_adi=? AND durum=? AND id<>?',array($this->getGorevAdi(),1,$this->getGorevId()));
        if(count($datas)>0)
        {
            return 1;
        }
        return 0;
    }
    public function gorev_getir_from_id()
    {
        $datas=$this->listele('gap_analizi_bgys','*','id=?',array($this->getGorevId()));
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;
    }
    public function gorev_getir()
    {
        $datas=$this->listele('gap_analizi_bgys','*','gorev_adi=? AND bitis_tarihi=? AND aciklama=? AND donem_id=? AND durum=? AND bitme_durumu=?'
            ,array($this->getGorevAdi(),$this->getBitisTarihi(),$this->getAciklama(),$_SESSION["kullanici_bilgi"]["donem_id"],1,0));
        if(count($datas)>0)
        {
            return $datas[0]["id"];
        }
        return 0;
    }
   public function gorev_kaydet()
   {

        if($this->aktif_gorev_kontrolu()==0)
        {
            if($this->gorevadi_kontrol()==0)
            {
                $sonuc=$this->ekle('gap_analizi_bgys','gorev_adi,bitis_tarihi,aciklama,donem_id,kayit_id,durum,bitme_durumu','?,?,?,?,?,?,?',array($this->getGorevAdi(),$this->getBitisTarihi(),$this->getAciklama(),$_SESSION["kullanici_bilgi"]["donem_id"],$this->kayit_bilgi_getir(),1,0));
                if($sonuc==1)
                {
                   return  $this->gorev_getir();
                }

            }
            else
            {
                return 'Görev Adı Kayıtlıdır';
            }

        }
        else
        {
            return 'Aktif GAP Görevi Bulunmaktadır';
        }
       return 0;
   }
    public function gorev_guncelle()
    {
            if($this->gorevadi_kontrol_guncelleme_icin()==0)
            {
                $sonuc=$this->guncelle('gap_analizi_bgys','gorev_adi=?,bitis_tarihi=?,aciklama=?,deg_id=?',array($this->getGorevAdi(),$this->getBitisTarihi(),$this->getAciklama(),$this->deg_bilgi_getir(),$this->getGorevId()),'id=?');
            return 1;
            }
            else
            {
                return 'Görev Adı Kayıtlıdır';
            }

    }
    public function gorev_kullanici_bilgileri_dizi()
    {
        $response=array();
        $datas=$this->gorevdeki_kullanicilari_getir();
        if(is_array($datas))
        {
            foreach ($datas as $data)
            {
                $kullanicibilgileri=$this->listele('kullanici','*','id=?',array($data["user_id"]));
                if(count($kullanicibilgileri)>0)
                {
                    $birimbilgileri=$this->listele('birim','*','id=?',array($kullanicibilgileri[0]["birim"]));
                    $response[]=array(
                        'id'=>$kullanicibilgileri[0]["id"],
                        'isim'=>$kullanicibilgileri[0]["isim"],
                        'soyisim'=>$kullanicibilgileri[0]["soyisim"],
                        'mail'=>$kullanicibilgileri[0]["mail"],
                        'birim'=>count($birimbilgileri)>0 ? $birimbilgileri[0]["adi"] :' ',
                    );
                }
            }
        }
        return $response;
    }

    public function gorevdeki_kullanicilari_getir()
    {
        $datas_kullanici=$this->listele('gap_analizi_bgys_kullanici','*','gap_id=? AND durum=?',array($this->getGorevId(),1));
        if(count($datas_kullanici)>0)
        {
            return $datas_kullanici;
        }
        return 0;
    }
    public function gorevdeki_kullanicinin_standart_maddeleri_getir($gap_analizi_bgys_kullanici_id)
    {
        $datas=$this->listele('gap_analizi_bgys_kullanici_standart','*','gap_analizi_bgys_kullanici_id=? AND durum=?',array($gap_analizi_bgys_kullanici_id,1));
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;
    }
    public function gorevdeki_kullanicinin_eka_maddeleri_getir($gap_analizi_bgys_kullanici_id)
    {
        $datas=$this->listele('gap_analizi_bgys_kullanici_eka','*','gap_analizi_bgys_kullanici_id=? AND durum=?',array($gap_analizi_bgys_kullanici_id,1));
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;
    }
    public function gorevdeki_kullanicinin_standart_sorulari_getir($gap_analizi_bgys_kullanici_standart_id)
    {
        $datas=$this->listele('gap_analizi_bgys_kullanici_standart_soru','*','gap_analizi_bgys_kullanici_standart_id=? AND durum=?',array($gap_analizi_bgys_kullanici_standart_id,1));
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0 ;
    }
    public function gorevdeki_kullanicinin_eka_sorulari_getir($gap_analizi_bgys_kullanici_eka_id)
    {
        $datas=$this->listele('gap_analizi_bgys_kullanici_eka_soru','*','gap_analizi_bgys_kullanici_eka_id=? AND durum=?',array($gap_analizi_bgys_kullanici_eka_id,1));
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0 ;
    }
    public function gorev_sil()
    {
         $sonuc=$this->guncelle('gap_analizi_bgys','durum=?',array(0,$this->getGorevId()),'id=?');
         $datas_kullanici=$this->gorevdeki_kullanicilari_getir();
         if(is_array($datas_kullanici))
         {
             foreach ($datas_kullanici as $data_kullanici)
             {
                 $sonuc2=$this->guncelle('gap_analizi_bgys_kullanici','durum=?',array(0,$data_kullanici["id"]),'id=?');
                 $datas_kullanici_standart_maddeler=$this->gorevdeki_kullanicinin_standart_maddeleri_getir($data_kullanici["id"]);
                 if(is_array($datas_kullanici_standart_maddeler))
                 {
                     foreach ($datas_kullanici_standart_maddeler as $datas_kullanici_standart_madde)
                     {
                         $sonuc3=$this->guncelle('gap_analizi_bgys_kullanici_standart','durum=?',array(0,$datas_kullanici_standart_madde["id"]),'id=?');
                         $datas_kullanici_standart_sorular=$this->gorevdeki_kullanicinin_standart_sorulari_getir($datas_kullanici_standart_madde["id"]);
                         if(is_array($datas_kullanici_standart_sorular))
                         {
                             foreach ($datas_kullanici_standart_sorular as $datas_kullanici_standart_soru)
                             {
                                 $sonuc4=$this->guncelle('gap_analizi_bgys_kullanici_standart_soru','durum=?',array(0,$datas_kullanici_standart_soru["id"]),'id=?');
                             }

                         }
                     }
                 }
                 $datas_kullanici_eka_maddeler=$this->gorevdeki_kullanicinin_eka_maddeleri_getir($data_kullanici["id"]);
                 if(is_array($datas_kullanici_eka_maddeler))
                 {
                     foreach($datas_kullanici_eka_maddeler as $datas_kullanici_eka_madde)
                     {
                         $sonuc5=$this->guncelle('gap_analizi_bgys_kullanici_eka','durum=?',array(0,$datas_kullanici_eka_madde["id"]),'id=?');
                         $datas_kullanici_eka_sorular=$this->gorevdeki_kullanicinin_eka_sorulari_getir($datas_kullanici_eka_madde["id"]);
                         if(is_array($datas_kullanici_eka_sorular))
                         {
                             foreach($datas_kullanici_eka_sorular as $datas_kullanici_eka_soru)
                             {
                                 $sonuc6=$this->guncelle('gap_analizi_bgys_kullanici_eka_soru','durum=?',array(0,$datas_kullanici_eka_soru["id"]),'id=?');
                             }
                         }
                     }
                 }
             }
         }
         return 1;
    }
    public function kunye_getir()
    {
        $html='';
       $datas=$this->gorev_getir_from_id();
       if(is_array($datas))
       {
           $html='<table class="table table-bordered">';
           $html.='<tr><th>Görev Adı</th><th>Bitiş Tarihi</th><th>Bitirilme Durumu</th></tr>';
           $html.='<tr><td>'.$datas[0]["gorev_adi"].'</td><td>'.$this->goruntuleme_tarihe_cevir($datas[0]["bitis_tarihi"]).'</td><td>';
           $html.= $datas[0]["bitme_durumu"]==0 ? 'Devam Ediyor' :'Sonlandırılmış';
           $html.= '</td></tr>';
           $html.='</table>';
       }
return $html;
    }
   public function gorev_kullanici_kontrol($user_id)
   {
        $datas=$this->listele('gap_analizi_bgys_kullanici','*','gap_id=? AND user_id=? AND durum=?',array($this->getGorevId(),$user_id,1));
        if(count($datas)>0)
        {
            return $datas[0]["id"];
        }
       return 0;
   }
    public function gorev_kullanici_kaydet($user_id)
    {
       $kullanici_bilgi= $this->listele('kullanici','*','id=?',array($user_id));
       if(count($kullanici_bilgi)>0)
       {
           $kullanici_adi=$kullanici_bilgi[0]["isim"].' '.$kullanici_bilgi[0]["soyisim"];
           if($this->gorev_kullanici_kontrol($user_id)==0)
           {
               $sonuc= $this->ekle('gap_analizi_bgys_kullanici','gap_id,user_id,durum,kayit_id','?,?,?,?',array($this->getGorevId(),$user_id,1,$this->kayit_bilgi_getir()));
               if($sonuc==1)
               {
                   return $kullanici_adi.' isimli Kullanıcı göreve kaydedildi';
               }
           }
           else
           {
               return $kullanici_adi.' isimli Kullanıcı zaten kayıtlıdır';
           }
       }
       return 0;

    }
    public function kullanicilari_goreve_ekle()
    {
       $sonuclar='';
        if(is_array($this->getKullanicilar()))
        {
            foreach ($this->getKullanicilar() as $user_id)
            {
                $sonuc=$this->gorev_kullanici_kaydet($user_id);
                if($sonuc!=0)
                {
                    $sonuclar.='<p>'.$sonuc.'</p>';
                }
            }
        }
        else
        {
            $sonuclar.='<p>En az bir kullanıcı seçiniz</p>';
        }
        return $sonuclar;
    }

    public function kullanici_gorevden_cikar()
    {
         $this->guncelle('gap_analizi_bgys_kullanici','durum=?,deg_id=?',array(0,$this->deg_bilgi_getir(),$this->getGapGorevKulId()),'id=?');

        $datas_kullanici_standart_maddeler=$this->gorevdeki_kullanicinin_standart_maddeleri_getir($this->getGapGorevKulId());
        if(is_array($datas_kullanici_standart_maddeler))
        {
            foreach ($datas_kullanici_standart_maddeler as $datas_kullanici_standart_madde)
            {
                $sonuc3=$this->guncelle('gap_analizi_bgys_kullanici_standart','durum=?',array(0,$datas_kullanici_standart_madde["id"]),'id=?');
                $datas_kullanici_standart_sorular=$this->gorevdeki_kullanicinin_standart_sorulari_getir($datas_kullanici_standart_madde["id"]);
                if(is_array($datas_kullanici_standart_sorular))
                {
                    foreach ($datas_kullanici_standart_sorular as $datas_kullanici_standart_soru)
                    {
                        $sonuc4=$this->guncelle('gap_analizi_bgys_kullanici_standart_soru','durum=?',array(0,$datas_kullanici_standart_soru["id"]),'id=?');
                    }

                }
            }
        }
        $datas_kullanici_eka_maddeler=$this->gorevdeki_kullanicinin_eka_maddeleri_getir($this->getGapGorevKulId());
        if(is_array($datas_kullanici_eka_maddeler))
        {
            foreach($datas_kullanici_eka_maddeler as $datas_kullanici_eka_madde)
            {
                $sonuc5=$this->guncelle('gap_analizi_bgys_kullanici_eka','durum=?',array(0,$datas_kullanici_eka_madde["id"]),'id=?');
                $datas_kullanici_eka_sorular=$this->gorevdeki_kullanicinin_eka_sorulari_getir($datas_kullanici_eka_madde["id"]);
                if(is_array($datas_kullanici_eka_sorular))
                {
                    foreach($datas_kullanici_eka_sorular as $datas_kullanici_eka_soru)
                    {
                        $sonuc6=$this->guncelle('gap_analizi_bgys_kullanici_eka_soru','durum=?',array(0,$datas_kullanici_eka_soru["id"]),'id=?');
                    }
                }
            }
        }
         return 1;
    }
    public function kullanici_gorev_bilgileri()
    {
       $sorgu= $this->prepare('SELECT gap_analizi_bgys_kullanici.*,kullanici.isim,kullanici.soyisim,kullanici.mail,gap_analizi_bgys.gorev_adi,gap_analizi_bgys.bitis_tarihi FROM `gap_analizi_bgys_kullanici` 
LEFT JOIN kullanici ON kullanici.id=gap_analizi_bgys_kullanici.user_id
LEFT JOIN gap_analizi_bgys ON gap_analizi_bgys.id=gap_analizi_bgys_kullanici.gap_id
WHERE gap_analizi_bgys_kullanici.id=?');
        $sorgu->execute(array($this->getGapGorevKulId()));
        $datas= $sorgu->fetchAll(PDO::FETCH_ASSOC);
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;
    }
    public function gorev_kullanici_kunye_getir()
    {
        $html='';
        $datas=$this->kullanici_gorev_bilgileri();
        if(is_array($datas))
        {
            $html='<table class="table table-bordered">';

            $html.='<tr><th>Görev Adı</th><th>Görev Bitiş Tarihi</th><th>İsim</th><th>Soyisim</th><th>Mail</th></tr>';
            $html.='<tr><td>'.$datas[0]["gorev_adi"].'</td><td>'.$this->goruntuleme_tarihe_cevir($datas[0]["bitis_tarihi"]).'</td><td>'.$datas[0]["isim"].'</td><td>'.$this->goruntuleme_tarihe_cevir($datas[0]["soyisim"]).'</td><td>';
            $html.= $datas[0]["mail"];
            $html.= '</td></tr>';
            $html.='</table>';
        }
        return $html;
    }

    public function madde_ekle($madde_id)
    {
        $gap_analizi_bgys_kullanici_madde_id=0;
        $sorular=$this->listele('gap_madde_sorulari','*','madde_id=? AND durum=?',array($madde_id,1));

        $data= $this->listele('gap_analizi_bgys_kullanici_madde','*','gap_analizi_bgys_kullanici_id=? AND madde_id=?',array($this->getGapGorevKulId(),$madde_id));
        if(count($data)>0)
        {
            if($data[0]["durum"]==0)
            {
                $this->guncelle('gap_analizi_bgys_kullanici_madde','durum=?',array(1,$this->getGapGorevKulId(),$madde_id),'gap_analizi_bgys_kullanici_id=? AND madde_id=?');
                $gap_analizi_bgys_kullanici_madde_id=$data[0]["id"];
                if(count($sorular)>0 && $gap_analizi_bgys_kullanici_madde_id>0)
                {
                    foreach ($sorular as $soru)
                    {
                        $soru_id=$soru["id"];
                        $this->guncelle('gap_analizi_bgys_kullanici_madde_soru','soru_id=?,durum=?,cevap_id=?,bulgu=?,aciklama=?',array($soru_id,1,null,null,null,$gap_analizi_bgys_kullanici_madde_id),'gap_analizi_bgys_kullanici_madde_id=?');
                    }
                }
            }
        }
        else
        {
            $this->ekle('gap_analizi_bgys_kullanici_madde','gap_analizi_bgys_kullanici_id,madde_id,durum','?,?,?',array($this->getGapGorevKulId(),$madde_id,1));
            $gap_analizi_bgys_kullanici_madde_bilgi= $this->listele('gap_analizi_bgys_kullanici_madde','*','gap_analizi_bgys_kullanici_id=? AND madde_id=? AND durum=?',array($this->getGapGorevKulId(),$madde_id,1));
            if(count($gap_analizi_bgys_kullanici_madde_bilgi)>0)
            {
                $gap_analizi_bgys_kullanici_madde_id=$gap_analizi_bgys_kullanici_madde_bilgi[0]["id"];
                if(count($sorular)>0 && $gap_analizi_bgys_kullanici_madde_id>0)
                {
                    foreach ($sorular as $soru)
                    {
                        $soru_id=$soru["id"];
                        $this->ekle('gap_analizi_bgys_kullanici_madde_soru','gap_analizi_bgys_kullanici_madde_id,soru_id,durum','?,?,?',array($gap_analizi_bgys_kullanici_madde_id,$soru_id,1));
                    }
                }
            }
        }


    }
    public function madde_cikar($id)
    {
        $data= $this->listele('gap_analizi_bgys_kullanici_madde','*','id=?',array($id));
        if(count($data)>0)
        {
            if($data[0]["durum"]==1)
            {
                $this->guncelle('gap_analizi_bgys_kullanici_madde','durum=?',array(0,$id),'id=?');
                $this->guncelle('gap_analizi_bgys_kullanici_madde_soru','durum=?,cevap_id=?,bulgu=?,aciklama=?',array(0,null,null,null,$id),'gap_analizi_bgys_kullanici_madde_id=?');
            }
        }
        return 1;
    }
    public function kullanici_maddeleri_getir()
    {
       $response=array();
       $maddeler= $this->listele('gap_analizi_bgys_kullanici_madde','*','gap_analizi_bgys_kullanici_id=? AND durum=?',array($this->getGapGorevKulId(),1));
       if(count($maddeler)>0)
       {
           foreach ($maddeler as $madde)
           {
               $response[]=$madde["madde_id"];
           }
       }
       return $response;
    }
    public function kullanici_maddeleri()
    {
        $response=array();
        $datas=$this->kullanici_maddeleri_getir();
        if(count($datas)>0)
        {
            foreach ($datas as $data)
            {
                $madde_bilgi=$this->listele('gap_maddeler','*','id=?',array($data));
                if(count($madde_bilgi)>0)
                {
                    $response[]=$madde_bilgi[0]["madde"];
                }
            }
        }

        return $response;
    }
    public function gorev_kullanici_madde_id_getir()
    {
        $response=array();
        $kullanici_bilgileri=$this->listele('gap_analizi_bgys_kullanici','*','gap_id=? AND durum=?',array($this->getGorevId(),1));
        if(count($kullanici_bilgileri)>0)
        {
            foreach ($kullanici_bilgileri as $kullanici_bilgi)
            {
                $response[]=$kullanici_bilgi["id"];
            }
        }
        return $response;
    }
    public function goreve_eklenmis_maddeleri_getir()
    {
        $response=array();
        $kullanicilar=$this->gorev_kullanici_madde_id_getir();
        if(count($kullanicilar)>0)
        {
            $eklimaddeler= $this->listele('gap_analizi_bgys_kullanici_madde','*','durum=? AND gap_analizi_bgys_kullanici_id IN('.implode(',',$kullanicilar).')',array(1));
        }
        else
        {
            $eklimaddeler=$this->listele('gap_analizi_bgys_kullanici_madde','*','durum=? ',array(1));
        }

        if(count($eklimaddeler)>0)
        {
            foreach ($eklimaddeler as $madde)
            {
                $response[]=$madde["madde_id"];
            }
        }
        return $response;
    }
    public function eklenebilecek_tum_maddeler()
    {
        $response=array();
        $ekli_maddeler=$this->goreve_eklenmis_maddeleri_getir();
        if(count($ekli_maddeler)>0)
        {
            $madde_bilgileri=$this->listele('gap_maddeler','*','durum=? AND id NOT IN('.implode(',',$ekli_maddeler).')',array(1));

        }
        else
        {
            $madde_bilgileri=$this->listele('gap_maddeler','*','durum=?',array(1));

        }
        if(count($madde_bilgileri)>0)
        {
            foreach ($madde_bilgileri as $madde_bilgi)
            {
                $response[]=$madde_bilgi["id"];
            }

        }
        return $response;

    }
    public function eklenebilecek_standart_tum_maddeler()
    {
        $response=array();
        $eklenebilecek_maddeler=$this->eklenebilecek_tum_maddeler();
        if(count($eklenebilecek_maddeler)>0)
        {
            $madde_bilgileri=$this->listele('gap_maddeler','*','durum=? AND turu=?',array(1,'standart'));
            if(count($madde_bilgileri)>0)
            {
                foreach ($madde_bilgileri as $madde_bilgi)
                {
                    if(in_array($madde_bilgi["id"],$eklenebilecek_maddeler))
                    {
                        $response[]=$madde_bilgi["id"];
                    }
                }
            }
        }
        return $response;

    }
    public function eklenebilecek_eka_tum_maddeler()
    {
        $response=array();
        $eklenebilecek_maddeler=$this->eklenebilecek_tum_maddeler();
        if(count($eklenebilecek_maddeler)>0)
        {
            $madde_bilgileri=$this->listele('gap_maddeler','*','durum=? AND turu=?',array(1,'eka'));
            if(count($madde_bilgileri)>0)
            {
                foreach ($madde_bilgileri as $madde_bilgi)
                {
                    if(in_array($madde_bilgi["id"],$eklenebilecek_maddeler))
                    {
                        $response[]=$madde_bilgi["id"];
                    }
                }
            }
        }
        return $response;

    }

    public function maddeleri_ekle($maddeler)
    {
        if(count($maddeler)>0)
        {
            foreach ($maddeler as $madde)
            {
                $this->madde_ekle($madde);
            }
        }
        return 1;
    }
    public function tum_maddeleri_yukle()
    {
        $maddeler=$this->eklenebilecek_tum_maddeler();
        return $this->maddeleri_ekle($maddeler);
    }
    public function standart_maddeleri_yukle()
    {
        $maddeler=$this->eklenebilecek_standart_tum_maddeler();
        return $this->maddeleri_ekle($maddeler);
    }
    public function eka_maddeleri_yukle()
    {
        $maddeler=$this->eklenebilecek_eka_tum_maddeler();
        return $this->maddeleri_ekle($maddeler);
    }

    public function madde_soru_goruntule($gorev_kul_madde_id)
    {
$sorgu=$this->prepare('SELECT gap_analizi_bgys_kullanici_madde_soru.*,gap_madde_sorulari.soru,gap_maddeler.madde,gap_maddeler.kontrol_ismi FROM `gap_analizi_bgys_kullanici_madde_soru` 
LEFT JOIN gap_madde_sorulari ON gap_madde_sorulari.id=gap_analizi_bgys_kullanici_madde_soru.soru_id
LEFT JOIN gap_maddeler ON gap_maddeler.id=gap_madde_sorulari.madde_id
WHERE gap_analizi_bgys_kullanici_madde_soru.gap_analizi_bgys_kullanici_madde_id=?');
        $sorgu->execute(array($gorev_kul_madde_id));
        $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        if(count($datas)>0)
        {
            return $datas;
        }

        return 0;
    }
    public function soru_goruntule($gorev_kul_madde_soru_id)
    {
        $sorgu=$this->prepare('SELECT gap_analizi_bgys_kullanici_madde_soru.*,gap_madde_sorulari.soru,gap_maddeler.madde,gap_maddeler.kontrol_ismi FROM `gap_analizi_bgys_kullanici_madde_soru` 
LEFT JOIN gap_madde_sorulari ON gap_madde_sorulari.id=gap_analizi_bgys_kullanici_madde_soru.soru_id
LEFT JOIN gap_maddeler ON gap_maddeler.id=gap_madde_sorulari.madde_id
WHERE gap_analizi_bgys_kullanici_madde_soru.id=?');
        $sorgu->execute(array($gorev_kul_madde_soru_id));
        $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        if(count($datas)>0)
        {
            return $datas;
        }

        return 0;
    }
    public function soru_pasif_yap($id)
    {
      return  $this->guncelle('gap_analizi_bgys_kullanici_madde_soru','durum=?',array(0,$id),'id=?');
    }
    public function soru_aktif_yap($id)
    {
        return  $this->guncelle('gap_analizi_bgys_kullanici_madde_soru','durum=?',array(1,$id),'id=?');
    }


    public function aktif_kullanici_gap_gorevleri()
    {
     $sorgu= $this->prepare('SELECT gap_analizi_bgys_kullanici.gap_id,gap_analizi_bgys.gorev_adi,gap_analizi_bgys.bitis_tarihi FROM `gap_analizi_bgys_kullanici` 
LEFT JOIN gap_analizi_bgys ON gap_analizi_bgys.id=gap_analizi_bgys_kullanici.gap_id
WHERE gap_analizi_bgys_kullanici.user_id=? AND gap_analizi_bgys.donem_id=? AND gap_analizi_bgys_kullanici.durum=?');
        $sorgu->execute(array( $_SESSION["kullanici_bilgi"]["kul_id"], $_SESSION["kullanici_bilgi"]["donem_id"],1));
        $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
        if(count($datas)>0)
        {
            return $datas;
        }
        return 0;
    }

    /**
     * @return mixed
     */
    public function getGorevAdi()
    {
        return $this->gorev_adi;
    }

    /**
     * @param mixed $gorev_adi
     */
    public function setGorevAdi($gorev_adi): void
    {
        $this->gorev_adi =guvenlik(Transliterator::create('tr-title')->transliterate($gorev_adi));
    }

    /**
     * @return mixed
     */
    public function getBitisTarihi()
    {
        return $this->bitis_tarihi;
    }

    /**
     * @param mixed $bitis_tarihi
     */
    public function goruntuleme_tarihe_cevir($tarih)
    {
        $date=date_create($tarih);
        if(!empty($date))
        {
            return date_format($date,"d-m-Y");
        }
        else
        {
            return $tarih;
        }
    }
    public function setBitisTarihi($bitis_tarihi): void
    {
        $date=date_create($bitis_tarihi);
        if(!empty($date))
        {
            $this->bitis_tarihi = date_format($date,"Y-m-d");
        }
        else
        {
            $this->bitis_tarihi = null;
        }

    }

    /**
     * @return mixed
     */
    public function getAciklama()
    {
        return $this->aciklama;
    }

    /**
     * @param mixed $aciklama
     */
    public function setAciklama($aciklama): void
    {
        $this->aciklama = guvenlik(Transliterator::create('tr-title')->transliterate($aciklama));
    }

    /**
     * @return mixed
     */
    public function getKullanicilar()
    {
        return $this->kullanicilar;
    }

    /**
     * @param mixed $kullanicilar
     */
    public function setKullanicilar($kullanicilar): void
    {
        if(is_array($kullanicilar) && count($kullanicilar)>0)
        {
            $this->kullanicilar = $kullanicilar;
        }
        else
        {
            $this->kullanicilar=null;
        }

    }

    /**
     * @return mixed
     */
    public function getGorevId()
    {
        return $this->gorev_id;
    }

    /**
     * @param mixed $gorev_id
     */
    public function setGorevId($gorev_id): void
    {
        if(is_numeric($gorev_id))
        {
            $this->gorev_id = $gorev_id;
        }
        else
        {
            $this->gorev_id=null;
        }

    }

    /**
     * @return mixed
     */
    public function getGapGorevKulId()
    {
        return $this->gap_gorev_kul_id;
    }

    /**
     * @param mixed $gap_gorev_kul_id
     */
    public function setGapGorevKulId($gap_gorev_kul_id): void
    {
        if(is_numeric($gap_gorev_kul_id))
        {
            $this->gap_gorev_kul_id = $gap_gorev_kul_id;
        }
        else
        {
            $this->gap_gorev_kul_id=null;
        }

    }

}
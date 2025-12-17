<?php
session_start();
require_once 'genel.php';
if(isset($_GET["islem"]))
{
    switch($_GET["islem"])
    {

        case "kullanici":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("kullanici","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    $kullanici_giris_kontrol=$db->listele("giris","*","kul_id=?",array($id));
                    $rslt2=$db->guncelle("giris","durum=?",array(0,$kullanici_giris_kontrol[0]["id"]),"id=?");
                    if($rslt2==1)
                    {
                        echo "Başarılı bir şekilde kullanıcı silindi";
                    }

                }

            }
            break;

        case "rol":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("roller","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde rol silindi";
                }

            }
            break;
        case "anagrup":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("varlik_ana_grup","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
         break;

        case "altgrup":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("varlik_grubu","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
            break;

        case "tedbir":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("tedbirler","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
            break;

        case "tedbir_baslik":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("tedbir_baslik","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
            break;

        case "denetim_soru":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("denetim_soru","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
            break;

        case "denetim":
            if(isset($_POST["id"]))
            {
                $id=coz($_POST["id"]);
                $rslt=$db->guncelle("denetim_bilgi","durum=?",array(0,$id),"id=?");
                if($rslt==1)
                {
                    echo "Başarılı bir şekilde silindi";
                }

            }
            break;
        case "denetim_tedbir_cikar":
            $id=coz($_POST["id"]);
            $rslt=$db->guncelle("denetim_bilgi_tedbir","durum=?",array(0,$id),"denetim_id=?");
            if($rslt==1)
            {
                echo "Başarılı bir şekilde tedbirler çıkarıldı";
            }

            break;
            case "varlik_envanter_toplu_ddo":
               
                $sorgu=$db->prepare('TRUNCATE TABLE varlik');
                $sorgu->execute();
                echo 'Başarılı bir şekilde silindi';
                break;
    




    }
}
?>

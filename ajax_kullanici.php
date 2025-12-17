<?php

use Tramasec\Util\EvalMath\EvalMath;

session_start();
error_reporting(1);
    require_once 'genel.php';
    switch($_GET["islem"])
    {
        case 'kullanici_giris':

            if(empty($_POST["email"]) || empty($_POST["pass"]))
            {
                echo "0-Tüm alanları doldurunuz";
            }
            else
            {  $maill=guvenlik($_POST["email"]);
                $kullanici_bilgi_liste=$db->listele("kullanici","*","mail=?",array($maill));
                if(count($kullanici_bilgi_liste)>0)
                {
                    $kul_id=$kullanici_bilgi_liste[0]["id"];
                    $giris_bilgi_liste=$db->listele("giris","*","pass=? AND kul_id=?",array(md5($_POST["pass"]),$kul_id));
                    if(count($giris_bilgi_liste)>0)
                    {
                        $birim_bilgi_liste=$db->listele("birim","*","id=?",array($kullanici_bilgi_liste[0]["birim"]));
                        $donem_bilgi=$db->listele("donem_bilgi","*","durum=?",array(1));
                        $donem_id=$donem_bilgi[0]["id"];
                        $_SESSION["kullanici_bilgi"]=array("kul_id"=>$kullanici_bilgi_liste[0]["id"],"kul_ismi"=>$kullanici_bilgi_liste[0]["isim"],"kul_soyismi"=>$kullanici_bilgi_liste[0]["soyisim"],"kul_mail"=>$kullanici_bilgi_liste[0]["mail"],"kul_photo"=>$kullanici_bilgi_liste[0]["photo"],
                            "kul_birim"=>$birim_bilgi_liste[0]["adi"],"kul_birim_id"=>$birim_bilgi_liste[0]["id"],"donem_id"=>$donem_id);
                        echo "Başarılı";
                    }
                    else
                    {
                        echo "0-Mail Adresi veya şifre hatalıdır";
                    }

                }
                else
                {
                    echo "1-Mail Adresi veya şifre hatalıdır";
                }
            }
            break;
        case 'uygulanabilirlik_bildirgesi':

            if(empty($_POST["ana_madde"]) || empty($_POST["birim"]))
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                ?>
                <form method="POST" action="kullanici_uygulama_bildirgesi.php?islem=1">
                    <table class="table table-bordered table-responsive">
                        <thead>
                        <tr>
                            <th>Madde</th>
                            <th>Kontrol İsmi</th>
                            <th>Kontrol Açıklaması</th>
                            <th>SEÇİLME/SEÇİLMEME NEDEN</th>
                            <th>DOKÜMAN</th>
                            <th>Uygulanabilirlik</th>
                            <th>Açıklama</th>

                        </tr>
                        </thead>
                        <tbody>

                        <?php
                        $ic_tetkik_standart_ana_madde=$db->listele("ic_tetkik_standart_ana_madde","*","id=?",array($_POST["ana_madde"]));

                        $ic_tetkik_standart_alt_madde=$db->listele("ic_tetkik_standart_alt_madde","*","ana_madde_id=?",array($_POST["ana_madde"]));
                        if(count($ic_tetkik_standart_alt_madde)>0)
                        {
                            ?>
                            <tr>
                                <td><?php echo $ic_tetkik_standart_ana_madde[0]["madde"];?></td>
                                <td colspan="6"><?php echo $ic_tetkik_standart_ana_madde[0]["kontrol_ismi"];?></td>

                            </tr>
                            <?php
                            foreach($ic_tetkik_standart_alt_madde as $itsam)
                            {

                                $ic_tetkik_standart_alt_madde_son=$db->listele("ic_tetkik_standart_alt_madde_son","*","alt_madde_id=?",array($itsam["id"]));
                                if(count($ic_tetkik_standart_alt_madde_son)==0)
                                {
                                    $kayitli_dizi=$db->listele("uygulanabilirlik_bildirge_standart","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($itsam["id"],2,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                                    if(count($kayitli_dizi)>0)
                                    {
                                        $kontrol_aciklamasi=$kayitli_dizi[0]["kontrol_aciklama"];
                                        $secilme_nedeni=$kayitli_dizi[0]["secilme_nedeni"];
                                        $dokuman=$kayitli_dizi[0]["dokuman"];
                                        $uygulanabilirlik=$kayitli_dizi[0]["uygulanabilirlik"];
                                        $aciklama=$kayitli_dizi[0]["aciklama"];
                                    }
                                    else
                                    {
                                        $kontrol_aciklamasi="";
                                        $secilme_nedeni="";
                                        $dokuman="";
                                        $uygulanabilirlik="";
                                        $aciklama="";
                                    }

                                    ?><tr>
                                    <td><?php echo $itsam["madde"];?></td>
                                    <td><?php echo $itsam["kontrol_ismi"];?></td>
                                    <input type="hidden" name="madde_id[]" value="<?php echo 'alt-'.$itsam["id"];?>">
                                    <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">
                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Kontrol Maddesi Giriniz</label>
                                                <textarea class="form-control" rows="5" id="<?php echo 'k'.$itsam["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Seçilme/Seçilmeme Nedeni</label>
                                                <textarea class="form-control" id="<?php echo 's'.$itsam["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    <td>   <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Doküman Giriniz</label>
                                                <input type="text" class="form-control" id="<?php echo 'd'.$itsam["id"];?>" name="dokuman[]" value="<?php echo $dokuman;?>">
                                            </div>
                                        </div>
                                    </td>
                                    <td>   <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Uygulanabilirlik Durumu</label>
                                                <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$itsam["id"];?>">
                                                    <?php
                                                    if($uygulanabilirlik==1)
                                                    {
                                                        echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                    }
                                                    else if($uygulanabilirlik==0)
                                                    {
                                                        echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                    }
                                                    else
                                                    {
                                                        echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                    }
                                                    ?>

                                                </select>

                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Açıklama</label>
                                                <textarea class="form-control" id="<?php echo 'a'.$itsam["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    </tr>
                                    <?php

                                }
                                else
                                {
                                    ?><tr>
                                    <td><?php echo $itsam["madde"];?></td>
                                    <td colspan="6"><?php echo $itsam["kontrol_ismi"];?></td>
                                    </tr>
                                    <?php
                                    foreach($ic_tetkik_standart_alt_madde_son as $itsams)
                                    {
                                        $kayitli_dizi=$db->listele("uygulanabilirlik_bildirge_standart","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($itsams["id"],3,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                                        if(count($kayitli_dizi)>0)
                                        {
                                            $kontrol_aciklamasi=$kayitli_dizi[0]["kontrol_aciklama"];
                                            $secilme_nedeni=$kayitli_dizi[0]["secilme_nedeni"];
                                            $dokuman=$kayitli_dizi[0]["dokuman"];
                                            $uygulanabilirlik=$kayitli_dizi[0]["uygulanabilirlik"];
                                            $aciklama=$kayitli_dizi[0]["aciklama"];
                                        }
                                        else
                                        {
                                            $kontrol_aciklamasi="";
                                            $secilme_nedeni="";
                                            $dokuman="";
                                            $uygulanabilirlik="";
                                            $aciklama="";
                                        }
                                        ?><tr>


                                        <input type="hidden" name="madde_id[]" value="<?php echo 'altson-'.$itsams["id"];?>">
                                        <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">
                                        <td><?php echo $itsams["madde"];?></td>
                                        <td><?php echo $itsams["kontrol_ismi"];?></td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Kontrol Maddesi Giriniz</label>
                                                    <textarea class="form-control" rows="5" id="<?php echo 'k'.$itsams["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi;?></textarea>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Seçilme/Seçilmeme Nedeni</label>
                                                    <textarea class="form-control" id="<?php echo 's'.$itsams["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni;?></textarea>
                                                </div>
                                            </div>

                                        </td>
                                        <td>   <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Doküman Giriniz</label>
                                                    <input type="text" class="form-control" id="<?php echo 'd'.$itsams["id"];?>"rows="5" name="dokuman[]" value="<?php echo $dokuman;?>">
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Uygulanabilirlik Durumu</label>
                                                    <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$itsams["id"];?>">
                                                        <?php
                                                        if($uygulanabilirlik==1)
                                                        {
                                                            echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                        }
                                                        else if($uygulanabilirlik==0)
                                                        {
                                                            echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                        }
                                                        else
                                                        {
                                                            echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Açıklama</label>
                                                    <textarea class="form-control" id="<?php echo 'a'.$itsams["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama;?></textarea>
                                                </div>
                                            </div>
                                        </td>

                                        </tr>
                                        <?php
                                    }
                                }
                            }


                                            ?>



                           <?php echo '<tr><td colspan="7"><div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
            <input type="submit" name="kaydet" value="Kaydet" class="btn btn-primary btn-block" style="font-size: large">
        </div></td></tr>';

                        }
                        else
                        {
                            $kayitli_dizi=$db->listele("uygulanabilirlik_bildirge_standart","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($ic_tetkik_standart_ana_madde[0]["id"],1,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                            if(count($kayitli_dizi)>0)
                            {
                                $kontrol_aciklamasi=$kayitli_dizi[0]["kontrol_aciklama"];
                                $secilme_nedeni=$kayitli_dizi[0]["secilme_nedeni"];
                                $dokuman=$kayitli_dizi[0]["dokuman"];
                                $uygulanabilirlik=$kayitli_dizi[0]["uygulanabilirlik"];
                                $aciklama=$kayitli_dizi[0]["aciklama"];
                            }
                            else
                            {
                                $kontrol_aciklamasi="";
                                $secilme_nedeni="";
                                $dokuman="";
                                $uygulanabilirlik="";
                                $aciklama="";
                            }
                            ?>
                            <tr>

                                <td><?php echo $ic_tetkik_standart_ana_madde[0]["madde"];?></td>
                                <td><?php echo $ic_tetkik_standart_ana_madde[0]["kontrol_ismi"];?></td>
                                <input type="hidden" name="madde_id[]" value="<?php echo 'ana-'.$ic_tetkik_standart_ana_madde[0]["id"];?>">
                                <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kontrol Maddesi Giriniz</label>
                                            <textarea class="form-control" rows="5" id="<?php echo 'k'.$ic_tetkik_standart_ana_madde[0]["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi;?></textarea>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Seçilme/Seçilmeme Nedeni</label>
                                            <textarea class="form-control" id="<?php echo 's'.$ic_tetkik_standart_ana_madde[0]["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni;?></textarea>
                                        </div>
                                    </div>

                                </td>
                                <td>   <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Doküman Giriniz</label>
                                            <input type="text" class="form-control" id="<?php echo 'd'.$ic_tetkik_standart_ana_madde[0]["id"];?>"rows="5" name="dokuman[]" value="<?php echo $dokuman;?>">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Uygulanabilirlik Durumu</label>
                                            <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$ic_tetkik_standart_ana_madde[0]["id"];?>">
                                                <?php
                                                if($uygulanabilirlik==1)
                                                {
                                                    echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                }
                                                else if($uygulanabilirlik==0)
                                                {
                                                    echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                }
                                                else
                                                {
                                                    echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Açıklama</label>
                                            <textarea class="form-control" id="<?php echo 'a'.$ic_tetkik_standart_ana_madde[0]["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama;?></textarea>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            <?php
                        }

                        ?>

                        </tbody>

                    </table>

                </form>
<?php
            }
            break;
        case 'uygulanabilirlik_bildirgesi2':

            if(empty($_POST["ana_madde"]) )
            {
                echo "Tüm alanları doldurunuz";
            }
            else
            {
                ?>
                <form method="POST" action="kullanici_uygulama_bildirgesi2.php?islem=1">
                    <table class="table table-bordered table-responsive">
                        <thead>
                        <tr>
                            <th>Madde</th>
                            <th>Kontrol İsmi</th>
                            <th>Kontrol Açıklaması</th>
                            <th>SEÇİLME/SEÇİLMEME NEDEN</th>
                            <th>DOKÜMAN</th>
                            <th>Uygulanabilirlik</th>
                            <th>Açıklama</th>

                        </tr>
                        </thead>
                        <tbody>

                        <?php
                        $ic_tetkik_standart_eka_ana_madde=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=?",array($_POST["ana_madde"]));

                        $ic_tetkik_standart_eka_orta_madde=$db->listele("ic_tetkik_standart_eka_orta_madde","*","ana_madde_id=?",array($_POST["ana_madde"]));

                        if(count($ic_tetkik_standart_eka_orta_madde)>0)
                        {
                            ?>
                            <tr>
                                <td><?php echo $ic_tetkik_standart_eka_ana_madde[0]["madde"];?></td>
                                <td colspan="6"><?php echo $ic_tetkik_standart_eka_ana_madde[0]["kontrol_ismi"];?></td>

                            </tr>
                            <?php
                            foreach($ic_tetkik_standart_eka_orta_madde as $itsam)
                            {

                                $ic_tetkik_standart_eka_alt_madde=$db->listele("ic_tetkik_standart_eka_alt_madde","*","orta_madde_id=?",array($itsam["id"]));


                                if(count($ic_tetkik_standart_eka_alt_madde)==0)
                                {
                                    $kayitli_dizi2=$db->listele("uygulanabilirlik_bildirge_eka","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($itsam["id"],2,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                                    $kontrol_aciklamasi2="";
                                    $secilme_nedeni2="";
                                    $dokuman2="";
                                    $uygulanabilirlik2="";
                                    $aciklama2="";
                                    if(count($kayitli_dizi2)>0)
                                    {
                                        $kontrol_aciklamasi2=$kayitli_dizi2[0]["kontrol_aciklama"];
                                        $secilme_nedeni2=$kayitli_dizi2[0]["secilme_nedeni"];
                                        $dokuman2=$kayitli_dizi2[0]["dokuman"];
                                        $uygulanabilirlik2=$kayitli_dizi2[0]["uygulanabilirlik"];
                                        $aciklama2=$kayitli_dizi2[0]["aciklama"];
                                    }


                                    ?><tr>
                                    <td><?php echo $itsam["madde"];?></td>
                                    <td><?php echo $itsam["kontrol_ismi"];?></td>
                                    <input type="hidden" name="madde_id[]" value="<?php echo 'alt-'.$itsam["id"];?>">
                                    <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">

                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Kontrol Maddesi Giriniz</label>
                                                <textarea class="form-control" rows="5" id="<?php echo 'k'.$itsam["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi2;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Seçilme/Seçilmeme Nedeni</label>
                                                <textarea class="form-control" id="<?php echo 's'.$itsam["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni2;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    <td>   <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Doküman Giriniz</label>
                                                <input type="text" class="form-control" id="<?php echo 'd'.$itsam["id"];?>" name="dokuman[]" value="<?php echo $dokuman2;?>">
                                            </div>
                                        </div>
                                    </td>
                                    <td>   <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Uygulanabilirlik Durumu</label>
                                                <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$itsam["id"];?>">
                                                    <?php
                                                    if($uygulanabilirlik2==1)
                                                    {
                                                        echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                    }
                                                    else if($uygulanabilirlik2==0)
                                                    {
                                                        echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                    }
                                                    else
                                                    {
                                                        echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                    }
                                                    ?>

                                                </select>

                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Açıklama</label>
                                                <textarea class="form-control" id="<?php echo 'a'.$itsam["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama2;?></textarea>
                                            </div>
                                        </div>
                                    </td>
                                    </tr>
                                    <?php

                                }
                                else
                                {
                                    ?><tr>
                                    <td><?php echo $itsam["madde"];?></td>
                                    <td><?php echo $itsam["kontrol_ismi"];?></td>

                                    <td colspan="4"><?php echo $itsam["amac"];?></td>
                                    </tr>
                                    <?php
                                    foreach($ic_tetkik_standart_eka_alt_madde as $itsams)
                                    {
                                        $kayitli_dizi3=$db->listele("uygulanabilirlik_bildirge_eka","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($itsams["id"],3,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                                        $kontrol_aciklamasi3="";
                                        $secilme_nedeni3="";
                                        $dokuman3="";
                                        $uygulanabilirlik3="";
                                        $aciklama3="";
                                        if(count($kayitli_dizi3)>0)
                                        {
                                            $kontrol_aciklamasi3=$kayitli_dizi3[0]["kontrol_aciklama"];
                                            $secilme_nedeni3=$kayitli_dizi3[0]["secilme_nedeni"];
                                            $dokuman3=$kayitli_dizi3[0]["dokuman"];
                                            $uygulanabilirlik3=$kayitli_dizi3[0]["uygulanabilirlik"];
                                            $aciklama3=$kayitli_dizi3[0]["aciklama"];
                                        }

                                        ?><tr>


                                        <input type="hidden" name="madde_id[]" value="<?php echo 'altson-'.$itsams["id"];?>">
                                        <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">

                                        <td><?php echo $itsams["madde"];?></td>
                                        <td><?php echo $itsams["kontrol_ismi"];?></td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Kontrol Maddesi Giriniz</label>
                                                    <textarea class="form-control" rows="5" id="<?php echo 'k'.$itsams["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi3;?></textarea>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Seçilme/Seçilmeme Nedeni</label>
                                                    <textarea class="form-control" id="<?php echo 's'.$itsams["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni3;?></textarea>
                                                </div>
                                            </div>

                                        </td>
                                        <td>   <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Doküman Giriniz</label>
                                                    <input type="text" class="form-control" id="<?php echo 'd'.$itsams["id"];?>"rows="5" name="dokuman[]" value="<?php echo $dokuman3;?>">
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Uygulanabilirlik Durumu</label>
                                                    <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$itsams["id"];?>">
                                                        <?php
                                                        if($uygulanabilirlik3==1)
                                                        {
                                                            echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                        }
                                                        else if($uygulanabilirlik3==0)
                                                        {
                                                            echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                        }
                                                        else
                                                        {
                                                            echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Açıklama</label>
                                                    <textarea class="form-control" id="<?php echo 'a'.$itsams["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama3;?></textarea>
                                                </div>
                                            </div>
                                        </td>

                                        </tr>
                                        <?php
                                    }
                                }
                            }



                        }
                        else
                        {
                            $kayitli_dizi4=$db->listele("uygulanabilirlik_bildirge_eka","*","madde=? AND madde_turu=? AND birim_id=? AND donem_id=?",array($ic_tetkik_standart_eka_ana_madde[0]["id"],1,$_POST["birim"],$_SESSION["kullanici_bilgi"]["donem_id"]));
                            $kontrol_aciklamasi4="";
                            $secilme_nedeni4="";
                            $dokuman4="";
                            $uygulanabilirlik4="";
                            $aciklama4="";
                            if(count($kayitli_dizi4)>0)
                            {
                                $kontrol_aciklamasi4=$kayitli_dizi4[0]["kontrol_aciklama"];
                                $secilme_nedeni4=$kayitli_dizi4[0]["secilme_nedeni"];
                                $dokuman4=$kayitli_dizi4[0]["dokuman"];
                                $uygulanabilirlik4=$kayitli_dizi4[0]["uygulanabilirlik"];
                                $aciklama4=$kayitli_dizi4[0]["aciklama"];
                            }

                            ?>
                            <tr>

                                <td><?php echo $ic_tetkik_standart_eka_ana_madde[0]["madde"];?></td>
                                <td><?php echo $ic_tetkik_standart_eka_ana_madde[0]["kontrol_ismi"];?></td>
                                <input type="hidden" name="madde_id[]" value="<?php echo 'ana-'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>">
                                <input type="hidden" name="birim_id[]" value="<?php echo $_POST["birim"];?>">
                               

                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Kontrol Maddesi Giriniz</label>
                                            <textarea class="form-control" rows="5" id="<?php echo 'k'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>" name="kontrol_aciklamasi[]"><?php echo $kontrol_aciklamasi4;?></textarea>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Seçilme/Seçilmeme Nedeni</label>
                                            <textarea class="form-control" id="<?php echo 's'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>"rows="5" name="neden[]"><?php echo $secilme_nedeni4;?></textarea>
                                        </div>
                                    </div>

                                </td>
                                <td>   <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Doküman Giriniz</label>
                                            <input type="text" class="form-control" id="<?php echo 'd'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>"rows="5" name="dokuman[]" value="<?php echo $dokuman4;?>">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Uygulanabilirlik Durumu</label>
                                            <select class="form-control select2" style="width: 100%;" name="uygulanabilirlik[]" id="<?php echo 'u'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>">
                                                <?php
                                                if($uygulanabilirlik4==1)
                                                {
                                                    echo ' <option value="1" selected>Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                }
                                                else if($uygulanabilirlik4==0)
                                                {
                                                    echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0" selected>Uygulanamaz</option>';
                                                }
                                                else
                                                {
                                                    echo ' <option value="1">Uygulanabilir</option>
                                                    <option value="0">Uygulanamaz</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Açıklama</label>
                                            <textarea class="form-control" id="<?php echo 'a'.$ic_tetkik_standart_eka_ana_madde[0]["id"];?>"rows="5" name="aciklama[]"><?php echo $aciklama4;?></textarea>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            <?php
                        }
                        echo '<tr><td colspan="7"><div class="col-md-12" style="margin-top:20px;margin-bottom: 20px;">
            <input type="submit" name="kaydet" value="Kaydet" class="btn btn-primary btn-block" style="font-size: large">
        </div></td></tr>';
                        ?>

                        </tbody>

                    </table>

                </form>
                <?php
            }
            break;



    }




?>

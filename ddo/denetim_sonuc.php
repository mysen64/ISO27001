<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <?php
if(isset($_GET["islem"]))
{
    switch ($_GET["islem"])
    {
        case '3':
            if(isset($_POST["sonuc_ekle"]))
            {
                $kayit_bilgi=kayit_bilgi_getir($db);
                $sonuc_dizi=array();
                $sonuc_dizi_sira=0;
                foreach ($_POST["ana_grup_no"] as $key=>$ag)
                {
                    //echo $ag."-".$_POST["grup_no"][$key]."-".$_POST["tedbir"][$key]."-".$_POST["denetim2"][$key]."-".$_POST["uygulanma_durumu"][$key]."-".$_POST["calisma_formu_no][$key]."-".$_POST["etkinlik_durumu"][$key]."-".$_POST["telafi_edici_kontrol"][$key]<br>";
                    $slct_name="denetim_yontemleri".$key;
                    if(isset($_POST[$slct_name]) && isset($_POST["calisma_formu_no"][$key]) && isset($_POST["telafi_edici_kontrol"][$key]))
                    {
                        $deger="";
                        foreach ($_POST[$slct_name] as $keyval=>$val)
                        {
                            if($keyval==0)
                            {
                                $deger=$val;
                            }
                            else
                            {
                                $deger.=",".$val;
                            }

                        }

                        $tedbir_etkinlik_durumu_dizi2=$db->listele("tedbir_etkinlik_durumu", "*", "ana_grup_id=? AND varlik_grup_id=? AND denetim_id=? AND tedbir_id=? ",
                            array($ag,$_POST["grup_no"][$key],$_POST["denetim2"][$key],$_POST["tedbir"][$key]));
                        if(count($tedbir_etkinlik_durumu_dizi2)>0)
                        {
                            $snc=$db->guncelle("tedbir_etkinlik_durumu","tedbirin_uygulanma_durumu=?,telafi_edici_kontrol_no=?,tedbirin_etkinlik_durumu=?,denetim_yontemleri=?,calisma_formu_no=?,deg_bilgi=?",
                            array($_POST["uygulanma_durumu"][$key],$_POST["telafi_edici_kontrol"][$key],$_POST["etkinlik_durumu"][$key],$deger,$_POST["calisma_formu_no"][$key],$kayit_bilgi,$tedbir_etkinlik_durumu_dizi2[0]["id"]),"id=?");
                        }
                        else
                        {
                            $snc=$db->ekle("tedbir_etkinlik_durumu","denetim_id,ana_grup_id,varlik_grup_id,tedbir_id,tedbirin_uygulanma_durumu,telafi_edici_kontrol_no,tedbirin_etkinlik_durumu,denetim_yontemleri,calisma_formu_no,kayit_bilgi,durum","?,?,?,?,?,?,?,?,?,?,?",
                            array($_POST["denetim2"][$key],$ag,$_POST["grup_no"][$key],$_POST["tedbir"][$key],$_POST["uygulanma_durumu"][$key],$_POST["telafi_edici_kontrol"][$key],$_POST["etkinlik_durumu"][$key],$deger,$_POST["calisma_formu_no"][$key],$kayit_bilgi,1));
                        }
                        $sonuc_dizi[$sonuc_dizi_sira]=$snc;
                        $sonuc_dizi_sira++;
                    }

                }
                if(in_array(0,$sonuc_dizi))
                {
                    red_alert("Kayıt Hatası");
                }
                else
                {
                    success_alert("Başarılı bir şekilde kayıt gerçekleşti");
                }
                ?>
    <script>
        var path = window.location.pathname.split('/');
        var uzunluk=path.length;
        var adres="";
        adres=path[(uzunluk-1)];
        setTimeout(function(){ window.location.href=adres }, 2000);
    </script>
        <?php
            }
            else
            {
                ?>
                <script>
                    window.location.href="denetim_sonuc.php";
                </script>
                <?php
            }
            break;
        case '2':
            $id=coz($_GET["id"]);
            $denetim_tedbir_kontrol = $db->listele("denetim_bilgi_tedbir", "*", "denetim_id=? AND durum=? GROUP BY tedbir_baslik_id", array($id,1));

            ?>
            <div class="row">
                <div class="col-md-12">
                    <section class="content-header">
                        <h3>
                            EK – F: TEDBİR ETKİNLİK DURUMU
                        </h3>
                        <ol class="breadcrumb">
                            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                            <li class="active"> EK – F: TEDBİR ETKİNLİK DURUMU</li>
                        </ol>
                    </section>
                    <section class="content">
                        <div class="box">
                            <!-- /.box-header -->
                            <div class="box-body">
<form method="post" action="<?php $_SERVER['REQUEST_URI'];?>">
    <input type="hidden" name="denetim" value="<?php echo $id;?>">
    <div class="form-group">
        <label>Varlık Grubu Seçiniz</label>
        <select class="form-control select2" style="width: 100%;" name="tedbir_basligi" id="tedbir_basligi">
            <?php

            if(count($denetim_tedbir_kontrol)>0)
            {
                foreach($denetim_tedbir_kontrol as $d)
                {
                    $tedbir_baslik_dizi=$db->listele("tedbir_baslik", "*", "id=?", array($d["tedbir_baslik_id"]));
                    echo '<option value="'.$tedbir_baslik_dizi[0]["id"].'">'.$tedbir_baslik_dizi[0]["baslik_no"].' - '.$tedbir_baslik_dizi[0]["baslik"].'</option>';
                }
                ?>

                <?php
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <input type="submit" id="etkinlik_sec" class=" btn btn-primary" name="etkinlik_sec" value="Seçiniz">
    </div>
</form>
                                <?php
                                if(isset($_POST["etkinlik_sec"]))
                                {
                                    $tedbir_baslik_kontrol = $db->listele("tedbir_baslik", "*", " id=?", array($_POST["tedbir_basligi"]));
                                    $ana_grup_kontrol = $db->listele("varlik_ana_grup", "*", " id=?", array($tedbir_baslik_kontrol[0]["ana_baslik_id"]));
                                    $denetim_tedbir_kontrol = $db->listele("denetim_bilgi_tedbir", "*", " tedbir_baslik_id=? AND denetim_id=?", array($_POST["tedbir_basligi"],$_POST["denetim"]));
                                    ?>
                                        <form action="denetim_sonuc.php?islem=3" method="post">

                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Varlık Grubu Ana Başlığı No(3.1., 3.2., 3.3., 3.4., 3.5., 3.6.)</th>
                                            <th>Varlık Grubu No</th>
                                            <th>Tedbir No</th>
                                            <th>Tedbirin Uygulanma Durumu (Uygulandı – U,Kısmen Uygulandı – K, Çoğunlukla Uygulandı – Ç, Telafi Edici Kontrol Uygulandı – T, Uygulanmadı – Y, Uygulanabilir Değil – UD)</th>
                                            <th>Telafi Edici Kontrol No (Varsa)</th>
                                            <th>Tedbirin Etkinlik Durumu (Etkin – E, Kısmen Etkin – K, Etkin Değil – ED)</th>
                                            <th>Denetim Yöntem(ler)i (Mülakat – M Gözden Geçirme – G Güvenlik Denetimi – GD Sızma Testi – S Kaynak Kod Analizi – K Diğer – D)</th>
                                            <th>Çalışma Formu No</th>
                                        </tr>
                                        <tbody id="veriler">
                                        <?php
                                        if(count($denetim_tedbir_kontrol)>0)
                                        {
                                            foreach($denetim_tedbir_kontrol as $dtkkey=>$dtk)
                                            {
                                                $tedbir_kontrol = $db->listele("tedbirler", "*", " id=?", array($dtk["tedbir_id"]));

                                                $tedbir_etkinlik_durumu_dizi=$db->listele("tedbir_etkinlik_durumu", "*", "ana_grup_id=? AND varlik_grup_id=? AND denetim_id=? AND tedbir_id=? ", array($ana_grup_kontrol[0]["id"],$tedbir_baslik_kontrol[0]["id"],$_POST["denetim"],$dtk["tedbir_id"]));
                                                $uygulanma_durumu="";
                                                $telafi_edici_kontrol="";
                                                $etkinlik_durumu="";
                                                $denetim_yontemleri="";
                                                $calisma_formu_no="";
                                                if(count($tedbir_etkinlik_durumu_dizi)>0)
                                                    {
                                                        $uygulanma_durumu=$tedbir_etkinlik_durumu_dizi[0]["tedbirin_uygulanma_durumu"];
                                                        $telafi_edici_kontrol=$tedbir_etkinlik_durumu_dizi[0]["telafi_edici_kontrol_no"];
                                                        $etkinlik_durumu=$tedbir_etkinlik_durumu_dizi[0]["tedbirin_etkinlik_durumu"];
                                                        $denetim_yontemleri=$tedbir_etkinlik_durumu_dizi[0]["denetim_yontemleri"];
                                                        $calisma_formu_no=$tedbir_etkinlik_durumu_dizi[0]["calisma_formu_no"];
                                                    }
                                                echo '<tr>';
                                                echo '<input type="hidden" name="denetim2[]" value="'.$_POST["denetim"].'">';
                                                echo '<td><input type="hidden" name="ana_grup_no[]" value="'.$ana_grup_kontrol[0]["id"].'"> '.$ana_grup_kontrol[0]["baslik_no"].' - '.$ana_grup_kontrol[0]["adi"].'</td>';
                                                echo '<td><input type="hidden" name="grup_no[]" value="'.$tedbir_baslik_kontrol[0]["id"].'">'.$tedbir_baslik_kontrol[0]["baslik_no"].' - '.$tedbir_baslik_kontrol[0]["baslik"].'</td>';
                                                echo '<td><input type="hidden" name="tedbir[]" value="'.$tedbir_kontrol[0]["id"].'">'.$tedbir_kontrol[0]["tedbir_no"].' - '.$tedbir_kontrol[0]["tedbir_adi"].'</td>';
                                                ?>
                                                <td> <div class="form-group">
                                                        <label>Tedbirin Uygulanma Durumu</label>
                                                        <?php
                                                        $dizi_uygulanma=array("U"=>"Uygulandı","K"=>"Kısmen Uygulandı","Ç"=>"Çoğunlukla Uygulandı","T"=>"Telafi Edici Kontrol Uygulandı","Y"=>"Uygulanmadı","UD"=>"Uygulanabilir Değil");
                                                        ?>
                                                        <select class="form-control select2" style="width: 100%;" name="uygulanma_durumu[]">
                                                            <?php
                                                            foreach($dizi_uygulanma as $ky=>$du)
                                                            {
                                                                $ek="";
                                                                if($ky==$uygulanma_durumu)
                                                                    {
                                                                        $ek="selected";
                                                                    }
                                                                echo '<option value="'.$ky.'" '.$ek.'>'.$du.'</option>';
                                                            }
                                                            ?>

                                                        </select>
                                                    </div></td>
                                                <td> <div class="form-group">
                                                        <label>Telafi Edici Kontrol No </label>
                                                        <input type="text" name="telafi_edici_kontrol[]" class="form-control" value="<?php echo $telafi_edici_kontrol;?>">
                                                    </div></td>

                                                <td> <div class="form-group">
                                                        <label>Tedbirin Etkinlik Durumu</label>
                                                        <?php
                                                        $dizi_uygulanma2=array("E"=>"Etkin","K"=>"Kısmen Etkin","ED"=>"Etkin Değil");
                                                        ?>
                                                        <select class="form-control select2" style="width: 100%;" name="etkinlik_durumu[]">
                                                            <?php
                                                            foreach($dizi_uygulanma2 as $ky=>$du)
                                                            {
                                                                $ek="";
                                                                if($etkinlik_durumu==$ky)
                                                                    {
                                                                        $ek="selected";
                                                                    }
                                                                echo '<option value="'.$ky.'" '.$ek.'>'.$du.'</option>';
                                                            }
                                                            ?>

                                                        </select>
                                                    </div></td>
                                                <td> <div class="form-group">
                                                        <label>Denetim Yöntem(ler)i</label>
                                                        <?php
                                                        $denetim_yontemleri_dizi=$db->listele("denetim_yontemleri", "*", " durum=?", array(1));
                                                        $denetim_yontemleri_secilen=explode(",",$denetim_yontemleri);
                                                        echo'<select class="form-select" multiple aria-label="multiple select example" name="denetim_yontemleri'.$dtkkey.'[]">';

                                                            foreach($denetim_yontemleri_dizi as $ky=>$du)
                                                            {
                                                                $ek="";
                                                                if(in_array($du["yontem_kisaltma"],$denetim_yontemleri_secilen))
                                                                    {
                                                                        $ek="selected";
                                                                    }
                                                                echo '<option value="'.$du["yontem_kisaltma"].'" '.$ek.'>'.$du["yontem"].'</option>';
                                                            }
                                                            ?>
                                                                </select>

                                                    </div></td>
                                                <td> <div class="form-group">
                                                        <label>Çalışma Formu No </label>
                                                        <input type="text" name="calisma_formu_no[]" class="form-control" value="<?php echo $calisma_formu_no;?>">
                                                    </div></td>
                                        <?php
                                                echo '</tr>';
                                            }
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                            <div class="form-group">
                                                <input type="submit" id="sonuc_ekle" class=" btn btn-primary" name="sonuc_ekle" value="Kaydet">
                                            </div>
                                        </form>
                                        <?php
                                }
                                ?>

                            </div>

                        </div>

                    </section>


                </div>

            </div>
    <?php
            break;
    }
}
else
{
    ?>
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Sonuç Listesi
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Denetim Sonuç Listesi</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <table class="table table-bordered table-striped datatable_class">
                                <thead>
                                <tr>
                                    <th>Kurum</th>
                                    <th>Tarih</th>
                                    <th>Durumu</th>
                                    <th>Tedbir Etkinlik Durumu Oluştur</th>
                                    <th>Denetim Tedbir Değerlendirme Raporu</th>
                                    <th>Tedbir Etkinlik Durum Raporu</th>
                                    <th>Varlık Grupları ve Denetim Kapsamı Raporu</th>
                                    <th>Bulgu Tablosu Raporu</th>
                                </tr>
                                </thead>
                                <tbody>

                                <?php

                                $denetimtablo=$db->listele("denetim_bilgi","*","durum=?",array(1));
                                if(count($denetimtablo)>0)
                                {
                                    foreach($denetimtablo as $at)
                                    {
                                        $denetim_tedbir_tablo=$db->listele("denetim_bilgi_tedbir","*","denetim_id=? AND durum=?",array($at["id"],1));
                                        if(count($denetim_tedbir_tablo)>0)
                                        {
                                            $toplam_cevaplanan=0;
                                            $toplam_srou=0;
                                            echo '<tr>';
                                            echo '<td>'.$at["kurum"].'</td>';
                                            echo '<td>'.tarih_cevir($at["tarih"]).'</td>';
                                            foreach($denetim_tedbir_tablo as $dtt)
                                            {
                                                $denetim_soru_tablo=$db->listele("denetim_soru","*","tedbir_no=? AND durum=?",array($dtt["tedbir_id"],1));
                                                if(count($denetim_soru_tablo)>0)
                                                {
                                                    $toplam_srou+=count($denetim_soru_tablo);
                                                    foreach($denetim_soru_tablo as $dst)
                                                    {
                                                        $denetim_cevap_tablo=$db->listele("denetim_cevap","*","soru_id=? AND durum=? AND tedbir_id=?",array($dst["id"],1,$dtt["tedbir_id"]));
                                                        if(count($denetim_cevap_tablo)>0)
                                                        {
                                                            $toplam_cevaplanan++;
                                                        }
                                                    }
                                                }


                                            }
                                            $oran=number_format((float)($toplam_cevaplanan/$toplam_srou*100),"2",".",",");
                                            echo '<td><div class="progress">
  <div class="progress-bar" role="progressbar" style="width: '.$oran.'%;" aria-valuenow="'.$oran.'" aria-valuemin="0" aria-valuemax="100">'.$oran.'%</div>
</div></td>';

                                            echo '<td><a target="_blank" class="btn btn-link" href="'.$_SERVER['REQUEST_URI'].'?islem=2&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                            echo '<td><a target="_blank" class="btn btn-link" href="denetim_raporu.php?islem=1&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                            echo '<td><a target="_blank" class="btn btn-link" href="denetim_raporu.php?islem=2&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                            echo '<td><a target="_blank" class="btn btn-link" href="denetim_raporu.php?islem=3&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                            echo '<td><a target="_blank" class="btn btn-link" href="denetim_raporu.php?islem=4&id='.sifrele($at["id"]).'"><i class="fa fa-edit" style="font-size: 18px;"></i></a></td>';
                                            echo '</tr>';

                                        }


                                    }
                                }
                                ?>

                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Ana Başlık</th>
                                    <th>Başlık No</th>
                                    <th>Başlık</th>
                                    <th>Güncelle</th>
                                    <th>Sil</th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>

                </section>


            </div>

        </div>
        <?php
}
    ?>



    <!-- /.content -->
</div>

<div class="modal fade" id="groupsil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Denetimi Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left grupsilhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary grupsilevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="grupsonuc_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme Sonucu</h4>
            </div>
            <div class="modal-body" id="ss">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary kapat">Kapat</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>




<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $(document).ready(function(){

$("#tedbir_basligi").click(function(){

});
        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=denetim",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model").modal('hide');
                        $("#grupsonuc_model #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir").click(function(){
                $("#groupsil_model").modal('hide');
            });
        });

        $(".grupsil2").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model2").modal();
            $(".grupsilevet2").click(function(){
                $.ajax({
                    url:"sil.php?islem=tedbir",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#groupsil_model2").modal('hide');
                        $("#grupsonuc_model2 #ss").html("<p>"+e+"<p>");
                        $("#grupsonuc_model2").modal();
                        $(".kapat").click(function(){

                            var path = window.location.pathname.split('/');
                            var uzunluk=path.length;
                            var adres="";
                            adres=path[(uzunluk-1)];
                            window.location.href=adres;
                        })

                    }

                })
            });
            $(".grupsilhayir2").click(function(){
                $("#groupsil_model2").modal('hide');
            });
        });


    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
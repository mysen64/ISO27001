<?php
require_once 'head.php';
?>
<script src="node_modules/chart.js/dist/chart.umd.js"></script>
<?php
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Boşluk Analizi Görevi Raporları
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">  Boşluk Analizi Görevi Raporları</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title">   Boşluk Analizi Görevi Raporları</h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">



                <?php
                if(isset($_GET["id"]) && is_numeric($_GET["id"]))
                {
                    ?>
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#cap_cevap_grafik" data-toggle="tab" aria-expanded="false">GAP ANALİZİ DAĞILIMLAR</a></li>
                            <?php
                            $kullanici_maddeler=$db->listele("gap_analizi_bgys_kullanici","*","durum=? AND gap_id=?",array(1,$_GET["id"]));
                            $s_maddeler_grafik=array();
                            $ek_maddeler_grafik=array();
                            foreach($kullanici_maddeler as $km)
                            {
                                $st_madde_parcali=explode("+",$km["standart"]);
                                foreach($st_madde_parcali as $smp)
                                {
                                    $s_maddeler_grafik[]=$smp;
                                }
                                $eka_madde_parcali=explode("+",$km["eka"]);
                                foreach($eka_madde_parcali as $emp)
                                {
                                    $ek_maddeler_grafik[]=$emp;
                                }
                            }
                            sort($s_maddeler_grafik);
                            sort($ek_maddeler_grafik);
                            foreach($s_maddeler_grafik as $smg)
                            {
                                $smaddebilgi=$db->listele("ic_tetkik_standart_ana_madde","*","id=?",array($smg));
                                echo ' <li class=""><a href="#tab_s'.$smaddebilgi[0]["id"].'" data-toggle="tab" aria-expanded="false">'.$smaddebilgi[0]["madde"].'</a></li>';
                            }
                            foreach($ek_maddeler_grafik as $emg)
                            {
                                $emaddebilgi=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=?",array($emg));
                                echo ' <li class=""><a href="#tab_e'.$emaddebilgi[0]["id"].'" data-toggle="tab" aria-expanded="false">'.$emaddebilgi[0]["madde"].'</a></li>';
                            }
                            ?>



                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="cap_cevap_grafik">
                                <div class="box box-danger">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">GAP ANALİZİ CEVAP DAĞILIMLARI</h3>

                                    </div>
                                    <div class="box-body">
                                        <div class="chart-container" style="position: relative; height:50vh; width:50vw">
                                            <canvas id="myChart" style="position: relative; height: 500px; width: 500px; display: block; box-sizing: border-box;" width="250" height="250"></canvas>
                                        </div>
                                    </div>
                                    <?php
                                    $labels="";
                                    $datas="";
                                    $cevap_bilgi2=$db->listele("gap_analizi_secenekler","*","durum=?",array(1));
                                    foreach($cevap_bilgi2 as $ky=>$cb2)
                                    {
                                        $datas_sorgu=$db->prepare("SELECT cevap,COUNT(cevap) as adet FROM `gap_analizi_cevap` WHERE gap_id=? AND cevap=? GROUP BY cevap;");
                                        $datas_sorgu->execute(array($_GET["id"],$cb2["id"]));
                                        $datas_ftch=$datas_sorgu->fetchAll(PDO::FETCH_ASSOC);
                                        if(count($datas_ftch)>0)
                                        {
                                            $adet=$datas_ftch[0]["adet"];
                                        }
                                        else
                                        {
                                            $adet=0;
                                        }
                                        if($ky==0)
                                        {
                                            $labels="'".$cb2["secenek"]."'";
                                            $datas=$adet;

                                        }
                                        else
                                        {
                                            $labels.=","."'".$cb2["secenek"]."'";
                                            $datas.=",".$adet;

                                        }
                                    }


                                    $background=  rndRGBColorCode_grafik_sabit(count($cevap_bilgi2));
                                    ?>
                                    <script>
                                        const ctx = document.getElementById('myChart');

                                        const data = {
                                            labels: [
                                                <?php echo $labels;?>
                                            ],
                                            datasets: [{
                                                label: 'Gap Analizi Cevap Dağılımları',
                                                data: [<?php echo $datas;?>],
                                                backgroundColor: [
                                                    <?php echo $background;?>
                                                ],
                                                hoverOffset: 6
                                            }]
                                        };
                                        const config = {
                                            type: 'doughnut',
                                            data: data,

                                        };
                                        var chartInteractionModeNearest = new Chart(ctx ,config);
                                    </script>
                                    <!-- /.box-body -->
                                </div>
                            </div>
                            <?php
                            $labels="";
                            $datas="";
                            $labelseka="";
                            $dataseka="";
                            foreach($s_maddeler_grafik as $kkky=>$smg)
                            {
                                $smaddebilgi=$db->listele("ic_tetkik_standart_ana_madde","*","id=?",array($smg));
                               $sorular_anamadde= gap_analizi_anamadde_soru_getir($db,$smg);
                               $adet_4=0;
                                $adet_3=0;
                                $adet_2=0;
                                $adet_1=0;
                                $adet_0=0;
                                $adet_ud=0;
                               foreach($sorular_anamadde[$smg] as $skey=> $sam)
                               {
                                   if($skey!="toplam")
                                   {
                                      $s_cevap_bilgi= $db->listele("gap_analizi_cevap","*","durum=? AND gap_id=? AND soru_id=? AND soru_turu=?",array(1,$_GET["id"],$sam,'standart'));
                                      if(count($s_cevap_bilgi)>0)
                                      {

                                         $gap_analizi_secenekler22= $db->listele("gap_analizi_secenekler","*","id=?",array($s_cevap_bilgi[0]["cevap"]));
                                         if(count($gap_analizi_secenekler22)>0)
                                         {
                                             switch($gap_analizi_secenekler22[0]["puan"])
                                             {
                                                 case 4:
                                                     $adet_4++;
                                                     break;
                                                 case 3:
                                                     $adet_3++;
                                                     break;
                                                 case 2:
                                                     $adet_2++;
                                                     break;
                                                 case 1:
                                                     $adet_1++;
                                                     break;
                                                 case 0:
                                                     $adet_0++;
                                                     break;
                                                 default:
                                                     $adet_ud++;
                                                     break;
                                             }
                                         }

                                      }

                                   }
                               }
                                echo ' <div class="tab-pane" id="tab_s'.$smaddebilgi[0]["id"].'">  <div class="box box-danger">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">'.$smaddebilgi[0]["kontrol_ismi"].' Maddesi İçin Analiz</h3>

                                    </div>
                                    <div class="box-body">
                                    
                                         <div class="chart-container" style="position: relative; height:50vh; width:50vw">
                                              <canvas id="ct'.$smg.'"></canvas>
                                        </div>
                                    </div>
                                    
                                    <!-- /.box-body -->
                                </div></div>';
                               ?>
                                <?php
                                $gap_analizi_secenekler33= $db->listele("gap_analizi_secenekler","*","durum=?",array(1));
                                foreach($gap_analizi_secenekler33 as $ky_gas=>$gas33)
                                {
                                    if($ky_gas==0)
                                    {
                                        $labels="'".$gas33["secenek"]."'";
                                        if($gas33["puan"]==4)
                                        {
                                            $datas=$adet_4;
                                        }
                                        else if($gas33["puan"]==3)
                                        {
                                            $datas=$adet_3;
                                        }
                                        else if($gas33["puan"]==2)
                                        {
                                            $datas=$adet_2;
                                        }
                                        else if($gas33["puan"]==1)
                                        {
                                            $datas=$adet_1;
                                        }
                                        else if($gas33["puan"]=="0")
                                        {
                                            $datas=$adet_0;
                                        }
                                        else
                                        {
                                            $datas=$adet_ud;
                                        }

                                    }
                                    else
                                    {
                                        $labels.=","."'".$gas33["secenek"]."'";
                                        if($gas33["puan"]==4)
                                        {
                                            $datas.=','.$adet_4;
                                        }
                                        else if($gas33["puan"]==3)
                                        {
                                            $datas.=','.$adet_3;
                                        }
                                        else if($gas33["puan"]==2)
                                        {
                                            $datas.=','.$adet_2;
                                        }
                                        else if($gas33["puan"]==1)
                                        {
                                            $datas.=','.$adet_1;
                                        }
                                        else if($gas33["puan"]=="0")
                                        {
                                            $datas.=','.$adet_0;
                                        }
                                        else
                                        {
                                            $datas.=','.$adet_ud;
                                        }

                                    }
                                }


                                $background=  rndRGBColorCode_grafik_sabit(count($cevap_bilgi2));
                                $idd='cs'.$smg;
                                $idd2='ct'.$smg;
                                ?>
                                <script>
                                    var ct  = document.getElementById('<?php echo $idd;?>');
                                    var ct2  = document.getElementById('<?php echo $idd2;?>');
                                    var dt = {
                                        labels: [
                                            <?php echo $labels;?>
                                        ],
                                        datasets: [{
                                            label: '<?php echo $smaddebilgi[0]["madde"];?> Nolu Madde İçin GAP analizi',
                                            data: [<?php echo $datas;?>],
                                            backgroundColor: [
                                                <?php echo $background;?>
                                            ],
                                            hoverOffset: 6
                                        }]
                                    };
                                    var cf = {
                                        type: 'doughnut',
                                        data: dt,

                                    };

                                    var dt_cubuk= {
                                        labels:  [<?php echo $labels;?>],
                                        datasets: [{
                                            label: 'My First Dataset',
                                            data: [<?php echo $datas;?>],
                                            backgroundColor: [
                                                <?php echo $background;?>
                                            ],
                                            borderColor: [
                                                <?php echo $background;?>
                                            ],
                                            borderWidth: 1
                                        }]
                                    };
                                    var ct_cubuk = {
                                        type: 'bar',
                                        data: dt_cubuk,
                                        options: {
                                            scales: {
                                                y: {
                                                    beginAtZero: true
                                                }
                                            }
                                        },
                                    };


                                    var chartInteractionModeNearest2 = new Chart(ct2 ,ct_cubuk);
                                </script>
                            <?php
                            }
                            foreach($ek_maddeler_grafik as $emg)
                            {
                                $emaddebilgi=$db->listele("ic_tetkik_standart_eka_ana_madde","*","id=?",array($emg));
                                $eadet_4=0;
                                $eadet_3=0;
                                $eadet_2=0;
                                $eadet_1=0;
                                $eadet_0=0;
                                $eadet_ud=0;
                               $ekasorularr= gap_analizi_eka_soru_getir($db,$emg);
                               foreach($ekasorularr as $ekas)
                               {
                                   $e_cevap_bilgi= $db->listele("gap_analizi_cevap","*","durum=? AND gap_id=? AND soru_id=? AND soru_turu=?",array(1,$_GET["id"],$ekas,'eka'));
                                   if(count($e_cevap_bilgi)>0)
                                   {

                                       $gap_analizi_secenekler44= $db->listele("gap_analizi_secenekler","*","id=?",array($e_cevap_bilgi[0]["cevap"]));
                                       if(count($gap_analizi_secenekler44)>0)
                                       {
                                           switch($gap_analizi_secenekler44[0]["puan"])
                                           {
                                               case 4:
                                                   $eadet_4++;
                                                   break;
                                               case 3:
                                                   $eadet_3++;
                                                   break;
                                               case 2:
                                                   $eadet_2++;
                                                   break;
                                               case 1:
                                                   $eadet_1++;
                                                   break;
                                               case 0:
                                                   $eadet_0++;
                                                   break;
                                               default:
                                                   $eadet_ud++;
                                                   break;
                                           }
                                       }

                                   }
                               }
                                echo ' <div class="tab-pane" id="tab_e'.$emaddebilgi[0]["id"].'">  <div class="box box-danger">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">'.$emaddebilgi[0]["kontrol_ismi"].' Maddesi İçin Analiz</h3>

                                    </div>
                                    <div class="box-body">
                                    
                                         <div class="chart-container" style="position: relative; height:50vh; width:50vw">
                                              <canvas id="cte'.$emg.'"></canvas>
                                        </div>
                                    </div>
                                    
                                    <!-- /.box-body -->
                                </div></div>';
                                $gap_analizi_secenekler55= $db->listele("gap_analizi_secenekler","*","durum=?",array(1));
                                foreach($gap_analizi_secenekler55 as $ky_gas=>$gas55)
                                {
                                    if($ky_gas==0)
                                    {
                                        $labelseka="'".$gas55["secenek"]."'";
                                        if($gas55["puan"]==4)
                                        {
                                            $dataseka=$eadet_4;
                                        }
                                        else if($gas55["puan"]==3)
                                        {
                                            $dataseka=$eadet_3;
                                        }
                                        else if($gas55["puan"]==2)
                                        {
                                            $dataseka=$eadet_2;
                                        }
                                        else if($gas55["puan"]==1)
                                        {
                                            $dataseka=$eadet_1;
                                        }
                                        else if($gas55["puan"]=="0")
                                        {
                                            $dataseka=$eadet_0;
                                        }
                                        else
                                        {
                                            $dataseka=$eadet_ud;
                                        }

                                    }
                                    else
                                    {
                                        $labelseka.=","."'".$gas55["secenek"]."'";
                                        if($gas55["puan"]==4)
                                        {
                                            $dataseka.=','.$eadet_4;
                                        }
                                        else if($gas55["puan"]==3)
                                        {
                                            $dataseka.=','.$eadet_3;
                                        }
                                        else if($gas55["puan"]==2)
                                        {
                                            $dataseka.=','.$eadet_2;
                                        }
                                        else if($gas55["puan"]==1)
                                        {
                                            $dataseka.=','.$eadet_1;
                                        }
                                        else if($gas55["puan"]=="0")
                                        {
                                            $dataseka.=','.$eadet_0;
                                        }
                                        else
                                        {
                                            $dataseka.=','.$eadet_ud;
                                        }

                                    }
                                }
                            $background=  rndRGBColorCode_grafik_sabit(count($gap_analizi_secenekler55));
                            $idde='cse'.$emg;
                            $idde2='cte'.$emg;
                            ?>
                            <script>
                                var ct  = document.getElementById('<?php echo $idde;?>');
                                var cte2  = document.getElementById('<?php echo $idde2;?>');


                                var dt_cubuk2= {
                                    labels:  [<?php echo $labelseka;?>],
                                    datasets: [{
                                        label: 'My First Dataset',
                                        data: [<?php echo $dataseka;?>],
                                        backgroundColor: [
                                            <?php echo $background;?>
                                        ],
                                        borderColor: [
                                            <?php echo $background;?>
                                        ],
                                        borderWidth: 1
                                    }]
                                };
                                var ct_cubuk2 = {
                                    type: 'bar',
                                    data: dt_cubuk2,
                                    options: {
                                        scales: {
                                            y: {
                                                beginAtZero: true
                                            }
                                        }
                                    },
                                };


                                var chartInteractionModeNearest3 = new Chart(cte2 ,ct_cubuk2);
                            </script>
                            <?php
                            }
                            ?>
                            <!-- /.tab-pane -->

                            <!-- /.tab-pane -->

                            <!-- /.tab-pane -->
                        </div>
                        <!-- /.tab-content -->
                    </div>
                        <?php


                    $gap_analizi_bgys_kullanici2=$db->listele("gap_analizi_bgys_kullanici","*","durum=? AND gap_id=?",array(1,$_GET["id"]));
                    ?>
                    <table class="table table-bordered">
                    <tr>
                        <th>Madde Bilgisi</th>
                        <th>Uygulanmaktadır ve Dokümantedir.</th>
                        <th>Uygulanmaktadır geliştirilmelidir</th>
                        <th>Uygulanmaktadır dokümante değildir</th>
                        <th>Uygun Tanımlanmamıştır.</th>
                        <th>Uygulanmamaktadır. dokümante değildir</th>
                        <th>Uygulanabilir Değildir</th>
                        <th>Yüzdesi</th>
                    </tr>
                    <?php
                    foreach($gap_analizi_bgys_kullanici2 as $gap_analizi_bgys_kullanici)
                    {
                        if(!empty($gap_analizi_bgys_kullanici["standart"]))
                        {
                            $standartmaddeler_dizi=explode("+",$gap_analizi_bgys_kullanici["standart"]);

                            $ss="";
                                foreach ($standartmaddeler_dizi as $s_madde)
                                {
                                    $puan_4=0;
                                    $puan_3=0;
                                    $puan_2=0;
                                    $puan_1=0;
                                    $adet_0=0;
                                    $adet_ud=0;


                                    $madde_bilgi= $db->listele("ic_tetkik_standart_ana_madde","*","id=?",array($s_madde));
                                    $maddeler= gap_analizi_anamadde_soru_getir($db,$s_madde);
                                    $standart_madde_sorulari=$maddeler[$s_madde];

                                    foreach ($standart_madde_sorulari as $ky=>$sms)
                                    {
                                        if($ky!="toplam")
                                        {
                                            $gap_analizi_cevap=$db->listele("gap_analizi_cevap","*","gap_id=? AND soru_id=? AND soru_turu=? AND durum=?",array($_GET["id"],$sms,'standart',1));
                                            if(count($gap_analizi_cevap)>0)
                                            {
                                                $secenek_bilgi=$db->listele("gap_analizi_secenekler","*","id=?",array($gap_analizi_cevap[0]["cevap"]));
                                                if(count($secenek_bilgi)>0)
                                                {
                                                    switch ($secenek_bilgi[0]["puan"])
                                                    {
                                                        case 0:
                                                            $adet_0++;
                                                            break;
                                                        case 1:
                                                            $puan_1+=1;
                                                            break;
                                                        case 2:
                                                            $puan_2+=2;
                                                            break;
                                                        case 3:
                                                            $puan_3+=3;
                                                            $ss.=','.$sms;
                                                            break;
                                                        case 4:
                                                            $puan_4+=4;
                                                            break;
                                                        default:
                                                            $adet_ud++;
                                                            break;
                                                    }
                                                }

                                            }
                                        }

                                    }
                                    $total=$puan_4+$puan_3+$puan_2+$puan_1;
                                    $bolunecek=(($puan_4/4)+($puan_3/3)+($puan_2/2)+$puan_1+$adet_0);
                                    $ortalama=0;
                                    if($bolunecek>0)
                                    {
                                        $ortalama=$total/$bolunecek;
                                    }

                                    echo '<tr>';
                                    echo '<td>'.$madde_bilgi[0]["madde"].'. '.$madde_bilgi[0]["kontrol_ismi"].'</td>';
                                    echo '<td>'.($puan_4/4).'</td>';
                                    echo '<td>'.($puan_3/3).'</td>';
                                    echo '<td>'.($puan_2/2).'</td>';
                                    echo '<td>'.$puan_1.'</td>';
                                    echo '<td>'.$adet_0.'</td>';
                                    echo '<td>'.$adet_ud.'</td>';
                                    echo '<td>'.($ortalama*25).'</td>';
                                    echo '</tr>';
                                }

                        }

                        if(!empty($gap_analizi_bgys_kullanici["eka"]))
                        {
                            $ekamaddeler_dizi=explode("+",$gap_analizi_bgys_kullanici["eka"]);

                            $ss="";

                            foreach ($ekamaddeler_dizi as $s_madde)
                            {
                                $puan_4=0;
                                $puan_3=0;
                                $puan_2=0;
                                $puan_1=0;
                                $adet_0=0;
                                $adet_ud=0;
                                $madde_bilgi= $db->listele("ic_tetkik_standart_eka_ana_madde","*","id=?",array($s_madde));
                                $eka_madde_sorulari= gap_analizi_eka_soru_getir($db,$s_madde);


                                foreach ($eka_madde_sorulari as $ky=>$sms)
                                {

                                        $gap_analizi_cevap=$db->listele("gap_analizi_cevap","*","gap_id=? AND soru_id=? AND soru_turu=? AND durum=?",array($_GET["id"],$sms,'eka',1));
                                        if(count($gap_analizi_cevap)>0)
                                        {
                                            $secenek_bilgi=$db->listele("gap_analizi_secenekler","*","id=?",array($gap_analizi_cevap[0]["cevap"]));
                                            if(count($secenek_bilgi)>0)
                                            {
                                                switch ($secenek_bilgi[0]["puan"])
                                                {
                                                    case 0:
                                                        $adet_0++;
                                                        break;
                                                    case 1:
                                                        $puan_1+=1;
                                                        break;
                                                    case 2:
                                                        $puan_2+=2;
                                                        break;
                                                    case 3:
                                                        $puan_3+=3;
                                                        $ss.=','.$sms;
                                                        break;
                                                    case 4:
                                                        $puan_4+=4;
                                                        break;
                                                    default:
                                                        $adet_ud++;
                                                        break;
                                                }
                                            }

                                        }


                                }
                                $total=$puan_4+$puan_3+$puan_2+$puan_1;
                                $bolunecek2=(($puan_4/4)+($puan_3/3)+($puan_2/2)+$puan_1+$adet_0);
                                $ortalama=0;
                                if($bolunecek2>0)
                                {
                                    $ortalama=$total/$bolunecek2;
                                }

                                echo '<tr>';
                                echo '<td>'.$madde_bilgi[0]["madde"].'. '.$madde_bilgi[0]["kontrol_ismi"].'</td>';
                                echo '<td>'.($puan_4/4).'</td>';
                                echo '<td>'.($puan_3/3).'</td>';
                                echo '<td>'.($puan_2/2).'</td>';
                                echo '<td>'.$puan_1.'</td>';
                                echo '<td>'.$adet_0.'</td>';
                                echo '<td>'.$adet_ud.'</td>';
                                echo '<td>'.($ortalama*25).'</td>';
                                echo '</tr>';
                            }

                        }
                    }

                    ?>
                    </table>
                    <?php


                }
                ?>
            </div>
            <!-- /.box-body -->

        </div>

    </section>

<!-- Main content -->


<!-- /.content -->
</div>

<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $("document").ready(function(){

        $('#gorevli').tagsInput({width:'auto'});
        $(".sil").click(function(){
            var x=$(this).attr("data-id");
            $("#sil_model").modal();
            $(".silevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=ic_tetkik_gorev",
                    data:"id="+x,
                    method:"POST",
                    success:function(e)
                    {
                        $("#sil_model").modal('hide');
                        $("#sonuc_model #ss").html("<p>"+e+"<p>");
                        $("#sonuc_model").modal();
                        $(".kapat").click(function(){
                            window.location.href="ic_tetkik_gorev_olustur.php";
                        })

                    }

                })
            })
        })

    });


    $("#ortamadde").change(function(){
        $.ajax({
            url:"ajaxislemler.php?islem=sorumaddegetir",
            data:"ortamaddeid="+$("#ortamadde").val(),
            method:"POST",
            success:function(e)
            {

                $("#madde").html();
                $("#madde").html(e);

            }

        })
    });
    $(".sec").click(function(){
        var ana_id= $(this).attr("value");
        $("[v-ust="+ana_id+"]").prop('checked', this.checked);


    });
    $(".sec2").click(function(){
        var ana_id= $(this).attr("value");
        $("[v-ust2="+ana_id+"]").prop('checked', this.checked);


    });
    $(".tumunusec").click(function(){
        $(".madde").prop('checked', this.checked);
        $(".madde2").prop('checked', this.checked);
    });
    $(".standartsec").click(function(){
        $(".madde").prop('checked', this.checked);

    });
    $(".ekasec").click(function(){
        $(".madde2").prop('checked', this.checked);
    });
    //daterangepicker.js

    $(function() {

        function cb(start, end) {
            $('#reservation span').html(start.format('MMMM D') + ' - ' + end.format('MMMM D'));
        }
        cb(moment().subtract(29, 'days'), moment());

        $('#reservation').daterangepicker({
            "timePicker24Hour": true,
            "opens": "left",
            "applyClass": "btn btn-xs btn-default",
            "cancelClass": "btn btn-xs btn-link",
            ranges: {
                'Bugün': [moment(), moment()],
                'Dün': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Son 7 gün': [moment().subtract(6, 'days'), moment()],
                'Son 30 gün': [moment().subtract(29, 'days'), moment()],
                'Bu ay': [moment().startOf('month'), moment().endOf('month')],
                'Geçen ay': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            "locale": {
                "format": "YYYY/MM/DD",
                "separator": " - ",
                "applyLabel": "Uygula",
                "cancelLabel": "Vazgeç",
                "fromLabel": "Dan",
                "toLabel": "a",
                "customRangeLabel": "Seç",
                "daysOfWeek": [
                    "Pt",
                    "Sl",
                    "Çr",
                    "Pr",
                    "Cm",
                    "Ct",
                    "Pz"
                ],
                "monthNames": [
                    "Ocak",
                    "Şubat",
                    "Mart",
                    "Nisan",
                    "Mayıs",
                    "Haziran",
                    "Temmuz",
                    "Ağustos",
                    "Eylül",
                    "Ekim",
                    "Kasım",
                    "Aralık"
                ],
                "firstDay": 1
            }
        }, cb);

    });
</script>
<script>
    var standart_eklenen_toplu=new Array();
    let eka_eklenen_toplu;
    $('.list-group-item').click(function(){
        $('.list-group-item').css('background-color','white');
        $('.list-group-item').css('color','#2B65B0');
        $(this).css('background-color','#2B65B0');
        $(this).css('color','#FFFFFF');
        ekliler= $("#u"+$(this).attr('v-id')).attr("v-sm").split('+');
        ekliler2= $("#u"+$(this).attr('v-id')).attr("v-eka").split('+');

        var kul_di=$(this).attr('v-id');
        var gap_id=$(this).attr('v-gapid');
        $.ajax({
            url:'ajaxislemler.php?islem=gap_standart',
            data:'gap_id='+$(this).attr('v-gapid')+'&v_id='+$(this).attr('v-id'),
            dataType: 'JSON',
            type:'POST',
            success:function(result)
            {

                var eklenecek="";
                eklenecek+='<div class="form-group">';
                for(k=0;k<result[0].length;k++)
                {
                    var checked="";
                    if(result[0][k].checked=="checked")
                    {
                        checked="checked";
                    }

                    eklenecek+='<div class="checkbox">';
                    eklenecek+='<label>';
                    eklenecek+='<input type="checkbox" class="smaddeclass" name="smaddeler[]" value="'+result[0][k].id+'" '+checked+'>';
                    eklenecek+=result[0][k].madde+'. '+result[0][k].kontrol_ismi+' ('+result[0][k].toplamsoru+') ';
                    eklenecek+='</label>';
                    eklenecek+='</div>';
                }

                eklenecek+='</div>';
                $("#standart_alani").html(eklenecek);

                var eklenecek2="";
                for(k=0;k<result[1].length;k++)
                {

                    var checked2="";
                    if(result[1][k].checked=="checked")
                    {
                        checked2="checked";
                    }

                    eklenecek2+='<div class="form-group"><div class="checkbox">';
                    eklenecek2+='<label>';
                    eklenecek2+='<input type="checkbox"  class="ekamaddeclass" name="ekamaddeler[]" value="'+result[1][k].id+'" '+checked2+'>';
                    eklenecek2+=result[1][k].madde+'. '+result[1][k].kontrol_ismi+' ('+result[1][k].toplamsoru+')';
                    eklenecek2+='</label>';
                    eklenecek2+='</div>';
                    eklenecek2+='</div>';
                }
                $("#eka_alani").html(eklenecek2);

                $(".smaddeclass").click(function(){

                    var smmadeeler="";
                    var sira=0;
                    $(".smaddeclass").each(function()
                    {
                        if($(this).prop("checked"))
                        {

                            if(sira==0)
                            {
                                smmadeeler=$(this).val();
                            }
                            else
                            {
                                smmadeeler+="-"+$(this).val();
                            }

                            sira++;

                        }

                    });
                    $("#u"+kul_di).attr("v-sm",smmadeeler);

                    $.ajax({
                        url:'ajaxislemler.php?islem=gap_standart_ekle',
                        data:'gap_id='+gap_id+'&v_id='+kul_di+'&madde='+smmadeeler,
                        type:'POST',
                        success:function(r)
                        {

                        }
                    });


                });
                $(".ekamaddeclass").click(function(){
                    var ekamadeeler="";
                    var sira2=0;
                    $(".ekamaddeclass").each(function()
                    {
                        if($(this).prop("checked"))
                        {
                            if(sira2==0)
                            {
                                ekamadeeler=$(this).val();
                            }
                            else
                            {
                                ekamadeeler+="-"+$(this).val();
                            }

                            sira2++;

                        }
                    });
                    $("#u"+kul_di).attr("v-eka",ekamadeeler);
                    $.ajax({
                        url:'ajaxislemler.php?islem=gap_eka_ekle',
                        data:'gap_id='+gap_id+'&v_id='+kul_di+'&madde='+ekamadeeler,
                        type:'POST',
                        success:function(r)
                        {

                        }
                    });

                });

            }
        })

    })


</script>

<script>



</script>
<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <section class="content-header">
                <h3>
                    Varlık Kategorisi Bilgileri
                </h3>
        <ol class="breadcrumb">
            <li><a href="gorev_ata.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Kullanıcılar</li>
        </ol>
    </section>
    <section class="content">
        <div class="box box-primary">
            <div class="row">
                <div class="col-md-6">

                    <section class="content-header">
                        <h3>
                          Varlık Kategorisi Sayıları
                        </h3>
                    </section>
                    <section class="content">
                        <div class="box-body chart-responsive">
                            <div class="chart" id="varliksaiyi" style="height: 300px;"></div>
                        </div>
                    </section>
                </div>
                <div class="col-md-6">
                    <section class="content-header">
                        <h3>
                            Varlık Kategorilerindeki Varlık Sayıları
                        </h3>
                    </section>
                    <section class="content">
                        <canvas id="pieChart" style="height:250px"></canvas>
                    </section>
                </div>


            </div>
            <!-- /.box-body-->
        </div>
    </section>
    <section class="content-header">
        <h3>
            Denetim Tamamlanma Oranları
        </h3>
        <ol class="breadcrumb">
            <li><a href="gorev_ata.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active">Denetim Tamamlanma Oranları</li>
        </ol>
    </section>
    <section class="content">
        <div class="box">

            <!-- /.box-header -->
            <div class="box-body" style="text-center">
                <table class="table table-bordered">
<tr><th>Kurum Adı</th><th>Denetim tarihi</th><th>Tamamlanma oranı</th></tr>

                <?php
                $sorguu=$db->prepare("SELECT denetim.id AS id,denetim.kurum_adi AS kurum_adi,denetim.denetim_tarihi AS denetim_tarihi  FROM denetim WHERE durum=? AND id IN(SELECT denetim_id FROM denetim_cevap WHERE durum=? GROUP BY denetim_id)");
                $sorguu->execute(array(1,1));
                $denetimler_cevapbilgi=$sorguu->fetchAll(PDO::FETCH_ASSOC);

                if(count($denetimler_cevapbilgi)>0)
               {
                   foreach($denetimler_cevapbilgi as $dcb)
                   {
                       $bitme_orani=0;
                       $denetim_varlik_gruplari=$db->listele("denetim_varlik","grup_id","denetim_id=? GROUP BY grup_id ",array($dcb["id"]));
                       $olmayan_gruplar=array();
                       if(count($denetim_varlik_gruplari)>0)
                       {
                           foreach($denetim_varlik_gruplari as $dvg)
                           {
                               $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND grup_id=? AND durum=?",array($dcb["id"],$dvg["grup_id"],1));
                               if(count($varlik_grubu_tedbir_kontrol)==0)
                               {
                                   $olmayan_gruplar[]=$dvg["grup_id"];
                               }
                           }
                       }
                       if(count($olmayan_gruplar)==0)
                       {
                           $toplam_soru_sayisi=0;
                           $varlik_grubu_tedbir_kontrol=$db->listele("varlik_grubu_tedbir","*","denetim_id=? AND durum=?",array($dcb["id"],1));
                           if(count($varlik_grubu_tedbir_kontrol)>0)
                           {

                               foreach ($varlik_grubu_tedbir_kontrol as $vgtk)
                               {
                                   $denetim_soru=$db->listele("denetim_soru","*","tedbir_no=? AND durum=?",array($vgtk["tedbir_id"],1));
                                   $toplam_soru_sayisi+=count($denetim_soru);
                               }
                           }
                           $denetim_cevap=$db->listele("denetim_cevap","*","denetim_id=? AND durum=?",array($dcb["id"],1));
                           $bitme_orani= count($denetim_cevap)/$toplam_soru_sayisi*100;
                       }
                       else
                       {
                           $bitme_orani= 0;
                       }
                       echo '<tr>';
                       echo '<td>'.$dcb["kurum_adi"].'</td>';
                       echo '<td>'.$dcb["denetim_tarihi"].'</td>';
                       echo '<td><div class="text-center"><input style="text-align: center;" type="text" class="knob" value="'.intval($bitme_orani).'" data-skin="tron" data-thickness="0.2" data-angleArc="250" data-angleOffset="-125" data-width="90" data-height="90" data-fgColor="#00c0ef" data-readonly="true">

                <div class="knob-label">Tamamlanma Oranı= % '.intval($bitme_orani).'</div></div></td>';
                       echo '</tr>';
                   }
               }
                ?>


                </table>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <div class="box box-primary">
    <div class="row">
        <?php
        $denetim_cevap_kontrol=$db->listele("denetim_cevap","uygunluk,COUNT(id) AS adet","durum=? GROUP BY uygunluk",array(1));
        $cevaplar_dizi=array();
        if(count($denetim_cevap_kontrol)>0)
        {
            foreach($denetim_cevap_kontrol as $dck)
            {
                if($dck["uygunluk"]=="K")
                {
                    $uygunluk_adi="Kısmen Uygulandı";
                }
                if($dck["uygunluk"]=="U")
                {
                    $uygunluk_adi="Uygulandı";
                }
                if($dck["uygunluk"]=="Ç")
                {
                    $uygunluk_adi="Çoğunlukla Uygulandı";
                }
                if($dck["uygunluk"]=="T")
                {
                    $uygunluk_adi="Telafi Edici Kontrol Uygulandı";
                }
                if($dck["uygunluk"]=="Y")
                {
                    $uygunluk_adi="Uygulanmadı";
                }
                if($dck["uygunluk"]=="UD")
                {
                    $uygunluk_adi="Uygulanabilir Değil";
                }
                $cevaplar_dizi[]=array("uygunluk"=>$uygunluk_adi,"adet"=>$dck["adet"]);
            }
        }
        ?>
        <div class="col-md-6">
            <section class="content-header">
                <h3>
                    Tedbirin Uygulanma Durumları
                </h3>
            </section>
            <section class="content">
                <canvas id="pieChart2" style="height:250px"></canvas>
            </section>
        </div>
        </div>
    </div>
    </div>
    <?php
    function randomColor(){
        $result = array('rgb' => '', 'hex' => '');
        foreach(array('r', 'b', 'g') as $col){
            $rand = mt_rand(0, 255);
            @$result['rgb'][$col] = $rand;
            $dechex = dechex($rand);
            if(strlen($dechex) < 2){
                $dechex = '0' . $dechex;
            }
            $result['hex'] .= $dechex;
        }
        return $result;
    }
    ?>
    <!-- /.content -->
</div>



<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
$(document).ready(function(){
<?php
    function random_color(){
        return sprintf('#%06X', mt_Rand(0, 0xFFFFFF));
    }
    $varlik_ana_grup=$db->listele("varlik_ana_grup","*","durum=?",array(1));
    $dta="[";
    if(count($varlik_ana_grup)>0) {

        foreach ($varlik_ana_grup as $ky => $vag) {
            $rgbcolor=random_color();
            $varlik_sayisi_toplam = $db->listele("varlik", "*", "durum=?", array(1));
            $varlik_sayisi = $db->listele("varlik", "*", "durum=? AND ana_grup_id=?", array(1, $vag["id"]));
            $varlik_alt_grup = $db->listele("varlik_alt_gruplari", "*", "durum=? AND ana_grup_id=?", array(1, $vag["id"]));
            $oran=intval(count($varlik_sayisi)/count($varlik_sayisi_toplam)*100);

            if($ky==0)
            {
                $dta.="{value:".count($varlik_sayisi).",color:'".$rgbcolor."',highlight:'".$rgbcolor."',label:'".$vag["adi"]."'}";
            }
            else
            {
                $dta.=", {value:".count($varlik_sayisi).",color:'".$rgbcolor."',highlight:'".$rgbcolor."',label:'".$vag["adi"]."'}";
            }


        }
    }
    $dta.="] ;";


    $dta2="[";


        foreach ($cevaplar_dizi as $ky2 => $cevap) {
            $rgbcolor=random_color();

            if($ky2==0)
            {
                $dta2.="{value:".$cevap["adet"].",color:'".$rgbcolor."',highlight:'".$rgbcolor."',label:'".$cevap["uygunluk"]."'}";
            }
            else
            {
                $dta2.=", {value:".$cevap["adet"].",color:'".$rgbcolor."',highlight:'".$rgbcolor."',label:'".$cevap["uygunluk"]."'}";
            }


        }

    $dta2.="] ;";


?>
    $(".sparkline").each(function () {
        var $this = $(this);
        $this.sparkline('html', $this.data());
    });

    var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
    var pieChart       = new Chart(pieChartCanvas)
    var PieData        = <?php echo $dta;?>
    var pieOptions     = {
        //Boolean - Whether we should show a stroke on each segment
        segmentShowStroke    : true,
        //String - The colour of each segment stroke
        segmentStrokeColor   : '#fff',
        //Number - The width of each segment stroke
        segmentStrokeWidth   : 2,
        //Number - The percentage of the chart that we cut out of the middle
        percentageInnerCutout: 50, // This is 0 for Pie charts
        //Number - Amount of animation steps
        animationSteps       : 100,
        //String - Animation easing effect
        animationEasing      : 'easeOutBounce',
        //Boolean - Whether we animate the rotation of the Doughnut
        animateRotate        : true,
        //Boolean - Whether we animate scaling the Doughnut from the centre
        animateScale         : false,
        //Boolean - whether to make the chart responsive to window resizing
        responsive           : true,
        // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
        maintainAspectRatio  : true,
        //String - A legend template
        legendTemplate       : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<segments.length; i++){%><li><span style="background-color:<%=segments[i].fillColor%>"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>'
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    pieChart.Doughnut(PieData, pieOptions)

    var pieChartCanvas2 = $('#pieChart2').get(0).getContext('2d')
    var pieChart2       = new Chart(pieChartCanvas2)
    var PieData2        = <?php echo $dta2;?>
    var pieOptions2     = {
        //Boolean - Whether we should show a stroke on each segment
        segmentShowStroke    : true,
        //String - The colour of each segment stroke
        segmentStrokeColor   : '#fff',
        //Number - The width of each segment stroke
        segmentStrokeWidth   : 2,
        //Number - The percentage of the chart that we cut out of the middle
        percentageInnerCutout: 50, // This is 0 for Pie charts
        //Number - Amount of animation steps
        animationSteps       : 100,
        //String - Animation easing effect
        animationEasing      : 'easeOutBounce',
        //Boolean - Whether we animate the rotation of the Doughnut
        animateRotate        : true,
        //Boolean - Whether we animate scaling the Doughnut from the centre
        animateScale         : false,
        //Boolean - whether to make the chart responsive to window resizing
        responsive           : true,
        // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
        maintainAspectRatio  : true,
        //String - A legend template
        legendTemplate       : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<segments.length; i++){%><li><span style="background-color:<%=segments[i].fillColor%>"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>'
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    pieChart2.Doughnut(PieData2, pieOptions2);

    <?php
    $varlik_ana_grup=$db->listele("varlik_ana_grup","*","durum=?",array(1));
    if(count($varlik_ana_grup)>0)
    {
        $dta3="[";
        foreach($varlik_ana_grup as $ky=>$vag)
        {

            $varlik_alt_grup=$db->listele("varlik_alt_gruplari","*","durum=? AND ana_grup_id=?",array(1,$vag["id"]));
            if($ky==0)
            {
                $dta3.="{";
                $dta3.="y:'".$vag["adi"]."',a:".count($varlik_alt_grup);
                $dta3.="}";
            }
            else
            {
                $dta3.=",{";
                $dta3.="y:'".$vag["adi"]."',a:".count($varlik_alt_grup);
                $dta3.="}";
            }


        }
        $dta3.="]";

    }
    ?>
    var bar = new Morris.Bar({
        element: 'varliksaiyi',
        resize: true,
        data: <?php echo $dta3;?>,
        barColors: ['#00a65a', '#f56954'],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Varlık Grup Sayısı'],
        hideHover: 'auto'
    });


        const ctx = document.getElementById('myChart');
        const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
        label: '# of Votes',
        data: [12, 19, 3, 5, 2, 3],
        backgroundColor: [
        'rgba(255, 99, 132, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(255, 206, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(255, 159, 64, 0.2)'
        ],
        borderColor: [
        'rgba(255, 99, 132, 1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
        ],
        borderWidth: 1
    }]
    },
        options: {
        scales: {
        y: {
        beginAtZero: true
    }
    }
    }
    });






});

</script>
<script>
    $("#bgysgec").click(function(){
        $.ajax({
            type:'POST',
            url:'ajaxislemler.php?islem=bgys_gec',
            data:'id=1',
            success:function (e){

                if(e.trim()=="1")
                {
                    window.location.href="http://127.0.0.1/bgys_sayistay";
                }
            }
        });
    });
</script>
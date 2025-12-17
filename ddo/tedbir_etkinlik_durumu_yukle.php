<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetimdeki Varlık Gruplarına Uygulanan Tedbirler
                    </h3>

                </section>
                <section class="content">
                    <div class="box">

                        <div class="box-body">
                            <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">

                                <div class="form-group">
                                    <label>Denetim Seçiniz</label>
                                    <select class="form-control select2" style="width: 100%;" name="denetim" id="denetim">
                                        <?php
                                        $denetim_kontrol = $db->listele("denetim", "*", "durum=?", array(1));
                                        if(count($denetim_kontrol)>0)
                                        {
                                            foreach($denetim_kontrol as $d)
                                            {
                                                echo '<option value="'.$d["id"].'">'.tarih_cevir($d["denetim_tarihi"]).'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>

                                <div class="form-group">
                                    <label>Dosya Seçiniz</label>
                                    <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                                </div>
                                <div class="form-group">
                                    <button  type="submit" id="yukle" name="yukle" class=" btn btn-primary btn-block">Yükle</button>
                                </div>
                                <div id="loading" style="align: center">

                                </div>
                                <div id="err"></div>
                                <div id="durum"></div>
                            </form>

                        </div>

                    </div>
                </section>
                <section class="content">
                    <div class="box">
                        <div class="box-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Denetim</th>
                                        <th>Bulgu Yükleme Dosyası</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $denetimler=$db->listele("tedbir_etkinlik_durumu",'denetim_id','durum=? GROUP BY denetim_id',array(1));
                                if(count($denetimler)>0)
                                {
                                    foreach($denetimler as $denetim_id)
                                    {
                                        $denetim_bilgi=$db->listele('denetim','*','id=? AND durum=?',array($denetim_id["denetim_id"],1));
                                        if(count($denetim_bilgi)>0)
                                        {
                                            echo '<tr>';
                                           echo '<td>'.tarih_cevir($denetim_bilgi[0]["denetim_tarihi"]).'</td>';
                                            echo '<td><a href="bulgu_excel_indir.php?denetim='.$denetim_bilgi[0]["id"].'">İndir</a></td>';
                                        echo '</tr>';
                                        }

                                    }
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

            </div>

        </div>



    <!-- /.content -->
</div>






<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>



    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
<script>
    $(document).ready(function(){

        $("#durum").html("");
        $("#err").html("");
        $("#loading").html("");

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            var ss='';
            $.ajax({
                url: "ajaxislemler.php?islem=tedbir_etkinlik_durumu_excel",
                type: "POST",
                data:  datform,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend:function(){
                    ss=setInterval(function(){$('#durum').load('oran_oku.php');},3000);
                },
                success: function(data)
                {
                    clearInterval(ss);
                    $("#excel_form")[0].reset();
                    if(data.trim()==1)
                    {

                        $.ajax({
                            url: "ajaxislemler.php?islem=tedbir_etkinlik_durumu_excel_kaydet",
                            type: "POST",
                            data: datform,
                            contentType: false,
                            cache: false,
                            processData: false,
                            beforeSend:function(){
                                ss=setInterval(function(){$('#durum').load('oran_oku.php');},1000);
                            },
                            success: function(data2)
                            {
                                clearInterval(ss);
                                $('#loading').html('');
                                if(data2.trim()==1)
                                {
                                    $("#loading").html("");
                                    $("#durum").html("Kayıt gerçekleşti");
                                }
                                else
                                {
                                    $("#loading").html("");
                                    $("#durum").html("Hatalar bulunmaktadır.");
                                    var data_dizi=data2.split("+");
                                    $("#err").html('');
                                    for(i=0;i<data_dizi.length;i++)
                                    {
                                        $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                                    }
                                }
                            }
                        });
                    }
                    else
                    {
                        $("#loading").html("");
                        $("#durum").html("");
                        var data_dizi=data.split("+");
                        $("#err").html('');
                        for(i=0;i<data_dizi.length;i++)
                        {
                            $("#err").append('<p style="font-size: 12px;font-weight: bold;">'+data_dizi[i]+'</p>');

                        }

                    }


                },
                error: function(e)
                {
                    $("#err").html(e).fadeIn();
                }
            });
        }));
        $("#ana_grup").change(function(){

            $("#alt_grup").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=varlik_altgrup_getir' ,
                type:'POST',
                data:'id='+$("#ana_grup").val(),
                success:function(e){
                    $("#alt_grup").html(e);
                }
            });
        });


    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
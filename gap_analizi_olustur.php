<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
         Boşluk Analizi Görevi İşlemleri
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
            <li class="active"> Boşluk Analizi Görev İşlemleri</li>
        </ol>
    </section>
    <?php
    if(isset($_GET["islem"]))
    {
        switch ($_GET["islem"])
        {
            case 'guncelle':
                if(isset($_GET["id"]))
                {
                    require_once 'Crypt.php';
                    $crypt_obj=new Crypt($_GET["id"]);
                    $id=$crypt_obj->decrypt();
                    require_once 'Gap.php';
                    $gap_obj=new Gap();
                    $gap_obj->setGorevId($id);
                    $gorev_bilgi=$gap_obj->gorev_getir_from_id();
                    if(is_array($gorev_bilgi))
                    {
                        $gorev_adi=$gorev_bilgi[0]["gorev_adi"];
                        $bitistarihi=$gorev_bilgi[0]["bitis_tarihi"];
                        $aciklama=$gorev_bilgi[0]["aciklama"];
                        if($gorev_bilgi[0]["bitme_durumu"]==0)
                        {
                            ?>
                            <section class="content">
                                <div class="box box-default">
                                    <div class="box-header with-border">
                                        <h3 class="box-title"> Boşluk Analizi Görevi Güncelleme Paneli</h3>

                                        <div class="box-tools pull-right">
                                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                        </div>
                                    </div>
                                    <!-- /.box-header -->
                                    <div class="box-body">
                                        <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                            <input type="hidden" name="id" value="<?php echo $_GET["id"];?>">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Görev Adı</label>
                                                        <input class="form-control" type="text" name="gorev_adi" value="<?php echo $gorev_adi;?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Görev Bitiş Tarihi</label>
                                                        <input class="form-control" type="date" name="bitis_tarihi" value="<?php echo $bitistarihi;?>">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Görev Açıklaması</label>
                                                        <textarea name="aciklama" class="form-control" rows="5"><?php echo $aciklama;?></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <input type="submit" name="guncelle" class="btn btn-success btn-block" value="GÜNCELLE">
                                                </div>
                                            </div>
                                        </form>
                                        <?php
                                        if(isset($_POST["guncelle"]))
                                        {
                                            if(!empty($_POST["gorev_adi"]) && !empty($_POST["bitis_tarihi"]) && !empty($_POST["aciklama"]))
                                            {
                                                $crypt_obj->setData($_POST["id"]);
                                                $id=$crypt_obj->decrypt();
                                                $gap_obj=new GAP();
                                                $gap_obj->setGorevId($id);
                                                $gap_obj->setGorevAdi($_POST["gorev_adi"]);
                                                $gap_obj->setBitisTarihi($_POST["bitis_tarihi"]);
                                                $gap_obj->setAciklama($_POST["aciklama"]);
                                                $gap_id= $gap_obj->gorev_guncelle();
                                                if(is_numeric($gap_id) && $gap_id>0)
                                                {
                                                    sweet_mesaj('BİLGİLENDİRME','info','Başarıyla Güncellendi',$_SERVER["REQUEST_URI"]);
                                                }
                                                else
                                                {
                                                    if($gap_id!=0)
                                                    {
                                                        sweet_mesaj('UYARI','warning',$gap_id,null);
                                                    }
                                                    else
                                                    {
                                                        sweet_mesaj('UYARI','danger','!HATA',null);
                                                    }

                                                }
                                            }
                                            else
                                            {
                                                sweet_mesaj('UYARI','warning','Tüm alanlar zorunludur',null);
                                            }

                                        }
                                        ?>
                                        <!-- /.row -->
                                    </div>
                                    <!-- /.box-body -->

                                </div>

                            </section>
                            <?php
                        }
                        else
                            {
                                ?>
                                <script>
                                    window.location.href="gap_analizi_olustur.php";
                                </script>
                                <?php
                            }

                    }
                }

                break;
            case 'sil':
                if(isset($_GET["id"]))
                {
                    require_once 'Crypt.php';
                    $crypt_obj=new Crypt($_GET["id"]);
                    $id=$crypt_obj->decrypt();
                    require_once 'Gap.php';
                    $gap_obj=new Gap();
                    $gap_obj->setGorevId($id);
                    $gorev_bilgi=$gap_obj->gorev_getir_from_id();
                    if(is_array($gorev_bilgi))
                    {
                        if($gorev_bilgi[0]["bitme_durumu"]==0)
                        {
                                                ?>
                        <section class="content">
                            <div class="box box-default">
                                <div class="box-header with-border">
                                    <h3 class="box-title"> Boşluk Analizi Görevi Silme Paneli</h3>

                                    <div class="box-tools pull-right">
                                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                                    </div>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">

                                    <div style="margin-bottom:10px;padding:10px;border:2px solid black;">
                                        <h3>Boşluk analizi Görevi Bilgileri</h3>
                                        <?php
                                        echo $gap_obj->kunye_getir();
                                        ?>
                                    </div>
                                    <div style="margin:10px;font-size: 18px;font-weight: bold">Yukarıdaki bilgileri verilen görevi silmek istiyor musunuz?</div>

                                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">
                                        <input type="hidden" name="id" value="<?php echo $_GET["id"];?>">
                                        <div class="row" style="margin-left:20px;">
                                            <div class="col-md-1">
                                                <input type="submit" name="sil" class="btn btn-danger" value="SİL">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-primary" onclick="window.location.href='gap_analizi_olustur.php'">SİLME</button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php
                                    if(isset($_POST["sil"]))
                                    {
                                        $crypt_obj->setData($_POST["id"]);
                                        $id=$crypt_obj->decrypt();
                                        $gap_obj=new GAP();
                                        $gap_obj->setGorevId($id);
                                        $gap_id= $gap_obj->gorev_sil();
                                        if(is_numeric($gap_id) && $gap_id>0)
                                        {
                                            sweet_mesaj('BİLGİLENDİRME','info','Başarıyla silindi','gap_analizi_olustur.php');
                                        }
                                        else
                                        {
                                            if($gap_id!=0)
                                            {
                                                sweet_mesaj('UYARI','warning',$gap_id,null);
                                            }
                                            else
                                            {
                                                sweet_mesaj('UYARI','danger','!HATA',null);
                                            }

                                        }

                                    }
                                    ?>
                                    <!-- /.row -->
                                </div>
                                <!-- /.box-body -->

                            </div>

                        </section>
                        <?php
                        }
                        else
                        {
                        ?>
                        <script>
                            window.location.href="gap_analizi_olustur.php";
                        </script>
                        <?php
                        }

                    }
                }

                break;

        }
    }
    else
    {
    ?>
        <section class="content">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"> Boşluk Analizi Görevi Oluşturma Paneli</h3>

                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Adı</label>
                                    <input class="form-control" type="text" name="gorev_adi">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Bitiş Tarihi</label>
                                    <input class="form-control" type="date" name="bitis_tarihi">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Göreve Atanan Kullanıcılar</label>
                                    <select class="form-control select2" style="width: 100%;" name="kullanicilar[]" id="kullanicilar" multiple>
                                        <?php
                                        $kullanicialr = $db->listele("kullanici", "*", "durum=? AND id IN(SELECT kul_id FROM giris WHERE durum=?)", array(1,1));
                                        if(count($kullanicialr)>0)
                                        {
                                            foreach($kullanicialr as $t)
                                            {
                                                echo '<option value="'.$t["id"].'">('.$t["ldap_hesap_adi"].' ) '.$t["isim"].' '.$t["soyisim"].'</option>';
                                            }
                                            ?>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Görev Açıklaması</label>
                                    <textarea name="aciklama" class="form-control" rows="5"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <input type="submit" name="kaydet" class="btn btn-success btn-block" value="Kaydet">
                            </div>
                        </div>
                    </form>
                    <?php
                    if(isset($_POST["kaydet"]))
                    {
                        if(!empty($_POST["gorev_adi"]) && !empty($_POST["bitis_tarihi"]) && !empty($_POST["aciklama"])  && isset($_POST["kullanicilar"]))
                        {
                            require_once 'GAP.php';
                            $gap_obj=new GAP();
                            $gap_obj->setGorevAdi($_POST["gorev_adi"]);
                            $gap_obj->setBitisTarihi($_POST["bitis_tarihi"]);
                            $gap_obj->setAciklama($_POST["aciklama"]);
                            $gap_id= $gap_obj->gorev_kaydet();
                            if(is_numeric($gap_id) && $gap_id>0)
                            {
                                $gap_obj->setGorevId($gap_id);
                                $gap_obj->setKullanicilar($_POST["kullanicilar"]);
                                $mesaj_kullanici=$gap_obj->kullanicilari_goreve_ekle();
                                sweet_mesaj('BİLGİLENDİRME','info',$mesaj_kullanici,$_SERVER["REQUEST_URI"]);
                            }
                            else
                            {
                                if($gap_id!=0)
                                {
                                    sweet_mesaj('UYARI','warning',$gap_id,$_SERVER["REQUEST_URI"]);
                                }
                                else
                                {
                                    sweet_mesaj('UYARI','danger','!HATA',$_SERVER["REQUEST_URI"]);
                                }

                            }
                        }
                        else
                        {
                            sweet_mesaj('UYARI','warning','Tüm alanlar zorunludur',null);
                        }



                    }
                    ?>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->

            </div>

        </section>
        <?php
    }
    ?>
    <!-- Main content -->

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">GAP Analizi Görev Listesi</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <?php
                require_once 'GapDatatable.php';
                require_once 'Search.php';
                require_once 'SearchForm.php';
                $show_datas[]=array('val'=>10,'text'=>10);
                $show_datas[]=array('val'=>20,'text'=>20);
                $show_datas[]=array('val'=>50,'text'=>50);
                $show_datas[]=array('val'=>100,'text'=>100);
                $searchfields[]=array('type'=>'hidden','name'=>'col','value'=>'o_id');
                $searchfields[]=array('type'=>'hidden','name'=>'data','value'=>'DESC');
                $searchfields[]=array('type'=>'select','name'=>'showdata','value'=>$show_datas,'label'=>'Gösterilecek Veri Sayısı');
                $searchfields[]=array('type'=>'text','name'=>'search','value'=>'','label'=>'Aranacak Veri');
                $order_columns=array('o_id','o_donem','o_gorevadi','o_bitistarihi');
                $search_column_headers=array('s_donem','s_gorevadi','s_bitistarihi');
                $search_form=new SearchForm($searchfields,$order_columns,$search_column_headers);
                echo $search_form->form_olustur('gap_analizi_olustur.php','GET');
                $search=$search_form->form_sonrasi_olustur();
                $datatable=new GapDatatable($search->getActivepage(), $search->getShowdata(),$search->set_order_array(), $search->getSearchElements());

                echo $datatable->html_tablo(3);
                ?>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
    <!-- /.content -->
</div>
<div class="modal fade" id="sil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>iç Denetim Görevini Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary silevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="sonuc_model">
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
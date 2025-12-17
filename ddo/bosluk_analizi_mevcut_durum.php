<?php
require_once 'head.php';
require_once 'menu.php';
?>

<div class="content-wrapper">
    <div class="row">

        <div class="col-md-12">
            <section class="content-header">
                <h3>
                    Mevcut Durum ve Boşluk Analizi
                </h3>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    <li class="active"> Varlık Gruplarına Yönelik Tedbir Uygulanabilirlik Durumu İşlemleri</li>
                </ol>
            </section>
            <section class="content">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                               <form method="post" action="bosluk_analizi_mevcut_durum.php">
                                   <div class="form-group">
                                       <label>Denetim Seçiniz</label>
                                       <select name="denetim" class="form-control select2">
                                           <option value="0">Seçiniz</option>
                                           <?php
                                           $basesql2='SELECT denetim.id,denetim.kurum_adi AS denetim_kurum,denetim.denetim_tarihi AS denetim_tarih FROM `denetim` WHERE denetim.durum=? AND denetim.id IN(SELECT varlik_grubu_tedbir.denetim_id FROM varlik_grubu_tedbir WHERE varlik_grubu_tedbir.durum=?)';
                                           $sorgu=$db->prepare($basesql2);
                                           $sorgu->execute(array(1,1));
                                           $datas=$sorgu->fetchAll(PDO::FETCH_ASSOC);
                                           if(count($datas)>0)
                                           {
                                               foreach ($datas as $data)
                                               {

                                                   if(isset($_POST["denetim"]))
                                                   {
                                                       $ek=$_POST["denetim"]==$data["id"] ? 'selected' :'';
                                                   }
                                                   else  if(isset($_GET["denetim"]))
                                                   {
                                                       $ek=$_GET["denetim"]==$data["id"] ? 'selected' :'';
                                                   }
                                                   echo '<option value="'.$data["id"].'" '.$ek.'>'.$data["denetim_tarih"].' '.$data["denetim_kurum"].'</option>';
                                               }
                                           }
                                           ?>
                                       </select>
                                   </div>
                                   <div class="form-group">
                                       <input type="submit" class="btn btn-danger btn-sm" value="SEÇİNİZ" name="sec">
                                   </div>
                               </form>
                            </div>
                            <div class="col-md-12">
                                <?php


                                $denetim_id=0;
                                if(isset($_POST["denetim"]) && !empty($_POST["denetim"]))
                                {
                                    $denetim_id=$_POST["denetim"];
                                }
                                if(isset($_GET["denetim"]) && !empty($_GET["denetim"]))
                                {
                                    $denetim_id=$_GET["denetim"];
                                }

                                $search=0;
                                $or_search_datas=null;
                                if(isset($_GET["search"]) && !empty($_GET["search"]))
                                {
                                    $search=$_GET["search"];
                                    $or_search_datas[]=array('varlik_ana_grup.adi','LIKE','%'.$search.'%');
                                    $or_search_datas[]=array('varlik_ana_grup.baslik_no','LIKE','%'.$search.'%');
                                    $or_search_datas[]=array('varlik_alt_gruplari.grup_no','LIKE','%'.$search.'%');
                                    $or_search_datas[]=array('varlik_alt_gruplari.grup_adi','LIKE','%'.$search.'%');
                                }

                                $start=0;
                                $length=20;
                                if(isset($_GET["start"]) && is_numeric($_GET["start"]))
                                {
                                    $start=$_GET["start"];
                                }

                                require_once 'Bosluk_Analizi_Datatable.php';
                                $table=new Bosluk_Analizi_Datatable($start,$search,$denetim_id,$or_search_datas);
                                $tablo_html=$table->tablo_olustur();
                                if($tablo_html!='')
                                {
                                    ?>
                                    <form method="get" id="search_form" action="bosluk_analizi_mevcut_durum.php">
                                        <input type="hidden" name="denetim" value="<?php echo $denetim_id;?>">
                                        <input type="hidden" name="start" value="<?php echo $start;?>">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Ara</label>
                                                    <input type="search" name="search" value="<?php echo isset($_GET["search"]) ? $_GET["search"] :'';?>">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-primary btn-sm" value="ARA" name="ara">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                <?php
                                    echo $tablo_html;
                                    echo $table->paginate_olustur();
                                }
                                ?>

                            </div>
                        </div>

                    </div>

                </div>

            </section>


        </div>


    </div>
    <!-- /.content -->
</div>
<script>

$('#arama_formu').submit(function(e){
   e.preventDefault();
   $.ajax({
      type:'POST',
      url:'ajaxislemler.php?denetime_atanan_varlik_gruplari_getir',
      data: $('#arama_formu').serialize(),
       success:function (data){
        $('#data_alani').html(data);
       }
   });
});





</script>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>


    function degistir(a)
    {
        $.ajax({
            url:'ajaxislemler.php?islem=altgrupgetir2',
            type:'POST',
            data:'id='+a,
            success:function(e){
                $("#varlik_grubu").html(e);
            }
        });
    }

    $('#arama_btn').click(function ()
    {
        $.ajax({
            url:'ajaxislemler.php?islem=denetime_atanan_varlik_gruplari_getir',
            type:'POST',
            data:'search='+$('#search').val(),
            success:function(e){
                $("#data_alani").html(e);
            }
        });
    });
</script>

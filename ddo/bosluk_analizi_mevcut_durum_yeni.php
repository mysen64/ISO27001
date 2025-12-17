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
                                <form action="<?php $_SERVER['REQUEST_URI'];?>" method="post" id="secim_form">
                                    <div class="form-group">
                                        <label>Denetim Seçiniz:</label>
                                        <select name="denetim" id="denetim" class="form-control select2">
                                            <?php
                                            $denetim_liste=$db->listele("denetim","*","durum=?",array(1));
                                            if(count($denetim_liste)>0)
                                            {

                                                foreach ($denetim_liste as $dntm_blg)
                                                {
                                                    echo '<option value="'.$dntm_blg["id"].'">'.tarih_cevir($dntm_blg["denetim_tarihi"]).'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Varlık Ana Grubu Seçiniz:</label>
                                        <select name="varlik_anagrubu" id="varlik_anagrubu" onchange="degistir($(this).val())" class="form-control select2">
                                            <?php
                                            $varlik_ana_grup_liste=$db->listele("varlik_ana_grup","*","durum=?",array(1));
                                            if(count($varlik_ana_grup_liste)>0)
                                            {

                                                foreach ($varlik_ana_grup_liste as $varlik_ana_grup_blg)
                                                {
                                                    echo '<option value="'.$varlik_ana_grup_blg["id"].'">'.$varlik_ana_grup_blg["baslik_no"].' '.$varlik_ana_grup_blg["adi"].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Varlık Grubu Seçiniz:</label>
                                        <select name="varlik_grubu" id="varlik_grubu" class="form-control select2">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input type="submit" id="sec" class=" btn btn-primary btn-block" name="sec" value="Seçiniz">
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-12" id="data_alani">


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

$('#secim_form').submit(function(e){
   e.preventDefault();
   $.ajax({
      type:'POST',
      url:'ajaxislemler.php?varlik_grubuna_atanan_tedbirleri_getir',
      data: $('#secim_form').serialize(),
       success:function (data){
        $('#data_alani').html(data);
       }
   });
});

    $(document).ready(function() {
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=bosluk_analizi",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'denetim_tarihi'},
                    {data: 'grup_no'}



                ],
            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var grupblg = row.grup_no+' '+ row.grup_adi;
                            var html = `${grupblg}`;
                            return html;
                        }, targets: 2
                    },

                    {
                        render: function (data, type, row) {
                            var denetim_id = row.denetim_id;
                            var grup_id = row.grup_id;
                            var html = ` <button onclick='degerlendirmesil("${denetim_id}","${grup_id}")' class="btn btn-error btn-sm"> Sil</button>`;
                            return html;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var denetim_id = row.denetim_id;
                            var grup_id = row.grup_id;
                            var html = ` <button onclick='dosyaindir("${denetim_id}","${grup_id}")'  class="btn btn-info btn-sm"> İndir</button>`;
                            return html;
                        }, targets: 4
                    }


                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });



</script>
<?php
require_once 'footer.php';
require_once 'foot.php';
?>


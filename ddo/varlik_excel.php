<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık İşlemleri
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active"> Varlık Ekleme Alanı</li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <?php
                            $sonucc=$db->guncelle("varlik_bilgi","durum=?",array(0,0),"id>?");
                                $s=0;
                                do{
                                    $dosya_ismi=uniqid().'.txt';
                                    $dosya_kontrol_dizi=glob("oranlar/".$dosya_ismi);
                                    if($dosya_kontrol_dizi==0)
                                    {
                                        $s=1;
                                    }
                                }
                                while($s=0);
                                touch("oranlar/".$dosya_ismi);
                                ?>
                                <form id="excel_form" action="<?php $_SERVER['REQUEST_URI'];?>" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="dosya_okuma_ismi" id="dosya_okuma_ismi" value="oranlar/<?php echo $dosya_ismi;?>">
                                    <div class="form-group">
                                        <label>Şablon Seçiniz</label>
                                        <select name="sablon" class="form-control select">
                                            <option value="1">Donanım Varlık Envanteri</option>
                                            <option value="2">Yazılım Varlık Envanteri</option>
                                            <option value="3">Personel Varlık Envanteri</option>
                                            <option value="4">Fiziksel Varlık Envanteri</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Dosya Seçiniz</label>
                                        <input type="file" id="excel_dosya" name="excel_dosya" class="form-control" placeholder="">
                                    </div>
                                    <div class="form-group">
                                        <button  type="submit" id="varlik_ekle" name="varlik_ekle" class=" btn btn-primary btn-block">Yükle</button>
                                    </div>
                                    <div id="loading" style="align: center">

                                    </div>
                                    <div id="err"></div>
                                    <div id="durum"></div>
                                </form>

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

    $(document).ready(function(){
        $("#durum").html("");
        $("#err").html("");
        $("#loading").html("");

        $("#excel_form").on('submit',(function(e) {
            e.preventDefault();

            $("#loading").html('<img src="dist/img/loading.gif"> <h4>Yükleniyor</h4>');
            var sss=setInterval(function() { $("#durum").load('oran_oku.php');},3000);
            $("#err").html('');
            $("#durum").html("");

            var datform=new FormData(this);
            $.ajax({
                url: "ajaxislemler.php?islem=excel_kontrol",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {

                    if(data.trim()==1)
                    {
                        $.ajax({
                            url: "ajaxislemler.php?islem=excel_varlik",
                            type: "POST",
                            data:  datform,
                            contentType: false,
                            cache: false,
                            processData:false,

                            success: function(data)
                            {
                                $("#excel_form")[0].reset();
                                $("#loading").html("<div class='alert alert-success'>Başarıyla varlıklar yüklendi</div>");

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
        $('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=varlik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'ana_grup_adi'},
                    {data:'grup_adi'},
                    {data:'varlik_id'},
                    {data:'varlik'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_guncelle&id=${idd}" class="btn btn-primary btn-sm"> Güncelle</a>`;

                            return html;
                        },targets:5
                    },
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=` <a href="varlik.php?islem=varlik_sil&id=${idd}" class="btn btn-danger btn-sm"> Sil</a>`;

                            return html;
                        },targets:6
                    },


                ]






        } );

    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>
<script>
    $(document).ready(function(){

        $("#ana_grup").change(function(){

            $.ajax({
                url:"ajaxislemler.php?islem=grupgetir",
                data:"ana_grup_id="+$("#ana_grup").val(),
                method:"POST",
                success:function(e)
                {
                    $("#grup").html(e);
                }

            })

        });

        $(".grupsil").click(function(){
            var x=$(this).attr("data-id");
            $("#groupsil_model").modal();
            $(".grupsilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=anagrup",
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
                    url:"sil.php?islem=altgrup",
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
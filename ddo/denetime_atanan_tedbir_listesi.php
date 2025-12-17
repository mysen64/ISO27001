<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlıklara Uygulanan Tedbirler Listesi
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>

                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <div class="row">
                                <table class="table table-bordered table-striped datatables">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Denetlenen Kurum</th>
                                        <th>Denetleme Tarihi</th>
                                        <th>Varlık Grup Denetim Dosyası İndir</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>



                        </div>

                    </div>

                </section>



            </div>

        </div>

</div>





<?php
require_once 'footer.php';
require_once 'foot.php';
?>
<script>
    $(document).ready(function(){


        $('.tarih').datepicker({
            format: 'dd-mm-yyyy',
            autoclose:true,
            language:'tr'
        });
        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=varlik_grubu_tedbirler",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'}

                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="excel-varlık_grubu-tedbir.php?id=${idd}" class="btn btn-success btn-sm"> <i class="fa  fa-file-excel-o "></i> İndir</a>`;;

                            return html;
                        }, targets: 3
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
        $("#denetim").change(function(){
            $("#varlik_ana_grubu").html("");
            $("#varlik_alt_grubu").html("");
            if($("#denetim").val()!="")
            {

                $.ajax({
                    url:'ajaxislemler.php?islem=denetim_ana_gruplari_getir' ,
                    type:'POST',
                    data:'denetim_id='+ $("#denetim").val(),
                    success:function(e){
                        $("#varlik_ana_grubu").html(e);
                        $("#varlik_alt_grubu").html("");
                    }
                });
            }

        });
        $("#varlik_ana_grubu").change(function(){
            $("#varlik_alt_grubu").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=varligi_olan_alt_grup_select' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu").val(),
                success:function(e){
                    $("#varlik_alt_grubu").html(e);
                }
            });
        });
        $("#varlik_ana_grubu2").change(function(){
            $("#varlik_alt_grubu2").html("");
            $.ajax({
                url:'ajaxislemler.php?islem=varligi_olan_alt_grup_select2' ,
                type:'POST',
                data:'ana_grup_id='+$("#varlik_ana_grubu2").val()+'&denetim_id='+$("#denetim2").val(),
                success:function(e){
                    $("#varlik_alt_grubu2").html(e);
                }
            });
        });
    });




</script>
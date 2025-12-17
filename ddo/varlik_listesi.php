<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Varlık Listesi
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                        <button type="button"  class="btn btn-danger" style="margin:10px;" id="toplusil">Toplu Sil</button>
                            <table class="table table-bordered table-striped datatables" id="tabel1">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Varlık Ana Grubu</th>
                                    <th>Varlık Grubu</th>
                                    <th>Varlık ID</th>
                                    <th>Varlık Adı</th>
                                </tr>
                                </thead>

                            </table>
                        </div>

                    </div>
                </section>

            </div>
        </div>
        <?php

    ?>



    <!-- /.content -->
</div>

<div class="modal fade" id="toplusil_model">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Silme İşlemi</h4>
            </div>
            <div class="modal-body">
                <p>Varlık envanterini Silmek İstiyor musunuz?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left silhayir" data-dismiss="modal">Hayır</button>
                <button type="button" class="btn btn-primary toplusilevet">Evet</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
                <p>Varlık Kategorisini Silmek İstiyor musunuz?</p>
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
$("#toplusil").click(function(){
        $("#toplusil_model").modal();
        
       
});

$(".toplusilevet").click(function(){
                $.ajax({
                    url:"sil.php?islem=varlik_envanter_toplu_ddo",
        
                    method:"POST",
                    success:function(e)
                    {
                      
                        $("#toplusil_model").modal('hide');
                        alert(e);
                            window.location.href="varlik_listesi.php";
                    

                    }

                })
            });



    $(document).ready(function(){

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
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );

    });


    $('.tarih').datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
        language:'tr'
    });

</script>

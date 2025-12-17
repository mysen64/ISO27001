<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>
    .modal-dialog {
        width: 250px;
    }
    .modal-header {
        background-color: #337AB7;
        padding:16px 16px;
        color:#FFF;
        border-bottom:2px dashed #337AB7;
    }
</style>
<div class="content-wrapper">


        <div class="row">
            <div class="col-md-12">

                <section class="content-header">
                    <h3>
                        Tedbir Listesi
                    </h3>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tedbir Grubu</th>
                                    <th>Tedbir No</th>
                                    <th>Tedbir Adı</th>
                                    <th>Tedbir Açıklaması</th>
                                    <th>Tedbir Seviyesi</th>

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



<div class="modal fade" id="loadingmodel">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">
                <div style="align:center;text-align: center;">
                    <img src="dist/img/loading.gif" width="200" height="auto">
                    <h4>Yükleniyor</h4>
                </div>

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
        $('.datatables').DataTable( {
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url:"fetch_data.php?islem=tedbir",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'baslik'},
                    {data:'tedbir_no'},
                    {data:'tedbir_adi'},
                    {data:'tedbir_aciklama'},
                    {data:'tedbir_seviyesi'},


                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=`${row.baslik_no} ${row.baslik}`;

                            return html;
                        },targets:1
                    }

                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]






        } );




    });




</script>

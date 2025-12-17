<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Ana Başlığı Listesi
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>

                    </ol>
                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <table class="table table-bordered table-striped datatables">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>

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
                url:"fetch_data.php?islem=tedbir_ana_baslik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'baslik_no'},
                    {data:'baslik_adi'}

                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        } );

    });



</script>
<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Tedbir Alt Başlığı Listesi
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
                                    <th>Ana Başlık</th>
                                    <th>Başlık No</th>
                                    <th>Başlık Adı</th>
                                    <th>Kritiklik Derecesi</th>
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
                url:"fetch_data.php?islem=tedbir_alt_baslik",
                type:"POST"

            },
            "columns":
                [
                    {data:'sira'},
                    {data:'baslik_adi'},
                    {data:'baslik_no'},
                    {data:'baslik'},
                    {data:'kritik_derecesi'}

                ],


            "columnDefs":
                [
                    {
                        render: function (data, type, row)
                        {
                            var idd=btoa(row.id);
                            var html=`${row.anabaslik_no} ${row.baslik_adi}`;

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
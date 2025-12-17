<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Bilgisi Listesi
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
                                    <th>Denetlenen Kurum</th>
                                    <th>Denetleyen Kurum Türü</th>
                                    <th>Denetleyen Kurum</th>
                                    <th>Denetleme Tarihi</th>

                                </tr>
                                </thead>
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
    $(document).ready(function(){

        $('.datatables').DataTable({
            language: {
                url: 'json/turkish.json'
            },
            "processing": true,
            "serverSide": true,
            "searching": true,
            "ajax": {
                url: "fetch_data.php?islem=denetim",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetleyen_turu'},
                    {data: 'denetleyen'},
                    {data: 'denetim_tarihi'}



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>
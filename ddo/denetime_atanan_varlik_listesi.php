<?php
require_once 'head.php';
require_once 'menu.php';
?>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetime Atanan Varlık Grupları Listesi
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
                                    <th>Denetleme Tarihi</th>
                                    <th>Varlık Ana Grubu</th>
                                    <th>Varlık Grubu Rolü</th>
                                    <th>Varlık Kritiklik Derecesi</th>
                                    <th>Varlık Sayısı</th>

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
                url: "fetch_data.php?islem=denetim_varlik",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'ana_grup_adi'},
                    {data: 'grup_adi'},
                    {data: 'kritik_derecesi'},
                    {data: 'toplam_varlik_sayisi'}



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>
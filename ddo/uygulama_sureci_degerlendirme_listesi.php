<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>

</style>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        UYGULAMA SÜRECİ ETKİNLİK DEĞERLENDİRME LİSTESİ
                    </h3>

                </section>
                <section class="content">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered table-striped datatables">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Denetlenen Kurum</th>
                                            <th>Denetleme Tarihi</th>
                                            <th>İndir</th>



                                        </tr>
                                        </thead>
                                    </table>
                                </div>

                            </div>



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
                url: "fetch_data.php?islem=uygulama_denetim",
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
                            var html =  ` <a href="denetim_uygulama_cevaplar.php?id=${idd}" class="btn btn-info btn-sm"> İndir</a>`;

                            return html;
                        }, targets: 3
                    }



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });
    });




</script>
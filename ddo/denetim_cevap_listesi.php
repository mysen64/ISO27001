<?php
require_once 'head.php';
require_once 'menu.php';
?>
<style>
    .swal-wide{
        width:850px !important;
        font-size: 16px!important;
    }
</style>
<div class="content-wrapper">

        <div class="row">
            <div class="col-md-12">
                <section class="content-header">
                    <h3>
                        Denetim Değerlendir
                    </h3>
                    <ol class="breadcrumb">
                        <li><a href="index.php"><i class="fa fa-dashboard"></i> Anasayfa</a></li>
                        <li class="active">  Denetim Değerlendirme  Alanı</li>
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
                                        <th>Bitme Oranı</th>
                                        <th>Denetim Değerlendirme Dosyası İndir</th>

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
                url: "fetch_data.php?islem=denetim_cevaplar",
                type: "POST"

            },
            "columns":
                [
                    {data: 'sira'},
                    {data: 'kurum_adi'},
                    {data: 'denetim_tarihi'},
                    {data: 'bitme_orani'}

                ],


            "columnDefs":
                [

                    {
                        render: function (data, type, row, meta) {

                            return type === 'display'
                                ? '<progress value="' + row.bitme_orani +'" max="100"></progress>'
                                : row.bitme_orani;
                        }, targets: 3
                    },
                    {
                        render: function (data, type, row) {
                            var idd = btoa(row.id);
                            var html =  ` <a href="denetim_cevaplar.php?id=${idd}" class="btn btn-success btn-sm"> <i class="fa  fa-file-excel-o "></i> İndir</a>`;

                            return html;
                        }, targets: 4
                    },



                ],
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]


        });

    });




</script>

</div>
<?php

$ayarlar_bilgi=$db->listele('ayarlar','*','durum=?',array(1));
if(count($ayarlar_bilgi)>0)
{
    echo $baslik=$ayarlar_bilgi[0]["kok_dizin"].'ddo/';
}
else
{
    $baslik='/ddo/';
}
?>
<script src="<?php echo $baslik;?>bower_components/jquery/dist/jquery.min.js"></script>


<script src="<?php echo $baslik;?>bower_components/jquery-ui/jquery-ui.min.js"></script>
<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo $baslik;?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script src="<?php echo $baslik;?>bower_components/raphael/raphael.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/morris.js/morris.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo $baslik;?>bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?php echo $baslik;?>plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo $baslik;?>plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo $baslik;?>bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo $baslik;?>bower_components/moment/min/moment.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="<?php echo $baslik;?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/bootstrap-datepicker/js/locales/bootstrap-datepicker.tr.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="<?php echo $baslik;?>bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo $baslik;?>bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo $baslik;?>dist/js/adminlte.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo $baslik;?>dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo $baslik;?>dist/js/demo.js"></script>
<script src="<?php echo $baslik;?>plugins/iCheck/icheck.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/select2/dist/js/select2.full.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/select2/dist/js/i18n/tr.js"></script>

<script type="text/javascript" src="<?php echo $baslik;?>src/jquery.tagsinput.js"></script>
<script src="<?php echo $baslik;?>plugins/input-mask/jquery.inputmask.js"></script>
<script src="<?php echo $baslik;?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="<?php echo $baslik;?>plugins/input-mask/jquery.inputmask.extensions.js"></script>

<script src="<?php echo $baslik;?>icheck/icheck.js"></script>

<script src="<?php echo $baslik;?>bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo $baslik;?>bower_components/fastclick/lib/fastclick.js"></script>
<script src="<?php echo $baslik;?>bower_components/month-picker/jquery.mtz.monthpicker.js"></script>
<script src="<?php echo $baslik;?>plugins/iCheck/icheck.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/ckeditor/ckeditor.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo $baslik;?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/JSZip-2.5.0/jszip.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/pdfmake-0.1.36/pdfmake.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/pdfmake-0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/DataTables-1.11.5/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/Buttons-2.2.2/js/dataTables.buttons.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/Buttons-2.2.2/js/buttons.html5.js"></script>
<script type="text/javascript" src="<?php echo $baslik;?>vendor_datatable/Buttons-2.2.2/js/buttons.print.js"></script>

<script src="<?php echo $baslik;?>bower_components/Flot/jquery.flot.js"></script>
<!-- FLOT RESIZE PLUGIN - allows the chart to redraw when the window is resized -->
<script src="<?php echo $baslik;?>bower_components/Flot/jquery.flot.resize.js"></script>
<!-- FLOT PIE PLUGIN - also used to draw donut charts -->
<script src="<?php echo $baslik;?>bower_components/Flot/jquery.flot.pie.js"></script>
<!-- FLOT CATEGORIES PLUGIN - Used to draw bar charts -->
<script src="<?php echo $baslik;?>bower_components/Flot/jquery.flot.categories.js"></script>

<script src="<?php echo $baslik;?>bower_components/jquery-knob/js/jquery.knob.js"></script>
<!-- Sparkline -->
<script src="<?php echo $baslik;?>bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>

<script src="<?php echo $baslik;?>bower_components/chart.js/Chart.js"></script>
<script src="<?php echo $baslik;?>bower_components/raphael/raphael.min.js"></script>
<script src="<?php echo $baslik;?>bower_components/morris.js/morris.min.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/dataTables.buttons.min.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/jszip.min.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/pdfmake.min.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/vfs_fonts.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/buttons.html5.min.js"></script>
<script src="<?php echo $baslik;?>vendor_datatable/buttons.print.min.js"></script>

<script>
    $("document").ready(function(){



        $("#bilg_kutu").hide();
        $('.select2').select2({
            language: "tr",
            dropdownAutoWidth : true,
            width: '100%'
        });
        $('.select3').select2({
            language: "tr"
        });
        $('.datepicker').datepicker({
            autoclose: true,
            language:"tr"
        });


        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass   : 'iradio_flat-green'
        })



    $(function () {
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('editor1');
        CKEDITOR.config.height=700;
        //bootstrap WYSIHTML5 - text editor
        $('.textarea').wysihtml5()
    })





    });



</script>
<script>
    $(document).ready(function(){

$(".tags_inpt").tagsInput(
    {
        'height':'100px',
        'width':'100%',
    }
);
        $('.date-pickerr').datepicker({
            autoclose: true,
            language:'tr',
            defaultDate:'',
            
        })
        $("#ana_kat").change(function(){

            $.ajax({

                url:'ajaxislemler.php?islem=alt_kat',
                type:'POST',
                data:'ust_kat_id='+$("#ana_kat").val(),
                dataType: 'JSON',
                success:function(response)
                {
                    $("#alt_kat").html("");
                    if(response!="0")
                    {
                        var len = response.length;
                        for(var i=0; i<len; i++){
                            var id = response[i].id;
                            var ad = response[i].ad;

                            var tr_str = '<option value="'+id+'">' +ad + '</option>';


                            $("#alt_kat").append(tr_str);
                        }
                    }

                }
            });
        });


        var count = 0;

        $('#user_dialog').dialog({
            autoOpen:false,
            width:400
        });

        $('#add').click(function(){
            $('#user_dialog').dialog('option', 'title', 'Add Data');
            $('#first_name').val('');
            $('#last_name').val('');
            $('#error_first_name').text('');
            $('#error_last_name').text('');
            $('#first_name').css('border-color', '');
            $('#last_name').css('border-color', '');
            $('#save').text('Save');
            $('#user_dialog').dialog('open');
        });

        $('#save').click(function(){
            var error_first_name = '';
            var error_last_name = '';
            var first_name = '';
            var last_name = '';
            if($('#first_name').val() == '')
            {
                error_first_name = 'First Name is required';
                $('#error_first_name').text(error_first_name);
                $('#first_name').css('border-color', '#cc0000');
                first_name = '';
            }
            else
            {
                error_first_name = '';
                $('#error_first_name').text(error_first_name);
                $('#first_name').css('border-color', '');
                first_name = $('#first_name').val();
            }
            if($('#last_name').val() == '')
            {
                error_last_name = 'Last Name is required';
                $('#error_last_name').text(error_last_name);
                $('#last_name').css('border-color', '#cc0000');
                last_name = '';
            }
            else
            {
                error_last_name = '';
                $('#error_last_name').text(error_last_name);
                $('#last_name').css('border-color', '');
                last_name = $('#last_name').val();
            }
            if(error_first_name != '' || error_last_name != '')
            {
                return false;
            }
            else
            {
                if($('#save').text() == 'Save')
                {
                    count = count + 1;
                    output = '<tr id="row_'+count+'">';
                    output += '<td>'+first_name+' <input type="hidden" name="hidden_first_name[]" id="first_name'+count+'" class="first_name" value="'+first_name+'" /></td>';
                    output += '<td>'+last_name+' <input type="hidden" name="hidden_last_name[]" id="last_name'+count+'" value="'+last_name+'" /></td>';
                    output += '<td><button type="button" name="view_details" class="btn btn-warning btn-xs view_details" id="'+count+'">View</button></td>';
                    output += '<td><button type="button" name="remove_details" class="btn btn-danger btn-xs remove_details" id="'+count+'">Remove</button></td>';
                    output += '</tr>';
                    $('#user_data').append(output);
                }
                else
                {
                    var row_id = $('#hidden_row_id').val();
                    output = '<td>'+first_name+' <input type="hidden" name="hidden_first_name[]" id="first_name'+row_id+'" class="first_name" value="'+first_name+'" /></td>';
                    output += '<td>'+last_name+' <input type="hidden" name="hidden_last_name[]" id="last_name'+row_id+'" value="'+last_name+'" /></td>';
                    output += '<td><button type="button" name="view_details" class="btn btn-warning btn-xs view_details" id="'+row_id+'">View</button></td>';
                    output += '<td><button type="button" name="remove_details" class="btn btn-danger btn-xs remove_details" id="'+row_id+'">Remove</button></td>';
                    $('#row_'+row_id+'').html(output);
                }

                $('#user_dialog').dialog('close');
            }
        });

        $(document).on('click', '.view_details', function(){
            var row_id = $(this).attr("id");
            var first_name = $('#first_name'+row_id+'').val();
            var last_name = $('#last_name'+row_id+'').val();
            $('#first_name').val(first_name);
            $('#last_name').val(last_name);
            $('#save').text('Edit');
            $('#hidden_row_id').val(row_id);
            $('#user_dialog').dialog('option', 'title', 'Edit Data');
            $('#user_dialog').dialog('open');
        });

        $(document).on('click', '.remove_details', function(){
            var row_id = $(this).attr("id");
            if(confirm("Are you sure you want to remove this row data?"))
            {
                $('#row_'+row_id+'').remove();
            }
            else
            {
                return false;
            }
        });

        $('#action_alert').dialog({
            autoOpen:false
        });

        $('#user_form').on('submit', function(event){
            event.preventDefault();
            var count_data = 0;
            $('.first_name').each(function(){
                count_data = count_data + 1;
            });
            if(count_data > 0)
            {
                var form_data = $(this).serialize();
                $.ajax({
                    url:"insert.php",
                    method:"POST",
                    data:form_data,
                    success:function(data)
                    {
                        $('#user_data').find("tr:gt(0)").remove();
                        $('#action_alert').html('<p>Data Inserted Successfully</p>');
                        $('#action_alert').dialog('open');
                    }
                })
            }
            else
            {
                $('#action_alert').html('<p>Please Add atleast one data</p>');
                $('#action_alert').dialog('open');
            }
        });

    });
    function generatePassword() {
        var length = 3,
            length_capital = 3,
            length_special = 1,
            length_number = 1,
            charset = "abcdefghijklmnopqrstuvwxyz",
            charset_capital="ABCDEFGHIJKLMNOPQRSTUVWXYZ",
            charset_number="0123456789",
            charset_special=",-.!",
            retVal = "",
            retVal_capital = "",
            retVal_special = "";
        for (var i = 0, n = charset.length; i < length; ++i) {
            retVal += charset.charAt(Math.floor(Math.random() * n));
        }
        for (var i = 0, n = charset_capital.length; i < length_capital; ++i) {
            retVal_capital += charset_capital.charAt(Math.floor(Math.random() * n));
        }
        for (var i = 0, n = charset_special.length; i < length_special; ++i) {
            retVal_special += charset_special.charAt(Math.floor(Math.random() * n));
        }
        for (var i = 0, n = charset_number.length; i < length_number; ++i) {
            retVal_special += charset_number.charAt(Math.floor(Math.random() * n));
        }
        return retVal+retVal_capital+retVal_special;
    }

</script>
<script>
    function UpperKelimeler( str )
    {


            var j = str.charAt(0).toUpperCase();
            var metin=j + str.substr(1).toLowerCase();

        return metin;
    }
    $("document").ready(function(){
        $('.ilkkelimebuyuk').focusout(function(){
            var yeni_kelime=UpperKelimeler($(this).val());
            $(this).val(yeni_kelime);


        });
    });
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
        checkboxClass: 'icheckbox_minimal-red',
        radioClass   : 'iradio_minimal-red'
    });

</script>
</body>
</html>
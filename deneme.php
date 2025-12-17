<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
<?php
require_once 'genel.php';
?>

<?php

?>
<div class="row">
    <input type="hidden" id="order" value="id DESC">
    <input type="hidden" id="start" value="0">
    <input type="hidden" id="search" value="">
    <div class="col-md-3">
        <select id="birim_id" class="form-control search_select">
            <option value="0">Birim Seçiniz</option>
            <?php
     $birimler=$db->listele("birim","*","durum=?",array(1));
     if(count($birimler)>0)
     {
         foreach($birimler as $birim)
         {
             echo '<option value="'.$birim["id"].'">'.$birim["adi"].'</option>';
         }
     }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select id="surec_id" class="form-control search_select">
            <option value="0">Süreç Seçiniz</option>
            <?php
            $surecler=$db->listele("surec","*","durum=?",array(1));
            if(count($surecler)>0)
            {
                foreach($surecler as $surec)
                {
                    echo '<option value="'.$surec["id"].'">'.$surec["surec"].'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select id="risk" class="form-control search_select">
            <option value="0">Risk Seçiniz</option>
            <?php
            $riskler=$db->listele("risk_tanimlama","risk","durum=? GROUP BY risk",array(1));
            if(count($riskler)>0)
            {
                foreach($riskler as $risk)
                {
                    echo '<option value="'.$risk["risk"].'">'.$risk["risk"].'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select id="risk_derecesi" class="form-control search_select">
            <option value="0">Risk Dercesi Seçiniz</option>
            <?php
            $risk_derecesi=$db->listele("risk_tanimlama","risk_derecesi","durum=? GROUP BY risk_derecesi",array(1));
            if(count($risk_derecesi)>0)
            {
                foreach($risk_derecesi as $risk)
                {
                    echo '<option value="'.$risk["risk_derecesi"].'">'.$risk["risk_derecesi"].'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select id="risk_tespit_tarihi" class="form-control search_select">
            <option value="0">Risk Tespit Tarihi Seçiniz</option>
            <?php
            $risk_tespit_tarihi=$db->listele("risk_tanimlama","risk_tespit_tarihi","durum=? GROUP BY risk_tespit_tarihi",array(1));
            if(count($risk_tespit_tarihi)>0)
            {
                foreach($risk_tespit_tarihi as $risk)
                {
                    echo '<option value="'.$risk["risk_tespit_tarihi"].'">'.tarih_cevir($risk["risk_tespit_tarihi"]).'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select id="risk_sinifi" class="form-control search_select">
            <option value="0">Risk Sınıfı Seçiniz</option>
            <option value="Operasyonel">Operasyonel</option>
            <option value="Yönetimsel">Yönetimsel</option>
        </select>
    </div>
</div>
<table class="table table-bordered table-striped">
    <thead>
    <tr>
        <th>Sıra <i class="fa fa-arrow-down sirala" v-data="id DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="id ASC"></i></th>
        <th>Birim <i class="fa fa-arrow-down sirala" v-data="risk_tanimlama.birim_id DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_tanimlama.birim_id ASC"></i></th>
        <th>Süreç <i class="fa fa-arrow-down sirala" v-data="risk_tanimlama.surec_id DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_tanimlama.surec_id ASC"></i></th>
        <th>Risk Tespit Tarihi <i class="fa fa-arrow-down sirala" v-data="risk_tespit_tarihi DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_tespit_tarihi ASC"></i></th>
        <th>Risk <i class="fa fa-arrow-down sirala" v-data="risk DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk ASC"></i></th>
        <th>Risk Sorusu <i class="fa fa-arrow-down sirala" v-data="risk_sorusu DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_sorusu ASC"></i></th>
        <th>Risk Sınıfı <i class="fa fa-arrow-down sirala" v-data="risk_sinifi DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_sinifi ASC"></i></th>
        <th>Varlık Değeri <i class="fa fa-arrow-down sirala" v-data="varlik_degeri DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="varlik_degeri ASC"></i></th>
        <th>Risk Derecesi <i class="fa fa-arrow-down sirala" v-data="risk_derecesi DESC"></i>  <i class="fa fa-arrow-up sirala " v-data="risk_derecesi ASC"></i></th>
    </tr>
    </thead>
    <tbody id="tablo_alani">

    </tbody>
</table>
<div id="toplam"></div>
<div id="pagination_area"></div>

</body>
</html>
<script>
function getir(start,order,durum,birim_id,surec_id,risk_sinifi,risk,risk_derecesi,tespit_tarihi)
{
    $.ajax({
        url:'ajaxislemler.php?islem=deneme',
        type:'POST',
        dataType :'json',
        data:'start='+start+'&order='+order+'&durum='+durum+'&birim_id='+birim_id+'&surec_id='+surec_id+'&risk_sinifi='+risk_sinifi+'&risk='+risk+'&risk_derecesi='+risk_derecesi+'&tespit_tarihi='+tespit_tarihi,
        cache: false,
        success:function(response)
        {
            $('#tablo_alani').html(response.tablo);
            $('#toplam').html('Toplam:'+response.toplam+' Bulunan:'+response.toplam_searchsonrasi);
            $('#pagination_area').html(response.pagination);
        }
    });
}
    $('document').ready(function(){

        getir(0,' id ASC ',1,"0","0","0","0","0","0");
    });


    $('.search_select').change(function(ee){
        getir(0,' id ASC ',1,$('#birim_id').val(),$('#surec_id').val(),$('#risk_sinifi').val(),$('#risk').val(),$('#risk_derecesi').val(),$('#risk_tespit_tarihi').val());
    });
    $('.sirala').click(function(){
        $('.sirala').each(function(){
            $(this).css('color','black');
        });
        $(this).css('color','red');
        getir(0,$(this).attr('v-data'),1,$('#birim_id').val(),$('#surec_id').val(),$('#risk_sinifi').val(),$('#risk').val(),$('#risk_derecesi').val(),$('#risk_tespit_tarihi').val());

    });


</script>
<?php
/*require_once 'Ldap.php';

$ldap=new Ldap('ldap://ldap.forumsys.com','dc=example,dc=com','cn=read-only-admin,dc=example,dc=com','password','uid');
$ds=$ldap->connect();
if($ds)
{
    $ldap->bind($ds);

    $datas=$ldap->search($ds,"(uid=*)");
    if($datas['count']>0)
    {
       print_r($datas);
    }
    else
    {
        echo 'Bulunamadı';
    }

 echo  $ldap->auth_first_search($ds,'newton','password');
}
else
{
    echo 'hata';
}*/



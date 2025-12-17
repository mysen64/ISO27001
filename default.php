<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BGYS Web Panel Girişi</title>


    <link rel="icon" type="image/png" href="login_default/images/icons/favicon.ico"/>

    <link rel="stylesheet" type="text/css" href="login_default/vendor/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="login_default/fonts/font-awesome-4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" type="text/css" href="login_default/vendor/animate/animate.css">

    <link rel="stylesheet" type="text/css" href="login_default/vendor/css-hamburgers/hamburgers.min.css">

    <link rel="stylesheet" type="text/css" href="login_default/vendor/select2/select2.min.css">

    <link rel="stylesheet" type="text/css" href="login_default/css/util.css">
    <link rel="stylesheet" type="text/css" href="login_default/css/main.css">

</head>
<body>
<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">
            <div class="login100-pic js-tilt" data-tilt>
                <img src="dist/img/firma_logo/logo4.png" alt="IMG" style="width: 100%;height: auto">
            </div>

            <form class="login100-form validate-form" method="POST">
                <span class="login100-form-title2"> TC Ticaret Bakanlığı</span>
                <span class="login100-form-title">
						Bilgi Güvenliği Yönetim Sistemi Web Panel Girişi
					</span>

                <div class="wrap-input100 validate-input" data-validate = "Geçersiz mail adresi">
                    <input class="input100" type="text" id="mail" name="email" placeholder="Kullanıcı Adınız">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
                </div>
                <div class="wrap-input100 validate-input" data-validate = "Şifre zorunlu alandır">
                    <input class="input100" type="password" id="pass" name="pass" placeholder="Şifre">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
                </div>


                <div class="error_area" id="rslt">

                </div>
                <div class="container-login100-form-btn">
                    <button class="login100-form-btn" id="login_btn" type="button">
                        Giriş Yap
                    </button>
                </div>


            </form>
        </div>
    </div>
</div>


<script src="login_default/vendor/jquery/jquery-3.2.1.min.js"></script>

<script src="login_default/vendor/bootstrap/js/popper.js"></script>
<script src="login_default/vendor/bootstrap/js/bootstrap.min.js"></script>

<script src="login_default/vendor/select2/select2.min.js"></script>

<script src="login_default/vendor/tilt/tilt.jquery.min.js"></script>
<script >
    $('.js-tilt').tilt({
        scale: 1.1
    })
</script>

<script src="login_default/js/main.js"></script>
<script>
    $("#login_btn").click(function(e){
        $.ajax({

            url:"login_ajax.php?islem=ldap_auth",
            type:"POST",
            data:"mail="+$("#mail").val()+"&pass="+$("#pass").val(),
            beforeSend:function()
            {
                $("#rslt").html('<h3>Kullanıcı Bilgileri Kontrol ediliyor.</h3>');
            },
            success:function(e){
                if(e.trim()=="1")
                {
                    window.location.href="admin_index.php";
                }
                else if(e.trim()=="2")
                {

                    window.location.href="kullanici_index.php";
                }
                else
                {
                    $("#rslt").html(e.trim());

                }
            }
        });
    })
</script>
</body>
</html>

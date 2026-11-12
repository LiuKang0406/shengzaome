
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="/Static/Admin/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="/Static/Admin/css/components.css">
    <link rel="stylesheet" href="/Static/Admin/css/layout.css">
    <script src="/Static/Admin/js/JQuery2.1.4.js"></script>
    <script src="/Static/Admin/js/JQuery.plugins.js"></script>
    <script src="/Static/Admin/js/Admin.js"></script>
</head>

<body>
    <div id="login">
        <form action="<?php echo e(route('login.login_verification')); ?>" method="POST" id="getform">
            <div class="center">
                <?php echo csrf_field(); ?>
                <dl>
                    <dt><img src="/Static/Admin/imgs/newai.png" width="50" alt=""></dt>
                    <dd><input type="text" name="username" maxlength="20" placeholder="请输入账号"></dd>
                    <dd><input type="password" name="password" maxlength="20" placeholder="请输入密码"></dd>
                    <dd><button id="login-btn">登录</button></dd>
                    <dd class="binfo">新一代AI内容管理系统V1.0</dd>
                </dl>
            </div>
        </form>
    </div>
    <script>
        $('#login-btn').click(function(event){
            event.preventDefault();
            var data=$('#getform').serializeObject();
            if(data.username==''){
                $.fn.alertshoweasy({
                    title: '账号必须填写',
                    icon: "fa fa-warning"
                });
                return false;
            }
            if(data.password==''){
                $.fn.alertshoweasy({
                    title: '密码必须填写',
                    icon: "fa fa-warning"
                });
                return false;
            }
            var obj={};
                obj.url="<?php echo e(route('login.login_verification')); ?>";
                obj.param= data;
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                ajaxPostSuccessReload(obj);
        })
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/Desktop/英文官网/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/Login/Login.blade.php ENDPATH**/ ?>
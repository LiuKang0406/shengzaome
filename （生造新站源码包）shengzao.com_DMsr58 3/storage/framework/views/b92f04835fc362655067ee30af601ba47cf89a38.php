<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">管理员列表</li>
        </ol>
        <?php if(session('administrators')->type==0): ?>
        <div class="display-flex mb-10">
            <button class="button-green button-2x" title="创建管理员" data-modelstatic="model" data-modelid="1"><i class="fa fa-user-plus"></i></button>
        </div>
        <?php endif; ?>
        
        <div class="mb-10">
            <table class="table table-fixed">
                    <tr>
                        <th width="60" class="th40px">ID</th>
                        <th>登录账号</th>
                        <th>笔名</th>
                        <th>类型</th>
                        <th>状态</th>
                        <th>创建时间</th>
                        <th>操作</th>
                    </tr>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($item->id); ?></td>
                            <td><?php echo e($item->username); ?></td>
                            <td><?php echo e($item->writer); ?></td>
                            <td>
                                <?php if($item->type=='0'): ?>
                                <span class="ftc-green">超级管理员</span>
                                <?php elseif($item->type=='1'): ?>
                                <span>普通管理员</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item->state=='1'): ?>
                                <span>正常</span>
                                <?php elseif($item->state=='0'): ?>
                                <span  class="ftc-red">禁用</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->created_at); ?></td>
                            <td>
                                <div class="display-flex">
                                    <?php if(session('administrators')->type=='0' || ($item->id==session('administrators')->id)): ?>
                                        <a href="javascript:;" class="button-green button edituser" data-id="<?php echo e($item->id); ?>"><i class="fa fa-edit"></i></a>
                                        <a href="javascript:;" class="button-yellow button editpwd" data-id="<?php echo e($item->id); ?>"><i class="fa fa-user-circle"></i></a>
                                    <?php endif; ?>
                                    
                                    <?php if(session('administrators')->type=='0' && ($item->id!=session('administrators')->id)): ?>
                                        <a href="javascript:;" class="button-red button delthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-trash-o"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>
    </div>


    
    <div class="win-background" data-model="hide" data-modelbox="1">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-warning"></i><em>创建管理员</em>
                    </div>
                    <span data-cancel="btn"><i class="fa fa-times"></i></span>
                </div>
                <form id="getForm">
                <div class="body">

                    <div class="input-col">
                        <label>
                            <span><small class="required">*</small>登录账号（账号只能是数字字母混合）</span>
                            <input type="text" class="input" placeholder="请输入" name="username" maxlength="20">
                        </label>
                    </div>

                    <div class="input-col">
                        <label>
                            <span><small class="required">*</small>密码（密码最少5位）</span>
                            <input type="text" class="input" placeholder="请输入" name="password">
                        </label>
                    </div>

                    <div class="input-col">
                        <label>
                            <span><small class="required">*</small>笔名</span>
                            <input type="text" class="input" placeholder="请输入" name="writer" maxlength="10">
                        </label>
                    </div>

                    <div class="input-col">
                        <label>
                            <span><small class="required">*</small>状态</span>
                            <div class="check-radio-box">
                                <label class="input-radio mr-10"><input type="radio" name="state" value="1" checked><em></em><span>正常</span></label>
                                <label class="input-radio mr-10"><input type="radio" name="state" value="0"><em></em><span>禁用</span></label>
                            </div>
                        </label>
                    </div>

                </div>
                <div class="footer">
                    <span class="button-2x button-red" id="save">确定</span>
                    <span class="button-2x button-grey" data-cancel="btn">取消</span>
                </div>
                </form>
            </div>
        </div>
    </div>
    


    
    <div class="win-background" style="display: none" id="edituser">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-warning"></i><em>修改管理员基本信息</em>
                    </div>
                    <span id="cancel-btn-span"><i class="fa fa-times"></i></span>
                </div>
                <form id="getForm2">
                    <div class="body" id="edituerbox">


                    </div>
                    <div class="footer">
                        <span class="button-2x button-red" id="save2">确定</span>
                        <span class="button-2x button-grey" id="cancel-btn">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    

    <script>
        $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您真的要删除当前这个管理员吗",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('administrators.administrators_delete_one')); ?>";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
         })

        $('#save').click(function(event){
            event.preventDefault();
            var obj={};
            obj.url="<?php echo e(route('administrators.administrators_create')); ?>";
            obj.param= $('#getForm').serializeObject();
            obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
            if(obj.param.username.length>20 || obj.param.username.length<5){
                $.fn.alertshoweasy({
                    title: '登录账号最少5位，最多20位',
                    icon: "fa fa-warning"
                });
                return false;
            }
            
            if(obj.param.password.length<5){
                $.fn.alertshoweasy({
                    title: '密码最少5位',
                    icon: "fa fa-warning"
                });
                return false;
            }
            
            if(obj.param.writer.trim()==''){
                $.fn.alertshoweasy({
                    title: '笔名不能为空',
                    icon: "fa fa-warning"
                });
                return false;
            }
            ajaxPostSuccessReload(obj);
        })

        // 修改账号
        // 1、自己不能修改自己的状态 2、超级管理员可以修改别人的登录状态但是不能修改自己的状态
        var thisuserid="<?php echo e(session('administrators')->id); ?>"; 
        var thisusertype="<?php echo e(session('administrators')->type); ?>";  
        $('.edituser').click(function(){
            $id=$(this).attr('data-id');
            $.fn.lodingtip(true);
            $.get("<?php echo e(route('administrators.administrators_userinfo')); ?>", { id: $id },
                    function(json){
                        $.fn.lodingtip(false);
                        // 是超级管理员 但不是自己
                        if(thisusertype=='0' && thisuserid!=json.id){
                            var html=`
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>登录账号（账号只能是数字字母混合）</span>
                                    <input type="text" class="input" placeholder="请输入" value="${json.username}" name="username" maxlength="20">
                                </label>
                            </div>
                            <input name="id" type="hidden" value="${json.id}">
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>笔名</span>
                                    <input type="text" class="input" placeholder="请输入" value="${json.writer}" name="writer" maxlength="20">
                                </label>
                            </div>

                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>状态</span>
                                    <div class="check-radio-box">
                                        <label class="input-radio mr-10"><input type="radio" name="state" value="1" ${json.state=='1'?'checked':''}><em></em><span>正常</span></label>
                                        <label class="input-radio mr-10"><input type="radio" name="state" value="0" ${json.state=='0'?'checked':''}><em></em><span>禁用</span></label>
                                    </div>
                                </label>
                            </div>
                            `;
                        }

                        if(thisuserid==json.id){
                            var html=`
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>登录账号（账号只能是数字字母混合）</span>
                                    <input type="text" class="input" placeholder="请输入" value="${json.username}" name="username" maxlength="20">
                                </label>
                            </div>
                            <input name="id" type="hidden" value="${json.id}">
                            <div class="input-col">
                                <label>
                                    <span><small class="required">*</small>笔名</span>
                                    <input type="text" class="input" placeholder="请输入" value="${json.writer}" name="writer" maxlength="20">
                                </label>
                            </div>
                            `;
                        }
                        
                        $('#edituerbox').html('').html(html);
                        $('#edituser').show();
                    }
            );
        })

        $("#cancel-btn-span,#cancel-btn").click(function(){
            $('#edituerbox').html('');
            $('#edituser').hide();
        })

        $('#save2').click(function(event){
                event.preventDefault();
                var obj={};
                obj.url="<?php echo e(route('administrators.administrators_update')); ?>";
                obj.param= $('#getForm2').serializeObject();
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                if(obj.param.username.length>20 || obj.param.username.length<5){
                    $.fn.alertshoweasy({
                        title: '登录账号最少5位，最多20位',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                if(obj.param.writer.trim()==''){
                    $.fn.alertshoweasy({
                        title: '笔名不能为空',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                ajaxPostSuccessReload(obj);
        })

        $('.editpwd').click(function(){
            $id=$(this).attr('data-id');
            $.fn.promptshow({
                title: "请输入新密码",
                type: 1, //1文本类型 2长文本textarea 三种
                icon: "fa fa-user-circle-o",
                width: "300px",
                value: "",
                theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                btninfo: ['确定', '取消']
            }, function (res) {
                var password = res.value;    // promp的值
                if(password<5){
                    $.fn.alertshoweasy({
                        title: '密码必须大于5位',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                var id = res.id;        // 关闭弹窗的回调ID
                var obj={};
                obj.url="<?php echo e(route('administrators.administrators_update_pwd')); ?>";
                obj.param= {
                    id:$id,
                    password:password
                };
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                ajaxPostSuccessReload(obj);
            }, function (res) {})
        })
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Administrators/Administrators.blade.php ENDPATH**/ ?>
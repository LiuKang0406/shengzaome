<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">会员管理</li>
        </ol>
        <div class="display-flex mb-10">
            <button class="button-green button-2x"  data-modelstatic="model" data-modelid="1"><i class="fa fa-user-circle-o"></i></button>
            <button class="button-red button-2x ml-10 delmember"><i class="fa fa-trash-o"></i></button>
            <form class="display-flex toolbox" method="get" action="<?php echo e(route('member.index')); ?>">
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name='key' value="<?php echo e($key['key']); ?>" placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部会员" href="<?php echo e(route('member.index')); ?>"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10">
            <table class="table table-fixed">
                <tbody>
                    <tr>
                        <th width="40" class="th40px">
                            <div class="display-flex">
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" type="checkbox" name="checkbox" id="checkall"><em></em>
                                </label>
                            </div>
                        </th>
                        <th width="60">ID</th>
                        <th>账号</th>
                        <th>手机</th>
                        <th>邮箱</th>
                        <th width="100">会员级别</th>
                        <th width="100">会员类型</th>
                        <th width="100">状态</th>
                        <th width="155">创建时间</th>
                        <th width="70">操作</th>
                    </tr>
                    <?php if($list->total()!=0): ?>
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="display-flex">
                                    <label class="input-checkbox-nowords">
                                        <input type="checkbox" name="id" class="area" value="<?php echo e($item->id); ?>"><em></em>
                                    </label>
                                </div>
                            </td>
                            <td><?php echo e($item->id); ?></td>
                            <td><?php echo e($item->username); ?></td>
                            <td><?php echo e($item->email); ?></td>
                            <td><?php echo e($item->tel); ?></td>
                            <td>
                                <?php if($item->rank=='1'): ?>
                                  <span>钻石会员</span>
                                <?php elseif($item->rank=='2'): ?>
                                  <span>高级会员</span>
                                <?php elseif($item->rank=='3'): ?>
                                  <span>普通会员</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item->item=='0'): ?>
                                  <span>系统会员</span>
                                <?php elseif($item->item=='1'): ?>
                                  <span>前台会员</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item->state=='0'): ?>
                                  <span class="ftc-red">禁用</span>
                                <?php elseif($item->state=='1'): ?>
                                  <span>正常</span>
                                <?php elseif($item->state=='2'): ?>
                                  <span class="ftc-yellow">未激活</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->created_at); ?></td>
                            <td>
                                <div class="display-flex">
                                    <a href="javascript:;" class="button-green button editthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-edit"></i></a>
                                    <a href="javascript:;" class="button-red button delthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-trash-o"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?> 
                    <tr>
                        <td colspan="10">
                            <div class="nodata">
                                很抱歉，目前暂无数据！
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="fenyes">
            <?php echo e($list->appends($key)->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>

    <div class="win-background" data-model="hide" data-modelbox="1">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-warning"></i><em>创建会员</em>
                    </div>
                    <span data-cancel="btn"><i class="fa fa-times"></i></span>
                </div>
                <form id="getForm">
                    <div class="body">
                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>会员账号（账号只能是数字字母混合）</span>
                                <input type="text" class="input" placeholder="请输入" name="username" maxlength="20">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>密码（密码最少5位）</span>
                                <input type="text" class="input" placeholder="请输入" name="password" maxlength="100">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>手机</span>
                                <input type="text" class="input tel" placeholder="请输入" name="tel" maxlength="12">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>邮箱</span>
                                <input type="email" class="input email" placeholder="请输入" name="email" maxlength="30">
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>会员状态</span>
                                <div class="check-radio-box">
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="1" checked><em></em><span>正常&emsp;&emsp;</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="0"><em></em><span>禁用&emsp;&emsp;</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="2"><em></em><span>未激活</span></label>
                                </div>
                            </label>
                        </div>

                        <div class="input-col">
                            <label>
                                <span>会员等级</span>
                                <div class="check-radio-box">
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="1" checked><em></em><span>钻石会员</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="2"><em></em><span>高级会员</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="3"><em></em><span>普通会员</span></label>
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
                    info:"您真的要删除当前这个会员吗",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('member.member_delete_one')); ?>";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
           })

           $('#save').click(function(){
                event.preventDefault();
                var obj={};
                obj.url="<?php echo e(route('member.member_create')); ?>";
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
                ajaxPostSuccessReload(obj);
           })


           // 批量删除
           var checkall= $('#checkall');
            checkall.click(function(){
                if(this.checked){   
                    $(".area").prop("checked", true);  
                }else{   
                    $(".area").prop("checked", false);
                } 
            })

           $('.delmember').click(function(){
                var param={ url:"<?php echo e(route('member.member_delete')); ?>" };
                state_update(param,'您是否真的要删除当前选中的这些会员吗?');
           })
           function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){  
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个单页选项",
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                var obj={
                    url:param.url,
                    headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
                    param:{id:id}
                };

                $.fn.inquire({
                    theme: ['red', 'white'], // 主题：white grey black blue green yellow red
                    title: "操作提示",
                    icon: "fa fa-warning",
                    info: info,
                    btninfo: ['确定', '取消']
                }, function () {
                    ajaxPostSuccessReload(obj);
                }, function (){})
            }


            $("#cancel-btn-span,#cancel-btn").click(function(){
                $('#edituerbox').html('');
                $('#edituser').hide();
            })

            $('.editthis').click(function(){
                $id=$(this).attr('data-id');
                $.fn.lodingtip(true);
                $.get("<?php echo e(route('member.member_userinfo')); ?>", { id: $id },
                    function(json){
                        $.fn.lodingtip(false);
                        // 是超级管理员 但不是自己
                        var html=`
                        <div class="input-col">
                            <label>
                                <span><small class="required">*</small>会员账号（账号只能是数字字母混合）</span>
                                <input type="text" class="input" placeholder="请输入" value="${json.username}" name="username" maxlength="20">
                            </label>
                        </div>
                        <input type="hidden" name="id" value="${json.id}">
                        <div class="input-col">
                            <label>
                                <span>密码（不填写的时候 默认不修改密码 填写则覆盖旧密码）</span>
                                <input type="text" class="input" placeholder="请输入" value="" name="password" maxlength="100">
                            </label>
                        </div>
                        <div class="input-col">
                            <label>
                                <span>手机</span>
                                <input type="text" class="input tel" placeholder="请输入" value="${json.tel==null?'':json.tel}" name="tel" maxlength="12">
                            </label>
                        </div>
                        <div class="input-col">
                            <label>
                                <span>邮箱</span>
                                <input type="email" class="input email" placeholder="请输入" value="${json.email==null?'':json.email}"  name="email" maxlength="30">
                            </label>
                        </div>
                        <div class="input-col">
                            <label>
                                <span>会员状态</span>
                                <div class="check-radio-box">
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="1" ${json.state=='1'?'checked':''}><em></em><span>正常&emsp;&emsp;</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="0" ${json.state=='0'?'checked':''}><em></em><span>禁用&emsp;&emsp;</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="state" value="2" ${json.state=='2'?'checked':''}><em></em><span>未激活</span></label>
                                </div>
                            </label>
                        </div>
                        <div class="input-col">
                            <label>
                                <span>会员等级</span>
                                <div class="check-radio-box">
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="1" ${json.rank=='1'?'checked':''}><em></em><span>钻石会员</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="2" ${json.rank=='2'?'checked':''}><em></em><span>高级会员</span></label>
                                    <label class="input-radio mr-10"><input type="radio" name="rank" value="3" ${json.rank=='3'?'checked':''}><em></em><span>普通会员</span></label>
                                </div>
                            </label>
                        </div>
                        `;
                        $('#edituerbox').html('').html(html);
                        $('#edituser').show();
                    }
                );
            })

            $('#save2').click(function(event){
                event.preventDefault();
                var obj={};
                obj.url="<?php echo e(route('member.member_update')); ?>";
                obj.param= $('#getForm2').serializeObject();
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                if(obj.param.username.length>20 || obj.param.username.length<5){
                    $.fn.alertshoweasy({
                        title: '会员账号最少5位，最多20位',
                        icon: "fa fa-warning"
                    });
                    return false;
                }
                ajaxPostSuccessReload(obj);
            })
    </script>
</body>

</html><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Member/Member.blade.php ENDPATH**/ ?>
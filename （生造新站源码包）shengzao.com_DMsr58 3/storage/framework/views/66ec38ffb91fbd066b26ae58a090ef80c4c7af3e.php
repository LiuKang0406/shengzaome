<!DOCTYPE html>
<html lang="en">

<head><?php echo $__env->make('Admin.System.Public.StyleJs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">留言列表</li>
        </ol>
        <div class="display-flex mb-10" >
            <button class="button-red button-2x delmessage"><i class="fa fa-trash-o"></i></button>
            <form class="display-flex toolbox" method="get" action="<?php echo e(route('message.message_search')); ?>">
                <select class="select-block ml-10" style="width: 200px;" name="read_state">
                    <option value="">查阅状态：请选择</option>
                    <option value="1" <?php echo e($paginate_parm['read_state']=='1'?'selected':""); ?>>已读</option>
                    <option value="0" <?php echo e($paginate_parm['read_state']=='0'?'selected':""); ?>>未读</option>
                </select>
                <input type="text" class="input input-border-grey dateico ml-10" style="width: 220px;" id="created_at" value="<?php echo e($paginate_parm['created_at']); ?>" name="created_at" readonly placeholder="请选择时间段">
                <input type="text" class="input input-border-grey ml-10" style="width: 220px;" name="key" maxlength="30"  value="<?php echo e($paginate_parm['key']); ?>"  placeholder="请输入关键词">
                <button class="button-green button-2x"><i class="fa fa-search"></i></button>
                <a class="button-gery button-2x ml-10" title="全部留言" href="<?php echo e(route('message.index')); ?>"><i class="fa fa-navicon"></i></a>
            </form>
        </div>
        <div class="mb-10" style="overflow-x: auto;">
            <table class="table table-fixed" style="min-width: 1720px;">
                <tbody>
                    <tr>
                        <th width="40" class="th40px">
                            <div class="display-flex">
                                <label class="input-checkbox-nowords">
                                    <input type="checkbox" type="checkbox" name="checkbox" id="checkall"><em></em>
                                </label>
                            </div>
                        </th>
                        <th width="55">ID</th>
                        <th width="90">姓名</th>
                        <th width="170">邮箱</th>
                        <th width="125">电话/WhatsApp</th>
                        <th width="80">国家</th>
                        <th width="140">公司</th>
                        <th width="120">型号</th>
                        <th width="70">数量</th>
                        <th width="90">标题</th>
                        <th width="200">来源页</th>
                        <th width="120">IP</th>
                        <th width="80">查阅状态</th>
                        <th width="120">跟进信息</th>
                        <th width="140">日期</th>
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
                            <td><?php echo e($item->name==''?'游客':$item->name); ?></td>
                            <td>
                                <?php if($item->email): ?>
                                    <a href="mailto:<?php echo e($item->email); ?>" title="<?php echo e($item->email); ?>"><?php echo e($item->email); ?></a>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->tel); ?></td>
                            <td><?php echo e($item->country); ?></td>
                            <td title="<?php echo e($item->company); ?>"><?php echo e($item->company); ?></td>
                            <td title="<?php echo e($item->product); ?>"><?php echo e($item->product); ?></td>
                            <td><?php echo e($item->quantity); ?></td>
                            <td><?php echo e($item->title); ?></td>
                            <td>
                                <?php if($item->source_url): ?>
                                    <a href="<?php echo e($item->source_url); ?>" target="_blank" rel="noopener" title="<?php echo e($item->source_url); ?>"><?php echo e($item->source_url); ?></a>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->ip); ?></td>
                            <td>
                                <?php if($item->read_state==0): ?>
                                    <span class="ftc-red">未读</span>
                                <?php elseif($item->read_state==1): ?>
                                    <span>已读</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($item->follower==''): ?>
                                    <span class="ftc-red">未分配跟进人</span>
                                <?php else: ?>
                                    <span>[已分配] 跟进人：<?php echo e($item->follower); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->created_at); ?></td>
                            <td>
                                <div class="display-flex">
                                    <a href="javascript:;"  class="button-blue button readthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-globe"></i></a>
                                    <a href="javascript:;" class="button-red button delthis" data-id="<?php echo e($item->id); ?>"><i class="fa fa-trash-o"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="16">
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
            <?php echo e($list->appends($paginate_parm)->links()); ?>

            <div class="fy">共<em><?php echo e($list->lastPage()); ?></em>页<em><?php echo e($list->total()); ?></em>条</div>
        </div>
    </div>

    
    <div class="win-background" style="display: none" id="readmessage">
        <div class="innerbox">
            <div class="modelbox">
                <div class="header">
                    <div class="titlebox">
                        <i class="fa fa-warning"></i><em>查阅留言</em>
                    </div>
                    <span id="cancel-btn-span"><i class="fa fa-times"></i></span>
                </div>
                <form id="getForm2">
                    <div class="body" id="readmessagebox"></div>
                    <div class="footer">
                        <span class="button-2x button-red" id="save2">确定</span>
                        <span class="button-2x button-grey" id="cancel-btn">取消</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    


    <script>
            laydate.render({
                elem: '#created_at',
                theme: '#0ba360',
                range: '到'
            });

            $('.delthis').click(function(){
                var id=$(this).attr('data-id');
                $.fn.inquire({
                    theme:['red','white'], // 主题：white grey black blue green yellow red
                    title:"操作提示",
                    icon:"fa fa-warning",
                    info:"您真的要删除当前这个留言吗？",
                    btninfo:['确定','取消']
                },function(){
                    var obj={};
                    obj.url="<?php echo e(route('message.message_delete_one')); ?>";
                    obj.param= {id:id};
                    obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
                    ajaxPostSuccessReload(obj);
                },function(){})
            })

            $("#cancel-btn-span,#cancel-btn").click(function(){
                location.reload();
            })

            $('.readthis').click(function(){
                $id=$(this).attr('data-id');
                $.fn.lodingtip(true);
                $('#readmessage').show();
                $.get("<?php echo e(route('message.message_info')); ?>", { id: $id },
                    function(json){
                        var html=`
                            <table class="table table-fixed">
                                <tbody>
                                <input type="hidden" name="id" value="${json.id}">
                                <tr>
                                    <td width="150" style="background:#f2f2f2">姓名</td>
                                    <td>${json.name==null?'':json.name}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">邮箱</td>
                                    <td>${json.email==null?'':json.email}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">电话/WhatsApp</td>
                                    <td>${json.tel==null?'':json.tel}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">国家</td>
                                    <td>${json.country==null?'':json.country}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">公司</td>
                                    <td>${json.company==null?'':json.company}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">型号</td>
                                    <td>${json.product==null?'':json.product}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">数量</td>
                                    <td>${json.quantity==null?'':json.quantity}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">标题</td>
                                    <td>${json.title==null?'':json.title}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">内容</td>
                                    <td>${json.content==null?'':json.content}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">来源页</td>
                                    <td>${json.source_url?'<a href="'+json.source_url+'" target="_blank" rel="noopener">'+json.source_url+'</a>':''}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">IP</td>
                                    <td>${json.ip==null?'':json.ip}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">查阅状态</td>
                                    <td>已读</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">留言日期</td>
                                    <td>${json.created_at==null?"":json.created_at}</td>
                                </tr>
                                <tr>
                                    <td  style="background:#f2f2f2">跟进信息</td>
                                    <td>
                                        <textarea class="textarea" placeholder="请输入" name="follower" maxlength='100' >${json.follower==null?"":json.follower}</textarea>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        `;
                        $.fn.lodingtip(false);
                        $('#readmessagebox').html(' ').html(html);
                    }
                );
            });

            $('#save2').click(function(event){
                event.preventDefault();
                var obj={};
                obj.url="<?php echo e(route('message.message_update')); ?>";
                obj.param= $('#getForm2').serializeObject();
                obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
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

           $('.delmessage').click(function(){
                var param={ url:"<?php echo e(route('message.message_delete')); ?>" };
                state_update(param,'您是否真的要删除当前选中的这些留言吗?');
           })
           function state_update(param,info){
                var id=[];
                $('input[name="id"]:checked').each(function(){
                    id.push($(this).val());
                });
                if(id.length==0){
                    $.fn.alertshoweasy({
                        title:"请先选择至少一个留言选项",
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
    </script>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Message/Message.blade.php ENDPATH**/ ?>
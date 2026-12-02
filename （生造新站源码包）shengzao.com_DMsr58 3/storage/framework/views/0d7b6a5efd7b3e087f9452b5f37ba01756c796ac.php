<script>
    // 禁用开启--------------------------
    var checkall= $('#checkall');
    checkall.click(function(){
        if(this.checked){   
            $(".area").prop("checked", true);  
        }else{   
            $(".area").prop("checked", false);
        } 
    })
    var param={
        url:"<?php echo e(route('area.area_state_update')); ?>",
        title:"请先选择一个省市区选项",
        info:"选中的地域的分站吗？"
    };
    $('.updatestate_switch').click(function(){
        var id=[];
        var data_state=$(this).attr('data-state');
        $('input[name="id"]:checked').each(function(){  
            id.push($(this).val());
        });
        if(id.length==0){
            $.fn.alertshoweasy({
                title: param.title,
                icon: "fa fa-warning"
            });
            return false;
        }
        var obj={
            url:param.url,
            headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
            param:{id:id,state:data_state}
        };
        $.fn.inquire({
            theme: ['red', 'white'], // 主题：white grey black blue green yellow red
            title: "操作提示",
            icon: "fa fa-warning",
            info: "您是否真的要 ["+(data_state=='1'?'开启':'禁用')+"] "+ param.info,
            btninfo: ['确定', '取消']
        }, function () {
            ajaxPostSuccessReload(obj);
        }, function (){})
    });
    // 更新排序-----------------------------------
    var arr=[]; 
    var obj={
        url:"<?php echo e(route('area.area_sort_update')); ?>", 
        headers:{'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')},
        param:{arr:arr},
        title:'请先修改至少一个排序'
    };
    $("#updatesort").click(function(){
        if(obj.param.arr.length=='0'){
            $.fn.alertshoweasy({
                title:obj.title,
                icon:"fa fa-warning"
            });
            return false;
        }else{
            ajaxPostSuccessReload(obj);
        }
    })
</script><?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Admin/System/Public/Sort.blade.php ENDPATH**/ ?>
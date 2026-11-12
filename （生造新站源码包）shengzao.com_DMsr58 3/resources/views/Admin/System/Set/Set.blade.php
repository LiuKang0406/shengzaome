
<!DOCTYPE html>
<html lang="en">

<head>@include('Admin.System.Public.StyleJs')</head>

<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">高级设置</li>
        </ol>

        <form id="getForm">
            <div class="tab-box">
                <div class="tab-body">
                    <div class="tab-li active">

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">网站状态</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="web_state" value="1" {{$set->web_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="web_state" value="0" {{$set->web_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关站提示语</span>
                                <input type="text" class="input" placeholder="" name="web_state_tip" value="{{$set->web_state_tip}}" maxlength="100">
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">客服系统</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="kf_state" value="0" {{$set->kf_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="kf_state" value="1" {{$set->kf_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">客服QQ</span>
                                <input type="text" class="input" placeholder="多个请以|隔开 如：111111|222222|333333" name="kf_qq" value="{{$set->kf_qq}}" maxlength="100">
                            </label>
                        </div>


                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">访客留言</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="message_state" value="0" {{$set->message_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="message_state" value="1" {{$set->message_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">文章图集</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="article_picturestate" value="0" {{$set->article_picturestate=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="article_picturestate" value="1" {{$set->article_picturestate=='1'?'checked':''}}><em></em><span>开启</span>&emsp;&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">文章评论</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="comment_state" value="0" {{$set->comment_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="comment_state" value="1" {{$set->comment_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">会员注册</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="registe_state" value="0" {{$set->registe_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="registe_state" value="1" {{$set->registe_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">分站系统</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="area_state" value="0" {{$set->area_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="area_state" value="1" {{$set->area_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">百度统计</span>
                                <textarea class="textarea" placeholder="请输入" name="baidu_sem" maxlength="800">{{$set->baidu_sem}}</textarea>
                            </label>
                        </div>

                        <div class="input-block pd-5-0-5-0 ">
                            <span class="span-input-title">百度推送</span>
                            <div class="check-box-border">
                                <label class="input-radio mr-10"><input type="radio" name="baiduts_state" value="0" {{$set->baiduts_state=='0'?'checked':''}}><em></em><span>关闭</span>&emsp;&emsp;</label>
                                <label class="input-radio mr-10"><input type="radio" name="baiduts_state" value="1" {{$set->baiduts_state=='1'?'checked':''}}><em></em><span>开启</span>&emsp;</label>
                            </div>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">百度推送API</span>
                                <input type="text" class="input" placeholder="请输入" name="baiduts_api" value="{{$set->baiduts_api}}" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">AI接口地址</span>
                                <input type="text" class="input" placeholder="请输入" name="ai_url" value="{{$set->ai_url}}" maxlength="255">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">其他代码</span>
                                <textarea class="textarea" placeholder="请输入" name="other_code" maxlength="2000">{{$set->other_code}}</textarea>
                            </label>
                        </div>

                    </div>

                </div>
                <div class="tab-footer">
                    <button class="button-green button-2x" id="save"><i class="fa fa-save fa-fw"></i>&nbsp;保存</button>
                </div>
            </div>
        </form>

    </div>

    <script>
        var save=$('#save');
        save.click(function(event){
           event.preventDefault();
           var obj={};
           obj.url="{{route('set.set_update')}}";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessNoReload(obj);
        })
    </script>
</body>

</html>

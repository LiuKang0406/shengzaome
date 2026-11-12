<!DOCTYPE html>
<html lang="en">
<head>
    <head>@include('Admin.System.Public.StyleJs')</head>
</head>
<body>
    <div id="wrapall">
        <ol class="bread-crumb mb-10">
            <li>主页</li>
            <li class="active">区域模板管理</li>
        </ol>
        <form id="getForm">
            <div class="tab-box">
                <div class="tab-header">
                    <span class="active"><i class="fa fa-map fa-fw"></i>&nbsp;汇总列表</span>
                    <span class=""><i class="fa fa-map-signs fa-fw"></i>&nbsp;区域列表</span>
                </div>
                <div class="tab-body">
                    <div class="tab-li active">
                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">SEO标题</span>
                                <input type="text" class="input" name="all_title" value="{{$area_set->all_title}}" maxlength="150" placeholder="">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关键词</span>
                                <input type="text" class="input" name="all_keywords" value="{{$area_set->all_keywords}}" maxlength="200" placeholder="">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">摘要</span>
                                <textarea class="textarea" name="all_description" placeholder="" maxlength="255">{{$area_set->all_description}}</textarea>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">模板页面</span>
                                <input type="text" class="input" name="all_template" value="{{$area_set->all_template}}" placeholder="请输入">
                            </label>
                        </div>

                    </div>
                    <div class="tab-li">

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">SEO标题</span>
                                <input type="text" class="input" name="area_title" value="{{$area_set->area_title}}" maxlength="150" placeholder="[#地域名#]最好的用的内容管理系统,[#地域名#]建站公司,[#地域名#]哪里有建站公司">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">关键词</span>
                                <input type="text" class="input" name="area_keywords" value="{{$area_set->area_keywords}}" maxlength="200"  placeholder="[#地域名#]建站公司,[#地域名#]网站建设">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">摘要</span>
                                <textarea class="textarea" name="area_description" placeholder="[#地域名#]专注于网站建设de公司" maxlength="255">{{$area_set->area_description}}</textarea>
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">模板页面</span>
                                <input type="text" class="input"  name="area_tmplate" value="{{$area_set->area_tmplate}}" placeholder="请输入">
                            </label>
                        </div>

                        <div class="input-row ">
                            <label>
                                <span class="span-input-title">详情页面</span>
                                <input type="text" class="input"  name="area_tmplate_article" value="{{$area_set->area_tmplate_article}}" placeholder="请输入">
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
           obj.url="{{route('area_set.area_set_update')}}";
           obj.param= $('#getForm').serializeObject();
           obj.headers={'X-CSRF-Token':$('meta[name="csrf-token"]').attr('content')};
           ajaxPostSuccessNoReload(obj);
        })
    </script>
</body>
</html>
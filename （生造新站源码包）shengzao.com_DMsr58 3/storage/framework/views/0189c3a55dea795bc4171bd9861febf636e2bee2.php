<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title><?php echo e($category->seo_title); ?></title>
    <meta name="keywords" content="<?php echo e($category->keywords); ?>" />
    <meta name="description" content="<?php echo e($category->description); ?>" />
    <?php echo $__env->make('Home.P.Resouce', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <?php echo $__env->make('Home.P.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Home.P.Bannerinner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('Home.P.BreadNav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="contact_page">
        <div class="ctleft">
            <div class="lartitle">
                CT-<strong>GRANITE</strong>
            </div>
            <dl class="rttl">
                <dt>联系我们</dt>
                <dd>Contact Us</dd>
            </dl>

            <div class="dlbox">
                <dl class="contactleft">
                    <dt>服务热线</dt>
                    <dd class="smalldd_1"> <?php echo e($company->company_other); ?></dd>
                    <dd class="smalldd">服务时间： 周一至周日 0:00-24:00</dd>
                </dl>
                <dl class="contactleft">
                    <dt>企业邮箱</dt>
                    <dd class="smalldd_1"><?php echo e($company->company_email); ?></dd>
                </dl>
                <dl class="contactleft">
                    <dt>地址</dt>
                    <dd class="smalldd_1"><?php echo e($company->company_adderss); ?></dd>
                </dl>
            </div>
        </div>
        <div class="ctright">
            
            <script type="text/javascript" src="http://api.map.baidu.com/api?key=&v=1.1&services=true"></script>
            <div id="dituContent"></div>
            <script type="text/javascript">
                function initMap() {
                    createMap(); //创建地图
                    setMapEvent(); //设置地图事件
                    addMapControl(); //向地图添加控件
                    addMarker(); //向地图中添加marker
                }
                function createMap() {
                    var map = new BMap.Map("dituContent"); //在百度地图容器中创建一个地图
                    var point = new BMap.Point(120.972945, 31.290683); //定义一个中心点坐标
                    map.centerAndZoom(point, 17); //设定地图的中心点和坐标并将地图显示在地图容器中
                    window.map = map; //将map变量存储在全局
                }
                function setMapEvent() {
                    map.enableDragging(); //启用地图拖拽事件，默认启用(可不写)
                    map.enableScrollWheelZoom(); //启用地图滚轮放大缩小
                    map.enableDoubleClickZoom(); //启用鼠标双击放大，默认启用(可不写)
                    map.enableKeyboard(); //启用键盘上下左右键移动地图
                }
                function addMapControl() {
                    var ctrl_nav = new BMap.NavigationControl({
                        anchor: BMAP_ANCHOR_TOP_LEFT,
                        type: BMAP_NAVIGATION_CONTROL_SMALL
                    });
                    map.addControl(ctrl_nav);
                }
                var markerArr = [{
                    title: "昆山森特精密机械有限公司",
                    content: "江苏省昆山市张浦镇新吴东街185号",
                    point: "120.971697|31.290313",
                    isOpen: 1,
                    icon: {
                        w: 21,
                        h: 21,
                        l: 0,
                        t: 0,
                        x: 6,
                        lb: 5
                    }
                }];
                function addMarker() {
                    for (var i = 0; i < markerArr.length; i++) {
                        var json = markerArr[i];
                        var p0 = json.point.split("|")[0];
                        var p1 = json.point.split("|")[1];
                        var point = new BMap.Point(p0, p1);
                        var iconImg = createIcon(json.icon);
                        var marker = new BMap.Marker(point, {
                            icon: iconImg
                        });
                        var iw = createInfoWindow(i);
                        var label = new BMap.Label(json.title, {
                            "offset": new BMap.Size(json.icon.lb - json.icon.x + 10, -20)
                        });
                        marker.setLabel(label);
                        map.addOverlay(marker);
                        label.setStyle({
                            borderColor: "#808080",
                            color: "#333",
                            cursor: "pointer"
                        });

                        (function() {
                            var index = i;
                            var _iw = createInfoWindow(i);
                            var _marker = marker;
                            _marker.addEventListener("click", function() {
                                this.openInfoWindow(_iw);
                            });
                            _iw.addEventListener("open", function() {
                                _marker.getLabel().hide();
                            })
                            _iw.addEventListener("close", function() {
                                _marker.getLabel().show();
                            })
                            label.addEventListener("click", function() {
                                _marker.openInfoWindow(_iw);
                            })
                            if (!!json.isOpen) {
                                label.hide();
                                _marker.openInfoWindow(_iw);
                            }
                        })()
                    }
                }
                function createInfoWindow(i) {
                    var json = markerArr[i];
                    var iw = new BMap.InfoWindow("<b class='iw_poi_title' title='" + json.title + "'>" + json.title +
                        "</b><div class='iw_poi_content'>" + json.content + "</div>");
                    return iw;
                }
                function createIcon(json) {
                    var icon = new BMap.Icon("http://app.baidu.com/map/images/us_mk_icon.png", new BMap.Size(json.w, json.h), {
                        imageOffset: new BMap.Size(-json.l, -json.t),
                        infoWindowOffset: new BMap.Size(json.lb + 5, 1),
                        offset: new BMap.Size(json.x, json.h)
                    })
                    return icon;
                }

                initMap(); //创建和初始化地图
            </script>

            

        </div>
    </section>
    <?php echo $__env->make('Home.P.Footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /Users/liukang/shengzaome/（生造新站源码包）shengzao.com_DMsr58 3/resources/views/Home/备份/contact.blade.php ENDPATH**/ ?>
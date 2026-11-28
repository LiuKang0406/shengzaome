<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php
        $seo_title = '';
        $seo_keywords = $webset->web_keywords ?? '';
        $seo_description = $webset->web_description ?? '';
        $seo_type = 'website';
    @endphp
    @include('Home.Public.seo-head')
    @include('Home.Public.resouce')
</head>

<body>
    @include('Home.Public.header')
    <!-- banner -->
    <div class="swiper swiperBanner" id="pc">
        <div class="swiper-wrapper swiper-wrapper-banner">
            @foreach ($picture::banner($position = 'bannerpc', $row = '6',$sort='sort',$desc='asc') as $item)
            <div class="swiper-slide bannerLink" data-url="{{$item->link ?? '/'}}">
                <img src="{{$item->litpic}}" alt="">
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination swiper-pagination-banner"></div>
        <div class="swiper-button-prev swiper-button-prev-banner"></div>
        <div class="swiper-button-next swiper-button-next-banner"></div>
    </div>

    <div class="swiper swiperBannerMob" id="mob">
        <div class="swiper-wrapper swiper-wrapper-banner-mob">
            @foreach ($picture::banner($position = 'bannermob', $row = '6',$sort='sort',$desc='asc') as $item)
            <div class="swiper-slide bannerLink" data-url="{{$item->link ?? '/'}}">
                <img src="{{$item->litpic}}" alt="">
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination swiper-pagination-banner-mob"></div>
        <div class="swiper-button-prev swiper-button-prev-banner-mob"></div>
        <div class="swiper-button-next swiper-button-next-banner-mob"></div>
    </div>

    <div class="gonggao">
        <div class="icon"><img src="/Static/Home/imgs/laba.png" alt=""> Announcements:</div>
        <div class="scroll">
            @foreach ($article::arclist($cid = [26], $row = 5, $orderBy = 'id', $sortBy = 'desc', $flag = '') as $key => $item)
                <a href="{{ $item->arcurl }}"><em>{{ $item->title }}</em>
                    <span>Posted: {{ date('m-d', strtotime($item->created_at)) }}</span><span>Views: {{ $item->click }}</span></a>
            @endforeach
        </div>
    </div>

    <div class="titleTool">
        <div class="left">
            <strong>PRODUCTS CENTER</strong>
            <p>Products</p>
        </div>
        <div class="right">
            <a href="/chanpin">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar">
        <div class="liLinks proToollink">
            @foreach ($category::soncolumn($tid = 6) as $key => $item)
                <a href="/{{ $item['controller'] }}" {{ $key == 0 ? 'class=active' : '' }}
                    data-controller="{{ $item['controller'] }}">{{ $item['type_name'] }}</a>
            @endforeach
        </div>
    </div>


    <div class="productsList">
        @foreach ($article::arclist($cid = [8], $row = 8, $orderBy = 'sort', $sortBy = 'asc', $flag = '') as $item)
            <div class="productsLi" data-controller="{{ $item->article_column->controller }}">
                <a href="{{ $item->arcurl }}">
                    <img src="{{ $item->litpic }}" alt="{{ $item->title }}">
                </a>
                <dl>
                    <dt><a href="{{ $item->arcurl }}">{{ $item->title }}</a></dt>
                    <dd>Series: <a
                            href="/{{ $item->article_column->controller }}">{{ $item->article_column->type_name }}</a>
                    </dd>
                    <dd>Model: {{$item->conf_data['arccfg_xinghao'] ?? '-' }}</dd>
                </dl>
            </div>
        @endforeach
        @php $categoryIds = [11,14,7,12]; @endphp
             <!--@php $categoryIds = [7, 9, 10, 11, 12, 13, 14]; @endphp-->
        @foreach ($categoryIds as $categoryId)
            @include('Home.Public.productList', [
                'articles' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 8,
                    $orderBy = 'sort',
                    $sortBy = 'asc',
                    $flag = ''),
            ])
        @endforeach
    </div>

   

    <div class="titleTool">
        <div class="left">
            <strong>WHY CHOOSE US</strong>
            <p>Why Choose Us?</p>
        </div>
        <div class="right">
            <a href="/wenhua">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>


    <div class="swiper swiper-advantage">
        <div class="swiper-wrapper swiper-wrapper-advantage">
            @foreach ($picture::banner($position = 'advantage', $row = '10') as $item)
            <div class="swiper-slide">
                <a href="{{ $item->link }}"><img src="{{ $item->litpic }}" alt="{{ $item->title }}"></a>
                <dl>
                    <dt>{{ $item->title }}</dt>
                    <dd>{{ $item->description }}</dd>
                </dl>
            </div>
            @endforeach
        </div>
        <div class="swiper-button-prev swiper-button-prev-advantage"></div>
        <div class="swiper-button-next swiper-button-next-advantage"></div>
    </div>

    <div class="titleTool ">
        <div class="left">
            <strong>VIDEO CENTER</strong>
            <p>Video Center</p>
        </div>
        <div class="right">
            <a href="/videos">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar mb3">
        <div class="liLinks liLinksVidel">
            @foreach ($category::soncolumn($tid = 16) as $key => $item)
                <a href="/{{ $item['controller'] }}" {{ $key == 0 ? 'class=active' : '' }}
                    data-id="{{ $item['id'] }}"
                    data-controller="{{ $item['controller'] }}">{{ $item['type_name'] }}</a>
            @endforeach
        </div>
    </div>

    <div class="videoBox">
        @foreach ($article::arclist($cid = [17], $row = 6, $orderBy = 'id', $sortBy = 'desc', $flag = '') as $item)
            <div class="videoLi" data-controller="{{ $item->article_column->controller }}">
                <a href="{{ $item->arcurl }}">
                    <img src="{{ $item->litpic }}" data-src="{{ $item->litpic }}" class="lazy" alt="{{ $item->title }}">
                    <div class="videoname">{{ $item->title }}</div>
                </a>
            </div>
        @endforeach

        @php
            $categoryIds = [18, 19, 20, 21,33];
        @endphp

        @foreach ($categoryIds as $categoryId)
            @include('Home.Public.videosList', [
                'videos' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 6,
                    $orderBy = 'id',
                    $sortBy = 'desc',
                    $flag = ''),
            ])
        @endforeach
    </div>

    <div class="titleTool mrt0">
        <div class="left">
            <strong>Honor Credentials</strong>
            <p>Honor Credentials</p>
        </div>
        <div class="right">
            <a href="/rongyu">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="swiper-container swiper-honner">
        <div class="swiper-wrapper">
            @foreach ($article::arclist($cid = [5], $row = 5, $orderBy = 'id', $sortBy = 'desc', $flag = '') as $item)
                <div class="swiper-slide">
                    <img src="{{ $item->litpic }}" alt="">
                    <div class="name">{{ $item->title }}</div>
                </div>
            @endforeach
        </div>
    </div>
    
     <div class="titleTool mrt0">
        <div class="left">
            <strong>ABOUT US</strong>
            <p>About Us</p>
        </div>
        <div class="right">
            <a href="/about">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="aboutBox">
        <div class="left">
            <dl>
                <dt>{{ $company->company_name }}</dt>
                <dd>{!! $company->content !!}</dd>
            </dl>
            <form id="myForm" action="">
                <div class="formLi">
                    <input type="text" id="name" placeholder="Your Name" class="mr20px" maxlength="10">
                    <input type="text" id="tel" placeholder="Phone" maxlength="11">
                </div>
                <div class="formLi">
                    <textarea id="content" placeholder="Message" maxlength="255"></textarea>
                </div>
                <div class="formLi">
                    <button id="submitBtn">Submit</button>
                </div>
            </form>
        </div>
        <div class="right">
            <img src="/Static/Home/imgs/about.jpg" class="aboutImg">
            <img src="/Static/Home/imgs/shebei.jpg" class="proImg">
            <div class="linksLists">
                <strong>Since 2007</strong>
                <a href="/wenhua">Company Culture</a>
                <a href="/rongyu">Honor Credentials</a>
                <a href="/oem">OEM Customization</a>
                <a href="/shouhou">Sales Service</a>
                <a href="/job">Join Us</a>
            </div>
        </div>
    </div>

    <div class="titleTool mrt0">
        <div class="left">
            <strong>NEWS</strong>
            <p>News</p>
        </div>
        <div class="right">
            <a href="/newscenter">
                <span>View More</span>
                <em><img src="/Static/Home/imgs/right.png" alt=""></em>
            </a>
        </div>
    </div>

    <div class="toolBar mb3">
        <div class="liLinks liLinksNews">
            @foreach ($category::soncolumn($tid = 22) as $key => $item)
                <a href="/{{ $item['controller'] }}" {{ $key == 0 ? 'class=active' : '' }}
                    data-id="{{ $item['id'] }}"
                    data-controller="{{ $item['controller'] }}">{{ $item['type_name'] }}</a>
            @endforeach
        </div>
    </div>

    <div class="newsBox">
        @foreach ($article::arclist($cid = [23], $row = 3, $orderBy = 'id', $sortBy = 'desc', $flag = '') as $item)
            <div class="newsLi" data-controller="{{ $item->article_column->controller }}">
                <a href="{{ $item->arcurl }}"><img src="{{ $item->litpic }}" alt="{{ $item->title }}" data-src="{{ $item->litpic }}" class="lazy"></a>
                <dl>
                    <dt><a href="{{ $item->arcurl }}">{{ $item->title }}</a></dt>
                    <dd>Posted: {{ date('m-d', strtotime($item->created_at)) }}</dd>
                    <dd>Views: {{ $item->click }}</dd>
                </dl>
            </div>
        @endforeach

        @php
            $categoryIds = [24, 25, 26];
        @endphp

        @foreach ($categoryIds as $categoryId)
            @include('Home.Public.newsList', [
                'newsList' => $article::arclist(
                    $cid = [$categoryId],
                    $row = 3,
                    $orderBy = 'id',
                    $sortBy = 'desc',
                    $flag = ''),
            ])
        @endforeach
    </div>
    
    @include('Home.Public.footer')
    @include('Home.Public.footerjs')
    <script>
        var link=$('.bannerLink');
        link.click(function(){
            var link=$(this).attr('data-url');
            window.location=link;
        })
    
        function handleHoverEvent(linkSelector, containerSelector) {
            $(linkSelector).mouseenter(function() {
                // Remove active class from all links
                $(linkSelector).removeClass('active');
                // Add active class to current hover link
                $(this).addClass('active');
                var controllerValue = $(this).data('controller');

                // Hide all matching containers
                $(containerSelector).addClass('hidden');
                // Show containers matching current data-controller
                $(containerSelector + '[data-controller="' + controllerValue + '"]').removeClass('hidden');
            });
        }

        $(document).ready(function() {
            handleHoverEvent('.proToollink a', '.productsLi');
            handleHoverEvent('.liLinksVidel a', '.videoLi');
            handleHoverEvent('.liLinksNews a', '.newsLi');
        });

        $(document).ready(function() {
            function scrollUp() {
                var firstChild = $('.scroll a:first-child');
                var height = firstChild.outerHeight();
                firstChild.animate({
                    'margin-top': -height + 'px'
                }, 500, function() {
                    firstChild.detach().appendTo('.scroll').removeAttr('style');
                });
            }
            setInterval(scrollUp, 2000);
        });

        var swiper1 = new Swiper('.swiperBanner', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
            },
            navigation: {
                nextEl: '.swiper-button-next-banner',
                prevEl: '.swiper-button-prev-banner',
            }
        });

        var swiper1 = new Swiper('.swiperBannerMob', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination-banner-mob',
            },
            navigation: {
                nextEl: '.swiper-button-next-banner-mob',
                prevEl: '.swiper-button-prev-banner-mob',
            }
        });

        var swiper2;

        function initSwiper() {
            var screenWidth = window.innerWidth;
            if (screenWidth <= 768) {
                swiper2 = new Swiper(".swiper-advantage", {
                    slidesPerView: 2,
                    spaceBetween: 15,
                    navigation: {
                        nextEl: '.swiper-button-next-advantage',
                        prevEl: '.swiper-button-prev-advantage',
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    }
                });
            } else {
                swiper2 = new Swiper(".swiper-advantage", {
                    slidesPerView: 4,
                    spaceBetween: 15,
                    navigation: {
                        nextEl: '.swiper-button-next-advantage',
                        prevEl: '.swiper-button-prev-advantage',
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    }
                });
            }
        }
        initSwiper();
        window.addEventListener('resize', function() {
            if (swiper2) {
                swiper2.destroy();
            }
            initSwiper();
        });

        var swiper3 = new Swiper('.swiper-honner', {
            slidesPerView: 3,
            spaceBetween: 15,
            centeredSlides: true,
            loop: true,
            pagination: {
                el: '.swiper-pagination-honner',
                clickable: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });

        var csrfToken = '{{ csrf_token() }}';
        $(document).ready(function() {
            $('#submitBtn').click(function(e) {
                e.preventDefault();

                var name = $('#name').val();
                var tel = $('#tel').val();
                var content = $('#content').val();

                if (name === '') {
                    alert('Please enter your name');
                    return;
                }
                // 支持国际手机号：+、-、空格、6-20 位
                var telPattern = /^[0-9+\-\s]{6,20}$/;
                if (tel.trim() !== '' && !tel.match(telPattern)) {
                    alert('Please enter a valid phone number');
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('idxmessage.create') }}",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: {
                        name: name,
                        tel: tel,
                        content: content
                    },
                    success: function(response) {
                        $('#name').val('');
                        $('#tel').val('');
                        $('#content').val('');
                        alert(response.message || 'Submitted successfully');
                    },
                    error: function(xhr) {
                        var msg = 'Submission failed. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            // 显示第一个验证错误
                            var errors = xhr.responseJSON.errors;
                            var firstKey = Object.keys(errors)[0];
                            if (firstKey && errors[firstKey].length) {
                                msg = errors[firstKey][0];
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        alert(msg);
                    }
                });
            });
        });
    </script>
</body>

</html>

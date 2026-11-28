<!DOCTYPE html>
<html lang="{{ $html_lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    @php $seo_title=$category->seo_title??($category->type_name??''); $seo_keywords=$category->keywords??''; $seo_description=$category->description??''; $seo_type='website'; @endphp
    @include('Home.Public.seo-head')
    @include('Home.Public.resouce')
</head>

<body>
    @include('Home.Public.header')
    @include('Home.Public.banner')

    <div class="container">
        <div class="row">
            <div class="left">
                @include('Home.Public.left')
            </div>
            <div class="right">
                @include('Home.Public.breadmenu')
                <div class="page">
                        <h2>{{$category->type_name}}</h2>
                        <div class="pageContent">{!!$category->content!!}</div>
                        <form id="myForm" action="" class="pageForm">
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
            </div>
        </div>
    </div>
    @include('Home.Public.footerjs')
    @include('Home.Public.footer')
    <script>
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
                var telPattern = /^1[0-9]{10}$/;
                if (!tel.match(telPattern)) {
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
                        alert('Submitted successfully');
                    },
                    error: function(xhr, status, error) {
                        alert('Submission failed');


                    }
                });
            });
        });
    </script>
</body>

</html>

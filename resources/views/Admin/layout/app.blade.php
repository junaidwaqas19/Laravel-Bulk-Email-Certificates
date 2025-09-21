<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{asset('/public/img/AKFP-logo.jpeg')}}" type="image/x-icon">
    <title>AKF VCM</title>
    <!--<title>@yield('title')</title>-->
    <!--Font Awesome icons-->
    <link rel="stylesheet" href="{{asset('/public/css/font-awesome.min.css')}}">
    <!-- Bootstrap 5 CSS link -->
    <link rel="stylesheet" href="{{asset('/public/css/bootstrap.min.css')}}">
    <!--Custom CSS-->
    <link rel="stylesheet" href="{{asset('/public/css/style.css')}}">
    <style>





        /* Add more page-specific styles here */

    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-auto shadow-lg sidebar-nav">
                @include('Admin.body.sidebar')
            </div>
            <div class="col-sm p-5 min-vh-100">
                @include('Admin.body.header')
                <div class="content  mt-4 ContentSection">
                    <div class="contentBox" style="width: auto" >
                        <div class="contentArea">
                            @yield('content')
                        </div>
                    </div>


                </div>

                    <!-- content -->
            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>

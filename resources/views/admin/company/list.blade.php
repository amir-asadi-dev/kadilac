<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <!-- <link rel="stylesheet" href="{{asset('assets/css/stylehome.css')}}"> -->
</head>
<body>
    <div class="flex flex-col">
        @foreach($companys as $company)
           <span>{{$company->title}}</span>
           <span>{{$company->description}}</span>
           @if($company->is_active == "1")
                <span>فعال شود</span>
                @else
                <span>فعال نشود</span>
            @endif
           @if($company->show_in_home == "1")
                <span>دیده شود</span>
                @else
                <span>دیده نشود</span>
            @endif
            <img src="{{asset('/storage/country_imgs' . $company->img_country)}}" alt="">
        @endforeach
    </div>
</body>
</html>
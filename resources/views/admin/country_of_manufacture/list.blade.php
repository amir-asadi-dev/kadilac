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
        @foreach($country_of_manufactures as $country_of_manufacture)
           <span>{{country_of_manufacture->title}}</span>
           <span>{{country_of_manufacture->description}}</span>
           @if($country_of_manufacture->is_active == "1")
                <span>فعال شود</span>
                @else
                <span>فعال نشود</span>
            @endif
           @if($country_of_manufacture->show_in_home == "1")
                <span>دیده شود</span>
                @else
                <span>دیده نشود</span>
            @endif
            <img src="{{asset('/storage/country_imgs' . $country_of_manufacture->img_country)}}" alt="">
           <span>{{country_of_manufacture->is_avtive}}</span>
        @endforeach
    </div>
</body>
</html>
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
        @foreach($car_body_types as $car_body_type)
            <div class="flex gap-5">
                <span>{{$car_body_type->title}}</span>
            </div>
        @endforeach
    </div>
</body>
</html>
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
        @foreach($brands as $brand)
            <div class="flex gap-5">
                <span>{{$brand->title}}</span>
                <span>{{$brand->description}}</span>
                @if(isset($brand->img_path))
                    <img class = "w-20" src="{{asset('/storage/brands/' . $brand->img_path)}}" alt="">
                @else
                    <span>عکس ندارد</span>
                @endif 
                @if($brand->is_active == "1")   
                <span>فعال است</span>
                @else
                <span>فعال نیست</span>
                @endif
                @if($brand->show_in_home == "1")
                <span>دیده شود</span>
                @else
                <span>دیده نشود</span>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
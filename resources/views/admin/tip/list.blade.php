<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
</head>
<body>
    <div class="flex flex-col">
        @foreach($modells as $modell)
            <div class="flex gap-5">
                <span>{{$modell->title}}</span>
                <span>{{$modell->brand->title}}</span>
            </div>
        @endforeach    
    </div>
</body>
</html>
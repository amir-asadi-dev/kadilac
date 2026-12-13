<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <!-- <link rel="stylesheet" href="{{asset('assets/css/stylehome.css')}}"> -->
    <title>Document</title>
</head>
<body>
    <form action="{{route('engine_displacement.update')}}" class = "flex flex-col gap-5" method = "post" enctype='multipart/form-data'>
        @csrf
        <input type="hidden" name = "id" value = "{{$engine_displacement->id}}">
        <label for="">حجم موتور</label>
        <input class = "border w-40 rounded-[10px]" type="text" name="title" id="title" value = "{{$engine_displacement->title}}">
        <label for="">خلاصه</label>
        <input class = "border w-40 rounded-[10px]" type="text" name="summry" id="summry" value = "{{$engine_displacement->summry}}">
        <button class = "w-30 h-10 border rounded-[10px]">ok</button>
    </form>
</body>
</html>
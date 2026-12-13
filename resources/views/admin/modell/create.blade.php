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
    <form action="{{route('modell.store')}}" class = "flex flex-col gap-5" method = "post" enctype='multipart/form-data'>
        @csrf
        <label for="">اسم مدل</label>
        <input class = "border w-40 rounded-[10px]" type="text" name="title" id="title">
        <label for="">برند</label>
        <select class = "w-30 border rpunded-[10px]" name="brand_id">
            <option value="0">انتخاب کنید</option>
            @foreach($brands as $brand)
                <option value="{{$brand->id}}">{{$brand->title}}</option>
            @endforeach    
        </select>
         <label for="">فعال شود</label>
        <select class = "w-30 border rpunded-[10px]" name="is_active">
            <option value="0">انتخاب کنید</option>
            <option value="1">فعال شود</option>
            <option value="0">فعال نشود</option>
        </select>
        <label for="">در صفحه اول دیده شود</label>
        <select class = "w-30 border rpunded-[10px]" name="show_in_home">
            <option value="0">انتخاب کتید</option>
            <option value="1">دیده شود</option>
            <option value="0">دیده نشود</option>
        </select>
        <button class = "w-30 h-10 border rounded-[10px]">ok</button>
    </form>
</body>
</html>
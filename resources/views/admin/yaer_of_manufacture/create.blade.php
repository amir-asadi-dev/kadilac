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
    <form action="{{route('year_of_manufacture.store')}}" class = "flex flex-col gap-5" method = "post" enctype='multipart/form-data'>
        @csrf
        <label for="">سال</label>
        <input class = "border w-40 rounded-[10px]" type="text" name="year" id="year" required>
        <label for="">برندها</label>
        <select name="model_id">
            @foreach($modells as $modell)
                <option value="{{$modell->id}}">{{$modell->title}}</option>
            @endforeach    
        </select>
        <button class = "w-30 h-10 border rounded-[10px]">ok</button>
    </form>
</body>
</html>
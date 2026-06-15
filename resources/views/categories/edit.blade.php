
<html>
    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.min.css">
    </head>
    <body>
        @if($errors->any())
        <ul> 
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul> 
        @endif
       <form action="{{url("category/$category->id")}}"  method="post">
        @csrf
        @method("PUT")
        <input type='text'  name="name" value="{{$category->name}}"  placeholder="category name">
        <input type="submit" value="save">
    </body>
</html>


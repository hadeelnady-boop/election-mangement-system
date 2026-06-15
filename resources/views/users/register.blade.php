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
       <form action="{{url('register')}}"  method="post">
        @csrf
        <input type='text'  name="name"  placeholder="name">
        <input type='email'  name="email"  placeholder="eamal">
        <input type='password'  name="password"  placeholder="password">
        <input type="submit" value="register">
    
    </body>
</html>


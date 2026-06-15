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
       <form action="{{url('login')}}"  method='post'>
        @csrf
        <input type='email'  name="email"  placeholder="email">
        <input type='password'  name="password"  placeholder="password">
        <input type="submit" value="login">
    </body>
</html>


<html>
    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.min.css">
    </head>
    <body>
        <table>
            <tr>
            <th>id</th>
            <th>name</th>
            <th>delete</th>
            </tr>        
            @foreach ($category as $category)
            <tr>
            <td>{{$category->id}}</td>
            <td>{{$category->name}}</td>
         
            
            <td>
            <form action="{{url("category/$category->id")}}" method='post'>
                @csrf
                @method('delete')
                <input type='submit' value='delete'>
            </td>
            <td><a href="category/{{$category->id}}/edit">edit</a></td>
            @endforeach
          </tr>
            </form>
        </table>
    </body>
</html>



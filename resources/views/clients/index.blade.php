<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body style="text-align: center; margin:20px;">
    <div class="logout">
        <form action="{{route('logout')}}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    <br>
    @if(session('success'))
    <div style="color: green; font-weight: bold;">{{ session('success') }}</div>
    @endif
    <div class="create-client">
        <a href="{{route('clients.create')}}">
            <button>Add New Client</button>
        </a>
    </div>
    @if($clients->isEmpty())
    <h3>No Clients Found</h3>
    @else
    <table style="margin: 50px auto;border-spacing:20px;border:3px solid black;">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>ssn</th>
            <th>file_name</th>
            <th>Actions</th>
        </tr>
        @foreach($clients as $client)

        <tr>
            <td>{{$client->id}}</td>
            <td>{{$client->name}}</td>
            <td>{{$client->ssn}}</td>
            <td>
                <a href="{{asset('storage/'.$client->file_path)}}" target="_blank">
                    {{$client->file_name}}
                </a>
            </td>
            <td style="display: flex;gap:5px;">
                <a href="{{route('clients.show',$client->id)}}"><button>Show Client</button></a>
                <form action="{{route('clients.destroy',$client->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete Client</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
    @endif

</body>

</html>
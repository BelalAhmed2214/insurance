<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a client</title>
</head>

<body>
    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <h3>Add Client</h3>
    <form action="{{route('clients.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="name">Name</label>
            <input type="text" name="name">
        </div>
        <div>
            <label for="ssn">SSN</label>
            <input type="text" name="ssn">
        </div>
        <div>
            <input type="file" name="file_path">
        </div>
        <input type="submit" value="Upload File">
    </form>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Enter Data</h1>
    <form action="{{route('update')}}" method="post">
        @csrf
        @method('post')
        <div>
        <label>Name:</label>
        <input type="text" name="name" value="{{ $customer->name }}" placeholder="Name">
    </div>
    <div>
        <label>Age:</label>
        <input type="number" name="age" value="{{ $customer->age }}" placeholder="Age">
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $customer->email }}" placeholder="Email">
    </div>
    <div>
        <input type="hidden" name="id" value="{{$customer->id}}">
        <input type="submit" value="Update customer">
    </div>
    </form>
</body>
</html>
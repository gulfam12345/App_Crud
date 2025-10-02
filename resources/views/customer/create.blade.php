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
    <p><a href="{{ url('customer') }}" class="btn btn-dark"> Back to customers</a></p>

    <form action="{{route('store')}}" method="post">
        @csrf
        @method('post')
        <div>
        <label>Name:</label>
        <input type="text" name="name" placeholder="Name">
    </div>
    <div>
        <label>Age:</label>
        <input type="number" name="age" placeholder="Age">
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" placeholder="Email">
    </div>
    <div>
        <input type="submit" value="Save a new customer">
    </div>
    </form>
</body>
</html>
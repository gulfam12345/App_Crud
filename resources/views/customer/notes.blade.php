<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h1>Customer</h1>
    <p><a href="{{ route('customer.create') }}" class="btn btn-primary"> + Create</a></p>
    <table class="table table-striped table-bordered ">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Age</th>
                <th>Email</th>
                <th>Created at</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->age }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        <a href="{{ url('customer/edit/' . $item->id) }}"  class="btn btn-warning mx-2">Edit</a>
                        <a href="javascript:void(0);" customer-id="{{$item->id}}"  class="btn btn-danger mx-2 delete-customer">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal" id="confirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Delete Customer</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>Are you sure to delete this customer? This operation is irreversible.</p>
        </div>
        <div class="modal-footer">
            <a class="btn btn-danger" id="deleteCustomer">Delete</a>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
    </div>
</body>
<script src="{{ asset('assets/js/jquery.js') }}"></script>
<script>
    $(document).on('click','.delete-customer',function(){
        
        let id = $(this).attr('customer-id')
       let url = "{{ url('customer/delete/') }}" + "/" + id

       $("#deleteCustomer").attr('href',url)


        $("#confirmModal").modal('show')
    })
</script>
</html>
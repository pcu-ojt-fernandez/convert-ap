<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <title>Document</title>
</head>
<body>
    @include('navbar')
    <h1>{{ $purchase_request->requester->name }}'s request from {{$purchase_request->department}}</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Unit</th>
                <th>Unit Price</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchase_request->items as $item)
                <tr>
                    <td>{{$item->item_name}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->unit}}</td>
                    <td>{{$item->unit_price}}</td>
                    <td>{{$item->total_price}}</td>
                    <td><a href="#" class="btn btn-primary">Delete</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
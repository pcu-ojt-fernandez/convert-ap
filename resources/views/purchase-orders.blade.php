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
    <table class="table">
        <thead>
            <tr>
                <th>PO Number</th>
                <th>Item Status</th>
                <th>Payment Status</th>
                <th>Total Price</th>
                <th>Date Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->po_number }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->payment_status }}</td>
                    <td>{{ $order->total_price }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td><a href="/checkorder/{{ $order->id }}">Check</a></td>
                    @if (auth()->guard()->user()->role === 'accounting')
                        <td>
                            <form action="/popaid/{{ $order->id }}" method="POST">
                                @method('PUT')
                                @csrf
                                <button>Mark as Paid</button>
                            </form>
                            <form action="/pocancel/{{ $order->id }}" method="POST">
                                @method('PUT')
                                @csrf
                                <button>Mark as Cancelled</button>
                            </form>
                        </td>
                    @endif
                    @if (auth()->user()->role === 'property')
                        <td>
                            <form action="/poreceive/{{ $order->id }}" method="POST">
                                @method('PUT')
                                @csrf
                                <button>Mark as Received</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>

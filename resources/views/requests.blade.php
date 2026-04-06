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

    <p>Create Request</p>
    <form method="POST" action="/createrequest">
        @csrf
        <input name="department">Department</input>
        <textarea name="purpose"></textarea>

        <div id="items">
            <div id="item-row">
                <input name="itemname[]">Item Name</input>
                <input name="itemquantity[]">Item Quantity</input>
                <input name="unit[]">Unit</input>
                <input name="unitprice[]">Unit Price</input>
            </div>
        </div>
        <button type="button" id="add-item-btn">Add more items</button>
        <button type="submit">Create Request</button>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Requester</th>
                <th>Department</th>
                <th>Total Amount</th>
                <th>Purpose</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($requests as $request)
                <tr>
                    <td>{{ $request->requester->name }}</td>
                    <td>{{ $request->department }}</td>
                    <td>{{ $request->total_amount }}</td>
                    <td>{{ $request->purpose }}</td>
                    <td>{{ $request->status }}</td>
                    <td><a href="/checkrequest/{{ $request->id }}" class="btn btn-primary">Check</a></td>
                    @if (auth()->user()->role !== 'user')
                        <td>
                            @if ($request->status !== 'president_approved')
                                <form method="POST" action="/createapproval/{{ $request->id }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-primary">Approve</button>
                                </form>
                                <form method="POST" action="/rejectrequest/{{ $request->id }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-primary">Reject</button>
                                </form>
                            @endif

                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
<script>
    document.getElementById('add-item-btn').addEventListener('click', function() {
        let container = document.getElementById('items');

        let newRow = document.createElement('div');
        newRow.classList.add('item-row');
        newRow.innerHTML = `
                <input name="itemname[]">Item Name</input>
                <input name="itemquantity[]">Item Quantity</input>
                <input name="unit[]">Unit</input>
                <input name="unitprice[]">Unit Price</input>
                <button type="button" class="remove-item-btn">Remove Item</button>
    `;
        container.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item-btn')) {
            e.target.parentElement.remove();
        }
    });
</script>

</html>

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
                <th>Requested by</th>
                <th>Department</th>
                <th>Approved by</th>
                <th>Status</th>
                <th>Approved At</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($approvals as $approval)
                <tr>
                    <td>{{ $approval->purchaseRequest->requester->name }}</td>
                    <td>{{ $approval->purchaseRequest->department }}</td>
                    <td>{{ $approval->approvedBy->name }}</td>
                    <td>{{ $approval->status }}</td>
                    <td>{{ $approval->approved_at }}</td>
                    <td>{{ $approval->remarks }}</td>
                    <td><a href="/checkrequest/{{ $approval->purchaseRequest->id }}" class="btn btn-primary">Check</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
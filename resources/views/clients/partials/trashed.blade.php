@if($clients->count() > 0)
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Client Name</th>
                <th>Deleted At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $client->client_name }}</td>
                    <td>{{ $client->deleted_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="text-muted">No deleted clients found.</p>
@endif


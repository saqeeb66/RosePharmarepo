<h1>Saved Leads</h1>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Message</th>
        <th>printer</th>
        <th>Created At</th>
    </tr>
    @foreach($leads as $lead)
        <tr>
            <td>{{ $lead->id }}</td>
            <td>{{ $lead->name }}</td>
            <td>{{ $lead->email }}</td>
            <td>{{ $lead->phone }}</td>
            <td>{{ $lead->message }}</td>
            <td>{{ $lead->printer }}</td>

            <td>{{ $lead->created_at }}</td>
        </tr>
    @endforeach
</table>

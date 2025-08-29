<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $data['title'] ?? 'Rent Email' }}</title>
</head>

<body>
    <h1>{{ $data['title'] ?? 'Rental Details' }}</h1>
    <p>{{ $data['body'] ?? 'Here are the details of your rent.' }}</p>
</body>

</html>

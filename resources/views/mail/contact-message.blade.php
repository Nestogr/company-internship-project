<!DOCTYPE html>
<html lang="es">
<body>
    <h1>Nuevo mensaje</h1>
    @include('mail.partials.sender', ['name' => $contact['name'], 'email' => $contact['email']])
    <p style="white-space: pre-line">{{ $contact['message'] }}</p>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<body>
    <h1>Nueva candidatura</h1>
    @include('mail.partials.sender', ['name' => $application['name'], 'email' => $application['email']])
    <p><strong>Acepta comunicaciones comerciales:</strong> {{ ($application['marketing_consent'] ?? false) ? 'Sí' : 'No' }}</p>
    <p style="white-space: pre-line">{{ $application['message'] }}</p>
</body>
</html>

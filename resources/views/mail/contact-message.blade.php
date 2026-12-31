<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<body>
    <h1>{{ __('mail.contact.title') }}</h1>
    @include('mail.partials.sender', ['name' => $contact['name'], 'email' => $contact['email']])
    <p style="white-space: pre-line">{{ $contact['message'] }}</p>
</body>
</html>

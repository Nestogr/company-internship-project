<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<body>
    <h1>{{ __('mail.application.title') }}</h1>
    @include('mail.partials.sender', ['name' => $application['name'], 'email' => $application['email']])
    <p><strong>{{ __('mail.application.marketing') }}</strong> {{ ($application['marketing_consent'] ?? false) ? __('mail.yes') : __('mail.no') }}</p>
    <p style="white-space: pre-line">{{ $application['message'] }}</p>
</body>
</html>

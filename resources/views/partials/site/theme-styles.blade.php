@php
    $primary = setting_value('theme.primary', '#667eea');
    $secondary = setting_value('theme.secondary', '#764ba2');
@endphp
<style>
    :root {
        --color-primary: {{ $primary }};
        --color-secondary: {{ $secondary }};
        --gradient-accent: linear-gradient(135deg, {{ $primary }}, {{ $secondary }});
        --gradient-primary: linear-gradient(135deg, {{ $primary }} 0%, {{ $secondary }} 50%, #f093fb 100%);
        --gradient-text: linear-gradient(135deg, {{ $primary }}, #a78bfa, #f093fb);
        --shadow-glow: 0 0 40px {{ $primary }}4d;
    }
</style>

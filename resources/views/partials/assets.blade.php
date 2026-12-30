<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : '1' }}">
<script src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : '1' }}" defer></script>
<script src="{{ asset('js/alpine.min.js') }}?v={{ file_exists(public_path('js/alpine.min.js')) ? filemtime(public_path('js/alpine.min.js')) : '1' }}" defer></script>

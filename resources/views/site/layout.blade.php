<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Masterguide Davao Mission')</title>
<meta name="description" content="@yield('description')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=Figtree:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap">
<script>(function(d){d.classList.add('js');try{var t=localStorage.getItem('mg-theme');if(t==='light'||t==='dark')d.dataset.theme=t}catch(e){}var dark=false;try{dark=matchMedia('(prefers-color-scheme: dark)').matches}catch(e){}d.dataset.mode=d.dataset.theme||(dark?'dark':'light')})(document.documentElement)</script>
<link rel="stylesheet" href="{{ asset('site/css/styles.css') }}?v={{ is_file(public_path('site/css/styles.css')) ? filemtime(public_path('site/css/styles.css')) : 1 }}">
</head>
<body>
@include('site.partials.header')
@yield('content')
@yield('scripts')
@include('site.partials.script', ['src' => 'site/js/theme.js'])
@include('site.partials.script', ['src' => 'site/js/nav.js'])
</body>
</html>

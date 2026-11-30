<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Agustinus Leonarli Pratama, web and mobile developer</title>
<meta name="description" content="Portfolio of Agustinus Leonarli Pratama (Leo), web and mobile developer: Laravel, Flutter, React Native.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script>
  // Set the theme before first paint so the page does not flash.
  try {
    var t = localStorage.getItem('tema');
    if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'gelap' : 'terang';
    document.documentElement.dataset.tema = t;
  } catch (e) {}
</script>
{{-- Relative paths, so the exported page works on GitHub Pages and when opened from disk. --}}
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip" href="#hero-judul">Skip to content</a>

<main id="isi">
@yield('content')
</main>

@include('partials.footer')

<script src="js/main.js" defer></script>
</body>
</html>

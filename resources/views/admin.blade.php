<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title inertia>Quản trị — Bee Agency</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap"
    rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/admin.js'])
  @inertiaHead
</head>

<body class="bg-[#FAF9F5] text-[#0A0A0A] antialiased font-sans">
  @inertia
</body>

</html>

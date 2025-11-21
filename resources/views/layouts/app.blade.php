<!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title>@yield('title', 'Landing')</title>
      <!-- Tailwind via CDN for quick styling -->
      <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-50">
      <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4">
          <div class="flex justify-between">
            <div class="flex space-x-4">
              <a href="/" class="flex items-center py-5 px-2 text-gray-700"> <span class="font-bold">Company</span> </a>
            </div>
            <div class="flex items-center space-x-1">
              <a href="/leads" class="py-5 px-3">Admin</a>
            </div>
          </div>
        </div>
      </nav>

      <main class="py-8">
        <div class="max-w-6xl mx-auto px-4">
          @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
          @endif
          @yield('content')
        </div>
      </main>
    </body>
    </html>

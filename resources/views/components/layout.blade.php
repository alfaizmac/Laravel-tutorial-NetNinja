{{-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body>
    <header>
        <nav>
            <h1>RMC Product</h1>
            <a href="/product">Products</a>
            <a href="/product/create">Add Product</a>
        </nav>
    </header>

    <main class="container">
        {{  $slot }}
    </main>
</body>
</html> --}}

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body>
@if (session('success'))
    <div class="px-4 py-2 bg-green-100">
        {{ session('success') }}
    </div>
@endif

    <header>
        <nav>
            <h1>RMC Product</h1>
            <a href="{{ route('product.index') }}">Products</a>
            <a href="{{ route('product.create') }}">Add Product</a>
        </nav>
    </header>

    <main class="container">
    <div class="main-display">
        {{  $slot }}
        </div>
    </main>
</body>
</html>
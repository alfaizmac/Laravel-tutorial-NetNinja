<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Website</title>
    @vite('resources/css/app.css')
</head>
<body>
    <h1>Hello Testing Laravel</h1>
    <p>Click the button below to view the list of product.</p>

    <a href="/product" class="btn mt-4 inline-block">View</a>
</body>
</html>
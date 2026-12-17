<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Relationship Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1>Inventory per Category</h1>

    @forelse ($categories as $category)
        <h3 class="mt-4">{{ $category->category }}</h3>
        <ul>
            @forelse ($category->items as $item)
                <li>
                    {{ $item->name }}
                    @if ($item->detail)
                        , {{ $item->detail->manufacturer }}, {{ $item->detail->weight }} kg
                    @endif
                </li>
            @empty
                <li class="text-muted">Belum ada item.</li>
            @endforelse
        </ul>
    @empty
        <p>Belum ada category.</p>
    @endforelse
</body>
</html>
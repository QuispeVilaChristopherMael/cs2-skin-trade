<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog</title>
</head>
<body>
    <h1>Catalog</h1>
    <ul>
        @foreach ($skins as $skin)
            <li>
                <a href="{{ route('catalog.show', $skin) }}">{{ $skin->name }}</a>
                <span>({{ $skin->rarity }} - {{ $skin->weapon_type }})</span>
            </li>
        @endforeach
    </ul>

    {{ $skins->links() }}
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $skin->name }}</title>
</head>
<body>
    <h1>{{ $skin->name }}</h1>
    <p>Weapon: {{ $skin->weapon_type }}</p>
    <p>Rarity: {{ $skin->rarity }}</p>
    @if ($skin->image)
        <img src="{{ $skin->image }}" alt="{{ $skin->name }}">
    @endif
</body>
</html>

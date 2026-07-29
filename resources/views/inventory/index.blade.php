<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
</head>
<body>
    <h1>Inventory</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($userSkins->isEmpty())
        <p>No items in inventory.</p>
    @else
        <ul>
            @foreach ($userSkins as $userSkin)
                <li>
                    {{ $userSkin->skin->name ?? 'Unknown skin' }}
                    <form action="{{ route('listings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_skin_id" value="{{ $userSkin->id }}">
                        <input type="number" step="0.01" name="price" value="100.00" required>
                        <button type="submit">List for sale</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; background:#f6f8fb; padding:28px; color:#111827; }
        .container { max-width:640px; margin:0 auto; }
        h1 { font-size:24px; margin-bottom:10px; }
        form { background:#fff; padding:16px; border-radius:10px; box-shadow:0 6px 18px rgba(15,23,42,0.06); }
        .row { margin-bottom:12px; }
        label { display:block; margin-bottom:6px; color:#374151; font-weight:600; }
        input[type="text"], input[type="number"] { padding:8px 10px; width:100%; border-radius:8px; border:1px solid #d1d5db; }
        .buttons { display:flex; gap:8px; margin-top:8px; }
        button.save { background:#2563eb; color:#fff; padding:8px 12px; border-radius:8px; border:none; cursor:pointer; }
        a.back { padding:8px 12px; border-radius:8px; background:#e5e7eb; text-decoration:none; color:#111827; }
        .errors { background:#fff7ed; color:#92400e; padding:10px; border-radius:8px; margin-bottom:10px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Product</h1>

    @if ($errors->any())
        <div class="errors">
            <strong>Fix these:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="margin-left:8px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="row">
            <label for="quantity">Quantity</label>
            <input id="quantity" name="quantity" type="number" min="0" value="{{ old('quantity', $product->quantity) }}" required>
        </div>

        <div class="row">
            <label for="price">Price</label>
            <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="buttons">
            <button class="save" type="submit">Update</button>
            <a class="back" href="{{ route('products.index') }}">Back</a>
        </div>
    </form>
</div>
</body>
</html>

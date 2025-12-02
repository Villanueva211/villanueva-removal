<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f6f8fb;
            padding: 28px;
            color: #111827;
        }
        .container { max-width: 980px; margin: 0 auto; }
        h1 { font-size: 28px; margin-bottom: 12px; }
        .topbar { display: flex; gap: 12px; align-items: center; margin-bottom: 14px; }
        .search-form { display:flex; gap:8px; align-items:center; }
        .search-form input[type="text"] {
            padding:8px 10px; border-radius:8px; border:1px solid #d1d5db; width:260px; outline:none;
        }
        .search-form button {
            padding:8px 12px; border-radius:8px; border: none; background:#2563eb; color:white; cursor:pointer;
        }
        .add-link { margin-left: auto; text-decoration:none; background:#10b981; color:#fff; padding:8px 12px; border-radius:8px; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 6px 18px rgba(15,23,42,0.06); }
        thead th { text-align:left; padding:12px 10px; background:#f3f4f6; font-weight:600; font-size:14px; }
        tbody td { padding:12px 10px; border-top:1px solid #eef2f7; }
        .actions a, .actions button { display:inline-block; padding:6px 10px; border-radius:6px; text-decoration:none; font-size:13px; margin-right:6px; border:none; cursor:pointer; }
        .edit-btn { background:#f59e0b; color:#fff; }
        .delete-btn { background:#ef4444; color:#fff; }
        .message { margin-bottom: 12px; padding:10px 12px; border-radius:8px; background:#ecfeff; color:#064e3b; }
        .no-results { text-align:center; padding:18px; color:#6b7280; }
        .pagination { margin-top:12px; }
        .form-row { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
        label { display:block; font-size:14px; margin-bottom:6px; color:#374151; }
        input[type="text"], input[type="number"] { padding:8px 10px; border-radius:8px; border:1px solid #d1d5db; width:230px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Product List</h1>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <div class="topbar">
        <form class="search-form" method="GET" action="{{ route('products.index') }}">
            <input type="text" name="search" placeholder="Search by name" value="{{ $search ?? '' }}">
            <button type="submit">Search</button>
            @if(isset($search) && $search !== '')
                <a href="{{ route('products.index') }}" style="margin-left:6px; text-decoration:none; color:#374151;">Clear</a>
            @endif
        </form>

        <a href="{{ route('products.create') }}" class="add-link">Add Product</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:6%;">ID</th>
                <th>Name</th>
                <th style="width:12%;">Quantity</th>
                <th style="width:14%;">Price</th>
                <th style="width:18%;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td style="text-align:center;">{{ $product->quantity }}</td>
                    <td style="text-align:right;">{{ number_format($product->price, 2) }}</td>
                    <td class="actions" style="text-align:center;">
                        <a class="edit-btn" href="{{ route('products.edit', $product->id) }}">Edit</a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this product?')" type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="no-results">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $products->links() }}
    </div>
</div>
</body>
</html>

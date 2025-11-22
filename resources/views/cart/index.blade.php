<h1>Your Cart</h1>

@foreach($cart as $id => $item)
    <div>
        {{ $item['name'] }} — {{ $item['quantity'] }} x ${{ $item['price'] }}
        <a href="/cart/remove/{{ $id }}">Remove</a>
    </div>
@endforeach

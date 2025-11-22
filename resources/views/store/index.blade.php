<h1>Products</h1>

@foreach($products as $product)
    <div>
        <h3>{{ $product->name }}</h3>
        <p>${{ $product->price }}</p>
        <a href="/product/{{ $product->id }}">Details</a>
        <a href="/cart/add/{{ $product->id }}">Add to Cart</a>
    </div>
@endforeach

{{ $products->links() }}

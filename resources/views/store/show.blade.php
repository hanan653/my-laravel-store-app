<h1>{{ $product->name }}</h1>
<p>{{ $product->description }}</p>
<p>${{ $product->price }}</p>

<a href="/cart/add/{{ $product->id }}">Add to Cart</a>

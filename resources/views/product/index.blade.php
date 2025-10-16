
{{-- <x-layout>
    
    <h2>Products List</h2>
    
    @if($greeting == "hello")
        <p>Hi fomr inside the if statement</p>
    @endif

    <ul>
    @foreach ($products as $product)
        <li>
            <p>
            {{ $product["name"] }}
            </p>
            <a href="/product/{{ $product["id"] }}">View Product</a>
        </li>
    @endforeach
    </ul>
    
    <a href="/" class="btm">Home</a>
</x-layout> --}}

{{-- <x-layout>
    
    <h2>Products List</h2>


    <ul>
    @foreach ($products as $product)
        <li>
            <x-card href="/product/{{ $product->id }}" :highlight="$product['price'] > 50">
                <h3>{{ $product->name }}</h3>
            </x-card>
        </li>
    @endforeach
    </ul>

</x-layout> --}}

<x-layout>
    
    <h2>List of Products Available</h2>
    <ul>
    @foreach ($products as $product)
        <li>
            <x-card href="{{ route('product.show', $product->id) }}" :highlight="$product['price'] > 50">
                <div class="details-product">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->brand->name }}</p>
                </div>
            </x-card>
        </li>
    @endforeach
    </ul>

    {{ $products->links() }}
</x-layout>
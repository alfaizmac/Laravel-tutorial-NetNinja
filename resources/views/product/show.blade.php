@push('styles')
@vite('resources/css/show.css')
@endpush

<x-layout>
    <h2>{{ $product->name }}</h2>

    <div class="card-full-detail">
        <p><strong>Price:</strong> {{ $product->price }} Pesos</p>
        <p><strong>Description:</strong></p>
        <p>{{ $product->description }}</p>
    </div>

  <div class=" bg-white px-4 pb-4 pt-1 my-4 rounded text-start">
    <h3>Brand Information</h3>
    <p><strong>Brand name:</strong> {{ $product->brand->name }}</p>
    <p><strong>Location:</strong> {{ $product->brand->location }}</p>
    <p><strong>About the Brand:</strong></p>
    <p>{{ $product->brand->description }}</p>
  </div>

  <form action="{{ route('product.delete', $product->id) }}" method="POST">
  @csrf
  @method('DELETE')
    <button type="submit" class="btn my-4">
       Delete Product
    </button>
  </form>

</x-layout>

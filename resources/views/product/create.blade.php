<x-layout>
      <form action="{{ route('product.store') }}" method="POST">
    <!-- CSRF token for security -->
    @csrf

    <h2>Add Product</h2>

    <!-- ninja Name -->
    <label for="name">Product Name:</label>
    <input 
      type="text" 
      id="name" 
      name="name" 
      value="{{ old('name') }}"
      required
      placeholder="Name"
    >

    <!-- ninja Strength -->
    <label for="price">Product price (0-100):</label>
    <input 
      type="number" 
      id="price" 
      name="price" 
      value="{{ old('price') }}"
      required
    >

    <!-- ninja Bio -->
    <label for="description">Description:</label>
    <textarea
      rows="5"
      id="description" 
      name="description" 
      required
    >{{ old('description') }}</textarea>

    <!-- select a dojo -->
    <label for="brand_id">Brand:</label>
    <select id="brand_id" name="brand_id" required>
      <option value="" disabled selected>Select a Brand</option>
      @foreach ($brands as $brand)
        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
          {{ $brand->name }}
        </option>
      @endforeach
    </select>

    <button type="submit" class="btn mt-4">Add Product</button>

    <!-- validation errors -->
    @if ($errors->any())
      <div class="px-4 py-2 bg-red-100">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </form>
</x-layout>
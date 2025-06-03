<div class="bg-white rounded-lg shadow p-4">
    <div class="relative">
        @if($menuItem->photo_url)
            <img src="{{ $menuItem->photo_url }}" alt="{{ $menuItem->name }}" class="w-full h-48 object-cover rounded">
        @endif
        @if($menuItem->discount_percentage > 0)
            <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded">
                -{{ $menuItem->discount_percentage }}%
            </div>
        @endif
    </div>

    <div class="mt-4">
        <h3 class="text-lg font-semibold">{{ $menuItem->name }}</h3>
        <p class="text-gray-600 text-sm mt-1">{{ $menuItem->description }}</p>

        <div class="mt-2">
            @if($menuItem->discount_percentage > 0)
                <span class="text-gray-500 line-through text-sm">
                    Rp {{ number_format($menuItem->price, 0, ',', '.') }}
                </span>
                <span class="text-lg font-bold text-primary ml-2">
                    Rp {{ number_format($menuItem->price * (1 - $menuItem->discount_percentage/100), 0, ',', '.') }}
                </span>
            @else
                <span class="text-lg font-bold text-primary">
                    Rp {{ number_format($menuItem->price, 0, ',', '.') }}
                </span>
            @endif
        </div>

        @if($menuItem->status === 'available')
            <div class="mt-4">
                <form class="add-to-cart-form" data-menu-id="{{ $menuItem->id }}">
                    <div class="flex items-center gap-2">
                        <input type="number"
                               name="quantity"
                               value="1"
                               min="1"
                               class="w-20 px-2 py-1 border rounded">
                        <button type="submit"
                                class="bg-primary text-white px-4 py-2 rounded hover:bg-primary-dark">
                            Add to Cart
                        </button>
                    </div>
                    <textarea name="notes"
                              placeholder="Special instructions"
                              class="mt-2 w-full px-2 py-1 border rounded text-sm"></textarea>
                </form>
            </div>
        @else
            <div class="mt-4">
                <span class="text-red-500">Currently Unavailable</span>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const menuId = form.dataset.menuId;
        const quantity = form.querySelector('input[name="quantity"]').value;
        const notes = form.querySelector('textarea[name="notes"]').value;

        try {
            const response = await fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    menu_item_id: menuId,
                    quantity,
                    notes
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Error adding to cart');
            }

            // Update cart count in navbar
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }

            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Added to Cart!',
                text: data.message,
                timer: 1500
            });

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: error.message || 'Failed to add item to cart'
            });
        }
    });
});
</script>
@endpush

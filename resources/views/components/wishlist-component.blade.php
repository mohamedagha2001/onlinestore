<style>
    .wishlist-button {
        padding: 8px 16px;
        background: #ffffff;
        border: 2px solid #e0e0e0;
        border-radius: 4px;
        color: #333;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .wishlist-button:hover {
        border-color: #9f0948;
        color: #9f0948;
    }

    .wishlist-button.active {
        background-color: #9f0948;
        border-color: #9f0948;
        color: white;
    }

    .wishlist-button:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
</style>

<!-- Add this in your product card/view -->
<button
    class="wishlist-button mt-2 {{ auth()->check() && auth()->user()->wishlist->contains($product->id) ? 'active' : '' }}"
    id="wishlist-btn-{{ $product->id }}" data-product-id="{{ $product->id }}">
    {{ auth()->check() && auth()->user()->wishlist->contains($product->id) ? '♡ Remove' : '❤️ Add to Wishlist' }}
</button>

@section('scripts')
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.wishlist-button').forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.dataset.productId;
                    const button = this;
                    const originalText = button.innerHTML;

                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                    button.disabled = true;

                    fetch(`/wishlist/add/${productId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            button.classList.toggle('active');
                            button.innerHTML = button.classList.contains('active') ? '♡ Remove' : '❤️ Add to Wishlist';

                            // الرسالة ستظهر في المنتصف الآن
                            Swal.fire({
                                position: 'center',
                                icon: data.status === 'added' ? 'success' : 'info',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 2000,
                                background: '#fff',
                                backdrop: false
                            });
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                position: 'center',
                                icon: 'error',
                                title: 'Something went wrong',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            button.innerHTML = originalText;
                        })
                        .finally(() => {
                            button.disabled = false;
                        });
                });
            });
        });
    </script>
@endsection
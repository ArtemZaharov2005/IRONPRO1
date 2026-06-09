    </div> <!-- Close container -->

    <footer class="mt-auto py-5" style="background-color: var(--bg-dark); border-top: 1px solid var(--border);">
        <div class="container text-center">
            <h3 class="fw-black mb-3">IRON<span style="color: var(--accent);">PRO</span></h3>
            <p style="color: var(--text-desc); font-size: 1rem; margin-bottom: 0;">&copy; 2026 IRONPRO. Топливо для твоей победы.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        

        const cartButtons = document.querySelectorAll('.add-to-cart-btn');
        const badge = document.getElementById('cartBadge');
        const toastEl = document.getElementById('cartToast');
        const toast = toastEl ? new bootstrap.Toast(toastEl, {delay: 3000}) : null;

        cartButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                let productId = this.getAttribute('data-id');
                let originalIcon = this.innerHTML;
                

                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                
                let formData = new FormData();
                formData.append('action', 'add_to_cart');
                formData.append('product_id', productId);

                fetch('ajax_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success') {

                        if (badge) {
                            badge.innerText = data.cart_count;
                            badge.classList.remove('d-none');
                        }

                        if (toast) toast.show();
                    }

                    this.innerHTML = originalIcon;
                })
                .catch(err => {
                    console.error("Ошибка добавления:", err);
                    this.innerHTML = originalIcon;
                });
            });
        });


        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        if(searchInput && searchResults) {
            searchInput.addEventListener('input', function() {
                let query = this.value.trim();
                
                if(query.length >= 2) {
                    fetch('ajax_handler.php?action=search&query=' + encodeURIComponent(query))
                    .then(res => res.json())
                    .then(data => {
                        searchResults.innerHTML = data.html;
                        searchResults.style.display = 'block';
                    })
                    .catch(err => console.error("Ошибка поиска:", err));
                } else {
                    searchResults.style.display = 'none';
                }
            });


            document.addEventListener('click', function(e) {
                if(!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
            });
        }
    });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Terminal — Quick Mart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --card: #243447;
            --border: #334155;
            --accent: #f59e0b;
            --text: #f1f5f9;
            --muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            background: #1a2540;
            border-bottom: 1px solid var(--border);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand {
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
        }

        .cashier-info {
            font-size: 13px;
            color: var(--muted);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--muted);
        }

        .btn-nav {
            padding: 6px 14px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s;
        }

        .btn-nav:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .pos-layout {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .products-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .category-bar {
            padding: 10px 16px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            gap: 8px;
            overflow-x: auto;
            flex-shrink: 0;
        }

        .cat-btn {
            padding: 7px 16px;
            border-radius: 20px;
            border: 2px solid var(--border);
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.15s;
            font-family: inherit;
        }

        .cat-btn.active,
        .cat-btn:hover {
            border-color: var(--accent);
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent);
        }

        .search-bar {
            padding: 10px 16px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .search-bar input {
            width: 100%;
            padding: 8px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .search-bar input:focus {
            border-color: var(--accent);
        }

        .products-grid {
            flex: 1;
            padding: 14px;
            overflow-y: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 10px;
            align-content: start;
        }

        .product-card {
            background: var(--card);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 14px 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.15s;
            position: relative;
        }

        .product-card:hover {
            border-color: var(--accent);
            background: #1e3a5f;
            transform: translateY(-2px);
        }

        .product-card.out-of-stock {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .product-emoji {
            font-size: 32px;
            margin-bottom: 6px;
        }

        .product-name {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .product-price {
            font-size: 14px;
            color: var(--accent);
            font-weight: 700;
        }

        .product-stock {
            font-size: 10px;
            color: var(--muted);
            margin-top: 2px;
        }

        .stock-low {
            color: #ef4444 !important;
        }

        .cart-panel {
            width: 300px;
            background: #1a2540;
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h3 {
            font-size: 15px;
            font-weight: 600;
        }

        .btn-clear {
            font-size: 11px;
            color: #ef4444;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 10px 12px;
        }

        .cart-empty {
            text-align: center;
            color: var(--muted);
            margin-top: 40px;
            font-size: 14px;
        }

        .cart-item {
            background: var(--card);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .item-emoji {
            font-size: 22px;
            flex-shrink: 0;
        }

        .item-info {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-price {
            font-size: 11px;
            color: var(--accent);
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .qty-btn {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #334155;
            color: var(--text);
            transition: background 0.1s;
        }

        .qty-btn:hover {
            background: var(--accent);
            color: #1a1a2e;
        }

        .qty-num {
            font-size: 13px;
            font-weight: 700;
            min-width: 18px;
            text-align: center;
        }

        .remove-btn {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: none;
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
            margin: 10px 0;
            padding-top: 10px;
            border-top: 1px solid var(--border);
        }

        .btn-checkout {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: var(--accent);
            color: #1a1a2e;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
            margin-top: 4px;
        }

        .btn-checkout:hover {
            background: #d97706;
        }

        .btn-checkout:disabled {
            background: #334155;
            color: #64748b;
            cursor: not-allowed;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            width: 400px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal h2 {
            font-size: 18px;
            margin-bottom: 20px;
            text-align: center;
        }

        .method-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .method-tab {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: 2px solid var(--border);
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.15s;
        }

        .method-tab.active {
            border-color: var(--accent);
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent);
        }

        .cash-input {
            width: 100%;
            padding: 12px 14px;
            background: var(--bg);
            border: 2px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 20px;
            font-family: inherit;
            text-align: center;
            outline: none;
            margin-bottom: 12px;
        }

        .cash-input:focus {
            border-color: var(--accent);
        }

        .change-display {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        .change-ok {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        .change-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .modal-total {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
            margin: 16px 0;
        }

        .btn-confirm {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #22c55e;
            color: #1a1a2e;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-confirm:disabled {
            background: #334155;
            color: #64748b;
            cursor: not-allowed;
        }

        .btn-cancel-modal {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            margin-top: 8px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-left">
            <div class="brand">🏪 Quick Mart POS</div>
            <div class="cashier-info">👤 {{ auth()->user()->name }}</div>
        </div>
        <div class="header-right">
            <span id="clock" style="font-weight:600;color:var(--text);"></span>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn-nav">📊 Admin Panel</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-nav">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="pos-layout">
        <div class="products-panel">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="🔍 Search product..." oninput="filterProducts()">
            </div>
            <div class="category-bar">
                <button class="cat-btn active" onclick="filterCategory('All', this)">All</button>
                @foreach($categories as $cat)
                <button class="cat-btn" onclick="filterCategory('{{ $cat }}', this)">{{ $cat }}</button>
                @endforeach
            </div>
            <div class="products-grid" id="productsGrid">
                @foreach($products as $product)
                <div class="product-card {{ $product->stock <= 0 ? 'out-of-stock' : '' }}"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-emoji="{{ $product->emoji }}"
                    data-category="{{ $product->category }}"
                    data-stock="{{ $product->stock }}"
                    onclick="addToCart(this)">
                    <div class="product-emoji">{{ $product->emoji }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">${{ number_format($product->price, 2) }}</div>
                    <div class="product-stock {{ $product->stock <= 5 ? 'stock-low' : '' }}">
                        {{ $product->stock <= 0 ? 'Out of stock' : 'Stock: ' . $product->stock }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="cart-panel">
            <div class="cart-header">
                <h3>🛒 Cart <span id="cartCount" style="background:var(--accent);color:#1a1a2e;border-radius:20px;padding:1px 8px;font-size:12px;margin-left:4px;display:none;">0</span></h3>
                <button class="btn-clear" onclick="clearCart()">Clear All</button>
            </div>
            <div class="cart-items" id="cartItems">
                <div class="cart-empty" id="cartEmpty">
                    <div style="font-size:40px;margin-bottom:10px;">🛒</div>
                    No items yet.<br>Tap products to add.
                </div>
            </div>
            <div class="cart-footer">
                <div class="summary-row"><span style="color:var(--muted);">Subtotal</span><span id="subtotal">$0.00</span></div>
                <div class="summary-row"><span style="color:var(--muted);">Tax (8%)</span><span id="taxDisplay">$0.00</span></div>
                <div class="summary-row total"><span>Total</span><span id="totalDisplay">$0.00</span></div>
                <button class="btn-checkout" id="checkoutBtn" onclick="openPayment()" disabled>
                    Proceed to Payment →
                </button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="paymentModal">
        <div class="modal">
            <h2>💳 Payment</h2>
            <div class="modal-total" id="modalTotal">$0.00</div>
            <div class="method-tabs">
                <button class="method-tab active" onclick="selectMethod('Cash', this)">💵 Cash</button>
                <button class="method-tab" onclick="selectMethod('Card', this)">💳 Card</button>
                <button class="method-tab" onclick="selectMethod('QR Pay', this)">📱 QR Pay</button>
            </div>
            <div id="cashSection">
                <label style="font-size:13px;color:var(--muted);display:block;margin-bottom:6px;">Cash Received</label>
                <input type="number" class="cash-input" id="cashInput" placeholder="0.00" oninput="calcChange()" step="0.01" min="0">
                <div id="changeDisplay" style="display:none;"></div>
            </div>
            <div id="cardSection" style="display:none;text-align:center;padding:20px;background:var(--bg);border-radius:12px;color:var(--muted);margin-bottom:12px;">
                💳 Tap or swipe card on terminal
            </div>
            <div id="qrSection" style="display:none;text-align:center;padding:20px;background:var(--bg);border-radius:12px;color:var(--muted);margin-bottom:12px;">
                📱 Customer scans QR code to pay
            </div>
            <button class="btn-confirm" id="confirmBtn" onclick="processPayment()" disabled>✓ Confirm Payment</button>
            <button class="btn-cancel-modal" onclick="closePayment()">← Cancel</button>
        </div>
    </div>

    {{-- Store route and app URL as JS variables so fetch works correctly --}}
    <script>
        const STORE_ORDER_URL = window.location.origin + "/cashier/orders";
        const APP_URL = window.location.origin;
        const CSRF_TOKEN = "{{ csrf_token() }}";
    </script>

    <script>
        let cart = [];
        let activeCategory = 'All';
        let selectedMethod = 'Cash';
        const TAX_RATE = 0.08;

        function updateClock() {
            document.getElementById('clock').textContent = new Date().toLocaleTimeString();
        }
        setInterval(updateClock, 1000);
        updateClock();

        function addToCart(el) {
            if (el.classList.contains('out-of-stock')) return;
            const id = parseInt(el.dataset.id);
            const existing = cart.find(i => i.id === id);
            const maxStock = parseInt(el.dataset.stock);
            if (existing) {
                if (existing.qty >= maxStock) {
                    alert('Not enough stock!');
                    return;
                }
                existing.qty++;
            } else {
                cart.push({
                    id,
                    name: el.dataset.name,
                    price: parseFloat(el.dataset.price),
                    emoji: el.dataset.emoji,
                    qty: 1
                });
            }
            renderCart();
        }

        function changeQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function removeItem(id) {
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const count = cart.reduce((s, i) => s + i.qty, 0);
            const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
            const tax = subtotal * TAX_RATE;
            const total = subtotal + tax;

            document.getElementById('cartCount').textContent = count;
            document.getElementById('cartCount').style.display = count > 0 ? '' : 'none';
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('taxDisplay').textContent = '$' + tax.toFixed(2);
            document.getElementById('totalDisplay').textContent = '$' + total.toFixed(2);
            document.getElementById('checkoutBtn').disabled = cart.length === 0;

            if (cart.length === 0) {
                container.innerHTML = '<div class="cart-empty"><div style="font-size:40px;margin-bottom:10px;">🛒</div>No items yet.<br>Tap products to add.</div>';
                return;
            }

            let html = '';
            cart.forEach(item => {
                html += `<div class="cart-item">
            <span class="item-emoji">${item.emoji}</span>
            <div class="item-info">
                <div class="item-name">${item.name}</div>
                <div class="item-price">$${(item.price * item.qty).toFixed(2)}</div>
            </div>
            <div class="qty-control">
                <button class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
                <span class="qty-num">${item.qty}</span>
                <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                <button class="remove-btn" onclick="removeItem(${item.id})">✕</button>
            </div>
        </div>`;
            });
            container.innerHTML = html;
        }

        function filterCategory(cat, btn) {
            activeCategory = cat;
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterProducts();
        }

        function filterProducts() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const matchCat = activeCategory === 'All' || card.dataset.category === activeCategory;
                const matchSearch = card.dataset.name.toLowerCase().includes(search);
                card.style.display = (matchCat && matchSearch) ? '' : 'none';
            });
        }

        function openPayment() {
            if (cart.length === 0) return;
            const total = cart.reduce((s, i) => s + i.price * i.qty, 0) * (1 + TAX_RATE);
            document.getElementById('modalTotal').textContent = '$' + total.toFixed(2);
            document.getElementById('cashInput').value = '';
            document.getElementById('changeDisplay').style.display = 'none';
            document.getElementById('confirmBtn').disabled = true;
            document.getElementById('paymentModal').classList.add('show');
            selectMethod('Cash', document.querySelector('.method-tab'));
        }

        function closePayment() {
            document.getElementById('paymentModal').classList.remove('show');
        }

        function selectMethod(method, btn) {
            selectedMethod = method;
            document.querySelectorAll('.method-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('cashSection').style.display = method === 'Cash' ? '' : 'none';
            document.getElementById('cardSection').style.display = method === 'Card' ? '' : 'none';
            document.getElementById('qrSection').style.display = method === 'QR Pay' ? '' : 'none';
            document.getElementById('confirmBtn').disabled = method === 'Cash';
            if (method !== 'Cash') document.getElementById('confirmBtn').disabled = false;
        }

        function calcChange() {
            const total = cart.reduce((s, i) => s + i.price * i.qty, 0) * (1 + TAX_RATE);
            const given = parseFloat(document.getElementById('cashInput').value);
            const disp = document.getElementById('changeDisplay');
            const confirmBtn = document.getElementById('confirmBtn');
            disp.style.display = '';
            if (isNaN(given) || given < total) {
                const need = total - (isNaN(given) ? 0 : given);
                disp.className = 'change-display change-error';
                disp.textContent = 'Need $' + need.toFixed(2) + ' more';
                confirmBtn.disabled = true;
            } else {
                disp.className = 'change-display change-ok';
                disp.textContent = 'Change: $' + (given - total).toFixed(2);
                confirmBtn.disabled = false;
            }
        }

        async function processPayment() {
            const cashGiven = parseFloat(document.getElementById('cashInput').value) || null;

            const payload = {
                items: cart.map(i => ({
                    id: i.id,
                    qty: i.qty
                })),
                payment_method: selectedMethod,
                cash_given: cashGiven,
            };

            document.getElementById('confirmBtn').disabled = true;
            document.getElementById('confirmBtn').textContent = 'Processing...';

            try {
                const res = await fetch(STORE_ORDER_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();

                if (data.success) {
                    closePayment();
                    clearCart();
                    window.location.href = APP_URL + '/cashier/orders/' + data.order_id + '/receipt';
                } else {
                    alert('Error: ' + (data.message || 'Something went wrong.'));
                    document.getElementById('confirmBtn').disabled = false;
                    document.getElementById('confirmBtn').textContent = '✓ Confirm Payment';
                }
            } catch (e) {
                alert('Network error. Please try again.\n\nMake sure php artisan serve is running!');
                document.getElementById('confirmBtn').disabled = false;
                document.getElementById('confirmBtn').textContent = '✓ Confirm Payment';
            }
        }
    </script>
</body>

</html>
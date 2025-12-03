# CoreJS/JQuery Code Examples (Before Conversion)

This document shows what the **original CoreJS code looked like** before Alpine.js conversion. Use these patterns to identify code snippets in your original files or git history.

## Pattern 1: Global Variables & Manual DOM Manipulation

### Original CoreJS Pattern:
```javascript
// Global variables
let cart = [];
let products = [];
let selectedPaymentMethod = null;

// Manual DOM references
const menuDiv = document.getElementById('menu');
const cartList = document.getElementById('cart');
const totalEl = document.getElementById('total');

// Manual rendering function
function renderCart() {
    cartList.innerHTML = '';
    let total = 0;
    const cartItemCounts = {};
    cart.forEach(item => {
        cartItemCounts[item.name] ? cartItemCounts[item.name].quantity++ 
            : cartItemCounts[item.name] = { ...item, quantity: 1 };
    });
    Object.values(cartItemCounts).forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        const li = document.createElement('li');
        li.className = 'flex justify-between items-start pb-3';
        li.innerHTML = `
            <div>
                <h4 class="font-semibold">${item.name} x ${item.quantity}</h4>
                <p class="text-sm text-gray-600">$${itemTotal.toFixed(2)}</p>
            </div>
            <button onclick="removeItemFromCart('${item.name}')" class="text-mcd-red hover:text-red-700">✕</button>
        `;
        cartList.appendChild(li);
    });
    totalEl.textContent = total.toFixed(2);
}
```

### HTML with onclick handlers:
```html
<button onclick="showQuantityModal(${index})" class="w-full px-4 py-2 bg-red-100 text-mcd-red rounded">
    Add to Order
</button>
```

---

## Pattern 2: Manual Table Building & Event Listeners

### Original CoreJS Pattern:
```javascript
async function loadProducts(){
    const res = await fetch('/KIOSK/public/api/products.php');
    const data = await res.json();
    productsData = data;
    
    // Manual HTML string building
    document.getElementById('rows').innerHTML = data.map((p, index) => {
        return `
        <tr class="border-t" data-product-id="${p.id}">
            <td class="py-2">${escapeHtml(p.name)}</td>
            <td>${escapeHtml(p.category || '')}</td>
            <td>₱${parseFloat(p.price).toFixed(2)}</td>
            <td>${escapeHtml(p.added_by ?? '')}</td>
            <td>${escapeHtml(p.date_added)}</td>
            <td>
                <button data-edit-index="${index}" class="edit-btn text-blue-600 hover:text-blue-800 text-sm underline mr-2">Edit</button>
                <button data-delete-id="${p.id}" class="delete-btn text-red-600 hover:text-red-800 text-sm underline">Delete</button>
            </td>
        </tr>
        `;
    }).join('');
    
    // Manual event listener attachment
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const index = parseInt(this.getAttribute('data-edit-index'));
            const product = productsData[index];
            editProduct(product.id, product.name, product.price, product.category || '', product.image_url || '');
        });
    });
    
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-delete-id'));
            deleteProduct(id);
        });
    });
}
```

### Form submission pattern:
```javascript
document.getElementById('addBtn').addEventListener('click', async ()=>{
    const name = document.getElementById('pname').value.trim();
    const priceValue = document.getElementById('pprice').value.trim();
    const price = parseFloat(priceValue);
    const image_url = document.getElementById('pimg').value.trim();
    const category = document.getElementById('pcategory').value.trim() || 'Uncategorized';
    
    if(!name){ alert('Product name is required'); return; }
    if(!priceValue || isNaN(price) || price <= 0){ alert('Please enter a valid price'); return; }
    
    const res = await fetch('/KIOSK/public/api/products.php',{
        method:'POST', 
        headers:{'Content-Type':'application/json'}, 
        body:JSON.stringify({name, price, image_url, category})
    });
    if(!res.ok){ const e = await res.json(); alert(e.error||'Failed'); return; }
    cancelEdit();
    await loadProducts();
});
```

---

## Pattern 3: Manual Filtering & Class Toggling

### Original CoreJS Pattern:
```javascript
let orders = [];
let currentFilter = 'all';

function filterOrders(status) {
    currentFilter = status;
    fetchOrders(status === 'all' ? null : status);
    
    // Manual CSS class manipulation
    document.querySelectorAll('[id^="filter"]').forEach(btn => {
        btn.classList.remove('bg-red-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    const activeBtn = document.getElementById(`filter${status.charAt(0).toUpperCase() + status.slice(1)}`) || document.getElementById('filterAll');
    if (activeBtn) {
        activeBtn.classList.remove('bg-gray-200', 'text-gray-700');
        activeBtn.classList.add('bg-red-600', 'text-white');
    }
}

function renderOrders() {
    const container = document.getElementById('ordersContainer');
    const emptyState = document.getElementById('emptyState');
    
    if (orders.length === 0) {
        container.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }
    
    container.classList.remove('hidden');
    emptyState.classList.add('hidden');
    
    // Manual HTML string building
    container.innerHTML = orders.map(order => {
        const status = order.status || 'pending';
        const statusColors = {
            pending: 'bg-yellow-100 text-yellow-800 border-yellow-300',
            received: 'bg-blue-100 text-blue-800 border-blue-300',
            completed: 'bg-green-100 text-green-800 border-green-300'
        };
        const statusColor = statusColors[status] || statusColors.pending;
        const date = new Date(order.date_added);
        const timeStr = date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
        return `
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition cursor-pointer" onclick="showOrderDetails(${order.id})">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-lg">Order #${order.id}</h3>
                        <p class="text-sm text-gray-600">${timeStr}</p>
                    </div>
                    <span class="px-2 py-1 rounded text-xs font-semibold border ${statusColor}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>
                </div>
                <div class="border-t pt-3 mt-3">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-bold text-lg text-red-600">₱${parseFloat(order.total_amount).toFixed(2)}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Payment:</span>
                        <span class="text-sm font-semibold">${order.payment_method || 'Not specified'}</span>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}
```

### HTML with onclick:
```html
<button id="filterAll" onclick="filterOrders('all')" class="px-4 py-2 bg-red-600 text-white rounded text-sm font-semibold">All Orders</button>
<button id="filterPending" onclick="filterOrders('pending')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300">Pending</button>
```

---

## Pattern 4: Modal Management & HTML String Building

### Original CoreJS Pattern:
```javascript
let currentOrderId = null;

async function viewOrderDetails(orderId) {
    try {
        const res = await fetch(`/KIOSK/public/api/orders.php?id=${orderId}`);
        if (!res.ok) {
            const data = await res.json();
            throw new Error(data.error || 'Failed to fetch order details');
        }
        const order = await res.json();
        currentOrderId = orderId;
        
        const modal = document.getElementById('orderModal');
        const modalNumber = document.getElementById('modalOrderNumber');
        const modalContent = document.getElementById('modalOrderContent');
        
        modalNumber.textContent = `Order #${order.id}`;
        
        const date = new Date(order.date_added);
        const dateStr = date.toLocaleString('en-US');
        
        // Manual HTML string building with template literals
        modalContent.innerHTML = `
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-600">Order #:</span>
                        <span class="font-semibold ml-2">#${order.id}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Date:</span>
                        <span class="font-semibold ml-2">${dateStr}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Payment Method:</span>
                        <span class="font-semibold ml-2">${order.payment_method || 'Not specified'}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Status:</span>
                        <span class="font-semibold ml-2 px-2 py-1 rounded text-sm ${order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : order.status === 'received' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">${(order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1)}</span>
                    </div>
                </div>
                <hr>
                <div class="space-y-2">
                    <h3 class="font-bold text-lg">Items:</h3>
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Item</th>
                                <th class="text-right py-2">Quantity</th>
                                <th class="text-right py-2">Unit Price</th>
                                <th class="text-right py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${order.items && order.items.length > 0 ? order.items.map(item => `
                                <tr class="border-b">
                                    <td class="py-2">${escapeHtml(item.product_name)}</td>
                                    <td class="text-right py-2">${item.quantity}</td>
                                    <td class="text-right py-2">₱${parseFloat(item.unit_price).toFixed(2)}</td>
                                    <td class="text-right py-2 font-semibold">₱${parseFloat(item.line_total).toFixed(2)}</td>
                                </tr>
                            `).join('') : '<tr><td colspan="4" class="text-center py-4 text-gray-600">No items found</td></tr>'}
                        </tbody>
                        <tfoot>
                            <tr class="border-t font-bold">
                                <td colspan="3" class="py-2 text-right">Total:</td>
                                <td class="text-right py-2 text-red-600">₱${parseFloat(order.total_amount).toFixed(2)}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        `;
        
        // Manual class manipulation to show modal
        modal.classList.remove('hidden');
    } catch (e) {
        console.error('Error fetching order details:', e);
        alert('Failed to load order details: ' + e.message);
    }
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
    currentOrderId = null;
}
```

### HTML Modal:
```html
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 id="modalOrderNumber" class="text-xl font-bold">Order Details</h2>
            <button onclick="closeOrderModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <div id="modalOrderContent"></div>
        <div id="modalOrderActions" class="mt-4 flex gap-2">
            <button onclick="printCurrentOrderPDF()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Print PDF</button>
            <button onclick="closeOrderModal()" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Close</button>
        </div>
    </div>
</div>
```

---

## Key Differences Summary:

1. **State Management:** Global variables vs Alpine `x-data` reactive state
2. **DOM Updates:** Manual `innerHTML` and `createElement` vs `x-for` templates
3. **Event Handling:** `onclick` attributes and `addEventListener` vs `@click` directives
4. **Class Toggling:** Manual `classList.add/remove` vs `:class` bindings
5. **Visibility:** Manual `hidden` class manipulation vs `x-show` directives
6. **Data Binding:** Manual `textContent`/`innerHTML` vs `x-text`/`x-model`


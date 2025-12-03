# Alpine.js Migration Worksheet Guide

## Row 1: Basic State Management & Event Handling (Cart System)

### Explanation (2-3 sentences):
**CoreJS/JQuery Version:** The cart system uses global variables (`cart`, `products`) and manual DOM manipulation with `document.getElementById()` and `innerHTML` to update the cart display. Event handlers are attached using `onclick` attributes in HTML, and functions like `renderCart()` manually build HTML strings and insert them into the DOM.

**Alpine.js Version:** The cart system uses Alpine's reactive state management with `x-data="kioskApp()"` containing `cart` and `products` arrays. The cart is rendered declaratively using `x-for` directives that automatically update when the state changes. Event handlers use `@click` directives that call Alpine methods, eliminating the need for manual DOM manipulation.

### Code Snippets to Screenshot:

**CoreJS/JQuery Side:**
- **File:** `public/kiosk.php` (original version before conversion)
- **Lines to screenshot:** 
  - Global variables: `let cart = []; let products = [];` (around line 176-177)
  - `renderCart()` function that builds HTML manually (around lines 270-289)
  - HTML with `onclick` handlers: `<button onclick="showQuantityModal(${index})">` (around line 241)

**Alpine.js Side:**
- **File:** `public/kiosk.php` (current converted version)
- **Lines to screenshot:**
  - Alpine component setup: `<body x-data="kioskApp()" x-init="init()">` (line 10)
  - State definition in `kioskApp()`: `cart: [], products: []` (inside the function, around lines 200-210)
  - Template with `x-for`: `<template x-for="item in cartSummary" :key="item.name">` (around lines 33-41)
  - Event handler: `<button @click="showQuantityModal(item, index)">` (around line 280)

---

## Row 2: CRUD Operations (Product Management)

### Explanation (2-3 sentences):
**CoreJS/JQuery Version:** Product management uses `fetch()` API calls and then manually builds table rows by creating DOM elements with `document.createElement()` and setting `innerHTML`. Event listeners are attached using `addEventListener()` after the DOM is built, and form submission is handled by manually reading input values with `getElementById().value`.

**Alpine.js Version:** Product management uses Alpine's `x-model` for two-way data binding on form inputs, automatically syncing with the `form` object in component state. The product table is rendered declaratively using `x-for` that loops through the `products` array, and form actions use `@click` handlers that call Alpine methods which directly manipulate the reactive state, causing automatic UI updates.

### Code Snippets to Screenshot:

**CoreJS/JQuery Side:**
- **File:** `public/admin/products.php` (original version before conversion)
- **Lines to screenshot:**
  - Manual table building: `document.getElementById('rows').innerHTML = data.map(...)` (around lines 58-72)
  - Event listener attachment: `document.querySelectorAll('.edit-btn').forEach(btn => { btn.addEventListener(...) })` (around lines 74-81)
  - Form submission: `document.getElementById('addBtn').addEventListener('click', async ()=>{ ... })` (around lines 149-163)

**Alpine.js Side:**
- **File:** `public/admin/products.php` (current converted version)
- **Lines to screenshot:**
  - Form inputs with `x-model`: `<input x-model="form.name" />` (around lines 34-45)
  - Table with `x-for`: `<template x-for="(p, index) in products" :key="p.id">` (around lines 78-90)
  - Button with `@click`: `<button @click="addProduct()">` (around lines 48-55)
  - Alpine component function: `function productsApp() { return { products: [], form: {...}, ... } }` (around lines 100-200)

---

## Row 3: Filtering & Status Updates (POS Order Management)

### Explanation (2-3 sentences):
**CoreJS/JQuery Version:** Order filtering uses a `filterOrders()` function that manually toggles CSS classes on buttons using `classList.add()` and `classList.remove()`, then calls `fetchOrders()` and `renderOrders()` which rebuilds the entire order grid HTML using string concatenation. Status updates require manually finding and updating DOM elements after API calls complete.

**Alpine.js Version:** Order filtering uses Alpine's reactive `currentFilter` state that automatically updates button styles through `:class` bindings based on the current filter value. Orders are rendered using `x-for` directives that reactively update when the `orders` array changes, and filter buttons use `@click` handlers that update the state, triggering automatic re-rendering without manual DOM manipulation.

### Code Snippets to Screenshot:

**CoreJS/JQuery Side:**
- **File:** `public/admin/pos.php` (original version before conversion)
- **Lines to screenshot:**
  - Manual filter function: `function filterOrders(status) { ... document.querySelectorAll('[id^="filter"]').forEach(...) }` (around lines 89-104)
  - Manual rendering: `container.innerHTML = orders.map(order => { return \`...\` }).join('')` (around lines 119-151)
  - Button with onclick: `<button onclick="filterOrders('pending')">` (around line 37)

**Alpine.js Side:**
- **File:** `public/admin/pos.php` (current converted version)
- **Lines to screenshot:**
  - Filter buttons with `:class` binding: `:class="currentFilter === 'all' ? 'bg-red-600 text-white' : 'bg-gray-200'"` (around lines 40-41)
  - Orders grid with `x-for`: `<template x-for="order in orders" :key="order.id">` (around lines 82-95)
  - Filter method: `setFilter(status) { this.currentFilter = status; this.fetchOrders(); }` (inside posApp function)
  - Button with `@click`: `<button @click="setFilter('pending')">` (around line 47)

---

## Row 4: Modals & Complex UI (Reports with Order Details Modal)

### Explanation (2-3 sentences):
**CoreJS/JQuery Version:** The order details modal is shown/hidden by manually toggling the `hidden` class using `classList.add()` and `classList.remove()`. Modal content is built by creating HTML strings and inserting them via `innerHTML`, requiring manual escaping of user data. The print functionality creates a new window and writes HTML strings directly.

**Alpine.js Version:** The order details modal uses Alpine's `x-show` directive bound to a `showModal` boolean state, automatically handling visibility without manual class manipulation. Modal content is rendered declaratively using Alpine templates with `x-if` and `x-for` directives, and data binding with `x-text` automatically escapes content. The print functionality remains similar but is encapsulated within Alpine methods that have direct access to reactive state.

### Code Snippets to Screenshot:

**CoreJS/JQuery Side:**
- **File:** `public/admin/reports.php` (original version before conversion)
- **Lines to screenshot:**
  - Modal visibility toggle: `modal.classList.remove('hidden')` and `modal.classList.add('hidden')` (around lines 172, 180)
  - Manual HTML building: `modalContent.innerHTML = \`<div class="space-y-4">...\`` (around lines 119-170)
  - Modal HTML: `<div id="orderModal" class="... hidden ...">` (around line 82)

**Alpine.js Side:**
- **File:** `public/admin/reports.php` (current converted version)
- **Lines to screenshot:**
  - Modal with `x-show`: `<div x-show="showModal" x-cloak>` (around line 67)
  - Template with `x-if`: `<template x-if="currentOrder">` (around line 73)
  - Data binding: `<span x-text="currentOrder.id"></span>` (around line 78)
  - Modal toggle method: `viewOrderDetails(orderId) { this.currentOrder = order; this.showModal = true; }` (inside reportsApp function)
  - Close method: `closeOrderModal() { this.showModal = false; this.currentOrder = null; }` (inside reportsApp function)

---

## Row 9: GitHub Repository Links

### CoreJS/JQuery Repository:
**Note:** You'll need to create a backup/tag of your original code before Alpine conversion, or reference the original midterm exam version.

**Link:** `https://github.com/YOUR_USERNAME/KIOSK/tree/original-corejs` (or your original repository)

### Alpine.js Repository:
**Link:** `https://github.com/YOUR_USERNAME/KIOSK` (current repository with Alpine.js conversion)

---

## Additional Notes:

1. **For CoreJS snippets:** If you don't have the original files, you can reference the git history or create a branch with the original code before conversion.

2. **Screenshot tips:** 
   - Capture enough context (5-10 lines above and below)
   - Highlight the key differences (global vars vs Alpine state, onclick vs @click, innerHTML vs x-for)
   - Include function signatures and key logic

3. **Explanation tips:**
   - Focus on the paradigm shift: imperative (CoreJS) vs declarative (Alpine.js)
   - Mention automatic reactivity vs manual DOM updates
   - Highlight code reduction and maintainability improvements


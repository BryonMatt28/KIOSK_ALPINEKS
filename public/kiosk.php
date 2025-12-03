<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>McDo Kiosk - Order System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  </head>
  <body class="bg-gradient-to-b from-red-50 to-white font-sans text-gray-800" x-data="kioskApp()" x-init="init()">
    <header class="bg-white shadow-md sticky top-0 z-50 mb-6">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/KIOSK/public/index.php" class="text-3xl font-bold text-mcd-red">Online Kiosk</a>
        <h2 class="text-xl font-semibold text-gray-700">Order System</h2>
      </div>
    </header>

    <div id="confirmationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="showConfirmation" x-cloak>
      <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
        <div class="mb-8">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-green-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Thank you for ordering!</h2>
        <p class="text-gray-600 mb-6">Your order is being made fresh and will be ready shortly.</p>
        <button @click="closeConfirmation()" class="w-full bg-mcd-red text-white px-4 py-3 rounded-full hover:bg-red-700 transition">Return to Home</button>
      </div>
    </div>

    <div id="orderSummaryModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="showOrderSummary" x-cloak>
      <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">Order Summary</h2>
        <div class="mb-6 space-y-3 max-h-[300px] overflow-y-auto">
          <template x-for="item in cartSummary" :key="item.name">
            <div class="flex justify-between items-center mb-2">
              <div>
                <span class="font-semibold" x-text="item.name"></span>
                <span class="text-gray-600 ml-2" x-text="'x'+item.quantity"></span>
              </div>
              <span class="font-bold" x-text="'$'+(item.total).toFixed(2)"></span>
            </div>
          </template>
        </div>
        <div class="border-t border-gray-200 pt-4 mb-4">
          <div class="flex justify-between items-center">
            <span class="text-lg font-semibold">Total Amount:</span>
            <span class="text-2xl font-bold text-mcd-red" x-text="'$'+total.toFixed(2)">$0.00</span>
          </div>
        </div>
        <div class="flex space-x-4">
          <button id="confirmOrderButton" @click="closeOrderSummary()" class="w-full bg-mcd-red text-white px-4 py-3 rounded-full hover:bg-red-700 transition">
            Confirm Order
          </button>
        </div>
      </div>
    </div>

    <div id="quantityModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="showQuantityModal" x-cloak>
      <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold mb-4 text-center" x-text="quantityModalTitle">Select Quantity</h2>
        <div class="flex items-center justify-center space-x-4 mb-6">
          <button @click="decreaseQuantity()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">-</button>
          <span class="text-2xl font-bold" x-text="currentQuantity">1</span>
          <button @click="increaseQuantity()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">+</button>
        </div>
        <div class="flex space-x-4">
          <button @click="cancelQuantitySelection()" class="w-1/2 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">Cancel</button>
          <button @click="confirmQuantity()" class="w-1/2 px-4 py-2 bg-mcd-red text-white rounded-lg hover:bg-red-700 transition">Confirm</button>
        </div>
      </div>
    </div>

    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="showPaymentModal" x-cloak>
      <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Select Payment Method</h2>
        <div class="grid grid-cols-2 gap-4">
          <button @click="selectPaymentType('counter')" class="bg-gray-100 p-4 rounded-lg hover:bg-gray-200 transition flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm3 3h12v12H6V6zm3 3v6h6V9H9z" />
            </svg>
            Pay at Counter
          </button>
          <button @click="selectPaymentType('online')" class="bg-gray-100 p-4 rounded-lg hover:bg-gray-200 transition flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            Online Payment
          </button>
        </div>
        <div class="mt-6 text-center">
          <button @click="closePaymentModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Cancel</button>
        </div>
      </div>
    </div>

    <div id="onlinePaymentModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="showOnlinePaymentModal" x-cloak>
      <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Online Payment Methods</h2>
        <div class="grid grid-cols-1 gap-4">
          <div class="bg-gray-100 p-4 rounded-lg hover:bg-gray-200 transition flex items-center">
            <div class="w-20 h-12 mr-4 flex items-center justify-center">
              <svg xmlns="https://static.vecteezy.com/system/resources/thumbnails/000/357/048/small_2x/3__2821_29.jpg" class="h-12 w-16 text-blue-600" viewBox="0 0 64 40" fill="currentColor"><path d="M60.5 3.5C58.2 1.2 55.2 0 52 0H12C5.4 0 0 5.4 0 12v16c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12V12c0-3.2-1.2-6.2-3.5-8.5zM12 4h40c1.9 0 3.7.7 5.1 2L32 22 6.9 6c1.4-1.3 3.2-2 5.1-2zm-8 24V12c0-.8.1-1.5.4-2.2L20.3 24l-15.9 9.2c-.3-.7-.4-1.4-.4-2.2zm52 4H12c-1.9 0-3.7-.7-5.1-2L32 18l15.1 12c-1.4 1.3-3.2 2-5.1 2zm8-6c0 .8-.1 1.5-.4 2.2L43.7 16l15.9-9.2c.3.7.4 1.4.4 2.2v16z"/></svg>
            </div>
            <div class="flex-grow">
              <h3 class="font-bold">Credit Card</h3>
              <p class="text-sm text-gray-600">Pay with Visa, Mastercard, etc.</p>
            </div>
            <input type="radio" name="onlinePayment" value="creditCard" class="form-radio">
          </div>
          <div class="bg-gray-100 p-4 rounded-lg hover:bg-gray-200 transition flex items-center">
            <div class="w-20 h-12 mr-4 flex items-center justify-center">
              <img src="https://play-lh.googleusercontent.com/fdQjxsIO8BTLaw796rQPZtLEnGEV8OJZJBJvl8dFfZLZcGf613W93z7y9dFAdDhvfqw" class="w-16 h-16 object-cover rounded-lg">
            </div>
            <div class="flex-grow">
              <h3 class="font-bold">Paymaya</h3>
              <p class="text-sm text-gray-600">Pay using Paymaya</p>
            </div>
            <input type="radio" name="onlinePayment" value="paymaya" class="form-radio">
          </div>
          <div class="bg-gray-100 p-4 rounded-lg hover:bg-gray-200 transition flex items-center">
            <div class="w-20 h-12 mr-4 flex items-center justify-center">
              <img src="https://images.seeklogo.com/logo-png/52/1/gcash-logo-png_seeklogo-522261.png" class="w-16 h-16 object-cover rounded-lg">
            </div>
            <div class="flex-grow">
              <h3 class="font-bold">Gcash</h3>
              <p class="text-sm text-gray-600">Pay using Gcash</p>
            </div>
            <input type="radio" name="onlinePayment" value="gcash" class="form-radio">
          </div>
        </div>
        <div class="mt-6 flex space-x-4">
          <button @click="closeOnlinePaymentModal()" class="w-1/2 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Cancel</button>
          <button @click="confirmOnlinePayment()" class="w-1/2 bg-mcd-red text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">Confirm Payment</button>
        </div>
      </div>
    </div>

    <div id="languageSelector" class="fixed bottom-4 right-4 z-50">
      <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" class="bg-mcd-red text-white px-4 py-2 rounded-full hover:bg-red-700 transition flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7 2a1 1 0 011 1v1h3a1 1 0 110 2H9.578a18.87 18.87 0 01-1.724 4.78c.29.354.607.676.948.97a1 1 0 11-1.4 1.44 9.984 9.984 0 01-1.198-1.276 9.984 9.984 0 01-1.198 1.276 1 1 0 01-1.4-1.44c.341-.294.658-.616.948-.97A18.871 18.871 0 014.422 6H3a1 1 0 110-2h3V3a1 1 0 011-1zm6 5a1 1 0 01.707.293l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L14.586 11H10a1 1 0 110-2h4.586l-2.293-2.293A1 1 0 0113 5z" clip-rule="evenodd" /></svg>
          Language
        </button>
        <div x-show="open" @click.away="open = false" class="absolute bottom-full mb-2 right-0 bg-white rounded-lg shadow-lg">
          <button @click="changeLanguage('en')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">English</button>
          <button @click="changeLanguage('es')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Spanish</button>
          <button @click="changeLanguage('fr')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">French</button>
        </div>
      </div>
    </div>

    <div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)] max-w-7xl mx-auto px-6 gap-6">
      <section class="w-full lg:w-1/4 bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Categories</h2>
        <div class="space-y-4">
          <template x-for="cat in categories" :key="cat">
            <div
              class="flex items-center space-x-4 px-4 py-4 rounded-xl cursor-pointer transition duration-300 ease-in-out transform hover:scale-105 hover:shadow-md hover:bg-gray-50 border border-transparent hover:border-gray-100"
              :class="activeCategory === cat ? 'bg-mcd-red text-white' : 'bg-white'"
              @click="setActiveCategory(cat)"
            >
              <span class="font-semibold" x-text="cat"></span>
            </div>
          </template>
        </div>
      </section>

      <section class="w-full lg:w-2/3">
        <div class="bg-white rounded-xl shadow-lg p-6">
          <h2 class="text-2xl font-bold mb-6" x-text="categoryTitle">Menu</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="(item, index) in filteredProducts" :key="item.id">
              <div class="bg-white border border-gray-200 p-4 rounded-lg hover:shadow-md transition cursor-pointer">
                <div class="flex justify-between items-start mb-2">
                  <h3 class="font-bold text-lg" x-text="item.name"></h3>
                  <span class="text-mcd-red font-bold" x-text="'$'+Number(item.price).toFixed(2)"></span>
                </div>
                <template x-if="item.image_url">
                  <img :src="item.image_url" :alt="item.name" class="w-full h-32 object-cover rounded mb-3" />
                </template>
                <button
                  @click="showQuantityModal(index)"
                  class="w-full px-4 py-2 bg-red-100 text-mcd-red rounded hover:bg-red-200 transition text-sm font-semibold"
                >
                  Add to Order
                </button>
              </div>
            </template>
          </div>
        </div>
      </section>

      <section class="w-full lg:w-1/3 sticky top-[100px] h-fit">
        <div class="bg-white rounded-xl shadow-lg p-6">
          <h2 class="text-2xl font-bold mb-4">Order Summary</h2>
          <div class="border-b border-gray-200 mb-4"></div>
          <ul class="space-y-3 max-h-[400px] overflow-y-auto mb-4">
            <template x-for="item in cartSummary" :key="item.name">
              <li class="flex justify-between items-start pb-3">
                <div>
                  <h4 class="font-semibold" x-text="item.name + ' x ' + item.quantity"></h4>
                  <p class="text-sm text-gray-600" x-text="'$'+item.total.toFixed(2)"></p>
                </div>
                <button @click="removeItemFromCart(item.name)" class="text-mcd-red hover:text-red-700">✕</button>
              </li>
            </template>
          </ul>
          <div class="border-t border-gray-200 pt-4">
            <div class="flex justify-between items-center mb-6">
              <span class="text-lg font-semibold">Total Amount:</span>
              <span class="text-2xl font-bold text-mcd-red">$<span x-text="total.toFixed(2)">0.00</span></span>
            </div>
            <div class="flex gap-4">
              <button @click="clearCart()" class="w-1/2 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">Clear Cart</button>
              <button @click="checkout()" class="w-1/2 px-4 py-2 bg-mcd-red text-white rounded-lg hover:bg-red-700 transition">Checkout</button>
            </div>
          </div>
        </div>
      </section>
    </div>

    <script>
      tailwind.config = { theme: { extend: { colors: { 'mcd-red': '#DA291C', 'mcd-yellow': '#FFC72C' } } } };

      function kioskApp() {
        return {
          // state
          products: [],
          cart: [],
          selectedPaymentMethod: null,
          activeCategory: null,
          currentItemIndex: null,
          currentQuantity: 1,
          quantityModalTitle: 'Select Quantity',
          showOrderSummary: false,
          showPaymentModal: false,
          showOnlinePaymentModal: false,
          showConfirmation: false,
          categoryTitle: 'Menu',
          translations: {
            en: { categoryTitle: 'Menu', clearCart: 'Clear Cart', checkout: 'Checkout' },
            es: { categoryTitle: 'Menú', clearCart: 'Limpiar Carrito', checkout: 'Pagar' },
            fr: { categoryTitle: 'Menu', clearCart: 'Vider le Panier', checkout: 'Payer' }
          },
          currentLang: 'en',

          // derived
          get categories() {
            const set = new Set(this.products.map(p => p.category || 'Uncategorized'));
            return Array.from(set);
          },
          get filteredProducts() {
            if (!this.activeCategory) return this.products;
            return this.products.filter(
              item => (item.category || 'Uncategorized') === this.activeCategory
            );
          },
          get cartSummary() {
            const map = {};
            this.cart.forEach(item => {
              if (!map[item.name]) {
                map[item.name] = { ...item, quantity: 0, total: 0 };
              }
              map[item.name].quantity += 1;
              map[item.name].total += item.price;
            });
            return Object.values(map);
          },
          get total() {
            return this.cartSummary.reduce((sum, item) => sum + item.total, 0);
          },

          // lifecycle
          async init() {
            await this.fetchProducts();
          },

          // methods
          async fetchProducts() {
            const res = await fetch('/KIOSK/public/api/products.php');
            this.products = await res.json();
            const firstCategory = this.categories[0] || 'Uncategorized';
            this.setActiveCategory(firstCategory);
          },

          setActiveCategory(cat) {
            this.activeCategory = cat;
            this.categoryTitle = cat;
          },

          showQuantityModal(index) {
            const filtered = this.filteredProducts;
            const item = filtered[index];
            if (!item) return;
            this.currentItemIndex = this.products.findIndex(p => p.id === item.id);
            this.currentQuantity = 1;
            this.quantityModalTitle = `How many ${item.name}?`;
            this.showQuantityModal = true;
          },
          increaseQuantity() {
            this.currentQuantity++;
          },
          decreaseQuantity() {
            if (this.currentQuantity > 1) this.currentQuantity--;
          },
          cancelQuantitySelection() {
            this.showQuantityModal = false;
            this.currentItemIndex = null;
            this.currentQuantity = 1;
          },
          confirmQuantity() {
            if (this.currentItemIndex !== null) {
              const item = this.products[this.currentItemIndex];
              if (!item) return;
              for (let i = 0; i < this.currentQuantity; i++) {
                this.cart.push({ name: item.name, price: Number(item.price) });
              }
              this.showQuantityModal = false;
              this.currentItemIndex = null;
              this.currentQuantity = 1;
            }
          },

          removeItemFromCart(itemName) {
            this.cart = this.cart.filter(item => item.name !== itemName);
          },
          clearCart() {
            this.cart = [];
          },

          checkout() {
            if (this.cart.length === 0) {
              alert('Please add items to your cart before checking out.');
              return;
            }
            this.showOrderSummaryModal();
          },

          showOrderSummaryModal() {
            this.showOrderSummary = true;
          },
          closeOrderSummary() {
            this.showOrderSummary = false;
            this.showPaymentModal = true;
          },

          selectPaymentType(type) {
            if (type === 'counter') {
              this.selectedPaymentMethod = 'Pay at Counter';
              this.closePaymentModal();
              this.submitOrder();
            } else if (type === 'online') {
              this.closePaymentModal();
              this.openOnlinePaymentModal();
            }
          },
          closePaymentModal() {
            this.showPaymentModal = false;
          },
          openOnlinePaymentModal() {
            this.showOnlinePaymentModal = true;
          },
          closeOnlinePaymentModal() {
            this.showOnlinePaymentModal = false;
          },

          async submitOrder() {
            try {
              const items = this.cart.map(i => ({
                name: i.name,
                price: i.price,
                quantity: 1
              }));
              await fetch('/KIOSK/public/api/order_create.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                  items,
                  payment_method: this.selectedPaymentMethod || null
                })
              });
            } catch (e) {
              console.error('Order submission error:', e);
            }
            this.showConfirmationModal();
            this.cart = [];
            this.selectedPaymentMethod = null;
          },

          showConfirmationModal() {
            this.showOrderSummary = false;
            this.showPaymentModal = false;
            this.showOnlinePaymentModal = false;
            this.showConfirmation = true;
          },

          confirmOnlinePayment() {
            const selectedMethod = document.querySelector('input[name="onlinePayment"]:checked');
            if (selectedMethod) {
              const methodValue = selectedMethod.value;
              const methodNames = {
                creditCard: 'Credit Card',
                paymaya: 'Paymaya',
                gcash: 'Gcash'
              };
              this.selectedPaymentMethod = methodNames[methodValue] || methodValue;
              this.closeOnlinePaymentModal();
              this.submitOrder();
            } else {
              alert('Please select a payment method');
            }
          },

          closeConfirmation() {
            window.location.href = '/KIOSK/public/index.php';
          },

          changeLanguage(lang) {
            const t = this.translations[lang] || this.translations.en;
            this.currentLang = lang;
            this.categoryTitle = t.categoryTitle;
            // Buttons use static text, so update via DOM to preserve design
            const clearBtn = document.querySelector('button[@click="clearCart()"]') || document.querySelector('button[onclick="clearCart()"]');
            const checkoutBtn = document.querySelector('button[@click="checkout()"]') || document.querySelector('button[onclick="checkout()"]');
            if (clearBtn) clearBtn.textContent = t.clearCart;
            if (checkoutBtn) checkoutBtn.textContent = t.checkout;
          }
        };
      }
    </script>
  </body>
</html>

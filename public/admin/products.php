<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$user = $_SESSION['user'] ?? null;
if (!$user) { header('Location: /KIOSK/public/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Products</title>
	<link rel="stylesheet" href="/KIOSK/public/assets/style.css">
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gradient-to-b from-red-50 to-white" x-data="productsApp()" x-init="init()">
	<!-- Navbar (persistent pattern) -->
	<div class="bg-white shadow">
		<div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
			<div class="font-bold">Admin</div>
			<div class="flex gap-2">
				<a href="/KIOSK/public/index.php" class="px-3 py-1 bg-red-600 text-white rounded text-sm">Home</a>
				<a href="/KIOSK/public/admin/dashboard.php" class="px-3 py-1 border rounded text-sm">Dashboard</a>
				<a href="/KIOSK/public/admin/login.php" @click.prevent="logout()" class="px-3 py-1 border rounded text-sm">Logout</a>
			</div>
		</div>
	</div>

	<div class="max-w-5xl mx-auto mt-10 bg-white rounded-xl shadow p-6">
		<div class="flex justify-between items-center mb-4">
			<h1 class="text-xl font-bold">Products</h1>
			<div class="text-sm text-gray-600">Logged in as: <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</div>
		</div>
		<div class="grid md:grid-cols-4 gap-3 mb-6">
			<input id="pname" class="border rounded px-3 py-2" placeholder="Name" x-model="form.name" />
			<input
				id="pprice"
				type="text"
				class="border rounded px-3 py-2"
				placeholder="Price"
				inputmode="decimal"
				x-model="form.price"
				@input="onPriceInput($event)"
			/>
			<input id="pcategory" class="border rounded px-3 py-2" placeholder="Category" x-model="form.category" />
			<input id="pimg" type="url" class="border rounded px-3 py-2" placeholder="Image URL (optional)" x-model="form.image_url" />
		</div>
		<div class="flex gap-2 mb-6">
			<button
				id="addBtn"
				class="bg-red-600 text-white rounded px-4 py-2"
				x-show="!isEditing"
				@click="addProduct()"
			>
				Add Product
			</button>
			<button
				id="updateBtn"
				class="bg-blue-600 text-white rounded px-4 py-2"
				x-show="isEditing"
				@click="updateProduct()"
			>
				Update Product
			</button>
			<button
				id="cancelBtn"
				class="bg-gray-200 text-gray-700 rounded px-4 py-2"
				x-show="isEditing"
				@click="cancelEdit()"
			>
				Cancel
			</button>
		</div>
		<input type="hidden" id="editProductId" :value="editingProductId ?? ''" />
		<hr class="my-6">
		<table class="w-full text-left">
			<thead><tr><th class="py-2">Name</th><th>Category</th><th>Price</th><th>Added By</th><th>Date</th><th>Actions</th></tr></thead>
			<tbody id="rows">
				<template x-for="(p, index) in products" :key="p.id">
					<tr class="border-t" :data-product-id="p.id">
						<td class="py-2" x-text="p.name"></td>
						<td x-text="p.category || ''"></td>
						<td x-text="'₱'+Number(p.price).toFixed(2)"></td>
						<td x-text="p.added_by || ''"></td>
						<td x-text="p.date_added"></td>
						<td>
							<button
								class="text-blue-600 hover:text-blue-800 text-sm underline mr-2"
								@click="startEdit(p, index)"
							>
								Edit
							</button>
							<button
								class="text-red-600 hover:text-red-800 text-sm underline"
								@click="deleteProduct(p.id)"
							>
								Delete
							</button>
						</td>
					</tr>
				</template>
			</tbody>
		</table>
	</div>
	<script>
		function productsApp() {
			return {
				products: [],
				form: {
					name: '',
					price: '',
					category: '',
					image_url: ''
				},
				editingProductId: null,

				get isEditing() {
					return this.editingProductId !== null;
				},

				async init() {
					await this.loadProducts();
				},

				async loadProducts() {
					const res = await fetch('/KIOSK/public/api/products.php');
					this.products = await res.json();
				},

				onPriceInput(e) {
					let value = e.target.value;
					value = value.replace(/[^0-9.]/g, '');
					const parts = value.split('.');
					if (parts.length > 2) {
						value = parts[0] + '.' + parts.slice(1).join('');
					}
					this.form.price = value;
				},

				startEdit(product, index) {
					this.editingProductId = product.id;
					this.form.name = product.name || '';
					this.form.price = product.price != null ? String(product.price) : '';
					this.form.category = product.category || '';
					this.form.image_url = product.image_url || '';

					this.$nextTick(() => {
						const nameInput = document.getElementById('pname');
						if (nameInput) {
							nameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
							nameInput.focus();
						}
					});
				},

				cancelEdit() {
					this.editingProductId = null;
					this.form.name = '';
					this.form.price = '';
					this.form.category = '';
					this.form.image_url = '';
				},

				async addProduct() {
					const name = this.form.name.trim();
					const priceValue = this.form.price.trim();
					const price = parseFloat(priceValue);
					const image_url = this.form.image_url.trim();
					const category = (this.form.category.trim() || 'Uncategorized');

					if (!name) {
						alert('Product name is required');
						return;
					}
					if (!priceValue || isNaN(price) || price <= 0) {
						alert('Please enter a valid price (must be a number greater than 0)');
						return;
					}

					const res = await fetch('/KIOSK/public/api/products.php', {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({ name, price, image_url, category })
					});
					if (!res.ok) {
						const e = await res.json().catch(() => ({}));
						alert(e.error || 'Failed');
						return;
					}
					this.cancelEdit();
					await this.loadProducts();
				},

				async updateProduct() {
					const id = this.editingProductId;
					if (!id) {
						alert('No product selected for editing');
						return;
					}
					const name = this.form.name.trim();
					const priceValue = this.form.price.trim();
					const price = parseFloat(priceValue);
					const image_url = this.form.image_url.trim();
					const category = (this.form.category.trim() || 'Uncategorized');

					if (!name) {
						alert('Product name is required');
						return;
					}
					if (!priceValue || isNaN(price) || price <= 0) {
						alert('Please enter a valid price (must be a number greater than 0)');
						return;
					}

					const res = await fetch(`/KIOSK/public/api/products.php?id=${id}`, {
						method: 'PATCH',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({ name, price, image_url, category })
					});
					if (!res.ok) {
						const e = await res.json().catch(() => ({}));
						alert(e.error || 'Failed');
						return;
					}
					this.cancelEdit();
					await this.loadProducts();
				},

				async deleteProduct(id) {
					if (!confirm('Are you sure you want to delete this product?')) return;
					const res = await fetch(`/KIOSK/public/api/products.php?id=${id}`, { method: 'DELETE' });
					if (!res.ok) {
						const e = await res.json().catch(() => ({}));
						alert(e.error || 'Failed');
						return;
					}
					await this.loadProducts();
				},

				async logout() {
					await fetch('/KIOSK/public/api/logout.php');
					window.location.href = '/KIOSK/public/admin/login.php';
				}
			};
		}
	</script>
</body>
</html>

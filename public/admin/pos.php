<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$user = $_SESSION['user'] ?? null;
if (!$user) { header('Location: /KIOSK/public/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
	<title>POS - Point of Sale</title>
	<link rel="stylesheet" href="/KIOSK/public/assets/style.css">
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gradient-to-b from-red-50 to-white" x-data="posApp()" x-init="init()">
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

	<div class="max-w-6xl mx-auto mt-10">
		<div class="flex justify-between items-center mb-6">
			<h1 class="text-2xl font-bold">Point of Sale (POS)</h1>
			<div class="text-sm text-gray-600">Logged in as: <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</div>
		</div>

		<!-- Filter tabs -->
		<div class="bg-white rounded-xl shadow p-4 mb-6">
			<div class="flex gap-2">
				<button
					id="filterAll"
					@click="setFilter('all')"
					class="px-4 py-2 rounded text-sm font-semibold"
					:class="currentFilter === 'all' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
				>
					All Orders
				</button>
				<button
					id="filterPending"
					@click="setFilter('pending')"
					class="px-4 py-2 rounded text-sm"
					:class="currentFilter === 'pending' ? 'bg-red-600 text-white font-semibold' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
				>
					Pending
				</button>
				<button
					id="filterReceived"
					@click="setFilter('received')"
					class="px-4 py-2 rounded text-sm"
					:class="currentFilter === 'received' ? 'bg-red-600 text-white font-semibold' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
				>
					Received
				</button>
				<button
					id="filterCompleted"
					@click="setFilter('completed')"
					class="px-4 py-2 rounded text-sm"
					:class="currentFilter === 'completed' ? 'bg-red-600 text-white font-semibold' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
				>
					Completed
				</button>
				<button
					@click="refreshOrders()"
					class="px-4 py-2 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300"
				>
					🔄 Refresh
				</button>
			</div>
		</div>

		<!-- Orders grid -->
		<div
			id="ordersContainer"
			class="grid md:grid-cols-2 lg:grid-cols-3 gap-4"
			x-show="orders.length > 0"
		>
			<template x-for="order in orders" :key="order.id">
				<div
					class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition cursor-pointer"
					@click="showOrderDetails(order.id)"
				>
					<div class="flex justify-between items-start mb-3">
						<div>
							<h3 class="font-bold text-lg" x-text="'Order #'+order.id"></h3>
							<p class="text-sm text-gray-600" x-text="formatTime(order.date_added)"></p>
						</div>
						<span
							class="px-2 py-1 rounded text-xs font-semibold border"
							:class="statusBadgeClass(order.status || 'pending')"
							x-text="formatStatus(order.status || 'pending')"
						></span>
					</div>
					<div class="border-t pt-3 mt-3">
						<div class="flex justify-between items-center mb-2">
							<span class="text-gray-600">Total:</span>
							<span class="font-bold text-lg text-red-600" x-text="'₱'+Number(order.total_amount).toFixed(2)"></span>
						</div>
						<div class="flex justify-between items-center">
							<span class="text-sm text-gray-600">Payment:</span>
							<span class="text-sm font-semibold" x-text="order.payment_method || 'Not specified'"></span>
						</div>
					</div>
				</div>
			</template>
		</div>

		<!-- Empty state -->
		<div
			id="emptyState"
			class="bg-white rounded-xl shadow p-8 text-center"
			x-show="orders.length === 0"
		>
			<div class="text-4xl mb-4">📦</div>
			<p class="text-gray-600">No orders found</p>
		</div>

		<!-- Order detail modal -->
		<div
			id="orderModal"
			class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
			x-show="showModal"
			x-cloak
		>
			<div class="bg-white rounded-xl shadow-lg p-6 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
				<div class="flex justify-between items-center mb-4">
					<h2 class="text-xl font-bold" x-text="modalOrder ? 'Order #'+modalOrder.id : 'Order #'">Order #</h2>
					<button @click="closeOrderModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
				</div>
				<div id="modalOrderContent">
					<template x-if="modalOrder">
						<div class="space-y-4">
							<div class="flex justify-between items-center">
								<span class="text-gray-600">Status:</span>
								<span
									class="px-2 py-1 rounded text-sm font-semibold"
									:class="statusPillClass(modalOrder.status || 'pending')"
									x-text="formatStatus(modalOrder.status || 'pending')"
								></span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-gray-600">Date:</span>
								<span class="font-semibold" x-text="formatDateTime(modalOrder.date_added)"></span>
							</div>
							<div class="flex justify-between items-center">
								<span class="text-gray-600">Payment Method:</span>
								<span class="font-semibold" x-text="modalOrder.payment_method || 'Not specified'"></span>
							</div>
							<hr>
							<div class="space-y-2">
								<h3 class="font-bold">Items:</h3>
								<template x-if="modalOrder.items && modalOrder.items.length">
									<div>
										<template x-for="item in modalOrder.items" :key="item.id || item.product_name">
											<div class="flex justify-between items-center p-2 bg-gray-50 rounded">
												<div>
													<span class="font-semibold" x-text="item.product_name"></span>
													<span class="text-sm text-gray-600 ml-2" x-text="'x'+item.quantity"></span>
												</div>
												<span class="font-semibold" x-text="'₱'+Number(item.line_total).toFixed(2)"></span>
											</div>
										</template>
									</div>
								</template>
								<p class="text-gray-600" x-show="!modalOrder.items || !modalOrder.items.length">No items found</p>
							</div>
							<hr>
							<div class="flex justify-between items-center font-bold text-lg">
								<span>Total:</span>
								<span class="text-red-600" x-text="'₱'+Number(modalOrder.total_amount).toFixed(2)"></span>
							</div>
						</div>
					</template>
				</div>
				<div id="modalOrderActions" class="mt-4 flex gap-2">
					<template x-if="modalOrder">
						<div class="flex gap-2 w-full">
							<template x-if="modalOrder.status === 'pending' || !modalOrder.status">
								<>
									<button
										class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
										@click="updateOrderStatus(modalOrder.id, 'received')"
									>
										Mark as Received
									</button>
									<button
										class="flex-1 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
										@click="updateOrderStatus(modalOrder.id, 'completed')"
									>
										Mark as Completed
									</button>
								</>
							</template>
							<template x-if="modalOrder.status === 'received'">
								<>
									<button
										class="flex-1 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
										@click="updateOrderStatus(modalOrder.id, 'completed')"
									>
										Mark as Completed
									</button>
									<button
										class="flex-1 px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700"
										@click="updateOrderStatus(modalOrder.id, 'pending')"
									>
										Reopen
									</button>
								</>
							</template>
							<template x-if="modalOrder.status === 'completed'">
								<button
									class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
									@click="updateOrderStatus(modalOrder.id, 'received')"
								>
									Reopen as Received
								</button>
							</template>
						</div>
					</template>
					<button
						class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300"
						@click="closeOrderModal()"
					>
						Close
					</button>
				</div>
			</div>
		</div>
	</div>

	<script>
		function posApp() {
			return {
				orders: [],
				currentFilter: 'all',
				refreshInterval: null,
				showModal: false,
				modalOrder: null,

				async init() {
					await this.fetchOrders();
					this.startAutoRefresh();
					document.addEventListener('visibilitychange', () => {
						if (document.hidden) {
							this.stopAutoRefresh();
						} else {
							this.startAutoRefresh();
							this.refreshOrders();
						}
					});
				},

				async fetchOrders(status = null) {
					try {
						const url =
							status && status !== 'all'
								? `/KIOSK/public/api/orders.php?status=${status}`
								: '/KIOSK/public/api/orders.php';
						const res = await fetch(url);
						if (!res.ok) {
							const data = await res.json().catch(() => ({}));
							throw new Error(data.error || 'Failed to fetch orders');
						}
						this.orders = await res.json();
					} catch (e) {
						console.error('Error fetching orders:', e);
						alert('Failed to load orders: ' + e.message);
					}
				},

				setFilter(status) {
					this.currentFilter = status;
					this.fetchOrders(status === 'all' ? null : status);
				},

				formatStatus(status) {
					return status.charAt(0).toUpperCase() + status.slice(1);
				},
				statusBadgeClass(status) {
					const map = {
						pending: 'bg-yellow-100 text-yellow-800 border-yellow-300',
						received: 'bg-blue-100 text-blue-800 border-blue-300',
						completed: 'bg-green-100 text-green-800 border-green-300'
					};
					return map[status] || map.pending;
				},
				statusPillClass(status) {
					const map = {
						pending: 'bg-yellow-100 text-yellow-800',
						received: 'bg-blue-100 text-blue-800',
						completed: 'bg-green-100 text-green-800'
					};
					return map[status] || map.pending;
				},
				formatTime(dateStr) {
					const date = new Date(dateStr);
					return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
				},
				formatDateTime(dateStr) {
					const date = new Date(dateStr);
					return date.toLocaleString('en-US');
				},

				async showOrderDetails(orderId) {
					try {
						const res = await fetch(`/KIOSK/public/api/orders.php?id=${orderId}`);
						if (!res.ok) {
							const data = await res.json().catch(() => ({}));
							throw new Error(data.error || 'Failed to fetch order details');
						}
						this.modalOrder = await res.json();
						this.showModal = true;
					} catch (e) {
						console.error('Error fetching order details:', e);
						alert('Failed to load order details: ' + e.message);
					}
				},

				closeOrderModal() {
					this.showModal = false;
					this.modalOrder = null;
				},

				async updateOrderStatus(orderId, status) {
					try {
						const res = await fetch(`/KIOSK/public/api/orders.php?id=${orderId}`, {
							method: 'PATCH',
							headers: { 'Content-Type': 'application/json' },
							body: JSON.stringify({ status })
						});

						if (!res.ok) {
							const data = await res.json().catch(() => ({}));
							throw new Error(data.error || 'Failed to update order status');
						}

						this.closeOrderModal();
						await this.fetchOrders(this.currentFilter === 'all' ? null : this.currentFilter);
					} catch (e) {
						console.error('Error updating order status:', e);
						alert('Failed to update order status: ' + e.message);
					}
				},

				refreshOrders() {
					this.fetchOrders(this.currentFilter === 'all' ? null : this.currentFilter);
				},

				startAutoRefresh() {
					if (this.refreshInterval) clearInterval(this.refreshInterval);
					this.refreshInterval = setInterval(() => {
						this.fetchOrders(this.currentFilter === 'all' ? null : this.currentFilter);
					}, 10000);
				},

				stopAutoRefresh() {
					if (this.refreshInterval) {
						clearInterval(this.refreshInterval);
						this.refreshInterval = null;
					}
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


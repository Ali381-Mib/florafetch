<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-4"><i class="bi bi-person-circle"></i> My Profile</h4>

            <div class="filter-card p-3 mb-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                     style="width:64px;height:64px;background:#2E7D32;font-size:1.5rem;flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">{{ $user->name }}</h5>
                    <p class="text-muted small mb-0"><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                    <p class="text-muted small mb-0"><i class="bi bi-calendar3"></i> Customer since {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="filter-card p-3 mb-3">
                <h6><i class="bi bi-box-seam"></i> Order Overview</h6>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#f0f4f0;">
                            <div class="fs-4 fw-bold">{{ $orderCount }}</div>
                            <div class="small text-muted">Total Orders</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#f0f4f0;">
                            <div class="fs-4 fw-bold">{{ $activeOrders }}</div>
                            <div class="small text-muted">In Progress</div>
                        </div>
                    </div>
                </div>

                @forelse($recentOrders as $order)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <strong>Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong>
                            <p class="text-muted small mb-0">{{ $order->created_at->format('d M Y') }} &middot; Rs. {{ number_format($order->total) }}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success mb-1">{{ \App\Models\Order::STATUSES[$order->status] }}</span>
                            <br>
                            <a href="{{ route('orders.show', $order) }}" class="small">Track Order</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">You haven't placed any orders yet.</p>
                @endforelse

                @if($orderCount > 0)
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-green btn-sm mt-3">View All Orders</a>
                @endif
            </div>

            <div class="filter-card p-3 mb-3">
                <h6>Profile Information</h6>
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success small">Saved.</div>
                @endif
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control mb-3" required>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control mb-3" required>
                    @error('name')<p class="text-danger small">{{ $message }}</p>@enderror
                    @error('email')<p class="text-danger small">{{ $message }}</p>@enderror
                    <button class="btn btn-green">Save</button>
                </form>
            </div>

            <div class="filter-card p-3 mb-3">
                <h6>Update Password</h6>
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success small">Password updated.</div>
                @endif
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf @method('PUT')
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control mb-3">
                    @error('current_password', 'updatePassword')<p class="text-danger small">{{ $message }}</p>@enderror
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control mb-3">
                    @error('password', 'updatePassword')<p class="text-danger small">{{ $message }}</p>@enderror
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control mb-3">
                    <button class="btn btn-green">Update Password</button>
                </form>
            </div>

            <div class="filter-card p-3 border-danger">
                <h6 class="text-danger">Delete Account</h6>
                <p class="small text-muted">This will permanently delete your account and all its data.</p>
                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <label class="form-label small">Enter your password to confirm</label>
                    <input type="password" name="password" class="form-control mb-3" style="max-width:300px">
                    <button class="btn btn-outline-danger">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

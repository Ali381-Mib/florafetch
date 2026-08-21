<x-guest-layout>
    <h5 class="text-center fw-bold mb-3">Welcome Back</h5>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required autofocus>

        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn btn-green w-100 py-2 mb-3">Log in</button>

        <div class="d-flex justify-content-between small">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot password?</a>
            @endif
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
</x-guest-layout>

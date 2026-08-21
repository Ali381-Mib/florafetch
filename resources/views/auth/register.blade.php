<x-guest-layout>
    <h5 class="text-center fw-bold mb-3">Create Your Account</h5>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label class="form-label">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control mb-3" required autofocus>

        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required>

        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control mb-3" required>

        <button type="submit" class="btn btn-green w-100 py-2 mb-3">Register</button>

        <div class="text-center small">
            Already have an account? <a href="{{ route('login') }}">Log in</a>
        </div>
    </form>
</x-guest-layout>

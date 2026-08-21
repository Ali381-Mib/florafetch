@extends('layouts.app')
@section('title', 'Manage Reviews')
@section('content')
<h4>Manage Reviews</h4>
@foreach($reviews as $review)
    <div class="card p-3 mb-2">
        <strong>{{ $review->user->name }}</strong> on <em>{{ $review->plant->name }}</em> — ⭐ {{ $review->rating }}
        <p>{{ $review->comment }}</p>
        @if($review->admin_reply)
            <div class="bg-light p-2 rounded">Reply: {{ $review->admin_reply }}</div>
        @else
            <form method="POST" action="{{ route('admin.reviews.reply', $review) }}" class="d-flex gap-1">
                @csrf @method('PATCH')
                <input type="text" name="admin_reply" class="form-control form-control-sm" placeholder="Write a reply...">
                <button class="btn btn-sm btn-green">Reply</button>
            </form>
        @endif
        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="mt-1">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Remove</button>
        </form>
    </div>
@endforeach
{{ $reviews->links() }}
@endsection

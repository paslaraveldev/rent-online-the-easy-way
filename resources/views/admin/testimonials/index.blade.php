@extends('layouts.admin')

@section('title', 'Manage Testimonials')

@section('content')
<div class="container" style="padding: 20px;">
    <h1 style="text-align: center; color: #2c3e50;">Manage Testimonials</h1>
    
    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #2c3e50; color: white;">
                <th style="padding: 10px;">User</th>
                <th style="padding: 10px;">Content</th>
                <th style="padding: 10px;">Status</th>
                <th style="padding: 10px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($testimonials as $testimonial)
                <tr style="border-bottom: 1px solid #dfe6e9;">
                    <td style="padding: 10px;">{{ $testimonial->user->first_name }} {{ $testimonial->user->last_name }}</td>
                    <td style="padding: 10px;">{{ Str::limit($testimonial->content, 50) }}</td>
                    <td style="padding: 10px;">{{ $testimonial->is_approved ? 'Approved' : 'Pending' }}</td>
                    <td style="padding: 10px;">
                        @if (!$testimonial->is_approved)
                            <form action="{{ route('admin.testimonials.approve', $testimonial->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" style="background: #27ae60; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">Approve</button>
                            </form>
                        @else
                            <form action="{{ route('admin.testimonials.disapprove', $testimonial->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" style="background: #e67e22; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">Disapprove</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #ff4444; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
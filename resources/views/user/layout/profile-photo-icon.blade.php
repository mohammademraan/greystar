{{--
    Logged-in user's profile photo, falling back to the generic user icon.
    Usage: @include('user.layout.profile-photo-icon', ['size' => 22, 'stroke' => 2.1])
--}}
@php
    $gsPhotoUser = Auth::user();
    $gsPhotoPath = $gsPhotoUser->profile_photo_path ?? null;
@endphp
@if ($gsPhotoPath)
    <img src="{{ asset('storage/' . $gsPhotoPath) }}" alt="{{ $gsPhotoUser->name ?? 'User' }}'s profile photo" class="gs-profile-photo-icon">
@else
    <svg viewBox="0 0 24 24" width="{{ $size ?? 22 }}" height="{{ $size ?? 22 }}" fill="none" stroke="currentColor" stroke-width="{{ $stroke ?? 2 }}" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
        <circle cx="12" cy="7" r="4"></circle>
    </svg>
@endif

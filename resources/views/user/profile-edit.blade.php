@extends('user.layout.app-master')
@section('title', 'Edit Profile - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<div style="min-height: 100vh; background: #F8FAFC; padding: 24px 16px 110px; font-family: var(--font-body, 'Inter', sans-serif);">
    <div style="max-width: 520px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 22px;">
            <a href="{{ route('profile') }}" aria-label="Back to profile" style="width: 42px; height: 42px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: #0A2245; box-shadow: 0 2px 8px rgba(10, 34, 69, 0.06); text-decoration: none;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>
            <div>
                <h1 style="font-size: 21px; font-weight: 800; color: #0A2245; margin: 0;">Edit Profile</h1>
                <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Update your basic information and profile photo</p>
            </div>
        </div>

        @if (session('profile_status'))
            <div role="status" style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #047857; border-radius: 12px; padding: 12px 14px; margin-bottom: 16px;">
                {{ session('profile_status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" style="background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; border-radius: 12px; padding: 12px 14px; margin-bottom: 16px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; padding: 22px; box-shadow: 0 8px 24px rgba(10, 34, 69, 0.06);">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 22px;">
                <div style="width: 88px; height: 88px; flex: 0 0 88px; border-radius: 50%; padding: 4px; background: #FFFFFF; box-shadow: 0 4px 14px rgba(10, 34, 69, 0.14);">
                    @if ($user->profile_photo_path)
                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}'s profile photo" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; border-radius: 50%; background: #EFF6FF; display: flex; align-items: center; justify-content: center; color: #0077D4;">
                            <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                    @endif
                </div>
                <div>
                    <h2 style="font-size: 16px; font-weight: 800; color: #0A2245; margin: 0;">{{ $user->name ?: ($user->username ?? 'Your profile') }}</h2>
                    <p style="font-size: 12px; color: #64748B; margin: 5px 0 0;">JPG or PNG, up to 1 MB</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 16px;">
                    <label for="profile-name" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">Full name</label>
                    <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" style="display: block; width: 100%; padding: 11px 12px; border: 1px solid #CBD5E1; border-radius: 10px; background: #FFFFFF; color: #0F172A;">
                    @error('name')
                        <div style="color: #B91C1C; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="profile-username" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">Username</label>
                    <input id="profile-username" type="text" name="username" value="{{ old('username', $user->username) }}" required maxlength="255" pattern="[A-Za-z0-9._]+" autocomplete="username" style="display: block; width: 100%; padding: 11px 12px; border: 1px solid #CBD5E1; border-radius: 10px; background: #FFFFFF; color: #0F172A;">
                    @error('username')
                        <div style="color: #B91C1C; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                    <small style="display: block; color: #64748B; font-size: 11px; margin-top: 5px;">Use letters, numbers, dots, and underscores.</small>
                </div>

                <div style="margin-bottom: 18px;">
                    <label for="profile-phone" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">Phone number</label>
                    <input id="profile-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required maxlength="255" autocomplete="tel" style="display: block; width: 100%; padding: 11px 12px; border: 1px solid #CBD5E1; border-radius: 10px; background: #FFFFFF; color: #0F172A;">
                    @error('phone')
                        <div style="color: #B91C1C; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 18px;">
                    <label for="profile-photo-input" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">Change profile photo</label>
                    <input id="profile-photo-input" type="file" name="photo" accept=".jpg,.jpeg,.png" style="display: block; width: 100%; padding: 10px; border: 1px solid #CBD5E1; border-radius: 10px; background: #FFFFFF; color: #475569;">
                    @error('photo')
                        <div style="color: #B91C1C; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                    <small style="display: block; color: #64748B; font-size: 11px; margin-top: 5px;">Leave this blank to keep your current photo.</small>
                </div>

                <button type="submit" style="width: 100%; border: 0; border-radius: 12px; padding: 12px 18px; background: #0077D4; color: #FFFFFF; font-size: 14px; font-weight: 700; cursor: pointer;">
                    Save changes
                </button>
            </form>
        </section>
    </div>
</div>
@endsection

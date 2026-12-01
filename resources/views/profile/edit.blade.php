
@extends('layouts.app')

@section('page_title', 'My Profile & Avatar')

@section('content')

<style>
    .profile-card {
        background: #fff;
        border: 1px solid #e1e7eb;
        border-radius: 12px;
        padding: 28px;
    }

    .profile-heading {
        font-size: 17px;
        font-weight: 700;
        color: #172b3a;
        margin-bottom: 5px;
    }

    .profile-subheading {
        font-size: 13px;
        color: #788692;
        margin-bottom: 25px;
    }

    .profile-avatar {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #d7eeeb;
        background: #e8f4f2;
    }

    .avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00796B;
        font-size: 28px;
        font-weight: 700;
    }

    .upload-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #dce5e8;
        border-radius: 7px;
        color: #00796B;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s ease;
    }

    .upload-label:hover {
        background: #edf7f5;
        border-color: #00796B;
    }

    .upload-input {
        display: none;
    }

    .upload-hint {
        display: block;
        margin-top: 7px;
        font-size: 11px;
        color: #89949d;
    }

    .profile-card .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #344554;
        margin-bottom: 8px;
    }

    .profile-card .form-control {
        border: 1px solid #dce3e8;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 14px;
        color: #263746;
        box-shadow: none;
        transition: border-color .2s ease;
    }

    .profile-card .form-control:focus {
        border-color: #008577;
        box-shadow: 0 0 0 3px rgba(0, 121, 107, .08);
    }

    .profile-divider {
        border-top: 1px solid #edf0f2;
        margin: 24px 0;
    }

    .profile-info {
        background: #f7faf9;
        border: 1px solid #e8efed;
        border-radius: 10px;
        padding: 18px;
    }

    .profile-info-title {
        color: #263746;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .profile-info-text {
        font-size: 12px;
        line-height: 1.6;
        color: #788692;
        margin: 0;
    }

    .save-profile-btn {
        background: #00796B;
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s ease;
    }

    .save-profile-btn:hover {
        background: #00675c;
        color: #fff;
    }

    @media (max-width: 576px) {
        .profile-card {
            padding: 20px;
        }
    }
</style>

<div class="row">
    <div class="col-lg-8 col-xl-7">

        <div class="profile-card">

            <div class="mb-4">
                <h5 class="profile-heading">Profile Information</h5>
                <p class="profile-subheading">
                    Manage your personal details and profile picture.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success py-2 small">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('profile.update') }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PATCH')

                <!-- Profile Picture -->
                <div class="d-flex align-items-center gap-3 mb-4">

                    @if(Auth::user()->avatar)
                        <img
                            id="avatarPreview"
                            src="{{ asset('storage/' . Auth::user()->avatar) }}"
                            class="profile-avatar"
                            alt="Profile picture">
                    @else
                        <div
                            id="avatarInitial"
                            class="profile-avatar avatar-placeholder">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <img
                            id="avatarPreview"
                            class="profile-avatar d-none"
                            alt="Profile picture preview">
                    @endif

                    <div>
                        <div class="fw-semibold mb-2"
                             style="font-size:14px; color:#263746;">
                            Profile Photo
                        </div>

                        <label for="avatarUpload" class="upload-label">
                            <i class="bi bi-camera"></i>
                            Change Photo
                        </label>

                        <input
                            type="file"
                            name="avatar"
                            id="avatarUpload"
                            class="upload-input"
                            accept=".jpg,.jpeg,.png">

                        <span class="upload-hint">
                            JPG or PNG. Choose a clear profile photo.
                        </span>

                        @error('avatar')
                            <small class="text-danger d-block mt-1">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="profile-divider"></div>

                <!-- Personal Details -->
                <div class="mb-3">
                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', Auth::user()->name) }}"
                        class="form-control"
                        placeholder="Enter your full name"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', Auth::user()->email) }}"
                        class="form-control"
                        placeholder="Enter your email address"
                        required>
                </div>

                <!-- Account Information -->
                <div class="profile-info mb-4">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-shield-check"
                           style="color:#00796B; font-size:17px;"></i>

                        <div>
                            <div class="profile-info-title">
                                Account Information
                            </div>

                            <p class="profile-info-text">
                                Keep your profile details up to date.
                                Your information helps identify your account
                                within the healthcare management system.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="d-flex justify-content-end">
                    <button type="submit" class="save-profile-btn">
                        <i class="bi bi-check2 me-1"></i>
                        Save Changes
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const upload = document.getElementById('avatarUpload');
        const preview = document.getElementById('avatarPreview');
        const initial = document.getElementById('avatarInitial');

        upload.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                this.value = '';
                alert('Please select a valid image.');
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');

                if (initial) {
                    initial.classList.add('d-none');
                }
            };

            reader.readAsDataURL(file);
        });

    });
</script>

@endsection

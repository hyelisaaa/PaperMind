<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Papermind</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #e8ede9;
            min-height: 100vh;
            padding-top: 60px;
        }

        .profile-wrap {
            max-width: 720px;
            margin: 40px auto;
            padding: 0 24px 64px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 32px;
        }

        /* AVATAR + EDIT PENCIL */
        .profile-avatar-wrap {
            position: relative;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
        }

        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #2a7c6f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-edit-btn {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #e8ede9;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
            transition: background .15s;
        }

        .avatar-edit-btn:hover {
            background: #f2f4f7;
        }

        .avatar-edit-btn i {
            font-size: 12px;
            color: #2a7c6f;
        }

        .avatar-edit-btn input[type="file"] {
            display: none;
        }

        .profile-header-info h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .profile-header-info p {
            font-size: 13px;
            color: #777;
            margin-top: 2px;
        }

        .plan-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #e1f5ee;
            color: #0f6e56;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-top: 6px;
        }

        /* TABS */
        .tabs {
            display: flex;
            gap: 4px;
            margin-bottom: 24px;
            background: #fff;
            border-radius: 12px;
            padding: 6px;
            border: 1px solid #e2e6e2;
        }

        .tab-btn {
            flex: 1;
            padding: 9px 16px;
            border: none;
            background: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #666;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: .2s;
        }

        .tab-btn:hover {
            background: #f2f4f7;
            color: #333;
        }

        .tab-btn.active {
            background: #2a7c6f;
            color: #fff;
        }

        .tab-btn i {
            font-size: 16px;
        }

        /* CARDS */
        .profile-card {
            background: #fff;
            border: 1px solid #e2e6e2;
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 20px;
            display: none;
        }

        .profile-card.active {
            display: block;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .card-desc {
            font-size: 13px;
            color: #777;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        /* FORM OVERRIDE — sesuaikan style Breeze ke papermind */
        .profile-card label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 6px;
        }

        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            width: 100%;
            height: 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 14px;
            font-size: 13px;
            color: #333;
            outline: none;
            transition: border-color .2s;
            background: #fafafa;
        }

        .profile-card input:focus {
            border-color: #2a7c6f;
            background: #fff;
        }

        .profile-card .space-y-6>div {
            margin-bottom: 18px;
        }

        .profile-card .mt-6 {
            margin-top: 18px;
        }

        .profile-card .mt-1 {
            margin-top: 6px;
        }

        /* primary button */
        .profile-card [type="submit"],
        .profile-card .x-primary-button,
        .profile-card button[type="submit"] {
            height: 38px;
            padding: 0 20px;
            border: none;
            border-radius: 20px;
            background: #2a7c6f;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .profile-card button[type="submit"]:hover {
            background: #1f6058;
        }

        /* danger button */
        .profile-card .x-danger-button,
        .danger-btn {
            height: 38px;
            padding: 0 20px;
            border: none;
            border-radius: 20px;
            background: #e24b4a;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .danger-btn:hover {
            background: #c73b3a;
        }

        /* danger zone card */
        .danger-card {
            background: #fff;
            border: 1px solid #ffd2d2;
            border-radius: 14px;
            padding: 28px;
            display: none;
        }

        .danger-card.active {
            display: block;
        }

        .danger-card .card-title {
            color: #c73b3a;
        }

        /* success toast */
        .toast {
            display: inline-block;
            font-size: 12px;
            color: #2a7c6f;
            background: #e1f5ee;
            padding: 4px 12px;
            border-radius: 20px;
            margin-left: 10px;
        }

        /* modal overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .1);
        }

        .modal-box h2 {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .modal-box p {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            height: 38px;
            padding: 0 18px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: #fff;
            font-size: 13px;
            cursor: pointer;
            color: #555;
        }

        .btn-cancel:hover {
            background: #f5f5f5;
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="profile-wrap">

        {{-- HEADER --}}
        <div class="profile-header">

            <form id="avatarForm" method="post" action="{{ route('profile.avatar.update') }}"
                enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="profile-avatar-wrap">
                    <div class="profile-avatar">
                        @if (auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Profile photo">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>

                    <label class="avatar-edit-btn" title="Change profile photo">
                        <i class="ti ti-pencil"></i>
                        <input type="file" name="avatar" accept="image/png, image/jpeg, image/webp"
                            onchange="document.getElementById('avatarForm').submit()">
                    </label>
                </div>
            </form>

            <div class="profile-header-info">
                <h1>{{ auth()->user()->name }}</h1>
                <p>{{ auth()->user()->email }}</p>
                <div class="plan-chip">
                    <i class="ti ti-{{ auth()->user()->role === 'premium' ? 'crown' : 'user' }}"
                        style="font-size:11px;"></i>
                    {{ strtoupper(auth()->user()->role ?? 'free') }} Plan
                </div>
            </div>
        </div>

        @if (session('avatar_success'))
            <div class="toast" style="margin-bottom:20px;">
                {{ session('avatar_success') }}
            </div>
        @endif

        @if ($errors->has('avatar'))
            <p style="color:#e24b4a; font-size:13px; margin-bottom:20px;">
                {{ $errors->first('avatar') }}
            </p>
        @endif

        {{-- TABS --}}
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('info')" id="tab-info">
                <i class="ti ti-user"></i> Profile Info
            </button>
            <button class="tab-btn" onclick="switchTab('password')" id="tab-password">
                <i class="ti ti-crown"></i> Plan & Subscription
            </button>
            <button class="tab-btn" onclick="switchTab('danger')" id="tab-danger">
                <i class="ti ti-trash"></i> Delete Account
            </button>
        </div>

        {{-- TAB: PROFILE INFO --}}
        <div class="profile-card active" id="pane-info">
            <div class="card-title">Profile Information</div>
            <div class="card-desc">Update your profile details and change your password.</div>
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- TAB: PLAN & SUBSCRIPTION --}}
        <div class="profile-card" id="pane-password">
            <div class="card-title">Plan & Subscription</div>
            <div class="card-desc">Your current plan and subscription history.</div>
            @include('profile.partials.subscription-form')
        </div>

        {{-- TAB: DELETE --}}
        <div class="danger-card" id="pane-danger">
            <div class="card-title">Delete Account</div>
            <div class="card-desc">
                Once your account is deleted, all of its resources and data will be permanently deleted.
                Please download any data you wish to retain before proceeding.
            </div>
            <button class="danger-btn" onclick="document.getElementById('deleteModal').classList.add('open')">
                Delete Account
            </button>
        </div>

    </div>

    {{-- DELETE MODAL --}}
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <h2>Are you sure?</h2>
            <p>Once your account is deleted, all of its resources and data will be permanently deleted.
                Please enter your password to confirm.</p>
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" style="margin-top:6px;">
                @if($errors->userDeletion->get('password'))
                    <p style="color:#e24b4a; font-size:12px; margin-top:4px;">
                        {{ $errors->userDeletion->get('password')[0] }}
                    </p>
                @endif
                <div class="modal-actions">
                    <button type="button" class="btn-cancel"
                        onclick="document.getElementById('deleteModal').classList.remove('open')">
                        Cancel
                    </button>
                    <button type="submit" class="danger-btn">Delete Account</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            // sembunyikan semua pane
            ['info', 'password', 'danger'].forEach(t => {
                document.getElementById('pane-' + t).classList.remove('active');
                document.getElementById('tab-' + t).classList.remove('active');
            });
            document.getElementById('pane-' + tab).classList.add('active');
            document.getElementById('tab-' + tab).classList.add('active');
        }

        // Tutup modal kalau klik di luar
        document.getElementById('deleteModal').addEventListener('click', function (e) {
            if (e.target === this) this.classList.remove('open');
        });
    </script>

</body>

</html>
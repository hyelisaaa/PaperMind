<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
    body {
        margin: 0;
    }


    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 9999;
        background: #a8c6cf;
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* kiri */
    .nav-left {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        text-decoration: none;
        font-weight: 500;
    }

    .nav-logo-box {
        width: 30px;
        height: 30px;
        background: white;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nav-logo-box svg rect {
        fill: #2a7c6f;
    }

    /* kanan */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* badge */
    .plan-badge {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    /* user icon */
    .user-trigger {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .user-trigger i {
        color: white;
    }

    /* dropdown */
    .user-menu {
        position: relative;
    }

    .dropdown {
        position: absolute;
        right: 0;
        top: 45px;
        background: white;
        border-radius: 10px;
        padding: 8px;
        width: 160px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        display: none;
        z-index: 10000;
    }

    .dropdown a,
    .dropdown button {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px;
        border-radius: 6px;
        text-decoration: none;
        color: #333;
        font-size: 13px;
        width: 100%;
        background: none;
        border: none;
        cursor: pointer;
    }

    .dropdown a:hover,
    .dropdown button:hover {
        background: #f2f4f7;
    }

    /* tombol premium */
    .premium-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #2a7c6f;
        padding: 6px 12px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: 0.2s;
    }

    .premium-btn i {
        background: #2a7c6f;
        color: #fff;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .premium-btn:hover {
        background: #e6f4f1;
    }
</style>

<div class="navbar">

    <!-- LEFT -->
    <a href="/dashboard" class="nav-left">
        <div class="nav-logo-box">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                <rect x="1" y="1" width="6" height="6" rx="1.5" />
                <rect x="11" y="1" width="6" height="6" rx="1.5" />
                <rect x="1" y="11" width="6" height="6" rx="1.5" />
                <rect x="11" y="11" width="6" height="6" rx="1.5" />
            </svg>
        </div>
        papermind
    </a>

    <!-- RIGHT -->
    <div class="nav-right">

        <!-- PLAN BADGE -->
        <div class="plan-badge">
            @if(auth()->user()?->role === 'premium')
                PREMIUM
            @else
                FREE
            @endif
        </div>

        <!-- USER DROPDOWN -->
        <div class="user-menu">

            <div class="user-trigger" onclick="toggleDropdown()">
                <i class="ti ti-user"></i>
            </div>

            <div class="dropdown" id="dropdownMenu">
                <a href="/profile">
                    <i class="ti ti-user"></i> Profile
                </a>

                <a href="{{ route('premium') }}">
                    <i class="ti ti-crown"></i>
                    Upgrade
                </a>

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit">
                        <i class="ti ti-logout"></i> Logout
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>

<script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // klik luar = close
    window.addEventListener('click', function (e) {
        if (!e.target.closest('.user-menu')) {
            document.getElementById('dropdownMenu').style.display = 'none';
        }
    });
</script>
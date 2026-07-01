<section>
    @php
        $user = auth()->user();
        $isPremium = $user->role === 'premium';
        $joinedAt = optional($user->created_at)->format('d F Y');

        // premium_until is already cast to datetime in the User model
        $premiumUntil = $user->premium_until;
        $isExpired = $isPremium && $premiumUntil && $premiumUntil->isPast();

        $daysLeft = $isPremium && $premiumUntil && !$isExpired
            ? now()->startOfDay()->diffInDays($premiumUntil->copy()->startOfDay())
            : null;
    @endphp

    {{-- PLAN BADGE --}}
    <div style="
        display: flex; align-items: center; gap: 16px;
        background: {{ $isPremium && !$isExpired ? '#e1f5ee' : '#f2f4f7' }};
        border: 1px solid {{ $isPremium && !$isExpired ? '#9fe1cb' : '#e2e6e2' }};
        border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;
    ">
        <div style="
            width: 48px; height: 48px; border-radius: 50%;
            background: {{ $isPremium && !$isExpired ? '#2a7c6f' : '#888' }};
            display: flex; align-items: center; justify-content: center;
        ">
            <i class="ti ti-{{ $isPremium && !$isExpired ? 'crown' : 'user' }}"
                style="font-size: 22px; color: #fff;"></i>
        </div>
        <div>
            <div style="font-size: 16px; font-weight: 700; color: #1a1a1a;">
                @if ($isPremium && !$isExpired)
                    Premium Plan
                @elseif ($isExpired)
                    Premium Expired
                @else
                    Free Plan
                @endif
            </div>
            <div style="font-size: 13px; color: #666; margin-top: 2px;">
                @if ($isPremium && !$isExpired)
                    You have access to all premium features.
                @elseif ($isExpired)
                    Your premium plan has expired. Renew to keep access.
                @else
                    Upgrade to unlock all features.
                @endif
            </div>
        </div>
        @if(!$isPremium || $isExpired)
            <a href="{{ route('premium') }}" style="
                                margin-left: auto; height: 36px; padding: 0 18px;
                                background: #2a7c6f; color: #fff; border-radius: 20px;
                                font-size: 12px; font-weight: 600; text-decoration: none;
                                display: inline-flex; align-items: center; gap: 6px;
                            ">
                <i class="ti ti-crown" style="font-size:14px;"></i>
                {{ $isExpired ? 'Renew' : 'Upgrade' }}
            </a>
        @endif
    </div>

    {{-- COUNTDOWN BANNER --}}
    @if ($isPremium && !$isExpired && $daysLeft !== null)
        <div style="
                        display: flex; align-items: center; justify-content: space-between; gap: 12px;
                        background: {{ $daysLeft <= 3 ? '#fdecea' : '#f8fbfa' }};
                        border: 1px solid {{ $daysLeft <= 3 ? '#f3b9b3' : '#dfe9e5' }};
                        border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
                    ">
            <div style="display:flex; align-items:center; gap:10px;">
                <i class="ti ti-clock-hour-4"
                    style="font-size:18px; color: {{ $daysLeft <= 3 ? '#b71c1c' : '#2a7c6f' }};"></i>
                <span style="font-size:13px; color: {{ $daysLeft <= 3 ? '#b71c1c' : '#444' }};">
                    @if ($daysLeft === 0)
                        Your premium access expires today
                    @else
                        Premium access expires in
                        <strong>{{ $daysLeft }} {{ $daysLeft === 1 ? 'day' : 'days' }}</strong>
                    @endif
                </span>
            </div>
            <span style="font-size:12px; font-weight:600; color: {{ $daysLeft <= 3 ? '#b71c1c' : '#2a7c6f' }};">
                {{ $premiumUntil->format('d M Y') }}
            </span>
        </div>
    @endif

    {{-- INFO ROWS --}}
    <div style="display: flex; flex-direction: column; gap: 0;">

        <div style="display:flex; justify-content:space-between; align-items:center;
            padding: 14px 0; border-bottom: 1px solid #eee;">
            <div style="display:flex; align-items:center; gap:10px; font-size:13px; color:#555;">
                <i class="ti ti-calendar-plus" style="font-size:18px; color:#2a7c6f;"></i>
                Member since
            </div>
            <span style="font-size:13px; font-weight:500; color:#333;">
                {{ $joinedAt }}
            </span>
        </div>

        @if($isPremium && $premiumUntil)
            <div style="display:flex; justify-content:space-between; align-items:center;
                            padding: 14px 0; border-bottom: 1px solid #eee;">
                <div style="display:flex; align-items:center; gap:10px; font-size:13px; color:#555;">
                    <i class="ti ti-crown" style="font-size:18px; color:#2a7c6f;"></i>
                    {{ $isExpired ? 'Expired on' : 'Valid until' }}
                </div>
                <span style="font-size:13px; font-weight:500; color:{{ $isExpired ? '#b71c1c' : '#333' }};">
                    {{ $premiumUntil->format('d F Y') }}
                </span>
            </div>
        @endif



    </div>
</section>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Office' }} · {{ \App\Models\Setting::agencyName() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<a class="skip" href="#content">Skip to content</a>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <p class="brand-name">{{ \App\Models\Setting::agencyName() }}</p>
            @if (\App\Models\Setting::value('city') !== '')
                <p class="brand-meta">{{ \App\Models\Setting::value('city') }}</p>
            @endif
            @if (\App\Models\Setting::value('phone') !== '')
                <p class="brand-meta">{{ \App\Models\Setting::value('phone') }}</p>
            @endif
            @if (\App\Models\Setting::licenceLabel() !== '')
                <p class="brand-meta">{{ \App\Models\Setting::licenceLabel() }}</p>
            @endif
        </div>
        <nav aria-label="Office">
            <ul class="nav-list">
                <li><a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) class="active" aria-current="page" @endif>Dashboard</a></li>
                <li><a href="{{ route('candidates.index') }}" @if(request()->routeIs('candidates.*')) class="active" aria-current="page" @endif>Candidates</a></li>
                <li><a href="{{ route('employers.index') }}" @if(request()->routeIs('employers.*')) class="active" aria-current="page" @endif>Employers</a></li>
                <li><a href="{{ route('demands.index') }}" @if(request()->routeIs('demands.*')) class="active" aria-current="page" @endif>Demands</a></li>
                <li><a href="{{ route('placements.index') }}" @if(request()->routeIs('placements.*')) class="active" aria-current="page" @endif>Placements</a></li>
                <li><a href="{{ route('followups.index') }}" @if(request()->routeIs('followups.*')) class="active" aria-current="page" @endif>Follow-ups</a></li>
                <li><a href="{{ route('receipts.index') }}" @if(request()->routeIs('receipts.*')) class="active" aria-current="page" @endif>Receipts</a></li>
                @if (auth()->user()?->isOwner())
                    <li><a href="{{ route('staff.index') }}" @if(request()->routeIs('staff.*')) class="active" aria-current="page" @endif>Staff</a></li>
                @endif
                <li><a href="{{ route('settings.edit') }}" @if(request()->routeIs('settings.*')) class="active" aria-current="page" @endif>Settings</a></li>
            </ul>
        </nav>
        <div class="sidebar-user">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->isOwner() ? 'Owner' : 'Recruiter' }}</span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="linkish" type="submit">Sign out</button>
            </form>
        </div>
    </aside>
    <main id="content" class="main"><div class="wrap">
        @if (session('status'))
            <div class="alert alert-{{ session('status_type', 'success') }}" role="status">{{ session('status') }}</div>
        @endif
        @if (session('form_errors'))
            <div class="alert alert-danger" role="alert"><ul class="mb-0">
                @foreach (session('form_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul></div>
        @endif
        @yield('content')
    </div></main>
</div>
</body>
</html>

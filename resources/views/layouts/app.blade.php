<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Census Admin'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script>
        (function() {
            const savedTheme = localStorage.getItem('app_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    @if (app()->getLocale() === 'km')
        <style>body { font-family: "Noto Sans Khmer", "Khmer OS System", sans-serif; }</style>
    @endif
</head>
<body>
    <div class="app-shell d-flex">
        <aside class="app-sidebar d-flex flex-column flex-shrink-0 p-3" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="app-brand d-flex align-items-center gap-2 mb-4">
                <span class="app-brand-logo d-flex align-items-center justify-content-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5zm8 0A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5z"/></svg>
                </span>
                <span class="text-truncate">{{ auth()->user()?->name ?? __('Census Admin') }}</span>
            </a>

            <nav class="nav nav-pills flex-column gap-1">
                <a
                    href="{{ route('home') }}"
                    class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                    @if (request()->routeIs('home')) aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5zm8 0A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5z"/></svg>
                    <span>{{ __('Dashboard') }}</span>
                </a>
                <a
                    href="{{ route('hole_houses.index') }}"
                    class="nav-link {{ request()->routeIs('hole_houses.*') ? 'active' : '' }}"
                    @if (request()->routeIs('hole_houses.*')) aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5Z"/></svg>
                    <span>{{ __('Hole House') }}</span>
                </a>
                @if (\Illuminate\Support\Facades\Route::has('family.index'))
                    <a
                        href="{{ route('family.index') }}"
                        class="nav-link {{ request()->routeIs('family.*') ? 'active' : '' }}"
                        @if (request()->routeIs('family.*')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg>
                        <span>{{ __('Families') }}</span>
                    </a>
                @endif
                <a
                    href="{{ route('reports.age-by-village') }}"
                    class="nav-link {{ request()->routeIs('reports.age-by-village*') ? 'active' : '' }}"
                    @if (request()->routeIs('reports.age-by-village*')) aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zm.5 10v-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-2.5.5a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-1zm-3 0a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-1z"/></svg>
                    <span>{{ __('Age Report by Village (0-55)') }}</span>
                </a>

                @if (in_array(auth()->user()?->role, [\App\Models\User::ROLE_SUPERADMIN, \App\Models\User::ROLE_ADMIN], true))
                    <a
                        href="{{ route('census.index') }}"
                        class="nav-link {{ request()->routeIs('census.index', 'census.create') ? 'active' : '' }}"
                        @if (request()->routeIs('census.index', 'census.create')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5Z"/><path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585c.055.156.085.325.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5c0-.175.03-.344.085-.5ZM10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7Zm-6 4a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1Zm4-3a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0V9a1 1 0 0 1 1-1Z"/></svg>
                        <span>{{ __('Census') }}</span>
                    </a>
                    <a
                        href="{{ route('group-school.index') }}"
                        class="nav-link {{ request()->routeIs('group-school.index', 'group-school.edit') ? 'active' : '' }}"
                        @if (request()->routeIs('group-school.index', 'group-school.edit')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M15 .5a.5.5 0 0 0-.724-.447l-8 4A.5.5 0 0 0 6 4.5v3.14L.342 9.526A.5.5 0 0 0 0 10v5.5a.5.5 0 0 0 .5.5h15a.5.5 0 0 0 .5-.5V.5ZM2 11h1v1H2v-1Zm2 0h1v1H4v-1Zm-2 2h1v1H2v-1Zm2 0h1v1H4v-1Zm4-4h1v1H8V9Zm2 0h1v1h-1V9Zm-2 2h1v1H8v-1Zm2 0h1v1h-1v-1Zm2-2h1v1h-1V9Zm0 2h1v1h-1v-1ZM8 4.776l6-3V14H7V5.224l1-.448Z"/></svg>
                        <span>{{ __('Group Schools') }}</span>
                    </a>
                    <a
                        href="{{ route('years.index') }}"
                        class="nav-link {{ request()->routeIs('years.index', 'years.edit') ? 'active' : '' }}"
                        @if (request()->routeIs('years.index', 'years.edit')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857V3.857z"/><path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
                        <span>{{ __('Years') }}</span>
                    </a>
                    <a
                        href="{{ route('schools.index') }}"
                        class="nav-link {{ request()->routeIs('schools.index', 'schools.edit') ? 'active' : '' }}"
                        @if (request()->routeIs('schools.index', 'schools.edit')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/><path d="M4.179 8.88 1.5 7.625V12c0 2.21 2.91 4 6.5 4s6.5-1.79 6.5-4V7.625l-2.679 1.255A9.006 9.006 0 0 1 8 9.5a9.006 9.006 0 0 1-3.821-.62Z"/></svg>
                        <span>{{ __('Schools') }}</span>
                    </a>
                    <a
                        href="{{ route('teachers.index') }}"
                        class="nav-link {{ request()->routeIs('teachers.index', 'teachers.edit') ? 'active' : '' }}"
                        @if (request()->routeIs('teachers.index', 'teachers.edit')) aria-current="page" @endif  
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M4 16s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H4Zm4-5.95a2.5 2.5 0 1 0-.001-4.999A2.5 2.5 0 0 0 8 10.05ZM2 1a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h1.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-1.5a.5.5 0 0 0 0 1H14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2H2Z"/></svg>
                        <span>{{ __('Teachers') }}</span>
                    </a>
                    @if (auth()->user()?->role === \App\Models\User::ROLE_SUPERADMIN)
                        <a
                            href="{{ route('group-school.create') }}"
                            class="nav-link {{ request()->routeIs('group-school.create') ? 'active' : '' }}"
                            @if (request()->routeIs('group-school.create')) aria-current="page" @endif
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm6.5 4.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3a.5.5 0 0 1 1 0z"/></svg>
                            <span>{{ __('Create Group School') }}</span>
                        </a>
                    @endif
                    <a
                        href="{{ route('provinces.index') }}"
                        class="nav-link {{ request()->routeIs('provinces.index', 'provinces.show') ? 'active' : '' }}"
                        @if (request()->routeIs('provinces.index', 'provinces.show')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                        <span>{{ __('Address') }}</span>
                    </a>
                    
                    <a
                        href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}"
                        @if (request()->routeIs('users.index')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm4.5 0a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm5 2.755C12.146 12.825 10.623 12 8 12s-4.146.826-5 1.755V14a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-.245z"/></svg>
                        <span>{{ __('Users') }}</span>
                    </a>
                    <a
                        href="{{ route('users.create') }}"
                        class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}"
                        @if (request()->routeIs('users.create')) aria-current="page" @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/></svg>
                        <span>{{ __('Create User') }}</span>
                    </a>
                @endif

                <a
                    href="{{ route('profile') }}"
                    class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                    @if (request()->routeIs('profile')) aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="nav-icon" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/></svg>
                    <span>{{ __('My Profile') }}</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('language.switch') }}" class="mt-3">
                @csrf
                <label for="locale" class="form-label text-white small d-flex align-items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M4.545 6.714 4.11 8H1.5l3.25-8h1.5l3.25 8H6.945l-.435-1.286H4.545zm1.006-2.988L4.838 5.8h1.42l-.707-2.074zM10.026 8.992c-.058-.72-.451-1.396-1.077-1.745-.303-.169-.65-.257-1.005-.257a2.5 2.5 0 0 0-.584.068c.18-.328.326-.677.433-1.042l1.09.288a.5.5 0 1 0 .256-.967l-1.08-.285c.088-.506.13-.997.13-1.464V3.5a.5.5 0 0 0-1 0v.5c0 .425-.038.87-.116 1.332L6.5 5.2a.5.5 0 0 0-.13.992l1.14.152c-.104.347-.247.677-.423.985A3.486 3.486 0 0 1 5.3 6.46a.5.5 0 1 0-.6.8 4.484 4.484 0 0 0 2.213 1.157 2.49 2.49 0 0 0-1.896 2.372c0 1.38 1.12 2.5 2.5 2.5 1.196 0 2.193-.844 2.443-1.986l1.32.793a.5.5 0 1 0 .515-.859l-1.769-1.063zM7.517 12.31c-.828 0-1.5-.672-1.5-1.5 0-.75.55-1.375 1.28-1.482.49.44.897.98 1.183 1.583-.223.8-.938 1.399-1.963 1.399z"/></svg>
                    <span>{{ __('Language') }}</span>
                </label>
                <select id="locale" name="locale" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="{{ __('Language') }}">
                    <option value="km" @selected(app()->getLocale() === 'km')>ភាសាខ្មែរ</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>English</option>
                </select>
            </form>

            <div class="mt-auto pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 btn-sm d-flex align-items-center justify-content-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg>
                        <span>{{ __('Log out') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="app-main flex-grow-1 p-3 p-md-4 p-xl-5">
            <div class="d-flex justify-content-end align-items-center mb-3 no-print">
                <button
                    id="themeToggleBtn"
                    type="button"
                    class="btn btn-sm theme-toggle-btn d-flex align-items-center gap-2 rounded-pill px-3 py-1 shadow-sm"
                    title="{{ __('Switch Theme') }}"
                    aria-label="{{ __('Switch Theme') }}"
                >
                    <span class="theme-icon-sun d-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="text-warning" viewBox="0 0 16 16">
                            <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                        </svg>
                        <span class="theme-label fw-medium">{{ __('Light') }}</span>
                    </span>
                    <span class="theme-icon-moon d-flex align-items-center gap-1 d-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="text-info" viewBox="0 0 16 16">
                            <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
                        </svg>
                        <span class="theme-label fw-medium">{{ __('Night') }}</span>
                    </span>
                </button>
            </div>
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const toggleBtn = document.getElementById('themeToggleBtn');
            const sunIcon = toggleBtn ? toggleBtn.querySelector('.theme-icon-sun') : null;
            const moonIcon = toggleBtn ? toggleBtn.querySelector('.theme-icon-moon') : null;

            function applyTheme(theme) {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('app_theme', theme);
                if (theme === 'dark') {
                    if (sunIcon) sunIcon.classList.add('d-none');
                    if (moonIcon) moonIcon.classList.remove('d-none');
                } else {
                    if (sunIcon) sunIcon.classList.remove('d-none');
                    if (moonIcon) moonIcon.classList.add('d-none');
                }
            }

            const activeTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            applyTheme(activeTheme);

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
                    const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    applyTheme(targetTheme);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="al">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONE Shop Admin &mdash; @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6B21D9',
                        'primary-dark': '#4B12B0',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white border-b border-gray-200 fixed w-full z-30 top-0 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-14">
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-primary flex items-center justify-center shadow-sm">
                            <span class="text-white text-xs font-bold">O</span>
                        </div>
                        <span class="font-bold text-gray-900 text-sm tracking-tight">ONE Shop</span>
                    </a>
                    <span class="text-gray-300">/</span>
                    <span class="text-xs text-gray-400 font-medium">Admin</span>
                </div>

                <div class="flex items-center gap-1">
                    @php
                        $navLinks = [
                            ['route' => 'admin.dashboard',      'pattern' => 'admin.dashboard',  'label' => 'Dashboard'],
                            ['route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'label' => 'Produktet'],
                            ['route' => 'admin.segments.index', 'pattern' => 'admin.segments.*', 'label' => 'Zbritjet'],
                            ['route' => 'admin.offers.index',   'pattern' => 'admin.offers.*',   'label' => 'Ofertat'],
                            ['route' => 'admin.users.index',    'pattern' => 'admin.users.*',    'label' => 'Perdoruesit'],
                        ];
                    @endphp
                    @foreach($navLinks as $link)
                    @php $active = request()->routeIs($link['pattern']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium transition {{ $active ? 'bg-primary/10 text-primary' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-100' }}">
                        {{ $link['label'] }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-20 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    {{--
        Shared form utility classes used by all admin form views.
        Written as regular CSS so they work with CDN Tailwind without a build step.
    --}}
    <style>
        .field-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #6b7280;
            margin-bottom: 0.375rem;
        }
        .field-input {
            width: 100%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            color: #111827;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .field-input::placeholder { color: #9ca3af; }
        .field-input:focus {
            background: #fff;
            border-color: #6B21D9;
            box-shadow: 0 0 0 3px rgba(107, 33, 217, 0.12);
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #6B21D9;
            color: #fff;
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.15s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(107,33,217,0.25);
        }
        .btn-primary:hover { background: #4B12B0; }
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff;
            color: #374151;
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }
        .btn-ghost:hover { background: #f9fafb; border-color: #d1d5db; }
        .form-section {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            overflow: hidden;
        }
        .form-section-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f3f4f6;
            background: #fafafa;
        }
        .form-section-body {
            padding: 1.5rem;
        }
    </style>
</body>
</html>

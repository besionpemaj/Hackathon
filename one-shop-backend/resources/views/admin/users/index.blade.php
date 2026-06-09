@extends('layouts.admin')

@section('title', 'Perdoruesit Demo')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Perdoruesit Demo</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark">+ Shto Perdorues</a>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Nr. Telefonit</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Emri</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Plani</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Tipi i Llogarise</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Llogaria krijuar</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Muaj Besnikerie</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Veprime</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
            <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $user->phone_number }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $user->name }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs font-medium px-2 py-1 rounded {{ $user->plan_type === 'postpaid' ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($user->plan_type) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    @php $isBiz = ($user->account_type ?? 'personal') === 'business'; @endphp
                    <span class="text-xs font-medium px-2 py-1 rounded {{ $isBiz ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $isBiz ? 'Biznes' : 'Personal' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $user->account_created_at->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $user->loyalty_months }} muaj</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Nuk ka perdorues demo ende.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection

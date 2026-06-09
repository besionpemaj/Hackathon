@extends('layouts.admin')
@section('title', 'Ndrysho Perdorues')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs text-gray-400 font-medium mb-0.5"><a href="{{ route('admin.users.index') }}" class="hover:text-primary">Perdoruesit</a> / Ndrysho</p>
        <h1 class="text-xl font-bold text-gray-900">{{ $user->phone_number }}</h1>
    </div>
    <span class="text-xs font-medium px-3 py-1.5 rounded-full {{ $user->plan_type === 'postpaid' ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-600' }}">
        {{ ucfirst($user->plan_type) }}
    </span>
</div>

<form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4 max-w-md">
    @csrf
    @method('PUT')

    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Identifikimi</p>
        </div>
        <div class="form-section-body space-y-4">
            <div>
                <label class="field-label">Nr. Telefonit</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required class="field-input">
            </div>
            <div>
                <label class="field-label">Emri <span class="text-gray-400 normal-case font-normal">(opsional)</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="field-input">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Plani dhe besnikeria</p>
        </div>
        <div class="form-section-body space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Tipi i Planit</label>
                    <select name="plan_type" required class="field-input">
                        <option value="prepaid"  {{ old('plan_type', $user->plan_type) === 'prepaid'  ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('plan_type', $user->plan_type) === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Tipi i Llogarise</label>
                    <select name="account_type" required class="field-input">
                        <option value="personal" {{ old('account_type', $user->account_type ?? 'personal') === 'personal' ? 'selected' : '' }}>Personal</option>
                        <option value="business" {{ old('account_type', $user->account_type ?? 'personal') === 'business' ? 'selected' : '' }}>Biznes</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Data e Krijimit</label>
                    <input type="date" name="account_created_at" value="{{ old('account_created_at', $user->account_created_at->format('Y-m-d')) }}" required class="field-input">
                </div>
                <div>
                    <label class="field-label">Muajt e Besnikerise</label>
                    <input type="number" name="loyalty_months" value="{{ old('loyalty_months', $user->loyalty_months) }}" min="0" required class="field-input">
                </div>
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="btn-primary">Ruaj Ndryshimet</button>
        <a href="{{ route('admin.users.index') }}" class="btn-ghost">Anullo</a>
    </div>
</form>

@endsection

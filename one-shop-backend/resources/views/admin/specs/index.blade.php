@extends('layouts.admin')

@section('title', 'Specifikimet')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Grupet e Specifikimeve</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Create new group --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Krijo Grup te Ri</h2>
        <form action="{{ route('admin.specs.store') }}" method="POST" id="create-spec-form">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Emri i Grupit</label>
                <input type="text" name="name" required placeholder="p.sh. Ekrani, Kamera, Bateria..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Fushat</label>
                <div id="create-fields-container" class="space-y-2">
                    <div class="flex items-center gap-2">
                        <input type="text" name="fields[]" required placeholder="Emri i fushes..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                        <button type="button" onclick="this.closest('div').remove(); updateRemoveButtons('create-fields-container')" class="remove-field-btn text-red-400 hover:text-red-600 px-2 py-2 text-sm hidden">X</button>
                    </div>
                </div>
                <button type="button" onclick="addField('create-fields-container')" class="mt-2 text-primary text-sm font-medium hover:underline">+ Shto fushe</button>
            </div>

            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm hover:bg-primary-dark">Ruaj Grupin</button>
        </form>
    </div>

    {{-- Existing groups --}}
    <div class="space-y-4">
        @forelse($groups as $group)
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-semibold text-gray-900">{{ $group->name }}</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="toggleEdit({{ $group->id }})" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</button>
                    <form action="{{ route('admin.specs.destroy', $group) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt? Kjo do fshije te gjitha specifikmet e lidhura.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi</button>
                    </form>
                </div>
            </div>

            {{-- Display mode --}}
            <div id="display-{{ $group->id }}">
                <div class="flex flex-wrap gap-2">
                    @foreach($group->fields as $field)
                        <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1.5 rounded-full">{{ $field->name }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Edit mode --}}
            <div id="edit-{{ $group->id }}" class="hidden">
                <form action="{{ route('admin.specs.update', $group) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <input type="text" name="name" value="{{ $group->name }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                    </div>
                    <div id="edit-fields-{{ $group->id }}" class="space-y-2 mb-3">
                        @foreach($group->fields as $field)
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="fields[{{ $loop->index }}][id]" value="{{ $field->id }}">
                            <input type="text" name="fields[{{ $loop->index }}][name]" value="{{ $field->name }}" required class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                            <button type="button" onclick="this.closest('div').remove()" class="text-red-400 hover:text-red-600 px-2 py-2 text-sm">X</button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addEditField('edit-fields-{{ $group->id }}')" class="text-primary text-sm font-medium hover:underline mb-3 block">+ Shto fushe</button>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-primary text-white px-4 py-1.5 rounded-lg text-sm hover:bg-primary-dark">Ruaj</button>
                        <button type="button" onclick="toggleEdit({{ $group->id }})" class="bg-gray-100 text-gray-700 px-4 py-1.5 rounded-lg text-sm hover:bg-gray-200">Anullo</button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg border border-gray-200 p-8 text-center text-gray-400">
            Nuk ka grupe specifikimesh ende. Krijoni nje grup te ri nga forma ne te majte.
        </div>
        @endforelse
    </div>
</div>

<script>
function addField(containerId) {
    const container = document.getElementById(containerId);
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';
    div.innerHTML = '<input type="text" name="fields[]" required placeholder="Emri i fushes..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary"><button type="button" onclick="this.closest(\'div\').remove(); updateRemoveButtons(\'' + containerId + '\')" class="remove-field-btn text-red-400 hover:text-red-600 px-2 py-2 text-sm">X</button>';
    container.appendChild(div);
    updateRemoveButtons(containerId);
}

function addEditField(containerId) {
    const container = document.getElementById(containerId);
    const idx = container.children.length;
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';
    div.innerHTML = '<input type="hidden" name="fields[' + idx + '][id]" value=""><input type="text" name="fields[' + idx + '][name]" required placeholder="Fushe e re..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary"><button type="button" onclick="this.closest(\'div\').remove()" class="text-red-400 hover:text-red-600 px-2 py-2 text-sm">X</button>';
    container.appendChild(div);
}

function toggleEdit(groupId) {
    document.getElementById('display-' + groupId).classList.toggle('hidden');
    document.getElementById('edit-' + groupId).classList.toggle('hidden');
}

function updateRemoveButtons(containerId) {
    const container = document.getElementById(containerId);
    const buttons = container.querySelectorAll('.remove-field-btn');
    buttons.forEach(btn => {
        btn.classList.toggle('hidden', container.children.length <= 1);
    });
}
</script>
@endsection

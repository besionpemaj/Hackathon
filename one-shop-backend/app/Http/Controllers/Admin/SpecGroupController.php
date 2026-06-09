<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecGroup;
use Illuminate\Http\Request;

class SpecGroupController extends Controller
{
    public function index()
    {
        $groups = SpecGroup::with('fields')->orderBy('name')->get();
        return view('admin.specs.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array|min:1',
            'fields.*' => 'required|string|max:255',
        ]);

        $group = SpecGroup::create(['name' => $validated['name']]);

        foreach ($validated['fields'] as $i => $fieldName) {
            $group->fields()->create([
                'name' => $fieldName,
                'sort_order' => $i,
            ]);
        }

        return redirect()->route('admin.specs.index')->with('success', 'Grupi i specifikimeve u krijua me sukses.');
    }

    public function update(Request $request, SpecGroup $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array|min:1',
            'fields.*.id' => 'nullable|integer',
            'fields.*.name' => 'required|string|max:255',
        ]);

        $group->update(['name' => $validated['name']]);

        $keepIds = [];
        foreach ($validated['fields'] as $i => $fieldData) {
            if (!empty($fieldData['id'])) {
                $field = $group->fields()->find($fieldData['id']);
                if ($field) {
                    $field->update(['name' => $fieldData['name'], 'sort_order' => $i]);
                    $keepIds[] = $field->id;
                }
            } else {
                $field = $group->fields()->create([
                    'name' => $fieldData['name'],
                    'sort_order' => $i,
                ]);
                $keepIds[] = $field->id;
            }
        }

        $group->fields()->whereNotIn('id', $keepIds)->delete();

        return redirect()->route('admin.specs.index')->with('success', 'Grupi u perditesua me sukses.');
    }

    public function destroy(SpecGroup $group)
    {
        $group->delete();
        return redirect()->route('admin.specs.index')->with('success', 'Grupi u fshi me sukses.');
    }
}

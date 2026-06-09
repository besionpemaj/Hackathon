<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoUser;
use Illuminate\Http\Request;

class DemoUserController extends Controller
{
    public function index()
    {
        $users = DemoUser::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string|max:20',
            'name' => 'nullable|string|max:255',
            'plan_type' => 'required|in:prepaid,postpaid',
            'account_type' => 'required|in:personal,business',
            'account_created_at' => 'required|date',
            'loyalty_months' => 'required|integer|min:0',
        ]);

        DemoUser::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Perdoruesi demo u krijua me sukses.');
    }

    public function edit(DemoUser $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, DemoUser $user)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string|max:20',
            'name' => 'nullable|string|max:255',
            'plan_type' => 'required|in:prepaid,postpaid',
            'account_type' => 'required|in:personal,business',
            'account_created_at' => 'required|date',
            'loyalty_months' => 'required|integer|min:0',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Perdoruesi u perditesua me sukses.');
    }

    public function destroy(DemoUser $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Perdoruesi u fshi me sukses.');
    }
}

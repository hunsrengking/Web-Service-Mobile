<?php

namespace App\Http\Controllers\Role\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all(); // Assuming you have a Role model
        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function formcreate()
    {
        return view('roles.createrole');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'permissions' => 'array',
        ]);
        $role = Role::create(['name' => $request->name]);
    }

    /**
     * Display the specified resource.
     */
    public function viewRole(string $id)
    {
        try {
            $role = Role::findOrFail($id);
            $permissions = Permission::all();
            return view('roles.viewrole', compact('role', 'permissions'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('roles.index')->with('error', 'Role not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
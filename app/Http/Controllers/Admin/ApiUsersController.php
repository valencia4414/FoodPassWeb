<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FoodPassApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiUsersController extends Controller
{
    public function index(FoodPassApiClient $foodPassApi): View
    {
        return view('admin.api-users.index', [
            'users' => $foodPassApi->getUsers(),
        ]);
    }

    public function update(Request $request, int $id, FoodPassApiClient $foodPassApi): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ficha' => 'nullable|digits_between:4,10',
            'documento' => 'required|string|max:30',
            'activo' => 'required|boolean',
        ]);

        $validated['activo'] = $request->boolean('activo');
        $foodPassApi->updateUser($id, $validated);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(int $id, FoodPassApiClient $foodPassApi): RedirectResponse
    {
        $foodPassApi->deleteUser($id);

        return back()->with('success', 'Usuario desactivado correctamente.');
    }
}

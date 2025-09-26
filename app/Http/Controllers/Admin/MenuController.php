<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Rating;
use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Only show available menus to customers, but show all to kasir
        $menus = Menu::all(); // Show all menus including inactive ones for kasir

        $totalSold = [];
        $averageRatings = [];

        foreach ($menus as $menu) {
            $totalSold[$menu->id] = Transaction::where(['menu_id' => $menu->id, 'status' => 'Done'])->sum('quantity');
            $averageRatings[$menu->id] = Rating::where('menu_id', $menu->id)->avg('rating');
        }

        return view('pages.app.menu', [
            'data' => $menus,
            'totalSold' => $totalSold,
            'averageRatings' => $averageRatings,
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.app.menu_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string|max:255',
            'price' => 'required|integer',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:1024'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = Str::random(5) . '_' . $file->getClientOriginalName();
            $file->storeAs('public/menu', $name);
            $validatedData['image'] = $name;
        }

        Menu::create($validatedData);

        return redirect()->route('app.menu')->with('success', 'Created menu successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('pages.app.menu_edit', [
            'data' => Menu::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Menu::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string|max:255',
            'price' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:1024',
            'status' => 'required'
        ]);

        if ($request->hasFile('image')) {
            $oldFile = $data->image;

            if ($oldFile) {
                Storage::delete('public/menu/' . $oldFile);
            }

            $file = $request->file('image');
            $name = Str::random(5) . '_' . $file->getClientOriginalName();
            $file->storeAs('public/menu', $name);
            $validatedData['image'] = $name;
        }

        $data->update($validatedData);

        return redirect()->route('app.menu')->with('success', 'Updated menu successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        
        // Check if menu has any orders
        $hasOrders = Order::where('menu_id', $id)->exists();
        $hasTransactions = Transaction::where('menu_id', $id)->exists();
        
        if ($hasOrders || $hasTransactions) {
            // Soft delete - just change status to inactive instead of deleting
            $menu->update(['status' => 'Inactive']);
            
            return redirect()->route('app.menu')->with('success', 'Menu telah dinonaktifkan karena sudah memiliki riwayat pesanan');
        } else {
            // Safe to delete - no orders or transactions reference this menu
            if ($menu->image) {
                Storage::delete('public/menu/' . $menu->image);
            }
            $menu->delete();
            
            return redirect()->route('app.menu')->with('success', 'Menu berhasil dihapus');
        }
    }
    
    /**
     * Restore an inactive menu
     */
    public function restore(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['status' => 'Available']);
        
        return redirect()->route('app.menu')->with('success', 'Menu berhasil diaktifkan kembali');
    }
}
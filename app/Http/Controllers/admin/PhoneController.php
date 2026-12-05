<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    public function index()
    {
        $phones =Phone::latest()->get();
        return view('admin.phone', compact('phones')); // Assuming you have a view for phone
       
    }
   
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'storage' => 'required|string',
        'color' => 'required|string',
        'price' => 'required|numeric',
        'description' => 'required|string',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('phones', 'public');
    }

    Phone::create([
        'name' => $request->name,
        'storage' => $request->storage,
        'color' => $request->color,
        'price' => $request->price,
        'description' => $request->description,
        'image' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'Phone added successfully!');
}
public function update(Request $request, $id)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'storage' => 'required|string',
        'color' => 'required|string',
        'price' => 'required|numeric',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
    $phone = Phone::findOrFail($id);
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('phones', 'public');
        $phone->image = $imagePath;
    }
    $phone->name = $validatedData['name'];
    $phone->storage = $validatedData['storage'];
    $phone->color = $validatedData['color'];
    $phone->price = $validatedData['price'];
    $phone->description = $validatedData['description'];
    
    $phone->save();

    return redirect()->back()->with('success', 'Phone updated successfully!');
}
public function delete($id)
{
    $phone = Phone::findOrFail($id);
    
    $phone->delete();

    return redirect()->back()->with('success', 'Phone deleted successfully!');
}
}

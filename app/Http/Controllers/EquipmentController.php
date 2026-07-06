<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($q, $category) {
                $q->where('category_id', $category);
            });

        $equipments = $query->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('equipments.index', compact('equipments', 'categories'));
    }

    public function show(Equipment $equipment)
    {
        return view('equipments.show', compact('equipment'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request)
    {
        $data = $request->validated();
        $data['available_stock'] = $data['total_stock'];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('equipments', 'public');
        }

        Equipment::create($data);
        return redirect()->route('equipments.index')->with('success', 'Alat ditambahkan.');
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::orderBy('name')->get();
        return view('equipments.edit', compact('equipment', 'categories'));
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment)
    {
        $data = $request->validated();

        // ponytail: sync available_stock with total_stock delta to avoid manual recount
        if (isset($data['total_stock'])) {
            $delta = $data['total_stock'] - $equipment->total_stock;
            $data['available_stock'] = max(0, $equipment->available_stock + $delta);
        }

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }
            $data['image'] = $request->file('image')->store('equipments', 'public');
        }

        $equipment->update($data);
        return redirect()->route('equipments.index')->with('success', 'Alat diperbarui.');
    }

    public function qr(Equipment $equipment)
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data(route('equipments.show', $equipment))
            ->size(200)
            ->build();

        return response($result->getString(), 200, ['Content-Type' => 'image/png']);
    }

    public function destroy(Equipment $equipment)
    {
        if ($equipment->image) {
            Storage::disk('public')->delete($equipment->image);
        }
        $equipment->delete();
        return redirect()->route('equipments.index')->with('success', 'Alat dihapus.');
    }
}

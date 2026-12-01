<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderListRequest;
use App\Models\OrderList;
use App\Models\OrderListImage;
use Illuminate\Http\Request;

class OrderListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $orderList = OrderList::with('images')->get();

        return view('admin.ordersList', compact('orderList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.add-order-list');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
        ]);

        // Create a new instance of OrderList
        $order = new OrderList();
        $order->title = $validatedData['title'];
        $order->price = $validatedData['price'];
        $order->description = $validatedData['description'] ?? null;
        $order->status = 'Active';

        // Handle primary image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('OrderImages'), $imageName);
            $order->image = $imageName;
        }

        // Save the main order record
        $order->save();

        // Handle additional gallery images upload
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $galleryFile) {
                $galleryImageName = time() . '_' . uniqid() . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move(public_path('OrderImages'), $galleryImageName);

                $order->images()->create([
                    'image' => $galleryImageName,
                ]);
            }
        }

        return redirect('order-list')->with('order_success', 'Order created successfully with photos.');
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(OrderList $orderList)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order = OrderList::with('images')->findOrFail($id);
        return view('admin.edit-orderlist', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
        ]);

        $order = OrderList::findOrFail($id);
        $order->title = $validatedData['title'];
        $order->price = $validatedData['price'];
        $order->description = $validatedData['description'] ?? null;

        // Handle primary image update
        if ($request->hasFile('image')) {
            // Delete old primary image if exists
            if ($order->image && file_exists(public_path('OrderImages/' . $order->image))) {
                @unlink(public_path('OrderImages/' . $order->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('OrderImages'), $imageName);
            $order->image = $imageName;
        }

        $order->save();

        // Handle new gallery images upload
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $galleryFile) {
                $galleryImageName = time() . '_' . uniqid() . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move(public_path('OrderImages'), $galleryImageName);

                $order->images()->create([
                    'image' => $galleryImageName,
                ]);
            }
        }

        return redirect('order-list')->with('order_success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = OrderList::with('images')->findOrFail($id);

        // Delete primary image file if exists
        if ($order->image && file_exists(public_path('OrderImages/' . $order->image))) {
            @unlink(public_path('OrderImages/' . $order->image));
        }

        // Delete all gallery image files
        foreach ($order->images as $galleryImg) {
            if ($galleryImg->image && file_exists(public_path('OrderImages/' . $galleryImg->image))) {
                @unlink(public_path('OrderImages/' . $galleryImg->image));
            }
        }

        $order->delete();

        return redirect('order-list')->with('order_success', 'Order deleted successfully.');
    }

    /**
     * Delete an individual gallery image.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function deleteImage($id)
    {
        $galleryImage = OrderListImage::findOrFail($id);

        if ($galleryImage->image && file_exists(public_path('OrderImages/' . $galleryImage->image))) {
            @unlink(public_path('OrderImages/' . $galleryImage->image));
        }

        $galleryImage->delete();

        return redirect()->back()->with('order_success', 'Gallery image deleted successfully.');
    }
}

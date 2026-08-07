<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImagePropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Property $property)
    {
         $all_images =PropertyImage::with('property')->get();
        return response()->json([
            'message'=>'all images',
            'images'=>$all_images
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request , Property $property)
    {

        $request->validate([
         'images' => 'required|array|max:10',
         'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach($request->file('images') as $image){
         $imagePath = $image->store('properties' , 'public');

          PropertyImage::create([
            'property_id'=>$property->id,
            'imgName'=>$imagePath
        ]);

        }




        return response()->json([
            'message'=>'image added successfully',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id,  Property $property)
    {
       $image = PropertyImage::findOrFail($id);

        return response()->json([
            'message'=>'image added successfully',
            'image'=>$image
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
                'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

         $image = PropertyImage::findOrFail($id);
         $old_image = $image->imgName;

         $newImage=$request->file('image')->store('properties' , 'public');


        $image->update([
            'imgName'=>$newImage
        ]);

        Storage::disk('public')->delete($old_image);

        return response()->json([
            'message'=>'image added successfully',
            'image'=>$image
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id , Property $property)
{
    $image = PropertyImage::findOrFail($id);

    Storage::disk('public')->delete($image->imgName);

    $image->delete();

    return response()->json([
        'status' => true,
        'message' => 'Image deleted successfully',
    ]);
}
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_id=Auth::user()->id;

       $properties= Property::where('user_id' , $user_id)->get();
       return response()->json([
        'status'=>true,
        'message'=>'Property List',
        'data'=>$properties
       ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyRequest $request)
    {

        $user_id=Auth::user()->id;
            $property= Property::create([

                    'user_id'=>$user_id,
                    'city_id'=>$request->city_id,
                    'title'=>$request->title,
                    'type'=>$request->type,
                    'bathrooms'=>$request->bathrooms,
                    'bedrooms'=>$request->bedrooms,
                    'floor'=>$request->floor,
                    'area'=>$request->area,
                    'is_furnished'=>$request->is_furnished,
                    'description'=>$request->description,
                    'status'=>'pending',
                    'price'=>$request->price,
                    'address'=>$request->address,
                    'purpose'=>$request->purpose,

                ]);

            return response()->json([
                'status'=>true,
                'message'=>'Property created',
                'data'=>$property
            ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       $property = Property::where('user_id' , Auth::id())->findOrFail($id);
       return response()->json([
        'status'=>true,
        'message'=>'Property Details',
        'data'=>$property
       ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyRequest $request, string $id)
    {
        $user_id=Auth::user()->id;

      $updated_property = Property::where('id', $id)->where('user_id', $user_id)->update([
                    'user_id'=>$user_id,
                    'city_id'=>$request->city_id,
                    'title'=>$request->title,
                    'type'=>$request->type,
                    'bathrooms'=>$request->bathrooms,
                    'bedrooms'=>$request->bedrooms,
                    'floor'=>$request->floor,
                    'area'=>$request->area,
                    'is_furnished'=>$request->is_furnished,
                    'description'=>$request->description,
                    'status'=>'pending',
                    'price'=>$request->price,
                    'address'=>$request->address,
                    'purpose'=>$request->purpose,
        ]);

          return response()->json([
                'status'=>true,
                'message'=>'Property updated',
                'data'=>$updated_property
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Property::where('id' , $id)->where('user_id' , Auth::id())->delete();
        return response()->json([
                'status'=>true,
                'message'=>'Property deleted',

            ]);

    }
}

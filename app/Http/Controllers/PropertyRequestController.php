<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyRequestController extends Controller
{
    public function allProperties(Request $request){

       $query = Property::with('images')->where('status', 'confirmed');

       if($request->filled('search')){
        $search = $request->search;
           $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%$search%")
              ->orWhere('address', 'like', "%$search%");
        });
       }

       if ($request->filled('type')) {
    $query->where('type', $request->type);
}
if ($request->filled('purpose')) {
    $query->where('purpose', $request->purpose);
}
if ($request->filled('min_price')) {
    $query->where('price', '>=', $request->min_price);
}
if ($request->filled('max_price')) {
    $query->where('price', '<=', $request->max_price);
}
if ($request->filled('bedrooms')) {
    $query->where('bedrooms', $request->bedrooms);
}
if ($request->filled('is_furnished')) {
    $query->where('is_furnished', $request->is_furnished);
}
        $all_properties = $query->paginate(20);

    return response()->json([
        'status' => true,
        'message' => 'Properties list',
        'properties' => $all_properties
    ]);
    }
    public function allRequests(){
        $all_requests = PropertyRequest::with('property')->where('user_id' ,Auth::id() )->get();
        return response()->json([
            'message' => true,
            'requests'=>$all_requests
        ]);
    }

    public function requests(Request $request){

    $request->validate([
    'property_id' => 'required|exists:properties,id',
        ]);

            $exists = PropertyRequest::where('user_id', $request->user()->id)
            ->where('property_id', $request->property_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'You already requested this property',
            ], 422);
        }
        $user_request= PropertyRequest::create([
            'user_id'=>$request->user()->id,
            'property_id'=>$request->property_id,
        ]);

         return response()->json([
            'message' => 'request created successffully',
            'properties'=>$user_request
        ]);

    }

}

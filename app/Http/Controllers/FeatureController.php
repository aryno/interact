<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{

    /**
     * App features list
     */
    public function list($appId)
    {
        $app = auth()->user()->apps()->where('id', $appId)->firstOrFail();

        return view('web.features.list', compact('app'));
    }

    public function createFeatureForm(Request $request,$id)
    {
        return view('web.feature.createFeature',['app_id'=>$id]);
    }

    /**
     * Create a new feature for the given app
     */
    public function create($appId)
    {   
        $app = auth()->user()->apps()->where('id', $appId)->firstOrFail();

        return view('web.features.create', compact('app'));
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'app_id' => 'bail|required|exists:apps,id',
            'title' => 'bail|required|string|max:200',
            'vote_type' => 'bail|required|in:star,binary,single',
            'description' => 'bail|required|max:250',
            'image' => 'bail|nullable|image|max:'.(1024 * 5)
        ]);


        $imagePath = null;
        if ($request->file('image')) {
            $imagePath = $request->file('image')->store('images', 'public'); // Store in public/images directory
        }

        auth()->user()->apps()->where('id', $fields['app_id'])->first()->features()->create([
            'title' => $fields['title'],
            'description' => $fields['description'],
            'vote_type' => $fields['vote_type'],
            'image_url' => $imagePath,
        ]);

        return redirect()->route('features.list', $fields['app_id'])->with(['status' => 'Feature added successfully!']);
    }

    public function reviews($appId, $featureId)
    {
        $app = auth()->user()->apps()->where('id', $appId)->firstOrFail();

        $feature = $app->features()->where('id', $featureId)->firstOrFail();

        return view('web.features.reviews', compact('feature'));
    }

    public function beginCampaign($appId, $featureId)
    {
        auth()->user()->apps()->where('id', $appId)->first()->features()->where('id', $featureId)->firstOrFail()->update([
            'campaign_starts_at' => now()
        ]);

        return redirect()->back()->with(['status' => 'Review campaign launched successfully!']);
    }

    public function endCampaign($appId, $featureId)
    {
        auth()->user()->apps()->where('id', $appId)->first()->features()->where('id', $featureId)->firstOrFail()->update([
            'campaign_ends_at' => now()
        ]);

        return redirect()->back()->with(['status' => 'Review campaign finished successfully!']);
    }

    public function restartCampaign($appId, $featureId)
    {
        auth()->user()->apps()->where('id', $appId)->first()->features()->where('id', $featureId)->firstOrFail()->update([
            'campaign_starts_at' => now(),
            'campaign_ends_at' => null
        ]);

        return redirect()->back()->with(['status' => 'Review campaign finished successfully!']);
    }

    /*
    *fetch all feature or specified feature with id
    * input params : id 
    */
    public function getFeatures(Request $request, $id = null)
    {
        $feature = Feature::find($id);

        if (!$feature) {
            return response()->json(['message' => 'Feature not found'], 404); // Not Found
        }
        return view('web.feature.createFeature', compact('feature'));
    }
    public function geAllFeatures(Request $request,$id=null)
    {
        if($id == null){
            $features = Feature::all();

            return view('web.feature.featuresList', compact('features'));
        }else{
            $features = App::findOrFail($id)->features()->with('votes')->get();
            $features->map(function($feature){
                if($feature->vote_type !='Rate 1 to 10'){
                    $feature->likes_count = $feature->votes->where('vote_status', 1)->count();
                    $feature->dislikes_count = $feature->votes->where('vote_status', 0)->count();
                }
            });
            return view('web.feature.appFeaturesList', compact('features'));
        }
        
    }

    public function updateFeature(Request $request,$id)
    {
        $feature = Feature::find($id);
        if (!$feature) {
            return response()->json(['message' => 'Feature not found'], 404); // Not Found
        }
        $validator = Feature::validate($request->all());

        // Check for validation errors
        if ($validator->fails()) {
            return redirect()->back()->with(['status' => 'Feature Update Failed']);
        }

        // Update the feature with new data
        $feature->update($request->all());

        return redirect()->route('app.list')->with(['status' => 'Feature updated successfully!']);
    }

    /*
    *delete feature 
    * input params : id
    */
    public function deleteFeature($id)
    {
        $feature = Feature::find($id);

        // Check if the feature exists
        if (!$feature) {
            return response()->json(['message' => 'Feature not found'], 404); 
        }

        // Delete the feature
        $feature->delete();

        // Return a success response
        return response()->json(['message' => 'Feature deleted successfully'], 200);
    }

}

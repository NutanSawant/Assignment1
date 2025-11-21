<?php
    namespace App\Http\Controllers\Api;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use App\Models\Lead;

    class LeadApiController extends Controller
    {
        public function index()
        {
            return response()->json(Lead::orderBy('created_at','desc')->get(), 200);
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:30',
                'message' => 'nullable|string',
            ]);
            $lead = Lead::create($validated);
            return response()->json(['message'=>'created','data'=>$lead], 201);
        }

        public function update(Request $request, $id)
        {
            $lead = Lead::findOrFail($id);
            $data = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|max:255',
                'mobile' => 'sometimes|required|string|max:30',
                'message' => 'nullable|string',
            ]);
            $lead->update($data);
            return response()->json(['message'=>'updated','data'=>$lead], 200);
        }

        public function destroy($id)
        {
            $lead = Lead::findOrFail($id);
            $lead->delete();
            return response()->json(['message'=>'deleted'], 200);
        }
    }

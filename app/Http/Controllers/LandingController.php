<?php
    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Lead;

    class LandingController extends Controller
    {
        public function index()
        {
            return view('landing');
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:30',
                'message' => 'nullable|string',
            ]);

            Lead::create($validated);

            return redirect()->back()->with('success', 'Form submitted successfully!');
        }
    }

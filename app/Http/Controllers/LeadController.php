<?php
    namespace App\Http\Controllers;

    use App\Models\Lead;
    use Illuminate\Http\Request;

    class LeadController extends Controller
    {
        public function index()
        {
         
            $leads = Lead::orderBy('created_at', 'desc')->paginate(15);
            return view('leadList', compact('leads'));
        }

        public function create()
        {
            return view('leads.create');
        }

        public function store(Request $request)
        {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:30',
                'message' => 'nullable|string',
            ]);
            Lead::create($data);
            return redirect()->route('leads.index')->with('success', 'Lead created.');
        }

        public function show(Lead $lead)
        {
            return view('leads.show', compact('lead'));
        }

        public function edit(Lead $lead)
        {
            return view('leads.edit', compact('lead'));
        }

        public function update(Request $request, Lead $lead)
        {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:30',
                'message' => 'nullable|string',
            ]);
            $lead->update($data);
            return redirect()->route('leads.index')->with('success', 'Lead updated.');
        }

        public function destroy(Lead $lead)
        {
            $lead->delete();
            return redirect()->route('leads.index')->with('success', 'Lead deleted.');
        }
    }

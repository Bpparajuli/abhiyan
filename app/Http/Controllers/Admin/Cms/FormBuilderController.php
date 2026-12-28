<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CustomForm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormBuilderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $forms = CustomForm::withCount('submissions')->orderByDesc('created_at')->paginate(20);

        return view('admin.cms.forms.index', compact('forms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:120|unique:custom_forms,slug',
            'description' => 'nullable|string|max:1000',
            'fields_json' => 'nullable|string',
            'success_message' => 'nullable|string|max:255',
            'create_lead' => 'nullable|boolean',
        ]);

        $fields = !empty($validated['fields_json'])
            ? json_decode($validated['fields_json'], true)
            : [
                ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone / WhatsApp', 'type' => 'text', 'required' => false],
                ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true],
            ];

        if (!is_array($fields) || empty($fields)) {
            return back()->withErrors(['fields_json' => 'Fields must be a valid non-empty JSON array.']);
        }

        CustomForm::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'fields' => $fields,
            'success_message' => $validated['success_message'] ?: 'Thank you! Your submission has been received.',
            'create_lead' => $request->boolean('create_lead', true),
            'is_active' => true,
        ]);

        return back()->with('success', 'Dynamic form created.');
    }

    public function submissions(CustomForm $form)
    {
        $submissions = $form->submissions()->with(['lead', 'customer'])->latest()->paginate(30);

        return view('admin.cms.forms.submissions', compact('form', 'submissions'));
    }

    public function destroy(CustomForm $form)
    {
        $form->delete();

        return back()->with('success', 'Form deleted.');
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms\CustomForm;
use App\Models\Cms\FormSubmission;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Services\AutomationService;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function __construct(protected AutomationService $automationService)
    {
    }

    public function show(string $slug)
    {
        $form = CustomForm::active()->where('slug', $slug)->firstOrFail();

        return view('frontend.forms.show', compact('form'));
    }

    public function submit(Request $request, string $slug)
    {
        $form = CustomForm::active()->where('slug', $slug)->firstOrFail();

        $rules = [];
        foreach (($form->fields ?? []) as $field) {
            $name = $field['name'] ?? null;
            if (!$name) {
                continue;
            }
            $fieldRules = [!empty($field['required']) ? 'required' : 'nullable'];
            $type = $field['type'] ?? 'text';
            if ($type === 'email') {
                $fieldRules[] = 'email';
            } elseif ($type === 'number') {
                $fieldRules[] = 'numeric';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:3000';
            }
            $rules[$name] = $fieldRules;
        }

        $validated = $request->validate($rules);

        $customer = null;
        $lead = null;

        if ($form->create_lead) {
            $email = $validated['email'] ?? null;
            $name = $validated['name'] ?? $validated['full_name'] ?? 'Form Inquiry';
            $phone = $validated['phone'] ?? null;

            $customer = Customer::findOrCreateFromContact([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
            ], $form->lead_source ?: 'custom_form');

            $lead = Lead::create([
                'customer_id' => $customer->id,
                'title' => "{$form->name}: {$name}",
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'status' => 'new',
                'source' => $form->lead_source ?: 'custom_form',
                'notes' => collect($validated)->map(fn ($v, $k) => ucfirst(str_replace('_', ' ', $k)) . ': ' . $v)->implode("\n"),
            ]);

            $this->automationService->dispatch('lead.created', [
                'subject' => $lead,
                'lead_id' => $lead->id,
                'customer_id' => $customer->id,
                'source' => $lead->source,
            ]);
        }

        FormSubmission::create([
            'custom_form_id' => $form->id,
            'data' => $validated,
            'lead_id' => $lead?->id,
            'customer_id' => $customer?->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return redirect()->route('forms.show', $form->slug)
            ->with('success', $form->success_message ?: 'Thank you for your submission!');
    }
}

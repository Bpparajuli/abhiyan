<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Content\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::query();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $faqs = $query->ordered()->paginate(50);
        $categories = Faq::getCategories();

        return view('admin.content.faqs.index', compact('faqs', 'categories'));
    }

    public function create()
    {
        $categories = ['General', 'Booking', 'Payment', 'Cancellation', 'Travel', 'Safety'];
        return view('admin.content.faqs.create', compact('categories'));
    }

    public function store(FaqRequest $request)
    {
        Faq::create($request->validated());

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ added successfully.');
    }

    public function edit(Faq $faq)
    {
        $categories = ['General', 'Booking', 'Payment', 'Cancellation', 'Travel', 'Safety'];
        return view('admin.content.faqs.edit', compact('faq', 'categories'));
    }

    public function update(FaqRequest $request, Faq $faq)
    {
        $faq->update($request->validated());

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ deleted successfully.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            Faq::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}

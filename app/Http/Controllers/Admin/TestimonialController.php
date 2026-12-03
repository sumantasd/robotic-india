<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('display_order')->latest()->paginate(15);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_active' => false, 'is_demonstration' => false, 'display_order' => 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $testimonial = Testimonial::create($data);

        ActivityLog::record('testimonial.created', 'Created testimonial for: '.$testimonial->customer_name, $testimonial);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial saved successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $testimonial->update($data);

        ActivityLog::record('testimonial.updated', 'Updated testimonial for: '.$testimonial->customer_name, $testimonial);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->customer_name;
        $testimonial->delete();

        ActivityLog::record('testimonial.deleted', 'Deleted testimonial for: '.$name);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function validateTestimonial(Request $request): array
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'content' => ['required', 'string', 'max:2000'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_demonstration'] = $request->boolean('is_demonstration');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        return $validated;
    }
}

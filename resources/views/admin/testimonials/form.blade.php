@php
    $isEdit = $testimonial->exists;
    $action = $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store');
@endphp

@component('admin.layouts.app', [
    'title' => ($isEdit ? 'Edit Testimonial' : 'Add Testimonial').' — ROBOTIC INDIA Admin',
    'heading' => $isEdit ? 'Edit Testimonial' : 'Add Testimonial',
    'breadcrumbs' => [['label' => 'Testimonials', 'url' => route('admin.testimonials.index')], ['label' => $isEdit ? 'Edit' : 'Create']],
])
    <form method="POST" action="{{ $action }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4 max-w-2xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Customer Name *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Location / Designation</label>
                <input type="text" name="location" value="{{ old('location', $testimonial->location) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Testimonial Content *</label>
            <textarea name="content" rows="4" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $testimonial->content) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Rating (1–5, optional)</label>
                <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Display Order</label>
                <input type="number" name="display_order" value="{{ old('display_order', $testimonial->display_order) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active)) class="rounded border-slate-300 text-[#062B59]">
                <span>Published (Active)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_demonstration" value="1" @checked(old('is_demonstration', $testimonial->is_demonstration)) class="rounded border-slate-300 text-[#062B59]">
                <span>Demonstration Content (Not shown as genuine review)</span>
            </label>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-5 py-2 text-sm font-semibold cursor-pointer">Save</button>
            <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-slate-600 py-2">Cancel</a>
        </div>
    </form>
@endcomponent

@php
    $isEdit = $category->exists;
    $action = $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store');
@endphp

@component('admin.layouts.app', [
    'title' => ($isEdit ? 'Edit Category' : 'Add Category').' — ROBOTIC INDIA Admin',
    'heading' => $isEdit ? 'Edit: '.$category->name : 'Add Category',
    'breadcrumbs' => [['label' => 'Categories', 'url' => route('admin.categories.index')], ['label' => $isEdit ? 'Edit' : 'Create']],
])
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-5 max-w-3xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Display Order</label>
                <input type="number" name="display_order" value="{{ old('display_order', $category->display_order) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Category Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $category->seo_title) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">SEO Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $category->seo_description) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded border-slate-300 text-[#062B59]">
            <span>Active</span>
        </label>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-5 py-2 text-sm font-semibold cursor-pointer">Save Category</button>
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-slate-600 py-2">Cancel</a>
        </div>
    </form>
@endcomponent

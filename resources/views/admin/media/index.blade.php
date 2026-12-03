@component('admin.layouts.app', [
    'title' => 'Media Library — ROBOTIC INDIA Admin',
    'heading' => 'Media Library',
    'breadcrumbs' => [['label' => 'Media Library']],
])
    <div class="bg-white rounded-[4px] border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-[#111318] mb-3">Upload New Image</h2>
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Image File (JPG/PNG/WebP, max 5MB) *</label>
                <input type="file" name="file" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Title</label>
                <input type="text" name="title" placeholder="Optional title" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Folder</label>
                <input type="text" name="folder" value="general" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
            </div>
            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Upload &amp; Optimize</button>
        </form>
    </div>

    <div class="bg-white rounded-[4px] border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search media..." class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
            <select name="folder" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                <option value="">All Folders</option>
                @foreach ($folders as $folder)
                    <option value="{{ $folder }}" @selected(request('folder') === $folder)>{{ $folder }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-[4px] bg-slate-100 px-3 py-1.5 text-xs font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @forelse ($mediaItems as $item)
            <div class="bg-white rounded-[4px] border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div class="aspect-square bg-[#F7F8FA] overflow-hidden">
                    <img src="{{ $item->publicUrl() }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full h-full object-cover">
                </div>
                <div class="p-3 space-y-1.5 text-xs">
                    <p class="font-bold text-[#111318] truncate" title="{{ $item->title }}">{{ $item->title }}</p>
                    <p class="text-[10px] text-slate-500">{{ $item->width }}×{{ $item->height }} · {{ number_format($item->size_bytes / 1024, 1) }} KB</p>
                    <input type="text" readonly value="storage/{{ $item->webp_path ?: $item->file_path }}" onclick="this.select()" class="w-full rounded bg-slate-50 border border-slate-200 px-2 py-1 text-[10px] text-slate-600">
                    <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this media file?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-[4px] border border-slate-200 p-8 text-center text-sm text-slate-500">
                No uploaded media items yet.
            </div>
        @endforelse
    </div>

    {{ $mediaItems->links() }}
@endcomponent

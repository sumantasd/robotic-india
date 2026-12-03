@component('admin.layouts.app', [
    'title' => $enquiry->enquiry_code.' — Enquiry CRM',
    'heading' => 'Enquiry: '.$enquiry->enquiry_code,
    'breadcrumbs' => [['label' => 'Enquiry CRM', 'url' => route('admin.enquiries.index')], ['label' => $enquiry->enquiry_code]],
])
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#D6A529]">{{ \App\Models\Enquiry::TYPES[$enquiry->enquiry_type] ?? $enquiry->enquiry_type }}</p>
                        <h2 class="text-xl font-bold text-[#111318]">{{ $enquiry->customer_name }}</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="tel:{{ preg_replace('/\s+/', '', $enquiry->phone) }}" class="rounded-[4px] bg-[#062B59] text-white px-3.5 py-2 text-xs font-semibold">Call {{ $enquiry->phone }}</a>
                        @if ($enquiry->email)
                            <a href="mailto:{{ $enquiry->email }}" class="rounded-[4px] border border-slate-300 px-3.5 py-2 text-xs font-semibold text-[#062B59]">Email</a>
                        @endif
                    </div>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div><dt class="text-slate-500 font-semibold">Phone</dt><dd class="font-bold text-[#111318] mt-0.5">{{ $enquiry->phone }}</dd></div>
                    <div><dt class="text-slate-500 font-semibold">Email</dt><dd class="text-[#111318] mt-0.5">{{ $enquiry->email ?: '—' }}</dd></div>
                    <div><dt class="text-slate-500 font-semibold">Location</dt><dd class="text-[#111318] mt-0.5">{{ collect([$enquiry->city, $enquiry->state, $enquiry->pin_code])->filter()->join(', ') ?: '—' }}</dd></div>
                    <div><dt class="text-slate-500 font-semibold">Product</dt><dd class="font-semibold text-[#0757A6] mt-0.5">{{ $enquiry->product?->name ?? $enquiry->product_reference ?? '—' }}</dd></div>
                    @if ($enquiry->business_name)
                        <div><dt class="text-slate-500 font-semibold">Business</dt><dd class="text-[#111318] mt-0.5">{{ $enquiry->business_name }} ({{ $enquiry->business_type }})</dd></div>
                    @endif
                    <div><dt class="text-slate-500 font-semibold">Submitted</dt><dd class="text-[#111318] mt-0.5">{{ $enquiry->created_at?->format('d M Y, h:i A') }}</dd></div>
                </dl>

                <div class="pt-3 border-t border-slate-100">
                    <p class="text-xs font-semibold text-slate-500 mb-1">Subject &amp; Message</p>
                    @if ($enquiry->subject)
                        <p class="text-sm font-bold text-[#111318] mb-1">{{ $enquiry->subject }}</p>
                    @endif
                    <p class="text-sm text-slate-700 whitespace-pre-line">{{ $enquiry->message ?: 'No message provided.' }}</p>
                </div>
            </div>

            {{-- Internal Notes --}}
            <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
                <h3 class="text-sm font-bold text-[#111318]">Internal Notes</h3>
                <form method="POST" action="{{ route('admin.enquiries.notes.store', $enquiry) }}" class="space-y-3">
                    @csrf
                    <textarea name="note" rows="2" required placeholder="Add internal follow-up note..." class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <button type="submit" class="rounded-[4px] bg-[#062B59] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Add Note</button>
                </form>
                <div class="divide-y divide-slate-100">
                    @forelse ($enquiry->notes as $note)
                        <div class="py-3 text-xs">
                            <p class="text-[#111318]">{{ $note->note }}</p>
                            <p class="text-slate-400 mt-1">{{ $note->user?->name ?? 'System' }} · {{ $note->created_at?->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-xs text-slate-500">No internal notes yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
                @csrf @method('PUT')
                <h3 class="text-sm font-bold text-[#111318]">Update CRM Status &amp; Assignment</h3>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                        @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($enquiry->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Assign To</label>
                    <select name="assigned_user_id" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Unassigned</option>
                        @foreach ($admins as $adm)
                            <option value="{{ $adm->id }}" @selected($enquiry->assigned_user_id == $adm->id)>{{ $adm->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Follow-up Date</label>
                    <input type="date" name="follow_up_date" value="{{ old('follow_up_date', $enquiry->follow_up_date?->format('Y-m-d')) }}" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Follow-up Reminder</label>
                    <input type="text" name="follow_up_reminder" value="{{ old('follow_up_reminder', $enquiry->follow_up_reminder) }}" placeholder="e.g., Call back at 4 PM" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Change Remarks</label>
                    <input type="text" name="remarks" placeholder="Optional reason for status change" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-sm">
                </div>

                <button type="submit" class="w-full rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider cursor-pointer">Save CRM Update</button>
            </form>

            <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-3">
                <h3 class="text-sm font-bold text-[#111318]">Status History</h3>
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach ($enquiry->statusHistories as $hist)
                        <div class="py-2.5">
                            <p class="font-semibold text-[#062B59]">
                                {{ $hist->from_status ? (\App\Models\Enquiry::STATUSES[$hist->from_status] ?? $hist->from_status).' → ' : '' }}
                                {{ \App\Models\Enquiry::STATUSES[$hist->to_status] ?? $hist->to_status }}
                            </p>
                            <p class="text-slate-600">{{ $hist->remarks }}</p>
                            <p class="text-slate-400 mt-0.5">{{ $hist->user?->name ?? 'System' }} · {{ $hist->created_at?->format('d M Y, h:i A') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endcomponent

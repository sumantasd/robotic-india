<section class="bg-[#062B59] text-white py-14 border-t border-[#D6A529]/25">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#F1D477]">Stay Updated</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Updates from ROBOTIC INDIA</h2>
                <p class="mt-2 text-sm text-slate-300">
                    Receive product announcements, kitchen care guides, and dealer network updates directly in your inbox.
                </p>
            </div>

            <div class="w-full lg:w-auto lg:min-w-[420px]">
                @if (session('newsletter_success'))
                    <div class="mb-3 rounded-xl bg-emerald-500/20 border border-emerald-400/40 px-4 py-2.5 text-xs text-emerald-100">
                        {{ session('newsletter_success') }}
                    </div>
                @endif

                @if ($errors->has('newsletter_email') || $errors->has('newsletter_error'))
                    <div class="mb-3 rounded-xl bg-red-500/20 border border-red-400/40 px-4 py-2.5 text-xs text-red-100">
                        {{ $errors->first('newsletter_email') ?: $errors->first('newsletter_error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('forms.newsletter') }}" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>
                    <label for="newsletter_email" class="sr-only">Email address</label>
                    <input
                        id="newsletter_email"
                        name="newsletter_email"
                        type="email"
                        required
                        placeholder="Enter your email address"
                        class="flex-1 rounded-full bg-white/10 border border-white/20 px-5 py-3 text-sm text-white placeholder:text-slate-300 focus:border-[#F1D477] focus:outline-none focus:ring-2 focus:ring-[#F1D477]/30"
                    >
                    <button type="submit" class="rounded-full bg-[#D6A529] hover:bg-[#F1D477] text-[#031C3D] font-bold px-6 py-3 text-sm transition-colors cursor-pointer shrink-0">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

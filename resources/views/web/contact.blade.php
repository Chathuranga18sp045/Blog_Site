@extends('layouts.web.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with the Vampior Designs team. We\'d love to hear from you!')

@section('content')
<!-- =========================
     HERO — Calm, Image Background + Dark Overlay
========================= -->
<section class="relative overflow-hidden">
  <!-- background image (replace with your asset if needed) -->
  <div class="absolute inset-0 bg-cover bg-center"
       style="background-image: url('https://www.shutterstock.com/image-photo/close-businessman-using-laptop-typing-600nw-1714665748.jpg');"></div>
  <!-- dark overlay -->
  <div class="absolute inset-0 bg-black/60"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-white">
    <div class="max-w-3xl">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 ring-1 ring-white/15 text-sm backdrop-blur">
        <span class="inline-block h-2 w-2 rounded-full bg-emerald-300"></span>
        Support is online
      </span>
      <h1 class="mt-5 text-4xl md:text-5xl font-bold leading-tight">
        We’re here to help—calmly and quickly
      </h1>
      <p class="mt-4 text-white/85 text-lg">
        Send your question, idea, or issue. Our team usually replies within 24 hours.
      </p>

      <!-- caption-like quick intents (no extra routes, use #) -->
      <div class="mt-8 flex flex-wrap gap-2">
        <a href="#" class="px-3 py-1.5 text-sm rounded-full bg-white/10 hover:bg-white/15 ring-1 ring-white/15 transition">General</a>
        <a href="#" class="px-3 py-1.5 text-sm rounded-full bg-white/10 hover:bg-white/15 ring-1 ring-white/15 transition">Technical</a>
        <a href="#" class="px-3 py-1.5 text-sm rounded-full bg-white/10 hover:bg-white/15 ring-1 ring-white/15 transition">Feature</a>
        <a href="#" class="px-3 py-1.5 text-sm rounded-full bg-white/10 hover:bg-white/15 ring-1 ring-white/15 transition">Partnership</a>
      </div>
    </div>
  </div>
</section>

<!-- =========================
     CONTENT
========================= -->
<div class="relative -mt-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

      <!-- ========== FORM (subtle, calm colors) -->
      <div class="xl:col-span-2">
        <div class="bg-white dark:bg-gray-900/80 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-lg p-6 sm:p-8">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Send us a message</h2>
            <div class="text-xs text-gray-500 dark:text-gray-400">Avg. reply: <span class="font-medium">~24h</span> • Mon–Fri</div>
          </div>

          @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-lg">
              <div class="flex items-center">
                <svg class="w-5 h-5 text-emerald-700 dark:text-emerald-300 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
              </div>
            </div>
          @endif

          @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 rounded-lg">
              <div class="flex items-start">
                <svg class="w-5 h-5 text-rose-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-2.5L13.73 4c-.77-.83-1.96-.83-2.73 0L3.2 16.5c-.77.83.19 2.5 1.73 2.5z"/>
                </svg>
                <div>
                  <p class="text-rose-800 dark:text-rose-200 font-medium mb-2">Please fix the following:</p>
                  <ul class="list-disc list-inside text-sm text-rose-700 dark:text-rose-300 space-y-1">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          @endif

          <form action="{{ route('contact.submit') }}" method="POST" enctype="multipart/form-data"
                x-data="contactForm()" x-init="init()" class="space-y-6">
            @csrf

            <!-- Honeypot -->
            <input type="text" name="company" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <!-- Name -->
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full name</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                  </span>
                  <input type="text" name="name" id="name" value="{{ old('name') }}"
                         class="block w-full pl-10 pr-3 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-slate-400"
                         placeholder="Jane Doe" required>
                </div>
              </div>

              <!-- Email -->
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                  </span>
                  <input type="email" name="email" id="email" value="{{ old('email') }}"
                         class="block w-full pl-10 pr-3 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-slate-400"
                         placeholder="jane@example.com" required>
                </div>
              </div>
            </div>

            <!-- Subject (with calm quick chips just for UX hint) -->
            <div>
              <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
              <select name="subject" id="subject" x-model="subject"
                      class="block w-full px-3 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-400"
                      required>
                <option value="">Select a subject</option>
                <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                <option value="Technical Support" {{ old('subject') == 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                <option value="Feature Request" {{ old('subject') == 'Feature Request' ? 'selected' : '' }}>Feature Request</option>
                <option value="Bug Report" {{ old('subject') == 'Bug Report' ? 'selected' : '' }}>Bug Report</option>
                <option value="Content Issues" {{ old('subject') == 'Content Issues' ? 'selected' : '' }}>Content Issues</option>
                <option value="Partnership" {{ old('subject') == 'Partnership' ? 'selected' : '' }}>Partnership Opportunity</option>
                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
              </select>

              <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" @click="subject='Technical Support'"
                        class="text-xs px-3 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700">
                  Technical
                </button>
                <button type="button" @click="subject='Feature Request'"
                        class="text-xs px-3 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700">
                  Feature
                </button>
                <button type="button" @click="subject='Partnership'"
                        class="text-xs px-3 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700">
                  Partnership
                </button>
              </div>
            </div>

            <!-- Message -->
            <div>
              <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
              <textarea name="message" id="message" rows="6" x-model="message" @input="countChars()" maxlength="2000"
                        class="block w-full px-3 py-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-slate-400 resize-y"
                        placeholder="Tell us more about your inquiry..." required>{{ old('message') }}</textarea>
              <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 flex items-center justify-between">
                <span>Include links or steps if reporting a bug.</span>
                <span x-text="`${chars}/2000`"></span>
              </div>
            </div>

            <!-- Attachment -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Attachment <span class="text-gray-400">(optional)</span></label>
              <input type="file" name="attachment" accept=".png,.jpg,.jpeg,.pdf"
                     class="block w-full text-sm file:mr-4 file:rounded-md file:border-0 file:bg-slate-800 file:px-4 file:py-2 file:text-white hover:file:bg-slate-700 dark:file:bg-slate-700 dark:hover:file:bg-slate-600
                            border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800">
              <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Max 5MB. PNG/JPG/PDF.</p>
            </div>

            <!-- Consent -->
            <div class="space-y-3">
              <label class="flex items-start gap-3">
                <input type="checkbox" name="agree" required class="mt-1 h-4 w-4 rounded border-gray-300 text-slate-700 focus:ring-slate-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">
                  I agree to the processing of my information according to the <a href="#" class="underline hover:no-underline">Privacy Policy</a>.
                </span>
              </label>
              <label class="flex items-start gap-3">
                <input type="checkbox" name="subscribe" class="mt-1 h-4 w-4 rounded border-gray-300 text-slate-700 focus:ring-slate-500">
                <span class="text-sm text-gray-700 dark:text-gray-300">
                  Keep me updated about new posts and features.
                </span>
              </label>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full rounded-lg bg-slate-900 text-white font-semibold py-3 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-700">
              Send message
            </button>
          </form>
        </div>

        <!-- Calm CTA -->
        <div class="mt-8 rounded-xl p-6 bg-white dark:bg-gray-900/80 border border-gray-100 dark:border-gray-800 shadow-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Looking for quick tips?</h3>
            <p class="text-gray-600 dark:text-gray-300">Browse our latest posts or say hi on socials.</p>
          </div>
          <div class="flex flex-wrap gap-3">
            <a href="#" class="px-4 py-2 rounded-md bg-slate-900 text-white hover:bg-slate-800 transition">Read the blog</a>
            <a href="#" class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Join community</a>
          </div>
        </div>
      </div>

      <!-- ========== RIGHT COLUMN (Contact info, FAQ, Social) -->
      <div class="space-y-8">
        <div class="bg-white dark:bg-gray-900/80 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-lg p-6 sm:p-8">
          <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Contact information</h2>

          <div class="space-y-6">
            <!-- Email -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-10 h-10 rounded-md bg-slate-900 text-white flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="text-base font-medium text-gray-900 dark:text-white">Email us</h3>
                <p class="text-gray-600 dark:text-gray-300"><a href="mailto:hello@vampiordesigns.com" class="hover:underline">hello@vampiordesigns.com</a></p>
                <p class="text-gray-600 dark:text-gray-300"><a href="mailto:support@vampiordesigns.com" class="hover:underline">support@vampiordesigns.com</a></p>
              </div>
            </div>

            <!-- Response Time -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-10 h-10 rounded-md bg-slate-700 text-white flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="text-base font-medium text-gray-900 dark:text-white">Response time</h3>
                <p class="text-gray-600 dark:text-gray-300">Within 24 hours</p>
                <p class="text-gray-600 dark:text-gray-300">Mon–Fri, 9AM–6PM PST</p>
              </div>
            </div>

            <!-- Community -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-10 h-10 rounded-md bg-slate-600 text-white flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="text-base font-medium text-gray-900 dark:text-white">Join our community</h3>
                <p class="text-gray-600 dark:text-gray-300">Connect with writers & readers</p>
                <a href="#" class="text-slate-900 dark:text-gray-200 hover:underline font-medium">Create your account →</a>
              </div>
            </div>
          </div>

          <!-- Social (hash links) -->
          <div class="mt-8 flex gap-3">
            <a href="#" class="p-3 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition" aria-label="Twitter">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.6c-.9.4-1.8.7-2.8.8 1-.6 1.8-1.6 2.2-2.7-1 .6-2 .9-3.1 1.1-.9-1-2.2-1.6-3.6-1.6-3.2 0-5.5 3-4.8 6-4.1-.2-7.7-2.2-10.2-5.1-1.3 2.2-.7 5.1 1.5 6.6-.8 0-1.6-.2-2.3-.6 0 2.3 1.6 4.4 4 4.9-.7.2-1.5.2-2.2.1.6 2 2.4 3.4 4.6 3.5-2.1 1.6-4.7 2.3-7.3 2 2.2 1.4 4.8 2.2 7.6 2.2 9.1 0 14.3-7.7 14-14.6.9-.7 1.8-1.6 2.5-2.6z"/></svg>
            </a>
            <a href="#" class="p-3 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition" aria-label="GitHub">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.48 2 2 6.58 2 12.24c0 4.5 2.86 8.31 6.84 9.54.5.09.68-.22.68-.48 0-.24-.01-.87-.02-1.7-2.78.6-3.37-1.35-3.37-1.35-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.53 2.34 1.09 2.91.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.95 0-1.09.39-1.99 1.03-2.69-.1-.26-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03.81-.23 1.67-.34 2.54-.34.86 0 1.73.11 2.54.34 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.21 2.39.1 2.65.64.7 1.03 1.6 1.03 2.69 0 3.84-2.34 4.69-4.57 4.94.36.31.68.93.68 1.86 0 1.34-.01 2.42-.01 2.75 0 .27.18.58.68.48A10.02 10.02 0 0022 12.24C22 6.58 17.52 2 12 2z" clip-rule="evenodd"/></svg>
            </a>
            <a href="#" class="p-3 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition" aria-label="LinkedIn">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43A2.06 2.06 0 113.28 5.37 2.06 2.06 0 015.34 7.43zM7.12 20.45H3.55V9h3.57v11.45z"/></svg>
            </a>
          </div>
        </div>

        <!-- FAQ (calm accordion) -->
        <div x-data="{open: null}"
             class="bg-white dark:bg-gray-900/80 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-lg p-6 sm:p-8">
          <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">FAQ</h2>
          <template x-for="(item, idx) in [
            {q:'How do I start writing on Vampior Designs?', a:'Create an account to read. To write, request editor access—contact us via the form.'},
            {q:'Is it free to use?', a:'Yes. Reading, commenting, and engaging are free. Creator tools are rolling out soon.'},
            {q:'Can I import existing posts?', a:'Importer is coming soon. For now, paste your content into the editor when available.'},
            {q:'How to report inappropriate content?', a:'Choose “Content Issues” as the subject or email support@vampiordesigns.com.'}
          ]" :key="idx">
            <div class="border-t first:border-t-0 border-gray-200 dark:border-gray-800 py-3">
              <button class="w-full text-left flex items-center justify-between gap-4"
                      @click="open = open === idx ? null : idx">
                <span class="font-medium text-gray-900 dark:text-white" x-text="item.q"></span>
                <svg :class="open===idx ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <div x-show="open===idx" x-collapse class="mt-2 text-sm text-gray-600 dark:text-gray-300" x-text="item.a"></div>
            </div>
          </template>
        </div>

        <!-- Newsletter (hash only) -->
        <div class="bg-white dark:bg-gray-900/80 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-lg p-6 sm:p-8">
          <h3 class="text-lg font-medium text-gray-900 dark:text-white">Stay in the loop</h3>
          <p class="mt-1 text-gray-600 dark:text-gray-300">Get our latest posts and feature updates.</p>
          <form action="#" method="POST" class="mt-4 grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-3">
            <input name="email" type="email" required placeholder="you@example.com"
                   class="w-full rounded-md px-4 py-3 text-gray-900 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-slate-300">
            <button class="px-5 py-3 rounded-md bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
              Subscribe
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Alpine helpers -->
<script>
document.addEventListener('alpine:init', () => {
  window.contactForm = () => ({
    subject: @json(old('subject', '')),
    message: @json(old('message', '')),
    chars: 0,
    init() { this.countChars(); },
    countChars() { this.chars = (this.message || '').length; },
  });
});
</script>
@endsection

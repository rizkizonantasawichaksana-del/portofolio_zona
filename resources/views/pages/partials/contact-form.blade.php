<div id="contact-toast" class="mb-5 hidden rounded-xl border px-4 py-3 text-sm" role="status" aria-live="polite"></div>
<form id="contact-form" data-endpoint="{{ url('/api/portfolio/messages') }}" class="space-y-5" novalidate>
  <label class="block space-y-2">
    <span class="text-sm font-medium text-stone-200">Nama lengkap *</span>
    <input name="sender_name" type="text" required minlength="3" maxlength="100" autocomplete="name" class="w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white outline-none focus:border-amber-300 focus:ring-2 focus:ring-amber-300/30" />
    <span class="field-error text-sm text-rose-300" data-error-for="sender_name"></span>
  </label>
  <label class="block space-y-2">
    <span class="text-sm font-medium text-stone-200">Alamat email *</span>
    <input name="sender_email" type="email" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white outline-none focus:border-amber-300 focus:ring-2 focus:ring-amber-300/30" />
    <span class="field-error text-sm text-rose-300" data-error-for="sender_email"></span>
  </label>
  <label class="block space-y-2">
    <span class="text-sm font-medium text-stone-200">Subjek *</span>
    <input name="subject" type="text" required minlength="3" maxlength="150" class="w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white outline-none focus:border-amber-300 focus:ring-2 focus:ring-amber-300/30" />
    <span class="field-error text-sm text-rose-300" data-error-for="subject"></span>
  </label>
  <label class="block space-y-2">
    <span class="text-sm font-medium text-stone-200">Isi pesan *</span>
    <textarea name="body" rows="5" required minlength="10" maxlength="2000" class="w-full resize-y rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white outline-none focus:border-amber-300 focus:ring-2 focus:ring-amber-300/30"></textarea>
    <span class="field-error text-sm text-rose-300" data-error-for="body"></span>
  </label>
  <button id="contact-submit" type="submit" class="inline-flex items-center gap-2 rounded-full bg-amber-300 px-6 py-3 text-sm font-semibold text-stone-950 transition hover:-translate-y-0.5 hover:bg-amber-200 disabled:cursor-wait disabled:opacity-60">
    <span id="contact-submit-label">Kirim Pesan</span>
    <span id="contact-spinner" class="hidden h-4 w-4 animate-spin rounded-full border-2 border-stone-950/30 border-t-stone-950" aria-hidden="true"></span>
  </button>
</form>

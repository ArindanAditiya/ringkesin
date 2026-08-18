<section id="tab1" class="flex items-center justify-center tab-content w-full px-4 sm:px-0">
  <div class="w-full max-w-3xl bg-white rounded-3xl shadow-xl border border-gray-100 p-6 sm:p-10 space-y-8 -mt-4 z-10 relative">
    
    <!-- Title -->
    <div class="text-center">
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Buat Link Rapi</h2>
      <p class="text-gray-500 text-sm">Tempel link panjang Anda di bawah ini untuk menyingkatnya.</p>
    </div>

    <!-- Form -->
    <form action="{{ route('original.link.insert') }}" method="GET" class="space-y-6">
      @csrf
      
      <!-- Input Link -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <div class="relative flex-1">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="ri-link text-gray-400 text-lg"></i>
          </div>
          <input
            name="originalLink"
            type="url"
            required
            placeholder="https://contoh-link-panjang-anda.com/..."
            class="w-full pl-11 pr-4 py-4 bg-gray-50 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors text-gray-800"
          />
        </div>
        <button type="submit" class="sm:w-auto w-full px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-md shadow-blue-500/30 transition-all font-semibold flex justify-center items-center gap-2 cursor-pointer">
          <span>Singkat</span>
          <i class="ri-arrow-right-line"></i>
        </button>
      </div>

      <!-- Output Link -->
      @if (session()->has("shortLink"))
      <div class="pt-4 border-t border-gray-100 mt-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Hasil Link Anda:</label>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
          <div class="relative flex-1">
            <input
              type="text"
              readonly
              value="{{ session('shortLink') }}"
              class="w-full px-4 py-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500"
              id="shortlink"
            />
          </div>
          <button
            type="button"
            onclick="copy()"
            class="sm:w-auto w-full px-6 py-4 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl shadow-md shadow-emerald-500/30 transition-all font-semibold flex justify-center items-center gap-2 cursor-pointer"
            id="copyBtn"
          >
            <i class="ri-file-copy-line"></i>
            <span>Salin Link</span>
          </button>
        </div>
      </div>
      @endif
    </form>

    <!-- Toast Notification -->
    <div id="toast" class="hidden absolute top-4 right-4 sm:top-10 sm:right-10 animate-fade-in-up">
      <div class="bg-gray-900 text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-3">
        <div class="bg-emerald-500 rounded-full p-1">
          <i class="ri-check-line text-white"></i>
        </div>
        <span class="font-medium text-sm">Link berhasil disalin!</span>
      </div>
    </div>
    
  </div>
</section>

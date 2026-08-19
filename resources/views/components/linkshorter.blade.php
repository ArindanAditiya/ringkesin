<section id="tab1" class="flex items-center justify-center tab-content w-full px-4 sm:px-0">
  <div class="w-full max-w-3xl bg-white rounded-3xl shadow-xl border border-gray-100 p-5 sm:p-8 space-y-6 -mt-2 z-10 relative">
    
    <!-- Title -->
    <div class="text-center">
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Create Neat Links</h2>
      <p class="text-gray-500 text-sm">Paste your long link below to shorten it.</p>
    </div>

    <!-- Form -->
    <form action="{{ route('original.link.insert') }}" method="POST" class="space-y-4" 
    x-data="{
        loading: false,
        openResult: false,
        shortLink: null,
        history: [],
        currentPage: 1,
        perPage: 5,

        get paginatedHistory() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.history.slice(start, start + this.perPage);
        },

        get totalPages() {
            return Math.ceil(this.history.length / this.perPage) || 1;
        },

        async submit() {
            this.loading = true; 
            try {
                const formData = new FormData(this.$el);
                const response = await fetch(this.$el.action, {
                    method: this.$el.method,
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                
                const data = await response.json();
                
                if (data && data.short_link) {
                    this.shortLink = data;
                    this.openResult = true;

                    this.history.unshift(data);
                    this.currentPage = 1;

                    this.$el.querySelector('input[name=originalLink]').value = '';
                }
            } catch (error) {
                console.error('Submit error:', error);
            } finally {
                this.loading = false; 
            }
        }
    }" 
    @submit.prevent="submit">
    @csrf
    
    <!-- Input Link Utama -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <i class="ri-link text-gray-400 text-base"></i>
            </div>
            <input
                name="originalLink"
                required
                placeholder="youtube.com atau https://your-long-link-example.com/..."
                class="w-full pl-10 pr-3.5 py-3 text-sm bg-gray-50 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors text-gray-800"
            />
        </div>
        
        <!-- Tombol Submit Process / Shorten -->
        <button 
            type="submit" 
            :disabled="loading" 
            class="sm:w-auto w-full px-6 py-3 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-sm shadow-blue-500/20 transition-all font-medium flex justify-center items-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed">
            <span x-show="!loading" class="flex items-center gap-2">
                <span>Shorten</span>
                <i class="ri-arrow-right-line"></i>
            </span>

            <span x-show="loading" class="flex items-center gap-2" x-cloak>
                <span>Process</span>
                <i class="ri-loader-4-line animate-spin"></i>
            </span>
        </button>
    </div>

    <!-- Output Link Utama (Hasil Generate Terbaru) -->
    <div x-show="openResult" x-cloak class="pt-4 border-t border-gray-100 mt-4" x-data="{ copied: false }">
        <div class="mb-2 flex items-center gap-1.5 text-xs text-gray-400">
            <i class="ri-link text-gray-300"></i>
            <span class="font-medium whitespace-nowrap">Original:</span>
            <span class="truncate" :title="shortLink?.original_link" x-text="shortLink?.original_link"></span>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Your Short Link:</label>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <div class="relative flex-1">
                    <input
                        type="text"
                        readonly
                        :value="'{{ env('APP_URL') }}/' + shortLink?.short_link"
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-emerald-200 bg-emerald-50/70 text-emerald-800 font-medium focus:outline-none"
                    />
                </div>
                <button
                    type="button"
                    @click="navigator.clipboard.writeText('{{ env('APP_URL') }}/' + shortLink?.short_link); copied = true; setTimeout(() => copied = false, 2000)"
                    class="sm:w-auto w-full px-4 py-2.5 text-sm text-white rounded-lg shadow-sm transition-all font-medium flex justify-center items-center gap-1.5 cursor-pointer"
                    :class="copied ? 'bg-gray-800' : 'bg-emerald-500 hover:bg-emerald-600'"
                >
                    <i :class="copied ? 'ri-check-line' : 'ri-file-copy-line'"></i>
                    <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Section History Link -->
    <div x-show="history.length > 0" x-cloak class="pt-4 border-t border-gray-100 mt-6 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">History Link (<span x-text="history.length"></span>)</h3>
            <span class="text-xs text-gray-400" x-show="totalPages > 1">
                Hal <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
            </span>
        </div>

        <!-- Loop Item History -->
        <div class="space-y-2.5">
            <template x-for="(item, index) in paginatedHistory" :key="index">
                <div class="p-3 bg-gray-50/60 rounded-xl border border-gray-100 space-y-1.5" x-data="{ copied: false }">
                    <!-- Original Link Info -->
                    <div class="flex items-center gap-1.5 text-xs text-gray-400">
                        <i class="ri-link text-gray-300"></i>
                        <span class="font-medium whitespace-nowrap">Original:</span>
                        <span class="truncate" :title="item.original_link" x-text="item.original_link"></span>
                    </div>

                    <!-- Layout Input & Copy Button versi Compact -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative flex-1">
                            <input
                                type="text"
                                readonly
                                :value="'{{ env('APP_URL') }}/' + item.short_link"
                                class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-emerald-200 bg-emerald-50/70 text-emerald-800 font-medium focus:outline-none"
                            />
                        </div>
                        <button
                            type="button"
                            @click="navigator.clipboard.writeText('{{ env('APP_URL') }}/' + item.short_link); copied = true; setTimeout(() => copied = false, 2000)"
                            class="sm:w-auto w-full px-4 py-2.5 text-sm text-white rounded-lg shadow-sm transition-all font-medium flex justify-center items-center gap-1.5 cursor-pointer"
                            :class="copied ? 'bg-gray-800' : 'bg-emerald-500 hover:bg-emerald-600'"
                        >
                            <i :class="copied ? 'ri-check-line' : 'ri-file-copy-line'"></i>
                            <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Navigasi Paginasi Compact -->
        <div x-show="totalPages > 1" class="flex justify-between items-center pt-2">
            <button
                type="button"
                @click="if (currentPage > 1) currentPage--"
                :disabled="currentPage === 1"
                class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors flex items-center gap-1 cursor-pointer"
            >
                <i class="ri-arrow-left-s-line"></i> Prev
            </button>

            <!-- Nomor Halaman -->
            <div class="flex items-center gap-1">
                <template x-for="p in totalPages" :key="p">
                    <button
                        type="button"
                        @click="currentPage = p"
                        class="w-7 h-7 rounded-lg text-xs font-semibold flex items-center justify-center transition-colors cursor-pointer"
                        :class="currentPage === p ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'"
                        x-text="p"
                    ></button>
                </template>
            </div>

            <button
                type="button"
                @click="if (currentPage < totalPages) currentPage++"
                :disabled="currentPage === totalPages"
                class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors flex items-center gap-1 cursor-pointer"
            >
                Next <i class="ri-arrow-right-s-line"></i>
            </button>
        </div>
    </div>
</form>

    <!-- Toast Notification -->
    <div id="toast" class="hidden absolute top-4 right-4 sm:top-10 sm:right-10 animate-fade-in-up">
      <div class="bg-gray-900 text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-3">
        <div class="bg-emerald-500 rounded-full p-1">
          <i class="ri-check-line text-white"></i>
        </div>
        <span class="font-medium text-sm">Link successfully copied!</span>
      </div>
    </div>
    
  </div>
</section>

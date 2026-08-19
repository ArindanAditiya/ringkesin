<section id="tab2" class="flex items-center justify-center tab-content w-full px-4 sm:px-0"
    x-data="{
        urlInput: '',
        loading: false,
        openResult: false,
        currentLink: '',
        currentQrUrl: '',
        history: [],
        currentPage: 1,
        perPage: 6,

        get paginatedHistory() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.history.slice(start, start + this.perPage);
        },

        get totalPages() {
            return Math.ceil(this.history.length / this.perPage) || 1;
        },

        // Helper untuk membuat string acak 10 karakter
        generateRandomName(length = 10) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result + '.jpg';
        },

        formatUrl(url) {
            let trimmed = url.trim();
            if (!/^https?:\/\//i.test(trimmed)) {
                trimmed = 'https://' + trimmed;
            }
            return trimmed;
        },

        generateQr() {
            if (!this.urlInput.trim()) return;
            
            this.loading = true;
            
            setTimeout(() => {
                const formattedLink = this.formatUrl(this.urlInput);
                const encoded = encodeURIComponent(formattedLink);
                const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?data=${encoded}&size=400x400&margin=10&format=jpeg`;

                this.currentLink = formattedLink;
                this.currentQrUrl = qrUrl;
                this.openResult = true;

                this.history.unshift({
                    link: formattedLink,
                    qrUrl: qrUrl
                });

                this.currentPage = 1;
                this.urlInput = '';
                this.loading = false;
            }, 400);
        },

        async downloadJpg(qrUrl) {
            // Generasi nama acak 10 karakter
            const filename = this.generateRandomName(10);

            try {
                const response = await fetch(qrUrl);
                const blob = await response.blob();
                const blobUrl = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = blobUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(blobUrl);
            } catch (e) {
                window.open(qrUrl, '_blank');
            }
        }
    }"
>
  <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-gray-100 p-5 sm:p-8 -mt-2 z-10 relative">
    
    <!-- Input Section & Live Result Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
      
      <!-- Input Section -->
      <div class="flex flex-col space-y-5">
        <div>
          <h2 class="text-xl font-bold text-gray-900 mb-1">Convert Link to QR Code</h2>
          <p class="text-gray-500 text-xs">Create a custom QR code from your link and download it easily.</p>
        </div>

        <form @submit.prevent="generateQr()" class="space-y-3">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
              <i class="ri-link text-gray-400 text-base"></i>
            </div>
            <input
              type="text"
              x-model="urlInput"
              required
              placeholder="youtube.com atau https://example-link.com/..."
              class="w-full pl-10 pr-3.5 py-3 text-sm bg-gray-50 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors text-gray-800"
            />
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-sm shadow-blue-500/20 transition-all text-sm font-medium flex justify-center items-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
          >
            <span x-show="!loading" class="flex items-center gap-2">
              <span>Generate QR Code</span>
              <i class="ri-qr-code-line"></i>
            </span>

            <span x-show="loading" class="flex items-center gap-2" x-cloak>
              <span>Process</span>
              <i class="ri-loader-4-line animate-spin"></i>
            </span>
          </button>
        </form>
      </div>

      <!-- QR Preview & Download -->
      <div class="flex flex-col items-center justify-center p-5 bg-gray-50/70 rounded-2xl border border-gray-100 min-h-[220px]">
        
        <div x-show="!openResult" class="text-center py-6 text-gray-400 space-y-2">
          <i class="ri-qr-code-line text-4xl text-gray-300"></i>
          <p class="text-xs">Masukkan link di samping untuk membuat QR Code</p>
        </div>

        <div x-show="openResult" x-cloak class="flex flex-col items-center w-full space-y-4">
          <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-200">
            <img
              :src="currentQrUrl"
              alt="QR Code Preview"
              class="w-36 h-36 object-contain"
            />
          </div>

          <div class="w-full text-center">
             <p class="text-xs text-gray-400 truncate mb-3 px-2" :title="currentLink" x-text="currentLink"></p>
             <button
                type="button"
                @click="downloadJpg(currentQrUrl)"
                class="w-full px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg shadow-sm transition-all text-sm font-medium flex justify-center items-center gap-2 cursor-pointer"
             >
                <i class="ri-download-2-line"></i>
                <span>Download JPG</span>
             </button>
          </div>
        </div>

      </div>

    </div>

    <!-- History Grid Section -->
    <div x-show="history.length > 0" x-cloak class="pt-6 border-t border-gray-100 mt-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">History QR Code (<span x-text="history.length"></span>)</h3>
            <span class="text-xs text-gray-400" x-show="totalPages > 1">
                Hal <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <template x-for="(item, index) in paginatedHistory" :key="index">
                <div class="p-3 bg-gray-50/60 rounded-xl border border-gray-100 flex flex-col items-center space-y-2.5">
                    <div class="bg-white p-2 rounded-lg border border-gray-100 shadow-2xs">
                        <img :src="item.qrUrl" class="w-24 h-24 object-contain" />
                    </div>
                    
                    <div class="w-full text-center space-y-2">
                        <p class="text-xs text-gray-400 truncate px-1" :title="item.link" x-text="item.link"></p>
                        <button
                            type="button"
                            @click="downloadJpg(item.qrUrl)"
                            class="w-full px-3 py-1.5 bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 rounded-lg text-xs font-medium flex justify-center items-center gap-1.5 transition-colors cursor-pointer"
                        >
                            <i class="ri-download-2-line text-emerald-600"></i>
                            <span>Download JPG</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Paginasi -->
        <div x-show="totalPages > 1" class="flex justify-between items-center pt-2">
            <button
                type="button"
                @click="if (currentPage > 1) currentPage--"
                :disabled="currentPage === 1"
                class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors flex items-center gap-1 cursor-pointer"
            >
                <i class="ri-arrow-left-s-line"></i> Prev
            </button>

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

  </div>
</section>
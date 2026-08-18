<section id="tab2" class="flex items-center justify-center tab-content hidden w-full px-4 sm:px-0">
  <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-gray-100 p-6 sm:p-10 -mt-4 z-10 relative">
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
      
      <!-- Input Section -->
      <div class="flex flex-col space-y-6">
        <div>
          <h2 class="text-2xl font-bold text-gray-900 mb-2">Ubah Link Jadi QR Code</h2>
          <p class="text-gray-500 text-sm">Buat QR code kustom dari link panjang Anda dan unduh dengan mudah.</p>
        </div>

        <div class="space-y-4">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <i class="ri-link text-gray-400 text-lg"></i>
            </div>
            <input
              type="url"
              id="qr-input"
              placeholder="https://contoh-link.com/..."
              class="w-full pl-11 pr-4 py-4 bg-gray-50 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-colors text-gray-800"
            />
          </div>

          <button
            id="generate-qr-btn"
            type="button"
            class="w-full px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-md shadow-blue-500/30 transition-all font-semibold flex justify-center items-center gap-2 cursor-pointer"
          >
            <span>Generate QR Code</span>
            <i class="ri-qr-code-line"></i>
          </button>
        </div>
      </div>

      <!-- QR Preview & Download -->
      <div class="flex flex-col items-center justify-center p-6 bg-gray-50 rounded-2xl border border-gray-100">
        
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-6">
          <img
            id="qrcode"
            src="https://api.qrserver.com/v1/create-qr-code/?data=https://ringkesin.com&size=200x200&margin=10"
            alt="QR Code Preview"
            class="w-48 h-48 object-contain transition-all duration-300"
          />
        </div>

        <div class="flex flex-col sm:flex-row w-full gap-3">
          <a
            id="download-png"
            href="#"
            download="qrcode.png"
            class="flex-1 px-4 py-3 bg-white border border-gray-200 hover:bg-gray-100 text-gray-800 rounded-xl shadow-sm transition-all font-medium flex justify-center items-center gap-2 text-sm"
          >
            <i class="ri-image-line text-lg"></i>
            <span>PNG</span>
          </a>
          <a
            id="download-jpg"
            href="#"
            download="qrcode.jpg"
            class="flex-1 px-4 py-3 bg-white border border-gray-200 hover:bg-gray-100 text-gray-800 rounded-xl shadow-sm transition-all font-medium flex justify-center items-center gap-2 text-sm"
          >
            <i class="ri-image-2-line text-lg"></i>
            <span>JPG</span>
          </a>
        </div>
        
      </div>
      
    </div>
  </div>
</section>

<script>
  // Script untuk handle QR generation (bisa digabung ke ui-script.js nanti, disematkan di sini agar context file-nya jelas)
  document.addEventListener('DOMContentLoaded', function() {
    const qrInput = document.getElementById('qr-input');
    const generateBtn = document.getElementById('generate-qr-btn');
    const qrImg = document.getElementById('qrcode');
    const downloadPng = document.getElementById('download-png');
    const downloadJpg = document.getElementById('download-jpg');

    if(generateBtn && qrInput && qrImg) {
      generateBtn.addEventListener('click', function() {
        const url = qrInput.value.trim();
        if(url) {
          const encoded = encodeURIComponent(url);
          const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?data=${encoded}&size=400x400&margin=10`;
          qrImg.src = qrUrl;
          
          // Update download links
          downloadPng.href = qrUrl;
          downloadJpg.href = qrUrl + '&format=jpeg';
          
          // Visual feedback
          generateBtn.innerHTML = '<span>Berhasil!</span> <i class="ri-check-line"></i>';
          generateBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'shadow-blue-500/30');
          generateBtn.classList.add('bg-emerald-500', 'hover:bg-emerald-600', 'shadow-emerald-500/30');
          
          setTimeout(() => {
            generateBtn.innerHTML = '<span>Generate QR Code</span> <i class="ri-qr-code-line"></i>';
            generateBtn.classList.remove('bg-emerald-500', 'hover:bg-emerald-600', 'shadow-emerald-500/30');
            generateBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'shadow-blue-500/30');
          }, 2000);
        }
      });
      
      // Auto generate on Enter
      qrInput.addEventListener('keypress', function(e) {
        if(e.key === 'Enter') {
          e.preventDefault();
          generateBtn.click();
        }
      });
    }
  });
</script>
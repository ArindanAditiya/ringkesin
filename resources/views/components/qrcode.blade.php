<section
      id="tab2"
      class="flex items-center justify-center tab-content hidden mb-4"
    >
      <div
        class="w-full max-w-3xl bg-white rounded-2xl shadow-lg p-8 grid grid-cols-1 md:grid-cols-2 gap-6"
      >
        <!-- Input Form -->
        <div class="flex flex-col justify-center">
          <h2
            class="text-xl font-bold text-blue-600 mb-4 text-center md:text-left"
          >
            Ubah Link Anda Jadi QR Code
          </h2>

          <input
            type="text"
            placeholder="Input Your Link"
            class="w-full px-4 py-3 rounded-lg border border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500 mb-4"
          />

          <button
            class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg shadow-md flex items-center justify-center space-x-2 cursor-pointer"
          >
            <span>Generate QR Code</span>
            <i class="ri-send-plane-fill"></i>
          </button>
        </div>

        <!-- QR Code + Download -->
        <div class="flex flex-col items-center justify-center space-y-4">
          <!-- QR Code -->
          <div class="p-4 border rounded-lg shadow-md bg-gray-50">
            <img
              id="qrcode"
              src="https://api.qrserver.com/v1/create-qr-code/?data=https://yourlink.com&size=150x150"
              alt="QR Code"
              class="w-40 h-40"
            />
          </div>

          <!-- Buttons -->
          <div class="flex space-x-3">
            <button
              class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow-md"
            >
              Download PNG
            </button>
            <button
              class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg shadow-md"
            >
              Download JPG
            </button>
          </div>
        </div>
      </div>
    </section>
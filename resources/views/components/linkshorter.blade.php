<section id="tab1" class="flex items-center justify-center tab-content">
      <div
        class="w-full max-w-2xl bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-8 space-y-6"
      >
        <!-- title -->
        <h1 class="text-2xl font-bold text-center text-blue-600">
          Buat Link Rapi dalam Hitungan Detik
        </h1>
        <!-- input link -->
        <form action="{{ route("original.link.insert") }}">
          @csrf
          <div class="flex items-center space-x-2 mb-4">
            <input
              {{-- value={{ old("originalLink") }} --}}
              name="originalLink"
              type="text"
              placeholder="Input Your Link"
              class="flex-1 w-full px-4 py-3 rounded-xl border border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <button class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-xl shadow-md cursor-pointer">
              <i class="ri-send-plane-fill"></i>
            </button>
          </div>
        

          <!-- output link -->
          <div class="flex items-center space-x-2">
            @if (session()->has("shortLink"))
              <input
              type="text"
              readonly
              value={{ session('shortLink') }}
              class="flex-1 w-full px-4 py-3 rounded-xl border border-green-300 bg-green-50 text-green-700 font-medium"
              id="shortlink"
            />
            <span
              onclick="copy()"
              class="p-2 bg-green-500 hover:bg-green-600 text-white rounded-xl shadow-md cursor-pointer"
              id="copyBtn"
            >
              <i class="ri-file-copy-line"></i>
            </span>
            @endif
          </div>
        </form>

        <!-- Toast Notification (posisi di atas input link) -->
        <div id="toast" class="hidden">
          <div
            class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md flex items-center space-x-2"
          >
            <i class="ri-check-line text-xl"></i>
            <span>Link berhasil dicopy!</span>
          </div>
        </div>
      </div>
    </section>

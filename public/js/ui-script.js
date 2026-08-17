const copyBtn = document.getElementById("copyBtn");
const shortLink = document.getElementById("shortlink");
const toast = document.getElementById("toast");

function copy() {
    // Copy ke clipboard
    shortLink.select();
    shortLink.setSelectionRange(0, 99999); // For mobile devices

    if (navigator.clipboard && navigator.clipboard.writeText) {
        // Cara modern (browser baru + secure context)
        navigator.clipboard.writeText(shortLink.value).catch((err) => {
            console.error("Clipboard API gagal:", err);
        });
    } else {
        //cara lama yang tidak disarankan tapi jalan di semua environment
        document.execCommand("copy");
    }

    // Ganti icon tombol jadi centang ✅
    copyBtn.innerHTML = '<i class="ri-check-line"></i>';

    // Tampilkan toast
    toast.classList.remove("hidden");

    // Setelah 2 detik, sembunyikan lagi
    setTimeout(() => {
        toast.classList.add("hidden");
        copyBtn.innerHTML = '<i class="ri-file-copy-line"></i>'; // kembalikan icon
    }, 2000);
}

//   Menu tab
// --- TABS ---
const tabBtns = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

function showTab(id) {
    // Sembunyikan semua konten
    tabContents.forEach((el) => el.classList.add("hidden"));
    // Tampilkan target
    document.getElementById(id).classList.remove("hidden");

    // (Opsional) gaya aktif di header tab
    tabBtns.forEach((b) =>
        b.classList.remove("text-blue-700", "border-b-2", "border-blue-700")
    );
    tabBtns.forEach((b) => b.classList.add("text-gray-600"));
    const activeBtn = document.querySelector(`.tab-btn[data-tab="${id}"]`);
    if (activeBtn) {
        activeBtn.classList.remove("text-gray-600");
        activeBtn.classList.add(
            "text-blue-700",
            "border-b-2",
            "border-blue-700",
            "p-2"
        );
    }
}

// Klik tab
tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => showTab(btn.dataset.tab));
});

// Tab default saat load
showTab("tab1");

console.log("tes");

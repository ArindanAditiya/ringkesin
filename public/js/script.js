const copyBtn = document.getElementById("copyBtn");
const shortInput = document.getElementById("shortlink");
const toast = document.getElementById("toast");

copyBtn.addEventListener("click", () => {
    // Copy ke clipboard
    navigator.clipboard.writeText(shortInput.value);

    // Ganti icon tombol jadi centang ✅
    copyBtn.innerHTML = '<i class="ri-check-line"></i>';

    // Tampilkan toast
    toast.classList.remove("hidden");

    // Setelah 2 detik, sembunyikan lagi
    setTimeout(() => {
        toast.classList.add("hidden");
        copyBtn.innerHTML = '<i class="ri-file-copy-line"></i>'; // kembalikan icon
    }, 2000);
});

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

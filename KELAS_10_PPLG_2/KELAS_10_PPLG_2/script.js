// ========== TRANSISI ANTAR HALAMAN ==========
function showSection(id) {
  const current = document.querySelector("section.active");
  const target = document.getElementById(id);

  if (!target || current === target) return;

  if (current) {
    current.classList.add("fade-out");
    current.classList.remove("active");

    setTimeout(() => {
      current.classList.remove("fade-out");
      document
        .querySelectorAll("section")
        .forEach((sec) => (sec.style.display = "none"));
      target.style.display = "block";
      target.classList.add("active");
      window.scrollTo(0, 0);
    }, 600);
  } else {
    target.style.display = "block";
    target.classList.add("active");
  }
}

// ========== POPUP DAFTAR SISWA ==========
document.addEventListener("DOMContentLoaded", () => {
  const daftar = document.querySelectorAll("daftar_siswa li");
  const popup = document.getElementById("popup");
  const nama = document.getElementById("nama");
  const bio = document.getElementById("bio");
  const foto = document.getElementById("foto-siswa");
  const closeBtn = document.getElementById("close");

  // Cek apakah elemen daftar dan popup ada di halaman ini
  if (daftar.length > 0 && popup && closeBtn && nama && bio && foto) {
    daftar.forEach((item) => {
      item.addEventListener("click", () => {
        nama.textContent = item.textContent.trim();
        bio.textContent =
          item.getAttribute("data-bio") || "Biodata tidak tersedia";
        foto.src = item.getAttribute("data-img") || "images/default.jpg";
        popup.classList.remove("hidden");
      });
    });

    closeBtn.addEventListener("click", () => popup.classList.add("hidden"));
    popup.addEventListener("click", (e) => {
      if (e.target === popup) popup.classList.add("hidden");
    });
  }
});

// ========== INTRO SCREEN ==========
document.addEventListener("DOMContentLoaded", () => {
  const intro = document.getElementById("intro-screen");
  const btn = document.getElementById("enter-btn");

  // Jalankan hanya di halaman yang punya intro
  if (intro && btn) {
    btn.addEventListener("click", () => {
      intro.classList.add("hidden");
      showSection("home");
    });
  }
});

console.log("✅ script.js loaded and running");

document.addEventListener("DOMContentLoaded", function () {
  const siswaList = document.querySelectorAll("#daftar-siswa li");
  const popup = document.getElementById("popup");
  const foto = document.getElementById("foto-siswa");
  const nama = document.getElementById("nama");
  const bio = document.getElementById("bio");
  const closeBtn = document.getElementById("close");

  siswaList.forEach((li) => {
    li.addEventListener("click", () => {
      const imgSrc = li.getAttribute("data-img");
      const bioText = li.getAttribute("data-bio");
      const namaText = li.textContent;

      if (imgSrc && bioText) {
        foto.src = imgSrc;
        nama.textContent = namaText;
        bio.textContent = bioText;
        popup.classList.remove("hidden");
      }
    });
  });

  closeBtn.addEventListener("click", () => {
    popup.classList.add("hidden");
  });

  popup.addEventListener("click", (e) => {
    if (e.target === popup) {
      popup.classList.add("hidden");
    }
  });
});

// Jalankan animasi AOS
document.addEventListener("DOMContentLoaded", function () {
  AOS.init({
    duration: 800,
    once: true,
  });
});

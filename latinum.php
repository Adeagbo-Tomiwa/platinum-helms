<!-- public/index.php (or index.html) -->
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Platinum Helms Automobile</title>
  <!-- Tailwind CDN (dev only) -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
  <header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
      <h1 class="text-xl font-bold">Platinum Helms</h1>
      <nav class="space-x-4 text-sm">
        <a href="#cars" class="hover:underline">Inventory</a>
        <a href="#financing" class="hover:underline">Financing</a>
        <a href="#contact" class="hover:underline">Support</a>
      </nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-10">
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
      <div>
        <h2 class="text-3xl font-extrabold">Find your next car — premium, certified, trusted.</h2>
        <p class="mt-4 text-slate-600">Search our curated selection, book a test drive, or explore financing options.</p>
        <div class="mt-6">
          <a href="#cars" class="inline-block bg-[#0A174E] text-white px-6 py-3 rounded shadow">Browse Inventory</a>
        </div>
      </div>
      <div class="bg-white p-6 rounded shadow">
        <form id="lead-form" class="space-y-3">
          <input name="name" required placeholder="Full name" class="w-full border px-3 py-2 rounded" />
          <input name="phone" required placeholder="Phone number" class="w-full border px-3 py-2 rounded" />
          <input name="email" placeholder="Email (optional)" class="w-full border px-3 py-2 rounded" />
          <button type="submit" class="w-full bg-[#F5D042] text-[#0A174E] px-3 py-2 rounded font-semibold">Request callback</button>
        </form>
      </div>
    </section>

<!-- Inventory Grid -->
<section id="cars" class="mt-12">
  <h3 class="text-2xl font-semibold mb-4">Featured Cars</h3>

  <div id="car-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="col-span-full text-center text-gray-500" id="loading-cars">
      Loading cars...
    </div>
  </div>
</section>

<!-- 🪟 Car Preview Modal -->
<div id="carModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl relative overflow-hidden">
    <button id="closeCarModal" class="absolute top-2 right-2 text-gray-600 hover:text-black">
      ✕
    </button>

    <!-- Carousel -->
    <div id="carousel" class="relative h-72 bg-gray-100 overflow-hidden">
      <div id="carousel-images" class="flex transition-transform duration-500 ease-in-out"></div>
      <button id="prevImg" class="absolute top-1/2 left-2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow">‹</button>
      <button id="nextImg" class="absolute top-1/2 right-2 -translate-y-1/2 bg-white/80 p-2 rounded-full shadow">›</button>
    </div>

    <!-- Details -->
    <div class="p-5">
      <h4 id="carTitle" class="text-xl font-semibold mb-1"></h4>
      <p id="carSpecs" class="text-sm text-gray-500 mb-2"></p>
      <p id="carDesc" class="text-gray-600 mb-4 text-sm leading-relaxed"></p>
      <div class="flex justify-between items-center">
        <span id="carPrice" class="text-[var(--brand-900)] font-bold text-lg"></span>
        <button id="inquireBtn" class="px-4 py-2 bg-[var(--brand-500)] text-[var(--brand-900)] font-semibold rounded">
          Inquire Now
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", async () => {
  const list = document.getElementById("car-list");
  const loading = document.getElementById("loading-cars");
  const modal = document.getElementById("carModal");
  const closeModal = document.getElementById("closeCarModal");
  const carousel = document.getElementById("carousel-images");
  const prev = document.getElementById("prevImg");
  const next = document.getElementById("nextImg");

  const carTitle = document.getElementById("carTitle");
  const carSpecs = document.getElementById("carSpecs");
  const carDesc = document.getElementById("carDesc");
  const carPrice = document.getElementById("carPrice");

  let cars = [];
  let currentSlide = 0;

  // 🔹 Fetch Cars
  try {
    const res = await fetch("api/cars.php");
    const data = await res.json();

    loading.remove();
    if (!data.ok || !data.data.length) {
      list.innerHTML = `<p class='col-span-full text-center text-gray-400 text-sm'>No cars available yet.</p>`;
      return;
    }

    cars = data.data;

    data.data.forEach(car => {
      const imagePath = car.primary_image
        ? `${car.primary_image}`
        : "assets/images/placeholder_car.png";

      const card = document.createElement("div");
      card.className =
        "bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden cursor-pointer";
      card.innerHTML = `
        <img src="${imagePath}" alt="${car.make} ${car.model}" loading="lazy"
          class="w-full h-52 object-cover">
        <div class="p-4">
          <h4 class="font-semibold text-lg mb-1">${car.make} ${car.model}</h4>
          <p class="text-sm text-gray-500 mb-2">${car.year} • ${car.color || 'N/A'} • ${car.mileage ? car.mileage.toLocaleString() : 0} km</p>
          <div class="flex justify-between items-center">
            <span class="text-[var(--brand-900)] font-bold text-lg">$${parseFloat(car.price).toLocaleString()}</span>
            <span class="text-[var(--brand-500)] font-medium hover:underline">View Details</span>
          </div>
        </div>
      `;

      card.addEventListener("click", () => openModal(car.id));
      list.appendChild(card);
    });
  } catch (err) {
    console.error(err);
    loading.textContent = "Failed to load cars.";
  }

  // 🔹 Open Modal + Fetch Images
  async function openModal(carId) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");

    const car = cars.find(c => c.id == carId);
    carTitle.textContent = `${car.make} ${car.model}`;
    carSpecs.textContent = `${car.year} • ${car.color || 'N/A'} • ${car.mileage ? car.mileage.toLocaleString() : 0} km`;
    carDesc.textContent = car.description || "No description available.";
    carPrice.textContent = `$${parseFloat(car.price).toLocaleString()}`;

    carousel.innerHTML = `<div class='w-full flex items-center justify-center text-gray-400 text-sm'>Loading images...</div>`;

    try {
      const res = await fetch(`api/car_images.php?car_id=${carId}`);
      const data = await res.json();
      if (data.ok && data.images.length) {
        carousel.innerHTML = data.images.map(img =>
          `<img src="${img.file_path}" class="w-full h-72 object-cover flex-shrink-0">`
        ).join("");
      } else {
        carousel.innerHTML = `<div class='w-full h-72 flex items-center justify-center text-gray-400'>No images available.</div>`;
      }
      currentSlide = 0;
      updateCarousel();
    } catch {
      carousel.innerHTML = `<div class='w-full h-72 flex items-center justify-center text-gray-400'>Error loading images.</div>`;
    }
  }

  // 🔹 Carousel Controls
  function updateCarousel() {
    const total = carousel.children.length;
    if (total > 0) {
      carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
  }

  prev.addEventListener("click", () => {
    const total = carousel.children.length;
    if (total > 0) {
      currentSlide = (currentSlide - 1 + total) % total;
      updateCarousel();
    }
  });

  next.addEventListener("click", () => {
    const total = carousel.children.length;
    if (total > 0) {
      currentSlide = (currentSlide + 1) % total;
      updateCarousel();
    }
  });

  // 🔹 Close Modal
  closeModal.addEventListener("click", () => {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  });

  modal.addEventListener("click", e => {
    if (e.target === modal) {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    }
  });
});
</script>

  </main>

  <script src="/js/app.js"></script>
</body>
</html>

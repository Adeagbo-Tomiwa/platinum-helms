const addCarBtn = document.getElementById('addCarBtn');
const carModal = document.getElementById('carModal');
const cancelCar = document.getElementById('cancelCar');
const carForm = document.getElementById('carForm');
const carMsg = document.getElementById('carMsg');
const imageInput = document.getElementById('carImages');
const preview = document.getElementById('imagePreview');
const carsBody = document.getElementById('carsBody');

function toggleModal(show) {
  carModal.classList.toggle('hidden', !show);
  if (!show) carForm.reset(), preview.innerHTML = '';
}

// Preview images before upload
if (imageInput) {
  imageInput.addEventListener('change', () => {
    preview.innerHTML = '';
    [...imageInput.files].forEach(file => {
      const reader = new FileReader();
      reader.onload = e => {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'w-full h-24 object-cover rounded border';
        preview.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  });
}

if (addCarBtn) addCarBtn.addEventListener('click', () => toggleModal(true));
if (cancelCar) cancelCar.addEventListener('click', () => toggleModal(false));

// Load all cars
async function loadCars() {
  const res = await fetch('../api/cars.php');
  const json = await res.json();
  carsBody.innerHTML = '';
  if (!json.ok) return (carsBody.innerHTML = `<tr><td colspan="7" class="text-center text-red-600 py-3">${json.error}</td></tr>`);
  json.data.forEach((car, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-3 py-2">${i + 1}</td>
      <td class="px-3 py-2">${car.vin}</td>
      <td class="px-3 py-2">${car.make}</td>
      <td class="px-3 py-2">${car.model}</td>
      <td class="px-3 py-2">$${car.price}</td>
      <td class="px-3 py-2">${car.image_count || 0}</td>
      <td class="px-3 py-2">
        <button class="editCar px-2 py-1 bg-slate-100 rounded text-sm" data-id="${car.id}">Edit</button>
        ${window.isSuper ? `<button class="delCar px-2 py-1 bg-red-50 text-red-600 rounded text-sm" data-id="${car.id}">Delete</button>` : ''}
      </td>
    `;
    carsBody.appendChild(tr);
  });
  attachCarEvents(json.data);
}

loadCars();

// Submit car + images
carForm.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = new FormData(carForm);

  const res = await fetch('../api/cars.php', { method: 'POST', body: formData });
  const json = await res.json();
  carMsg.classList.remove('hidden');
  carMsg.textContent = json.ok ? json.message : json.error;
  carMsg.className = `mt-3 text-sm text-center ${json.ok ? 'text-green-600' : 'text-red-600'}`;
  if (json.ok) {
    setTimeout(() => {
      toggleModal(false);
      loadCars();
      carMsg.classList.add('hidden');
    }, 1000);
  }
});

// Edit/Delete Events
function attachCarEvents(cars) {
  document.querySelectorAll('.editCar').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const car = cars.find(c => c.id == id);
      Object.keys(carForm).forEach(k => {
        if (carForm[k] && car[k]) carForm[k].value = car[k];
      });
      document.getElementById('carModalTitle').textContent = 'Edit Car';
      toggleModal(true);
    });
  });

  document.querySelectorAll('.delCar').forEach(btn => {
    btn.addEventListener('click', async () => {
      if (!confirm('Delete this car?')) return;
      const id = btn.dataset.id;
      const res = await fetch('../api/cars.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
      });
      const json = await res.json();
      alert(json.message || json.error);
      if (json.ok) loadCars();
    });
  });
}

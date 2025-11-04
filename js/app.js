// fetch and render cars
async function loadCars() {
  const res = await fetch('/api/cars.php');
  const json = await res.json();
  const list = document.getElementById('car-list');
  list.innerHTML = '';
  json.data.forEach(c => {
    const card = document.createElement('div');
    card.className = 'bg-white p-4 rounded shadow';
    card.innerHTML = `
      <img src="${c.primary_image || '/assets/placeholder.jpg'}" alt="${c.make} ${c.model}" class="w-full h-40 object-cover rounded mb-3">
      <h4 class="font-semibold">${c.make} ${c.model} <span class="text-sm text-slate-500">(${c.year})</span></h4>
      <p class="mt-2 text-lg font-bold">${Number(c.price).toLocaleString(undefined, {style:'currency',currency:'USD'})}</p>
      <div class="mt-3">
        <button class="book-test px-3 py-2 bg-[#0A174E] text-white rounded" data-id="${c.id}">Book Test Drive</button>
      </div>
    `;
    list.appendChild(card);
  });
}
loadCars();

// lead form
document.getElementById('lead-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const data = {
    name: form.name.value,
    phone: form.phone.value,
    email: form.email.value,
    lead_type: 'contact',
    message: 'Request callback via landing form'
  };
  const res = await fetch('/api/leads.php', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: {'Content-Type':'application/json'}
  });
  const json = await res.json();
  if (json.ok) {
    alert('Thanks — we will contact you shortly.');
    form.reset();
  } else {
    alert('Error submitting lead');
  }
});

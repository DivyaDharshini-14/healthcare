function p(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
async function loadPharmacy() {
  try {
    var data = await apiRequest('/pharmacy/dashboard');
    p('prescriptionsToday', data.prescriptionsToday ?? '0');
    p('lowStock', data.lowStock ?? '0');
    p('outOfStock', data.outOfStock ?? '0');
  } catch (e) {
    p('prescriptionsToday','0'); p('lowStock','0'); p('outOfStock','0');
  }
}
document.addEventListener('DOMContentLoaded', loadPharmacy);

function a(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
async function loadAccount() {
  try {
    var data = await apiRequest('/account/dashboard');
    a('todayRevenue', data.todayRevenue ?? '0');
    a('pendingPayments', data.pendingPayments ?? '0');
    a('insuranceClaims', data.insuranceClaims ?? '0');
  } catch (e) {
    a('todayRevenue','0'); a('pendingPayments','0'); a('insuranceClaims','0');
  }
}
document.addEventListener('DOMContentLoaded', loadAccount);

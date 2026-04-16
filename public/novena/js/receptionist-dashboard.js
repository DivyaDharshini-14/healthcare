function r(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
async function loadReception() {
  try {
    var data = await apiRequest('/reception/dashboard');
    r('todayAppointments', data.todayAppointments ?? data.today ?? '0');
    r('walkIns', data.walkIns ?? '0');
    r('cancelled', data.cancelled ?? '0');
  } catch (e) {
    r('todayAppointments','0'); r('walkIns','0'); r('cancelled','0');
  }
}
document.addEventListener('DOMContentLoaded', loadReception);

function setText(id, val) {
  var el = document.getElementById(id);
  if (el) el.textContent = val;
}

async function loadDoctorStats() {
  try {
    var data = await apiRequest('/doctor/dashboard');
    setText('todayAppointments', data.todayAppointments ?? data.today ?? '0');
    setText('myPatients', data.myPatients ?? '0');
    setText('pendingReports', data.pendingReports ?? data.pendingConsultations ?? '0');
    setText('completedToday', data.completedToday ?? data.completedConsultations ?? '0');
  } catch (e) {
    setText('todayAppointments', '0');
    setText('myPatients', '0');
    setText('pendingReports', '0');
    setText('completedToday', '0');
  }
}

function renderAppointments(items) {
  var body = document.getElementById('apptBody');
  var loading = document.getElementById('apptLoading');
  if (loading) loading.remove();
  if (!body) return;
  body.innerHTML = '';
  (items || []).forEach(function (a) {
    var tr = document.createElement('tr');
    var patient = (a.patient && (a.patient.name || a.patient.full_name)) || a.patient_name || 'Unknown';
    var time = a.appointment_time || a.appointment_date || a.time || '';
    var status = a.status || '';
    tr.innerHTML = '<td class="p-2">' + patient + '</td><td class="p-2">' + time + '</td><td class="p-2">' + status + '</td>';
    body.appendChild(tr);
  });
}

async function loadDoctorAppointments() {
  try {
    var res = await apiRequest('/doctor/appointments');
    var items = Array.isArray(res) ? res : (res.data || []);
    renderAppointments(items);
  } catch (e) {
    renderAppointments([]);
  }
}

document.addEventListener('DOMContentLoaded', function () {
  loadDoctorStats();
  loadDoctorAppointments();
});

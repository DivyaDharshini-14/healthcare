function s(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
async function loadNurse() {
  try {
    var data = await apiRequest('/nurse/dashboard');
    s('assignedPatients', data.assignedPatients ?? data.patientsAssigned ?? '0');
    s('occupiedBeds', data.occupiedBeds ?? data.bedOccupancy ?? '0');
    s('emergencyAlerts', data.emergencyAlerts ?? data.emergencyCount ?? '0');
  } catch (e) {
    s('assignedPatients', '0'); s('occupiedBeds', '0'); s('emergencyAlerts', '0');
  }
}
document.addEventListener('DOMContentLoaded', loadNurse);

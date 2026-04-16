function t(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
async function loadLab() {
  try {
    var data = await apiRequest('/lab/dashboard');
    t('pendingTests', data.pendingTests ?? '0');
    t('completedTests', data.completedTests ?? data.completedToday ?? '0');
    t('delayedReports', data.delayedReports ?? '0');
  } catch (e) {
    t('pendingTests','0'); t('completedTests','0'); t('delayedReports','0');
  }
}
document.addEventListener('DOMContentLoaded', loadLab);

/**
 * Appointment Booking Handler
 * Handles appointment form submission and listing
 */

document.addEventListener('DOMContentLoaded', function() {
    const appointmentForm = document.getElementById('appointmentForm');
    
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const reason = document.getElementById('reason').value;
            const successMsg = document.getElementById('successMsg');
            const errorMsg = document.getElementById('errorMsg');
            const submitButton = appointmentForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;

            // Clear previous messages
            if (successMsg) successMsg.textContent = '';
            if (errorMsg) errorMsg.textContent = '';

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.textContent = 'Booking...';

            try {
                const payload = {
                    date,
                    time,
                    reason,
                };

                await apiRequest('/appointments', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });

                if (successMsg) {
                    successMsg.textContent = 'Appointment booked successfully!';
                } else {
                    alert('Appointment booked successfully!');
                }

                // Reset form
                appointmentForm.reset();
            } catch (err) {
                const errorMessage = err.message || 'Failed to book appointment';
                
                if (errorMsg) {
                    errorMsg.textContent = errorMessage;
                } else {
                    alert(errorMessage);
                }
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }
});

/**
 * Fetch and display user's appointments
 * @param {HTMLElement} container - Container element to render appointments
 */
async function loadAppointments(container) {
    if (!container) return;

    try {
        const data = await apiRequest('/appointments');
        
        if (data.data && data.data.length > 0) {
            container.innerHTML = data.data.map(appointment => `
                <div class="appointment-item">
                    <p><strong>Date:</strong> ${appointment.date}</p>
                    <p><strong>Time:</strong> ${appointment.time}</p>
                    <p><strong>Reason:</strong> ${appointment.reason}</p>
                    <p><strong>Status:</strong> ${appointment.status || 'Pending'}</p>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p>No appointments found.</p>';
        }
    } catch (err) {
        container.innerHTML = `<p style="color: red;">Error loading appointments: ${err.message}</p>`;
    }
}

// Export for use in other modules
if (typeof window !== 'undefined') {
    window.loadAppointments = loadAppointments;
}



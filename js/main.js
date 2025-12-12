document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.endsWith('dashboard.php')) {
        fetchAppointments();

        const bookAppointmentForm = document.getElementById('book-appointment-form');
        if (bookAppointmentForm) {
            bookAppointmentForm.addEventListener('submit', function(event) {
                event.preventDefault();
                bookAppointment();
            });
        }
    }
});

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function fetchAppointments() {
    fetch('php/get_appointments.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const upcomingAppointments = document.querySelector('.appointments:nth-of-type(1)');
            const attendedAppointments = document.querySelector('.appointments:nth-of-type(2)');
            const canceledAppointments = document.querySelector('.appointments:nth-of-type(3)');

            upcomingAppointments.innerHTML = '<h2>Upcoming Appointments</h2>';
            attendedAppointments.innerHTML = '<h2>Attended Appointments</h2>';
            canceledAppointments.innerHTML = '<h2>Canceled Appointments</h2>';

            let upcomingCount = 0;
            let attendedCount = 0;
            let canceledCount = 0;

            data.forEach(appointment => {
                const appointmentElement = document.createElement('div');
                appointmentElement.classList.add('appointment');
                appointmentElement.innerHTML = `
                    <p><strong>Date:</strong> ${appointment.appointment_date}</p>
                    <p><strong>Time:</strong> ${appointment.appointment_time}</p>
                    <button class="btn cancel-btn" data-id="${appointment.id}">Cancel</button>
                `;

                if (appointment.status === 'upcoming') {
                    upcomingAppointments.appendChild(appointmentElement);
                    upcomingCount++;
                } else if (appointment.status === 'attended') {
                    attendedAppointments.appendChild(appointmentElement);
                    attendedCount++;
                } else if (appointment.status === 'canceled') {
                    canceledAppointments.appendChild(appointmentElement);
                    canceledCount++;
                }
            });

            if (upcomingCount === 0) {
                upcomingAppointments.innerHTML += '<p>You have no upcoming appointments.</p>';
            }
            if (attendedCount === 0) {
                attendedAppointments.innerHTML += '<p>You have no attended appointments.</p>';
            }
            if (canceledCount === 0) {
                canceledAppointments.innerHTML += '<p>You have no canceled appointments.</p>';
            }

            // Add event listeners for the cancel buttons
            const cancelButtons = document.querySelectorAll('.cancel-btn');
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const appointmentId = this.getAttribute('data-id');
                    cancelAppointment(appointmentId);
                });
            });
        })
        .catch(error => {
            console.error('Error fetching appointments:', error);
        });
}

function bookAppointment() {
    const form = document.getElementById('book-appointment-form');
    const formData = new FormData(form);

    fetch('php/book_appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            fetchAppointments();
            form.reset();
        } else {
            throw new Error('Booking failed');
        }
    })
    .catch(error => {
        console.error('Error booking appointment:', error);
    });
}

function cancelAppointment(appointmentId) {
    const csrfToken = getCsrfToken();
    const formData = new FormData();
    formData.append('appointment_id', appointmentId);
    formData.append('csrf_token', csrfToken);

    fetch('php/cancel_appointment.php', {
        method: 'POST',
        body: new URLSearchParams(formData)
    })
    .then(response => {
        if (response.ok) {
            fetchAppointments();
        } else {
            throw new Error('Cancellation failed');
        }
    })
    .catch(error => {
        console.error('Error canceling appointment:', error);
    });
}

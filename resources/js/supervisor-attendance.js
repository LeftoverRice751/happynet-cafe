import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

// Mark all pending as present
async function markAllPresent(scheduleId) {
    if (!confirm('Mark all pending players as present?')) return;
    
    try {
        const response = await axios.post(`/supervisor/schedules/${scheduleId}/attendance/mark-all-present`);
        if (response.data.success) {
            location.reload();
        }
    } catch (error) {
        console.error('Failed to mark all present:', error);
        alert('Failed to mark all present. Please try again.');
    }
}

// Check in a player
async function checkIn(attendanceId) {
    try {
        const response = await axios.post(`/supervisor/attendance/${attendanceId}/check-in`);
        if (response.data.success) {
            location.reload();
        }
    } catch (error) {
        console.error('Failed to check in:', error);
        alert('Failed to check in. Please try again.');
    }
}

// Check out a player
async function checkOut(attendanceId) {
    try {
        const response = await axios.post(`/supervisor/attendance/${attendanceId}/check-out`);
        if (response.data.success) {
            location.reload();
        }
    } catch (error) {
        console.error('Failed to check out:', error);
        alert('Failed to check out. Please try again.');
    }
}

// Update select styling based on status
function updateSelectStyling(select) {
    // Remove all status classes
    select.classList.remove('bg-green-50', 'border-green-300', 'bg-red-50', 'border-red-300', 
                           'bg-yellow-50', 'border-yellow-300', 'bg-blue-50', 'border-blue-300');
    
    // Add appropriate classes based on value
    switch(select.value) {
        case 'present':
            select.classList.add('bg-green-50', 'border-green-300');
            break;
        case 'absent':
            select.classList.add('bg-red-50', 'border-red-300');
            break;
        case 'late':
            select.classList.add('bg-yellow-50', 'border-yellow-300');
            break;
        case 'excused':
            select.classList.add('bg-blue-50', 'border-blue-300');
            break;
    }
}

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Mark all present button
    const markAllBtn = document.querySelector('[data-mark-all-present]');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function() {
            const scheduleId = this.dataset.scheduleId;
            markAllPresent(scheduleId);
        });
    }

    // Check in buttons
    document.querySelectorAll('[data-check-in]').forEach(button => {
        button.addEventListener('click', function() {
            const attendanceId = this.dataset.checkIn;
            checkIn(attendanceId);
        });
    });

    // Check out buttons
    document.querySelectorAll('[data-check-out]').forEach(button => {
        button.addEventListener('click', function() {
            const attendanceId = this.dataset.checkOut;
            checkOut(attendanceId);
        });
    });

    // Status select styling
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            updateSelectStyling(this);
        });
    });
});

// Export for global access
window.supervisorAttendance = {
    markAllPresent,
    checkIn,
    checkOut
};

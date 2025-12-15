import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

// Update schedule status
async function updateStatus(scheduleId, status) {
    if (!confirm(`Update schedule status to "${status}"?`)) return;
    
    try {
        const response = await axios.patch(`/supervisor/schedules/${scheduleId}/status`, { status });
        if (response.data.success) {
            location.reload();
        }
    } catch (error) {
        console.error('Failed to update status:', error);
        alert('Failed to update status. Please try again.');
    }
}

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Status update buttons
    document.querySelectorAll('[data-status-action]').forEach(button => {
        button.addEventListener('click', function() {
            const scheduleId = this.dataset.scheduleId;
            const status = this.dataset.statusAction;
            updateStatus(scheduleId, status);
        });
    });
});

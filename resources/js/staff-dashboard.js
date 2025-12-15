import axios from 'axios';
import Swal from 'sweetalert2';
import { formatHMS, initStaffRealtime } from './realtime.js';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

// Initialize real-time updates
initStaffRealtime();

// Session modal
const sessionModal = document.getElementById('session-modal');
const sessionModalClose = document.getElementById('session-modal-close');
const sessionCards = document.querySelectorAll('[data-session-card]');
const passwordUrlBase = document.querySelector('meta[name="session-password-url"]')?.content || '/staff/pc-session/password';

sessionCards.forEach(card => {
    card.addEventListener('click', async () => {
        const sessionId = card.dataset.sessionId;
        const customerName = card.dataset.customerName;
        const pcNumber = card.dataset.pcNumber;
        const sessionStatus = card.dataset.sessionStatus;
        const minutesGiven = parseInt(card.dataset.minutesGiven) || 0;
        const minutesRemaining = parseInt(card.dataset.minutesRemaining) || 0;
        const startTime = card.dataset.startTime ? new Date(card.dataset.startTime) : null;

        document.getElementById('session-modal-customer').textContent = customerName;
        document.getElementById('session-modal-pc').textContent = `PC ${pcNumber}`;
        
        // Reset credentials while loading
        document.getElementById('session-modal-username').textContent = 'Loading...';
        document.getElementById('session-modal-password').textContent = 'Loading...';
        
        // Show status
        const statusEl = document.getElementById('session-modal-status');
        if (sessionStatus === 'pending') {
            statusEl.textContent = 'Pending Login';
            statusEl.className = 'font-semibold text-amber-600';
        } else if (sessionStatus === 'paused') {
            statusEl.textContent = '⏸ Paused';
            statusEl.className = 'font-semibold text-yellow-600';
        } else {
            statusEl.textContent = 'Active';
            statusEl.className = 'font-semibold text-emerald-600';
        }

        // Calculate elapsed and remaining
        const elapsedEl = document.getElementById('session-modal-elapsed');
        const remainingEl = document.getElementById('session-modal-remaining');
        const elapsedRow = document.getElementById('session-modal-elapsed-row');
        const remainingRow = document.getElementById('session-modal-remaining-row');
        
        if (sessionStatus === 'pending') {
            elapsedRow.classList.add('hidden');
            remainingRow.classList.add('hidden');
        } else if (sessionStatus === 'paused') {
            elapsedRow.classList.add('hidden');
            remainingRow.classList.remove('hidden');
            remainingEl.textContent = formatHMS(minutesRemaining * 60) + ' (paused)';
        } else {
            elapsedRow.classList.remove('hidden');
            remainingRow.classList.remove('hidden');
            
            const now = new Date();
            const elapsedSeconds = startTime ? Math.floor((now - startTime) / 1000) : 0;
            elapsedEl.textContent = formatHMS(elapsedSeconds);
            
            if (minutesGiven > 0) {
                const remainingSeconds = Math.max(0, (minutesGiven * 60) - elapsedSeconds);
                remainingEl.textContent = formatHMS(remainingSeconds);
            } else {
                remainingEl.textContent = 'Open Time';
            }
        }

        sessionModal.classList.remove('hidden');
        sessionModal.classList.add('flex');
        
        // Fetch username and password for the session
        try {
            const { data } = await axios.get(`${passwordUrlBase}/${sessionId}`);
            document.getElementById('session-modal-username').textContent = data.username || 'walk-in';
            document.getElementById('session-modal-password').textContent = data.password || 'N/A';
        } catch (err) {
            document.getElementById('session-modal-username').textContent = 'Error';
            document.getElementById('session-modal-password').textContent = 'Error loading';
        }
    });
});

sessionModalClose?.addEventListener('click', () => {
    sessionModal.classList.add('hidden');
    sessionModal.classList.remove('flex');
});

sessionModal?.addEventListener('click', (e) => {
    if (e.target === sessionModal) {
        sessionModal.classList.add('hidden');
        sessionModal.classList.remove('flex');
    }
});

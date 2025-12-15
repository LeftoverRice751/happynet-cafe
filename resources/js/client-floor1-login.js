import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

const loginForm = document.getElementById('floor1-login-form');
const panel = document.getElementById('floor1-session-panel');
const timerEl = document.getElementById('floor1-timer');
const remainingEl = document.getElementById('floor1-remaining');
const pcLabelEl = document.getElementById('floor1-pc-label');
const customerNameEl = document.getElementById('floor1-customer-name');
const logoutBtn = document.getElementById('floor1-logout-btn');

let sessionId = null;
let startTime = null;
let minutesGiven = 0;
let minutesRemaining = 0;
let timerInterval = null;
let heartbeatInterval = null;
let isPaused = false;

// Create paused overlay element
function createPausedOverlay() {
    let overlay = document.getElementById('paused-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'paused-overlay';
        overlay.className = 'fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden';
        overlay.innerHTML = `
            <div class="bg-white rounded-lg p-8 text-center max-w-md mx-4">
                <div class="text-6xl mb-4">⏸️</div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Session Paused</h2>
                <p class="text-gray-600 mb-4">Your session has been temporarily paused by staff.</p>
                <p class="text-gray-500">Please wait for staff to resume your session.</p>
                <div class="mt-4 flex items-center justify-center">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500 mr-2"></div>
                    <span class="text-blue-600">Waiting for resume...</span>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
    }
    return overlay;
}

function showPausedOverlay() {
    const overlay = createPausedOverlay();
    overlay.classList.remove('hidden');
    isPaused = true;
    // Stop the timer
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

function hidePausedOverlay() {
    const overlay = document.getElementById('paused-overlay');
    if (overlay) {
        overlay.classList.add('hidden');
    }
    isPaused = false;
}

function formatHMS(totalSeconds) {
    const h = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
    const m = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
    const s = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
    return `${h}:${m}:${s}`;
}

function updateTimerDisplay() {
    if (!startTime || isPaused) return;
    
    const now = new Date();
    const start = new Date(startTime);
    const elapsedSeconds = Math.floor((now - start) / 1000);
    
    timerEl.textContent = formatHMS(elapsedSeconds);
    
    if (minutesGiven > 0) {
        const totalSeconds = minutesGiven * 60;
        const remainingSeconds = Math.max(0, totalSeconds - elapsedSeconds);
        remainingEl.textContent = formatHMS(remainingSeconds);
        
        // Warning when time is low
        if (remainingSeconds < 300 && remainingSeconds > 0) {
            remainingEl.classList.remove('text-blue-600');
            remainingEl.classList.add('text-red-600', 'animate-pulse');
        } else if (remainingSeconds === 0) {
            remainingEl.textContent = 'EXPIRED';
            remainingEl.classList.add('text-red-600', 'animate-pulse');
        }
    } else {
        remainingEl.textContent = 'Open Time';
    }
}

function startTimerLoop() {
    if (timerInterval) clearInterval(timerInterval);
    timerInterval = setInterval(updateTimerDisplay, 1000);
    updateTimerDisplay(); // Initial update
}

function startHeartbeat() {
    if (heartbeatInterval) clearInterval(heartbeatInterval);
    heartbeatInterval = setInterval(async () => {
        if (!sessionId) return;
        try {
            const { data } = await axios.post('/client-floor1/heartbeat', { session_id: sessionId });
            
            // Handle paused status
            if (data.status === 'paused') {
                if (!isPaused) {
                    showPausedOverlay();
                }
                return;
            }
            
            // Handle resumed from paused
            if (data.status === 'active' && isPaused) {
                hidePausedOverlay();
                // Update times from server
                startTime = data.start_time;
                minutesGiven = data.minutes_given || 0;
                // Restart timer
                startTimerLoop();
            }
            
            // If session ended externally
            if (data.status === 'finished') {
                alert('Your session has ended.');
                location.reload();
            }
        } catch (e) {
            console.error('heartbeat failed', e);
            // Session might have ended
            if (e.response?.status === 409) {
                const message = e.response?.data?.message || 'Your session has ended.';
                alert(message);
                location.reload();
            }
        }
    }, 3000); // Poll every 3 seconds for faster response
}

if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(loginForm);
        const username = formData.get('username');
        const password = formData.get('password');
        const pcNumber = formData.get('pc_number');
        
        try {
            const { data } = await axios.post('/client-floor1/login', {
                username: username,
                password: password,
                pc_number: pcNumber,
            });
            
            sessionId = data.session_id;
            startTime = data.start_time;
            minutesGiven = data.minutes_given || 0;
            
            loginForm.hidden = true;
            panel.hidden = false;
            pcLabelEl.textContent = `PC ${data.pc_number}`;
            customerNameEl.textContent = data.customer_name || 'Customer';
            
            startTimerLoop();
            startHeartbeat();
        } catch (err) {
            alert(err?.response?.data?.message || 'Login failed. Please check your credentials.');
        }
    });
}

if (logoutBtn) {
    logoutBtn.addEventListener('click', async () => {
        if (!sessionId) return;
        
        if (!confirm('Are you sure you want to end your session?')) return;
        
        try {
            await axios.post('/client-floor1/logout', { session_id: sessionId });
            location.reload();
        } catch (err) {
            alert(err?.response?.data?.message || 'Logout failed');
        }
    });
}

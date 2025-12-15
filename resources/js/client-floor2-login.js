import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

const form = document.getElementById('floor2-login-form');
const panel = document.getElementById('floor2-session-panel');
const timerEl = document.getElementById('floor2-timer');
const pcLabelEl = document.getElementById('floor2-pc-label');
const playerNameEl = document.getElementById('floor2-player-name');
const playerRoleEl = document.getElementById('floor2-player-role');
const logoutBtn = document.getElementById('floor2-logout-btn');
const errorEl = document.getElementById('floor2-error');
const pingDisplayEl = document.getElementById('floor2-ping-display');

let sessionId = null;
let sessionStartTime = null;
let timerInterval = null;
let heartbeatInterval = null;
let currentPingLatency = null;

function formatHMS(totalSeconds) {
    const h = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
    const m = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
    const s = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
    return `${h}:${m}:${s}`;
}

function showError(message) {
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.remove('hidden');
        setTimeout(() => errorEl.classList.add('hidden'), 5000);
    }
}

function hideError() {
    if (errorEl) {
        errorEl.classList.add('hidden');
    }
}

function updateElapsedDisplay() {
    if (!sessionStartTime) return;
    const now = new Date();
    const elapsed = Math.floor((now - sessionStartTime) / 1000);
    timerEl.textContent = formatHMS(elapsed);
}

/**
 * Measure ping latency by timing a request to the heartbeat endpoint
 * This gives us a rough estimate of round-trip time to the server
 */
async function measurePingLatency() {
    const start = performance.now();
    try {
        // Use a lightweight request to measure latency
        await axios.head('/client-floor2/login');
        const end = performance.now();
        return Math.round(end - start);
    } catch {
        return null;
    }
}

function updatePingDisplay(latency) {
    if (!pingDisplayEl) return;
    
    if (latency === null) {
        pingDisplayEl.innerHTML = '<span class="text-neutral-400">--</span>';
        return;
    }
    
    let colorClass = 'text-emerald-400';
    let statusText = 'Excellent';
    if (latency >= 100) {
        colorClass = 'text-red-400';
        statusText = 'Poor';
    } else if (latency >= 60) {
        colorClass = 'text-amber-400';
        statusText = 'Fair';
    } else if (latency >= 30) {
        colorClass = 'text-green-400';
        statusText = 'Good';
    }
    
    pingDisplayEl.innerHTML = `<span class="${colorClass} font-bold">${latency}ms</span> <span class="text-xs text-neutral-500">${statusText}</span>`;
}

function startRealTimeTimer() {
    // Clear any existing intervals
    if (timerInterval) clearInterval(timerInterval);
    if (heartbeatInterval) clearInterval(heartbeatInterval);

    // Update elapsed every second (real-time)
    updateElapsedDisplay();
    timerInterval = setInterval(updateElapsedDisplay, 1000);

    // Heartbeat every 5 seconds to sync with server, keep session alive, and report ping
    heartbeatInterval = setInterval(async () => {
        if (!sessionId) return;
        try {
            // Measure ping before heartbeat
            currentPingLatency = await measurePingLatency();
            updatePingDisplay(currentPingLatency);
            
            const { data } = await axios.post('/client-floor2/heartbeat', { 
                session_id: sessionId,
                ping_latency: currentPingLatency
            });
            // Sync with server time if there's drift > 2 seconds
            const serverElapsed = data.elapsed_seconds ?? 0;
            const localElapsed = Math.floor((new Date() - sessionStartTime) / 1000);
            if (Math.abs(serverElapsed - localElapsed) > 2) {
                sessionStartTime = new Date(Date.now() - serverElapsed * 1000);
            }
            // Check if session was ended by supervisor
            if (data.status !== 'active') {
                alert('Your session has been ended by the supervisor.');
                location.reload();
            }
        } catch (e) {
            console.error('heartbeat failed', e);
        }
    }, 5000);
}

if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideError();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Logging in...';
        
        try {
            const { data } = await axios.post('/client-floor2/login', {
                gamer_tag: formData.get('gamer_tag'),
                pc_number: formData.get('pc_number'),
            });
            
            sessionId = data.session_id;
            sessionStartTime = new Date(data.start_time);
            
            // Update UI
            panel.hidden = false;
            form.hidden = true;
            pcLabelEl.textContent = `PC ${data.pc_number}`;
            
            if (playerNameEl) {
                playerNameEl.textContent = `${data.gamer_name} (${data.gamer_tag})`;
            }
            if (playerRoleEl) {
                playerRoleEl.textContent = data.role || 'Player';
            }
            
            startRealTimeTimer();
        } catch (err) {
            showError(err?.response?.data?.message || 'Login failed. Please try again.');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

if (logoutBtn) {
    logoutBtn.addEventListener('click', async () => {
        if (!sessionId) return;
        try {
            await axios.post('/client-floor2/logout', { session_id: sessionId });
            location.reload();
        } catch (err) {
            alert(err?.response?.data?.message || 'Logout failed');
        }
    });
}

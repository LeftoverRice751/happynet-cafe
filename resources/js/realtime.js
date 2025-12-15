/**
 * Real-time polling module for Happy Net Cafe
 * Handles automatic updates for staff, supervisor, and manager dashboards
 */

import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

// Configuration
const POLL_INTERVAL = 3000; // 3 seconds
const POLL_INTERVAL_SLOW = 10000; // 10 seconds for less critical updates

// Time formatting helper
export function formatHMS(totalSeconds) {
    if (totalSeconds < 0) totalSeconds = 0;
    const h = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
    const m = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
    const s = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
    return `${h}:${m}:${s}`;
}

// ============================================
// STAFF DASHBOARD - Customer Sessions
// ============================================
let lastStaffSessionsHash = '';

export function initStaffRealtime() {
    const dashboard = document.querySelector('[data-dashboard="staff"]');
    if (!dashboard) return;

    // Update timers every second
    setInterval(updateStaffTimers, 1000);
    
    // Poll for session changes every 3 seconds
    setInterval(pollStaffSessions, POLL_INTERVAL);
    
    // Initial update
    updateStaffTimers();
    pollStaffSessions();
}

function updateStaffTimers() {
    const now = new Date();
    
    // Update elapsed timers
    document.querySelectorAll('[data-elapsed]').forEach(el => {
        const startStr = el.dataset.start;
        if (!startStr) return;
        const start = new Date(startStr);
        const elapsed = Math.floor((now - start) / 1000);
        el.textContent = formatHMS(elapsed);
    });
    
    // Update remaining timers
    document.querySelectorAll('[data-remaining]').forEach(el => {
        const startStr = el.dataset.start;
        const minutesGiven = parseInt(el.dataset.minutes) || 0;
        if (!startStr || minutesGiven <= 0) return;
        
        const start = new Date(startStr);
        const elapsedSeconds = Math.floor((now - start) / 1000);
        const totalSeconds = minutesGiven * 60;
        const remainingSeconds = Math.max(0, totalSeconds - elapsedSeconds);
        
        el.textContent = formatHMS(remainingSeconds);
        
        // Visual warning when time is running low
        if (remainingSeconds < 300 && remainingSeconds > 0) {
            el.classList.remove('text-blue-600', 'dark:text-blue-400');
            el.classList.add('text-red-600', 'dark:text-red-400');
        } else if (remainingSeconds === 0) {
            el.classList.add('text-red-600', 'dark:text-red-400', 'animate-pulse');
            el.textContent = 'EXPIRED';
        }
    });
}

async function pollStaffSessions() {
    try {
        const response = await axios.get('/staff/sessions/status');
        const sessions = response.data.sessions || [];
        const currentHash = JSON.stringify(sessions.map(s => `${s.id}:${s.status}`).sort());
        
        // Check if anything changed
        if (lastStaffSessionsHash && currentHash !== lastStaffSessionsHash) {
            // Something changed - reload page for now
            // In the future, this could do DOM updates without full reload
            location.reload();
        }
        lastStaffSessionsHash = currentHash;
        
        // Update last updated timestamp
        const lastUpdated = document.getElementById('last-updated-staff');
        if (lastUpdated) {
            lastUpdated.textContent = 'Updated ' + new Date().toLocaleTimeString();
        }
    } catch (e) {
        console.error('Staff session poll failed:', e);
    }
}

// ============================================
// SUPERVISOR DASHBOARD - Pro Gamer Sessions
// ============================================
let lastSupervisorSessionsHash = '';

export function initSupervisorRealtime() {
    const dashboard = document.querySelector('[data-page="supervisor-dashboard"]');
    if (!dashboard) return;

    // Update timers every second
    setInterval(updateSupervisorTimers, 1000);
    
    // Poll for session changes every 3 seconds
    setInterval(pollSupervisorSessions, POLL_INTERVAL);
    
    // Poll for network/ping status every 5 seconds
    setInterval(pollNetworkStatus, 5000);
    
    // Initial update
    updateSupervisorTimers();
    pollSupervisorSessions();
    pollNetworkStatus();
}

function updateSupervisorTimers() {
    const now = new Date();
    
    document.querySelectorAll('tr[data-start-time]').forEach(row => {
        const startTimeStr = row.dataset.startTime;
        if (!startTimeStr) return;
        const startTime = new Date(startTimeStr);
        const elapsedSeconds = Math.floor((now - startTime) / 1000);
        const elapsedCell = row.querySelector('[data-elapsed]');
        if (elapsedCell) {
            elapsedCell.textContent = formatHMS(elapsedSeconds);
        }
    });
}

async function pollSupervisorSessions() {
    try {
        const response = await axios.get('/supervisor/gamer-sessions/active/json');
        const sessions = response.data.sessions || [];
        const currentHash = JSON.stringify(sessions.map(s => `${s.id}:${s.status}:${s.pc_number}`).sort());
        
        // Check if anything changed
        if (lastSupervisorSessionsHash && currentHash !== lastSupervisorSessionsHash) {
            // Something changed - reload page
            location.reload();
        }
        lastSupervisorSessionsHash = currentHash;
        
        // Update last updated timestamp
        const lastUpdated = document.getElementById('last-updated-supervisor');
        if (lastUpdated) {
            lastUpdated.textContent = 'Updated ' + new Date().toLocaleTimeString();
        }
    } catch (e) {
        console.error('Supervisor session poll failed:', e);
    }
}

/**
 * Poll network status for real-time ping updates
 */
async function pollNetworkStatus() {
    const networkBody = document.getElementById('network-status-body');
    if (!networkBody) return;
    
    try {
        const response = await axios.get('/supervisor/network/status');
        const networkData = response.data.network || [];
        
        // Update each row with the latest ping data
        networkData.forEach(session => {
            updateNetworkRow(session);
        });
        
        // Update network status timestamp
        const networkTimestamp = document.getElementById('network-last-updated');
        if (networkTimestamp) {
            networkTimestamp.textContent = 'Updated ' + new Date().toLocaleTimeString();
        }
    } catch (e) {
        console.error('Network status poll failed:', e);
    }
}

/**
 * Update a single row in the network status table
 */
function updateNetworkRow(session) {
    const networkBody = document.getElementById('network-status-body');
    if (!networkBody) return;
    
    const row = networkBody.querySelector(`tr[data-session-id="${session.id}"]`);
    if (!row) return;
    
    // Update IP address
    const ipCell = row.querySelector('[data-ip]');
    if (ipCell) {
        ipCell.textContent = session.ip_address || '—';
    }
    
    // Update ping latency
    const pingCell = row.querySelector('[data-ping]');
    if (pingCell) {
        if (session.ping_latency !== null) {
            const colorClass = getPingColorClass(session.ping_latency);
            pingCell.innerHTML = `
                <span class="inline-flex items-center justify-center min-w-[3rem] rounded-full px-2.5 py-0.5 text-sm font-bold ${colorClass}">
                    ${session.ping_latency}
                </span>
            `;
        } else {
            pingCell.innerHTML = '<span class="text-neutral-400">—</span>';
        }
    }
    
    // Update status
    const statusCell = row.querySelector('[data-status]');
    if (statusCell) {
        const statusConfig = {
            excellent: { bg: 'bg-emerald-500', text: 'Excellent' },
            good: { bg: 'bg-green-500', text: 'Good' },
            fair: { bg: 'bg-amber-500', text: 'Fair' },
            poor: { bg: 'bg-red-500', text: 'Poor' },
            unknown: { bg: 'bg-neutral-400', text: 'Unknown' }
        };
        const cfg = statusConfig[session.ping_status] || statusConfig.unknown;
        statusCell.innerHTML = `
            <span class="inline-flex items-center gap-1 text-xs font-medium">
                <span class="w-2 h-2 rounded-full ${cfg.bg}"></span>
                ${cfg.text}
            </span>
        `;
    }
    
    // Update last ping time
    const lastPingCell = row.querySelector('[data-last-ping]');
    if (lastPingCell) {
        lastPingCell.textContent = session.last_ping_at || 'Never';
    }
}

function getPingColorClass(ping) {
    if (ping === null) return 'bg-neutral-100 text-neutral-700 dark:bg-neutral-900/50 dark:text-neutral-400';
    if (ping < 30) return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400';
    if (ping < 60) return 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400';
    if (ping < 100) return 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-400';
    return 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400';
}

// ============================================
// MANAGER DASHBOARD - Overview of all sessions
// ============================================
let lastManagerDataHash = '';

export function initManagerRealtime() {
    const dashboard = document.querySelector('[data-dashboard="manager"]');
    if (!dashboard) return;

    // Update timers every second
    setInterval(updateManagerTimers, 1000);
    
    // Poll for changes every 5 seconds
    setInterval(pollManagerData, 5000);
    
    // Initial update
    updateManagerTimers();
    pollManagerData();
}

function updateManagerTimers() {
    const now = new Date();
    
    document.querySelectorAll('[data-elapsed]').forEach(el => {
        const startStr = el.dataset.start;
        if (!startStr) return;
        const start = new Date(startStr);
        const elapsed = Math.floor((now - start) / 1000);
        el.textContent = formatHMS(elapsed);
    });
}

async function pollManagerData() {
    try {
        // Poll both customer sessions and pro gamer sessions
        const [staffResponse, supervisorResponse] = await Promise.all([
            axios.get('/staff/sessions/status').catch(() => ({ data: { sessions: [] } })),
            axios.get('/supervisor/gamer-sessions/active/json').catch(() => ({ data: { sessions: [] } })),
        ]);
        
        const staffSessions = staffResponse.data.sessions || [];
        const supervisorSessions = supervisorResponse.data.sessions || [];
        
        const currentHash = JSON.stringify({
            staff: staffSessions.map(s => `${s.id}:${s.status}`).sort(),
            supervisor: supervisorSessions.map(s => `${s.id}:${s.status}`).sort(),
        });
        
        if (lastManagerDataHash && currentHash !== lastManagerDataHash) {
            location.reload();
        }
        lastManagerDataHash = currentHash;
        
        // Update stats in real-time
        updateManagerStats(staffSessions, supervisorSessions);
        
        const lastUpdated = document.getElementById('last-updated-manager');
        if (lastUpdated) {
            lastUpdated.textContent = 'Updated ' + new Date().toLocaleTimeString();
        }
    } catch (e) {
        console.error('Manager data poll failed:', e);
    }
}

function updateManagerStats(staffSessions, supervisorSessions) {
    // Update active customer sessions count
    const activeCustomers = staffSessions.filter(s => s.status === 'active').length;
    const pendingCustomers = staffSessions.filter(s => s.status === 'pending').length;
    
    const activeCustomersEl = document.getElementById('stat-active-customers');
    if (activeCustomersEl) {
        activeCustomersEl.textContent = activeCustomers;
    }
    
    // Update active pro gamer sessions count
    const activeGamers = supervisorSessions.filter(s => s.status === 'active').length;
    const pendingGamers = supervisorSessions.filter(s => s.status === 'pending').length;
    
    const activeGamersEl = document.getElementById('stat-active-gamers');
    if (activeGamersEl) {
        activeGamersEl.textContent = activeGamers;
    }
    
    // Update total active PCs
    const occupiedPCs = new Set();
    staffSessions.forEach(s => {
        if (s.status === 'active' || s.status === 'pending') {
            occupiedPCs.add(`customer-${s.pc_number}`);
        }
    });
    supervisorSessions.forEach(s => {
        if (s.status === 'active' || s.status === 'pending') {
            occupiedPCs.add(`gamer-${s.pc_number}`);
        }
    });
    
    const totalActivePCsEl = document.getElementById('stat-total-active-pcs');
    if (totalActivePCsEl) {
        totalActivePCsEl.textContent = occupiedPCs.size;
    }
}

// ============================================
// AUTO-INITIALIZATION
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    initStaffRealtime();
    initSupervisorRealtime();
    initManagerRealtime();
});

// Export for manual initialization if needed
export default {
    formatHMS,
    initStaffRealtime,
    initSupervisorRealtime,
    initManagerRealtime,
};

import axios from 'axios';
import { formatHMS, initSupervisorRealtime } from './realtime.js';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

// Initialize real-time updates for supervisor
initSupervisorRealtime();

const form = document.getElementById('supervisor-start-form');
const submitBtn = document.getElementById('supervisor-start-submit');

if (form && submitBtn) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Starting...';
    const formData = new FormData(form);
    try {
      await axios.post(form.action, formData);
      // Reload the page to show the new session in the server-rendered table
      window.location.reload();
    } catch (err) {
      const firstError = Object.values(err.response?.data?.errors || {})[0]?.[0];
      alert(firstError || err.response?.data?.message || 'Could not start session. Please check the form inputs.');
      submitBtn.disabled = false;
      submitBtn.textContent = 'Start Session';
    }
  });
}

// Network monitoring - Check all pings button
const refreshPingBtn = document.getElementById('refresh-ping-btn');
if (refreshPingBtn) {
  refreshPingBtn.addEventListener('click', async () => {
    refreshPingBtn.disabled = true;
    refreshPingBtn.innerHTML = `
      <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      Checking...
    `;
    
    try {
      const response = await axios.post('/supervisor/network/check-all');
      const results = response.data.results;
      
      // Update the network status table with results
      results.forEach(result => {
        updatePingDisplay(result.pc_number, result.ping_latency);
      });
      
      // Show success feedback
      refreshPingBtn.innerHTML = `
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Done!
      `;
      
      setTimeout(() => {
        refreshPingBtn.innerHTML = `
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Check All Pings
        `;
        refreshPingBtn.disabled = false;
      }, 2000);
    } catch (err) {
      console.error('Failed to check pings:', err);
      refreshPingBtn.innerHTML = `
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Error
      `;
      
      setTimeout(() => {
        refreshPingBtn.innerHTML = `
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Check All Pings
        `;
        refreshPingBtn.disabled = false;
      }, 2000);
    }
  });
}

/**
 * Update the ping display for a specific PC
 */
function updatePingDisplay(pcNumber, pingLatency) {
  const networkBody = document.getElementById('network-status-body');
  if (!networkBody) return;
  
  const rows = networkBody.querySelectorAll('tr[data-session-id]');
  rows.forEach(row => {
    const pcCell = row.querySelector('td:first-child span');
    if (pcCell && parseInt(pcCell.textContent.trim()) === pcNumber) {
      const pingCell = row.querySelector('[data-ping]');
      const statusCell = row.querySelector('[data-status]');
      const lastPingCell = row.querySelector('[data-last-ping]');
      
      if (pingCell) {
        if (pingLatency !== null) {
          const colorClass = getPingColorClass(pingLatency);
          pingCell.innerHTML = `
            <span class="inline-flex items-center justify-center min-w-[3rem] rounded-full px-2.5 py-0.5 text-sm font-bold ${colorClass}">
              ${pingLatency}
            </span>
          `;
        } else {
          pingCell.innerHTML = '<span class="text-neutral-400">Timeout</span>';
        }
      }
      
      if (statusCell) {
        const status = getPingStatus(pingLatency);
        const statusConfig = {
          excellent: { bg: 'bg-emerald-500', text: 'Excellent' },
          good: { bg: 'bg-green-500', text: 'Good' },
          fair: { bg: 'bg-amber-500', text: 'Fair' },
          poor: { bg: 'bg-red-500', text: 'Poor' },
          unknown: { bg: 'bg-neutral-400', text: 'Timeout' }
        };
        const cfg = statusConfig[status];
        statusCell.innerHTML = `
          <span class="inline-flex items-center gap-1 text-xs font-medium">
            <span class="w-2 h-2 rounded-full ${cfg.bg}"></span>
            ${cfg.text}
          </span>
        `;
      }
      
      if (lastPingCell) {
        lastPingCell.textContent = 'Just now';
      }
    }
  });
}

function getPingColorClass(ping) {
  if (ping === null) return 'bg-neutral-100 text-neutral-700 dark:bg-neutral-900/50 dark:text-neutral-400';
  if (ping < 30) return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400';
  if (ping < 60) return 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400';
  if (ping < 100) return 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-400';
  return 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400';
}

function getPingStatus(ping) {
  if (ping === null) return 'unknown';
  if (ping < 30) return 'excellent';
  if (ping < 60) return 'good';
  if (ping < 100) return 'fair';
  return 'poor';
}

// Export for use in realtime.js if needed
export { updatePingDisplay };
import axios from 'axios';

const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
}

let currentEditPlayerId = null;

// Open edit modal
function openEditModal(playerId, playerData) {
    currentEditPlayerId = playerId;
    
    const form = document.getElementById('edit-player-form');
    if (!form) return;
    
    form.action = `/supervisor/players/${playerId}`;
    
    const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.value = val || '';
    };
    
    setVal('edit-gamer-name', playerData.name);
    setVal('edit-gamer-tag', playerData.tag);
    setVal('edit-role', playerData.role);
    setVal('edit-status', playerData.status || 'active');
    setVal('edit-contact', playerData.contact);
    setVal('edit-email', playerData.email);
    
    const modal = document.getElementById('edit-player-modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

// Close edit modal
function closeEditModal() {
    const modal = document.getElementById('edit-player-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    currentEditPlayerId = null;
}

// Confirm delete
function confirmDelete(form) {
    const btn = form.querySelector('button[type="submit"]');
    const playerName = btn?.textContent?.trim() || 'this player';
    return confirm(`Remove this player from the team?`);
}

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Edit buttons - use individual data attributes
    document.querySelectorAll('[data-edit-player]').forEach(button => {
        button.addEventListener('click', function() {
            const playerId = this.dataset.editPlayer;
            const playerData = {
                name: this.dataset.playerName,
                tag: this.dataset.playerTag,
                role: this.dataset.playerRole,
                contact: this.dataset.playerContact,
                email: this.dataset.playerEmail,
                status: this.dataset.playerStatus,
                notes: this.dataset.playerNotes
            };
            openEditModal(playerId, playerData);
        });
    });

    // Close modal buttons (all elements with data-close-modal)
    document.querySelectorAll('[data-close-modal]').forEach(el => {
        el.addEventListener('click', closeEditModal);
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeEditModal();
    });

    // Delete form confirmations
    document.querySelectorAll('[data-delete-form]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirmDelete(this)) {
                e.preventDefault();
            }
        });
    });
});

// Export for global access if needed
window.supervisorPlayers = {
    openEditModal,
    closeEditModal
};

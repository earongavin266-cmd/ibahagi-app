let currentDeleteFormId = null;

function openUniqueModal(postId) {
    currentDeleteFormId = 'deleteForm_' + postId;
    const overlay = document.getElementById('deleteModalOverlay');
    const modal = document.getElementById('deleteModal');
    
    overlay.style.display = 'flex';
    // Small timeout to allow the display:flex to register before animating
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeUniqueModal() {
    const overlay = document.getElementById('deleteModalOverlay');
    const modal = document.getElementById('deleteModal');
    
    modal.classList.remove('show');
    // Wait for the animation to finish before hiding the overlay
    setTimeout(() => overlay.style.display = 'none', 300);
}

// Global click listener for the confirm button
document.addEventListener('DOMContentLoaded', function() {
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    if(confirmBtn) {
        confirmBtn.onclick = function() {
            if(currentDeleteFormId) {
                document.getElementById(currentDeleteFormId).submit();
            }
        };
    }
});
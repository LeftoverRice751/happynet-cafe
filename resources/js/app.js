// Apply dynamic widths to attendance progress bars
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.attendance-bar[data-width]').forEach(function(bar) {
        bar.style.width = bar.dataset.width + '%';
    });
});

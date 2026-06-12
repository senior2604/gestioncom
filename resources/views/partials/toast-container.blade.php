{{-- resources/views/partials/toast-container.blade.php --}}
{{-- Container pour les notifications toast --}}

<div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2">
    {{-- Les toasts seront injectés ici par JavaScript --}}
</div>

@push('scripts')
<script>
// Fonction utilitaire pour afficher un toast
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500',
    };
    
    toast.className = `${colors[type] || colors.info} text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in`;
    toast.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" class="ml-2 hover:opacity-75">&times;</button>
    `;
    
    container.appendChild(toast);
    
    // Auto-dismiss après 5 secondes
    setTimeout(() => toast.remove(), 5000);
}
</script>
@endpush
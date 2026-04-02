// public/js/popup.js

document.addEventListener('DOMContentLoaded', function() {
    // Vérifie si le message flash "success" est présent dans la session
    if (document.getElementById('flash-success')) {
        // Affiche une pop-up avec le message
        alert('Bien connecté');
    }
});

import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        url: String, // La route qui va procéder au changement de statut (admin_comment_toggle_status)
        approved: Boolean, // Le statut actuel
    }
    // Deux cibles dans l'ordre : le bouton qui déclenche l'action et le badge qui contient le statut. J'en fais des targets
    // Parce que je vais avoir besoin d'en modifier le texte une fois le statut mis à jour. 
    static targets = ['button', 'badge']

    // On prépare bien une fonction async...
    async toggle() {
        this.buttonTarget.disabled = true; // Je désactive le bouton une fois qu'il a été cliqué pour éviter les double clicks intempestifs

        try {
            // on reprend l'URL dans urlValue et on envoie une requête PATCH. L'id du commentaire à modifier est comprise dans l'URL (voir le HTML)
            const response = await fetch(this.urlValue, {
                method: 'PATCH',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            // if (!response.ok) throw new Error('Erreur réseau');
            if (!response.ok) {
                throw new Error(`Erreur ${response.status}`);
            }

            const data = await response.json();

            // Mise à jour de l'état local
            this.approvedValue = data.approved;
            // Mise à jour des boutons et badges pour plus de clarté 
            this.#updateTexts();

        } catch (error) {
            console.error('Erreur lors du toggle :', error);
            alert('Une erreur est survenue.');
        } finally {
            // On réactive le bouton une fois les modifications faites :) 
            this.buttonTarget.disabled = false;
        }
    }

    #updateTexts() {

        // Ici, selon la valeur de la value "approved", on change les classes et les textes du badge et du bouton

        const approved = this.approvedValue;

        // Badge
        this.badgeTarget.textContent  = approved ? 'Approuvé' : 'En attente';
        this.badgeTarget.className = approved
            ? 'badge bg-success'
            : 'badge bg-warning text-dark';

        // Bouton
        this.buttonTarget.textContent = approved ? '✕ Désapprouver' : '✓ Approuver';
        this.buttonTarget.className = approved
            ? 'btn btn-sm btn-outline-danger'
            : 'btn btn-sm btn-outline-success';
    }
}
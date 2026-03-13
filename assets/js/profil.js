import '../styles/profil.css';

class Profil {
    constructor() {
        console.log('Profil initialisé');

        this.form = document.querySelector('#fichier_user');
        this.fileInput = document.querySelector('input[type="file"]');
        this.preview = document.getElementById('file-preview');
        this.themeSelect = document.querySelector('select[name="theme"]');

        this.init();
    }

    init() {
        if (this.fileInput) {
            this.fileInput.addEventListener('change', e => this.previewFile(e));
        }

        if (this.form) {
            this.form.addEventListener('submit', e => this.submitForm(e));
        }

        if (this.themeSelect) {
            this.themeSelect.addEventListener('change', e => this.changeTheme(e));
        }
    }

    previewFile(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                if (!this.preview) {
                    this.preview = document.createElement('img');
                    this.preview.id = 'file-preview';
                    this.form.prepend(this.preview);
                }
                this.preview.src = e.target.result;
                this.preview.style.width = '120px';
                this.preview.style.height = '120px';
                this.preview.style.borderRadius = '50%';
                this.preview.style.marginBottom = '10px';
                this.preview.style.objectFit = 'cover';
                this.preview.style.border = '3px solid #f8bbd0';
            };
            reader.readAsDataURL(file);
        } else {
            if (!this.preview) {
                this.preview = document.createElement('div');
                this.preview.id = 'file-preview';
                this.form.prepend(this.preview);
            }
            this.preview.textContent = file.name;
        }
    }

    async submitForm(event) {
        event.preventDefault();
        const formData = new FormData(this.form);

        try {
            const response = await fetch(this.form.action, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error('Erreur serveur');

            // Affichage notification girly
            this.showNotification(' Fichier envoyé avec succès !', 'success');

            // Optionnel : reset formulaire et preview
            this.form.reset();
            if (this.preview) this.preview.remove();

        } catch (err) {
            console.error(err);
            this.showNotification('😢 Erreur lors de l\'envoi du fichier.', 'error');
        }
    }

    changeTheme(event) {
        const value = event.target.value;
        let color = '#fff0f5'; // default rose pastel
        if (value === 'violet') color = '#e1bee7';
        else if (value === 'bleu') color = '#bbdefb';
        document.body.style.backgroundColor = color;
        this.showNotification(`🌸 Thème changé en ${value} !`, 'info');
    }

    showNotification(message, type = 'info') {
        const div = document.createElement('div');
        div.textContent = message;
        div.className = `notification ${type}`;
        div.style.position = 'fixed';
        div.style.top = '20px';
        div.style.right = '20px';
        div.style.background = type === 'success' ? '#f48fb1' : type === 'error' ? '#e57373' : '#ba68c8';
        div.style.color = 'white';
        div.style.padding = '10px 15px';
        div.style.borderRadius = '10px';
        div.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
        div.style.zIndex = 1000;
        div.style.fontWeight = 'bold';
        document.body.appendChild(div);

        setTimeout(() => div.remove(), 3000);
    }
}

// Démarrage quand la page est prête
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('#fichier_user')) {
        window.monProfil = new Profil();
    }
});

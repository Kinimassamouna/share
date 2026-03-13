import '../styles/chat.css';

class Chat {
  constructor() {
    this.messagesDiv = document.getElementById('messagesContainer');
    this.input = document.getElementById('message-input');
    this.btn = document.getElementById('envoyer');
    this.form = document.getElementById('chat-form');

    this.chatContainer = document.querySelector('.chat-container');

    // Base path compatible Nuage Péda (/share)
    this.basePath = window.location.pathname.startsWith('/share') ? '/share' : '';

    this.userId = this.chatContainer?.dataset.userId ?? null;
    this.userName = this.chatContainer?.dataset.userName ?? 'Anonyme';

    this.init();
  }

  init() {
    if (this.form) {
      this.form.addEventListener('submit', (e) => {
        e.preventDefault();
        this.envoyerMessage();
      });
    }

    if (this.btn) {
      this.btn.addEventListener('click', (e) => {
        e.preventDefault();
        this.envoyerMessage();
      });
    }

    this.chargerMessages();
    setInterval(() => this.verifierMessages(), 3000);
  }

  apiUrl(path) {
    return `${this.basePath}${path}`;
  }

  async envoyerMessage() {
    const texte = (this.input?.value ?? '').trim();
    if (!texte) return;

    // ✅ affichage optimiste avec un id temporaire
    const tempId = 'temp-' + Date.now();

    this.afficherMessage({
      id: tempId,
      content: texte,
      author: this.userName,
      authorId: this.userId,
      createdAt: new Date().toISOString(),
    });

    this.input.value = '';

    try {
      const response = await fetch(this.apiUrl('/api/messages'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ texte }),
      });

      if (response.status === 403 || response.status === 401) {
        this.afficherErreur("Vous n'êtes pas connecté(e).");
        return;
      }

      if (!response.ok) throw new Error('Erreur serveur');

      const data = await response.json();

      // ✅ Remplacer le message temporaire par le message réel renvoyé par l’API
      if (data?.message?.id) {
        const tempEl = document.querySelector(`[data-id="${tempId}"]`);
        if (tempEl) tempEl.remove();
        this.afficherMessage(data.message);
      }
    } catch (erreur) {
      console.error('Erreur envoi:', erreur);
      this.afficherErreur('Message non envoyé, réessayez');
    }
  }

  async chargerMessages() {
    try {
      const response = await fetch(this.apiUrl('/api/messages'));

      if (response.status === 403 || response.status === 401) {
        this.afficherErreur("Vous n'êtes pas connecté(e).");
        return;
      }

      if (!response.ok) throw new Error('Erreur chargement');

      const messages = await response.json();

      // ✅ éviter les doublons si la fonction est relancée
      if (this.messagesDiv) this.messagesDiv.innerHTML = '';

      messages.forEach((msg) => this.afficherMessage(msg));
      this.scrollBas();
    } catch (erreur) {
      console.error('Erreur chargement:', erreur);
      this.afficherErreur('Impossible de charger les messages.');
    }
  }

  async verifierMessages() {
    try {
      const response = await fetch(this.apiUrl('/api/messages/derniers'));

      if (response.status === 403 || response.status === 401) {
        // Option : ne pas spammer d’erreurs en boucle, on stop silencieusement
        return;
      }

      if (!response.ok) return;

      const nouveaux = await response.json();

      nouveaux.forEach((msg) => {
        if (!document.querySelector(`[data-id="${msg.id}"]`)) {
          this.afficherMessage(msg);
        }
      });
    } catch (erreur) {
      console.error('Erreur vérification:', erreur);
    }
  }

  afficherMessage(msg) {
    if (!this.messagesDiv) return;

    const messageDiv = document.createElement('div');

    const estMoi =
      msg.authorId != null &&
      this.userId != null &&
      String(msg.authorId) === String(this.userId);

    messageDiv.className = `message ${estMoi ? 'moi' : 'autre'}`;
    messageDiv.dataset.id = msg.id;

    const dateISO = msg.createdAt ?? new Date().toISOString();
    const date = new Date(dateISO);
    const heure = date.getHours().toString().padStart(2, '0');
    const minutes = date.getMinutes().toString().padStart(2, '0');

    const author = msg.author ?? 'Anonyme';
    const content = msg.content ?? '';

    messageDiv.innerHTML = `
      <div class="message-info">
        <strong>${this.protegerHTML(author)}</strong>
        <span class="heure">${heure}:${minutes}</span>
      </div>
      <div class="message-texte">${this.protegerHTML(content)}</div>
    `;

    this.messagesDiv.appendChild(messageDiv);
    this.scrollBas();
  }

  afficherErreur(texte) {
    if (!this.messagesDiv) return;
    const div = document.createElement('div');
    div.className = 'erreur';
    div.textContent = texte;
    this.messagesDiv.appendChild(div);
  }

  scrollBas() {
    if (this.messagesDiv) {
      this.messagesDiv.scrollTop = this.messagesDiv.scrollHeight;
    }
  }

  protegerHTML(texte) {
    const div = document.createElement('div');
    div.textContent = texte;
    return div.innerHTML;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.chat-container')) {
    window.monChat = new Chat();
  }
});
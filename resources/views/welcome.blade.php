<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WhatsApp API - Connexion</title>

  <!-- Google Fonts: Outfit -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS (via CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Heroicons (icônes) -->
  <script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.min.js"></script>

  <!-- Configuration Tailwind -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Outfit', 'system-ui', 'sans-serif'],
          },
          colors: {
            whatsapp: '#25D366',
            'whatsapp-dark': '#128C7E',
          },
        },
      },
    }
  </script>

  <style>
    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid #25D366;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body class="min-h-screen bg-black flex items-center justify-center p-4 font-sans">

  <div class="w-full max-w-md">
    <div class="bg-white rounded-3xl shadow-2xl p-8 space-y-6">

      <!-- Header -->
      <div class="text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-whatsapp rounded-full mb-4">
          <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.198-.347.223-.644.075-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 5.44h-.004c-1.714-.001-3.391-.785-4.705-2.225l-.357-.283-3.482.914 1.02-3.395-.24-.37c-1.495-2.308-1.858-5.304-.79-7.992 1.068-2.688 3.56-4.462 6.392-4.462 1.826 0 3.547.713 4.834 2.006 1.287 1.293 2.006 3.015 2.006 4.834 0 3.83-2.774 6.322-6.674 6.322m6.307-12.642c-1.55-1.55-3.608-2.404-5.8-2.404-4.517 0-8.194 3.677-8.194 8.194 0 1.444.376 2.85 1.094 4.094l-1.16 4.25 4.36-1.143c1.193.652 2.525.998 3.876.998 4.517 0 8.194-3.677 8.194-8.194 0-2.192-.854-4.25-2.404-5.8"/>
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">WhatsApp API</h1>
        <p class="text-sm text-gray-500 mt-1">Connectez votre compte en toute sécurité</p>
      </div>

      <!-- Session ID Input -->
      <div>
        <label for="sessionId" class="block text-sm font-medium text-gray-700 mb-2">
          Numéro whatsapp
        </label>
        <input
          type="text"
          id="sessionId"
          placeholder="Ex: 67030967"
          class="w-full px-4 py-3 border border-gray-300 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-whatsapp focus:border-transparent transition"
        />
      </div>

      <!-- Create Session Button -->
      <button
        id="createBtn"
        class="w-full py-3.5 bg-whatsapp-dark text-white font-semibold rounded-xl shadow-md hover:bg-whatsapp-dark transition duration-200 flex items-center justify-center space-x-2"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Créer une session</span>
      </button>

      <!-- Loading Spinner -->
      <div id="loading" class="hidden text-center py-4">
        <div class="spinner"></div>
        <p class="text-sm text-gray-600 mt-3">Connexion en cours...</p>
      </div>

      <!-- Status Message -->
      <div id="status" class="hidden text-sm font-medium text-center py-3 px-4 rounded-lg"></div>

      <!-- QR Code Container -->
      <div id="qrContainer" class="hidden text-center space-y-4">
        <p class="text-lg font-semibold text-gray-800">Scannez le QR Code</p>
        <div class="inline-block p-4 bg-white rounded-2xl shadow-inner border-4 border-whatsapp">
          <img id="qrImage" alt="QR Code" class="max-w-full h-auto rounded-lg" />
        </div>
        <p class="text-xs text-gray-500">
          Ouvrez WhatsApp → <strong>Appareils connectés</strong> → <strong>Connecter un appareil</strong>
        </p>
      </div>

      <!-- Action Buttons -->
      <div id="actions" class="hidden flex gap-3">
        <button
          id="refreshBtn"
          class="flex-1 py-2.5 bg-gray-600 text-white font-medium rounded-xl hover:bg-gray-700 transition flex items-center justify-center space-x-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11.418 11.418V15h-.582m-15.356-2A8.001 8.001 0 0015.418 15m0 0H15"/>
          </svg>
          <span>Actualiser</span>
        </button>
        <button
          id="logoutBtn"
          class="flex-1 py-2.5 bg-red-600 text-white font-medium rounded-xl hover:bg-red-700 transition flex items-center justify-center space-x-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          <span>Déconnexion</span>
        </button>
      </div>

    </div>
  </div>

  <!-- JavaScript (inchangé, juste adapté aux nouveaux IDs/classes) -->
  <script>
    const API_URL = 'http://localhost:3000';
    let currentSessionId = '';
    let statusInterval = null;

    const elements = {
      sessionId: document.getElementById('sessionId'),
      createBtn: document.getElementById('createBtn'),
      loading: document.getElementById('loading'),
      status: document.getElementById('status'),
      qrContainer: document.getElementById('qrContainer'),
      qrImage: document.getElementById('qrImage'),
      actions: document.getElementById('actions'),
      refreshBtn: document.getElementById('refreshBtn'),
      logoutBtn: document.getElementById('logoutBtn')
    };

    function showLoading(show) {
      elements.loading.classList.toggle('hidden', !show);
      elements.createBtn.disabled = show;
      elements.createBtn.innerHTML = show 
        ? `<span class="flex items-center justify-center space-x-2"><div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Connexion...</span></span>`
        : `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg><span>Créer Session & QR Code</span>`;
    }

    function showStatus(message, type = 'info') {
      const types = {
        success: 'bg-green-100 text-green-800 border border-green-300',
        error: 'bg-red-100 text-red-800 border border-red-300',
        info: 'bg-blue-100 text-blue-800 border border-blue-300'
      };
      elements.status.textContent = message;
      elements.status.className = `text-sm font-medium text-center py-3 px-4 rounded-lg ${types[type]} block`;
      setTimeout(() => {
        elements.status.classList.add('hidden');
      }, 5000);
    }

    async function createSession() {
      const sessionId = elements.sessionId.value.trim();
      if (!sessionId) return showStatus('Veuillez entrer un ID de session', 'error');

      currentSessionId = sessionId;
      showLoading(true);
      elements.qrContainer.classList.add('hidden');
      elements.actions.classList.add('hidden');

      try {
        const res = await fetch(`${API_URL}/session/create`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ session_id: sessionId })
        });
        const data = await res.json();

        if (res.ok) {
          showStatus('Session créée avec succès', 'success');
          setTimeout(getQRCode, 2000);
          startStatusCheck();
        } else {
          showStatus(data.error || 'Erreur inconnue', 'error');
          showLoading(false);
        }
      } catch (err) {
        showStatus('Erreur de connexion au serveur', 'error');
        showLoading(false);
      }
    }

    async function getQRCode() {
      try {
        const res = await fetch(`${API_URL}/session/qr/${currentSessionId}`);
        const data = await res.json();

        if (data.status === 'connected') {
          showStatus(`Connecté: ${data.phone}`, 'success');
          elements.qrContainer.classList.add('hidden');
          elements.actions.classList.remove('hidden');
          showLoading(false);
          stopStatusCheck();
        } else if (data.qr) {
          elements.qrImage.src = data.qr;
          elements.qrContainer.classList.remove('hidden');
          showStatus('Scannez le QR code avec WhatsApp', 'info');
          showLoading(false);
        } else {
          showStatus('En attente du QR code...', 'info');
          setTimeout(getQRCode, 2000);
        }
      } catch (err) {
        showStatus('Erreur lors de la récupération du QR', 'error');
        showLoading(false);
      }
    }

    async function checkStatus() {
      try {
        const res = await fetch(`${API_URL}/session/status/${currentSessionId}`);
        const data = await res.json();
        if (data.status === 'connected') {
          showStatus(`Connecté: ${data.phone}`, 'success');
          elements.qrContainer.classList.add('hidden');
          elements.actions.classList.remove('hidden');
          showLoading(false);
          stopStatusCheck();
        }
      } catch (err) {
        console.error('Erreur statut:', err);
      }
    }

    function startStatusCheck() {
      stopStatusCheck();
      statusInterval = setInterval(checkStatus, 3000);
    }

    function stopStatusCheck() {
      if (statusInterval) clearInterval(statusInterval);
    }

    async function logout() {
      if (!confirm('Voulez-vous vraiment vous déconnecter ?')) return;

      showLoading(true);
      try {
        const res = await fetch(`${API_URL}/session/logout/${currentSessionId}`, { method: 'POST' });
        const data = await res.json();

        if (res.ok) {
          showStatus('Déconnexion réussie', 'success');
          elements.qrContainer.classList.add('hidden');
          elements.actions.classList.add('hidden');
          currentSessionId = '';
        } else {
          showStatus(data.error || 'Erreur', 'error');
        }
      } catch (err) {
        showStatus('Erreur lors de la déconnexion', 'error');
      }
      showLoading(false);
    }

    // Events
    elements.createBtn.addEventListener('click', createSession);
    elements.refreshBtn.addEventListener('click', () => { showLoading(true); getQRCode(); });
    elements.logoutBtn.addEventListener('click', logout);
    elements.sessionId.addEventListener('keypress', e => e.key === 'Enter' && createSession());
  </script>
</body>
</html>
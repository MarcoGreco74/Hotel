// Caricato dal footer come type="module"

import { initNavbar, initSmoothScroll } from "./components/navbar.js";
import { initCookieBanner } from "./components/cookie.js";
import { initLoginPage } from "./pages/login.js";
import "./components/room.js?v=20260422-1";

function initDisplayCamLinks() {
  document.querySelectorAll('a.display-cam-link, a[href^="javascript:displayCam("]').forEach(link => {
    let camera = link.dataset.camera || null;
    if (!camera) {
      const href = link.getAttribute('href');
      const match = href.match(/^javascript:displayCam\((\d+)\);$/);
      if (match) camera = match[1];
    }
    if (!camera) return;
    link.href = '#';
    link.addEventListener('click', event => {
      event.preventDefault();
      if (typeof window.displayCam === 'function') {
        window.displayCam(camera);
      } else {
        console.warn('displayCam non è definita', camera);
      }
    });
  });
}

function initDailyClosureButton() {
  const button = document.getElementById('btnChiusuraGiornaliera');
  if (!button) return;

  const status = document.getElementById('chiusuraGiornalieraStatus');

  button.addEventListener('click', async () => {
    const confirmed = window.confirm('Confermi la chiusura giornaliera BB per tutte le camere occupate?');
    if (!confirmed) return;

    button.disabled = true;
    if (status) {
      status.textContent = 'Elaborazione in corso...';
    }

    try {
      const response = await fetch(`${window.SITE_URL}actions/chiusuraGiornaliera.php`, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const data = await response.json();

      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Errore durante la chiusura giornaliera');
      }

      if (status) {
        status.textContent = `BB inseriti: ${data.processed_count} | Gia presenti: ${data.skipped_count}`;
      }

      const processedRooms = Array.isArray(data.processed_rooms) && data.processed_rooms.length > 0
        ? `Camere aggiornate: ${data.processed_rooms.join(', ')}`
        : 'Nessuna camera da aggiornare.';

      window.alert(
        `${data.message}\nData: ${data.date}\nCamere occupate: ${data.occupied_count}\nNuovi BB: ${data.processed_count}\nGia presenti oggi: ${data.skipped_count}\n${processedRooms}`
      );

      const currentRoom = sessionStorage.getItem('camera');
      if (currentRoom && typeof window.displayCam === 'function') {
        window.displayCam(currentRoom);
      }
    } catch (error) {
      console.error(error);
      if (status) {
        status.textContent = 'Errore durante la chiusura giornaliera';
      }
      window.alert(error.message || 'Errore durante la chiusura giornaliera');
    } finally {
      button.disabled = false;
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  // ── Componenti globali ──
  initCookieBanner();
  initNavbar();
  initSmoothScroll();
  initDisplayCamLinks();
  initDailyClosureButton();

  // ── Routing per pagina ──
  // <body data-page="<?= $page ?>"> impostato in header.php
  const page = document.body.dataset.page;

  if (page === "login") {
        initLoginPage();
    }

});

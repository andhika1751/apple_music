document.addEventListener('DOMContentLoaded', () => {

  // ── Play / Pause ─────────────────────
  const playBtn       = document.getElementById('playBtn');
  const playIcon      = document.getElementById('playIcon');
  const progressTrack = document.getElementById('progressTrack');
  const topbarCenter  = document.getElementById('topbarCenter');
  let isPlaying = false, pct = 0, ticker = null;

  if (playBtn) {
    playBtn.addEventListener('click', () => {
      isPlaying = !isPlaying;
      playIcon.innerHTML = isPlaying
        ? '<rect x="5" y="4" width="4" height="16" rx="1"/><rect x="15" y="4" width="4" height="16" rx="1"/>'
        : '<path d="M5 4.5L19.5 12 5 19.5V4.5z"/>';
      progressTrack.classList.toggle('playing', isPlaying);
      topbarCenter.classList.toggle('playing', isPlaying);
      if (isPlaying) {
        ticker = setInterval(() => {
          pct = (pct + 0.2) % 100;
          document.getElementById('progressFill').style.width = pct + '%';
        }, 300);
      } else {
        clearInterval(ticker);
      }
    });
  }

  // ── Sign In mini popup (sidebar) ─────
  const signinBtn   = document.getElementById('signinBtn');
  const signinPopup = document.getElementById('signinPopup');
  const signinModal = document.getElementById('signinModal');

  if (signinBtn) {
    signinBtn.addEventListener('click', (e) => {
      e.preventDefault();
      signinPopup.classList.toggle('open');
    });
  }

  // klik Sign In di popup → buka modal
  document.querySelectorAll('.popup-item').forEach(item => {
    if (item.textContent.trim() === 'Sign In') {
      item.addEventListener('click', () => {
        signinPopup.classList.remove('open');
        signinModal.classList.add('open');
      });
    }
  });

  // tutup popup saat klik luar
  document.addEventListener('click', (e) => {
    if (signinPopup && signinBtn &&
        !signinPopup.contains(e.target) &&
        !signinBtn.contains(e.target)) {
      signinPopup.classList.remove('open');
    }
  });

  // ── Sign In Modal ────────────────────
  const modalClose    = document.getElementById('modalClose');
  const modalContinue = document.getElementById('modalContinue');

  function closeModal() { signinModal.classList.remove('open'); }

  if (modalClose)    modalClose.addEventListener('click', closeModal);
  if (modalContinue) modalContinue.addEventListener('click', closeModal);

  // klik overlay → tutup modal
  signinModal?.addEventListener('click', (e) => {
    if (e.target === signinModal) closeModal();
  });

  // ── Search glow ──────────────────────
  const sb = document.querySelector('.search-box');
  const si = document.querySelector('.search-inp');
  if (si) {
    si.addEventListener('focus', () => sb.style.background = 'rgba(255,255,255,.14)');
    si.addEventListener('blur',  () => sb.style.background = 'rgba(255,255,255,.09)');
  }

});

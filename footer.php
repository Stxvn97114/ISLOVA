<div class="fab-wrapper">
  <span class="fab-label">Scanner mon charm</span>
  <button class="fab-scanner" onclick="openQRModal()" title="Scanner mon charm">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
      <path d="M14 14h2v2h-2zM18 14h3M14 18v3M18 18h3v3h-3z"/>
    </svg>
  </button>
</div>

<div class="qr-modal" id="qrModal">
  <div class="qr-modal-box">
    <button class="qr-modal-close" onclick="closeQRModal()"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
    <h2 class="qr-modal-title">Scanner mon charm</h2>
    <p class="qr-modal-sub">Pointez la caméra sur le QR code de votre Lumi</p>
    <div class="qr-video-wrap">
      <video id="qrVideo" autoplay playsinline muted></video>
      <canvas id="qrCanvas"></canvas>
      <div class="qr-corner tl"></div><div class="qr-corner tr"></div>
      <div class="qr-corner bl"></div><div class="qr-corner br"></div>
      <div class="qr-scan-line"></div>
    </div>
    <p id="qrStatus">Démarrage de la caméra…</p>
    <div class="qr-divider">ou saisir manuellement</div>
    <div class="qr-manual-row">
      <input type="text" id="qrManualInput" placeholder="Ex : hibiscus, colibri…" />
      <button class="btn-green-sm" onclick="submitManualQR()">Valider</button>
    </div>
  </div>
</div>

<footer>
    <div>
        <div class="footer-logo">ISLOVA</div>
        <div class="footer-tag">Chaque charm raconte une histoire</div>
    </div>
    <p class="footer-copy">© <?php echo date('Y'); ?> ISLOVA — Guadeloupe</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
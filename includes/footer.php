<?php $footerCompact = $footerCompact ?? false; ?>
  <footer class="site-footer <?= $footerCompact ? 'site-footer-compact' : '' ?>">
    <div class="footer-contact">
      <a href="mailto:dispusip@surabaya.go.id"><i class="fa-solid fa-envelope"></i> dispusip@surabaya.go.id</a>
      <span><i class="fa-solid fa-location-dot"></i> Jl. Tunjungan No. 1-3 (Gedung Siola) lt 4</span>
      <span><i class="fa-solid fa-phone"></i> 0816246258</span>
    </div>
    <div class="footer-social">
      <i class="fa-brands fa-x-twitter"></i>
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-youtube"></i>
      <span>&copy; All Copyright Perpustakaan Umum Kota Surabaya</span>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>

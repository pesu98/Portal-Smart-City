  <button class="portal-back-top" type="button" aria-label="Back to top" hidden>
      <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M16 28V4M5 15 16 4l11 11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>
  <script src="{{ asset('js/back-to-top.js?v=' . (filemtime(public_path('js/back-to-top.js')))) }}" defer></script>
  <button class="portal-back-top" type="button" aria-label="Back to top" hidden>
      <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M16 28V4M5 15 16 4l11 11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>
  <script src="{{ asset('js/back-to-top.js?v=' . (filemtime(public_path('js/back-to-top.js')))) }}" defer></script>
  <footer id="contact">
      <div class="container footer-grid">
          <div class="footer-about"><a class="footer-logo" href="{{ portal_url('index.php') }}"><img class="smart-city-brand-logo" src="{{ asset('images/sip.png') }}" alt="Smart City Iskandar Puteri logo"><span><strong>SMART CITY</strong><strong>ISKANDAR PUTERI</strong></span></a>
              <p>A connected, sustainable and liveable city for everyone.</p>
          </div>
          <div>
              <h2 class="footer-title">Quick Links</h2>
              <ul class="footer-links">
                  <li><a href="{{ portal_url('index.php') }}">Home</a></li>
                  <li><a href="{{ portal_url('domains.php') }}">Domains</a></li>
                  @if(config('portal.dashboard_enabled'))
                  <li><a href="{{ portal_url('dashboard.php') }}">Dashboard</a></li>
                  @endif
                  <li><a href="{{ portal_url('initiatives.php') }}">Initiatives</a></li>
                  <li><a href="{{ portal_url('news.php') }}">News</a></li>
                  <li><a href="{{ portal_url('gallery.php') }}">Gallery</a></li>
              </ul>
          </div>
          <div>
              <h2 class="footer-title">About</h2>
              <ul class="footer-links">
                  <li><a href="{{ portal_url('about.php') }}">Iskandar Puteri</a></li>
                  <li><a href="{{ portal_url('governance.php') }}">Governance</a></li>
                  <li><a href="{{ portal_url('journey.php') }}">Journey</a></li>
                  <li><a href="{{ portal_url('achievements.php') }}">Achievements</a></li>
              </ul>
          </div>
          <div>
              <h2 class="footer-title">Contact Us</h2>
              <p class="contact-item"><i class="fa-solid fa-location-dot"></i> Iskandar Puteri, Johor, Malaysia</p>
              <p class="contact-item"><i class="fa-solid fa-envelope"></i> info@mbip.gov.my</p>
              <p class="contact-item"><i class="fa-solid fa-phone"></i> +60 7 555 5000</p>
          </div>
      </div>
      <div class="footer-bottom">
          <div class="container footer-bottom-inner"><span>© <span id="year">2026</span> Bandar Pintar Iskandar Puteri. All rights reserved.</span><span><a href="#contact">Privacy Policy</a><a href="#contact">Terms of Use</a><a href="#top">Site Map</a></span></div>
      </div>
  </footer>

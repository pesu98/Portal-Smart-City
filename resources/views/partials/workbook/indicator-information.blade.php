<aside class="its-card wb-one-information wb-indicator-information its-section" aria-labelledby="indicator-information-title">
  <h2 id="indicator-information-title"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Indicator overview</h2>
  <span class="wb-verification-badge wb-indicator-id-badge">IND-{{ str_pad($indicator->number, 2, '0', STR_PAD_LEFT) }}</span>
  <div class="wb-one-info-block">
    <p class="wb-overview-text" lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
    <p class="its-note">Original Malay source text is retained wherever an English translation is unavailable. No automatic translation is used.</p>
  </div>
  <div class="wb-one-info-block wb-one-verification">
    <h3>Verification status</h3>
    <span class="wb-verification-badge{{ $pending ? ' is-pending' : ($review ? ' is-review' : ' is-confirmed') }}">{{ $verificationText }}</span>
  </div>
</aside>

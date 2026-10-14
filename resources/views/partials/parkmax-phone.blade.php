
<div class="pm-phone" aria-label="Illustrative {!! htmlspecialchars($screen) !!} screen">
  <div class="pm-phone-speaker"></div><strong class="pm-app-name">ParkMax@MBIP</strong>
  <span class="pm-screen-title">{!! htmlspecialchars($screen) !!}</span>
  @if($screen === 'Dashboard')
    <div class="pm-balance"><small>Parking balance</small><strong>RM 25.00</strong></div>
    <div class="pm-app-grid"><span>Pay Parking</span><span>E-Coupon</span><span>Balance</span><span>History</span></div>
    <div class="pm-field">Vehicle · JXX 1234</div><div class="pm-app-map"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Parking made simple</span></div>
  @elseif($screen === 'Pay Parking')
    <div class="pm-field">Vehicle · JXX 1234</div><div class="pm-field">Zone · Select parking zone</div>
    <div class="pm-durations"><span>1 hr</span><span class="chosen">2 hr</span><span>3 hr</span></div><div class="pm-app-map"><i class="fa-solid fa-square-parking" aria-hidden="true"></i><span>Your parking, connected</span></div><div class="pm-app-button">Pay parking</div>
  @else
    <div class="pm-field">E-Coupon A</div><div class="pm-field chosen">E-Coupon B <i class="fa-solid fa-check" aria-hidden="true"></i></div><div class="pm-field">E-Coupon C</div><div class="pm-app-map"><i class="fa-solid fa-ticket" aria-hidden="true"></i><span>Ready when you are</span></div><div class="pm-app-button">Buy e-coupon</div>
  @endif
</div>

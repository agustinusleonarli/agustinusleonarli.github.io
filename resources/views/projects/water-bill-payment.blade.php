    <article class="proj proj--split proj--flip" aria-labelledby="air-judul">
      <header class="proj__head">
        <div>
          <h3 id="air-judul">Water Bill Payment</h3>
          <p class="status status--live">Live</p>
        </div>
      </header>
      <div class="proj__text">
        <p class="proj__what">Payment pages that open inside a regional water utility's mobile app. Customers pay their monthly water bill or a new-connection fee by bank virtual account, e-wallet, or QRIS, and the utility's system hears about it as soon as the money arrives.</p>
        <h4>What I Did</h4>
        <ul class="ticks">
          <li>Single sign-on from the native app, using AES-256 encrypted parameters</li>
          <li>Bill inquiry, then virtual accounts at five banks, plus e-wallet and QRIS</li>
          <li>Signed payment callbacks in both directions, with automatic retries</li>
          <li>PDF payment receipts and a log line for every step of a payment</li>
        </ul>
        <dl class="facts">
          <div><dt>Platform</dt><dd>Web, inside a mobile app</dd></div>
          <div><dt>Stack</dt><dd><ul class="chips"><li>CodeIgniter 3</li><li>PHP</li><li>MySQL</li></ul></dd></div>
        </dl>
      </div>

      <div class="proj__media">
        <div class="stage stage--pair" data-ui aria-hidden="true">
          <div class="frame frame--phone wp">
            <div class="wp__bar"><span class="wp__back">‹</span>Payment Method</div>
            <div class="wp__body">
              <p class="wp__group">Virtual Account</p>
              <ul class="wp__list">
                <li class="is-on"><span class="wp__mark">BRI</span>Bank BRI<i></i></li>
                <li><span class="wp__mark">BNI</span>Bank BNI<i></i></li>
                <li><span class="wp__mark">BCA</span>Bank BCA<i></i></li>
                <li><span class="wp__mark">PMT</span>Permata Bank<i></i></li>
                <li><span class="wp__mark">MBK</span>Maybank<i></i></li>
              </ul>
              <p class="wp__group">E-Wallet</p>
              <ul class="wp__list">
                <li><span class="wp__mark">DNA</span>Dana<i></i></li>
                <li><span class="wp__mark">OVO</span>Ovo<i></i></li>
              </ul>
            </div>
            <div class="wp__foot"><span class="wp__btn">Continue</span></div>
          </div>

          <div class="frame frame--phone wp">
            <div class="wp__bar"><span class="wp__back">‹</span>Payment</div>
            <div class="wp__body">
              <div class="wp__card wp__card--center">
                <span class="wp__wait">Waiting for payment</span>
                <p class="wp__muted">Total bill</p>
                <p class="wp__total">Rp 87,500</p>
                <p class="wp__muted">Pay before 20 Nov 2026, 14:00</p>
              </div>
              <div class="wp__card">
                <p class="wp__muted">Bank BRI</p>
                <p class="wp__va"><b>8881 0012 3456 7890</b><span class="wp__copy">Copy</span></p>
              </div>
              <div class="wp__card">
                <p class="wp__title">Bill details</p>
                <dl class="wp__rows">
                  <div><dt>Customer</dt><dd>Sa*** P*****</dd></div>
                  <div><dt>Customer ID</dt><dd>00012345</dd></div>
                  <div><dt>Period</dt><dd>Nov 2026</dd></div>
                  <div><dt>Water bill</dt><dd>Rp 85,000</dd></div>
                  <div><dt>Admin fee</dt><dd>Rp 2,500</dd></div>
                  <div class="wp__sum"><dt>Total</dt><dd>Rp 87,500</dd></div>
                </dl>
              </div>
            </div>
            <div class="wp__foot"><span class="wp__btn">Done</span></div>
          </div>
        </div>
      </div>
    </article>

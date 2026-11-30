    <article class="proj proj--lead" aria-labelledby="ra-judul">
      <header class="proj__head">
        <div>
          <h3 id="ra-judul">Ruang Arsitek</h3>
          <p class="status status--live">Live on the web</p>
        </div>
      </header>

      <div class="stage stage--duo" data-ui aria-hidden="true">
        <div class="frame frame--browser">
          <div class="frame__bar"><p class="frame__url">ruangarsitekweb.com</p></div>
          <div class="ui">
            <div class="rab__head">
              <img src="images/ruang-arsitek-logo.png" width="1600" height="1600" alt="">
              <div><p class="rab__title">Cost estimate, 1-storey house, 6 × 12 m</p><p class="ui__muted">Jakarta regional prices, sample data</p></div>
            </div>
            <table class="rab__table">
              <thead><tr><th>Work item</th><th>Volume</th><th>Amount</th></tr></thead>
              <tbody>
                <tr><td>Foundation excavation</td><td>18 m³</td><td>Rp 2,340,000</td></tr>
                <tr><td>Stone foundation</td><td>12 m³</td><td>Rp 14,160,000</td></tr>
                <tr><td>Red brick walls</td><td>148 m²</td><td>Rp 22,940,000</td></tr>
                <tr><td>Plastering</td><td>296 m²</td><td>Rp 19,240,000</td></tr>
                <tr><td>Light steel roof frame</td><td>86 m²</td><td>Rp 17,630,000</td></tr>
              </tbody>
              <tfoot><tr><td colspan="2">Subtotal</td><td>Rp 76,310,000</td></tr></tfoot>
            </table>
            <div class="ui__row"><span class="ui__chip">Export PDF</span><span class="ui__chip">Export Excel</span></div>
          </div>
        </div>
        <div class="frame frame--phone">
          <div class="ui ui--chat">
            <p class="ui__apptitle">New chat</p>
            <p class="bubble bubble--me">I want to build a 6x12 single-storey house in Jakarta, budget 300 million.</p>
            <p class="bubble">For 72 m² in Jakarta, a rough range is Rp 250 to 320 million. Shall I draft the cost estimate?</p>
            <span class="ui__button">Create estimate</span>
          </div>
        </div>
      </div>

      <div class="proj__body">
        <p class="proj__what">A building-cost consultant for everyday homeowners. Users describe their plans in plain words and get a cost estimate (RAB) based on official regional prices, ready to export to PDF and Excel.</p>
        <div class="proj__detail">
          <h4>What I Did</h4>
          <ul class="ticks">
            <li>Laravel backend with one API serving both the web app and the Android app</li>
            <li>React web app and Flutter app, including monthly subscriptions</li>
            <li>A Python service that looks up construction prices by region</li>
          </ul>
          <dl class="facts">
            <div><dt>Platform</dt><dd>Web and Android</dd></div>
            <div><dt>Stack</dt><dd><ul class="chips"><li>Laravel</li><li>React</li><li>TypeScript</li><li>Flutter</li><li>Python</li></ul></dd></div>
          </dl>
        </div>
      </div>
    </article>

    <article class="proj proj--split" aria-labelledby="utj-judul">
      <header class="proj__head">
        <div>
          <h3 id="utj-judul">Booking and Commission Dashboard</h3>
          <p class="status">Not released, on hold by the client</p>
        </div>
      </header>
      <div class="proj__text">
        <p class="proj__what">Property sales staff record booking deposits from their phone or the web, with an ID card photo and proof of transfer. A manager approves or rejects with a reason, and reports and commissions are calculated automatically.</p>
        <h4>What I Did</h4>
        <ul class="ticks">
          <li>One Laravel backend for the web dashboard and the Flutter app</li>
          <li>Role-based access: sales, approver, principal, admin</li>
          <li>Encrypted ID card photos, with every view recorded in an audit log</li>
        </ul>
        <dl class="facts">
          <div><dt>Platform</dt><dd>Web and mobile</dd></div>
          <div><dt>Stack</dt><dd><ul class="chips"><li>Laravel</li><li>Flutter</li><li>MySQL</li></ul></dd></div>
        </dl>
      </div>

      <div class="proj__media">
        <div class="stage stage--duo" data-ui>
          <div class="frame frame--browser">
            <div class="frame__bar"><p class="frame__url">Booking dashboard</p></div>
            <div class="ui" id="demo-utj">
              <p class="ui__title">Booking deposit approvals</p>
              <div class="utj__sum">
                <p>Approved today <strong data-ok>Rp 0</strong></p>
                <p>Pending <strong data-wait>Rp 12,500,000</strong></p>
              </div>
              <ul class="utj__list">
                <li class="utj__row" data-nominal="5000000"><div><p class="utj__who">Buyer 1</p><p class="ui__muted">Unit A-12, Rp 5,000,000</p></div><div class="utj__act"><button type="button" data-aksi="setuju">Approve</button><button type="button" data-aksi="tolak">Reject</button></div></li>
                <li class="utj__row" data-nominal="7500000"><div><p class="utj__who">Buyer 2</p><p class="ui__muted">Unit B-03, Rp 7,500,000</p></div><div class="utj__act"><button type="button" data-aksi="setuju">Approve</button><button type="button" data-aksi="tolak">Reject</button></div></li>
              </ul>
              <p class="utj__empty" hidden>All of today's deposits are processed.</p>
              <button type="button" class="utj__reset" hidden>Reset demo</button>
            </div>
          </div>
          <div class="frame frame--phone bk" aria-hidden="true">
            <div class="bk__top">
              <div class="bk__hi">
                <div><p class="bk__name">Hi, Sales 1</p><p class="bk__role">Marketing</p></div>
                <span class="bk__bell"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg><span class="bk__badge">2</span></span>
                <span class="bk__avatar">S</span>
              </div>
              <div class="bk__tabs"><span>Today</span><span>This week</span><span class="is-on">This month</span></div>
              <p class="bk__label">My deposits approved this month</p>
              <p class="bk__amount">Rp 42,500,000</p>
              <p class="bk__sub">From 3 deposits. Last month Rp&nbsp;30,000,000.</p>
              <span class="bk__new">+ New deposit</span>
            </div>
            <div class="bk__body">
              <div class="bk__alert">
                <p class="bk__alert-title"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>Needs action</p>
                <p class="bk__alert-row">1 deposit rejected, needs revision<span>›</span></p>
                <p class="bk__alert-row">1 listing returned, needs fixes<span>›</span></p>
              </div>
              <div class="bk__card">
                <div class="bk__card-head"><div><p class="bk__card-title">My deposits</p><p class="bk__muted">All time, by status</p></div><span class="bk__link">See all</span></div>
                <ul class="bk__stats">
                  <li><b>2</b>Waiting</li>
                  <li><b>14</b>Approved</li>
                  <li class="bk__stats-no"><b>1</b>Rejected</li>
                  <li><b>1</b>Cancelled</li>
                </ul>
              </div>
            </div>
            <div class="bk__nav">
              <span class="is-on"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg>Home</span>
              <span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 11 12 4l9 7v9H3Z"/><path d="M10 20v-5h4v5"/></svg>Listing</span>
              <span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2Z"/><path d="M9 8h6M9 12h6"/></svg>Deposits</span>
              <span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 12V4h8l10 10-8 8Z"/><circle cx="7.5" cy="8.5" r="1.2"/></svg>Sales</span>
              <span><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>More</span>
            </div>
          </div>
        </div>
        <p class="proj__caption">This one works: press Approve or Reject and the totals update.</p>
      </div>
    </article>

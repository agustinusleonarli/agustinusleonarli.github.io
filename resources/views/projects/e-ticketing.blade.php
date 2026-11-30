    <article class="proj proj--stacked" aria-labelledby="tiket-judul">
      <header class="proj__head">
        <div>
          <h3 id="tiket-judul">E-Ticketing</h3>
          <p class="status">Migration in progress</p>
        </div>
      </header>
      <div class="proj__body">
        <p class="proj__what">Mitracomm Ekasarana's internal ticketing app, which I'm moving from CodeIgniter 3 to Laravel 13. It keeps using the existing production database, so no ticket history has to be migrated.</p>
        <div class="proj__detail">
          <h4>What I Did</h4>
          <ul class="ticks">
            <li>Ported the login, ticket, comment, attachment, and master data modules</li>
            <li>Role-based permissions with Spatie Permission</li>
            <li>Ticket export to Excel and a user activity log</li>
          </ul>
          <dl class="facts">
            <div><dt>Platform</dt><dd>Web, internal</dd></div>
            <div><dt>Stack</dt><dd><ul class="chips"><li>Laravel 13</li><li>Livewire 4</li><li>Tailwind CSS 4</li><li>MariaDB</li></ul></dd></div>
          </dl>
        </div>
      </div>

      <div class="stage" data-ui aria-hidden="true">
        <div class="et">
          <div class="et__bar">
            <div class="et__menu"><span class="is-on">Dashboard</span><span>Tickets</span><span>Reports</span><span>Settings</span><span>Admin</span></div>
            <div class="et__tools"><span class="et__new">+ New ticket</span><span class="et__sq"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg></span><span class="et__sq et__avatar">A</span></div>
          </div>

          <div class="et__main">
            <div class="et__summary">
              <p class="et__h">Ticket summary</p>
              <p class="et__muted">Good afternoon, admin</p>
              <div class="et__in">
                <p>Tickets in</p>
                <p class="et__big">120 <small>30 days</small></p>
                <svg viewBox="0 0 120 28" class="et__spark"><polyline points="0,14 10,18 20,9 30,20 40,12 50,16 60,7 70,19 80,11 90,15 100,10 112,22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="112" cy="22" r="2.6" fill="currentColor"/></svg>
              </div>
              <div class="et__open">
                <div class="et__open-head"><p>Still open</p><b>22</b></div>
                <ul><li><span>2</span>Today</li><li><span>5</span>1-7 d</li><li><span>9</span>8-30 d</li><li class="et__late"><span>6</span>30+ d</li></ul>
              </div>
            </div>

            <div class="et__gauge">
              <p class="et__gauge-top"><b>16</b>not closed, 30 days</p>
              <div class="et__dial">
                <svg viewBox="0 0 400 205">
                  <path d="M22 200 A178 178 0 0 1 378 200" fill="none" stroke="#F2792B" stroke-width="26" stroke-dasharray="2.4 5.2"/>
                  <path d="M62 200 A138 138 0 0 1 338 200" fill="none" stroke="#D5DCE6" stroke-width="1"/>
                  <path d="M92 200 A108 108 0 0 1 308 200 Z" fill="#1D2A3E"/>
                  <path d="M108 200 A92 92 0 0 1 292 200" fill="none" stroke="#3A4A62" stroke-width="7"/>
                  <path d="M108 200 A92 92 0 0 1 292 200" fill="none" stroke="#F2792B" stroke-width="7" pathLength="100" stroke-dasharray="87 100"/>
                </svg>
                <p class="et__pct"><b>87<small>%</small></b>closed</p>
                <span class="et__tag" style="left:9%;top:58%">Partner B <i>7</i></span>
                <span class="et__tag" style="left:24%;top:30%">Partner C <i>5</i></span>
                <span class="et__tag" style="left:47%;top:14%">Partner A <i>9</i></span>
                <span class="et__tag" style="left:66%;top:36%">Partner D <i>4</i></span>
              </div>
            </div>

            <div class="et__oldest">
              <div class="et__oldest-head"><p class="et__h">Oldest tickets</p><span class="et__pill">30 days</span></div>
              <ul>
                <li class="is-hot"><span class="et__ico">O</span><div><p>[Sample] Sender ID blocked</p><p class="et__muted">#10421 · Partner A · 30 days</p></div></li>
                <li><span class="et__ico">O</span><div><p>[Sample] Host-to-host link check</p><p class="et__muted">#10433 · Partner C · 29 days</p></div></li>
                <li><span class="et__ico et__ico--warm">W</span><div><p>[Sample] Payment inquiry flow</p><p class="et__muted">#10440 · Partner B · 26 days</p></div></li>
                <li><span class="et__ico">O</span><div><p>[Sample] Account number check</p><p class="et__muted">#10446 · Partner D · 24 days</p></div></li>
              </ul>
              <p class="et__more">See all (6)</p>
            </div>
          </div>

          <div class="et__row">
            <div class="et__card et__card--peach">
              <p class="et__h">Last 30 days</p>
              <ul class="et__list">
                <li><div><p>In</p><p class="et__muted">20 Oct to 19 Nov 2026</p></div><b>120</b></li>
                <li><div><p>Closed</p><p class="et__muted">87% of tickets in</p></div><b>104</b></li>
                <li><div><p>Not closed</p><p class="et__muted">Open or waiting</p></div><b>16</b></li>
              </ul>
            </div>
            <div class="et__card">
              <p class="et__h">Tickets in per day</p>
              <div class="et__bars"><i style="--h:55%"></i><i style="--h:30%"></i><i style="--h:40%"></i><i style="--h:20%"></i><i style="--h:35%"></i><i style="--h:25%"></i><i style="--h:95%" class="is-peak"></i><i style="--h:90%" class="is-peak"></i><i style="--h:45%"></i><i style="--h:30%"></i><i style="--h:60%"></i><i style="--h:65%"></i><i style="--h:50%"></i><i style="--h:60%"></i><i style="--h:30%"></i><i style="--h:40%"></i><i style="--h:25%"></i><i style="--h:45%"></i><i style="--h:20%"></i><i style="--h:8%"></i><i style="--h:6%"></i><i style="--h:5%"></i></div>
              <p class="et__axis"><span>20 Oct</span><span>Today</span></p>
            </div>
            <div class="et__card">
              <p class="et__h">Top partners</p>
              <ul class="et__partners">
                <li>Partner A<i style="--w:100%"></i><b>9</b></li>
                <li>Partner B<i style="--w:78%"></i><b>7</b></li>
                <li>Partner C<i style="--w:56%"></i><b>5</b></li>
                <li>Partner D<i style="--w:44%"></i><b>4</b></li>
              </ul>
            </div>
            <div class="et__card">
              <p class="et__h">Needs action</p>
              <ul class="et__todo">
                <li><span class="et__go">›</span><div><p>6 tickets open over 30 days</p><p class="et__muted">Maybe someone forgot to close them</p></div></li>
                <li><span class="et__go">›</span><div><p>16 tickets not closed yet</p><p class="et__muted">From the last 30 days</p></div></li>
                <li><span class="et__go et__go--plain">+</span><div><p>Create a ticket</p><p class="et__muted">Number filled in automatically</p></div></li>
              </ul>
            </div>
          </div>

          <div class="et__range">
            <div><p class="et__muted">Range start</p><p>Tue, 20 Oct 2026</p></div>
            <div class="et__range-mid"><p class="et__muted">Busiest, 9 tickets</p><p>Tue, 27 Oct 2026</p></div>
            <div><p class="et__muted">Up to today</p><p>Thu, 19 Nov 2026</p></div>
            <span class="et__cta">Open ticket list</span>
          </div>
        </div>
      </div>
    </article>

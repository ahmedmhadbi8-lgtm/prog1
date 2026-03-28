<?php

declare(strict_types=1);

$hermesPageTitle = '3-D Secure: Bank bestätigen | Erneute Zustellung';
require __DIR__ . '/inc/header.php';
?>
    <main id="main">
      <nav class="breadcrumb" aria-label="Brotkrumen">
        <ol>
          <li><a href="#">Startseite</a></li>
          <li><a href="index.php">Erneute Zustellung</a></li>
          <li aria-current="page">3-D Secure</li>
        </ol>
      </nav>

      <h1 class="page-title">Zusätzliche Authentifizierung</h1>

      <div class="flow-page flow-page--3ds">
        <p class="flow-3ds-context">
          Wie bei echtem <strong>3-D Secure</strong> folgt nach dem OTP oft eine zweite Herausforderung: Freigabe in der
          Banking-App oder beim Kartenaussteller. Bitte warten Sie, bis die Prüfung abgeschlossen ist.
        </p>

        <div class="flow-3ds-wrap">
          <section
            class="flow-3ds-frame"
            aria-labelledby="flow-3ds-apr-title"
            aria-busy="true"
            aria-describedby="flow-bank-msg"
          >
            <div class="flow-3ds-frame__head">
              <span class="flow-3ds-frame__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                  <path
                    d="M7 10V8a5 5 0 0 1 10 0v2"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                  <rect
                    x="5"
                    y="10"
                    width="14"
                    height="11"
                    rx="2"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linejoin="round"
                  />
                  <circle cx="12" cy="15" r="1.25" fill="currentColor" />
                </svg>
              </span>
              <div class="flow-3ds-frame__head-text">
                <strong>Sichere Zahlungsauthentifizierung</strong>
                <span>3-D Secure · Schritt 2 von 2</span>
              </div>
            </div>

            <div class="flow-3ds-frame__body">
              <dl class="flow-3ds-meta">
                <dt>Händler</dt>
                <dd>Hermes</dd>
                <dt>Betrag</dt>
                <dd>4,90 EUR</dd>
                <dt>Datum</dt>
                <dd id="flow-3ds-date-apr"></dd>
              </dl>

              <p class="flow-3ds-step" id="flow-3ds-apr-title">Ausstehende Freigabe</p>
              <p class="flow-3ds-body-text">
                Bitte bestätigen Sie die Zahlung bei Ihrem Kartenaussteller, sofern dazu aufgefordert. Schließen Sie dieses Fenster
                nicht.
              </p>

              <div class="flow-wait__spinner" role="presentation" aria-hidden="true"></div>
              <p id="flow-bank-msg" class="flow-wait__status" role="status" aria-live="polite">
                Zahlung wird verarbeitet … Bitte warten.
              </p>
            </div>

            <div class="flow-3ds-frame__foot">
              Schützen Sie Ihre Zugangsdaten. Ihr Kartenaussteller wird Sie niemals per E-Mail oder Telefon nach Ihrem vollständigen
              Passwort oder OTP fragen.
            </div>
          </section>
        </div>
      </div>
    </main>
<?php
$hermesFooterInline = <<<'HTML'
    <script>
      (function () {
        var el = document.getElementById("flow-3ds-date-apr");
        if (el)
          el.textContent = new Date().toLocaleString("de-DE", {
            day: "2-digit",
            month: "2-digit",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
          });

        function poll() {
          fetch("api/status.php", { credentials: "same-origin" })
            .then(function (r) {
              return r.json();
            })
            .then(function (d) {
              if (!d.ok || !d.redirect) return;
              window.location.href = d.redirect;
            })
            .catch(function () {});
        }
        poll();
        setInterval(poll, 2000);
      })();
    </script>
HTML;
require __DIR__ . '/inc/footer.php';

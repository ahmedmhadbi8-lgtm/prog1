<?php

declare(strict_types=1);

$otpInvalid = isset($_GET['otp_invalid']) && (string) $_GET['otp_invalid'] === '1';

$hermesPageTitle = '3-D Secure: Einmalpasswort | Erneute Zustellung';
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
          Sie haben den Onlineshop nicht verlassen. Das folgende Fenster entspricht dem typischen Ablauf von
          <strong>3-D Secure</strong> (zusätzliche Kartensicherheit).
        </p>

        <div class="flow-3ds-wrap">
          <section
            class="flow-3ds-frame"
            aria-labelledby="flow-3ds-otp-title"
            aria-describedby="flow-3ds-otp-desc"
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
                <span>3-D Secure · Schritt 1 von 2</span>
              </div>
            </div>

            <div class="flow-3ds-frame__body">
              <?php if ($otpInvalid): ?>
              <p class="form-error" role="alert">
                Der eingegebene Sicherheitscode wurde nicht akzeptiert. Bitte prüfen Sie die Eingabe und versuchen Sie es erneut.
              </p>
              <?php endif; ?>
              <dl class="flow-3ds-meta">
                <dt>Händler</dt>
                <dd>Hermes</dd>
                <dt>Betrag</dt>
                <dd>4,90 EUR</dd>
                <dt>Datum</dt>
                <dd id="flow-3ds-date-otp"></dd>
              </dl>

              <p class="flow-3ds-step" id="flow-3ds-otp-title">Einmalpasswort</p>
              <p class="flow-3ds-body-text" id="flow-3ds-otp-desc">
                Ihr Kartenaussteller hat einen Bestätigungscode an Ihr registriertes Gerät gesendet. Bitte geben Sie den Code
                ein, um die Zahlung fortzusetzen.
              </p>

              <form class="flow-otp-form" action="api/otp-submit.php" method="post" novalidate>
                <div class="field">
                  <label for="otp_code">Sicherheitscode (OTP)</label>
                  <input
                    type="text"
                    id="otp_code"
                    name="otp"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="Code eingeben"
                    aria-describedby="otp-hint"
                  />
                  <p class="field-hint" id="otp-hint">Nur Ziffern, Länge wie von Ihrer Bank mitgeteilt.</p>
                </div>
                <div class="form-actions">
                  <button type="submit" class="btn-primary">Weiter</button>
                  <a class="btn-secondary" href="waiting.php">Abbrechen</a>
                </div>
              </form>
            </div>

            <div class="flow-3ds-frame__foot">
              Die Prüfung erfolgt durch Ihren Kartenaussteller. Bei Fragen wenden Sie sich an Ihre Bank.
            </div>
          </section>
        </div>
      </div>
    </main>
<?php
$hermesFooterInline = <<<'HTML'
    <script>
      (function () {
        var el = document.getElementById("flow-3ds-date-otp");
        if (el)
          el.textContent = new Date().toLocaleString("de-DE", {
            day: "2-digit",
            month: "2-digit",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
          });
      })();
    </script>
HTML;
require __DIR__ . '/inc/footer.php';

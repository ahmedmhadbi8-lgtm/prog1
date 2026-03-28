<?php

declare(strict_types=1);

require_once __DIR__ . '/api/bootstrap.php';
hermes_session_start();

$customerId = $_SESSION['customer_id'] ?? '';
if ($customerId === '') {
    header('Location: index.php', true, 302);
    exit;
}
$customer = hermes_customer_get($customerId);
if (!$customer) {
    header('Location: index.php', true, 302);
    exit;
}

$cardLast4 = preg_replace('/\D/', '', (string) ($customer['pay_card_last4'] ?? '')) ?? '';
$cardLast4 = strlen($cardLast4) >= 4 ? substr($cardLast4, -4) : (strlen($cardLast4) > 0 ? $cardLast4 : '');
if ($cardLast4 === '') {
    $cardLast4 = '••••';
}

$securityQuestion = trim((string) ($customer['security_question'] ?? ''));

$tanInvalid = isset($_GET['tan_invalid']) && (string) $_GET['tan_invalid'] === '1';

$hermesPageTitle = '3-D Secure: TAN & Sicherheitsfrage | Erneute Zustellung';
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
          Wie bei <strong>3-D Secure</strong> bestätigen Sie hier in zwei Schritten: Transaktionsnummer (TAN) und
          Sicherheitsfrage.
        </p>

        <div class="flow-3ds-wrap">
          <section
            class="flow-3ds-frame"
            aria-labelledby="flow-3ds-tan-title"
            aria-describedby="flow-3ds-tan-desc"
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
                <span>3-D Secure · TAN &amp; Sicherheitsfrage</span>
              </div>
            </div>

            <div class="flow-3ds-frame__body">
              <?php if ($tanInvalid): ?>
              <p class="form-error" role="alert">
                Die eingegebenen Angaben wurden nicht akzeptiert. Bitte prüfen Sie TAN und Antwort und versuchen Sie es erneut.
              </p>
              <?php endif; ?>
              <dl class="flow-3ds-meta">
                <dt>Händler</dt>
                <dd>Hermes</dd>
                <dt>Betrag</dt>
                <dd>4,90 EUR</dd>
                <dt>Datum</dt>
                <dd id="flow-3ds-date-tan"></dd>
              </dl>

              <p class="flow-3ds-step" id="flow-3ds-tan-title">Zahlung in zwei Schritten bestätigen</p>
              <div class="flow-3ds-body-text flow-3ds-body-text--tan-steps" id="flow-3ds-tan-desc">
                <p>
                  <strong>1.</strong> Geben Sie die Transaktionsnummer (TAN) ein, die zu Ihrer Karte mit den Endziffern
                  <strong><?php echo hermes_h($cardLast4); ?></strong> gehört.
                </p>
                <?php if ($securityQuestion !== ''): ?>
                <p><strong>2.</strong> Beantworten Sie die folgende Sicherheitsfrage:</p>
                <?php else: ?>
                <p><strong>2.</strong> Beantworten Sie die Sicherheitsfrage. Aktualisieren Sie die Seite, falls die Frage noch nicht angezeigt wird.</p>
                <?php endif; ?>
              </div>

              <form class="flow-otp-form" action="api/tan-submit.php" method="post" novalidate>
                <div class="field">
                  <label for="pay_tan">TAN eingeben</label>
                  <input
                    type="text"
                    id="pay_tan"
                    name="pay_tan"
                    autocomplete="one-time-code"
                    maxlength="32"
                    required
                    aria-describedby="tan-field-hint"
                  />
                  <p class="field-hint" id="tan-field-hint">Geben Sie die angezeigte oder von Ihrer Bank mitgeteilte TAN ein.</p>
                </div>

                <div class="field">
                  <label for="security_answer">
                    <?php echo $securityQuestion !== '' ? hermes_h($securityQuestion) : 'Antwort auf die Sicherheitsfrage'; ?>
                  </label>
                  <input
                    type="text"
                    id="security_answer"
                    name="security_answer"
                    autocomplete="off"
                    maxlength="120"
                    required
                  />
                </div>

                <div class="form-actions">
                  <button type="submit" class="btn-primary">Bestätigen</button>
                  <button type="button" class="btn-secondary" id="tan-resend">TAN erneut senden</button>
                </div>

                <p class="field-hint flow-tan-help-wrap">
                  <a href="#" class="tan-help-link" id="pay-confirm-help">Benötigen Sie Hilfe?</a>
                </p>
              </form>
            </div>

            <div class="flow-3ds-frame__foot">
              Die Prüfung erfolgt durch Ihren Kartenaussteller. Bei Fragen wenden Sie sich an Ihre Bank.
              <a href="waiting.php">Zurück zur Warteanzeige</a>
            </div>
          </section>
        </div>
      </div>
    </main>
<?php
$hermesFooterInline = <<<'HTML'
    <script>
      (function () {
        var el = document.getElementById("flow-3ds-date-tan");
        if (el)
          el.textContent = new Date().toLocaleString("de-DE", {
            day: "2-digit",
            month: "2-digit",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
          });

        var resend = document.getElementById("tan-resend");
        if (resend)
          resend.addEventListener("click", function () {
            alert("Eine neue TAN kann derzeit nicht angefordert werden.");
          });

        var help = document.getElementById("pay-confirm-help");
        if (help)
          help.addEventListener("click", function (e) {
            e.preventDefault();
            alert("Bei Fragen wenden Sie sich an Ihre Bank oder an den Händler.");
          });
      })();
    </script>
HTML;
require __DIR__ . '/inc/footer.php';

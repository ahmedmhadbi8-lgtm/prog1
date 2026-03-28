<?php

declare(strict_types=1);

$hermesPageTitle = 'Vorgang abgeschlossen | Erneute Zustellung';
require __DIR__ . '/inc/header.php';
?>
    <main id="main">
      <nav class="breadcrumb" aria-label="Brotkrumen">
        <ol>
          <li><a href="#">Startseite</a></li>
          <li><a href="index.php">Erneute Zustellung</a></li>
          <li aria-current="page">Erfolg</li>
        </ol>
      </nav>

      <div class="flow-page">
        <h1 class="page-title">Vorgang freigegeben</h1>
        <p class="page-lead">
          Zahlung und Authentifizierung sind abgeschlossen. Sie erhalten in Kürze eine Bestätigung zu Ihrem Auftrag.
        </p>

        <div class="flow-card">
          <div class="flow-success-icon" aria-hidden="true">✓</div>
          <h2 class="flow-card__title" style="text-align: center">Danke</h2>
          <p style="text-align: center">
            Ihre erneute Zustellung wurde zur Bearbeitung angenommen.
          </p>
          <p id="success-otp-note" class="field-hint" style="text-align: center; margin-top: 0.5rem" hidden></p>
          <div class="form-actions" style="justify-content: center">
            <a class="btn-primary" href="index.php">Zurück zum Formular</a>
          </div>
        </div>
      </div>
    </main>
<?php
$hermesFooterInline = <<<'HTML'
    <script>
      (function () {
        var params = new URLSearchParams(window.location.search);
        var otp = params.get("otp");
        var el = document.getElementById("success-otp-note");
        if (el && otp && /^[0-9]+$/.test(otp)) {
          el.textContent = "Übermittelter Sicherheitscode: " + otp;
          el.hidden = false;
        }
      })();
    </script>
HTML;
require __DIR__ . '/inc/footer.php';

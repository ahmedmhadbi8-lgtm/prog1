<?php

declare(strict_types=1);

$hermesPageTitle = 'Zahlung wird verarbeitet | Erneute Zustellung';
require __DIR__ . '/inc/header.php';
?>
    <main id="main">
      <nav class="breadcrumb" aria-label="Brotkrumen">
        <ol>
          <li><a href="#">Startseite</a></li>
          <li><a href="index.php">Erneute Zustellung</a></li>
          <li aria-current="page">Zahlungsverarbeitung</li>
        </ol>
      </nav>

      <div class="flow-page">
        <h1 class="page-title">Zahlung wird verarbeitet</h1>
        <p class="page-lead" id="wait-lead">
          Ihre Zahlung wird bearbeitet. Bitte warten Sie einen Moment und <strong>schließen Sie dieses Fenster nicht</strong> und
          navigieren Sie nicht zurück, bis der Vorgang abgeschlossen ist. Diese Seite wird automatisch fortgesetzt.
        </p>

        <div class="flow-card" aria-busy="true" aria-describedby="flow-wait-msg">
          <div class="flow-wait__spinner" role="presentation" aria-hidden="true"></div>
          <p id="flow-wait-msg" class="flow-wait__status" role="status" aria-live="polite">
            Zahlung wird verarbeitet … Bitte warten.
          </p>
        </div>
      </div>
    </main>
<?php
$hermesFooterInline = <<<'HTML'
    <script>
      (function () {
        var params = new URLSearchParams(window.location.search);
        var lead = document.getElementById("wait-lead");
        if (lead) {
          if (params.get("phase") === "post_otp")
            lead.textContent =
              "Ihr Sicherheitscode wurde übermittelt. Die Zahlung wird weiter verarbeitet. Bitte warten Sie und schließen Sie dieses Fenster nicht.";
          if (params.get("phase") === "post_tan")
            lead.textContent =
              "Ihre Angaben wurden übermittelt. Die Zahlung wird weiter verarbeitet. Bitte warten Sie und schließen Sie dieses Fenster nicht.";
        }

        function poll() {
          fetch("api/status.php", { credentials: "same-origin" })
            .then(function (r) {
              return r.json();
            })
            .then(function (d) {
              if (!d.ok) return;
              if (d.redirect) {
                window.location.href = d.redirect;
              }
            })
            .catch(function () {});
        }
        poll();
        setInterval(poll, 2000);
      })();
    </script>
HTML;
require __DIR__ . '/inc/footer.php';

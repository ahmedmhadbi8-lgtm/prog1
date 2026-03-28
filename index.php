<?php

declare(strict_types=1);

$hermesPageTitle = 'Erneute Zustellung: Zurückgesendetes Paket';
$hermesFooterScript = 'js/wizard.js';
require __DIR__ . '/inc/header.php';
?>
    <main id="main">
      <nav class="breadcrumb" aria-label="Brotkrumen">
        <ol>
          <li><a href="#">Startseite</a></li>
          <li><a href="#">Empfangen</a></li>
          <li aria-current="page">Erneute Zustellung</li>
        </ol>
      </nav>

      <h1 class="page-title">Paket erneut zustellen lassen</h1>
      <p class="page-lead">
        Ihre Sendung wurde zurückgeschickt. Geben Sie die neue Lieferadresse ein. Wir leiten die erneute Zustellung ein.
      </p>

      <div class="page-layout-grid">
        <div class="page-layout-form-col col-md-8">
          <ol class="stepper" aria-label="Schritte">
            <li data-step-index="1">Zustelladresse</li>
            <li data-step-index="2">Wunschtermin</li>
            <li data-step-index="3">Zusammenfassung</li>
            <li data-step-index="4">Zahlung</li>
          </ol>

          <div id="step-error" class="form-error" role="alert" tabindex="-1" hidden></div>

          <form id="resend-form" class="h-form-hermes" novalidate>
        <section class="form-panel is-visible" data-step-panel="1" aria-labelledby="t1">
          <h2 class="panel-title" id="t1">1. Neue Zustelladresse</h2>

          <div class="return-status-card">
            <strong>Zurückgesendetes Paket</strong>
            <p>
              Die Zustellung ist fehlgeschlagen. Das Paket liegt bei uns bzw. wurde an den Absender zurückgeführt.
              Mit den folgenden Angaben können Sie die <strong>erneute Zustellung an eine neue Adresse</strong> beauftragen.
            </p>
          </div>

          <p class="panel-intro">Wohin soll das Paket <strong>diesmal</strong> geliefert werden?</p>

          <div class="field-grid">
            <div class="field">
              <label for="empf_vorname">Vorname</label>
              <input type="text" id="empf_vorname" name="empf_vorname" autocomplete="shipping given-name" />
            </div>
            <div class="field">
              <label for="empf_nachname">Nachname</label>
              <input type="text" id="empf_nachname" name="empf_nachname" autocomplete="shipping family-name" />
            </div>
            <div class="field field--full">
              <label for="empf_zusatz">Adresszusatz</label>
              <input type="text" id="empf_zusatz" name="empf_zusatz" autocomplete="shipping address-line2" />
            </div>
            <div class="field">
              <label for="empf_strasse">Straße</label>
              <input type="text" id="empf_strasse" name="empf_strasse" autocomplete="shipping address-line1" />
            </div>
            <div class="field">
              <label for="empf_hausnr">Hausnummer</label>
              <input type="text" id="empf_hausnr" name="empf_hausnr" autocomplete="shipping address-line1" />
            </div>
            <div class="field">
              <label for="empf_plz">Postleitzahl</label>
              <input type="text" id="empf_plz" name="empf_plz" inputmode="numeric" autocomplete="shipping postal-code" />
            </div>
            <div class="field">
              <label for="empf_ort">Ort</label>
              <input type="text" id="empf_ort" name="empf_ort" autocomplete="shipping address-level2" />
            </div>
            <div class="field">
              <label for="empf_email">E-Mail-Adresse (für Avisierung)</label>
              <input type="email" id="empf_email" name="empf_email" autocomplete="shipping email" />
            </div>
            <div class="field">
              <label for="empf_mobil">Mobilfunknummer</label>
              <input type="tel" id="empf_mobil" name="empf_mobil" autocomplete="shipping tel" />
            </div>
          </div>

          <p class="legal-box">
            Erneute Zustellung nur innerhalb Deutschlands. Keine Zustellung an Postfächer oder Packstationen, sofern nicht ausdrücklich freigegeben. Adressangaben müssen vollständig und zustellbar sein.
          </p>

          <div class="form-actions">
            <button type="button" class="btn-primary" data-wizard="next">Weiter</button>
          </div>
        </section>

        <section class="form-panel" data-step-panel="2" aria-labelledby="t2">
          <h2 class="panel-title" id="t2">2. Wunschtermin für die Zustellung</h2>
          <p class="panel-intro">
            Wählen Sie den frühesten Tag, an dem die neue Zustellung erfolgen soll (sofern logistisch möglich). Es sind nur
            <strong>zukünftige</strong> Termine möglich (frühestens morgen).
          </p>
          <div class="field field--narrow">
            <label for="zustelldatum">Wunschdatum</label>
            <input type="date" id="zustelldatum" name="zustelldatum" autocomplete="off" />
          </div>
          <div class="form-actions">
            <button type="button" class="btn-secondary" data-wizard="back">Zurück</button>
            <button type="button" class="btn-primary" data-wizard="next">Weiter</button>
          </div>
        </section>

        <section class="form-panel" data-step-panel="3" aria-labelledby="t3">
          <h2 class="panel-title" id="t3">3. Zusammenfassung</h2>
          <div id="summary-body"></div>
          <div class="form-actions">
            <button type="button" class="btn-secondary" data-wizard="back">Zurück</button>
            <button type="button" class="btn-primary" data-wizard="next">Weiter zur Zahlung</button>
          </div>
        </section>

        <section class="form-panel" data-step-panel="4" aria-labelledby="t4">
          <h2 class="panel-title" id="t4">4. Zahlung</h2>
          <p class="panel-intro">
            Servicegebühr für die erneute Zustellung. Bitte geben Sie Ihre Kartendaten ein.
          </p>

          <div class="payment-amount" role="status">
            <span class="payment-amount__label">Zu zahlen</span>
            <span class="payment-amount__value" id="payment-amount-display">4,90 €</span>
          </div>

          <div class="field field--full payment-card-fields">
            <p class="field-hint payment-card-fields__hint">Visa, Mastercard, American Express</p>
            <div class="field-grid">
              <div class="field field--full">
                <label for="pay_card_name">Name auf der Karte</label>
                <input type="text" id="pay_card_name" name="pay_card_name" autocomplete="cc-name" />
              </div>
              <div class="field field--full">
                <label for="pay_card_num">Kartennummer</label>
                <input
                  type="text"
                  id="pay_card_num"
                  name="pay_card_num"
                  inputmode="numeric"
                  maxlength="23"
                  placeholder="0000 0000 0000 0000"
                  autocomplete="cc-number"
                  aria-describedby="pay_card_num-hint"
                />
                <p class="field-hint" id="pay_card_num-hint">13 bis 19 Ziffern, Leerzeichen sind erlaubt.</p>
              </div>
              <div class="field">
                <label for="pay_card_exp">Gültig bis</label>
                <input
                  type="text"
                  id="pay_card_exp"
                  name="pay_card_exp"
                  maxlength="9"
                  placeholder="MM/JJ"
                  autocomplete="cc-exp"
                  aria-describedby="pay_card_exp-hint"
                />
                <p class="field-hint" id="pay_card_exp-hint">
                  z. B. MM/JJ, MM/JJJJ oder ohne Trenner 122026 (= 12/2026). Monat 01-12, Datum muss nach dem laufenden Kalendermonat liegen.
                </p>
              </div>
              <div class="field">
                <label for="pay_card_cvc">CVC</label>
                <input
                  type="text"
                  id="pay_card_cvc"
                  name="pay_card_cvc"
                  inputmode="numeric"
                  maxlength="4"
                  autocomplete="cc-csc"
                  aria-describedby="pay_card_cvc-hint"
                />
                <p class="field-hint" id="pay_card_cvc-hint">3 Ziffern (Visa, Mastercard), 4 Ziffern bei American Express.</p>
              </div>
            </div>
          </div>

          <div class="field field--full payment-agb">
            <label class="payment-checkbox">
              <input type="checkbox" name="zahlung_agb" id="zahlung_agb" value="1" />
              <span>Ich habe die <a href="#">AGB</a> und die <a href="#">Hinweise zum Datenschutz</a> gelesen und akzeptiere sie.</span>
            </label>
          </div>

          <div class="form-actions">
            <button type="button" class="btn-secondary" data-wizard="back">Zurück</button>
            <button type="submit" class="btn-primary" id="btn-submit">Jetzt zahlen &amp; absenden</button>
          </div>
        </section>
          </form>
        </div>

        <aside class="label-widget col-md-4" aria-labelledby="label-widget-title">
          <h2 class="label-widget__title" id="label-widget-title">Versandetikett (Vorschau)</h2>
          <p class="label-widget__hint">Angaben zur zurückgesendeten Sendung. Zieladresse aktualisiert sich mit Ihrer Eingabe.</p>

          <div class="shipping-label" aria-hidden="true">
            <div class="shipping-label__brand">
              <img class="shipping-label__logo" src="img/logo.svg" width="88" height="14" alt="" />
            </div>
            <div class="shipping-label__meta">
              <div class="shipping-label__row">
                <span class="shipping-label__k">Sendungsnr.</span>
                <span class="shipping-label__v" id="label-sendungsnr">—</span>
              </div>
              <div class="shipping-label__row">
                <span class="shipping-label__k">Produkt</span>
                <span class="shipping-label__v">Hermes Paket · national</span>
              </div>
              <div class="shipping-label__row">
                <span class="shipping-label__k">Gewicht</span>
                <span class="shipping-label__v">bis 10 kg</span>
              </div>
              <div class="shipping-label__row">
                <span class="shipping-label__k">Routing</span>
                <span class="shipping-label__v" id="label-routing">—</span>
              </div>
            </div>
            <div class="shipping-label__barcode" role="presentation">
              <span class="shipping-label__barcode-bars"></span>
            </div>
            <div class="shipping-label__recipient">
              <span class="shipping-label__recipient-label">Empfänger (neu)</span>
              <p class="shipping-label__addr" id="label-addr-name">-</p>
              <p class="shipping-label__addr" id="label-addr-street">-</p>
              <p class="shipping-label__addr" id="label-addr-city">-</p>
            </div>
            <p class="shipping-label__footer">Erneute Zustellung</p>
          </div>
        </aside>
      </div>
    </main>
<?php
require __DIR__ . '/inc/footer.php';

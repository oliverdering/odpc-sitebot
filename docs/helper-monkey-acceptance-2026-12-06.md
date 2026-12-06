# Helper Monkey – öffentliche Abnahme und Scrollkorrektur als Entwurf

## Ausgangslage und geprüfter Umfang

Ausgangspunkt ist `3dcea8b4142d5ec1ef76a01a5d5035bbd96c7c33` auf main.
Das Konzeptaudit vom 24. Oktober sowie die Berichte zu Grün/Blau,
Anbieterauswahl, Sprachwahl, Lesetest und Einzeltest-Rückkehr wurden berücksichtigt.
Die erweiterte Abnahme und die Produktkorrektur bleiben auf dem Branch
`helpermonkey-acceptance-20261206`. Die isolierte Runner-Korrektur ist auf main
als `1d0b6edbbbe6a36e62b02e6bad5cfb5395fb7c6f` gespeichert (`[skip ci]`,
keine Veröffentlichung oder Lernzyklen ausgelöst).
Es fand keine Produktveröffentlichung statt; die Live-Fassung bleibt 0.14.12.
Der detaillierte AdminMonkey-Lern-, Datenbank- und Run-Bericht bleibt privat.

## Drei zusammenhängende Verbesserungen

1. Die bestehende öffentliche Abnahme verwendet die aktuellen Produkt-/FAQ-
   Prüfungen und Guided-Experience-Szenarien. Sie berücksichtigt acht Premium-
   Karten einschließlich AdminMonkey, dessen ersten Platz, eindeutigen Zielpfad
   und nachweisabhängigen Prüfstatus auf Root und /start/. Das Markenbild wird
   unabhängig vom zusätzlichen Badge-Bild geprüft. Auf Mobil protokolliert der Test eine blockierte schwebende Schaltfläche
   ausdrücklich als Fehler und verwendet anschließend den bestehenden
   Connector-Einstieg im Header für die übrigen unabhängigen Prüfungen.
   Die neun direkten Arbeitsaufträge laufen zusätzlich in getrennten Kontexten.
   Ein Scrollfehler bleibt ausdrücklich rot und verdeckt andere Prüfungen nicht.
   Berichte und Screenshots werden im vorhandenen Actions-System gesichert.
2. Der erste Lauf 47626447955 belegte einen Installationsfehler: `ubuntu-latest`
   liefert inzwischen Ubuntu 26.04, das Playwright 1.55.0 nicht unterstützt.
   Der vorhandene Browserjob verwendet jetzt explizit Ubuntu 24.04; seine
   Leserechte und die bestehende Browserabhängigkeit bleiben erhalten.
3. Ein tatsächlicher Scrollfehler ist belegt. Die bestehende Übersetzungsregel
   `body{top:0!important}` verdrängt beim geöffneten Connector die gespeicherte
   Seitenposition. Actions maß `top:0px` trotz gespeichertem `-1045px`; eine
   zusätzliche direkte Browserprüfung bestätigte `top:0px` trotz `-1872px`.
   Die Korrektur sichert den bisherigen Inline-Wert samt Priorität, setzt den
   benötigten Versatz nur während des geöffneten Dialogs und stellt den alten
   Wert danach wieder her. Stylesheets, Layoutdateien und Originalgrafiken
   wurden nicht geändert. Diese Produktkorrektur ist noch nicht live.

## Prüfungen und Belege

- Lokal: 75 JavaScript-, neun Voice-Python- und 15 Academy-Regressionen bestanden;
  JavaScript-Syntax und `git diff --check` bestanden.
- Synthetische Chromium-Regression: Desktop und Mobil bestanden mit der
  tatsächlichen kollidierenden CSS-Regel, drei vorherigen Inline-Werten und
  wiederholtem Öffnen/Schließen. Dies ist ein Test des Entwurfs, kein Live-Fix.
  [Run 47627021727](https://github.com/oliverdering/odpc-sitebot/actions/runs/47627021727).
- 38 öffentliche Seiten-/FAQ-/Download-Prüfungen bestanden. Der vollständige
  unabhängige Browserlauf 47626862911 bestätigte unter anderem alle neun
  Desktop-Aufträge, Kopieren, Wiederaufnahme und acht Dialogsprachen; er blieb
  wegen des echten Scrollfehlers und veralteter Selektoren ausdrücklich rot.
  [Beleglauf](https://github.com/oliverdering/odpc-sitebot/actions/runs/47626862911).
- Das dazugehörige [Artefakt mit Screenshots und JSON-Bericht](https://github.com/oliverdering/odpc-sitebot/actions/runs/47626862911/artifacts/15978317179)
  hat SHA-256 `4da23e910d92adce703052604844deb6d91bf2c901a60cde199fe7c91bd24540`
  und wird bis 13. Dezember 2026 aufbewahrt.
- Abschließender vollständiger [Abnahmelauf 47628326794](https://github.com/oliverdering/odpc-sitebot/actions/runs/47628326794)
  auf Code-Stand `bb5e7c818479b5404c8856d488ec407f589eef02`:
  67 Browser-Prüfgruppen bestanden, drei fehlgeschlagen. Die drei roten Gruppen
  betreffen zwei echte Live-Probleme: den Scrollversatz auf beiden Viewports
  und die überlagerte schwebende Mobil-Schaltfläche. Die übrigen Desktop- und
  Mobilprüfungen liefen vollständig bis zum Ende; keine Seiten-JavaScriptfehler.
  Alle neun direkten Starts bestanden auf beiden Viewports (18 Einzelbelege
  plus zwei Zusammenfassungen). Acht Premium-Karten, AdminMonkey als erster
  Eintrag und alle Produktziele auf Root und /start/ bestanden ebenfalls.
- Das [abschließende Artefakt mit 37 Dateien](https://github.com/oliverdering/odpc-sitebot/actions/runs/47628326794/artifacts/15979111695)
  enthält JSON-Berichte sowie Desktop-/Mobilbilder. SHA-256
  `9425d7c9a72af6507d569812fffae392045d306f1e7b6337e569dddfddc0a7bf`,
  heruntergeladen und nachgerechnet; Aufbewahrung bis 13. Dezember 2026.
  Die Premium-Bilder wurden zusätzlich visuell kontrolliert.
  Die Gesamtprüfung ist ausdrücklich fehlgeschlagen; kein erfolgreicher
  Produktrelease wird daraus abgeleitet.

## Zusätzlicher Live-Befund auf Mobil

Bei 390 × 844 Pixeln liegt das Sprachmenü `#odpc-ai-language` im bestehenden
Dock über der schwebenden Connector-Schaltfläche. Die Schaltfläche ist
vorhanden und sichtbar, aber der normale Browserklick wird vom Sprachmenü
abgefangen. Dies ist ein tatsächlicher Bedienungsfehler, kein fehlender
Selektor. Er wird nicht durch einen erzwungenen Klick umgangen oder grün
gemeldet. Der Header-Einstieg ist als gesonderter verfügbarer Weg geprüft.
Eine Änderung des Docks oder seiner Position wurde wegen der unveränderten
Layoutvorgabe nicht vorgenommen.

## Veröffentlichungsgrenze und nächster Schritt

Ein ungezielter vollständiger Release ist nicht freigegeben: Das bestehende
koordinierte Release-Skript würde auch andere Moduldateien hochladen.
Beispielsweise rendert die öffentliche Startseite serverseitig sieben Premium-
Karten und ergänzt AdminMonkey per Skript. Der Repository-Stand enthält
AdminMonkey bereits direkt im Angebotskatalog. Ein vollständiger Upload wäre
somit mehr als die belegte Scrollkorrektur. Diese Abweichung wird nicht durch
Überschreiben umgangen. Der Entwurf und seine Prüfungen sind versioniert gesichert.
Vor einer Veröffentlichung: gezielte Dateiübernahme im bestehenden gesicherten
Release-Weg, Versionsanhebung, Sicherung/Rückrollnachweis und erneute vollständige
Live-Abnahme auf Desktop und Mobil. Heute wurden keine Serverdateien verändert.

Webdialog, kopierter Arbeitsauftrag und echte Werkzeugaktion bleiben getrennt.
Die Prüfungen verwenden synthetische Beispiele. Sie belegen weder Antworten
externer KI-Modelle noch eine echte Besucher-Kontoautorisierung, Mandantenprüfung,
Nachrichtenübermittlung, physische Mikrofonaufnahme oder akustische Qualität.
WhatsApp wurde nur als vorbereiteter Hilfelink geprüft; keine Nachricht versandt.
Andere Projekte, Lernzyklen, Zugänge, Rechte und Automationen wurden nicht verändert.

# Helper Monkeys: öffentliche Nachprüfung vom 27.12.2026

## Quelle, Zweck und Umfang

Aktueller main-Stand `b782870a4a8dc0488f802c9abdd197d8220ff9ba`, Konzeptaudit vom 24.10., Prüfberichte vom 25. und 26.12. sowie aktuelle Workflowquellen gelesen. Alle neun Monkey-Wege, Startseite, Premium-Eingliederung, FAQ, Sprachwahl, Kopieren, Hilfe und berichtete Kontoverbindungen werden erneut auf der tatsächlichen öffentlichen Seite mit synthetischen Beispielen geprüft. Keine Produktänderung ohne neuen belegten Nutzen.

## Prüfumgebung und Belege

Eigenständiger nur lesender Branch `helpermonkey-audit-20261227`, Commit `1ef0d7008f3b8ce583aeeed6c125e4118a5052d3`, bestehende Live-Abnahme https://github.com/oliverdering/odpc-sitebot/actions/runs/52078894959 . Die bereits bewährte vollständige Diagnosefassung vom 26.12. führt die unabhängigen Aufgabenfälle auch bei einem anderen roten UI-Fall aus; Upload/SFTP/Secrets sind in diesem Prüfworkflow nicht vorhanden. Keine Lernzyklen gestartet.

HTTP-Prüfung heute: Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Dialogversion 0.14.14. Öffentliches CSS SHA-256 `0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81`, unverändert zum 26.12. Die 38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen bestehen ohne Fehler oder Warnung.

Vollständige Browserprüfung: **69 bestanden, zwei fehlgeschlagen**; alle 18 einzelnen Aufgabenfälle plus zwei Gesamtprüfungen erfolgreich. Beide Fehler haben im Protokoll denselben Auslöser: Die mobile Sprachwahl des Utility-Docks fängt Klicks auf den schwebenden Connector-Knopf ab. Dadurch wird diesmal auch die modale Scrollprüfung vor dem eigentlichen Dialogöffnen blockiert; dies ist kein Nachweis eines wieder aufgetretenen Scrollversatzes. Die zwei nachfolgenden Modal-/Viewport-Erfolgsmeldungen fehlen deshalb gegenüber dem 26.12. Der sichtbare Header-Einstieg und alle nachfolgenden unabhängigen Agenten-, Sprach-, Kopier-, Kontoberichts- und Premium-Prüfungen bestehen.

Die verbleibende Scrollprüfung wird zusätzlich separat mit dem bereits vorhandenen Test über den Header-Einstieg ausgeführt. Beide gezielten öffentlichen Header-Modalfälle auf Desktop/Mobil bestanden: https://github.com/oliverdering/odpc-sitebot/actions/runs/52080177591 ; Commit `e5fa0b80f320b59ca56841c8b716720342a6fad1`. Passender negativer Körperversatz und Wiederherstellung der Öffnungsposition sowie des vorherigen Inline-Werts werden in zwei Runden (Schließknopf/Escape) geprüft. Diese separaten Ergebnisse werden nicht zu einer künstlichen grünen Gesamtquote verrechnet. Die vollständige Suite bleibt mit zwei roten Einstiegsmeldungen dokumentiert. Artefakt https://github.com/oliverdering/odpc-sitebot/actions/runs/52080177591/artifacts/17964147259 ; SHA-256 `b4eedf211f9991d3f7b6e88f84d81553fcb09fd3ef8ceaa2a9cf542775187656`.

Vollständiges Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/52078894959/artifacts/17964495199 ; SHA-256 `7a3a4e61d8492d391b7b778962670071749e62848cc4f377ab2ff84fe8e51bf1`. Ausgewählte JSONs sind dauerhaft unter `docs/evidence/helpermonkey-2026-12-27/` versioniert. Das gesamte CI-Artefakt wird sieben Tage aufbewahrt. Desktop-/Mobil-Startseiten-Screenshots wurden zusätzlich visuell gesichtet; keine Gestaltung verändert.

## Unabhängige Prüffälle auch bei bekanntem UI-Fehler

Der main-Prüfstand brach beim verdeckten mobilen Knopf ab und ließ nachfolgende unabhängige Fälle aus. Die Diagnosefassung sammelt den Fehler, prüft den verfügbaren Header-Einstieg und führt die übrigen Fälle fort. Der abschließende Exit bleibt bei Fehlern rot; der Overlayfehler wird nicht übersprungen oder umetikettiert. Alle neun Szenarien laufen zusätzlich in einem eigenen Schritt, Artefakte werden auch bei Fehlern gesichert. Der vorhandene Header-Modaltest erhält einen eigenen Schritt, damit der Overlaykonflikt diese unabhängige Prüfung künftig nicht blockiert. Diese heute gegen den aktuellen Stand ausgeführte Prüffassung wird nach Abschluss auf main versioniert. Die Änderung betrifft ausschließlich den bestehenden QA-Workflow und dessen Prüfskript, keine Produktdatei oder neue Automation.

## Kleine dokumentarische Korrektur

In `adminmonkey-daily-knowledge.yml` beschreibt ein veralteter Kommentar den Master noch als „five-minute“. Dieser Kommentar wird auf „daily“ korrigiert. Der bereits vorhandene tägliche Masterzeitplan, die ausschließlich manuelle Ausführung dieses Diagnoseworkflows, Concurrency, Schritte, Berechtigungen und Zugänge bleiben bytegleich. Die Korrektur beseitigt einen konkret belegten Widerspruch zur bisherigen Taktungsfrage; sie ist keine neue Zeitplanänderung. Rücknahme ist das Zurücksetzen genau dieser Kommentarzeile. Kein Website-Upload und damit kein unnötiger SFTP-Release.

## Abschluss je Teilauftrag

- Quelle und Vorberichte: aktueller Stand gelesen, keine alten Produktdateien veröffentlicht.
- Bewerbung, Postfach, Büro, Webmaster, Marketing, Interview, Berichtsheft, Auto, PraeLex: unabhängige öffentliche Desktop-/Mobilfälle mit tatsächlichen Testresultaten im obigen Browserbeleg.
- Arbeitsaufträge: Beispielanschreiben, Antwortentwurf, Besprechungsnotiz, example.org-Inhaltsentwurf, Beispielcafé-Beitrag, Interviewfrage, Bericht aus sechs Stunden, Werkstattübersicht und anonymisierte Chronologie. Keine externen Kontowerkzeuge oder fremden Seiten geändert.
- Sprachwahl, Fehler, exaktes Kopieren und manuelle Kopieralternative, Wiederaufnahme, Anbieterwechsel und Kontorückmeldungen: vollständige öffentliche Funktionsabnahme. Nutzerbericht über einen Lesetest ist keine eigene Verifikation eines Kontozugriffs.
- WhatsApp: Link und schrittbezogener Hilfekontext geprüft, keine Nachricht gesendet.
- Startseite/Premium: tatsächliche JavaScript-Sichtbarkeit und ODPC-Ziele in Desktop/Mobil geprüft.
- AdminMonkey: tatsächliche Run-/Job-/Datenbankbelege, vier Lerntracks, Herkunft und Kompetenz getrennt geprüft; Details ausschließlich im privaten Bericht. 15 lokale Academy-Softwaretests mit synthetischen/stubbed Antworten bestanden.
- Continuous cycles, MVP tests, Global UI Deploy, PR #66: aktuell aus GitHub nachgelesen; keine experimentelle Backend-Freigabe, kein paralleler Lernlauf.

## Innovationsentscheidung und one.control

Hypothese: Den mobilen Overlaykonflikt durch Verschieben, Verkleinern oder Ausblenden der Sprachwahl lösen. Verworfen, weil dies die eingefrorene Gestaltung verändert. Auch das pauschale Weiterreichen von Klicks durch einen funktionierenden Sprachwähler ist kein verlässliches Bedienkonzept. Priorität bleibt eine eindeutig belegte, layoutneutrale Interaktionskorrektur; bestehender Header-Einstieg ist der verfügbare Weg. Keine zusätzliche Agentenfunktion nur zur Erzeugung einer Änderung veröffentlicht.

Nächste konkrete Aufgaben: mobilen Overlaykonflikt unter den Layoutgrenzen getrennt lösen; eine fachliche synthetische AdminMonkey-Antwort mit Quellen und unabhängiger Bewertung belegen. Die interne Koordinationsnotiz enthält keine Mandantendaten und aktiviert keine Worker.

## Grenzen

Web-Einrichtungsdialog, erzeugter Auftrag für das eigene KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt. Keine echten Besucher-Konten, Postfach-/Mandantendaten, Mikrofon-/Hörtests oder physischen Geräte geprüft. Künstliche Spracherkennung und Stimmkataloge sind synthetische Softwarefälle. Keine medizinischen/rechtlichen Diagnosen oder Freigaben, keine Kosten, Abos, Modellaufrufe, Rechte-/Hostingänderungen oder Nachrichten an Dritte. Keine Layout-, Stylesheet-, Logo- oder Markenänderung. Softwaretests und interne Lernzyklen sind keine offiziellen Microsoft-Zertifizierungen.

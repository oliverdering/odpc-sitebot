# Helper Monkeys: öffentliche Nachprüfung vom 01.01.2027

## Prüfstand und konkreter Nutzen

Aktueller main-Stand cdbe7b87802bfdeb099fd31f4dfc29e7ba83fa5f. Konzeptaudit vom 24.10.2026, aktueller Quellstand und jüngster Prüfbericht vom 31.12.2026 gelesen; keine AGENTS.md im Repository gefunden. Produktversion 0.14.14 ist der aktuelle öffentliche Prüfstand. Layout, Stylesheets, Original-Logos und Markenbild bleiben unverändert.

Die am 31.12. separat bestätigte fehlende Academy war bisher nicht in den regelmäßig erzeugten Browserbelegen enthalten. Eine kleine rein lesende Ergänzung in scripts/restructure/live-qa.mjs erfasst jetzt je Desktop-/Mobilviewport die Anzahl der AdminMonkey-Karten, die Anzahl der Academy-Sektionen und die Anwesenheit des Academy-Scripts. Keine Lern-/Kompetenzzahlen werden ausgelesen. Die Beobachtungen stehen separat von pass/fail im Ergebnis; fehlende Sichtbarkeit wird als offen dokumentiert und nicht als bestandene Funktion umgedeutet. Kein Produktverhalten oder Layout geändert.

Bestehende Live-Abnahme im Branch helpermonkey-audit-20270101, Commit ef34ba871955ec0c634151f90da3d3519286b184: https://github.com/oliverdering/odpc-sitebot/actions/runs/53110842475 . Keine neue Automation, kein Lernzyklus oder Produktupload.

## Tatsächliche öffentliche Belege

38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen ohne Fehler/Warnungen. Alle 18 einzelnen synthetischen Aufgabenfälle plus zwei Gesamtprüfungen bestanden auf Desktop/Mobil. Beide unabhängigen Header-Modalfälle bestanden. Integriert 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests bestanden; In-Memory-SFTP bleibt synthetisch.

Vollständige Standard-Browserprüfung: 71 bestanden, ein Fehler. Desktop und Mobil bestehen die gesamte Dialogscroll-/Kleinviewport-Folge mit sichtbarem Eingabefeld und Schließknopf bei 500 Pixel Viewporthöhe sowie Rückkehr zur Öffnungsposition. Der separat geprüfte schwebende mobile Knopf bleibt wegen des bekannten Utility-Dock-Konflikts rot. Kein neues Fehlerbild in dieser Standardsuite.

Neue getrennte Beobachtung der Homepage https://ai.odpc.de/: auf Desktop und Mobil jeweils eine AdminMonkey-Karte, null Academy-Sektionen und ein vorhandener Academy-Scriptmarker. Beide Beobachtungen sind als offen protokolliert, nicht als bestandene Funktionstests. Das bestätigt den bereits am 31.12. separat festgestellten Anzeigebefund nun wiederholbar in der Abnahme. Es werden ausschließlich DOM-Anwesenheit und keine Lern-/Kompetenzzahlen erfasst; vollständige visuelle Nutzbarkeit würde daraus auch bei vorhandener Sektion nicht folgen.

Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Version 0.14.14. Öffentliches CSS SHA-256 0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81, bytegleich zum Vortag. Desktop-/Mobil-Startseite und mobile Kleinviewport-Screenshots zusätzlich visuell gesichtet.

Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/53110842475/artifacts/18389733781 ; SHA-256 95e9a4ea5b628e1d05bc603450a2a174fb1795bfbd8eef452698ab2fc352dea7. Gesamtes Artefakt sieben Tage aufbewahrt; ausgewählte JSON-Belege dauerhaft unter docs/evidence/helpermonkey-2027-01-01/.

Verschiedene Suiten und zusätzliche Beobachtungen werden getrennt ausgewiesen. Technisch completed ist keine fachliche Agentenkompetenz. Web-Einrichtung, erzeugter Auftrag im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt.

## Bestehende Entwürfe und AdminMonkey-Abgleich

Aktuelle Workflowquellen, tatsächliche Run-/Importlogs und synchronisierte Snapshots abgeglichen. Diagnoseworkflow bleibt manuell, Master bleibt täglich und verwendet dieselbe Concurrency-Gruppe. Kein Ersatz-/Parallelzyklus gestartet. Lernmengen, Herkunft, fachliche Kompetenz und offizielle Zertifizierungen getrennt bewertet; Details und konkrete Zahlen ausschließlich im privaten Bericht.

Die beiden Entwürfe bleiben unaktiviert:

- https://github.com/oliverdering/odpc-sitebot/tree/helpermonkey-academy-lifecycle-draft-20261231 : Die Wiederherstellung würde eine bisher unsichtbare zusätzliche öffentliche Sektion samt Lernzahlen einblenden. Die offene Sichtbarkeitsentscheidung unter Layout-/Datengrenzen wird nicht durch einen automatischen Full-Module-Deploy vorweggenommen.
- https://github.com/oliverdering/odpc-sitebot/tree/adminmonkey-import-failure-draft-20261229 : Kein Importer-/Master-Workflow-Merge und keine Änderung eines temporären Endpunkts außerhalb von ai.odpc.de. Ein erfolgreicher Folgelauf beweist keinen identifizierten oder dauerhaft behobenen HTTP-502-Ursprung.

## Abschluss je Teilauftrag

- Quelle und Vorberichte: aktueller Stand und neueste Belege gelesen.
- Bewerbung: synthetisches IT-Anschreiben aus tatsächlicher Supporterfahrung mit Wortgrenze, kein Versand.
- Postfach: Musterbetrieb-Rückfrage mit Frist und Antwortentwurf, kein echtes Postfach gelesen.
- Büro: Projekt-Alpha-Notiz mit offenen Verantwortlichen, keine Ablage-/Kalenderänderung.
- Webmaster: example.org-Inhaltsentwurf, keine fremde Seite verändert.
- Marketing: Beispielcafé und WhatsApp-Beitrag ohne erfundene Preise, keine Veröffentlichung.
- Interview: IT-Support-Übung mit einer Frage pro Runde, kein Mikrofontest.
- Berichtsheft: zwei Stunden Netzwerktechnik und vier Stunden Support, keine Betriebsfreigabe.
- Auto: unruhigen Leerlauf ohne Fehlercodes für Werkstatt ordnen, keine Diagnose.
- PraeLex: anonymisierte A/B-Chronologie und offene Fragen, keine Rechtsberatung.
- Sprachen, Kopieren und Fehler: acht Sprachen, verweigerte Zwischenablage, manuelle Alternative, Anbieterwechsel, Wiederaufnahme und negative/teilweise Testmeldungen in tatsächlicher öffentlicher Browserabnahme.
- WhatsApp: Link und Hilfekontext geprüft, keine Nachricht gesendet; Besucher sendet selbst.
- Startseite/Premium: tatsächliche JavaScript-Sichtbarkeit und ODPC-Ziele in Desktop/Mobil geprüft; Academy-Beobachtung zusätzlich separat protokolliert.
- AdminMonkey: tatsächliche Workflow-/Run-/Import-/Datenbankbelege, Lerntracks und Kompetenzsnapshots geprüft; Details privat.
- Actions und PR #66: Continuous cycles, MVP tests, Global UI Deploy und aktueller Draft-/Merge-Status gelesen; keine experimentelle Backend-Freigabe.
- Innovationsmodul: nachgewiesene Monitoringlücke geschlossen, ohne neue öffentliche Lernzahlen oder Produktfreigaben.

## Innovationsentscheidung und nächste one.control-Aufgabe

Priorität nach Kundennutzen: Sichtbarkeit, erzeugter Arbeitsauftrag und tatsächlich autorisierte Aktion brauchen getrennte Belege. Ein fehlendes Lernpanel darf weder als fehlender Import noch als bestandene UI-Funktion gewertet werden. Die neue Beobachtung macht genau diesen Unterschied wiederholbar sichtbar.

Verworfen: öffentliche Aktivierung der Lernanzeige ohne geklärte Layout-/Datengrenzen, neue Modell-/Connector-API ohne autorisierten Nachweis, erzwungene Klicks oder Entfernen des Docks, rote Fälle grün umetikettieren, Quellenwachstum als Kompetenznachweis und zusätzliche Lernzyklen. Nächste Aufgaben: Sichtbarkeit der Academy unter den bestehenden Grenzen klären, mobile Überlagerung layoutneutral lösen und fachliche synthetische Antwort mit Quellen und unabhängiger Bewertung vor weiterem bloßem Quellenwachstum priorisieren. Keine Worker oder vertrauliche Datenübertragung an eine Koordination.

## Veröffentlichung und Grenzen

Main erhält nur die rein lesende QA-Ergänzung, diesen Prüfbericht und ausgewählte synthetische JSON-Belege. Keine Produktdatei oder produktiver Workflow geändert, kein SFTP-/Website-Release. Vorhandener begrenzter Veröffentlichungsweg mit Dateisicherung/Rollback bleibt unverändert. Die QA-Ergänzung ist über den einzelnen Commit zurücknehmbar; kein Produktiv-Rollback nötig.

Keine Besucher-Konten, echten Postfach-/Mandantendaten, physischen Geräte oder akustischen Mikrofon-/Hörtests geprüft. Künstliche Erkennung/Stimmkataloge sind synthetische Softwarefälle. Interne Lernzyklen, Herkunftsprüfung, Offline-Smoke und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte.

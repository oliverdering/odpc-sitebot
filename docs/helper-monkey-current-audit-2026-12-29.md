# Helper Monkeys: öffentliche Nachprüfung vom 29.12.2026

## Prüfstand und Umfang

Aktueller main-Stand fe663a158bbfe54d783de48e257fcc309e665502. Konzeptaudit vom 24.10. sowie jüngste Nachprüfungen vom 27./28.12. und aktuelle Workflowquellen gelesen. Keine AGENTS.md im Repository gefunden. Produktversion 0.14.14 ist der aktuelle Prüfstand. Layout, Stylesheets, Original-Logos und Markenbild bleiben unverändert.

Die vorhandene Live-Abnahme wird im nur lesenden Branch helpermonkey-audit-20261229 auf Commit 65c5915d142b23cbfa5c6ed551737f64156b717f ausgeführt. Nur eine Kommentarergänzung löst den bestehenden QA-Workflow aus; sie wird nicht auf main übernommen. Keine neue Automation, kein Lernzyklus oder Produktupload.

## Tatsächliche öffentliche Belege

https://github.com/oliverdering/odpc-sitebot/actions/runs/52478068757

38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen ohne Fehler/Warnungen. Alle 18 einzelnen synthetischen Aufgabenfälle plus zwei Gesamtprüfungen bestanden auf Desktop/Mobil. Beide unabhängigen Header-Modalfälle bestanden: negativer Körperversatz und Rückkehr zur Öffnungsposition samt vorherigem Inline-Zustand, Schließknopf und Escape.

Vollständige Browserprüfung: 69 bestanden, zwei fehlgeschlagen. Beide roten Meldungen entsprechen dem bekannten mobilen Konflikt: Die Sprachwahl des Utility-Docks fängt Klicks auf den schwebenden Connector-Knopf ab und blockiert damit auch den Einstieg in die gekoppelte mobile Scroll-/Viewport-Prüfung. Das ist kein neuer nachgewiesener Scrollversatz; die separat geprüften Header-Modalfälle sind grün. Blockierte nachgelagerte Fälle werden nicht als bestanden ausgegeben. Kein neues UI-Fehlerbild gegenüber dem Vortag.

Integriert bestanden außerdem 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests. Kein echter Produktupload oder Rollback; In-Memory-SFTP-Fälle bleiben synthetisch.

Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Version 0.14.14. Öffentliches CSS SHA-256 0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81, bytegleich zum Vortag. Desktop-/Mobil-Screenshots zusätzlich visuell gesichtet.

Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/52478068757/artifacts/18126996727 ; SHA-256 23fa2074de1223b2d31f36b730eedbd963f75c4288975c65f3735addf535e1bf. Gesamtes Artefakt sieben Tage aufbewahrt; ausgewählte JSON-Belege dauerhaft unter docs/evidence/helpermonkey-2026-12-29/.

Verschiedene Suiten werden getrennt ausgewiesen. Technisch completed ist keine fachliche Agentenkompetenz. Web-Einrichtung, erzeugter Auftrag im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt.

## Neuer AdminMonkey-Befund und gesicherter Entwurf

Der jüngste Master scheiterte beim Import mit HTTP 502; die nachgelagerte Snapshotveröffentlichung wurde korrekt übersprungen. Der Endpunkt wurde laut Log entfernt. Der HTTP-Status ist belegt; die genaue Ursache im Upstream ist damit nicht geklärt. Historische Erfolgssnapshots werden nicht als aktueller Wachstums-/Verbindungsnachweis ausgegeben. Run-, Quellen-, Datenbank- und Kompetenzdetails sowie Testresultate stehen im privaten Bericht.

Ein geprüfter Diagnoseentwurf liegt ausschließlich auf dem Branch https://github.com/oliverdering/odpc-sitebot/tree/adminmonkey-import-failure-draft-20261229 . Er ergänzt bei HTTP-Abbruch einen lokalen bereinigten Fehlerbeleg, hält mögliche Teilimporte ausdrücklich unbestätigt und verändert keine bisherigen Erfolgsbytes. Ein ausschließlich auf dem Entwurfsbranch ergänzter Schritt würde genau diese Datei nach Fehler als siebentägiges Artefakt sichern, sofern sie vorhanden ist; die YAML-Struktur ist geprüft, die Actions-Ausführung nicht aktiviert. Keine automatische Wiederholung und keine Behauptung, der Gatewayfehler sei behoben. Quellstand und Testdatei sind auf dem Entwurfsbranch versioniert.

Konkreter Aktivierungsblocker: Der vorhandene Importer erstellt und entfernt den temporären Endpunkt auf drol.odpc.de. Das liegt außerhalb des exklusiven ai.odpc.de-Auftrags. Ein Main-Push des Importers würde den vorhandenen Master automatisch starten. Deshalb kein Main-Merge des Entwurfs, kein Ersatzlauf, kein Eingriff in andere Webseiten. Diese Grenze wird nicht durch direkte Serverzugriffe umgangen. Der Code bleibt überprüfbar und reversibel gesichert.

## Abschluss je Teilauftrag

- Quelle und Vorberichte: aktueller Stand und neueste Belege gelesen; kein alter Branch als Produktivstand veröffentlicht.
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
- Startseite/Premium: tatsächliche JavaScript-Sichtbarkeit und ODPC-Ziele in Desktop/Mobil geprüft.
- AdminMonkey: tatsächliche Workflow-/Run-/Import-/Datenbankbelege, Lerntracks und Kompetenzsnapshots geprüft; Neuer Fehler und Grenzen privat dokumentiert.
- Actions und PR #66: Continuous cycles, MVP tests, Global UI Deploy und aktueller Draft-/Merge-Status gelesen; keine experimentelle Backend-Freigabe.
- Innovationsmodul: neuer konkreter Diagnoseentwurf offline geprüft und auf separatem Branch gesichert; keine neuen Worker oder Modellkosten.

## Innovationsentscheidung und nächste one.control-Aufgabe

Priorität ist jetzt eindeutige Importbestätigung statt zusätzlicher Quellenmengen oder einer weiteren Promptvariante. Der neue Fehlerbeleg trennt historischen Erfolg und unbekannten Zustand nach Requestabbruch. Ein bloßer HTTP-Retry wurde verworfen: Nach verlorener Antwort kann ein Batch schon übernommen worden sein. Eindeutige Versionsschlüssel schützen vor Duplikaten, verlorene Antwortzähler könnten aber neue Dokumentversionen falsch ausweisen. Dafür wären zusätzliche Bestätigungs-/Zählbelege notwendig.

Nächste Aufgaben: Zuständigkeit für den bestehenden außerhalb von ai.odpc.de liegenden Importweg klären und dort einen kontrollierten aktuellen Datenbanknachweis ermöglichen; anschließend Diagnoseentwurf beurteilen. Mobiler Overlaykonflikt bleibt eine separate layoutneutrale Aufgabe. Fachliche synthetische Antwort mit Quellen und unabhängiger Bewertung bleibt vor bloßem Quellenwachstum priorisiert. Keine vertraulichen Mandantendaten an eine Koordination übertragen.

## Veröffentlichung und Grenzen

Main erhält nur diesen Prüfbericht und ausgewählte synthetische JSON-Belege. Importer-/Testcode ausschließlich im Entwurfsbranch. Keine Produktdatei oder produktiver Workflow geändert, kein SFTP-/Website-Release. Vorhandener begrenzter Veröffentlichungsweg mit Dateisicherung/Rollback bleibt unverändert. Kein Produktiv-Rollback nötig, weil der Entwurf nicht aktiviert wurde.

Keine Besucher-Konten, echten Postfach-/Mandantendaten, physischen Geräte oder akustischen Mikrofon-/Hörtests geprüft. Künstliche Erkennung/Stimmkataloge sind synthetische Softwarefälle. Interne Lernzyklen, Herkunftsprüfung, Offline-Smoke und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte.

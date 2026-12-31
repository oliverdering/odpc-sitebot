# Helper Monkeys: öffentliche Nachprüfung vom 31.12.2026

## Prüfstand und Entscheidung

Aktueller main-Stand b751be733c6cfb0af296ed02064b9334fb15a30a. Konzeptaudit vom 24.10., aktueller Quellstand und jüngster Prüfbericht vom 30.12. gelesen; keine AGENTS.md im Repository gefunden. Produktversion 0.14.14 ist der aktuelle Prüfstand. Layout, Stylesheets, Original-Logos und Markenbild bleiben unverändert. Ohne neuen belegten Fehler oder Nutzen keine weitere Produktänderung.

Die vollständige bestehende Abnahme läuft auf dem aktuellen Stand in helpermonkey-audit-20261231, Commit de9b34a8b5a68f4323357996bf7c8a8cf2749952. Nur eine Kommentarergänzung löst den bestehenden QA-Workflow aus; sie wird nicht auf main übernommen. Keine neue Automation, keine Lernzyklen, kein Produktupload. Die am 30.12. getrennte Scroll-/Viewport-Prüfung bleibt erhalten, der schwebende Knopf wird unabhängig geprüft und nicht ausgeblendet.

## Tatsächliche öffentliche Belege

https://github.com/oliverdering/odpc-sitebot/actions/runs/52927363042

38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen ohne Fehler/Warnungen. Alle 18 einzelnen synthetischen Aufgabenfälle plus zwei Gesamtprüfungen bestanden auf Desktop/Mobil. Beide unabhängigen Header-Modalfälle bestanden. Integriert 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests bestanden; In-Memory-SFTP bleibt synthetisch.

Vollständige Standard-Browserprüfung: 71 bestanden, ein Fehler. Desktop und Mobil bestehen die gesamte Dialogscroll-/Kleinviewport-Folge mit sichtbarem Eingabefeld und Schließknopf bei 500 Pixel Viewporthöhe sowie Rückkehr zur Öffnungsposition. Der separat geprüfte schwebende mobile Knopf bleibt wegen des bekannten Utility-Dock-Konflikts rot. Kein neuer Fehler in dieser Standardsuite. Zusätzlich wurde die unten beschriebene fehlende Academy außerhalb dieser Suite separat beobachtet; sie ist nicht in deren Zähler enthalten.

Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Version 0.14.14. Öffentliches CSS SHA-256 0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81, bytegleich zum Vortag. Desktop-/Mobil-Startseite und mobile Kleinviewport-Screenshots zusätzlich visuell gesichtet.

Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/52927363042/artifacts/18314342025 ; SHA-256 ccfa6c54e2098b0855adc339e600f6070dffa79b97671a7be70e923a8cb9a3eb. Gesamtes Artefakt sieben Tage aufbewahrt; ausgewählte JSON-Belege dauerhaft unter docs/evidence/helpermonkey-2026-12-31/.

Verschiedene Suiten werden getrennt ausgewiesen. Technisch completed ist keine fachliche Agentenkompetenz. Web-Einrichtung, erzeugter Auftrag im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt.

## Neuer Sichtbarkeitsbefund: Academy fehlt

Zusätzliche echte Browserbeobachtung der öffentlichen /start/-Seite: eine AdminMonkey-Premiumkarte im gerenderten DOM, aber keine Academy-Sektion. Der Academy-Scripttext ist in der HTTP-Antwort vorhanden und entspricht dem unveränderten Repository-Stand. Die fehlende Anzeige ist kein Nachweis eines ausbleibenden Imports.

Der Quellstand reproduziert eine Startreihenfolgenlücke: Die Premiumkarte wartet beim Parsen auf DOMContentLoaded; die nachfolgende Academy-Routine prüft sofort, findet die Karte noch nicht und beendet sich. Ein separat gesicherter Entwurf wartet ebenfalls auf DOMContentLoaded und behält die Duplikatprüfung. Sein extrahierter tatsächlicher Scripttext wird offline mit synthetischem DOM/fetch geprüft. Detaillierte Testergebnisse stehen im privaten Bericht; kein gepatchter Live-Browser oder PHP-/Produktivrelease behauptet.

Entwurf: https://github.com/oliverdering/odpc-sitebot/tree/helpermonkey-academy-lifecycle-draft-20261231 . Nicht auf main aktiviert: Die Wiederherstellung würde eine bisher unsichtbare zusätzliche öffentliche Sektion samt Lernzahlen einblenden. Der Auftrag fordert unverändertes Layout und private Meldung von Lern-/Kompetenzdaten. Diese Sichtbarkeitsentscheidung bleibt deshalb getrennt von bereits autorisierten rein funktionalen Routinekorrekturen. Kein Full-Module-Deploy und kein SFTP-Upload. Der bestehende Global-UI-Workflow reagiert auch auf Branch-Pushes dieses Produktdateipfads; der Entwurfscommit ist ausdrücklich skip ci markiert und hat keine Push-Workflows gestartet.

## AdminMonkey-Abgleich

Aktuelle Workflowquellen, tatsächliche Run-/Importlogs und synchronisierte Snapshots abgeglichen. Diagnoseworkflow bleibt manuell, Master bleibt täglich und verwendet dieselbe Concurrency-Gruppe. Kein Ersatz-/Parallelzyklus gestartet. Lernmengen, Herkunft, fachliche Kompetenz und offizielle Zertifizierungen getrennt bewertet; Details und konkrete Zahlen ausschließlich im privaten Bericht.

Der Diagnoseentwurf vom 29.12. bleibt separat: https://github.com/oliverdering/odpc-sitebot/tree/adminmonkey-import-failure-draft-20261229 . Kein Importer-/Master-Workflow-Merge und keine Änderung eines temporären Endpunkts außerhalb von ai.odpc.de. Die dokumentierte Aktivierungsgrenze bleibt bestehen. Ein erfolgreicher Folgelauf beweist keinen identifizierten oder dauerhaft behobenen HTTP-502-Ursprung.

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
- Startseite/Premium: tatsächliche JavaScript-Sichtbarkeit und ODPC-Ziele in Desktop/Mobil geprüft.
- AdminMonkey: tatsächliche Workflow-/Run-/Import-/Datenbankbelege, Lerntracks und Kompetenzsnapshots geprüft; Details privat.
- Actions und PR #66: Continuous cycles, MVP tests, Global UI Deploy und aktueller Draft-/Merge-Status gelesen; keine experimentelle Backend-Freigabe.
- Innovationsmodul: Nutzenpriorität und verworfene Wege geprüft, keine neue Funktion nur zur Erzeugung einer Änderung veröffentlicht.

## Innovationsentscheidung und nächste one.control-Aufgabe

Priorität nach Kundennutzen bleibt ein eindeutiger Einstieg, ein prüfbarer Arbeitsauftrag und eine belegte Werkzeugaktion. Für den nächsten fachlichen Ausbau ist ein synthetischer Postfachauftrag mit expliziter Trennung von Antwortentwurf, fehlendem Zugriff und genehmigter Aktion sinnvoll. Vor Implementierung muss eine konkrete Lücke gegenüber den bereits vorhandenen Fehlermeldungs-, Anbieterwechsel- und Briefingtests belegt werden. Eine bloß anders formulierte Promptvariante wäre ohne solchen Nachweis keine Verbesserung.

Verworfen: neue Modell-/Connector-API ohne autorisierten Nachweis, erzwungene Klicks oder Entfernen des Docks, Umpositionieren unter eingefrorener Gestaltung, rote Fälle grün umetikettieren, Quellenwachstum als Kompetenznachweis und zusätzliche Lernzyklen. Nächste Aufgaben: mobile Überlagerung layoutneutral lösen; wiederkehrende Importfehler anhand aktueller Belege beobachten; fachliche synthetische Antwort mit Quellen und unabhängiger Bewertung vor weiterem bloßem Quellenwachstum priorisieren. Keine Worker oder vertrauliche Datenübertragung an eine Koordination.

## Veröffentlichung und Grenzen

Main erhält nur diesen Prüfbericht und ausgewählte synthetische JSON-Belege. Lifecycle-Code und Regression ausschließlich im separaten, unaktivierten Entwurfsbranch. Keine Produktdatei oder produktiver Workflow geändert, kein SFTP-/Website-Release. Vorhandener begrenzter Veröffentlichungsweg mit Dateisicherung/Rollback bleibt unverändert. Dokumentation ist über den einzelnen Commit zurücknehmbar; kein Produktiv-Rollback nötig.

Keine Besucher-Konten, echten Postfach-/Mandantendaten, physischen Geräte oder akustischen Mikrofon-/Hörtests geprüft. Künstliche Erkennung/Stimmkataloge sind synthetische Softwarefälle. Interne Lernzyklen, Herkunftsprüfung, Offline-Smoke und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte.

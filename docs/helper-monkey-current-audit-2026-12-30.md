# Helper Monkeys: unabhängige Scroll-/Viewport-Abnahme, 30.12.2026

## Prüfstand und konkreter Nutzen

Aktueller main-Stand 5c1121821ec54b09b8a109e80d9f3c94f887c10f. Konzeptaudit vom 24.10., aktueller Quellstand und jüngster Prüfbericht vom 29.12. gelesen; keine AGENTS.md im Repository gefunden. Produktversion 0.14.14 ist der aktuelle öffentliche Prüfstand. Layout, Stylesheets, Original-Logos und Markenbild bleiben unverändert.

Die vorherigen vollständigen Abnahmen belegten eine echte Prüflücke: Der bekannte verdeckte mobile Connector-Knopf verhinderte auch den unabhängigen Test von Dialogscrollen, kleinem Viewport, sichtbarem Eingabefeld/Schließknopf und Rückkehr zur Seite. Ein separater Header-Modaltest prüfte zwar den Versatz, aber nicht die gesamte Scroll-/Viewport-Folge.

## Kleine Änderung an der Prüfroutine

Nur scripts/restructure/scroll-qa.mjs wird geändert: Die Scroll-/Viewport-Folge öffnet den Dialog durch einen echten Klick auf den vorhandenen Header-Einstieg. Die tatsächliche Öffnungsposition wird weiterhin im ausgelösten Ereignis gemessen; alle strikten Positions-, Scroll-, Fokus-/Sichtbarkeits- und Rückkehrprüfungen bleiben erhalten. Kein force-Klick, kein Ausblenden, Verschieben oder Manipulieren des Sprachdocks. Der schwebende Knopf wird separat wie bisher geprüft; dessen Fehler bleibt rot. Damit kann eine Interaktionsstörung die unabhängige Prüfung anderer Funktionen nicht mehr blockieren.

Branch helpermonkey-audit-20261230, Commit 6712175e9b72f67ccbbabc32911704919f71a1e2; bestehender nur lesender Workflow https://github.com/oliverdering/odpc-sitebot/actions/runs/52708483008 . Keine neue Automation, keine Lernzyklen, kein Produktupload.

## Tatsächliche öffentliche Belege

38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen ohne Fehler/Warnungen. Alle 18 einzelnen synthetischen Aufgabenfälle plus zwei Gesamtprüfungen bestanden auf Desktop/Mobil. Beide unabhängigen Header-Modalfälle bestanden. Integriert 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests bestanden; In-Memory-SFTP bleibt synthetisch.

Vollständige Browserprüfung: 71 bestanden, ein Fehler. Desktop und Mobil bestehen jetzt die vollständige Dialogscroll-/Kleinviewport-Folge: Scrollen im Fenster, nächster Schritt oben, sichtbares Eingabefeld und Schließknopf bei 500 Pixel Viewporthöhe, Rückkehr zur Öffnungsposition und ursprünglicher Körperposition. Echte UI-Klicks über den Header; kein erzwungener Klick und kein Entfernen des Docks. Die zuvor blockierten mobilen Fälle sind damit tatsächlich geprüft.

Einziger verbleibender Fehler ist der separat geprüfte schwebende mobile Connector-Knopf, dessen Klick weiterhin durch die Sprachwahl des Utility-Docks abgefangen wird. Der Knopffehler wird nicht verschwiegen oder grün gewertet. Gegenüber 69 bestandenen / zwei roten Meldungen vom 29.12. kommen zwei tatsächlich ausgeführte erfolgreiche mobile Fälle hinzu; die rote Einstiegsblockade in der Scrollsuite entfällt durch Unabhängigkeit. Das ist verbesserte Prüfabdeckung, keine Behauptung einer behobenen Produktüberlagerung. Gesamtergebnis bleibt rot.

Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Version 0.14.14. Öffentliches CSS SHA-256 0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81, bytegleich zum Vortag. Desktop-/Mobil-Startseite und mobile Kleinviewport-Screenshots zusätzlich visuell gesichtet.

Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/52708483008/artifacts/18223543535 ; SHA-256 cea247ef850ac79caedbcc3c44bb97878351ec2498ad0e1918e1f88e81949b99. Gesamtes Artefakt sieben Tage aufbewahrt; ausgewählte JSON-Belege dauerhaft unter docs/evidence/helpermonkey-2026-12-30/.

Verschiedene Suiten werden getrennt ausgewiesen. Technisch completed ist keine fachliche Agentenkompetenz. Web-Einrichtung, erzeugter Auftrag im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt.

## AdminMonkey-Abgleich

Der jüngste reguläre Master ist nach dem HTTP-502-Fehler wieder erfolgreich abgeschlossen. Run-/Importlog und synchronisierte Snapshots wurden abgeglichen. Der Diagnoseentwurf vom 29.12. blieb unaktiviert; die Erholung wird nicht diesem Entwurf zugeschrieben. Das belegt einen wieder erfolgreichen Import, aber keine identifizierte oder dauerhaft behobene Upstream-Ursache. Einzelne Run-, Quellen-, Datenbank-, Kompetenz- und Testdetails stehen ausschließlich im privaten Bericht. Kein manueller Ersatzlauf oder Parallelzyklus gestartet.

Der vorhandene Diagnoseentwurf bleibt separat unter https://github.com/oliverdering/odpc-sitebot/tree/adminmonkey-import-failure-draft-20261229 . Kein Importer-/Master-Workflow-Merge, kein Endpoint außerhalb von ai.odpc.de verändert. Die dort dokumentierte Aktivierungsgrenze bleibt bestehen.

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
- Sprachen, Kopieren und Fehler: acht Sprachen, verweigerte Zwischenablage, manuelle Alternative, Anbieterwechsel, Wiederaufnahme und negative/teilweise Testmeldungen in echter öffentlicher Browserabnahme.
- WhatsApp: Link und Hilfekontext geprüft, keine Nachricht gesendet; Besucher sendet selbst.
- Startseite/Premium: tatsächliche JavaScript-Sichtbarkeit und ODPC-Ziele in Desktop/Mobil geprüft.
- AdminMonkey: tatsächliche Workflow-/Run-/Import-/Datenbankbelege, Lerntracks und Kompetenzsnapshots geprüft; Details privat.
- Actions und PR #66: Continuous cycles, MVP tests, Global UI Deploy und aktueller Draft-/Merge-Status gelesen; keine experimentelle Backend-Freigabe.
- Innovationsmodul: nachgewiesene Prüflücke geschlossen, ohne einen Produktfehler zu verstecken oder Gestaltung zu ändern.

## Innovationsentscheidung und nächste one.control-Aufgabe

Priorität nach Kundennutzen: Eine bekannte Einstiegsstörung darf nicht verhindern, dass andere Funktionen überprüft werden. Verworfen wurden erzwungene Klicks, künstliches Entfernen des Docks und ein Umbenennen roter Fälle in grüne. Die Prüfroutine verwendet stattdessen einen echten vorhandenen alternativen Einstieg; der Knopftest bleibt unabhängig.

Nächste Aufgaben: mobilen Overlaykonflikt layoutneutral lösen; wiederkehrende Importfehler anhand aktueller Belege beobachten; fachliche synthetische Antwort mit Quellen und unabhängiger Bewertung vor weiterem bloßem Quellenwachstum priorisieren. Keine neue Promptvariante ohne nachgewiesenen Nutzen, keine Worker oder vertrauliche Datenübertragung an eine Koordination.

## Veröffentlichung und Grenzen

Main erhält nur die geprüfte Scroll-QA-Datei, diesen Prüfbericht und ausgewählte synthetische JSON-Belege. Keine Produktdatei oder produktiver Workflow geändert, kein SFTP-/Website-Release. Vorhandener begrenzter Veröffentlichungsweg mit Dateisicherung/Rollback bleibt unverändert. Die Teständerung ist über den einzelnen Commit zurücknehmbar; kein Produktiv-Rollback nötig.

Keine Besucher-Konten, echten Postfach-/Mandantendaten, physischen Geräte oder akustischen Mikrofon-/Hörtests geprüft. Künstliche Erkennung/Stimmkataloge sind synthetische Softwarefälle. Interne Lernzyklen, Herkunftsprüfung, Offline-Smoke und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte.

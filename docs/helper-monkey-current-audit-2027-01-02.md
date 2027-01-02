# Helper Monkeys: öffentliche Nachprüfung vom 02.01.2027

## Prüfstand und Entscheidung

Aktueller Quellstand ed8ee6781010c378a25695a16080f30cc3b8d1e7 heruntergeladen; relevante Produkt-/Workflowquellen und Änderungen zum bisherigen Stand geprüft. Konzeptaudit vom 24.10.2026 und Berichte vom 31.12. sowie 01.01. gelesen. Keine AGENTS.md im Repository. Seit der letzten Prüfung keine Produkt- oder Workflowänderung; aktuelle öffentliche Version 0.14.14.

Kein neu belegter Produktfehler oder zusätzlicher Kundennutzen rechtfertigt heute eine Änderung. Deshalb keine Produktdatei, kein Workflow, kein Layout, Stylesheet, Original-Logo oder Markenbild geändert. Kein Website-/SFTP-Release; vorhandener begrenzter Veröffentlichungsweg mit Baselinevergleich, Dateisicherung und Rollback geprüft und unverändert. Dokumentation ist per Commit rücknehmbar.

## Frische öffentliche Belege

Bestehende Live-Abnahme 53110842475, **Versuch 2 vom 02.01.2027**, auf unverändertem QA-Commit ef34ba871955ec0c634151f90da3d3519286b184 erneut ausgeführt: https://github.com/oliverdering/odpc-sitebot/actions/runs/53110842475/attempts/2 . Keine neue Automation und kein Lernzyklus. Der Code entspricht der heutigen Main-QA; Metadaten-/Datensnapshotänderungen seitdem betreffen den Testcode nicht.

Vollständige Standard-Browserprüfung: 71 bestanden, ein bekannter Fehler (mobiler schwebender Connector wird vom Utility-Dock abgefangen). Alle 18 einzelnen synthetischen Agentenfälle plus zwei Gesamtprüfungen bestanden; beide unabhängigen Header-Modalfälle bestanden. Dazu 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests bestanden. Die neue getrennte Academy-Beobachtung ergibt auf Desktop/Mobil jeweils eine AdminMonkey-Karte, null Academy-Sektionen und vorhandenen Scriptmarker; Status offen, kein bestandener Funktionstest. Keine Lernzahlen daraus ausgelesen.

Artefakt 18454596761 vom 02.01.: https://github.com/oliverdering/odpc-sitebot/actions/runs/53110842475/artifacts/18454596761 ; SHA-256 4f9e35ef42a5544293631abdff50d27359549a832a77a3cb617064dbc4d3a413, sieben Tage aufbewahrt. Neue Belege nicht mit dem Artefakt aus Versuch 1 vermischt. Desktop-/Mobil-Startseite und mobile Kleinviewport-Dialogansicht anhand der tatsächlichen Screenshots zusätzlich visuell gesichtet.

Zusätzlich heutige direkte öffentliche Endpunkt-/FAQ-/Downloadprüfung: 38 Checks, null Fehler und Warnungen. Root, /start/ und Bewerbungsstart HTTP 200, Version 0.14.14. CSS-SHA-256 0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81, bytegleich zum Vortag. Ausgewählte JSON-Belege dauerhaft in docs/evidence/helpermonkey-2027-01-02/.

## Abschluss je Teilauftrag

Die neun synthetischen Aufträge prüfen Einrichtungsdialog und erzeugten Arbeitsauftrag, nicht die tatsächliche fachliche Antwort aller externen KI-Anbieter:

| Monkey | Beispiel und geprüfte Grenze |
|---|---|
| Bewerbung | IT-Anschreiben aus fünf Jahren tatsächlicher Supporterfahrung, maximal 120 Wörter; kein Versand |
| Postfach | Musterbetrieb-Rückfrage mit Frist; ausschließlich Entwurf, kein echtes Postfach |
| Büro | Projekt-Alpha-Notiz, offene Verantwortliche; keine Ablage-/Kalenderänderung |
| Webmaster | example.org-Inhaltsentwurf; keine fremde Webseite verändert |
| Marketing | Beispielcafé und WhatsApp-Beitrag; keine erfundenen Preise, keine Veröffentlichung |
| Interview | IT-Support-Übung mit einer Frage pro Runde; kein akustischer Test |
| Berichtsheft | Zwei Stunden Netzwerktechnik und vier Stunden Support; keine Freigabe/Unterschrift |
| Auto | Unruhiger Leerlauf ohne Fehlercodes; Werkstattübersicht statt Diagnose/Fahrfreigabe |
| PraeLex | Anonymisierte A/B-Chronologie; offene Fragen statt Rechtsberatung |

Sprachwahl, Anbieterwechsel, Wiederaufnahme, Kopierfunktion, verweigerte Zwischenablage und manuelle Alternative sowie negative/teilweise Testmeldungen gehören zur tatsächlichen Browserabnahme. Arbeitsaufträge verlangen nur tatsächlich verfügbare Werkzeuge; Web-Meldungen sind kein Zugriffsnachweis. FAQ unterscheidet weitere KI-Anbieter von den drei direkt angebotenen Dialogpfaden. Persönliche WhatsApp-Hilfe und Hilfekontext werden als Link geprüft; keine Nachricht versendet. Start-/Premium-Eingliederung und ODPC-Produktziele werden auf Desktop/Mobil geprüft.

AdminMonkey: aktuelle Workflowquellen, tatsächliche Run-/Importlogs, Datenbanksnapshots, Lerntracks und Kompetenzgrenzen abgeglichen. Lern-/Kompetenzmengen und konkrete Bildungsbelege ausschließlich privat dokumentiert. Diagnoseworkflow ausschließlich manuell; Master weiterhin täglich, gemeinsame Concurrency-Gruppe. Kein Ersatz-/Parallelzyklus gestartet. Ein heute früh fehlender Run beweist wegen dokumentierter später Starts noch keinen Tagesausfall.

Continuous knowledge cycles, MVP tests, Global UI Deploy und begrenzten Dialogrelease frisch abgefragt. PR #66 weiterhin offen, Draft und unmerged; keine Freigabe experimentellen Backend-Codes. Keine neuen Deploymentfehler festgestellt. Technisch completed ist kein fachlicher Erfolg; interne Lernzyklen und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen.

## Bestehende Blocker, Innovation und nächste Priorität

Die bekannte mobile Überlagerung und die Academy-Sichtbarkeitsfrage bleiben getrennt. Bestehende Entwürfe helpermonkey-academy-lifecycle-draft-20261231 und adminmonkey-import-failure-draft-20261229 nicht aktiviert. Eine neue öffentliche Lernsektion samt Lernzahlen würde die offenen Layout-/Datengrenzen berühren; der Importdiagnoseentwurf betrifft einen temporären Endpunkt außerhalb von ai.odpc.de. Keine Umgehung dieser Grenzen.

Kreativer Ansatz bleibt eine getrennte Nachweiskette für sichtbaren Einstieg, vollständig übernommenen Auftrag und tatsächlich autorisierte Aktion. Hypothese eines neuen Arbeitsauftragsmoduls verworfen: vorhandene Briefing-, Anbieterwechsel-, Kopier-/Wiederaufnahme- und Freigabeprüfungen decken den beobachteten Bedarf bereits ab. Kein neuer Prompt nur für eine künstliche Änderung. Quellenwachstum nicht als Kompetenzgewinn umdeuten. Nächste konkrete one.control-Aufgaben: mobilen Einstieg layoutneutral lösen, Academy-Sichtbarkeit unter den geltenden Grenzen entscheiden, anschließend eine tatsächliche synthetische Antwort mit Quellen und unabhängiger Bewertung belegen. Keine Worker oder vertrauliche Datenübermittlung an die Koordination.

## Grenzen

Keine privaten Besucherkonten, echten Mandantendaten oder Postfachinhalte verwendet. Keine tatsächlichen externen KI-Antworten, Kontofreigaben, produktiven Werkzeugaktionen, physischen Geräte oder akustischen Mikrofon-/Hörtests bestätigt. Simulierte Recognition-/Stimmkatalog- und SFTP-Fälle sind Softwaretests. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte. Keine anderen Projekte gestartet.

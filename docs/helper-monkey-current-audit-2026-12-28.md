# Helper Monkeys: öffentliche Nachprüfung vom 28.12.2026

## Prüfstand und Entscheidung

Aktueller main-Stand `85c43017b76337a5a15553f44ba84f0ab8a4f770`. Konzeptaudit vom 24.10. sowie die neuesten Prüfberichte vom 26. und 27.12. gelesen; keine AGENTS.md im Repository gefunden. Produktversion 0.14.14 ist der erwartete aktuelle Live-Stand. Keine zusätzliche Produktänderung ohne neu belegten Nutzen. Layout, Stylesheets, Original-Logos und Markenbild bleiben unverändert.

Die bestehende vollständige Abnahme läuft auf dem aktuellen Stand in `helpermonkey-audit-20261228`, Commit `9befac147056e97fab678f4cc1621f8d6348aa35`, mit genau einer Kommentarergänzung zum Auslösen des bestehenden QA-Workflows. Diese Ergänzung ist kein neuer Zeitplan und wird nicht auf main übernommen. Keine Uploadschritte, SFTP-Zugänge oder kostenpflichtigen Modellaufrufe im QA-Workflow.

## Tatsächliche öffentliche Abnahme

https://github.com/oliverdering/odpc-sitebot/actions/runs/52253356477

38 Endpunkt-, FAQ-, Manifest- und Downloadprüfungen ohne Fehler/Warnungen. Alle 18 einzelnen synthetischen Aufgabenfälle plus zwei Gesamtprüfungen bestanden auf Desktop/Mobil. Beide unabhängigen Header-Modalfälle bestanden: negativer Körperversatz und Rückkehr zur Öffnungsposition samt vorherigem Inline-Zustand, Schließknopf und Escape.

Vollständige Browserprüfung: **69 bestanden, zwei fehlgeschlagen**. Wie am 27.12. fängt die mobile Sprachwahl des Utility-Docks den Klick auf den schwebenden Connector-Knopf ab. Dieser bekannte Konflikt blockiert auch den Einstieg in die gekoppelte mobile Scroll-/Viewport-Prüfung. Das ist kein neuer nachgewiesener Scrollversatz; die unabhängig geprüften Header-Modalfälle sind grün. Die blockierten nachgelagerten Fälle werden nicht als bestanden ausgegeben. Header-Einstieg, alle neun Agentenkarten, Sprachen, Kopieren, Hilfe, Kontextwechsel, Kontorückmeldungen und Premium-Verweise bestehen. Kein neues Fehlerbild oder neuer fachlicher Verbesserungsbeleg gegenüber dem Vortag.

Die integrierte Abnahme auf aktuellem main-Prüfcode bestätigt außerdem 76 Dialog-/Runtime-Softwaretests und 19 Schutz-/Integrationstests. Es fand kein echter Produktupload oder Rollback statt; In-Memory-SFTP-Tests bleiben synthetisch.

Hauptseite, /start/ und Bewerbungsstart liefern HTTP 200 und Dialogversion 0.14.14. Öffentliches CSS SHA-256 `0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81`, bytegleich zum Vortag. Desktop-/Mobil-Screenshots wurden zusätzlich visuell gesichtet.

Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/52253356477/artifacts/18032587916 ; SHA-256 `6d53d1cb5786d17ba799f87396a94bf0fff20e42af8da7962028f32535cce130`. Gesamtes Artefakt sieben Tage aufbewahrt; ausgewählte JSON-Belege dauerhaft unter `docs/evidence/helpermonkey-2026-12-28/`.

Die Ergebnisse verschiedener Suiten werden getrennt ausgewiesen. Ein technisch abgeschlossener Workflow ist keine fachliche Agentenkompetenz und ein Nutzerbericht über einen Verbindungstest ist keine vom Webseitenbetreiber geprüfte Kontoverbindung.

## Abschluss je Teilauftrag

| Teilauftrag | Prüfung | Grenze |
|---|---|---|
| Quelle und Vorberichte | Aktueller main, Konzeptaudit und neueste Nachprüfungen gelesen | Keine alten Branches als Live-Quelle veröffentlicht |
| Neun Monkey-Arbeitsaufträge | Synthetische Desktop-/Mobil-Szenarien in eigenständigem Schritt | Erzeugte Aufträge geprüft, keine externen Modellantworten |
| Bewerbung | Tatsächliche Supporterfahrung, IT-Anschreiben und Wortgrenze | Kein erfundener Werdegang oder Versand |
| Postfach | Musterbetrieb-Rückfrage mit Frist und Antwortentwurf | Kein echtes Postfach gelesen |
| Büro | Projekt-Alpha-Notiz mit offenen Verantwortlichen | Keine Ablage-/Kalenderänderung |
| Webmaster | example.org-Inhaltsentwurf | Keine fremde Website verändert |
| Marketing | Beispielcafé und WhatsApp-Beitrag ohne erfundene Preise | Keine Veröffentlichung |
| Interview | IT-Support-Übung mit einer Frage pro Runde | Kein echter Mikrofontest |
| Berichtsheft | Tagesbericht aus zwei Stunden Netzwerktechnik und vier Stunden Support | Keine Betriebsfreigabe behauptet |
| Auto | Unruhiger Leerlauf ohne Fehlercodes für Werkstatt ordnen | Keine Diagnose oder Fahrzeugfreigabe |
| PraeLex | Anonymisierte A/B-Chronologie und offene Fragen | Keine Rechtsberatung oder Kanzleisystemfreigabe |
| Sprachwahl, Kopieren, Fehlerfälle | Acht Sprachen, Zwischenablageverweigerung, KI-Wechsel und Wiederaufnahme | Browserzustände mit synthetischen Eingaben |
| Kontoverbindungen und Hilfe | Teilweise/negative Testergebnisse, ausgewählte Dienste, WhatsApp-Kontext | Keine Besucher-Konten autorisiert oder Nachrichten gesendet |
| Startseite und Premium | Reale JavaScript-Sichtbarkeit und erwartete ODPC-Ziele | Kein Backend aus PR #66 freigegeben |
| AdminMonkey | Workflow-, Run-, Import- und Datenbankbelege sowie Kompetenzsnapshots geprüft | Zahlen/Tests/Bildungsstand ausschließlich im privaten Bericht |
| Innovationsmodul / one.control | Nutzenpriorität und verworfene Wege dokumentiert | Keine zusätzlichen Worker, Kosten oder vertrauliche Datenübertragung |

## Innovationsentscheidung und nächste Aufgaben

Priorität nach Kundennutzen: Erst den eindeutigen Einstieg und einen überprüfbaren Arbeitsauftrag sicherstellen, dann neue Fähigkeiten ergänzen. Eine zusätzliche Promptvariante ohne nachgewiesenen Fehler würde die Menge erhöhen, aber keinen belegten Nutzen liefern; heute deshalb keine solche Produktänderung.

Konkreter kreativer Ansatz für den nächsten fachlichen Ausbau: einen synthetischen Beispielauftrag mit drei getrennten Nachweisen bewerten – vollständige erforderliche Angaben, erwartetes Ergebnis und erlaubte Werkzeugaktion. Ein kopierbarer Auftrag erfüllt nur die ersten beiden Teile; reale Kontowerkzeuge benötigen gesonderte autorisierte Belege. Ein interner Mustertext darf nicht als unabhängig bewertete Agentenantwort ausgegeben werden.

Verworfen: Umpositionieren oder Ausblenden des mobilen Sprachdocks unter unveränderter Layoutvorgabe; Klicks blind durch einen funktionierenden Sprachwähler weiterreichen; wiederholte Testläufe bis zufällig grün; neue kostenpflichtige Modellbewertung; bloßes Quellenwachstum als Kompetenznachweis. Die nächste one.control-Aufgabe bleibt eine layoutneutrale Lösung des mobilen Einstiegskonflikts und eine fachliche synthetische Antwort mit Quellen und unabhängiger Bewertung. Keine parallelen Lernzyklen gestartet.

## Veröffentlichung und Rücknahme

Nur dieser technische Prüfbericht und ausgewählte synthetische JSON-Belege werden auf main versioniert. Keine Produktdatei geändert, kein SFTP-/Website-Release. Der bestehende begrenzte Releaseweg mit Dateisicherung und Rückrollkontrolle bleibt erhalten. Dokumentationsänderungen sind über den einzelnen Commit zurücknehmbar; kein unnötiger Produktupload zur Dokumentation einer Prüfung.

## Grenzen

Web-Einrichtungsdialog, Arbeitsauftrag im eigenen KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt. Keine echten Mandanten-/Postfachdaten, Besucher-Konten, physischen Geräte oder akustischen Mikrofon-/Hörtests geprüft. Künstliche Spracherkennung und Stimmkataloge sind synthetische Softwarefälle. Keine Zertifizierungen behauptet. Keine Kosten, Abos, kostenpflichtigen Modellaufrufe, Zugangs-/Rechte-/Hostingänderungen, neuen Automationen oder Nachrichten an Dritte. PR #66 bleibt experimentell und unveröffentlicht.

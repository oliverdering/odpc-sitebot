# Helper Monkey: Seitenposition beim Dialogwechsel, 26.12.2026

## Befund und Nutzen

Basis: main `dce2d2b8926b3859dd31dcc295927348d283d77c`. Gelesen: Konzeptaudit vom 24.10. und Release-/Prüfbericht vom 25.12. Die vollständige öffentliche Abnahme meldet seit mehreren Durchläufen einen reproduzierbaren Scrollversatz: Beim modalen Öffnen ist der Hintergrundkörper fixiert, der tatsächliche `top`-Wert aber `0px`, obwohl der gespeicherte Seitenversatz negativ ist. Besucher verlieren damit ihren sichtbaren Seitenkontext beim Wechsel in den Connector.

Ursache ist eine konkurrierende wichtige `body`-Regel. Die vorhandene Dialogsteuerung setzt eine CSS-Variable für den Versatz; sie gewinnt gegen diese Regel nicht. Die Korrektur gehört zur temporären Scrollsperre, nicht zu einem neuen Layout.

## Erfolgreich veröffentlichte Korrektur 0.14.14

Nur die Dialog-PHP-Datei wird funktional verändert. Beim erstmaligen modalen Öffnen speichert JavaScript den bestehenden Inline-`top`-Wert samt Priorität und setzt während des Dialogs den gespeicherten negativen Seitenversatz mit ausreichender Priorität. Beim Schließen wird der ursprüngliche Inline-Zustand exakt wiederhergestellt. Erneutes Öffnen während des bereits offenen Dialogs überschreibt weder Seitenposition noch ursprüngliches Fokusziel; redundantes Schließen verändert die neue Seitenposition nicht.

Keine Stylesheets, Layoutdateien, Logos oder Markenbilder geändert. Die normale Seitengestaltung bleibt erhalten. Der unabhängig bestehende Konflikt zwischen mobilem schwebendem Connector-Knopf und Sprachdock wird nicht durch Verschieben oder Umgestalten von Bedienelementen umgangen. Der sichtbare Header-Einstieg bleibt verfügbar.

Der bestehende begrenzte Veröffentlichungsweg sichert und prüft drei Dialogdateien; Core und Textkatalog bleiben inhaltlich unverändert. Baselineabweichungen verhindern den Upload. Die neue Modalprüfung läuft vor Veröffentlichung isoliert und nachher auf der tatsächlichen öffentlichen Seite innerhalb der Rückrollkontrolle. Die bestehende Löschprüfung in acht Sprachen und alle neun Aufgabenwege bleiben ebenfalls Teil der Rückrollkontrolle.

## Regressionen

- 76 JavaScript-Prüfungen, neun Python-Dialogregressionen und 19 Schutz-/Integrationstests lokal bestanden.
- Neue Integration: Fehlgeschlagene Modal-Live-Abnahme führt mit dem tatsächlichen Uploader und synthetischem In-Memory-SFTP zur Wiederherstellung der exakten Sicherungsbytes. Kein synthetischer Test wird als echter Produktiv-Rollback ausgegeben.
- Sechs isolierte Browserfälle: Desktop/Mobil jeweils ohne Inline-Versatz, mit normalem `0px` und mit `11px !important`; echte Komponentenskripte und ein konkurrierendes `body {top:0!important}` im Testdokument. Die Testdatei verändert keine produktiven Stylesheets. Zweifaches Öffnen, Schließen per Knopf/Escape, genaue Rückkehr zur Seitenposition und Wiederherstellung der vorherigen Inline-Priorität werden geprüft. Programmgesteuerte Wiederholungsereignisse sind ausdrücklich simuliert.
- Zwei echte öffentliche Modalprüfungen: Desktop/Mobil über den vorhandenen Header-Einstieg, ohne künstliche Inline-Ausgangswerte. Rückkehr zur Seite und vorheriger Inline-Zustand werden geprüft. Physische Geräte oder Mikrofone werden dadurch nicht bestätigt.

## Korrektur des neuen Testmesspunkts und reale Rückrollbelege

Die ersten beiden Releaseversuche bestanden die isolierten Browserfälle, scheiterten aber in der neu geschriebenen Live-Abnahme: Der Test verglich den Versatz mit `scrollY=900` vor dem Playwright-Header-Klick. Playwright hatte den Header vor dem tatsächlichen Öffnungsereignis selbst in den sichtbaren Bereich gescrollt. Die Diagnose zeigte eine tatsächliche Öffnungsposition von 415 und einen dazu korrekt passenden Inline-/berechneten Wert `-415px`. Die Funktionskorrektur war dabei unverändert.

Die neue Prüfung erfasst nun wie die bereits vorhandene vollständige Scrollprüfung die Position im auslösenden Öffnungsereignis. Die strikte Kontrolle von negativem Versatz, Rückkehr zur Öffnungsposition und ursprünglicher Inline-Priorität bleibt erhalten. Der vorausgegangene gewünschte Scrollpunkt und die tatsächliche Öffnungsposition werden getrennt protokolliert.

Beide fehlgeschlagenen Live-Abnahmen lösten den echten bestehenden Rollback aus; die öffentliche Seite lieferte danach wieder 0.14.13. Die nächste SFTP-Baselineprüfung akzeptierte die vollständigen vorherigen Dateien erneut. Dies belegt die reale Wiederherstellung; es wird nicht nur aus einem grünen synthetischen Test abgeleitet.

- Erster Versuch: https://github.com/oliverdering/odpc-sitebot/actions/runs/51919649107
- Diagnoseversuch: https://github.com/oliverdering/odpc-sitebot/actions/runs/51919914964
- Korrigierter Testcode: `ec156e3712e46ec8cb64c64656ea1549d026caf3`; Produktkorrektur unverändert seit `46d4a3fcaaee757fb60d955d94f99ddcd35e0682`.

## Öffentliche Vorabprüfung

https://github.com/oliverdering/odpc-sitebot/actions/runs/51918590751 — abgeschlossen: 38 Endpunkt-/FAQ-/Download-Prüfungen ohne Fehler/Warnungen, 18 einzelne Aufgabenabläufe plus zwei Gesamtprüfungen erfolgreich. Vollständige öffentliche UI: 67 Prüffälle bestanden, drei fehlgeschlagen (Scrollversätze auf Desktop/Mobil und verdeckter mobiler Connector-Knopf). Die vollständige Vorabprüfung wird vor einem Produktupload abgeschlossen, damit sich deren Live-Stand nicht während des Durchgangs ändert.

Neun synthetische Szenarien: Bewerbung mit tatsächlichen Qualifikationen/Wortgrenze; Muster-Postfachnachricht nur als Antwortentwurf; Besprechungsnotiz mit offenen Verantwortlichen; example.org-Inhaltsentwurf ohne Seitenänderung; Beispielcafé-Beitrag ohne erfundene Preise; Interview mit einer Frage je Runde; Ausbildungsbericht aus tatsächlichen sechs Stunden; Fahrzeugübersicht ohne Diagnose; anonymisierte Rechtschronologie ohne Rechtsberatung. Auf Desktop und Mobil werden Startlink, Angaben, Hilfekontext, genaues Kopieren und Wiederaufnahme nach Neuladen geprüft.

FAQ-Anbietertexte, acht Sprachen, KI-Wechsel, fehlender Zugriff, negative/teilweise Testmeldungen, Kopierfehler, Kontorückmeldungen, WhatsApp-Kontext, Startseite und Premium-Eingliederung werden unabhängig geprüft. Web-Einrichtungsdialog, Arbeitsauftrag für das eigene KI-Konto und tatsächlich autorisierte Werkzeugaktionen bleiben getrennt.

## Erfolgreicher Release und gezielte Live-Belege

Erfolgreicher bestehender Release: https://github.com/oliverdering/odpc-sitebot/actions/runs/51920187984 ; abschließender Commit `ec156e3712e46ec8cb64c64656ea1549d026caf3`. Vor dem Upload bestanden PHP-Syntax, 76 JavaScript-, neun Python- und 19 Schutz-/Integrationstests, sechs isolierte Scrollfälle und 16 isolierte Löschfälle.

Nach Upload bestanden beide echten öffentlichen Scrollfälle auf Desktop/Mobil. Sie erfassen die tatsächliche Öffnungsposition im Ereignis, prüfen passenden negativen Versatz sowie korrekte Rückkehr und wiederhergestellte Inline-Priorität beim Schließen per Knopf/Escape. Zusätzlich bestanden alle 16 Live-Löschfälle (acht Sprachen × Desktop/Mobil) und erneut alle neun Aufgabenwege auf beiden Viewports einschließlich Briefing, Hilfekontext, genauem Kopieren und Wiederaufnahme.

Die vollständigen SFTP-Dateien, öffentlichen Assets und normalen/Cache-Prüfadressen wurden im vorhandenen Rückrollweg verifiziert. Sicherungs-/Live-Artefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/51920187984/artifacts/17901311641 ; SHA-256 `8ac246e6d8b49d798e2162258bfb99e1d5fd199bc0af46b500a4bf59747573d5`.

Unabhängiger HTTP-Abgleich nach vollständigem Release: Hauptseite, /start/ und Bewerbungsstart liefern regulär HTTP 200 und Version 0.14.14. Core und Textkatalog bleiben bytegenau unverändert; CSS bleibt unverändert mit SHA-256 `0a80a58748c1aedc7bacce19c3f141c80ba426095ab3b142bb89b8fca0b52a81`. Die neue Baseline wird aus dem erfolgreichen, durch SFTP-Abgleich belegten Releasebericht versioniert. Echte Desktop-/Mobil-Screenshots nach Rückkehr zur Seite zusätzlich visuell gesichtet.

JSON-Belege unter `docs/evidence/helpermonkey-2026-12-26/` trennen Vorabprüfung, sechs isolierte Scrollfälle, zwei echte Live-Scrollfälle, reale Rückrollwiederherstellung und unabhängige HTTP-Prüfung. Vollständige öffentliche Nachprüfung: https://github.com/oliverdering/odpc-sitebot/actions/runs/51920723927 — abgeschlossen mit 71 bestandenen und einem fehlgeschlagenen UI-Prüffall; Testcode auf `4d366ca9196889706676dc1202473769bb586f09`, tatsächlicher Dialog wird explizit als 0.14.14 geprüft.

Die vollständige Nachprüfung bestätigt auf 0.14.14 beide zuvor roten Scroll-/Viewport-Prüfungen. 38 Endpunkt-/FAQ-/Download-Prüfungen sowie 18 einzelne Aufgabenfälle plus zwei Gesamtprüfungen bestanden erneut. Einziger verbleibender UI-Fehler: Der mobile schwebende Connector-Knopf wird durch die Sprachwahl des Utility-Docks abgefangen. Dieser bestehende Befund bleibt sichtbar rot; der echte Header-Einstieg, alle neun Agentenkarten, Hilfe und Aufgabenübergaben bestehen. Das Gesamtergebnis wird ausdrücklich nicht als vollständig grün ausgegeben. Sprach-/Spracherkennungstests mit künstlichen Katalogen/Ergebnissen bleiben synthetisch.

Nachprüfungsartefakt: https://github.com/oliverdering/odpc-sitebot/actions/runs/51920723927/artifacts/17902240499 ; SHA-256 `67992840c9424d18df94369602b917c7d737659cb9a6a8853b1f2a7ceedfaec6`. Ausgewählte JSONs sind als `after-full-report.json` und `after-full-task-scenarios.json` dauerhaft versioniert; das vollständige CI-Artefakt hat sieben Tage Aufbewahrung.

## Innovationsentscheidung und nächste one.control-Aufgaben

Priorisiert: verlässlicher Kontextwechsel zwischen Webseite und Monkey-Dialog. Eine weitere Prompt-/Agentenfunktion wäre heute weniger nützlich als der belegte Verlust der Seitenposition. Die Lösung erhält einen bereits vorhandenen Zustand und nimmt die kleinste temporäre Korrektur während des Dialogs vor.

Verworfen: Stylesheet-/Layoutumbau, pauschales Entfernen konkurrierender globaler Regeln, dauerhaftes Überschreiben des Inline-Stils, blindes Setzen von `top:0` beim Schließen und Umpositionieren des mobilen Sprachdocks. Keine neuen Zugriffsrechte, Worker, Dienste oder Modellkosten nötig.

Nächste Aufgaben: unabhängigen mobilen Überlagerungsbefund unter den geltenden Layoutgrenzen getrennt bewerten; fachliche AdminMonkey-Antworten mit Quellen und unabhängiger Bewertung belegen. Dokumentmengen bleiben von Kompetenz und offiziellen Microsoft-Zertifizierungen getrennt.

## Abschluss je Teilauftrag

| Teilauftrag | Beleg / Ergebnis | Grenze |
|---|---|---|
| Quelle und Vorberichte | Aktueller main-Stand, Konzeptaudit und jüngster Releasebericht gelesen | Keine alten Branches als Produktivstand ausgegeben |
| Neun Startwege und Arbeitsaufträge | Synthetische Fälle in öffentlichem Desktop-/Mobilbrowser | Keine tatsächlichen externen Modellantworten oder Kontowerkzeuge getestet |
| Sprachen, Fehler, Kopieren und Hilfe | Eigenständige öffentliche Regressionen und Funktionsabnahme | WhatsApp-Link nur geprüft, keine Nachricht gesendet |
| Premium / Startseite | Acht Premium-Karten nach JavaScript-Ausführung tatsächlich geprüft; richtige ODPC-Ziele und Originalmotiv | Premium-Datei außerhalb des Uploads |
| Kontrollierter Weg | Vorhandene Dateisicherung, Baselinevergleich und Rückrollkontrolle | Zwei echte Rückrollen; erste Wiederherstellung bytegenau durch nächste Server-Sicherung verifiziert |
| Neue Fähigkeit / Korrektur | Temporäre Scrollsperre und vollständige Zustandsrückgabe erfolgreich live veröffentlicht | Zwei reale Live-Fälle, sechs isolierte Varianten und vollständige Nachprüfung; mobiler Dockkonflikt bleibt offen |
| AdminMonkey / Actions / PR #66 | Aktuelle Workflowquellen, Run-/Job-/Importbelege und PR-Status geprüft | Details privat, kein Parallelzyklus und keine Backend-Freigabe |
| Bildungsstand / Tests | Quellen, Datenbank-Snapshots und Kompetenzbelege verglichen; synthetische Softwaretests | Keine offizielle Microsoft-Zertifizierung behauptet |
| one.control | Nutzenpriorität, verworfene Wege und nächste Aufgaben dokumentiert | Keine Worker oder vertrauliche Datenübertragung |

## Grenzen

Keine Besucher-Konten, echten Postfach-/Mandantendaten, Mikrofon-/Hörtests auf physischen Geräten, Nachrichten an Dritte, Kosten, Rechteänderungen oder Backend-Freigaben. Browser-Viewports sind keine physischen Geräte. Interne Lernzyklen, Herkunftsprüfungen und Softwaretests sind keine offiziellen Microsoft-Zertifizierungen.

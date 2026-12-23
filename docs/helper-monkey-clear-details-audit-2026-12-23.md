# Helper Monkey: Angaben gezielt entfernen — Prüfung vom 23.12.2026

## Ergebnis und Veröffentlichungsstand

Ein reproduzierbarer Bedienungsfehler wurde im aktuellen Quellstand behoben und als Entwurf gesichert: Eine allein eingegebene Aufforderung „Angaben löschen“ wurde bisher als weitere Aufgabenangabe gespeichert. Alte Angaben blieben im kopierbaren Arbeitsauftrag. Das ist bei einer Bewerbung mit versehentlich eingegebenen persönlichen Angaben besonders irreführend.

Basis: main `1c7c7b497ab727e9a0a9752aa4a198bef3863374`. Geprüfter Funktionscommit: `ee9115655a1c2c0f1a33aa74bbb29e25faf5a436`; korrigierter Testaufbau: `6ed3a758836c0b30fd6b220d1090b928bb036d1f`, Branch `helpermonkey-clear-details-20261223`. Die neue Funktion ist **nicht produktiv veröffentlicht**. Öffentlicher Dialogstand: 0.14.12. Keine Stylesheets, Layoutdateien, Logos, Berechtigungen oder Zugangsdaten geändert. Kein Backend-Code freigegeben.

Gelesen: `docs/helper-monkey-concept-audit-2026-10-24.md` sowie die anschließenden Prüfberichte bis `docs/helper-monkey-single-service-recovery-2026-11-07.md`; daneben jüngere vorhandene Entwurfsstände zur Prüf- und Releaseabgrenzung.

## Zusammenhängende Verbesserung

Der genaue, in der gewählten Dialogsprache erläuterte Löschbefehl entfernt die Angaben der aktuellen Aufgabe. Aufgabe, KI-Auswahl und vom Nutzer gemeldete Einrichtungsstände bleiben erhalten. Die im isolierten Browser geprüfte Oberflächenkorrektur entfernt dazu sichtbare Gesprächsbeiträge, eingeklappten Verlauf, Zurück-Snapshots und die gespeicherten Angaben dieses Tabs. Ein vorher kopierter Text und externe KI-Chats werden ausdrücklich nicht als gelöscht ausgegeben. Ein neuer Auftrag kann danach ergänzt und kopiert werden.

Die acht Dialogsprachen verwenden jeweils einen exakten Befehl. Eingebettete oder zitierte Löschanweisungen in einem Beispieldokument bleiben Aufgabendaten. Ein bloßer Schaltflächenklick auf „Zurück“ darf die entfernten Angaben nicht wiederherstellen. Der Hinweis ergänzt den bestehenden Absatz, ohne neue Gestaltung oder Dialogstruktur.

Die vorhandene Live-Acceptance wurde auf dem Entwurfsbranch um unabhängige Prüfschritte erweitert: Fehler im öffentlichen UI verdecken weder die neun Startwege noch die isolierte Funktionsprüfung. Diese Tests enthalten keine produktiven Schreibaktionen und keine Lernzyklen.

## Nachgestellte Aufgaben

Alle Beispiele sind synthetisch; der Webdialog erzeugt einen Arbeitsauftrag. Antworten einer externen KI wurden nicht behauptet oder bewertet.

| Monkey | Beispiel | Erwartetes Ergebnis und Grenze |
|---|---|---|
| Bewerbung | IT-Stelle, fünf tatsächliche Supportjahre, höchstens 120 Wörter | Anschreiben aus belegten Angaben; kein Versand |
| Postfach | Beispielnachricht „Rückfrage“, Antwort bis Freitag | Antwortentwurf aus bereitgestellten Daten; kein echter Postfachzugriff |
| Büro | Projekt Alpha, zwei offene Fragen, Verantwortliche unbekannt | Besprechungsnotiz mit offenen Angaben |
| Webmaster | example.org, sachlicher Startseitentext, höchstens 100 Wörter | Inhaltsentwurf; keine Veröffentlichung oder Änderung an example.org |
| Marketing | Beispielcafé, Nachbarschaft, WhatsApp-Beitrag, keine Preise gegeben | Entwurf ohne erfundene Preise oder Posting |
| Interview | IT-Support, drei tatsächliche Erfahrungsjahre | Eine Frage je Runde im späteren KI-Konto |
| Berichtsheft | Zwei Stunden Netzwerktechnik, vier Stunden Support | Tätigkeitsbericht ohne erfundene Stunden; betriebliche Freigabe offen |
| Auto | Diesel Baujahr 2012, unruhiger Leerlauf, keine Fehlercodes | Werkstattvorbereitung; keine Diagnose oder Fahrzeugfreigabe |
| PraeLex / Rechtsunterlagen | Anonymisiertes Schreiben von Partei B an Partei A | Chronologie und offene Fragen; keine Rechtsberatung |

Die direkten Startlinks werden auf Desktop (1440×1000) und Mobil (390×844) separat geöffnet. Je Fall werden die übernommenen Angaben, richtige Aufgabe, Hilfekontext ohne Aufgabeninhalte, exakter Zwischenablagentext und Wiederaufnahme nach Neuladen geprüft. Kontoverbindungen sind ausschließlich Besucherrückmeldungen. Echte Werkzeugaktionen sind davon unabhängig und wurden hier nicht ausgeführt.

## Prüfbelege

- 76 JavaScript-Prüfungen bestanden, einschließlich Löschbefehl in acht Sprachen, unveränderter Aufgabenauswahl, erhaltenem Einrichtungsstand und eingebetteter Fremdanweisungen.
- Ergänzend alle 72 Kombinationen aus neun direkten Aufgabenstarts und acht Sprachen im Dialogkern mit synthetischer Kennung geprüft: Entfernen und Wiederherstellen des bereinigten Zustands bestanden.
- 9 Python-Regressionen des Sprachdialogs bestanden; keine physische Mikrofonaufnahme und kein akustischer Hörtest.
- Read-only Live-Acceptance: https://github.com/oliverdering/odpc-sitebot/actions/runs/51282061261 — 67 grüne und 3 rote öffentliche UI-Prüffälle, keine vollständige Abnahme.
- Endpunktprüfung: 38 Prüfungen bestanden, keine Fehler/Warnungen; Startseiten, FAQ und ZIP-Inhalte erreichbar.
- Neun unabhängige Szenarien auf beiden Viewports: 18 Einzelprüfungen und 2 Gesamtprüfungen bestanden (`task-scenarios.json`).
- Vollständige öffentliche Desktop-/Mobilprüfung: 67 Prüffälle bestanden, 3 fehlgeschlagen (`report.json`). Die Fehler betreffen zwei bestehende UI-Probleme: den Scrollversatz beim Öffnen des Dialogs auf beiden Viewports und den vom Sprachdock verdeckten mobilen Connector-Knopf. Die Oberfläche bleibt insgesamt nicht vollständig abgenommen.
- Premium: auf Haupt- und Startseite nach JavaScript-Ausführung je acht sichtbare Karten, AdminMonkey an erster Stelle, korrekte ODPC-Produktziele und Originalmotiv. Der grüne Rückweg und Lernlinks sind vorhanden. Kein fremder Produktbereich geändert.
- Der erste isolierte Browserlauf scheiterte vor dem ersten erfolgreichen Fall an einer fehlenden UTF-8-Kennzeichnung im Test-HTML. Dadurch wurden die Umlaute im eingebundenen Katalog falsch dekodiert und der korrekt eingegebene Löschbefehl nicht erkannt. Das Fixture wurde um UTF-8 im Dokument und im Content-Type ergänzt; die drei Produktdateien blieben unverändert. Gezielter Nachlauf: https://github.com/oliverdering/odpc-sitebot/actions/runs/51284224849 — erfolgreich: 76 JavaScript-Prüfungen und alle 16 isolierten Browserfälle bestanden. Beide Viewports × acht Sprachen prüfen alten Zwischenablageinhalt als ausdrücklich erhalten, bereinigten Verlauf, leere Zurück-Historie, Neuladen, erneut kopierten Auftrag ohne alte Kennung und anschließende neue Angaben. Kein Produktcode wurde für diese Fixture-Korrektur geändert.
- Neue Testkonfiguration überspringt die erneut unveränderte vollständige Live-Suite ausschließlich bei Pushes auf einem Nicht-main-Branch, deren gesamter Commit nur das isolierte Fixture und gegebenenfalls diese Prüfworkflow-Datei ändert. Änderungen am Produkt führen weiterhin zur vollständigen Prüfung. Der rote erste Live-Befund bleibt als eigener Beleg bestehen.

Die JSON-Belege sind unter `docs/evidence/helpermonkey-2026-12-23/` versioniert. Die Screenshots von Desktop-/Mobil-Startseite und Premium-Sektion wurden aus dem echten öffentlichen CI-Browserlauf zusätzlich gesichtet. Fixture- und Live-Belege bleiben getrennt; der grüne gezielte Nachlauf überschreibt den roten Live-Befund nicht.

## Konkreter Veröffentlichungsblocker

Der bestehende Release-Workflow `helpermonkey-voice-deploy.yml` ruft `scripts/restructure/deploy.py` mit dem gesamten Satz aus Dialogdateien, Stylesheet, Seite, Premium-Plugin, Metadaten und Downloads auf. Sicherung und Rollback sind vorhanden, aber keine produktiv verdrahtete Beschränkung auf die drei geänderten Funktionsdateien und keine Sperre anhand einer bestätigten Live-PHP-Basis.

Die öffentlichen Assets `guide-core.js`, `dialog-copy.js` und `experience.css` entsprechen bytegenau main vor dieser Änderung. Auch das unveränderte Inline-Skript des Dialogs ist in normaler Start- und Hauptseite vorhanden. Der Premium-Stand weicht dagegen ab: Haupt-/Startseite liefern serverseitig sieben Premium-Karten und ergänzen AdminMonkey per vorhandenem globalem JavaScript; main enthält bereits acht serverseitige Karten und einen anderen AdminMonkey-Begleittext. Der breite Uploader würde somit zusätzlich diese Auslieferungslogik ersetzen. Deshalb kein pauschaler Upload und kein Erfolg als Live-Release gemeldet.

Ein lokaler Git-Fetch scheiterte außerdem an der Zertifikatskette. Der bestätigte aktuelle Stand wurde stattdessen über GitHub-API/Repositoryarchiv eingelesen und der Entwurf über den GitHub-Connector versioniert. Die Zertifikatsprüfung wurde nicht abgeschaltet. Das ist kein fehlendes fachliches Einverständnis, sondern eine technische Abgrenzung des bestehenden Veröffentlichungswegs.

## Innovationsmodul und interne one.control-Aufgaben

Priorisiert: nachträgliche Kontrolle über versehentlich eingegebene Angaben mit erhaltener Aufgabe. Nutzen: weniger Fehlkopien und weniger Neuaufbau des Dialogs. Bewährungskriterium: Die alte synthetische Kennung fehlt nach Löschen, Neuladen und Zurück im lokalen Auftrag; eine neue Kennung lässt sich anschließend aufnehmen.

Verworfene Ansätze:

- Vollständiger Dialogreset als einzige Lösung: verliert auch Aufgabe und KI-Auswahl.
- Automatische Löschung externer KI-Chats oder der schon beschriebenen Zwischenablage: hier weder technisch nachgewiesen noch autorisiert.
- Freie Interpretation von „vergiss alles“ innerhalb beliebiger Dokumente: zu mehrdeutig; ein Dokument darf den Einrichtungsdialog nicht steuern.
- Zusätzliche Cloud- oder Modellaufrufe: für diesen Kundennutzen nicht erforderlich.

Nächste konkrete Aufgaben für die interne Koordination, ohne Workerstart oder Übertragung vertraulicher Daten:

1. Bestehenden Uploader mit einem getesteten Modus für ausschließlich Dialog-Core, Textkatalog und Dialog-PHP verdrahten; tatsächliche Ziel-PHP sichern und Basisänderungen vor dem ersten Schreiben ablehnen. Bestehendes Rollback beibehalten, andere Dateien nicht anfassen.
2. Danach Versionsnummer und Prüferwartung gemeinsam anheben, isolierten Funktionsnachweis wiederholen und erst nach normaler Live-Prüfung auf Desktop/Mobil die Funktion als veröffentlicht melden.
3. Bestehende UI-Befunde getrennt bearbeiten; Layout-/Stylesheetänderungen bleiben außerhalb dieses Auftrags. AdminMonkey-Kompetenznachweise weiterhin anhand unabhängig bewerteter synthetischer Antworten aufbauen; keine Quellenanzahl als Kompetenzquote nutzen. Detaillierte Lern- und Datenbankbelege privat melden.

## Abschluss je Teilauftrag

| Teilauftrag | Tatsächliches Ergebnis | Konkrete Grenze / nächste Aufgabe |
|---|---|---|
| Aktueller Quellstand und Vorberichte | Bestätigtes main-Archiv, Konzeptbericht und passende Folge-/Entwurfsberichte gelesen | Lokaler Git-Zertifikatsfehler; API/Connector als regulärer Ersatz verwendet |
| Neun Startwege, Angaben, Ergebnisse, Kopieren und Hilfe | Alle 18 Einzelabläufe und 2 Gesamtprüfungen bestanden; Promptgrenzen fachlich gelesen | Externe KI-Antworten und reale Kontowerkzeuge nicht ausgeführt |
| Sprachen, Fehlerfälle, Anbieterwechsel und Verbindungen | Öffentliche Regressionen bestanden; Acht-Sprachen-Katalog und simulierte Rückmeldungen geprüft | Browser meldet Kontorückmeldungen, keinen echten Zugriffsnachweis |
| Desktop/Mobil und Premium | 67 grüne UI-Prüffälle; acht sichtbare Premium-Karten einschließlich AdminMonkey | 3 rote Fälle zu 2 bestehenden UI-Problemen; ohne Layout-/CSS-Änderung nicht beseitigt |
| Neue Fähigkeit | Gezieltes Entfernen von Aufgabenangaben als getesteter Entwurf; 76 JS-, 9 Python-, 72 Kernkombinationen und 16 Browserfälle erfolgreich | Noch nicht live; eingeschränkten Veröffentlichungsweg mit bestätigter Dateibasis fertigstellen |
| Kontrollierte Veröffentlichung | Breiten Uploader, Sicherung/Rollback und Source-/Live-Konflikt geprüft | Kein Upload; Entwurf im Branch statt Überschreiben des Premium-Stands |
| AdminMonkey Actions und PR #66 | Aktuelle Workflowquellen, letzte Runs, Jobs, Importprotokoll und PR-Zustand geprüft | Keine Parallelzyklen oder Backend-Freigabe; Details privat |
| Bildungsstand und Microsoft Learn | Herkunft, Kompetenz-Snapshots und reale Datenbankzähler verglichen; 15 Academy-Softwaretests erfolgreich | Sammlung ist kein Kompetenznachweis; unabhängig bewertete Agentenantworten fehlen; Details privat |
| Innovationsmodul / one.control | Kundennutzen priorisiert, verworfene Ansätze und konkrete Folgeaufgaben dokumentiert | Keine Worker, Modellkosten oder Übertragung vertraulicher Daten |

## Grenzen

Keine Anmeldungen in Besucherkonten, keine privaten Mandanten-/Postfachdaten, keine tatsächlichen Kontolesetests und keine ausgehende WhatsApp-Nachricht. Kopieren wurde im Browser geprüft, nicht das spätere Einfügen/Arbeiten in einer externen KI. Desktop/Mobil bezeichnen Browser-Viewports, keine physischen Geräte. AdminMonkey-Lernzyklen und offizielle Microsoft-Zertifizierungen bleiben ausdrücklich getrennt. Es wurden keine parallelen Lernzyklen, anderen Projekte oder neuen Automationen gestartet.

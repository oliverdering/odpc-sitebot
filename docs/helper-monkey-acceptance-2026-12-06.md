# Helper Monkey – aktuelle öffentliche Abnahme

## Belegter Fehler

Die bisherige Guided-Experience-Prüfung erwartet genau sieben Premium-Karten.
Die veröffentlichte Einbindung ergänzt AdminMonkey als achte Karte. Diese
Prüferwartung kann das aktuelle Portfolio nicht korrekt abnehmen. Der bestehende
separate Live-Acceptance-Workflow führte außerdem noch den älteren V4-Browsertest
statt der vollständigen neun Guided-Experience-Szenarien aus.

## Korrektur

Der bestehende Live-Acceptance-Workflow verwendet die aktuellen Produkt-/FAQ-
Prüfungen sowie die vollständige Guided-Experience-Browserprüfung. Die
Prüferwartung umfasst acht Premium-Karten und prüft AdminMonkey ausdrücklich
auf eindeutige Einbindung, den Zielpfad und den nachweisabhängigen Prüfstatus.
Browserberichte und Prüfbilder werden im vorhandenen Actions-System gesichert.
Der Workflow hat ausschließlich Leserechte und benötigt keine Deploy-Secrets.

Die Änderung betrifft die Abnahme, keine Website-Dateien oder Lernzyklen.
Layout, Stylesheets und Originalgrafiken werden durch diesen Testlauf nicht
verändert. Der erste Lauf erfolgt auf dem Prüfbranch, ohne Produktveröffentlichung.

## Lokale Prüfung

74 Dialog-/Sprach-JavaScriptprüfungen und 15 Academy-Regressionen bestanden.
Das Browser-Prüfskript ist syntaktisch gültig. YAML, Jobs und Leserechte des
bestehenden Workflows sind geprüft. Dies sind Softwareprüfungen und keine
unabhängig bewerteten Agentenantworten oder offiziellen Zertifizierungen.

## Ergebnis

Öffentliche Desktop-/Mobilprüfung und Ergebnisse werden nach Abschluss des
Actions-Laufs ergänzt. Der detaillierte Lern- und Run-Bericht bleibt privat.

## Grenzen und nächste Priorität

Private Konten, physische Mikrofone und Hörqualität gehören nicht zu dieser
Webabnahme. Die ausstehende unabhängige fachliche Bewertung von Agentenantworten
und die Kontrolle tatsächlich ausgeführter täglicher Master-Läufe bleiben
getrennte Aufgaben.

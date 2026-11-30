# ODPC Grinch-Modus 2.1.0

Der manuelle Workflow `.github/workflows/odpc-grinch-home-deploy.yml` arbeitet auf `main`. Sein einziges SFTP-Installationsziel ist `/clickandbuilds/Dering/wp-content/mu-plugins/odpc-grinch-home.php`. Die Motivleiste verwendet fünf bereitgestellte Bilder der ODPC-Mediathek. Der erste aktive Besuch zeigt den Grinch mit der roten Mütze. Nach einer Motivwahl speichert der Browser die Auswahl. Erst das Aktivieren lädt die Bilder.

## Umschaltung je Browser

Beim ersten Besuch erscheint die saisonale Ansicht. Die gespeicherte Auswahl aus Version 0.1.0 gilt weiter. „Grinch AUS“ blendet die saisonale Oberfläche aus. Der vorhandene Designschalter steuert weiterhin die ODPC-Grundpalette. Besucher können die Auswahl mit Tab und der Eingabe- oder Leertaste ändern.

## Produktivversion wiederherstellen

1. In GitHub Actions den Workflow **ODPC Grinch takeover (manual)** öffnen.
2. **Run workflow** wählen, Branch **main** und Modus **rollback** für die ursprüngliche Version 0.1.0 oder **previous** für die vorherige websiteweite Version 2.0.0 aus Commit `cdf1a18` auswählen. Einmal starten.
3. Der Workflow prüft die SHA-256-Summe der bekannten Version 0.1.0 aus Commit `7bd368636d15414dfc6669e7e72b63499455cd4b` und den aktuellen Inhalt des SFTP-Ziels. Bei einem unbekannten Serverstand bricht er vor dem Schreiben ab.
4. Vor dem Austausch sichert er die tatsächlich installierten Bytes als `grinch-backups/previous.php`. Die Kopie steht im Lauf als Artefakt **odpc-grinch-home-previous** für 15 Tage zur Verfügung. Der dauerhafte Git-Wiederherstellungspunkt ist Branch `backup/grinch-home-7bd3686`.
5. Nach dem atomaren Austausch kontrolliert der Workflow die Startseite und fünf weitere öffentliche URLs mit Cache-Busting. Bei Fehlern stellt er die unmittelbar vorher installierten Bytes wieder her und prüft diese erneut.
6. Die normalen öffentlichen URLs in einem frischen Browser öffnen. Bei **previous** muss das ältere Vektormotiv auf allen Seiten erscheinen. Bei **rollback** muss auf der Startseite der alte Schalter erscheinen, auf Mediathek, News, Kontakt, Fernwartung und Beitrag muss er fehlen. Bei veralteten Seitenkopien den bestehenden Workflow **ODPC / Guarded public page cache invalidation** auf `main` einmal ausführen und die normalen URLs erneut prüfen.

Der Hash der ursprünglichen PHP-Datei ist `09ab20fe19d798cb38204d220f294f3812cb72d6fb66aa931dda81180e4661bf`. Ein erneuter Lauf mit bereits aktivem Zielstand führt die öffentlichen Prüfungen ohne erneuten Upload durch.

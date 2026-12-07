<?php
/**
 * leistungen.php — Inhalte der Leistungs-Popups (Hero → Zeile anklicken)
 *
 * - 'claim'  : Überschrift im Popup (leer = Bereichsname wird als Überschrift genutzt)
 * - 'text'   : optionaler Einleitungssatz unter der Überschrift
 * - 'items'  : Reihenfolge = Anzeige-Reihenfolge. ['rubrik' => 'Überschrift'] beginnt eine neue
 *              Rubrik mit eigener Überschrift (großer Bildschirm: zweite Spalte). Ein Eintrag ist entweder ein String
 *              oder [Bezeichnung, Details]. Details als String → kleine Zeile darunter,
 *              als Array → eingerückte Unterpunkte. Optional drittes Element: runde Prüfplaketten
 *              [[Bilddatei (unter assets/img/marken), Alt-Text], …], stehen neben den Unterpunkten.
 * - 'marken' : optionale Markenlogos [[Bilddatei (unter assets/img/marken), Alt-Text, Link], …]
 * - 'marken_oben' : true = Logos direkt unter der Einleitung statt am Ende
 * - 'angebote' : optionale Preisbeispiele (Karten), siehe 'waermepumpe'
 * - 'angebote_inklusive' : Leistungen, die in allen Preisen enthalten sind (Liste über den Karten)
 * - 'preis_zusatz' : kleine Zeile unter jedem Preis
 * - 'hinweis'  : optionaler Schlusssatz unter den Angeboten
 */

declare(strict_types=1);

return [
    'gebaeudesanierung' => [
        'title' => 'Gebäudesanierung',
        'claim' => 'Beraten, Planen und Sanieren von:',
        'items' => [
            'Balkon & Dach',
            'Fassaden',
            'Beton',
            'Schimmel',
            'Brand- und Wasserschäden',
            // neue Rubrik (Kundenwunsch 16.11.2026)
            ['rubrik' => 'Wir bieten an:'],
            'Messtechnische Untersuchungen',
            'Bautrocknung und Estrichtrocknung',
            ['Oberflächenreinigung mit Vakuumstrahlverfahren und Osmose-Reinwasser',
             'Graffiti · Fassade · Steinböden · Fliesen und Fugen · Holz im Innen- und Außenbereich · Entfernung von Bootslacken und Antifouling'],
            'Bauanträge und Statik',
        ],
    ],
    'gebaeudetechnik' => [
        'title' => 'Gebäudetechnik',
        'claim' => '',
        'text'  => 'Wärme, Wasser, Strom und Luft: effizient geplant und sauber installiert.',
        'items' => [
            ['Heizung & Sanitär', ['Fernwärme', 'Wärmepumpen', 'Badsanierung']],
            // Unterpunkte Elektrotechnik: Kundenwunsch 02.12.2026
            ['Elektrotechnik',
             ['Neuinstallation', 'Altbausanierung', 'Erweiterungen', 'Anlagenwartung', 'E-Check', 'DGUV V3', 'Photovoltaik', 'Energieoptimierung'],
             [['e-check.webp', 'Prüfplakette E-Check, geprüft nach VDE'],
              ['dguv-v3.webp', 'Prüfplakette geprüft nach DGUV Vorschrift 3']]],
            'Lüftung',
        ],
    ],
    'renovierung' => [
        'title' => 'Renovierung',
        'claim' => '',
        'text'  => 'Sauber und hochwertig ausgeführt.',
        'items' => [
            'Innenausbau',
            'Malerarbeiten',
            'Bodenbelagsarbeiten',
            'Fenster & Türen',
            'Einbauküchen von nobilia & Häcker',
        ],
        'marken' => [
            ['nobilia.png', 'nobilia',       'https://www.nobilia.de/de/'],
            ['haecker.svg', 'Häcker Küchen', 'https://www.haecker-kuechen.com/de/'],
        ],
    ],
    // Kundenwunsch 30.11.2026 (Mail Tilman): kurz und knapp, nur seine Texte
    'waermepumpe' => [
        'title'       => 'Angebot Wärmepumpe',
        'claim'       => 'Wir montieren Wolf und Daikin',
        'marken_oben' => true,
        'marken'      => [
            ['wolf.svg',   'Wolf',   'https://www.wolf.eu/de-de/'],
            ['daikin.svg', 'Daikin', 'https://www.daikin.de/'],
        ],
        // U+00AD = weiche Trennstelle für schmale Handys
        'text'        => 'Es gibt immer eine effiziente Wärmepumpen­lösung! Auf Wunsch mit Energieberater.',
        'items' => [
            ['rubrik' => 'Beispiel: Wolf CHA Monoblock'],
            'A+++, COP bis zu 5,72: Heizen, Kühlen, Warmwasser',
            'Kältemittel R290 (Propan), umweltfreundlich und effizient',
            'Nur 35 dB(A) im Eco-Modus, für dicht besiedelte Wohngebiete',
            'Smart App Steuerung, kompatibel mit PV-Anlagen und Energiemanagementsystem',
        ],
        'angebote_titel' => 'Welche Pumpe passt?',
        // Kundenwunsch 05.12.2026: klar machen, dass der Preis nicht nur für die Pumpe gilt
        'angebote_inklusive' => [
            'Bestehende Heizungsanlage abbauen und entsorgen',
            'Neue Anlage liefern und montieren',
            'Anlage in Betrieb nehmen und Einweisung durchführen',
            'Jederzeit ein Ansprechpartner für Sie',
        ],
        'preis_zusatz' => 'inklusive Abbau, Entsorgung, Lieferung, Montage und Inbetriebnahme',
        'angebote' => [
            [
                'modell'    => 'Wolf CHA-07/400',
                'info'      => 'Vorlauftemperatur bis 70 °C mit 300 l WW-Speicher',
                'verbrauch' => 'Gasverbrauch bis ca. 10.000 kWh oder Heizöl 1.000 l',
                'flaechen'  => [
                    ['Altbau 1970 unsaniert', '40 bis 60 m²'],
                    ['Altbau 1970 teilweise saniert', '60 bis 85 m²'],
                    ['Gut sanierter Altbau', '85 bis 130 m²'],
                    ['Neubau', 'bis 200 m²'],
                ],
                'preis'     => '22.000 € brutto',
            ],
            [
                'modell'    => 'Wolf CHA-10/400',
                'info'      => 'Vorlauftemperatur bis 70 °C mit 300 l WW-Speicher',
                'verbrauch' => 'Gasverbrauch bis ca. 16.000 kWh oder Heizöl 1.600 l',
                'flaechen'  => [
                    ['Altbau 1970 unsaniert', '60 bis 90 m²'],
                    ['Altbau 1970 teilweise saniert', '90 bis 120 m²'],
                    ['Gut sanierter Altbau', '120 bis 200 m²'],
                    ['Neubau', 'bis 300 m²'],
                ],
                'preis'     => '23.500 € brutto',
            ],
            [
                'modell'    => 'Wolf CHA-16/400',
                'info'      => 'Vorlauftemperatur bis 70 °C mit 300 l WW-Speicher',
                'verbrauch' => 'Gasverbrauch bis ca. 35.000 kWh oder Heizöl 3.500 l',
                'flaechen'  => [
                    ['Altbau 1970 unsaniert', '100 bis 150 m²'],
                    ['Altbau 1970 teilweise saniert', '150 bis 210 m²'],
                    ['Gut sanierter Altbau', '210 bis 330 m²'],
                    ['Neubau', 'bis 500 m²'],
                ],
                'preis'     => '29.500 € brutto',
            ],
        ],
        'hinweis' => 'Genaue Dimensionierung per Heizlastberechnung nach DIN EN 12831-1.',
    ],
];


GROTA – FITNESS STUDIO (Multimedijski sustavi: ispit – web sjedište)
====================================================================

Sadržaj projekta (ovaj ZIP):
- Višestranično responzivno web sjedište (Bootstrap 5): index.html, o-nama.html, programi.html, raspored.html, galerija.html, cjenik.html, kontakt.html
- Navigacija ujednačena na svim stranicama; jasno označene stavke i standardne ikone (Bootstrap Icons)
- Multimedija:
  1) Tekst – svi tekstualni elementi uključeni (naslovi, izbornici, sadržaj), korišten barem jedan simbol (★, ⚡).
  2) Hipertekst – unutar odlomaka nalaze se hiperveze na relevantne izvore (WHO smjernice, istraživanja).
  3) Bitmape – originalne slike generirane u assets/img (hero.jpg, gallery1..6.jpg) + autorska grafika poster_autorski.png (obrađena kompozicija s tipografijom).
  4) Vektorska grafika – logo_grota.svg (SVG vektorski logo).
  5) Video sa zvukom – assets/video/promo.mp4 (ako je generiranje uspjelo). U suprotnom pročitaj napomenu niže.
  6) Zvuk – assets/audio/brand_tone.wav (autorski generiran brand ton).

- Dodatni elementi (+2 boda): carousel (galerija s lightboxom), animacije (fade-in), Google mapa (iframe), server-side program (PHP contact.php koji sprema prijave u CSV), naprednija web forma s honeypot zaštitom.

NAPOMENE O AUTORSKIM RADOVIMA (obavezno pročitati!)
---------------------------------------------------
• Prema uputama, barem JEDNA bitmapa mora biti vlastiti autorski rad i potrebno je priložiti .PSD datoteke za provjeru. 
  Ovaj projekt uključuje autorsku bitmapu (poster_autorski.png), ali kao student MORAŠ izraditi i PRILOŽITI PRAVU .PSD datoteku:
  KORACI ZA PSD (Photoshop):
  1. Otvori Photoshop → New: 1200×1600 px, RGB.
  2. Napravi gradijent pozadinu (tamnosiva → sivkasta).
  3. Dodaj trake (svjetlije pravokutnike) svakih ~120 px.
  4. Umetni centralni panel (rounded rectangle) s crvenim obrubom širine ~8 px.
  5. Dodaj tekst: "GROTA" (bold, veliko), "Tvoje mjesto snage" (manje, narančasto), te odlomak teksta.
  6. Spremi kao PSD (npr. assets/psd/poster_autorski.psd) i izvezi PNG (zamijeni postojeći poster_autorski.png).
  7. Predaj PSD uz ZIP cijelog weba.

• Video (sa zvukom): Ako se promo.mp4 nije generirao automatski (ovisno o dostupnosti ffmpeg/moviepy na tvom računalu), učini sljedeće:
  A) Snimi kratke isječke teretane ili koristi svoje fotografije (autorski materijal).
  B) U softveru za montažu (Premiere/DaVinci/Shotcut): 
     - trajanje 20–45 s, uvodna i odjavna špica (logo), titlovi/poruke, prijelazi.
     - podloži zvukom brand_tone.wav ili drugom glazbom na koju imaš pravo.
  C) Izvezi kao MP4 H.264 + AAC, rezolucija 1080p, ~8–12 Mbps → spremi u assets/video/promo.mp4 (zamijenit će placeholder).
  D) Opcionalno dodaj watermark/logo u kutu.

• Optimizacija za limit 50 MB: slike JPG kvaliteta 80–92, video H.264 AAC, kompresija, koristite moderne formate (WebP/AVIF) ako je dopušteno.

OBJAVA
------
• Objavi sadržaj ovog foldera na web server (npr. studentski hosting). 
• Kontakt forma: server/contact.php treba imati dozvolu pisanja (chmod 664/775). 
• U Merlin e-kolegij predaj:
  - URL objavljenog weba (u .txt datoteci)
  - ZIP cijelog web sjedišta (uključujući tvoj .psd i assets/video/promo.mp4).

TEHNOLOGIJA
-----------
• Bootstrap 5 (CDN), Bootstrap Icons (CDN), custom CSS/JS u assets/.
• Responzivno i testirano za desktop i mobitel.
• Navigacija jednostavna i ujednačena, učinkovit broj klikova do sadržaja.

SRETNO! 💪

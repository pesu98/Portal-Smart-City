# Indikator Level 2 — MBIP 2025

## Sumber dan penyimpanan

Fail dibaca daripada `C:/Users/User/Downloads/Level2_Indikator_11-35_Bandar_Pintar_MBIP_2025.xlsx` kerana salinan `data/source/` belum tersedia. Workbook asal tidak diubah. Tiada pakej dipasang; pembaca menggunakan openpyxl yang sudah tersedia dalam runtime.

`rating_levels.number` melalui `indicators.rating_level_id` kini mewakili **tahap mula**. Tiada salinan Indikator 1–10 dibuat untuk Level 2:

- Level 1: tahap mula <= 1, nombor 1–10.
- Level 2: tahap mula <= 2, nombor 1–35.
- Tahun penilaian tetap ditapis mengikut konfigurasi assessment.
- Rekod statik Level 1 kekal dalam `config/workbook_indicators.php` dan `config/workbook_initiatives.php`.
- Rekod statik baharu dijana dalam `config/workbook_level2.php`; nilai pengukuran tidak disimpan dalam konfigurasi indikator.
- Numerator, denominator, unit, hasil, toleransi, semakan dan penerbitan kekal dalam SQLite `workbook_staging`.

Migration tambahan hanya menambah medan nullable `calculated_value`, `reported_value`, `result_unit_ms`, `result_multiplier`, `result_tolerance`, `is_percentage`. Medan dan nilai peratus Level 1 tidak diubah. Nilai cache Excel digunakan; peratus pecahan ditukar kepada skala peratus untuk paparan mengikut konvensyen lama. Hasil bukan peratus tidak didarab 100. Hasil utama dibundarkan kepada dua tempat perpuluhan; nilai dilapor disimpan berasingan.

## Import semula

```powershell
& 'C:/Users/User/.cache/codex-runtimes/codex-primary-runtime/dependencies/python/python.exe' scripts/import-level2.py 'C:/Users/User/Downloads/Level2_Indikator_11-35_Bandar_Pintar_MBIP_2025.xlsx'
C:/xampp/php/php.exe artisan migrate --database=workbook_staging --path=database/migrations/workbook_staging --force
C:/xampp/php/php.exe artisan workbook:import-level2 storage/app/private/level2/payload.json --dry-run
C:/xampp/php/php.exe artisan workbook:import-level2 storage/app/private/level2/payload.json
```

Import biasa menghasilkan rekod belum diterbitkan. Untuk penerbitan yang telah diluluskan:

```powershell
C:/xampp/php/php.exe artisan workbook:import-level2 storage/app/private/level2/payload.json --publish
```

Fail yang sama diproses semula sebagai `unchanged: true`, tanpa rekod berganda. Revisi berbeza kepada data Level 2 yang telah diterbitkan ditolak sehingga semakan revisi dibuat. Pengimport Level 1 dan perintah penerbitannya dikekalkan. Tiada perubahan pada rekod atau flag penerbitan Level 1, termasuk sistem lama yang digunakan oleh hubungan Level 2.

Log import disimpan dalam `import_runs` dengan hash dan snapshot sebelum/selepas. Snapshot tambahan sebelum kerja ini berada di `storage/app/private/level2/before.sqlite` dan `before.json`. Jangan pulihkan keseluruhan snapshot jika ada perubahan database baharu selepas import; gunakan semakan rollback berskop untuk melindungi perubahan tersebut.

## Hubungan dan deduplikasi

Semua 81 entri inisiatif dikekalkan sebagai hubungan `indicator_initiative`, termasuk domain, peranan asal (`Penyebut` juga dikekalkan), teks sumber dan `Unik?`.

Rujukan **Sama dengan** dipadankan sebagai kumpulan identiti, termasuk rujukan ke hadapan, kitaran dua hala dan alias Level 1. Semua rujukan kepada identiti Level 1 mesti sepadan dengan satu sistem yang sama; konflik menghentikan import. `Sebahagian` tidak dianggap sebagai identiti sama dan tidak digabungkan. Hasilnya 63 sistem baharu, bukan 77 sistem tambahan: **46 + 63 = 109 sistem unik**, dengan **51 + 81 = 132 hubungan**.

`Data Sokongan` disimpan sebagai 27 blok asal dalam jadual sedia ada, belum diterbitkan. Seksyen awam yang telah dibuang tidak ditambah semula. `Semakan Data`, `Ringkasan` dan `Ikut Domain` tidak diimport. Ringkasan hanya digunakan untuk rekonsiliasi. Catatan indikator kekal dalaman; teks Melayu tidak diterjemah.

## Paparan

- `/ratings?level=2`: komponen panel Ratings yang sama, 35 slot indikator; 34 ukuran tersedia.
- `/smart-{domain}?level=1|2`: pilihan tahap, carian dan kategori ISO sedia ada; Level 1 ialah pilihan default.
- `/indicators/11` hingga `/indicators/35`: template detail sedia ada dengan unit hasil asal. Ring dan bar tidak menunjukkan peratus palsu bagi ukuran jam, hari, nisbah atau kadar.
- Halaman Initiatives turut mengambil sistem baharu melalui sumber yang sama dan hubungan kanonik.

Indikator 9 masih ditahan mengikut arahan terdahulu. Slotnya di Level 2 hanya mendedahkan metadata, tanpa angka atau pautan detail. Level 1 kekal 10 rekod tersimpan dan 9 kad ukuran diterbitkan, sama seperti sebelum perubahan ini. Tidak semua status Level 2 ditandakan Achieved: pengesahan terdahulu hanya meliputi Indikator 1–10.

## Semakan

| Domain utama | Level 2 gabungan |
| --- | ---: |
| Smart Governance | 7 |
| Smart Infrastructure | 7 |
| Smart Living | 6 |
| Smart Mobility | 6 |
| Smart Environment | 5 |
| Smart People | 3 |
| Smart Economy | 1 |

- Workbook: 25 indikator, 81 hubungan, 77 entri bertanda unik; semua formula mempunyai cache.
- Semua 25 nilai dan 81 pemetaan dibandingkan semula dengan payload yang diekstrak.
- Contoh: Ind11 9.15%; Ind15 6.39%; Ind22 52.94%; Ind26 100.00%; Ind12 46.15 peranti per 1,000 pelajar; Ind18 366.29 jam; Ind35 119.19 hari.
- Ind19 kekal numerator 0, denominator 0, hasil 0.00 jam. Ind31 kekal numerator 1 dan liputan 100%.
- Ind11/16/20/23/25 kekal tanpa nilai dilapor; ukuran dikira masih tersedia.
- Ind32 kekal 8.85 dikira / 8 dilapor; Ind35 kekal 119.19 dikira / 494.54 dilapor. Status mismatch dikekalkan.
- Semua baris database yang wujud sebelum import dibandingkan medan demi medan dengan baseline: tidak berubah. Hash dua fail master Level 1 juga tidak berubah.
- `git diff --stat -- config/workbook_indicators.php config/workbook_initiatives.php` menghasilkan output kosong. Hash baseline turut menyemak fail yang belum tracked oleh Git.
- 37 ujian khusus Workbook/Ratings lulus (717 assertions).
- PHP syntax checks, Python AST parse dan Pint untuk fail PHP baharu lulus. Tiada skrip type-check dikonfigurasi dalam projek ini.
- UI diuji pada 1440, 768, 390 dan 320px, light/dark, reduced motion; kad dan unit tidak melimpah. Semua 25 route detail baharu HTTP 200; Ind9 masih 404. Ratings, domain, Initiatives, News, Gallery dan login HTTP 200.
- Suite keseluruhan: 179 lulus, empat kegagalan `PortalMigrationTest` (2481 assertions). Kegagalan melibatkan Dashboard yang sengaja disembunyikan, redirect Intelligent Traffic Light, legacy Dashboard dan jangkaan jumlah kad dummy. Modul tersebut tidak diubah untuk memuaskan ujian lama.

## Fail kerja

Baharu: `scripts/import-level2.py`, `app/Services/Workbook/LevelTwoImporter.php`, `app/Console/Commands/ImportLevelTwoIndicators.php`, `config/workbook_level2.php`, migration `2026_11_17_000000_add_general_measurements_to_indicators.php`, `tests/Feature/WorkbookLevelTwoTest.php`, dokumen ini.

Dikemas kini: `IndicatorList`, `IndicatorDetail`, `MasterCatalog`, `InitiativeList`, model Workbook `Indicator`, `RatingController`, `PortalController`, partial `workbook/rating-panel.blade.php`, partial `workbook/indicator-list.blade.php`, view `pages/indicators/workbook.blade.php`, `public/css/workbook-indicator.css`.

Tiada route baharu, tiada perubahan authentication, News/Gallery admin atau jadual database portal utama.

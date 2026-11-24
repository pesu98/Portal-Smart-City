# Import katalog inisiatif SCIP 2030

Simpan workbook terkini di `data/source/Inisiatif_SCIP2030_MBIP_Portal.xlsx`, kemudian jalankan:

```powershell
python scripts/import-initiatives.py
```

Import membaca nilai tersimpan (bukan formula), mengesahkan rekod dan komponen, lalu menjana semula `config/scip_initiatives.json`. Ia boleh dijalankan berulang kali. `INITIATIVES_CATALOG_SOURCE=scip` menggunakan katalog ini; tetapkan kepada `dummy` untuk kembali kepada katalog contoh lama, atau `workbook` untuk katalog workbook terdahulu. Katalog indikator workbook yang berasingan tidak digunakan oleh halaman ini.

Halaman butiran hanya tersedia untuk rekod `butiran_penuh`. Keterangan dalam `gambar_bukti` ialah kapsyen; fail imej perlu dimuat naik berasingan ke `public/images/inisiatif/` dengan nama `{ID}-{n}.jpg`. Pautan dan seksyen imej hanya dipaparkan apabila nilainya tersedia.

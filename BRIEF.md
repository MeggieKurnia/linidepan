# Brief Website Company Profile — Software House

Dokumen ini menjadi acuan utama selama perancangan dan pengembangan.

## 8 Poin Acuan

1. **Tampilan rapi dan responsif**  
   Layout harus bersih, konsisten, nyaman dibaca, dan berfungsi sempurna di mobile, tablet, serta desktop.

2. **Desain yang matang, bukan terasa AI**  
   Cari referensi dari website desain nyata. Gunakan palet warna yang smooth, hangat, dan enak dilihat. Hindari gaya generik, gradient berlebihan, dan komposisi templat yang monoton.

3. **Wajib penuh animasi dan unik**  
   Seluruh halaman harus terasa hidup: animasi masuk, scroll reveal, transisi hover, marquee, parallax, micro-interaction, dan detail gerak yang khas. Animasi harus menarik, halus, dan tetap menghormati `prefers-reduced-motion`.

4. **Tanpa testimoni, harga, dan BOD/BOC**  
   Jangan menampilkan section testimonial, paket harga, dewan komisaris, atau jajaran direksi.

5. **Bukan SPA, wajib banyak halaman dan konten**  
   Website multi-page dengan navigasi antar halaman normal. Setiap halaman harus memiliki konten yang substantif, bukan sekadar placeholder.

6. **Routing statis tanpa controller**  
   Routing Laravel cukup memakai Closure di `routes/web.php` yang mengembalikan view Blade. Tidak ada controller; implementasi utama berada di Blade.

7. **Laravel/PHP versi aman**  
   Gunakan versi Laravel dan PHP terbaru yang stabil dengan dependensi tanpa temuan CVE yang diketahui.

8. **Logo berupa gambar, bukan tulisan**  
   Buat logo grafis yang menarik (SVG/PNG) sebagai identitas visual. Logo tidak berupa wordmark/teks.

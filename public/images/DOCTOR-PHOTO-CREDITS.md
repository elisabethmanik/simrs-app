# Kredit Foto Profil Dokter Dummy

Foto profil pada direktori dokter, halaman spesialis, dan dashboard dokter menggunakan foto manusia dari Unsplash. Nama dokter dan data jadwal pada aplikasi tetap merupakan data dummy; foto ini bukan bukti identitas atau afiliasi dokter dengan RS Cipta Medika Duby.

Semua foto di bawah terdaftar sebagai foto gratis di bawah Unsplash License pada halaman sumber masing-masing.

| Foto | Fotografer | Halaman sumber |
|---|---|---|
| Pria 1 | Muhammad Hicham | https://unsplash.com/photos/a-male-doctor-in-a-white-coat-and-tie--3HE32KRqJs |
| Pria 2 | Fotos | https://unsplash.com/photos/a-man-wearing-a-white-coat-and-stethoscope-QSNCO2oLtHY |
| Pria 3 | Bruno Rodrigues | https://unsplash.com/photos/man-in-blue-medical-scrubs-279xIHymPYY |
| Wanita 1 | Muneer ahmed ok | https://unsplash.com/photos/a-woman-in-a-white-lab-coat-holding-a-red-stethoscope-WmJuTC7IafA |
| Wanita 2 | Bermix Studio | https://unsplash.com/photos/a-woman-in-a-white-lab-coat-pointing-at-something-ODM_VsTM2QQ |
| Wanita 3 | Ato Aikins | https://unsplash.com/photos/a-woman-wearing-a-white-coat-and-a-stethoscope-TPT4pevJEmQ |

Foto dimuat dari CDN Unsplash, sehingga koneksi internet diperlukan saat halaman dibuka. Foto dipilih berdasarkan nama depan dokter dummy agar foto pria dan wanita tidak tertukar untuk nama yang sudah ada di seeder. Untuk data dokter baru, tambahkan nama depannya ke daftar `namaDokterWanita` pada accessor `foto_dokter_url` di `app/Models/User.php` bila diperlukan.

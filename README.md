# Praktikum 10: Web Programming - PHP OOP

## Deskripsi
Praktikum ini bertujuan untuk menerapkan konsep **Object Oriented Programming (OOP)** pada PHP, termasuk penggunaan Class Library untuk koneksi database dan pembuatan form HTML secara modular.

---

## Langkah-langkah Praktikum

### 1. Persiapan Database
Membuat database bernama `latihan oop` dan tabel `mahasiswa` untuk menyimpan data.

<img width="325" height="43" alt="image" src="https://github.com/user-attachments/assets/17af00ce-0607-479a-951e-3504fd79d770" />


### 2. Membuat Class Library
Saya membuat dua class library utama untuk modularisasi kode:

- **database.php**: Class untuk menangani koneksi database dan operasi CRUD (Create, Read, Update, Delete).
- **form.php**: Class untuk membuat elemen form HTML secara dinamis.

<img width="670" height="398" alt="image" src="https://github.com/user-attachments/assets/0dc85a03-5eda-4227-abe8-0025a0e5d73b" />


---

## Implementasi CRUD (Create, Read, Update, Delete)

### 1. Menampilkan Data (Read)
Halaman `index.php` menampilkan data mahasiswa yang diambil dari database menggunakan method `query()` dari class `Database`.

**Tampilan Browser:**
<img width="1656" height="905" alt="image" src="https://github.com/user-attachments/assets/3389cff8-39af-4dd1-89e4-a8d4741377ab" />



### 2. Menambah Data (Create)
Halaman `form_input.php` menggunakan class `Form` untuk menampilkan inputan. Data diproses menggunakan method `insert()`.

**Tampilan Form Tambah:**
<img width="1656" height="905" alt="image" src="https://github.com/user-attachments/assets/4af34909-24ff-4364-922f-430385f49fab" />


**Hasil setelah Simpan:**
<img width="1656" height="961" alt="image" src="https://github.com/user-attachments/assets/0f92568e-5154-445c-a699-09b57af894cb" />


### 3. Mengubah Data (Update)
Halaman `edit.php` mengambil data lama berdasarkan ID, menampilkannya kembali ke form, dan menyimpan perubahan menggunakan method `update()`.

**Tampilan Form Edit:**
<img width="1656" height="905" alt="image" src="https://github.com/user-attachments/assets/7c3218f6-b06d-4b8a-a4c1-4950c5645424" />


### 4. Menghapus Data (Delete)
Fitur hapus dijalankan melalui file `delete.php` yang memanggil method `delete()` pada class Database.

**Tampilan delete:**

<img width="375" height="123" alt="image" src="https://github.com/user-attachments/assets/d0cc92a9-4872-445b-8a75-980f63e76bcd" />

---

## Kesimpulan
Dengan menggunakan konsep OOP, kode program menjadi lebih rapi, terstruktur, dan mudah digunakan kembali (reusable) dibandingkan dengan penulisan prosedural biasa.

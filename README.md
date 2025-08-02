# Web Service Tutorial untuk Mahasiswa

Project pembelajaran web service menggunakan PHP dan XML untuk sistem menu restoran.

## 📋 Deskripsi Project

Project ini adalah panduan lengkap pembelajaran web service yang dirancang khusus untuk mahasiswa. Menggunakan studi kasus sistem menu restoran dengan teknologi PHP, XML, dan JavaScript.

## 🚀 Fitur

- ✅ **CRUD Operations** - Create, Read, Update, Delete menu
- ✅ **RESTful API** - Implementasi prinsip REST
- ✅ **XML Data Storage** - Penyimpanan data dalam format XML
- ✅ **JSON Response** - Response API dalam format JSON
- ✅ **Client Application** - Frontend dengan JavaScript
- ✅ **Error Handling** - Penanganan error yang comprehensive
- ✅ **Testing Tools** - Browser, HTML Form, dan cURL testing

## 📁 Struktur Project

```
webservice/
├── restoran.xml              # Data XML menu restoran
├── menu.php                  # Form interface untuk transaksi
├── get_menu.php              # API GET - Ambil semua menu
├── add_menu.php              # API POST - Tambah menu baru
├── update_menu.php           # API POST - Update menu
├── delete_menu.php           # API POST - Hapus menu
├── client.html               # Client application
├── test_form.html            # Form testing API
├── panduanwebservice.md      # Dokumentasi lengkap
└── README.md                 # File ini
```

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Data Format**: XML, JSON
- **Frontend**: HTML, CSS, JavaScript
- **Server**: Apache (XAMPP)
- **API Style**: RESTful
- **Testing**: Browser, cURL, HTML Forms

## 📚 Modul Pembelajaran

### 1. **Pengenalan Web Service**
- Konsep dasar dan teori
- Service-Oriented Architecture (SOA)
- REST vs SOAP comparison
- Contoh penggunaan di industri

### 2. **Data XML**
- Struktur dan sintaks XML
- Manipulasi data XML dengan PHP
- Validasi dan error handling

### 3. **Web Service Dasar**
- HTTP methods (GET, POST, PUT, DELETE)
- Content-Type headers
- JSON response formatting

### 4. **CRUD Operations**
- Create: Menambah data menu
- Read: Mengambil data menu
- Update: Mengubah data menu
- Delete: Menghapus data menu

### 5. **Client Application**
- Fetch API JavaScript
- DOM manipulation
- User interface interaction

## ⚡ Quick Start

### Prerequisites
- XAMPP (Apache + PHP)
- Text Editor (VS Code recommended)
- Browser modern
- Git (untuk clone repository)

### Installation

1. **Clone repository**
   ```bash
   git clone https://github.com/your-username/webservice-tutorial.git
   ```

2. **Pindah ke direktori project**
   ```bash
   cd webservice-tutorial
   ```

3. **Copy ke XAMPP htdocs**
   ```bash
   # Windows
   copy * C:\xampp\htdocs\webservice\
   
   # Linux/Mac
   cp -r * /opt/lampp/htdocs/webservice/
   ```

4. **Start XAMPP services**
   - Start Apache server
   - Akses `http://localhost/webservice/`

### Testing API Endpoints

#### 1. Get All Menu
```bash
curl http://localhost/webservice/get_menu.php
```

#### 2. Add New Menu
```bash
curl -X POST \
  -d "nama=Rendang&kategori=Makanan&harga=35000&deskripsi=Rendang daging sapi" \
  http://localhost/webservice/add_menu.php
```

#### 3. Update Menu
```bash
curl -X POST \
  -d "nama_lama=Rendang&nama_baru=Rendang Padang&kategori=Makanan&harga=40000&deskripsi=Rendang daging sapi asli Padang" \
  http://localhost/webservice/update_menu.php
```

#### 4. Delete Menu
```bash
curl -X POST \
  -d "nama=Rendang Padang" \
  http://localhost/webservice/delete_menu.php
```

## 🎯 API Documentation

### Base URL
```
http://localhost/webservice/
```

### Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/get_menu.php` | Ambil semua menu |
| POST | `/add_menu.php` | Tambah menu baru |
| POST | `/update_menu.php` | Update menu existing |
| POST | `/delete_menu.php` | Hapus menu |

### Request/Response Format

#### Success Response
```json
{
  "status": "success",
  "message": "Operasi berhasil",
  "data": [ ... ]
}
```

#### Error Response
```json
{
  "status": "error",
  "message": "Deskripsi error"
}
```

## 📖 Learning Path

1. **Baca dokumentasi lengkap** di `panduanwebservice.md`
2. **Setup environment** dengan XAMPP
3. **Ikuti modul pembelajaran** step by step
4. **Practice dengan latihan** yang disediakan
5. **Kerjakan tugas besar** untuk project akhir

## 🏆 Latihan dan Tugas

### Latihan Basic
- [ ] Tambah field "stok" pada menu
- [ ] Implementasi search by name
- [ ] Buat pagination untuk get_menu

### Latihan Advanced
- [ ] Implementasi API authentication
- [ ] Rate limiting untuk API calls
- [ ] Database integration (MySQL)
- [ ] API documentation dengan Swagger

### Project Akhir
Buat sistem web service lengkap untuk:
- [ ] Manajemen produk toko online
- [ ] Sistem kategori produk
- [ ] Keranjang belanja
- [ ] Checkout sederhana
- [ ] Laporan penjualan

## 🤝 Contributing

Contributions welcome! Silakan:

1. Fork repository ini
2. Buat feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

## 📄 License

Project ini menggunakan MIT License. Lihat file `LICENSE` untuk detail.

## 👨‍🏫 Author

**GitHub Copilot & Development Team**
- 📧 Email: support@github.com
- 🌐 Website: https://github.com/features/copilot

## 🙏 Acknowledgments

- W3C untuk standar web service
- Roy Fielding untuk prinsip REST
- PHP community untuk dokumentasi excellent
- Mahasiswa yang memberikan feedback

## 📞 Support

Jika ada pertanyaan atau issue:

1. Baca dokumentasi di `panduanwebservice.md`
2. Check existing issues di GitHub
3. Buat issue baru jika diperlukan
4. Join discussion di GitHub Discussions

---

**Happy Learning! 🚀**

*Project ini dibuat untuk keperluan pembelajaran Web Service*  
*Versi 1.0 - Agustus 2025*

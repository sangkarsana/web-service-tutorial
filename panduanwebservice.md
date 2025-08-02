# Panduan Web Service untuk Mahasiswa

## Daftar Isi
1. [Pengenalan Web Service](#pengenalan-web-service)
2. [Teori dan Konsep Dasar](#teori-dan-konsep-dasar)
3. [Setup Environment](#setup-environment)
4. [Struktur Project](#struktur-project)
5. [Modul 1: Membuat Data XML](#modul-1-membuat-data-xml)
6. [Modul 2: Web Service Dasar](#modul-2-web-service-dasar)
7. [Modul 3: CRUD Operations](#modul-3-crud-operations)
8. [Modul 4: Testing API](#modul-4-testing-api)
9. [Modul 5: Client Application](#modul-5-client-application)
10. [Latihan dan Tugas](#latihan-dan-tugas)
11. [Referensi](#referensi)

---

## Pengenalan Web Service

### Apa itu Web Service?
Web Service adalah sistem komunikasi antar aplikasi melalui internet menggunakan protokol HTTP. Data dikirim dalam format XML, JSON, atau format lainnya.

Menurut **W3C (World Wide Web Consortium)**, Web Service didefinisikan sebagai "sistem perangkat lunak yang dirancang untuk mendukung interaksi machine-to-machine yang dapat dioperasikan melalui jaringan" (Booth et al., 2004).

### Teori Dasar Web Service

#### 1. Service-Oriented Architecture (SOA)
Web Service merupakan implementasi dari arsitektur SOA yang memiliki prinsip:
- **Loose Coupling**: Layanan tidak bergantung pada implementasi internal layanan lain
- **Service Contract**: Interface yang jelas dan terdefinisi
- **Autonomy**: Setiap layanan dapat beroperasi secara independen
- **Abstraction**: Detail implementasi disembunyikan dari konsumen layanan
- **Reusability**: Layanan dapat digunakan kembali oleh berbagai aplikasi
- **Composability**: Layanan dapat dikombinasikan untuk membentuk aplikasi yang lebih kompleks

#### 2. Karakteristik Web Service
Berdasarkan penelitian Alonso et al. (2004), web service memiliki karakteristik:
- **XML-based**: Menggunakan XML untuk pertukaran data
- **Loosely coupled**: Interaksi minimal antara provider dan consumer
- **Coarse-grained**: Operasi yang disediakan relatif besar dan kompleks
- **Synchronous or asynchronous**: Mendukung kedua model komunikasi
- **Supports RPC or document exchange**: Dapat beroperasi dalam mode RPC atau document-centric

#### 3. Web Service Stack
Teknologi web service dibangun berdasarkan stack protokol:
- **Transport Layer**: HTTP, HTTPS, SMTP, FTP
- **Messaging Layer**: SOAP (Simple Object Access Protocol)
- **Description Layer**: WSDL (Web Services Description Language)
- **Discovery Layer**: UDDI (Universal Description Discovery and Integration)

### Jenis-jenis Web Service

#### 1. SOAP Web Services
- Menggunakan protokol SOAP untuk komunikasi
- Format pesan berbasis XML
- Lebih formal dan memiliki standar yang ketat
- Cocok untuk enterprise applications

#### 2. RESTful Web Services
- Menggunakan prinsip REST (Representational State Transfer)

### Arsitektur REST
```
┌─────────────────┐    HTTP Request     ┌─────────────────┐
│                 │ ──────────────────► │                 │
│     Client      │                     │   REST Server   │
│  (Web Browser,  │ ◄────────────────── │   (PHP/Apache)  │
│  Mobile App,    │    HTTP Response    │                 │
│  API Consumer)  │                     │                 │
└─────────────────┘                     └─────────────────┘
        │                                        │
        │                                        │
        ▼                                        ▼
┌─────────────────┐                     ┌─────────────────┐
│ HTTP Methods:   │                     │  Data Storage:  │
│ GET    - Read   │                     │                 │
│ POST   - Create │                     │ • XML Files     │
│ PUT    - Update │                     │ • JSON Files    │
│ DELETE - Delete │                     │ • Database      │
└─────────────────┘                     │ • Cache         │
                                        └─────────────────┘

┌──────────────────────────────────────────────────────────────┐
│                    REST Principles                           │
├──────────────────────────────────────────────────────────────┤
│ 1. Client-Server Architecture                               │
│    └── Separation of concerns                               │
│                                                              │
│ 2. Stateless                                                │
│    └── Each request contains all information needed         │
│                                                              │
│ 3. Cacheable                                                │
│    └── Responses can be cached for performance             │
│                                                              │
│ 4. Uniform Interface                                         │
│    └── Consistent resource identification (URIs)            │
│                                                              │
│ 5. Layered System                                            │
│    └── Client doesn't know if connected directly to server  │
│                                                              │
│ 6. Code on Demand (Optional)                                │
│    └── Server can send executable code to client           │
└──────────────────────────────────────────────────────────────┘
```

**Contoh RESTful API Endpoints:**
```
GET    /api/menu           → Ambil semua menu
GET    /api/menu/123       → Ambil menu dengan ID 123
POST   /api/menu           → Tambah menu baru
PUT    /api/menu/123       → Update menu dengan ID 123
DELETE /api/menu/123       → Hapus menu dengan ID 123
```

- Komunikasi melalui HTTP methods (GET, POST, PUT, DELETE)
- Format data fleksibel (JSON, XML, plain text)
- Lebih ringan dan mudah diimplementasi

### Keuntungan Web Service:
- **Platform Independent**: Dapat digunakan oleh berbagai bahasa pemrograman
  - *Contoh *: API pembayaran Midtrans dapat digunakan oleh aplikasi mobile (Java/Kotlin), web frontend (JavaScript), dan backend (PHP/Python) dalam satu ekosistem perusahaan e-commerce

- **Interoperability**: Memungkinkan integrasi antar sistem yang berbeda
  - *Contoh *: Sistem ERP (SAP) di perusahaan manufaktur terintegrasi dengan sistem CRM (Salesforce) melalui web service untuk sinkronisasi data customer dan order secara real-time

- **Reusability**: Dapat digunakan berulang oleh aplikasi yang berbeda
  - *Contoh *: API autentikasi single sign-on (SSO) di perusahaan digunakan oleh semua aplikasi internal - HRIS, finance system, project management tool, dan email portal

- **Scalability**: Mudah dikembangkan dan diperluas
  - *Contoh *: Netflix menggunakan microservices architecture dengan ratusan web service untuk recommendation engine, user management, video streaming, dan billing yang dapat di-scale independent sesuai demand

- **Maintainability**: Pemeliharaan terpusat dan mudah dikelola
  - *Contoh *: Bank menggunakan core banking API yang mengelola semua transaksi. Update business logic hanya perlu dilakukan di satu tempat tapi berdampak ke semua channel (ATM, mobile banking, internet banking, teller)

- **Cost Effective**: Mengurangi biaya pengembangan dengan reuse komponen
  - *Contoh *: Startup fintech menggunakan third-party APIs seperti Plaid untuk bank connectivity, Twilio untuk SMS/email, dan AWS services untuk infrastructure - menghemat biaya development hingga 70% dibanding build from scratch

### Tantangan dalam Web Service:
- **Performance**: Overhead dari XML parsing dan network latency
  - *Contoh *: Trading platform mengalami delay 100ms karena parsing XML yang berat, beralih ke Protocol Buffers untuk high-frequency trading

- **Security**: Keamanan data dalam transmisi
  - *Contoh *: Healthcare system harus comply dengan HIPAA, menggunakan end-to-end encryption, API keys, dan audit logs untuk protect patient data di semua API calls

- **Reliability**: Memastikan service tersedia dan responsif
  - *Contoh *: E-commerce pada Black Friday menggunakan circuit breaker pattern dan failover mechanisms untuk ensure 99.99% uptime saat traffic spike 1000x normal

- **Transaction Management**: Koordinasi transaksi lintas multiple services
  - *Contoh *: Hotel booking system harus koordinasi payment service, inventory service, dan notification service - jika salah satu fail, semua harus rollback menggunakan 2-phase commit protocol

### Contoh Penggunaan :

#### 1. **Financial Technology (Fintech)**
- **Payment Gateway**: Midtrans, DANA, GoPay API untuk processing payment
- **Banking APIs**: BCA OneGate, Mandiri API untuk account inquiry dan transfer
- **Credit Scoring**: APIs dari BI Checking, SLIK OJK untuk assess creditworthiness
- **KYC Services**: API dari Dukcapil untuk verify customer identity

#### 2. **E-Commerce & Retail**
- **Logistics**: JNE, SiCepat, GoSend APIs untuk shipping calculation dan tracking
- **Inventory Management**: API sync antara online store (Shopify) dengan warehouse management system
- **Product Catalog**: API integration dengan supplier catalogs (auto-update pricing & stock)
- **Customer Service**: WhatsApp Business API, Zendesk API untuk omnichannel support

#### 3. **Healthcare**
- **Electronic Health Records (EHR)**: HL7 FHIR APIs untuk share patient data antar hospital
- **Telemedicine**: Integration APIs dengan diagnostic tools, prescription systems
- **Insurance Claims**: BPJS APIs untuk verify coverage dan submit claims
- **Medical Device**: IoT APIs dari patient monitoring devices ke central dashboard

#### 4. **Government & Public Services**
- **Digital Identity**: API Dukcapil untuk citizen verification
- **Tax Services**: API DJP untuk electronic tax filing dan payment
- **Licensing**: API integration untuk business permits across different agencies
- **Social Services**: API DTKS untuk social assistance program eligibility

#### 5. **Transportation & Logistics**
- **Ride Hailing**: Uber/Gojek APIs untuk driver matching, route optimization
- **Fleet Management**: GPS tracking APIs, fuel card APIs untuk expense monitoring
- **Freight**: Container tracking APIs dari shipping lines, port APIs for clearance status
- **Traffic Management**: Google Maps APIs, local traffic authority APIs for route planning

#### 6. **Enterprise Software**
- **HR Systems**: API integration antara payroll (Talenta), attendance (Keka), dan HRIS
- **Accounting**: API sync antara POS system, inventory, dan accounting software (Accurate)
- **CRM Integration**: Salesforce APIs dengan marketing automation tools (Mailchimp)
- **Project Management**: Jira APIs dengan time tracking tools dan billing systems

---

## Teori dan Konsep Dasar

### HTTP Methods dan REST Principles

#### HTTP Methods dalam Web Service:
1. **GET**: Mengambil data (Read operation)
   - Idempotent (dapat dipanggil berulang tanpa efek samping)
   - Tidak mengubah state server
   - Data dikirim melalui URL parameters

2. **POST**: Mengirim data baru (Create operation)
   - Non-idempotent (setiap pemanggilan dapat menghasilkan efek berbeda)
   - Data dikirim melalui request body
   - Dapat mengubah state server

3. **PUT**: Memperbarui data (Update operation)
   - Idempotent
   - Mengganti seluruh resource
   - Data dikirim melalui request body

4. **DELETE**: Menghapus data (Delete operation)
   - Idempotent
   - Menghapus resource yang ditentukan

#### REST Constraints (Fielding, 2000):
1. **Client-Server**: Pemisahan concern antara UI dan data storage
2. **Stateless**: Setiap request berisi semua informasi yang diperlukan
3. **Cacheable**: Response harus dapat di-cache untuk meningkatkan performance
4. **Uniform Interface**: Interface yang konsisten untuk semua resources
5. **Layered System**: Arsitektur berlapis yang mendukung scalability
6. **Code on Demand** (opsional): Server dapat mengirim kode executable ke client

### Data Exchange Formats

#### XML (eXtensible Markup Language)
```xml
<!-- Contoh struktur XML dengan namespace -->
<?xml version="1.0" encoding="UTF-8"?>
<menuRestoran xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
    <menu id="001">
        <nama>Nasi Goreng</nama>
        <kategori>Makanan</kategori>
        <harga currency="IDR">20000</harga>
        <deskripsi><![CDATA[Nasi goreng dengan telur dan ayam]]></deskripsi>
        <ketersediaan>true</ketersediaan>
    </menu>
</menuRestoran>
```

**Keuntungan XML:**
- Self-describing dan human-readable
- Mendukung validasi dengan XML Schema (XSD)
- Namespace untuk menghindari konflik nama elemen
- CDATA sections untuk karakter khusus

**Kekurangan XML:**
- Verbose (ukuran file besar)
- Parsing yang lebih lambat
- Kompleksitas yang tinggi

#### JSON (JavaScript Object Notation)
```json
{
  "menuRestoran": {
    "menu": [
      {
        "id": "001",
        "nama": "Nasi Goreng",
        "kategori": "Makanan",
        "harga": {
          "nilai": 20000,
          "currency": "IDR"
        },
        "deskripsi": "Nasi goreng dengan telur dan ayam",
        "ketersediaan": true
      }
    ]
  }
}
```

**Keuntungan JSON:**
- Lightweight dan compact
- Parsing yang cepat
- Native support di JavaScript
- Mudah dibaca dan ditulis

### Security dalam Web Service

#### 1. Authentication
- **API Key**: Token sederhana untuk identifikasi client
- **Basic Authentication**: Username dan password dalam header
- **Bearer Token**: Token yang dibawa dalam Authorization header
- **OAuth 2.0**: Framework authorization yang komprehensif

#### 2. Data Validation
- **Input Sanitization**: Membersihkan input dari karakter berbahaya
- **Parameter Validation**: Memvalidasi tipe data dan format
- **SQL Injection Prevention**: Menggunakan prepared statements
- **XSS Prevention**: Escape output data

#### 3. Transport Security
- **HTTPS**: Enkripsi komunikasi dengan SSL/TLS
- **CORS (Cross-Origin Resource Sharing)**: Kontrol akses lintas domain
- **Rate Limiting**: Membatasi jumlah request per waktu

### Error Handling dan HTTP Status Codes

#### Kategori Status Codes:
- **1xx Informational**: Request diterima, proses berlanjut
- **2xx Success**: Request berhasil diterima dan diproses
- **3xx Redirection**: Aksi tambahan diperlukan untuk menyelesaikan request
- **4xx Client Error**: Request mengandung syntax error atau tidak dapat dipenuhi
- **5xx Server Error**: Server gagal memenuhi request yang valid

#### Common Status Codes untuk API:
```php
// Success
200 OK              // Request berhasil
201 Created         // Resource berhasil dibuat
204 No Content      // Request berhasil, tidak ada content

// Client Error
400 Bad Request     // Request tidak valid
401 Unauthorized    // Authentication diperlukan
403 Forbidden       // Access denied
404 Not Found       // Resource tidak ditemukan
409 Conflict        // Konflik dengan state resource
422 Unprocessable Entity // Validation error

// Server Error
500 Internal Server Error // Error pada server
503 Service Unavailable   // Service temporarily unavailable
```

---

## Setup Environment

### Kebutuhan:
1. **XAMPP** (Apache + PHP + MySQL)
2. **Text Editor** (VS Code, Notepad++, dll)
3. **Browser** untuk testing
4. **Postman** (opsional untuk testing API)

### Langkah Setup:
1. Install XAMPP
2. Start Apache service
3. Buat folder project di `htdocs/webservice`
4. Test dengan membuka `localhost/webservice` di browser

---

## Struktur Project

```
webservice/
├── restoran.xml              # Data XML
├── menu.php                  # Form interface
├── get_menu.php          # API GET semua menu
├── add_menu.php          # API POST tambah menu
├── update_menu.php       # API POST update menu
├── delete_menu.php       # API POST hapus menu
├── client.html           # Client application
└── panduanwebservice.md  # Dokumentasi ini
```

---

## Modul 1: Membuat Data XML

### Tujuan:
Memahami struktur XML dan cara menyimpan data terstruktur.

### File: `restoran.xml`
```xml
<!--
    XML (eXtensible Markup Language) adalah format standar untuk pertukaran data
    yang bersifat fleksibel dan dapat dibaca manusia maupun mesin.
-->
<menuRestoran>
    <menu>
        <nama>Nasi Goreng</nama>
        <kategori>Makanan</kategori>
        <harga>20000</harga>
        <deskripsi>Nasi goreng dengan telur dan ayam.</deskripsi>
    </menu>
    <menu>
        <nama>Mie Ayam</nama>
        <kategori>Makanan</kategori>
        <harga>18000</harga>
        <deskripsi>Mie ayam dengan pangsit dan sayuran.</deskripsi>
    </menu>
</menuRestoran>
```

### Penjelasan:
- **Root Element**: `<menuRestoran>` sebagai elemen utama
- **Child Elements**: `<menu>` sebagai item individual
- **Data Elements**: `<nama>`, `<kategori>`, `<harga>`, `<deskripsi>`
- **Well-formed**: Setiap tag harus ditutup dengan benar

### Tugas 1:
Tambahkan 3 menu baru dengan kategori "Minuman" ke dalam XML.

---

## Modul 2: Web Service Dasar

### Tujuan:
Membuat web service sederhana yang membaca dan menampilkan data XML.

### File: `get_menu.php`
```php
<?php
// API untuk mengambil semua menu
header('Content-Type: application/json');

try {
    $xml = simplexml_load_file('restoran.xml');
    $menus = [];
    
    foreach ($xml->menu as $menu) {
        $menus[] = [
            'nama' => (string)$menu->nama,
            'kategori' => (string)$menu->kategori,
            'harga' => (int)$menu->harga,
            'deskripsi' => (string)$menu->deskripsi
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $menus
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal membaca data menu'
    ]);
}
?>
```

### Penjelasan Kode:
1. **Header**: `Content-Type: application/json` memberitahu client bahwa response berformat JSON
2. **simplexml_load_file()**: Membaca file XML
3. **foreach**: Iterasi semua menu dalam XML
4. **Type casting**: `(string)` dan `(int)` untuk konversi tipe data
5. **Error handling**: Try-catch untuk menangani error

### Testing:
Buka `localhost/webservice/get_menu.php` di browser.

### Tugas 2:
Buat file `get_menu_by_category.php` yang menerima parameter kategori.

---

## Modul 3: CRUD Operations

### 3.1 CREATE - Menambah Data

### File: `add_menu.php`
```php
<?php
// API untuk menambah menu baru
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    // Validasi input
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    
    if (empty($nama) || empty($kategori) || $harga <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap atau tidak valid'
        ]);
        exit;
    }
    
    // Baca XML yang sudah ada
    $xml = simplexml_load_file('restoran.xml');
    
    // Tambah menu baru
    $newMenu = $xml->addChild('menu');
    $newMenu->addChild('nama', htmlspecialchars($nama));
    $newMenu->addChild('kategori', htmlspecialchars($kategori));
    $newMenu->addChild('harga', $harga);
    $newMenu->addChild('deskripsi', htmlspecialchars($deskripsi));
    
    // Simpan ke file
    if ($xml->asXML('restoran.xml')) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Menu berhasil ditambahkan'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>
```

### 3.2 UPDATE - Mengubah Data

### File: `update_menu.php`
```php
<?php
// API untuk update menu
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    // Validasi input
    $namaLama = isset($_POST['nama_lama']) ? trim($_POST['nama_lama']) : '';
    $namaBaru = isset($_POST['nama_baru']) ? trim($_POST['nama_baru']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    
    if (empty($namaLama) || empty($namaBaru) || empty($kategori) || $harga <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap atau tidak valid'
        ]);
        exit;
    }
    
    // Baca XML
    $xml = simplexml_load_file('restoran.xml');
    $found = false;
    
    // Cari dan update menu
    foreach ($xml->menu as $menu) {
        if ((string)$menu->nama === $namaLama) {
            $menu->nama = htmlspecialchars($namaBaru);
            $menu->kategori = htmlspecialchars($kategori);
            $menu->harga = $harga;
            $menu->deskripsi = htmlspecialchars($deskripsi);
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Menu tidak ditemukan'
        ]);
        exit;
    }
    
    // Simpan ke file
    if ($xml->asXML('restoran.xml')) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Menu berhasil diupdate'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>
```

### 3.3 DELETE - Menghapus Data

### File: `delete_menu.php`
```php
<?php
// API untuk menghapus menu
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    // Validasi input
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    
    if (empty($nama)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Nama menu harus diisi'
        ]);
        exit;
    }
    
    // Baca XML
    $xml = simplexml_load_file('restoran.xml');
    $found = false;
    
    // Cari dan hapus menu
    for ($i = 0; $i < count($xml->menu); $i++) {
        if ((string)$xml->menu[$i]->nama === $nama) {
            unset($xml->menu[$i]);
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Menu tidak ditemukan'
        ]);
        exit;
    }
    
    // Simpan ke file
    if ($xml->asXML('restoran.xml')) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Menu berhasil dihapus'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>
```

### Tugas 3:
Buat API endpoint `search_menu.php` yang dapat mencari menu berdasarkan nama.

---

## Modul 4: Testing API

### 4.1 Testing dengan Browser
Untuk GET request, bisa langsung menggunakan browser:
```
http://localhost/webservice/get_menu.php
```

### 4.2 Testing dengan HTML Form

### File: `test_form.html`
```html
<!DOCTYPE html>
<html>
<head>
    <title>Test API Menu</title>
</head>
<body>
    <h2>Test Add Menu</h2>
    <form action="add_menu.php" method="POST">
        <label>Nama: <input type="text" name="nama" required></label><br><br>
        <label>Kategori: 
            <select name="kategori">
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
            </select>
        </label><br><br>
        <label>Harga: <input type="number" name="harga" required></label><br><br>
        <label>Deskripsi: <textarea name="deskripsi"></textarea></label><br><br>
        <button type="submit">Tambah Menu</button>
    </form>

    <h2>Test Update Menu</h2>
    <form action="update_menu.php" method="POST">
        <label>Nama Lama: <input type="text" name="nama_lama" required></label><br><br>
        <label>Nama Baru: <input type="text" name="nama_baru" required></label><br><br>
        <label>Kategori: 
            <select name="kategori">
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
            </select>
        </label><br><br>
        <label>Harga: <input type="number" name="harga" required></label><br><br>
        <label>Deskripsi: <textarea name="deskripsi"></textarea></label><br><br>
        <button type="submit">Update Menu</button>
    </form>

    <h2>Test Delete Menu</h2>
    <form action="delete_menu.php" method="POST">
        <label>Nama Menu: <input type="text" name="nama" required></label><br><br>
        <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus Menu</button>
    </form>
</body>
</html>
```

### 4.3 Testing dengan cURL (Command Line)

```bash
# GET all menus
curl http://localhost/webservice/get_menu.php

# POST add new menu
curl -X POST -d "nama=Sate Ayam&kategori=Makanan&harga=25000&deskripsi=Sate ayam dengan bumbu kacang" http://localhost/webservice/add_menu.php

# POST update menu
curl -X POST -d "nama_lama=Sate Ayam&nama_baru=Sate Kambing&kategori=Makanan&harga=30000&deskripsi=Sate kambing muda" http://localhost/webservice/update_menu.php

# POST delete menu
curl -X POST -d "nama=Sate Kambing" http://localhost/webservice/delete_menu.php
```

---

## Modul 5: Client Application

### Tujuan:
Membuat aplikasi client yang mengonsumsi web service menggunakan JavaScript.

### File: `client.html`
```html
<!DOCTYPE html>
<html>
<head>
    <title>Menu Restoran Client</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .menu-item { border: 1px solid #ddd; padding: 10px; margin: 10px 0; }
        .error { color: red; }
        .success { color: green; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Aplikasi Menu Restoran</h1>
    
    <div id="message"></div>
    
    <h2>Daftar Menu</h2>
    <button onclick="loadMenus()">Refresh Menu</button>
    <div id="menuList"></div>
    
    <h2>Tambah Menu Baru</h2>
    <form id="addMenuForm">
        <label>Nama: <input type="text" id="nama" required></label><br><br>
        <label>Kategori: 
            <select id="kategori">
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
            </select>
        </label><br><br>
        <label>Harga: <input type="number" id="harga" required></label><br><br>
        <label>Deskripsi: <textarea id="deskripsi"></textarea></label><br><br>
        <button type="submit">Tambah Menu</button>
    </form>

    <script>
        // Function untuk menampilkan pesan
        function showMessage(message, type = 'info') {
            const messageDiv = document.getElementById('message');
            messageDiv.innerHTML = `<div class="${type}">${message}</div>`;
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 3000);
        }

        // Function untuk load semua menu
        function loadMenus() {
            fetch('get_menu.php')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        displayMenus(data.data);
                    } else {
                        showMessage('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showMessage('Error: ' + error.message, 'error');
                });
        }

        // Function untuk menampilkan menu dalam tabel
        function displayMenus(menus) {
            let html = '<table><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Deskripsi</th><th>Aksi</th></tr>';
            
            menus.forEach(menu => {
                html += `<tr>
                    <td>${menu.nama}</td>
                    <td>${menu.kategori}</td>
                    <td>Rp ${menu.harga.toLocaleString()}</td>
                    <td>${menu.deskripsi}</td>
                    <td><button onclick="deleteMenu('${menu.nama}')" class="error">Hapus</button></td>
                </tr>`;
            });
            
            html += '</table>';
            document.getElementById('menuList').innerHTML = html;
        }

        // Function untuk menambah menu
        function addMenu(formData) {
            fetch('add_menu.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showMessage(data.message, 'success');
                    document.getElementById('addMenuForm').reset();
                    loadMenus(); // Refresh menu list
                } else {
                    showMessage('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                showMessage('Error: ' + error.message, 'error');
            });
        }

        // Function untuk menghapus menu
        function deleteMenu(nama) {
            if (confirm(`Yakin ingin menghapus menu "${nama}"?`)) {
                const formData = new FormData();
                formData.append('nama', nama);
                
                fetch('delete_menu.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showMessage(data.message, 'success');
                        loadMenus(); // Refresh menu list
                    } else {
                        showMessage('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showMessage('Error: ' + error.message, 'error');
                });
            }
        }

        // Event listener untuk form submit
        document.getElementById('addMenuForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('nama', document.getElementById('nama').value);
            formData.append('kategori', document.getElementById('kategori').value);
            formData.append('harga', document.getElementById('harga').value);
            formData.append('deskripsi', document.getElementById('deskripsi').value);
            
            addMenu(formData);
        });

        // Load menu saat halaman pertama kali dibuka
        loadMenus();
    </script>
</body>
</html>
```

---

## Latihan dan Tugas

### Latihan 1: Basic Understanding
1. Jelaskan perbedaan antara XML dan JSON
2. Sebutkan 3 keuntungan menggunakan web service
3. Apa fungsi header `Content-Type: application/json`?

### Latihan 2: Modifikasi Data
1. Tambahkan field baru "stok" pada struktur menu
2. Modifikasi semua API untuk mendukung field baru
3. Update client application untuk menampilkan stok

### Latihan 3: Fitur Tambahan
1. Buat API untuk mencari menu berdasarkan range harga
2. Implementasi pagination pada `get_menu.php`
3. Tambahkan validasi untuk mencegah duplikasi nama menu

### Latihan 4: Security
1. Implementasi API key untuk autentikasi
2. Validasi input untuk mencegah XSS
3. Rate limiting untuk mencegah spam request

### Tugas Besar:
Buat sistem web service lengkap untuk toko online dengan fitur:
- Manajemen produk (CRUD)
- Kategori produk
- Keranjang belanja
- Checkout sederhana
- Laporan penjualan

---

## Kesimpulan

Melalui modul ini, mahasiswa telah mempelajari:
1. **Konsep dasar web service** dan penggunaannya
2. **Format data XML** dan cara manipulasinya
3. **CRUD operations** melalui HTTP methods
4. **Error handling** dan response formatting
5. **Client-server communication** menggunakan JavaScript
6. **Testing API** dengan berbagai tools

### Next Steps:
- Pelajari RESTful API design patterns
- Implementasi authentication & authorization
- Database integration (MySQL/PostgreSQL)
- API documentation dengan Swagger
- Deployment ke cloud services

---

## Referensi

### Buku dan Literatur:
1. **Alonso, G., Casati, F., Kuno, H., & Machiraju, V. (2004)**. *Web Services: Concepts, Architectures and Applications*. Springer-Verlag. 
   - ISBN: 978-3-540-44008-7
   - Buku fundamental tentang konsep dan arsitektur web services

2. **Booth, D., Haas, H., McCabe, F., Newcomer, E., Champion, M., Ferris, C., & Orchard, D. (2004)**. *Web Services Architecture*. W3C Working Group Note.
   - URL: https://www.w3.org/TR/ws-arch/
   - Definisi standar arsitektur web services dari W3C

3. **Fielding, R. T. (2000)**. *Architectural Styles and the Design of Network-based Software Architectures*. Doctoral dissertation, University of California, Irvine.
   - URL: https://www.ics.uci.edu/~fielding/pubs/dissertation/top.htm
   - Penelitian yang memperkenalkan prinsip REST

4. **Papazoglou, M. P., & Georgakopoulos, D. (2003)**. *Service-oriented computing*. Communications of the ACM, 46(10), 25-28.
   - DOI: 10.1145/944217.944233
   - Paper tentang Service-Oriented Computing (SOC)

5. **Richardson, L., & Ruby, S. (2008)**. *RESTful Web Services*. O'Reilly Media.
   - ISBN: 978-0-596-52926-0
   - Panduan praktis implementasi RESTful web services

### Paper Jurnal:
1. **Pautasso, C., Zimmermann, O., & Leymann, F. (2008)**. "Restful web services vs. big web services: making the right architectural decision". *Proceedings of the 17th international conference on World Wide Web*, 805-814.
   - DOI: 10.1145/1367497.1367606

2. **Mulligan, G., & Gracanin, D. (2009)**. "A comparison of SOAP and REST implementations of a service based interaction independence middleware framework". *Simulation Conference (WSC)*, 1423-1432.
   - DOI: 10.1109/WSC.2009.5429175

3. **Vinoski, S. (2006)**. "Advanced message queuing protocol". *IEEE Internet Computing*, 10(6), 87-89.
   - DOI: 10.1109/MIC.2006.116

### Dokumentasi Teknis:
1. **PHP Official Documentation**: https://www.php.net/docs.php
   - Manual lengkap PHP untuk web development

2. **JSON Format Specification**: https://www.json.org/
   - Spesifikasi format JSON (RFC 7159)

3. **HTTP Status Codes**: https://developer.mozilla.org/en-US/docs/Web/HTTP/Status
   - Dokumentasi lengkap HTTP status codes

4. **REST API Design Guidelines**: https://restfulapi.net/
   - Best practices untuk desain RESTful APIs

5. **SOAP Protocol Specification**: https://www.w3.org/TR/soap/
   - Spesifikasi protokol SOAP dari W3C

### Standar dan Spesifikasi:
1. **RFC 2616** - Hypertext Transfer Protocol -- HTTP/1.1
   - URL: https://tools.ietf.org/html/rfc2616

2. **RFC 7159** - The JavaScript Object Notation (JSON) Data Interchange Format
   - URL: https://tools.ietf.org/html/rfc7159

3. **XML 1.0 Specification** - Extensible Markup Language (XML) 1.0
   - URL: https://www.w3.org/TR/xml/

### Sumber Pembelajaran Online:
1. **W3Schools Web Services Tutorial**: https://www.w3schools.com/xml/xml_services.asp
2. **Mozilla Developer Network (MDN) - HTTP**: https://developer.mozilla.org/en-US/docs/Web/HTTP
3. **REST API Tutorial**: https://restapitutorial.com/
4. **SOAP Tutorial**: https://www.tutorialspoint.com/soap/

---

**Dibuat untuk keperluan pembelajaran Web Service**  
*Versi 1.0 - Agustus 2025*

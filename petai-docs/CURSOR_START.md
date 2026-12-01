# PetAI - Cursor Başlangıç Talimatı

Bu projeyi Cursor'da açtığında AI'a şu prompt'u ver:

---

**PROMPT:**

Bu bir Laravel 11 + MySQL 8 + Docker tabanlı "PetAI" projesidir. Evcil hayvan sahipleri ve petshop'lar için AI destekli bir asistan uygulamasıdır. Kullanıcılar evcil hayvanlarının profilini oluşturur, AI'a sağlık/beslenme/davranış soruları sorar, aşı takvimlerini yönetir.

`docs/` klasöründeki tüm dosyaları oku (PRD.md, ERD.md, API.md, AI_PROMPTS.md, ROADMAP.md). Sonra şu adımları sırayla uygula:

1. `docker-compose.yml` ve `docker/` klasörünü projeye kopyala
2. `docker compose up -d` ile servisleri ayağa kaldır
3. Laravel 11 projesini `src/` altına kur (`composer create-project laravel/laravel src`)
4. `.env` dosyasını MySQL bağlantısı için düzenle (DB_HOST=mysql, DB_DATABASE=petai)
5. Sanctum, Horizon, Spatie Permission paketlerini kur
6. `database/migrations/` içindeki migration dosyalarını Laravel'e kopyala ve `php artisan migrate` çalıştır
7. Model, Controller, Service katmanlarını ERD.md'ye göre oluştur
8. Claude API entegrasyonu için `app/Services/AI/ClaudeService.php` oluştur
9. API route'larını API.md'deki endpoint listesine göre kur
10. Her adımda bana ne yaptığını özetle ve onay iste

**KURALLAR:**
- SOLID prensiplerine uy, Service pattern kullan
- Her controller'da Form Request validation kullan
- AI yanıtlarında mutlaka "tıbbi tavsiye değildir" disclaimer ekle
- Tüm AI çağrıları queue üzerinden (Horizon) çalışsın
- PHPStan level 8 uyumlu kod yaz

---

## Klasör Yapısı

```
petai/
├── docker-compose.yml
├── docker/
│   ├── nginx/default.conf
│   ├── php/Dockerfile
│   └── mysql/my.cnf
├── docs/
│   ├── PRD.md
│   ├── ERD.md
│   ├── API.md
│   ├── AI_PROMPTS.md
│   └── ROADMAP.md
├── database/migrations/ (Laravel'e kopyalanacak)
└── src/ (Laravel projesi buraya)
```

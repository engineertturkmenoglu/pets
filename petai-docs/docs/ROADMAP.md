# PetAI - 8 Haftalık Yol Haritası

## Hafta 1-2: Temel Altyapı
- Docker setup (app, nginx, mysql, redis, phpmyadmin)
- Laravel 11 kurulumu, Sanctum, Horizon
- Migration'lar (users, pets, conversations, messages)
- Auth API (register, login, me)
- Pet CRUD API

## Hafta 3-4: AI Entegrasyonu
- ClaudeService sınıfı (Anthropic SDK veya HTTP)
- Conversation & Message sistemi
- Queue üzerinden AI çağrıları (ProcessAiMessageJob)
- Sistem promptu ve pet context injection
- Disclaimer otomatik ekleme middleware'i
- AI usage logging

## Hafta 5-6: Özellikler
- Aşı takvimi ve hatırlatıcı sistemi
- Laravel Scheduler ile bildirim kuyruğu
- Fotoğraf yükleme + Claude Vision entegrasyonu
- Veteriner bulma (Google Places API)
- Acil durum rehberi (statik içerik)

## Hafta 7: Petshop Modülü
- Role bazlı yetkilendirme (Spatie Permission)
- Ürün katalog CRUD
- AI ürün öneri motoru

## Hafta 8: Polish & Launch
- Subscription & ödeme (iyzico veya Stripe)
- KVKK metinleri, kullanım şartları
- Test (Pest PHP)
- Staging deployment
- Beta kullanıcılarla launch

## Sonraki Adım (v2)
- Mobil uygulama (Flutter)
- Çiftçi/büyükbaş modülü
- WhatsApp Business API

## Başlangıç Komutları
```bash
docker compose up -d
docker compose exec app composer create-project laravel/laravel .
docker compose exec app php artisan migrate
docker compose exec app composer require laravel/sanctum laravel/horizon spatie/laravel-permission
```

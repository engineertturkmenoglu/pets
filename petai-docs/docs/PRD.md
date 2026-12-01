# PetAI - Product Requirements Document

## Vizyon
Evcil hayvan sahipleri ve petshop'lar için AI destekli sağlık, beslenme ve davranış asistanı.

## Hedef Kullanıcılar
1. **Evcil Hayvan Sahibi** - Kedi/köpek/kuş sahibi bireyler
2. **Petshop İşletmecisi** - B2B SaaS kullanıcıları

## Problem
Hayvan sahipleri "köpeğim kaşınıyor", "kedim yemek yemiyor" gibi sorularla veteriner bulamadıkları anlarda çaresiz kalıyor. Petshop'lar müşteri sorularına yetişemiyor.

## MVP Özellikleri
- Kullanıcı kayıt/giriş (Sanctum)
- Pet profil CRUD (tür, ırk, yaş, kilo, alerjiler, ilaçlar)
- AI Chat (hayvana özel context ile)
- Aşı & parazit takvimi + hatırlatıcı
- Fotoğraf ile ön analiz (Claude Vision)
- Veteriner bulma (Google Maps)
- Acil durum rehberi

## Petshop Paneli (v1.1)
- Müşteri soru yönetimi
- Ürün katalog + AI öneri motoru
- WhatsApp Business entegrasyonu

## Monetizasyon
- **Freemium**: Ayda 5 soru ücretsiz
- **Premium**: 99 TL/ay sınırsız soru + hatırlatıcılar
- **Petshop**: 499 TL/ay B2B paket

## Başarı Metrikleri
- DAU/MAU > 0.3
- Ücretsiz→Premium dönüşüm > %5
- Sorulara ortalama yanıt süresi < 3sn

## Yasal
- Her AI yanıtında "Bu tıbbi tavsiye değildir, veterinere başvurun" disclaimer
- KVKK aydınlatma metni zorunlu
- Teşhis koyma, yönlendirme yap

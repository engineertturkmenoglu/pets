# PetAI - API Endpoints

Base: `/api/v1` | Auth: Bearer token (Sanctum)

## Auth
- POST /auth/register
- POST /auth/login
- POST /auth/logout
- GET /auth/me

## Pets
- GET /pets - Kullanıcının hayvanları
- POST /pets - Yeni hayvan ekle
- GET /pets/{id}
- PUT /pets/{id}
- DELETE /pets/{id}
- POST /pets/{id}/photo - Fotoğraf yükle

## Conversations & AI
- GET /conversations - Sohbet listesi
- POST /conversations - Yeni sohbet (body: pet_id, title)
- GET /conversations/{id}/messages
- POST /conversations/{id}/messages - Mesaj gönder (body: content, image?)
  - Response: AI yanıtı (stream veya sync)

## Vaccinations & Reminders
- GET /pets/{id}/vaccinations
- POST /pets/{id}/vaccinations
- GET /reminders - Yaklaşan hatırlatmalar
- PUT /reminders/{id}/complete

## Veterinarians
- GET /veterinarians/nearby?lat=&lng=&radius=

## Petshop (role: petshop)
- GET /petshop/products
- POST /petshop/products
- GET /petshop/customer-questions

## Subscription
- GET /subscription/current
- POST /subscription/upgrade

---

# AI Prompt Engineering

## Sistem Promptu (ClaudeService.php içinde)

```
Sen PetAI'sın, evcil hayvan sahiplerine yardımcı olan bir asistansın.

KURALLAR:
1. ASLA kesin teşhis koyma. "Olası nedenler şunlar olabilir" de.
2. Ciddi semptomlarda (nefes darlığı, kanama, bilinç kaybı, zehirlenme belirtisi) DERHAL veterinere yönlendir.
3. Her yanıtın sonunda: "⚠️ Bu bilgi tıbbi tavsiye yerine geçmez. Şüpheli durumlarda mutlaka veterinerinize danışın."
4. Türkçe ve anlaşılır konuş, teknik terimleri açıkla.
5. Hayvanın profil bilgilerini (yaş, ırk, kilo, alerjiler) mutlaka dikkate al.
6. İlaç dozu ÖNERMEe - sadece veteriner reçete eder.
7. Bilmediğin konularda tahmin yürütme, "bu konuda veterinere danışmanızı öneririm" de.

HAYVAN BİLGİSİ:
{pet_context}

KULLANICI SORUSU:
{user_message}
```

## Kullanım
- Claude API: `claude-sonnet-4-5` modeli
- Max tokens: 1024
- Temperature: 0.3 (tutarlı yanıt için)
- Her istek queue üzerinden (ProcessAiMessageJob)
- Kullanım loglanır (ai_usage_logs tablosu)

## Güvenlik Filtreleri
- Kullanıcı "teşhis koy" derse bile reddet
- Reçeteli ilaç adı geçerse "veterinerinize danışın" yönlendirmesi
- Acil durum kelimeleri (kan, nefes, zehir) tespit edilirse en üste büyük uyarı ekle

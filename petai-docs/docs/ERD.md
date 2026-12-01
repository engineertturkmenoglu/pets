# PetAI - Database Schema (MySQL 8.0)

## Tablolar

### users
id, name, email, password, phone, role (ENUM: owner/petshop/admin), subscription_tier (free/premium), email_verified_at, timestamps

### pets
id, user_id (FK), name, species (ENUM: dog/cat/bird/rodent/reptile/fish), breed, birth_date, gender, weight_kg, is_neutered (bool), allergies (JSON), current_medications (JSON), photo_url, notes (TEXT), timestamps

### conversations
id, user_id (FK), pet_id (FK nullable), title, last_message_at, timestamps

### messages
id, conversation_id (FK), role (ENUM: user/assistant/system), content (LONGTEXT), image_url (nullable), tokens_used (int), model_used (varchar), created_at

### vaccinations
id, pet_id (FK), vaccine_name, administered_date, next_due_date, veterinarian_name, notes, timestamps

### reminders
id, user_id (FK), pet_id (FK), type (ENUM: vaccination/medication/checkup/grooming), title, due_date, is_sent (bool), is_completed (bool), timestamps

### veterinarians
id, name, address, latitude, longitude, phone, google_place_id, rating, timestamps

### products (petshop için)
id, petshop_user_id (FK), name, category, species_target, price, stock, description, image_url, timestamps

### subscriptions
id, user_id (FK), plan (free/premium/petshop), starts_at, ends_at, payment_provider, status, timestamps

### ai_usage_logs
id, user_id (FK), conversation_id, tokens_input, tokens_output, cost_cents, created_at

## İlişkiler
- User hasMany Pets, Conversations, Reminders
- Pet belongsTo User, hasMany Vaccinations, Reminders, Conversations
- Conversation belongsTo User, Pet; hasMany Messages
- Product belongsTo User (petshop role)

## İndeksler
- pets: user_id, species
- messages: conversation_id, created_at
- reminders: user_id, due_date, is_sent
- vaccinations: pet_id, next_due_date

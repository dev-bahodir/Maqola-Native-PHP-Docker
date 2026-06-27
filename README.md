# Maqolalar boshqaruvi

## Loyiha haqida

Bu loyiha PHP 8 va MySQL yordamida yaratilgan oddiy maqolalar boshqaruv tizimi.

Mavjud funksiyalar:

* Maqola qo'shish
* Maqolalarni ko'rish
* Maqola nomi bo'yicha qidirish
* Maqolani o'chirish
* SQL Injection himoyasi (PDO Prepared Statements)
* XSS himoyasi (htmlspecialchars)

## Talablar

* Docker
* Docker Compose

## O'rnatish

Loyiha papkasida quyidagi buyruqni ishga tushiring:

```bash
docker compose up -d --build
```

Brauzerda quyidagi manzilni oching:

```
http://localhost:8081
```

## Ma'lumotlar bazasi

Database nomi:

```
article_app
```

Jadval yaratish uchun:

```
database/articles.sql
```

faylidan foydalaning.

## Loyiha tuzilishi

```
app/
database/
docker/
public/
README.md
docker-compose.yml
```
# Maqola-Native-PHP-Docker

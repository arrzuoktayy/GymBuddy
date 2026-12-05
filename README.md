
# GymBuddy

GymBuddy, PHP kullanılarak geliştirilmiş bir
antrenman planlama ve ilan yönetimi projesidir.

## Projenin Özellikleri

- Kullanıcı kayıt sistemi
- Kullanıcı giriş ve çıkış sistemi
- Antrenman ilanı oluşturma
- İlan listeleme
- İlan düzenleme
- İlan silme
- Şehir ve ilçe filtreleme
- Tarih ve saat filtreleme
- Antrenman bölgesi filtreleme
- Temsili spor salonlarının haritada gösterilmesi
- Mobil uyumlu arayüz

## Kullanılan Teknolojiler

- PHP
- HTML5
- CSS3
- JavaScript
- JSON
- REST API
- Fetch API
- Leaflet.js
- OpenStreetMap
- XAMPP

## Kurulum

1. XAMPP programını kurun.
2. GymBuddy klasörünü htdocs içerisine yerleştirin.
3. Apache sunucusunu başlatın.
4. data klasöründe users.json ve listings.json
   dosyalarını oluşturun.
5. Her iki JSON dosyasının içerisine [] yazın.
6. Apache için gerekli dosya izinlerini ayarlayın.
7. Tarayıcıdan aşağıdaki adresi açın.

http://localhost/GymBuddy/public/index.php

## Veri Yönetimi

Veritabanı yerine JSON dosyaları kullanılmıştır.
Kullanıcı şifreleri password_hash fonksiyonu
ile güvenli şekilde özetlenmektedir.

## API Sistemi

PHP ile geliştirilen yerel REST API,
örnek ilanları JSON formatında döndürmektedir.
JavaScript Fetch API ile bu veriler alınarak
ekranda gösterilmektedir.

## Harita Sistemi

Leaflet.js ve OpenStreetMap kullanılmıştır.
Spor salonu isimleri ve işaretleri temsilidir.
Harici spor salonu sorgulama servisi kullanılmamaktadır.

## Projenin Amacı

PHP, JSON, REST API, JavaScript ve web tasarımı
konularında edinilen bilgilerin uygulamalı bir
proje üzerinde birleştirilmesidir.

Bu proje eğitim amacıyla geliştirilmiştir.

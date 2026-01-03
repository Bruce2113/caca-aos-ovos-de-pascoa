# Caça aos Ovos de Páscoa — Projeto Completo (código base)

Pastas:
- backend/ (Node.js + Express + MongoDB/Mongoose)
- admin-php/ (Painel Master/Sub-Master em PHP — páginas base para integração)
- app-jogador-pwa/ (PWA do jogador em JS puro, com modal de permissão de localização)

## Rodar backend
cd backend
npm install
cp .env.example .env
npm run dev

## Rodar painel PHP
Aponte seu servidor web (Apache/Nginx) para a pasta admin-php/

## Rodar PWA
Sirva a pasta app-jogador-pwa/ via servidor web (recomendado HTTPS para geolocalização)
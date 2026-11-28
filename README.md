# Arkiva Edu · Interactive English AI Learning E-Magazine

An interactive English Digital E-Magazine library built to learn **Artificial Intelligence** concepts, technical English vocabulary, verified research infographics, and critical digital literacy.

## Features

- **4 Complete 5-Page AI Magazine Editions (20 Interactive Pages):**
  1. **Issue 01 · How AI Actually Works:** Tokens, Neural Networks, Self-Attention, and the 2017 Transformer breakthrough.
  2. **Issue 02 · How AI Helps Students Learn:** 24/7 formative tutoring, Bloom's 2 Sigma benchmark, UNESCO guidance, and Pew Research teen surveys.
  3. **Issue 03 · English Prompt Engineering:** Zero-Shot, Few-Shot, Chain-of-Thought, and the R-C-T-C prompt structure.
  4. **Issue 04 · AI Ethics & Future Tech Careers:** Algorithmic bias, deepfake safety, data privacy, and World Economic Forum 2025 workforce projections.
- **Gooey Metaball Liquid Navbar & Seamless Issue Switching:** WebGL metaball indicator with CSS fallback, icon micro-animations, and client-side content swapping without page reload.
- **Interactive Comprehension Quiz & PNG Reader Award:** 4-question quiz per issue that unlocks a custom `1600x1120` downloadable PNG certificate rendered via HTML5 Canvas.
- **Draggable 5-Card Preview Carousel, Print-to-PDF, Dark/Light Theme & Bilingual UI (`EN / ID`).**

## Tech Stack

- **Backend:** Laravel 13, PHP 8.4+, Livewire 4, Filament 5 (`/admin`), PostgreSQL 16
- **Frontend:** Blade, Alpine.js, Tailwind CSS 4, Vite, WebGL / HTML5 Canvas

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
docker compose up -d
php artisan migrate --seed
npm run build
php artisan serve --port=8088
```

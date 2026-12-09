# GearUp

GearUp ir auto sludinājumu portāls, izstrādāts ar Laravel. Lietotāji var pārlūkot un filtrēt sludinājumus, reģistrēties, pievienot savus sludinājumus ar bildēm, saglabāt iecienītos, saņemt paziņojumus par jauniem atbilstošiem sludinājumiem un apskatīt līdzīgus piedāvājumus.

## Funkcijas
- Sludinājumu saraksts ar filtriem (marka, gads, cena, degviela, nobraukums u.c.)
- Lietotāja reģistrācija/pieteikšanās (Laravel Breeze)
- Sludinājumu izveide, rediģēšana, dzēšana un manu sludinājumi
- Attēlu augšupielāde sludinājumiem
- Saglabātie sludinājumi
- Meklēšanas brīdinājumi (car alerts) un paziņojumi
- Līdzīgie sludinājumi un lietotāja profils

## Tehnoloģijas
- PHP 8.2+, Laravel 12
- MySQL (XAMPP)
- Vite, Tailwind CSS, Alpine.js

## Uzstādīšana (XAMPP + MySQL)

### 1. Prasības
- PHP 8.2+
- Composer
- Node.js + npm
- XAMPP (Apache un MySQL)

### 2. Projekta sagatavošana
Atver termināli projekta mapē:

```bash
composer install
npm install
```

Izveido `.env` failu (ja tā nav):

```bash
copy .env.example .env
```

### 3. Datubāze
1. XAMPP Control Panel ieslēdz **Apache** un **MySQL**.
2. Atver `http://localhost/phpmyadmin` un izveido datubāzi, piemēram, `gearup`.
3. Pārbaudi `.env` iestatījumus:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gearup
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Laravel inicializācija

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

(Neobligāti) Ja vēlies izmēģināt seedotus datus:

```bash
php artisan db:seed
```
Piezīme: ja seed fails, pietiek ar migrācijām un manuālu reģistrāciju.

### 5. Palaišana
Vienkāršākais variants (divi termināļi):

```bash
php artisan serve
```

```bash
npm run dev
```

Tad atver: `http://127.0.0.1:8000`

Alternatīva (ja ir uzstādīts `concurrently` no npm):

```bash
composer run dev
```

## Ātrā uzstādīšana
Projektā ir arī komanda:

```bash
composer run setup
```

Tā veic install, `.env` kopēšanu, key ģenerēšanu, migrācijas un frontend build.

## Piezīmes
- Ja attēli nerādās, pārliecinies, ka izpildīts `php artisan storage:link`.
- Noklusējuma Laravel README saturs aizstāts ar projekta README.

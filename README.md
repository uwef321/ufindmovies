# Ufindmovies

A film finder set out like a festival timetable. Filter the listings, or finish one sentence about your mood and get three picks.

Built with Laravel, Blade and Tailwind CSS.

## What it does

- Filter films and shows by genre, year, rating and length
- Search with suggestions as you type
- Get three picks from the mood finder, each with a reason
- Look up people and their films
- Save titles in your browser, with no account

## Run it

You need PHP 8.3 or newer, Composer and Node.js.

```
composer run setup
php artisan serve
```

Open http://localhost:8000.

It starts with made-up films and shows. To show real ones, put a TMDB read access token in `TMDB_TOKEN` in `.env`.

## Tests

```
composer test
```

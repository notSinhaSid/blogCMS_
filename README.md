# BlogCMS

A multi-author blog CMS built with PHP and MySQL.

**Live site: [blogprojectcms.freepage.cc](https://blogprojectcms.freepage.cc)**

![BlogCMS homepage](docs/screenshots/home.png)

## Screenshots

| Article page | Dark mode | Mobile |
| --- | --- | --- |
| <img src="docs/screenshots/article.png" alt="Article page" width="400"> | <img src="docs/screenshots/dark-mode.png" alt="Blogs page in dark mode" width="400"> | <img src="docs/screenshots/mobile.png" alt="Homepage on mobile" width="200"> |

## Features

**Readers**
- Magazine-style homepage with a featured story, top stories and latest posts
- Browse by topic or by writer, and search posts by title, excerpt, author or topic
- Article pages with reading time, reading progress bar, share links and related posts
- Light and dark mode

**Authors**
- Register, sign in and write posts with a rich text editor
- Upload thumbnails and in-post images
- Edit posts and track their review status

**Admins**
- Approve or reject submitted posts before they go live
- Manage categories
- View all authors with their post stats

## Tech stack

- PHP 8 with PDO
- MySQL
- Bootstrap 5 and Bootstrap Icons
- Fonts: Fraunces, Inter and Source Serif 4 (Google Fonts)

## Running locally

1. Create a MySQL database and set its name and login in `config/config.php`.
2. Start PHP's built-in server from the project folder:

   ```bash
   php -S localhost:8000
   ```

3. Open [http://localhost:8000](http://localhost:8000).

## Project structure

| Folder | Contents |
| --- | --- |
| `frontend/` | Public pages: home, posts, topics, writers, search |
| `author/` | Author dashboard and post editor |
| `admin/` | Admin dashboard and review queue |
| `auth/` | Login, registration and logout |
| `models/` | Database models for blogs, categories and users |
| `controllers/` | Form and upload handlers |
| `includes/` | Shared headers, footers and partials |
| `assets/` | CSS, JavaScript, images and uploads |

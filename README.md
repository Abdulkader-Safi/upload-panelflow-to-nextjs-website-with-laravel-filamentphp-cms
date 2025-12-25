# PanelFlow Presentation Manager

A full-stack web application for managing and displaying interactive HTML presentations.

## About

This project allows you to use [PaneFlow.com](https://paneflow.com) presentations in your own application. When you export your presentation from PaneFlow as HTML, you can upload it to the backend, and it will be displayed in the frontend.

## Tech Stack

**Backend:**
- Laravel 12 with Filament v4 (Admin Panel)
- PHP 8.2
- SQLite

**Frontend:**
- Next.js 16 with React 19
- TypeScript
- Tailwind CSS v4

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js / Bun
- SQLite

### Backend Setup

```bash
cd backend
composer setup
npm run dev
```

The backend runs on `http://localhost:8000`

### Frontend Setup

```bash
cd frontend
npm install
npm run dev
```

The frontend runs on `http://localhost:3000`

## Usage

### 1. Export from PaneFlow

Export your presentation from [paneflow.com](https://paneflow.com) as HTML. This will give you a folder containing:
- `index.html` - Main presentation file
- `paneflow.min.css` - Styles
- `paneflow.min.js` - Presentation logic
- Additional JS files (if using 3D models, etc.)

### 2. Upload to Admin Panel

1. Go to `http://localhost:8000/admin`
2. Navigate to **Slideshows**
3. Click **Create**
4. Fill in the details:
   - **Name**: Your presentation title
   - **Slug**: URL-friendly identifier
   - **HTML File**: Upload `index.html`
   - **CSS Files**: Upload `paneflow.min.css`
   - **JS Files**: Upload all `.js` files
5. Save

### 3. View in Frontend

Visit `http://localhost:3000/presentations` to see all uploaded presentations. Click on any presentation to view it in fullscreen mode.

## Project Structure

```
test_panelflow/
├── backend/                # Laravel API + Admin Panel
│   ├── app/
│   │   ├── Models/        # Slideshow model
│   │   ├── Http/          # Controllers & middleware
│   │   └── Filament/      # Admin panel resources
│   ├── routes/
│   │   ├── api.php        # API endpoints
│   │   └── web.php        # Web routes
│   └── storage/           # Uploaded presentations
│
└── frontend/              # Next.js application
    ├── app/
    │   ├── presentations/ # Presentation pages
    │   └── page.tsx       # Home page
    ├── components/        # React components
    └── lib/               # API client
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/slideshows` | List all active presentations |
| GET | `/api/slideshows/{slug}` | Get presentation details |
| GET | `/slideshow/{slug}/preview` | Render presentation HTML |

## Features

- Admin panel for managing presentations
- File upload for HTML, CSS, and JS files
- Responsive presentation grid
- Fullscreen viewing mode
- Active/inactive toggle for presentations

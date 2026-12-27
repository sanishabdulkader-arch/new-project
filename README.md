# Online Student Registration Form

A clean, responsive Student Registration Form built with **HTML5, CSS3, JavaScript, jQuery, and PHP 8** (no frameworks, no database).

## Features
- **Client-side validation** with jQuery and per-field error messages.
- **AJAX submission** using `FormData` (no full page reload).
- **Server-side PHP 8 validation** with `htmlspecialchars()` XSS escaping.
- **Real image verification** (`finfo` + `getimagesize`) for JPG/PNG passport photos up to 2 MB, displayed via Base64 data URI without permanent disk storage.
- **Registration Summary** with unique reference number, timestamp, **Print Summary** button (with `@media print` CSS), and **New Registration** button.
- **Docker-ready** for deployment on Render.

---

## Run Locally

### Option 1: PHP Built-in Server
1. Make sure **PHP 8+** is installed (`php -v`).
2. Open a terminal in the project folder and run:
   ```bash
   php -S localhost:8000
   ```
3. Open [http://localhost:8000](http://localhost:8000) in your browser.

### Option 2: Docker
1. Build the Docker image:
   ```bash
   docker build -t student-registration .
   ```
2. Run the container (defaults to port `10000`):
   ```bash
   docker run -p 10000:10000 student-registration
   ```
3. Open [http://localhost:10000](http://localhost:10000) in your browser.

---

## Deploy to Render (Free Docker Web Service)

1. **Push to GitHub**:
   - Create a new repository on GitHub.
   - Commit and push all project files (`index.php`, `process.php`, `css/`, `js/`, `Dockerfile`, `.dockerignore`, `README.md`).
2. **Create a Web Service on Render**:
   - Log in to [Render](https://render.com) and click **New +** -> **Web Service**.
   - Connect your GitHub account and select your repository.
3. **Configure the Service**:
   - **Language / Runtime**: Select **Docker**.
   - **Branch**: `main` (or your default branch).
   - **Instance Type**: Select **Free**.
   - Render automatically sets the `PORT` environment variable (and our `Dockerfile` listens on `$PORT`, defaulting to `10000`).
4. **Deploy**:
   - Click **Create Web Service**.
   - Wait for the Docker build to finish, then open the generated `*.onrender.com` URL.

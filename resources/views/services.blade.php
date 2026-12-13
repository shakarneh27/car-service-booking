
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101114">
    <title>MOTORIX | Car Service Center</title>

    <style>
        :root {
            --bg: #101114;
            --card: #191b20;
            --surface: #22252b;
            --primary: #ff6b26;
            --text: #f5f5f5;
            --muted: #a0a4ae;
            --border: #30333a;
            --green: #42d392;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        button, input, select {
            font: inherit;
        }

        button, a, input, select {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1200px, 90%);
            margin: auto;
        }

        /* Navigation */

        header {
            border-bottom: 1px solid var(--border);
            background: rgba(16, 17, 20, .95);
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(15px);
        }

        nav {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary);
            color: #101114;
            display: grid;
            place-items: center;
            font-size: 23px;
            font-style: italic;
        }

        .logo span:last-child {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            color: var(--muted);
            font-size: 14px;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a0a4ae;
        }

        .online .status-dot {
            background: var(--green);
            box-shadow: 0 0 12px var(--green);
        }

        .offline .status-dot {
            background: #ff6262;
        }

        /* Hero */

        .hero {
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border);
            background:
                radial-gradient(ellipse at 85% 50%,
                rgba(255,107,38,.13), transparent 48%),
                linear-gradient(120deg, #101114, #1b1d23);
        }

        .hero-content {
            min-height: 460px;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            align-items: center;
            gap: 40px;
            padding: 70px 0;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 78px);
            line-height: 1.05;
            letter-spacing: -3px;
            margin: 22px 0;
            font-weight: 900;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            color: var(--muted);
            max-width: 500px;
            font-size: 17px;
            margin-bottom: 32px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 14px 24px;
            background: var(--primary);
            border: 0;
            border-radius: 8px;
            color: #101114;
            font-weight: 800;
            cursor: pointer;
            transition: .25s;
        }

        .primary-btn:hover {
            background: #ff8a52;
            transform: translateY(-2px);
        }

        .hero-visual {
            display: grid;
            place-items: center;
            position: relative;
        }

        .hero-visual svg {
            width: 100%;
            max-width: 450px;
            filter: drop-shadow(0 0 25px rgba(255,107,38,.12));
        }

        /* Statistics */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border-bottom: 1px solid var(--border);
        }

        .stat {
            padding: 28px 20px;
            border-right: 1px solid var(--border);
            text-align: center;
        }

        .stat:last-child {
            border-right: none;
        }

        .stat h2 {
            color: var(--primary);
            font-size: 32px;
            line-height: 1.4;
        }

        .stat p {
            color: var(--muted);
            font-size: 13px;
        }

        /* Services */

        .services-section {
            padding: 75px 0 90px;
            scroll-margin-top: 75px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-heading h2 {
            font-size: clamp(30px, 4vw, 44px);
            letter-spacing: -1px;
            margin: 8px 0;
        }

        .section-heading p {
            color: var(--muted);
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0 16px;
        }

        .search-box svg {
            flex-shrink: 0;
            color: var(--muted);
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            padding: 15px 0;
            color: var(--text);
            background: transparent;
            border: none;
        }

        select {
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: 12px 20px;
            cursor: pointer;
        }

        #resultCount {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .service-card {
            position: relative;
            overflow: hidden;
            padding: 28px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: transform .25s, border-color .25s;
            display: flex;
            flex-direction: column;
            min-height: 250px;
        }

        .service-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 25px;
        }

        .service-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(255,107,38,.1);
            color: var(--primary);
            font-size: 29px;
        }

        .category {
            font-size: 11px;
            letter-spacing: .5px;
            color: var(--muted);
            padding: 5px 10px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
        }

        .service-card h3 {
            font-size: 23px;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .service-id {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 20px;
            margin-top: auto;
            border-top: 1px solid var(--border);
        }

        .price-label {
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .price {
            color: var(--text);
            font-size: 25px;
            font-weight: 800;
        }

        .details-btn {
            padding: 10px 15px;
            background: transparent;
            border: 1px solid var(--primary);
            border-radius: 7px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .details-btn:hover {
            background: var(--primary);
            color: #101114;
        }

        /* Loading & error */

        .message {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px 25px;
            color: var(--muted);
            border: 1px dashed var(--border);
            border-radius: 14px;
        }

        .message button {
            margin-top: 15px;
        }

        .spinner {
            width: 32px;
            height: 32px;
            margin: 0 auto 15px;
            border: 3px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Service details dialog */

        dialog {
            width: min(540px, 92vw);
            max-height: 90vh;
            overflow: auto;
            margin: auto;
            background: var(--card);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
        }

        dialog::backdrop {
            background: rgba(0,0,0,.8);
            backdrop-filter: blur(6px);
        }

        .dialog-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .close-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            cursor: pointer;
            font-size: 23px;
        }

        #detailName {
            font-size: 30px;
            line-height: 1.2;
            margin: 18px 0 12px;
        }

        #detailDescription {
            color: var(--muted);
            margin-bottom: 25px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 22px;
        }

        .detail-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
        }

        .detail-item small {
            display: block;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .detail-item strong {
            font-size: 18px;
        }

        .available {
            color: var(--green);
        }

        .unavailable {
            color: #ff6262;
        }

        .timestamps {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 20px;
        }

        .full-width {
            width: 100%;
        }

        /* Footer */

        footer {
            border-top: 1px solid var(--border);
            padding: 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            color: var(--muted);
            font-size: 13px;
        }

        /* Responsive design */

        @media (max-width: 950px) {
            .services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 650px) {
            .hero-content {
                grid-template-columns: 1fr;
                padding: 45px 0;
                gap: 20px;
            }

            .hero-visual svg {
                max-width: 270px;
            }

            .hero h1 {
                letter-spacing: -2px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .filters {
                flex-direction: column;
            }

            .stat {
                padding: 20px 8px;
            }

            .stat h2 {
                font-size: 25px;
            }

            .stat p {
                font-size: 11px;
            }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .logo {
                font-size: 19px;
                gap: 8px;
            }

            .system-status {
                font-size: 10px;
            }

            dialog {
                padding: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body id="home">

    <!-- Navigation -->

    <header>
        <nav class="container">

            <a href="#home" class="logo">
                <span class="logo-icon">M</span>
                <div>MOTOR<span>IX</span></div>
            </a>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#services">Our Services</a>
                <a href="/api/services" target="_blank" rel="noopener">
                    API
                </a>
            </div>

            <div class="system-status" id="systemStatus" role="status">
                <span class="status-dot"></span>
                <span id="connectionText">Connecting...</span>
            </div>

        </nav>
    </header>

    <!-- Hero Section -->

    <section class="hero">

        <div class="container hero-content">

            <div>
                <div class="eyebrow">
                    Automotive Care / Service Center
                </div>

                <h1>
                    KEEP YOUR<br>
                    ENGINE <span>ALIVE.</span>
                </h1>

                <p>
                    Explore professional automotive maintenance
                    and repair services. Find the right service
                    for your vehicle, compare prices, and discover
                    every detail in one place.
                </p>

                <a href="#services" class="primary-btn">
                    Explore Services &#8594;
                </a>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <svg viewBox="0 0 400 360" fill="none">

                    <circle cx="200" cy="180" r="150"
                        stroke="#34363d" stroke-width="1"
                        stroke-dasharray="3 7"/>

                    <circle cx="200" cy="180" r="132"
                        stroke="#30333a" stroke-width="18"/>

                    <path d="M90 250 A132 132 0 1 1 310 250"
                        stroke="#ff6b26"
                        stroke-width="7"
                        stroke-linecap="round"/>

                    <circle cx="200" cy="180" r="103"
                        stroke="#40434a"/>

                    <g stroke="#a0a4ae" stroke-width="3">
                        <path d="M110 246 L123 237"/>
                        <path d="M89 180 H105"/>
                        <path d="M110 114 L123 123"/>
                        <path d="M150 84 L157 98"/>
                        <path d="M200 69 V85"/>
                        <path d="M250 84 L243 98"/>
                        <path d="M290 114 L277 123"/>
                        <path d="M311 180 H295"/>
                        <path d="M290 246 L277 237"/>
                    </g>

                    <path d="M200 180 L271 102 L210 188 Z"
                        fill="#ff6b26"/>

                    <circle cx="200" cy="180" r="12"
                        fill="#ff6b26"/>

                    <circle cx="200" cy="180" r="5"
                        fill="#101114"/>

                    <text x="200" y="235"
                        text-anchor="middle"
                        fill="#f5f5f5"
                        font-size="24"
                        font-weight="bold"
                        letter-spacing="5">MOTORIX</text>

                    <text x="200" y="258"
                        text-anchor="middle"
                        fill="#a0a4ae"
                        font-size="9"
                        letter-spacing="3">AUTOMOTIVE CARE</text>

                </svg>
            </div>

        </div>
    </section>

    <!-- Dynamic Statistics -->

    <div class="container stats">

        <div class="stat">
            <h2 id="totalServices">--</h2>
            <p>Total Services</p>
        </div>

        <div class="stat">
            <h2 id="totalCategories">--</h2>
            <p>Service Categories</p>
        </div>

        <div class="stat">
            <h2 id="minPrice">--</h2>
            <p>Starting Price</p>
        </div>

    </div>

    <!-- Services -->

    <main class="container services-section" id="services">

        <div class="section-heading">
            <div>
                <div class="eyebrow">Our Expertise</div>
                <h2>Professional Car Services</h2>
                <p>Find the maintenance your vehicle needs.</p>
            </div>
        </div>

        <div class="filters">

            <div class="search-box">

                <svg width="20" height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true">

                    <circle cx="10" cy="10" r="7"/>
                    <path d="M15 15 L21 21"/>

                </svg>

                <input
                    type="search"
                    id="searchInput"
                    aria-label="Search services"
                    placeholder="Search for a service..."
                >
            </div>

            <select id="categoryFilter" aria-label="Filter by category">
                <option value="">All Categories</option>
            </select>

        </div>

        <p id="resultCount" aria-live="polite"></p>

        <div class="services-grid" id="servicesGrid"></div>

    </main>

    <!-- Reusable Service Card -->

    <template id="serviceTemplate">

        <article class="service-card">

            <div class="card-top">
                <div class="service-icon" aria-hidden="true"></div>
                <span class="category"></span>
            </div>

            <h3 class="service-name"></h3>
            <p class="service-id"></p>

            <div class="card-bottom">

                <div>
                    <div class="price-label">Service Price</div>
                    <div class="price"></div>
                </div>

                <button type="button" class="details-btn">
                    View Details &#8594;
                </button>

            </div>

        </article>

    </template>

    <!-- Service Details Dialog -->

    <dialog id="detailsDialog" aria-labelledby="dialogTitle">

        <div class="dialog-top">
            <span id="dialogTitle" class="eyebrow">Service Information</span>

            <button class="close-btn" id="closeDialog"
                    type="button" aria-label="Close details">
                &times;
            </button>
        </div>

        <div id="detailsState" role="status"></div>

        <div id="detailsContent" hidden>

            <div class="service-icon" id="detailIcon"></div>

            <h2 id="detailName"></h2>

            <p id="detailDescription"></p>

            <div class="detail-grid">

                <div class="detail-item">
                    <small>Service Price</small>
                    <strong id="detailPrice"></strong>
                </div>

                <div class="detail-item">
                    <small>Estimated Duration</small>
                    <strong id="detailDuration"></strong>
                </div>

                <div class="detail-item">
                    <small>Category</small>
                    <strong id="detailCategory"></strong>
                </div>

                <div class="detail-item">
                    <small>Availability</small>
                    <strong id="detailAvailability"></strong>
                </div>

            </div>

            <div class="timestamps">
                <div id="detailCreated"></div>
                <div id="detailUpdated"></div>
            </div>

            <button class="primary-btn full-width"
                    id="backToServices" type="button">
                Back to Services
            </button>

        </div>

    </dialog>

    <!-- Footer -->

    <footer>
        <div class="container footer-content">

            <div>
                <strong style="color:#fff">MOTORIX</strong>
                <p>Car Service Booking System</p>
            </div>

            <div>Laravel &bull; MySQL &bull; REST API</div>

            <div>Web Development II &copy; 2026</div>

        </div>
    </footer>

    <script>

        const API_URL = '/api/services';

        let services = [];
        let listReady = false;
        let detailController = null;

        const byId = id => document.getElementById(id);

        const grid = byId('servicesGrid');
        const searchInput = byId('searchInput');
        const categoryFilter = byId('categoryFilter');
        const dialog = byId('detailsDialog');

        const priceFormatter = new Intl.NumberFormat('en-IL', {
            style: 'currency',
            currency: 'ILS',
            maximumFractionDigits: 2
        });

        function formatPrice(price) {
            return priceFormatter.format(Number(price));
        }

        function serviceIcon(service) {

            const name = String(service.name).toLowerCase();

            if (name.includes('oil')) return '🛢️';
            if (name.includes('brake')) return '⚙️';
            if (name.includes('engine')) return '🔧';
            if (name.includes('tire')) return '🛞';
            if (name.includes('battery')) return '🔋';

            return '🛠️';
        }

        function setStatus(online) {

            const status = byId('systemStatus');

            status.classList.toggle('online', online);
            status.classList.toggle('offline', !online);

            byId('connectionText').textContent =
                online ? 'API Connected' : 'API Unavailable';
        }

        function showMessage(target, text, loading = false, retry = null) {

            const box = document.createElement('div');
            box.className = 'message';

            if (loading) {
                const spinner = document.createElement('div');
                spinner.className = 'spinner';
                box.appendChild(spinner);
            }

            const paragraph = document.createElement('p');
            paragraph.textContent = text;
            box.appendChild(paragraph);

            if (retry) {
                const button = document.createElement('button');
                button.className = 'details-btn';
                button.textContent = 'Try Again';
                button.addEventListener('click', retry);
                box.appendChild(button);
            }

            target.replaceChildren(box);
        }

        // API 1: Retrieve all services

        async function loadServices() {

            listReady = false;

            byId('resultCount').textContent = '';

            showMessage(grid, 'Loading services...', true);

            try {

                const response = await fetch(API_URL, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const data = await response.json();

                if (!Array.isArray(data)) {
                    throw new Error('Invalid API response');
                }

                services = data;

                listReady = true;

                setStatus(true);

                updateStatistics();
                loadCategories();
                filterServices();

            } catch (error) {

                setStatus(false);

                byId('totalServices').textContent = '--';
                byId('totalCategories').textContent = '--';
                byId('minPrice').textContent = '--';

                showMessage(
                    grid,
                    'Unable to load services. Check your Laravel server.',
                    false,
                    loadServices
                );

                console.error(error);
            }
        }

        function updateStatistics() {

            const categories = new Set(
                services.map(service => service.category)
            );

            byId('totalServices').textContent = services.length;
            byId('totalCategories').textContent = categories.size;

            const prices = services
                .map(service => Number(service.price))
                .filter(Number.isFinite);

            byId('minPrice').textContent = prices.length
                ? formatPrice(Math.min(...prices))
                : '--';
        }

        function loadCategories() {

            const selected = categoryFilter.value;

            const categories = [...new Set(
                services.map(service => service.category)
            )].sort();

            categoryFilter.replaceChildren(
                new Option('All Categories', '')
            );

            categories.forEach(category => {
                categoryFilter.add(
                    new Option(category, category)
                );
            });

            if (categories.includes(selected)) {
                categoryFilter.value = selected;
            }
        }

        function filterServices() {

            if (!listReady) return;

            const search = searchInput.value.trim().toLowerCase();
            const category = categoryFilter.value;

            const filtered = services.filter(service => {

                const matchesSearch =
                    service.name.toLowerCase().includes(search) ||
                    service.category.toLowerCase().includes(search);

                const matchesCategory =
                    !category || service.category === category;

                return matchesSearch && matchesCategory;
            });

            renderServices(filtered);
        }

        function renderServices(items) {

            grid.replaceChildren();

            byId('resultCount').textContent =
                `Showing ${items.length} of ${services.length} services`;

            if (items.length === 0) {

                showMessage(
                    grid,
                    'No services match your search.'
                );

                return;
            }

            const template = byId('serviceTemplate');

            items.forEach(service => {

                const card = template.content.cloneNode(true);

                card.querySelector('.service-icon').textContent =
                    serviceIcon(service);

                card.querySelector('.service-name').textContent =
                    service.name;

                card.querySelector('.category').textContent =
                    service.category;

                card.querySelector('.service-id').textContent =
                    'SERVICE #' + String(service.id).padStart(3, '0');

                card.querySelector('.price').textContent =
                    formatPrice(service.price);

                const detailsButton = card.querySelector('.details-btn');

                detailsButton.setAttribute(
                    'aria-label',
                    'View details for ' + service.name
                );

                detailsButton.addEventListener('click', () => {
                    showServiceDetails(service.id);
                });

                grid.appendChild(card);
            });
        }

        // API 2: Retrieve a particular service

        async function showServiceDetails(id) {

            if (detailController) {
                detailController.abort();
            }

            const controller = new AbortController();
            detailController = controller;

            if (!dialog.open) {
                dialog.showModal();
            }

            byId('detailsContent').hidden = true;

            showMessage(
                byId('detailsState'),
                'Loading service details...',
                true
            );

            try {

                const response = await fetch(
                    API_URL + '/' + encodeURIComponent(id),
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (response.status === 404) {
                    throw new Error('Service not found.');
                }

                if (!response.ok) {
                    throw new Error('Unable to load service details.');
                }

                const service = await response.json();

                if (controller.signal.aborted) return;

                byId('detailIcon').textContent = serviceIcon(service);
                byId('detailName').textContent = service.name;

                byId('detailDescription').textContent =
                    service.description;

                byId('detailPrice').textContent =
                    formatPrice(service.price);

                byId('detailDuration').textContent =
                    service.duration + ' minutes';

                byId('detailCategory').textContent =
                    service.category;

                const availability = byId('detailAvailability');

                availability.textContent =
                    service.is_available ? 'Available' : 'Unavailable';

                availability.className =
                    service.is_available ? 'available' : 'unavailable';

                byId('detailCreated').textContent =
                    'Created: ' + formatDate(service.created_at);

                byId('detailUpdated').textContent =
                    'Updated: ' + formatDate(service.updated_at);

                byId('detailsState').replaceChildren();

                byId('detailsContent').hidden = false;

            } catch (error) {

                if (error.name === 'AbortError') return;

                showMessage(
                    byId('detailsState'),
                    error.message,
                    false,
                    () => showServiceDetails(id)
                );
            }
        }

        function formatDate(value) {

            if (!value) return 'Not recorded';

            const date = new Date(value);

            return Number.isNaN(date.getTime())
                ? 'Not recorded'
                : date.toLocaleString();
        }

        // Events

        searchInput.addEventListener('input', filterServices);

        categoryFilter.addEventListener('change', filterServices);

        byId('closeDialog').addEventListener('click', () => {
            dialog.close();
        });

        byId('backToServices').addEventListener('click', () => {
            dialog.close();
        });

        dialog.addEventListener('close', () => {
            if (detailController) {
                detailController.abort();
            }
        });

        // Initial API request

        loadServices();

    </script>

</body>
</html>

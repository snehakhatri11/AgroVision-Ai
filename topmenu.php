

<style>
/* ============================================
   TOPMENU.PHP - ADVANCED NAVIGATION
   Premium Glassmorphism + Micro-interactions
   ============================================ */

/* Import Google Fonts & Icons */
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');

/* STICKY NAVBAR WITH GLASS EFFECT */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 3rem;
    background: rgba(27, 67, 50, 0.92);
    backdrop-filter: blur(12px);
    color: white;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    font-family: 'Inter', sans-serif;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

/* SCROLLED STATE */
.navbar.scrolled {
    padding: 0.7rem 3rem;
    background: rgba(27, 67, 50, 0.98);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    border-bottom: 1px solid rgba(82, 183, 136, 0.3);
}

/* ANIMATED GRADIENT BORDER ON SCROLL */
.navbar.scrolled::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, 
        transparent, 
        #52b788, 
        #2d6a4f, 
        #52b788, 
        transparent);
    animation: borderSlide 2s linear infinite;
}

@keyframes borderSlide {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* LOGO SECTION */
.logo {
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.logo i {
    font-size: 1.8rem;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    animation: leafFloat 3s ease-in-out infinite;
}

@keyframes leafFloat {
    0%, 100% { transform: rotate(0deg) translateY(0px); }
    50% { transform: rotate(5deg) translateY(-3px); }
}

.logo span {
    background: linear-gradient(135deg, #ffffff, #c8e6c9);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    transition: all 0.3s ease;
}

.logo:hover {
    transform: scale(1.02);
}

.logo:hover span {
    background: linear-gradient(135deg, #52b788, #ffffff);
    background-clip: text;
    -webkit-background-clip: text;
}

/* NAV LINKS CONTAINER */
.nav-links {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

/* NAV LINK STYLES */
.nav-links a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    position: relative;
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-links a i {
    font-size: 1rem;
    transition: all 0.3s ease;
}

/* UNDERLINE ANIMATION */
.nav-links a::before {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #52b788, #c8e6c9);
    left: 50%;
    bottom: 0;
    transform: translateX(-50%);
    transition: width 0.3s ease;
    border-radius: 2px;
}

.nav-links a:hover::before {
    width: 80%;
}

.nav-links a:hover {
    color: white;
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
}

.nav-links a:hover i {
    transform: translateY(-2px) scale(1.1);
    color: #52b788;
}

/* ACTIVE LINK STATE */
.nav-links a.active {
    color: #52b788;
    background: rgba(82, 183, 136, 0.15);
}

.nav-links a.active::before {
    width: 80%;
    background: #52b788;
}

.nav-links a.active i {
    color: #52b788;
}

/* USER SECTION */
.user-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: rgba(255, 255, 255, 0.05);
    padding: 0.3rem 0.8rem;
    border-radius: 50px;
    backdrop-filter: blur(5px);
    transition: all 0.3s ease;
}

.user-section:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* WELCOME TEXT */
.user-section span {
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-section span {
    font-size: 0.9rem;
    font-weight: 700;      /* Changed from 500 to 700 (bold) */
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #ffffff;        /* Added white color */
}

@keyframes wave {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(15deg); }
    75% { transform: rotate(-10deg); }
}

/* BUTTON STYLES */
.btn {
    background: linear-gradient(135deg, #52b788, #2d6a4f);
    color: white;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn i {
    font-size: 0.9rem;
    transition: transform 0.3s ease;
}

.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn:hover::before {
    width: 200px;
    height: 200px;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(82, 183, 136, 0.4);
    background: linear-gradient(135deg, #2d6a4f, #1b4332);
}

.btn:hover i {
    transform: translateX(3px);
}

.btn:active {
    transform: translateY(0);
}

/* LOGOUT BUTTON VARIANT */
.btn-logout {
    background: linear-gradient(135deg, #dc3545, #c82333);
}

.btn-logout:hover {
    background: linear-gradient(135deg, #c82333, #a71d2a);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
}

/* MOBILE MENU BUTTON */
.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0.5rem;
    transition: all 0.3s ease;
}

.mobile-menu-btn:hover {
    transform: scale(1.1);
    color: #52b788;
}

/* MOBILE NAVIGATION */
@media (max-width: 968px) {
    .navbar {
        padding: 1rem 1.5rem;
    }

    .mobile-menu-btn {
        display: block;
    }

    .nav-links {
        position: fixed;
        top: 0;
        right: -100%;
        width: 280px;
        height: 100vh;
        background: rgba(27, 67, 50, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        justify-content: center;
        gap: 1.5rem;
        transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: -5px 0 30px rgba(0, 0, 0, 0.3);
        z-index: 1001;
    }

    .nav-links.active {
        right: 0;
    }

    .nav-links a {
        width: 80%;
        padding: 0.8rem 1rem;
        justify-content: center;
        font-size: 1.1rem;
    }

    .nav-links a::before {
        bottom: 5px;
    }

    /* Overlay for mobile menu */
    .menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1000;
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .menu-overlay.active {
        display: block;
    }

    .user-section {
        margin-left: auto;
        margin-right: 1rem;
    }
}

/* DESKTOP HOVER EFFECTS */
@media (min-width: 969px) {
    .navbar:hover {
        background: rgba(27, 67, 50, 0.96);
    }
}

/* RESPONSIVE ADJUSTMENTS */
@media (max-width: 580px) {
    .navbar {
        padding: 0.8rem 1rem;
    }

    .logo {
        font-size: 1.2rem;
    }

    .logo i {
        font-size: 1.4rem;
    }

    .user-section span {
        display: none;
    }

    .btn {
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { right: -100%; }
    to { right: 0; }
}

/* LOADING SKELETON FOR USER SECTION */
.user-section.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* TOOLTIP FOR ICONS */
.nav-links a {
    position: relative;
}

.nav-links a[data-tooltip]::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: -35px;
    left: 50%;
    transform: translateX(-50%) translateY(10px);
    background: #1b4332;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.7rem;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    pointer-events: none;
    z-index: 1002;
}

.nav-links a:hover[data-tooltip]::after {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}

/* SCROLLBAR FOR MOBILE MENU */
.nav-links::-webkit-scrollbar {
    width: 4px;
}

.nav-links::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.nav-links::-webkit-scrollbar-thumb {
    background: #52b788;
    border-radius: 2px;
}

/* PULSE ANIMATION FOR NOTIFICATION */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* CUSTOM CURSOR FOR LOGO */
.logo {
    cursor: pointer;
}

/* ACCESSIBILITY IMPROVEMENTS */
.nav-links a:focus-visible,
.btn:focus-visible,
.mobile-menu-btn:focus-visible {
    outline: 2px solid #52b788;
    outline-offset: 2px;
    border-radius: 4px;
}

/* REDUCED MOTION PREFERENCE */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01s !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01s !important;
    }
}
</style>

<!-- Mobile Menu Overlay -->
<div class="menu-overlay" id="menuOverlay"></div>

<div class="navbar" id="navbar">
    <div class="logo" onclick="window.location.href='index.php'">
        <i class="fas fa-leaf"></i>
        <span>AgroVision AI</span>
    </div>

    <div class="nav-links" id="navLinks">
        <a href="index.php" data-tooltip="Go to Home">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="#features" data-tooltip="AI Tools">
            <i class="fas fa-microchip"></i>
            <span>AI Tools</span>
        </a>
        <a href="#schemes" data-tooltip="Government schemes">
            <i class="fas fa-hand-holding-heart"></i>
            <span>Schemes</span>
        </a>
        <!-- Add this in nav-links section -->
<a href="weather.php" data-tooltip="Weather Forecast">
    <i class="fas fa-cloud-sun"></i>
    <span>Weather</span>
</a>
<a href="recommendation.php" data-tooltip="Crop Recommendation">
    <i class="fas fa-chart-line"></i>
    <span>Recommend</span>
</a>

        <a href="#about" data-tooltip="Learn about us">
            <i class="fas fa-info-circle"></i>
            <span>About</span>
    </div>

    <div class="user-section" id="userSection">
        <?php if (isset($_SESSION['user_name'])) { ?>
            <span>
    <i class="fas fa-user-astronaut"></i>
    Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
</span>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        <?php } else { ?>
            <a href="login.php" class="btn">
                <i class="fas fa-sign-in-alt"></i>
                Login
            </a>
            <a href="register.php" class="btn">
                <i class="fas fa-sign-in-alt"></i>
                Register
            </a>
        <?php } ?>
    </div>

    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>
</div>

<script>
// Add shadow on scroll
window.addEventListener("scroll", function() {
    const navbar = document.getElementById("navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

// Mobile menu toggle
const mobileMenuBtn = document.getElementById("mobileMenuBtn");
const navLinks = document.getElementById("navLinks");
const menuOverlay = document.getElementById("menuOverlay");
let menuOpen = false;

function toggleMenu() {
    menuOpen = !menuOpen;
    if (menuOpen) {
        navLinks.classList.add("active");
        menuOverlay.classList.add("active");
        document.body.style.overflow = "hidden";
        mobileMenuBtn.innerHTML = '<i class="fas fa-times"></i>';
    } else {
        navLinks.classList.remove("active");
        menuOverlay.classList.remove("active");
        document.body.style.overflow = "";
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
    }
}

mobileMenuBtn.addEventListener("click", toggleMenu);
menuOverlay.addEventListener("click", toggleMenu);

// Close menu when clicking a link
document.querySelectorAll(".nav-links a").forEach(link => {
    link.addEventListener("click", () => {
        if (menuOpen) toggleMenu();
    });
});

// Set active link based on current page
const currentPage = window.location.pathname.split("/").pop() || "index.php";
document.querySelectorAll(".nav-links a").forEach(link => {
    const href = link.getAttribute("href");
    if (href === currentPage || (currentPage === "index.php" && href === "index.php")) {
        link.classList.add("active");
    } else if (href === "#about" && window.location.hash === "#about") {
        link.classList.add("active");
    } else if (href === "#schemes" && window.location.hash === "#schemes") {
        link.classList.add("active");
    } else if (href === "#features" && window.location.hash === "#features") {
        link.classList.add("active");
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function(e) {
        const targetId = this.getAttribute("href");
        if (targetId === "#" || targetId === "") return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            e.preventDefault();
            targetElement.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
            // Update URL hash without jumping
            history.pushState(null, null, targetId);
        }
    });
});

// Add loading state removal
window.addEventListener("load", () => {
    document.getElementById("userSection")?.classList.remove("loading");
});

// Keyboard navigation for mobile menu
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && menuOpen) {
        toggleMenu();
    }
});

// Resize handling - close mobile menu on window resize if open
let resizeTimer;
window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        if (window.innerWidth > 968 && menuOpen) {
            toggleMenu();
        }
    }, 250);
});
</script>
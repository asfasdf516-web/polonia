<?php require __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Force — Portal Bonusów</title>
    <meta name="description" content="Uzyskaj dostęp do wszystkich bonusów Men's Force">
    <link rel="stylesheet" href="style.css">
    <script src="main.js" defer></script>
    <style>
      /* Minor helpers to reflect Men's Force brand in header */
      .logo-mens { color:#fff; font-weight:800; letter-spacing:2px; font-size: 1.25rem; display:inline-block; }
      .logo-force { color:#dc2626; font-weight:800; letter-spacing:2px; font-style:italic; margin-top:0; display:inline-block; }
      .hero-mens { color:#ffffff; display:inline-block; }
      .hero-force { color:#dc2626; display:inline-block; font-style: italic; }
    </style>
  </head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <span class="logo-text">
                        <span class="logo-mens">MEN'S</span>
                        <span class="logo-force">FORCE</span>
                    </span>
                </a>

                <nav class="nav desktop-nav">
                    <a href="index.php" class="nav-link">Strona główna</a>
                    <a href="logout.php" class="nav-link">Wyloguj</a>
                </nav>

                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <nav class="mobile-nav" id="mobileNav">
                <a href="index.php" class="nav-link">Strona główna</a>
                <a href="logout.php" class="nav-link">Wyloguj</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero: Men's Force only + subtitle, no buttons -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <span class="hero-mens">MEN'S</span>
                        <span class="hero-force">FORCE</span>
                    </h1>
                    <p class="hero-subtitle">Uzyskaj dostęp do wszystkich swoich bonusów.</p>
                </div>
            </div>
        </section>

        <!-- Daily Dosage Section -->
        <section class="dosage-section" style="background: #f9fafb; padding: 2.5rem 0;">
            <div class="container">
                <div class="dosage-card" style="background: white; border-radius: 12px; padding: 2rem; max-width: 700px; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <div style="display: grid; gap: 1.5rem;">
                        <div>
                            <h3 style="color: #dc2626; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem;">Dawka dzienna</h3>
                            <p style="color: #374151; line-height: 1.6;">Przyjmuj 1 kapsułkę dziennie z wodą.</p>
                        </div>
                        <div>
                            <h3 style="color: #dc2626; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem;">Najlepszy czas</h3>
                            <p style="color: #374151; line-height: 1.6;">Przyjmuj o tej samej porze każdego dnia — wybierz czas odpowiedni dla Twojego harmonogramu i trzymaj się go, aby uzyskać najlepsze rezultaty.</p>
                        </div>
                        <div>
                            <h3 style="color: #dc2626; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem;">Potrzebujesz pomocy?</h3>
                            <p style="color: #374151; line-height: 1.6;">W razie pytań lub wsparcia, skontaktuj się:<br><a href="mailto:clientassistdesk@gmail.com" style="color: #dc2626; text-decoration: none; font-weight: 500;">clientassistdesk@gmail.com</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Deliverables -->
        <section class="modules">
            <div class="container">
                <div class="modules-grid">
                    <a href="bonus-positions.php" class="module-card featured">
                        <div class="module-icon">❤️</div>
                        <h3>Pięć pozycji, które sprawią, że ona tryska</h3>
                        <p>Starannie dobrane pozycje zainspirowane starożytną Kamasutrą, aby pobudzić głębokie punkty wrażliwe i dostarczyć nowych poziomów przyjemności.</p>
                    </a>

                    <a href="bonus-private-session.php" class="module-card">
                        <div class="module-icon">🧠</div>
                        <h3>Masterclass wydolności aktora filmów dla dorosłych</h3>
                        <p>Szczegółowy protokół pisemny do budowania kontroli i wytrzymałości — praktyczne ćwiczenia, tempo i praca z oddechem, aby trwać 30–60+ minut.</p>
                    </a>

                    <a href="bonus-lesbian-trick.php" class="module-card">
                        <div class="module-icon">💋</div>
                        <h3>Lesbijska sztuczka</h3>
                        <p>Praktyczny, szczegółowy przewodnik, jak sprawić, by kobieta osiągnęła orgazm używając tylko języka i palców — poznaj każdy przycisk przyjemności.</p>
                    </a>
                </div>
                
            </div>
        </section>

        <!-- Extra Bonuses (existing modules reused) -->
        <section class="modules">
            <div class="container">
                <div class="section-header">
                    <h2>Dodatkowe bonusy</h2>
                    <p>Dodatkowe zasoby, które przyspieszą Twoje rezultaty.</p>
                </div>
                <div class="modules-grid">
                    <a href="bonus-audio.php" class="module-card">
                        <div class="module-icon">🎧</div>
                        <h3>3-minutowe audio pewności siebie</h3>
                        <p>Szybki reset mentalny, aby wyeliminować lęk i aktywować pewność wydajności.</p>
                    </a>
                    <a href="aphrodisiac-african-juice.php" class="module-card">
                        <div class="module-icon">🧪</div>
                        <h3>Afrykański sok afrodyzjakowy</h3>
                        <p>Główny codzienny protokół wspierający twardość, wytrzymałość i pewność siebie.</p>
                    </a>
                    <a href="additional-recipes.php" class="module-card">
                        <div class="module-icon">📚</div>
                        <h3>Dodatkowe przepisy</h3>
                        <p>Uzupełniające kombinacje do naszłowania na główny zestaw.</p>
                    </a>
                    <a href="daily-tips.php" class="module-card">
                        <div class="module-icon">🎯</div>
                        <h3>Codzienne wskazówki zdrowotne</h3>
                        <p>Proste zmiany w stylu życia, które przekształcają się w trwałe rezultaty.</p>
                    </a>
                    <a href="exercises.php" class="module-card">
                        <div class="module-icon">💪</div>
                        <h3>Program ćwiczeń</h3>
                        <p>Ukierunkowane ćwiczenia na kontrolę, przepływ krwi i wytrzymałość.</p>
                    </a>
                    <a href="foods-to-avoid.php" class="module-card">
                        <div class="module-icon">⚠️</div>
                        <h3>Żywność, której należy unikać</h3>
                        <p>Zidentyfikuj i usuń żywność, która podważa Twoją wydajność.</p>
                    </a>
                    <a href="advanced-techniques.php" class="module-card">
                        <div class="module-icon">🧠</div>
                        <h3>Zaawansowane techniki</h3>
                        <p>Metody intensyfikacji przyjemności i kontroli z precyzją.</p>
                    </a>
                    <a href="mental-preparation.php" class="module-card">
                        <div class="module-icon">❤️</div>
                        <h3>Przygotowanie mentalne</h3>
                        <p>Szybka rutyna przed sesją, aby zresetować umysł i ciało.</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- Label Information Section -->
        <section class="modules" style="padding: 3rem 0;">
            <div class="container">
                <div class="modules-grid" style="display: grid; grid-template-columns: 1fr; max-width: 500px; margin: 0 auto;">
                    <a href="#" onclick="openLabelPopup(event)" class="module-card" style="cursor: pointer; text-align: center;">
                        <div class="module-icon">📋</div>
                        <h3>Informacje o etykiecie</h3>
                        <p>Wyświetl pełne szczegóły produktu, składniki i informacje produkcyjne.</p>
                    </a>
                </div>
            </div>
        </section>

        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div>
                        <div class="footer-logo">
                            <div class="logo-endurox">MEN'S</div>
                            <div class="logo-prime">FORCE</div>
                        </div>
                        <p>Twój prywatny portal bonusów Men's Force.</p>
                        <p style="margin-top: 0.5rem; font-size: 0.9rem;">Kontakt: clientassistdesk@gmail.com</p>
                    </div>
                    <div class="footer-section">
                        <h3>Konto</h3>
                        <ul>
                            <li><a class="nav-link" href="logout.php">Wyloguj</a></li>
                            <li><a class="nav-link" href="#" onclick="openTermsPopup(event)" style="cursor: pointer;">Warunki i informacje</a></li>
                        </ul>
                    </div>
                </div>
                <div class="copyright">
                    <p>© <?php echo date('Y'); ?> Men's Force. Wszelkie prawa zastrzeżone. Ta strona internetowa służy wyłącznie celom informacyjnym.</p>
                </div>
            </div>
        </footer>
    </main>
</body>
</html>

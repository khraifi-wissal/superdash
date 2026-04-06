<?php
/**
 * Public Home — Migration from landing_page.html
 */

ob_start();
?>
<!-- Custom Styles for Landing Page -->
<link rel="stylesheet" href="/assets/css/landing_page.css">
<!-- Additional Icons for Landing Page -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<header class="max-w-1400 px-4 hero-section overflow-hidden">
    <div class="mx-auto position-relative z-3" style="max-width: 56rem; margin-bottom: 3rem;">
        <h1 class="fw-extrabold tracking-tight text-gray-900 mb-4" style="font-size: clamp(28px, 4vw, 42px); line-height: 1.2;">
            La communauté où l'éducation devient<br>
            <span class="text-brand">collaborative</span> pour <span class="text-brand">créer.</span>
        </h1>
        <p class="text-gray-500 fw-medium mx-auto mb-5" style="max-width: 45rem; font-size: 15px; line-height: 1.6;">
            SuperDash connecte éducateurs et apprenants dans un écosystème intelligent, interactif et<br class="d-none d-sm-block">
            humain, pensé pour transformer le savoir en expérience collective.
        </p>
        
        <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3 mb-5">
            <button class="btn-custom-brand px-4 py-3" style="font-size: 14px;">Rejoindre la communauté</button>
            <button class="btn-custom-light px-4 py-3" style="font-size: 14px;">Découvrir l'écosystème</button>
        </div>

        <div class="d-flex align-items-center justify-content-center gap-3">
            <div class="d-flex" style="margin-right: -10px;">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150" class="rounded-circle border border-2 border-white" style="width: 40px; height: 40px; object-fit: cover; margin-left: -10px;">
                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=150" class="rounded-circle border border-2 border-white" style="width: 40px; height: 40px; object-fit: cover; margin-left: -10px;">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150" class="rounded-circle border border-2 border-white" style="width: 40px; height: 40px; object-fit: cover; margin-left: -10px;">
            </div>
            <p class="text-gray-400 mb-0 fw-medium" style="font-size: 14px;">Rejoignez les premiers membres de la communauté.</p>
        </div>
    </div>

    <div class="position-relative mx-auto d-flex justify-content-center align-items-center w-100" style="max-width: 1200px; height: 550px;">
        
        <div class="hero-glow"></div>
        
        <div class="phone-mockup">
            <div class="phone-screen pb-2">
                <div class="phone-notch"></div>
                
                <div class="d-flex justify-content-between align-items-center px-3 pt-4 pb-2 mt-2">
                    <span class="text-brand fw-bold" style="font-size: 10px;">SuperDash</span>
                    <span class="text-white fw-bold rounded-custom px-2 py-1" style="background-color: #ef4444; font-size: 8px;">EN DIRECT</span>
                </div>
                
                <div class="px-2 flex-grow-1 d-flex flex-column justify-content-center">
                    <div class="w-100 bg-secondary position-relative shadow-sm overflow-hidden mb-2" style="border-radius: 1.2rem; aspect-ratio: 4/5;">
                         <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&q=80&w=400" class="w-100 h-100 object-fit-cover">
                         <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1);">
                             <div class="rounded-custom d-flex align-items-center justify-content-center shadow-lg" style="width: 40px; height: 40px; background: rgba(255,255,255,0.7); backdrop-filter: blur(4px);">
                                 <div style="width: 0; height: 0; border-top: 6px solid transparent; border-left: 10px solid white; border-bottom: 6px solid transparent; margin-left: 2px;"></div>
                             </div>
                         </div>
                    </div>
                    <div class="text-start w-100 px-1">
                        <h4 class="fw-bold text-gray-900 mb-1" style="font-size: 12px; line-height: 1.2;">UX Design pour Débutants</h4>
                        <p class="text-brand fw-semibold mb-2" style="font-size: 9px;">Par Amina salah</p>
                        <div class="d-flex justify-content-between align-items-center text-brand fw-bold" style="font-size: 8px;">
                            <span>18:00 - 19:30</span>
                            <span>124 participants</span>
                        </div>
                    </div>
                </div>
                
                <div class="px-2 pb-2 mt-auto">
                    <button class="w-100 btn text-white py-2 shadow-sm rounded-custom fw-bold" style="background-color: var(--brand); font-size: 10px;">Rejoindre maintenant</button>
                </div>
            </div>
        </div>

        <div class="d-none d-lg-block position-absolute top-0 start-0 w-100 h-100 z-10">
            <div class="floating-element" style="top: 5%; left: 10%; width: 50px; height: 50px;">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150" class="border border-3 border-white shadow-sm">
            </div>
            
            <div class="floating-element card-shadow rounded-custom px-3 py-2 text-start" style="top: 25%; left: -2%;">
                <p class="mb-0 text-gray-600" style="font-size: 10px;">Adem vient de terminer le module <span class="text-brand fw-medium">UX Fundamentals</span></p>
            </div>

            <div class="floating-element" style="top: 38%; left: 2%; width: 80px; height: 80px;">
                <img src="https://images.unsplash.com/photo-1506277886164-e25aa3f4ef7f?auto=format&fit=crop&w=200" class="border border-4 shadow-lg" style="border-color: #fef08a;">
            </div>
            
            <div class="floating-element" style="top: 15%; left: 22%; width: 150px; height: 150px;">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300" class="border border-5 shadow-xl" style="border-color: #fbcfe8;">
            </div>

            <div class="floating-element" style="bottom: 35%; left: -5%; width: 60px; height: 60px;">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150" class="border border-3 shadow-sm" style="border-color: #fed7aa;">
            </div>

            <div class="floating-element" style="bottom: 25%; left: 14%; width: 80px; height: 80px;">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200" class="border border-4 shadow-md" style="border-color: #fed7aa;">
            </div>

            <div class="floating-element card-shadow rounded-custom px-3 py-2 text-start ps-5" style="bottom: 12%; left: 10%;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom shadow-sm" style="top: -8px; left: -8px; width: 24px; height: 24px; background: var(--brand); font-size: 11px;">
                    <i class="bi bi-stars"></i>
                </div>
                <p class="text-gray-500 fw-medium mb-0" style="font-size: 10px; line-height: 1.2;">Nouveau cours disponible :</p>
                <p class="text-brand fw-bold mb-0" style="font-size: 11px; line-height: 1.2;">UI Design 2026</p>
            </div>

            <div class="floating-element" style="bottom: 0%; left: 5%; width: 100px; height: 100px;">
                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=200" class="border border-4 shadow-xl" style="border-color: #fce7f3;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom border border-2 border-white" style="bottom: 4px; right: 8px; width: 20px; height: 20px; background: var(--brand); font-size: 10px;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <div class="floating-element" style="bottom: 12%; left: 28%; width: 40px; height: 40px;">
                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=100" class="border border-2 border-white shadow-sm">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom border border-white" style="bottom: 0; right: -2px; width: 14px; height: 14px; background: var(--brand); font-size: 8px;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <div class="floating-element card-shadow rounded-custom px-3 py-2 text-start ps-5" style="top: 25%; right: 5%;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom shadow-sm" style="top: -8px; left: -8px; width: 24px; height: 24px; background: var(--brand); font-size: 12px;">
                    <i class="bi bi-play-fill ms-1"></i>
                </div>
                <p class="mb-0 text-gray-600" style="font-size: 10px; line-height: 1.2;">Lobna a lancé un <span class="text-brand fw-medium">live</span><br>maintenant</p>
            </div>

            <div class="floating-element" style="top: 35%; right: 28%; width: 90px; height: 90px;">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200" class="border border-4 shadow-lg" style="border-color: #dcfce7;">
            </div>

            <div class="floating-element" style="top: 45%; right: 15%; width: 45px; height: 45px;">
                <img src="https://images.unsplash.com/photo-1488161628813-04466f872be2?auto=format&fit=crop&w=150" class="border border-3 shadow-sm" style="border-color: #4ade80;">
            </div>

            <div class="floating-element" style="top: 50%; right: -5%; width: 140px; height: 140px;">
                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=300" class="border border-5 shadow-xl" style="border-color: #fed7aa;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom border border-2 border-white" style="top: 50%; right: 4px; width: 24px; height: 24px; background: var(--brand); font-size: 12px;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <div class="floating-element" style="bottom: 25%; right: 25%; width: 100px; height: 100px;">
                <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=200" class="border border-4 shadow-lg" style="border-color: #bbf7d0;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom border border-2 border-white" style="bottom: 4px; right: 8px; width: 20px; height: 20px; background: var(--brand); font-size: 10px;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <div class="floating-element" style="bottom: 30%; right: 10%; width: 35px; height: 35px;">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100" class="border border-2 shadow-sm" style="border-color: #fb923c;">
            </div>

            <div class="floating-element" style="bottom: 5%; right: 15%; width: 120px; height: 120px;">
                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200" class="border border-4 shadow-xl" style="border-color: #fed7aa;">
            </div>

            <div class="floating-element" style="bottom: 12%; right: -2%; width: 70px; height: 70px;">
                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=200" class="border border-4 shadow-md" style="border-color: #f472b6;">
                <div class="position-absolute d-flex align-items-center justify-content-center text-white rounded-custom border border-2 border-white" style="bottom: 0; right: 0; width: 20px; height: 20px; background: #4ade80; font-size: 10px;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <div class="floating-element card-shadow rounded-custom px-3 py-2 text-start" style="bottom: -2%; right: 22%;">
                <p class="text-[9px] leading-[1.3] text-gray-600 mb-0">Ahmed vient de <span class="text-brand fw-medium">rejoindre</span><br><span class="text-brand fw-medium">SuperDash</span> 🎉</p>
            </div>
        </div>
    </div>
</header>

<section class="bg-white section-padding border-top" style="border-color: #f3f4f6;">
    <div class="max-w-1200 px-4 px-md-5">
        <div class="text-center mb-5" style="padding-bottom: 2rem;">
            <h2 class="fw-bold tracking-tight mb-3 text-gray-900" style="font-size: 1.875rem;">Créez des cours et<br>partagez votre savoir</h2>
            <p class="text-gray-500" style="font-size: 1rem;">Un outil intuitif pour concevoir des programmes d'apprentissage sur-mesure<br>et développer votre audience rapidement.</p>
        </div>
        
        <div class="row align-items-center gy-5">
            <div class="col-md-6">
                <div class="position-relative">
                    <div class="rounded-custom shadow-lg overflow-hidden bg-secondary" style="aspect-ratio: 16/9;">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800" alt="Une femme créatrice souriante" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="position-absolute bg-white px-4 py-2 rounded-custom shadow d-flex align-items-center gap-2" style="bottom: -1.5rem; left: 50%; transform: translateX(-50%); border: 1px solid #f3f4f6; white-space: nowrap;">
                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                        <span class="fw-bold text-gray-900" style="font-size: 0.875rem;">98% Taux de satisfaction</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-column gap-4" style="padding-left: 2rem;">
                    <div class="d-flex align-items-start">
                        <div class="number-badge">1</div>
                        <div>
                            <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1.125rem;">Formats sur-mesure</h3>
                            <p class="text-gray-600 mb-0" style="line-height: 1.6;">Créez des vidéos, des quiz, des devoirs écrits et des documents téléchargeables en quelques clics.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="number-badge">2</div>
                        <div>
                            <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1.125rem;">Analyse détaillée</h3>
                            <p class="text-gray-600 mb-0" style="line-height: 1.6;">Suivez la progression de vos élèves grâce à des tableaux de bord et des statistiques précises.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="number-badge">3</div>
                        <div>
                            <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1.125rem;">Revenus récurrents</h3>
                            <p class="text-gray-600 mb-0" style="line-height: 1.6;">Mettez en place des abonnements mensuels ou des paiements uniques pour vos formations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-alternate section-padding">
    <div class="max-w-1200 px-4 px-md-5">
        <div class="text-center mb-5" style="padding-bottom: 2rem;">
            <h2 class="fw-bold tracking-tight mb-3 text-gray-900" style="font-size: 1.875rem;">Sessions live interactives</h2>
            <p class="text-gray-500" style="font-size: 1rem;">Connectez-vous avec vos élèves en temps réel pour des masterclasses,<br>des Q&A ou des sessions de coaching personnalisées.</p>
        </div>
        
        <div class="row align-items-center flex-row-reverse gy-5">
            <div class="col-md-6">
                <div class="d-flex flex-column gap-4" style="padding-right: 2rem;">
                    <div class="d-flex align-items-start">
                        <div class="number-badge">1</div>
                        <div>
                            <h3 class="fw-bold mb-1 text-gray-900" style="font-size: 1rem;">Tableau interactif et partage d'écran</h3>
                            <p class="text-gray-600 mb-0" style="font-size: 0.875rem;">Illustrez vos propos en direct avec des outils visuels intégrés.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="number-badge">2</div>
                        <div>
                            <h3 class="fw-bold mb-1 text-gray-900" style="font-size: 1rem;">Retours en direct et chat modéré</h3>
                            <p class="text-gray-600 mb-0" style="font-size: 0.875rem;">Interagissez avec votre audience et répondez aux questions en temps réel.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="number-badge">3</div>
                        <div>
                            <h3 class="fw-bold mb-1 text-gray-900" style="font-size: 1rem;">Qualité de streaming haute définition</h3>
                            <p class="text-gray-600 mb-0" style="font-size: 0.875rem;">Une expérience fluide et professionnelle pour tous vos participants.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="position-relative">
                    <div class="w-100 rounded-custom shadow-lg overflow-hidden bg-dark border border-4 border-white" style="aspect-ratio: 16/9;">
                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800" alt="Session vidéo en direct" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="position-absolute bg-white px-3 py-2 rounded-custom shadow d-flex align-items-center gap-2" style="bottom: -1rem; right: -1rem; border: 1px solid #f3f4f6;">
                        <div class="rounded-circle bg-danger" style="width: 8px; height: 8px; animation: pulse 2s infinite;"></div>
                        <span class="fw-bold text-gray-900" style="font-size: 0.875rem;">1,248</span>
                        <span class="text-gray-500" style="font-size: 0.75rem;">Participants</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white section-padding">
    <div class="max-w-1200 px-4 px-md-5 text-center">
        <h2 class="fw-bold tracking-tight mb-3 text-gray-900" style="font-size: 1.875rem;">Fonctionnalités</h2>
        <p class="text-gray-500 mb-5" style="font-size: 1rem; padding-bottom: 2rem;">Tout ce dont vous avez besoin pour gérer votre école en ligne.</p>

        <div class="row gy-5">
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-laptop-fill"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Classes en ligne</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Hébergez vos vidéos, documents et ressources au même endroit.</p>
            </div>
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-record-circle-fill"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Enregistrement</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Sauvegardez vos lives automatiquement pour le replay.</p>
            </div>
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-card-text"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Sous-titres</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Génération automatique de sous-titres multilingues.</p>
            </div>
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-display-fill"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Partage d'écran</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Montrez votre travail en haute qualité sans latence.</p>
            </div>
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-bar-chart-fill"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Outils d'analyse</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Suivez l'engagement de votre audience en temps réel.</p>
            </div>
            <div class="col-md-4 d-flex flex-column align-items-center text-center">
                <div class="feature-icon-box"><i class="bi bi-chat-fill"></i></div>
                <h3 class="fw-bold mb-2 text-gray-900" style="font-size: 1rem;">Chat en direct</h3>
                <p class="text-gray-500 mb-0" style="font-size: 0.875rem;">Créez des salons de discussion dédiés à chaque cours.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-section4 section-padding w-100">
    <div class="max-w-800 px-4 px-md-5 text-center mx-auto">
        <h2 class="fw-bold tracking-tight mb-3 text-gray-900" style="font-size: 1.875rem;">Une communauté toujours en mouvement</h2>
        <p class="text-gray-500 mb-5" style="font-size: 1rem;">Découvrez ce qui se passe en ce moment sur SuperDash.</p>

        <div class="d-flex flex-column gap-3">
            <div class="bg-white p-3 pe-4 rounded-custom d-flex align-items-center justify-content-between shadow-sm border" style="border-color: #f9fafb;">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://i.pravatar.cc/150?u=lina" class="rounded-circle object-fit-cover" style="width: 3rem; height: 3rem;" alt="Lina">
                    <span class="fw-medium text-gray-800" style="font-size: 15px;">Lina vient de lancer une session live</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold rounded-custom px-3 py-1" style="background-color: #fdf2f8; color: #7e22ce; font-size: 13px;">Live</span>
                    <div class="rounded-custom d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 2rem; height: 2rem; background-color: var(--brand);">
                        <i class="bi bi-play-fill" style="font-size: 1.2rem; margin-left: 2px;"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-3 pe-4 rounded-custom d-flex align-items-center justify-content-between shadow-sm border" style="border-color: #f9fafb;">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://i.pravatar.cc/150?u=ahmed" class="rounded-circle object-fit-cover" style="width: 3rem; height: 3rem;" alt="Ahmed">
                    <span class="fw-medium text-gray-800" style="font-size: 15px;">Ahmed a publié un nouveau cours</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold rounded-custom px-3 py-1" style="background-color: #eff6ff; color: #2563eb; font-size: 13px;">Cours</span>
                    <div class="rounded-custom d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 2rem; height: 2rem; background-color: var(--brand);">
                        <i class="bi bi-journal-bookmark-fill" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-3 pe-4 rounded-custom d-flex align-items-center justify-content-between shadow-sm border" style="border-color: #f9fafb;">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=150" class="rounded-circle object-fit-cover" style="width: 3rem; height: 3rem;" alt="Groupe">
                    <span class="fw-medium text-gray-800" style="font-size: 15px;">32 membres participent à une discussion</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold rounded-custom px-3 py-1" style="background-color: #ecfdf5; color: #0f766e; font-size: 13px;">Actif</span>
                    <div class="rounded-custom d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 2rem; height: 2rem; background-color: var(--brand);">
                        <i class="bi bi-people-fill" style="font-size: 1rem;"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-3 pe-4 rounded-custom d-flex align-items-center justify-content-between shadow-sm border" style="border-color: #f9fafb;">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150" class="rounded-circle object-fit-cover" style="width: 3rem; height: 3rem;" alt="AI Creators">
                    <span class="fw-medium text-gray-800" style="font-size: 15px;">Nouveau groupe "AI Creators" créé</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold rounded-custom px-3 py-1" style="background-color: #fff7ed; color: #1d4ed8; font-size: 13px;">Nouveau</span>
                    <div class="rounded-custom d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 2rem; height: 2rem; background-color: var(--brand);">
                        <i class="bi bi-chat-fill" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title   = 'Accueil';
require __DIR__ . '/../layouts/public.php';

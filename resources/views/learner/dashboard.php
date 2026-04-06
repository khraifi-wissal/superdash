<?php
/**
 * Learner Dashboard — Main View
 */
ob_start();
$user = $_SESSION['user'] ?? [];
$name = $user['first_name'] ?? 'Apprenant';
?>

<div id="view-dashboard" class="app-view active">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-900 m-0 text-dark">Ravi de vous revoir, <?= e($name) ?> 👋</h3>
            <p class="text-muted m-0 mt-1 fw-600" style="font-size: 14px;">Continuez votre apprentissage là où vous vous étiez arrêté.</p>
        </div>
        <button class="btn btn-primary fw-800 d-flex align-items-center gap-2 px-3 shadow-sm rounded-custom" onclick="window.location.href='/discover'"><i data-lucide="search" size="16"></i> Explorer les cours</button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-primary-subtle text-primary"><i data-lucide="book-open" size="20"></i></div>
                </div>
                <div class="stat-label">COURS EN COURS</div>
                <div class="stat-value">4</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-success-subtle text-success"><i data-lucide="award" size="20"></i></div>
                </div>
                <div class="stat-label">CERTIFICATS OBTENUS</div>
                <div class="stat-value">2</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-warning-subtle text-warning"><i data-lucide="clock" size="20"></i></div>
                </div>
                <div class="stat-label">HEURES APPRISES</div>
                <div class="stat-value">24h</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="fw-800 mb-3 text-dark">Continuer à apprendre</h5>
            <div class="neo-card border-0 shadow-sm mb-4 p-0 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-4" style="background: url('https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?q=80&w=400') center/cover;"></div>
                    <div class="col-md-8 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary-subtle text-primary fw-800 px-2 py-1" style="font-size: 10px;">DESIGN</span>
                            <span class="text-muted fw-700" style="font-size: 12px;">65% complété</span>
                        </div>
                        <h5 class="fw-900 text-dark mb-3">UX Masterclass 2026 : Prototypage Avancé</h5>
                        <div class="progress mb-4" style="height: 6px; border-radius: 3px;">
                            <div class="progress-bar bg-primary" style="width: 65%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted fw-600" style="font-size: 12px;">Prochaine leçon : <span class="text-dark">Animations complexes</span></div>
                            <button class="btn btn-primary fw-800 px-4 py-2" style="font-size: 13px;">Reprendre →</button>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="fw-800 mb-3 text-dark">Mes autres cours</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="neo-card border-0 shadow-sm p-3">
                        <div class="bg-light rounded mb-3" style="aspect-ratio: 16/9; background: url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=400') center/cover;"></div>
                        <h6 class="fw-900 text-dark mb-1">React.js & Tailwind : Le Guide</h6>
                        <p class="text-muted fw-600 mb-3" style="font-size: 12px;">Thomas Laurent</p>
                        <div class="progress mb-2" style="height: 4px; border-radius: 2px;">
                            <div class="progress-bar bg-success" style="width: 15%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fw-700" style="font-size: 11px;">15%</span>
                            <button class="btn btn-sm btn-light bg-white border fw-800 text-dark px-3" style="font-size: 12px;">Continuer</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="neo-card border-0 shadow-sm p-3">
                        <div class="bg-light rounded mb-3" style="aspect-ratio: 16/9; background: url('https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?q=80&w=400') center/cover;"></div>
                        <h6 class="fw-900 text-dark mb-1">Marketing Digital Stratégique</h6>
                        <p class="text-muted fw-600 mb-3" style="font-size: 12px;">Léa Dubois</p>
                        <div class="progress mb-2" style="height: 4px; border-radius: 2px;">
                            <div class="progress-bar bg-success" style="width: 80%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fw-700" style="font-size: 11px;">80%</span>
                            <button class="btn btn-sm btn-light bg-white border fw-800 text-dark px-3" style="font-size: 12px;">Continuer</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="neo-card border-0 shadow-sm mb-4">
                <h5 class="fw-800 mb-4 text-dark">Lives à venir</h5>
                <div class="live-event-card p-3 mb-3" style="border-radius: 6px; background: #fff1f2; border: 1px solid #fecaca;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-danger fw-800 px-2 py-1" style="font-size: 10px;"><i data-lucide="radio" size="10" class="me-1"></i> CE SOIR</span>
                        <span class="text-danger fw-900" style="font-size: 12px;">19:00</span>
                    </div>
                    <h6 class="fw-900 text-dark mb-1">Q&A Hebdomadaire UX</h6>
                    <p class="text-muted fw-600 mb-3" style="font-size: 12px;">Préparez vos questions sur le prototypage.</p>
                    <button class="btn btn-danger w-100 fw-800 py-2" style="font-size: 13px;">Rejoindre le Live</button>
                </div>
            </div>

            <div class="neo-card border-0 shadow-sm bg-info-subtle text-info p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-info text-white p-2 rounded"><i data-lucide="sparkles" size="20"></i></div>
                    <h6 class="fw-900 m-0">Assistant Tutor IA</h6>
                </div>
                <p class="fw-600 mb-4" style="font-size: 13.5px; line-height: 1.5; color: #0891b2;">Une question sur votre cours ? Posez-la à notre IA entraînée sur votre contenu.</p>
                <button class="btn btn-info text-white w-100 fw-800 py-2 shadow-sm">Poser une question</button>
            </div>
            
            <div class="neo-card border-0 shadow-sm mt-4">
                <h5 class="fw-800 mb-3 text-dark">Nouveautés pour vous</h5>
                <div class="activity-item d-flex gap-3 mb-3">
                    <img src="https://i.pravatar.cc/100?u=instructor" class="rounded-circle flex-shrink-0" width="32" height="32">
                    <div>
                        <div class="fw-800 text-dark" style="font-size: 13px;">Mauricio a publié...</div>
                        <p class="text-muted fw-600 m-0" style="font-size: 12px;">Une nouvelle leçon dans Gestion de Projet.</p>
                    </div>
                </div>
                <div class="activity-item d-flex gap-3">
                    <div class="bg-primary-subtle text-primary p-2 rounded-circle flex-shrink-0"><i data-lucide="message-square" size="16"></i></div>
                    <div>
                        <div class="fw-800 text-dark" style="font-size: 13px;">Réponse à votre question</div>
                        <p class="text-muted fw-600 m-0" style="font-size: 12px;">L'instructeur a répondu à votre question.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title   = 'Tableau de bord';
$role    = 'learner';
require __DIR__ . '/../layouts/dashboard.php';

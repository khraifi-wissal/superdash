<?php
/**
 * Instructor Dashboard — Main View
 */
ob_start();
?>

<div id="view-dashboard" class="app-view active">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-900 m-0 text-dark">Bienvenue, <?= e($_SESSION['user']['username'] ?? 'Instructeur') ?> 👋</h3>
            <p class="text-muted m-0 mt-1 fw-600" style="font-size: 14px;">Voici un aperçu de votre académie aujourd'hui.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light bg-white border fw-700 text-dark d-flex align-items-center gap-2 px-3 shadow-sm rounded-custom"><i data-lucide="download" size="16"></i> Rapport</button>
            <button class="btn btn-primary fw-800 d-flex align-items-center gap-2 px-3 shadow-sm rounded-custom" onclick="openEditor('course')"><i data-lucide="plus" size="16"></i> Nouveau Cours</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-primary-subtle text-primary"><i data-lucide="users" size="20"></i></div>
                    <span class="stat-trend trend-up">+12% <i data-lucide="trending-up" size="12"></i></span>
                </div>
                <div class="stat-label">TOTAL APPRENANTS</div>
                <div class="stat-value">1,284</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-success-subtle text-success"><i data-lucide="dollar-sign" size="20"></i></div>
                    <span class="stat-trend trend-up">+8% <i data-lucide="trending-up" size="12"></i></span>
                </div>
                <div class="stat-label">REVENUS (CE MOIS)</div>
                <div class="stat-value">4,250 DT</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-warning-subtle text-warning"><i data-lucide="play-circle" size="20"></i></div>
                    <span class="stat-trend trend-down">-2% <i data-lucide="trending-down" size="12"></i></span>
                </div>
                <div class="stat-label">COURS ACTIFS</div>
                <div class="stat-value">12</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon bg-info-subtle text-info"><i data-lucide="star" size="20"></i></div>
                    <span class="stat-trend trend-up">4.9 <i data-lucide="star" size="12" class="fill-current"></i></span>
                </div>
                <div class="stat-label">NOTE MOYENNE</div>
                <div class="stat-value">4.8/5</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="neo-card border-0 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-800 m-0 text-dark">Vos Produits Récents</h5>
                    <button class="btn btn-sm btn-light bg-transparent border-0 text-primary fw-800" onclick="switchView('products')">Voir tout →</button>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-muted fw-800" style="font-size: 11px; letter-spacing: 0.5px;">
                                <th class="border-0 ps-0">PRODUIT</th>
                                <th class="border-0">TYPE</th>
                                <th class="border-0">VENTES</th>
                                <th class="border-0">PRIX</th>
                                <th class="border-0 text-end pe-0">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-0 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded" style="width: 48px; height: 32px; background: url('https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?q=80&w=200') center/cover;"></div>
                                        <span class="fw-800 text-dark">UX Masterclass 2026</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary fw-800 rounded-custom px-2 py-1">Cours</span></td>
                                <td class="fw-700">124</td>
                                <td class="fw-800 text-dark">199 DT</td>
                                <td class="text-end pe-0">
                                    <button class="btn btn-sm btn-light bg-transparent border-0 text-muted p-1" onclick="openEditor('course', 'UX Masterclass')"><i data-lucide="edit-3" size="16"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-0 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded" style="width: 48px; height: 32px; background: url('https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=200') center/cover;"></div>
                                        <span class="fw-800 text-dark">Ebook: Freelance Pro</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-info-subtle text-info fw-800 rounded-custom px-2 py-1">Digital</span></td>
                                <td class="fw-700">86</td>
                                <td class="fw-800 text-dark">29 DT</td>
                                <td class="text-end pe-0">
                                    <button class="btn btn-sm btn-light bg-transparent border-0 text-muted p-1"><i data-lucide="edit-3" size="16"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="neo-card border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-800 m-0 text-dark">Dernières Activités</h5>
                    <i data-lucide="more-horizontal" class="text-muted cursor-pointer" size="20"></i>
                </div>
                <div class="activity-feed">
                    <div class="activity-item d-flex gap-3 mb-4">
                        <div class="activity-icon bg-success-subtle text-success flex-shrink-0"><i data-lucide="shopping-cart" size="16"></i></div>
                        <div>
                            <div class="fw-800 text-dark" style="font-size: 14px;">Nouvelle vente !</div>
                            <div class="text-muted fw-600" style="font-size: 13px;">Ahmed vient d'acheter <span class="text-primary">UX Masterclass 2026</span></div>
                            <div class="text-muted mt-1" style="font-size: 11px;">Il y a 5 minutes</div>
                        </div>
                    </div>
                    <div class="activity-item d-flex gap-3 mb-4">
                        <div class="activity-icon bg-info-subtle text-info flex-shrink-0"><i data-lucide="message-square" size="16"></i></div>
                        <div>
                            <div class="fw-800 text-dark" style="font-size: 14px;">Nouveau commentaire</div>
                            <div class="text-muted fw-600" style="font-size: 13px;">Sarah a posé une question dans le <span class="text-primary">Chapitre 3</span></div>
                            <div class="text-muted mt-1" style="font-size: 11px;">Il y a 2 heures</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="neo-card border-0 shadow-sm mb-4">
                <h5 class="fw-800 mb-4 text-dark">Événements Live</h5>
                <div class="live-event-card p-3 mb-3" style="border-radius: 6px; background: #fff1f2; border: 1px solid #fecaca;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-danger fw-800 px-2 py-1" style="font-size: 10px;"><i data-lucide="radio" size="10" class="me-1"></i> CE SOIR</span>
                        <span class="text-danger fw-900" style="font-size: 12px;">19:00</span>
                    </div>
                    <h6 class="fw-900 text-dark mb-2">Q&A Hebdomadaire UX</h6>
                    <p class="text-muted fw-600 mb-3" style="font-size: 12px;">Préparez vos questions sur le prototypage.</p>
                    <button class="btn btn-danger w-100 fw-800 py-2" style="font-size: 13px;" onclick="openDyteRoom('Q&A Hebdomadaire UX')">Démarrer le Live</button>
                </div>
                <button class="btn btn-light w-100 border bg-white fw-800 py-2 text-muted" style="font-size: 13px;" onclick="openEditor('event')">+ Programmer un live</button>
            </div>

            <div class="neo-card border-0 shadow-sm bg-primary-subtle text-primary p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-primary text-white p-2 rounded"><i data-lucide="sparkles" size="20"></i></div>
                    <h6 class="fw-900 m-0">Assistant Mentor IA</h6>
                </div>
                <p class="fw-600 mb-4" style="font-size: 13.5px; line-height: 1.5; color: #4338ca;">L'IA peut vous aider à générer un plan de cours ou des quiz automatiquement.</p>
                <button class="btn btn-primary w-100 fw-800 py-2 shadow-sm">Essayer maintenant</button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title   = 'Tableau de bord';
$role    = 'instructor';
require __DIR__ . '/../layouts/dashboard.php';

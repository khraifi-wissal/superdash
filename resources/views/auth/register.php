<?php
/**
 * Register view — Stepper-based registration for both roles.
 */
$role      = $role  ?? 'instructor';
$csrf      = $csrf  ?? new \SuperDash\Auth\CsrfService();
$isMentor  = $role === 'instructor';
$isLogin   = false;

ob_start();
?>

<div class="stepper">
    <div class="step active" id="st-1"><div class="step-circle">1</div><div class="step-label">Compte</div></div>
    <div class="step" id="st-2"><div class="step-circle">2</div><div class="step-label"><?= $isMentor ? 'Profil' : 'Objectifs' ?></div></div>
    <div class="step" id="st-3"><div class="step-circle">3</div><div class="step-label"><?= $isMentor ? 'Enseignement' : 'Intérêts' ?></div></div>
    <?php if ($isMentor): ?>
        <div class="step" id="st-4"><div class="step-circle">4</div><div class="step-label">Formule</div></div>
    <?php endif; ?>
</div>

<form id="master-onboarding" method="POST" action="/auth/register" novalidate>
    <?= $csrf->field() ?>
    <input type="hidden" name="role" value="<?= e($role) ?>">
    
    <!-- STEP 1: Account -->
    <div id="step-1">
        <h1><?= $isMentor ? 'Créer un compte ✨' : 'Créez votre compte apprenant' ?></h1>
        <p class="subtitle"><?= $isMentor ? 'Rejoignez SuperDash en créant votre espace.' : 'Accédez à +340 formations et rejoignez 12 400 apprenants actifs.' ?></p>
        
        <?php if ($isMentor): ?>
            <label class="label" for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" placeholder="votre_pseudo" required>
        <?php else: ?>
            <label class="label" for="first_name">Prénom</label>
            <input type="text" id="first_name" name="first_name" placeholder="Lucas" required>
            <label class="label" for="last_name">Nom</label>
            <input type="text" id="last_name" name="last_name" placeholder="Martin" required>
        <?php endif; ?>
        
        <label class="label" for="email">Adresse E-mail</label>
        <input type="email" id="email" name="email" placeholder="vous@exemple.com" required autocomplete="email">
        
        <label class="label" for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="new-password">
        
        <button type="button" class="btn btn-next" style="width:100%; margin-top: 15px;" onclick="goNext(2)">Continuer →</button>
        
        <div style="display: flex; align-items: center; color: #D1D5DB; margin: 25px 0; font-size: 14px;">
            <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
            <span style="margin: 0 15px;">ou</span>
            <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
        </div>
        
        <button type="button" class="btn btn-prev" style="width:100%; justify-content:center; color: #111827; margin-bottom: 25px;">
            <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="18"> Continuer avec Google
        </button>

        <div style="text-align: center; margin-top: 25px; font-size: 14px;">
            Déjà un compte ? <a href="/auth/login/<?= e($role) ?>" style="color: #4f46e5; text-decoration: none; font-weight: 700;">Se connecter</a>
        </div>
    </div>

    <?php if ($isMentor): ?>
        <!-- MENTOR STEP 2: Profile -->
        <div id="step-2" class="hidden">
            <h1>Votre profil éducateur</h1>
            <p class="subtitle">Ces informations apparaissent sur votre page publique.</p>
            <label class="label" for="specialty">Votre Spécialité</label>
            <input type="text" id="specialty" name="specialty" placeholder="Ex : Design UX, Marketing digital...">
            <label class="label" for="experience_years">Années d'expérience</label>
            <select id="experience_years" name="experience_years">
                <option value="">Sélectionnez...</option>
                <option value="1-3 ans">1-3 ans</option>
                <option value="3-5 ans">3-5 ans</option>
                <option value="5+ ans">5+ ans</option>
            </select>
            <label class="label" for="bio">Bio Courte (optionnel)</label>
            <textarea id="bio" name="bio" rows="4" placeholder="Partagez votre parcours..."></textarea>
            <div class="actions">
                <button type="button" class="btn btn-prev" onclick="goBack()">← Précédent</button>
                <button type="button" class="btn btn-next" onclick="goNext(3)">Continuer →</button>
            </div>
        </div>

        <!-- MENTOR STEP 3: Teaching -->
        <div id="step-3" class="hidden">
            <h1>Votre enseignement</h1>
            <p class="subtitle">Définissez votre domaine et le format de vos cours.</p>
            <label class="label">Catégories d'enseignement (plusieurs possibles)</label>
            <div class="tag-group" id="mentor-categories">
                <div class="tag" data-value="Design">Design</div>
                <div class="tag" data-value="Développement">Développement</div>
                <div class="tag" data-value="Marketing">Marketing</div>
                <div class="tag" data-value="Business">Business</div>
                <div class="tag" data-value="Photographie">Photographie</div>
                <div class="tag" data-value="Musique">Musique</div>
                <div class="tag" data-value="Langues">Langues</div>
                <div class="tag" data-value="Bien-être">Bien-être</div>
            </div>
            <input type="hidden" name="categories[]" id="categories-input">

            <label class="label">Type de cours</label>
            <div class="type-card" data-value="Sessions live" onclick="selectTeachingStyle(this)">
                <span style="font-size:20px">🎥</span>
                <div><strong style="font-size: 15px;">Cours avec sessions live</strong><p style="margin: 0; font-size:12px; color:var(--text-muted)">Intégration calendrier & planning</p></div>
                <div class="radio-dot"></div>
            </div>
            <div class="type-card" data-value="Formation enregistrée" onclick="selectTeachingStyle(this)">
                <span style="font-size:20px">📼</span>
                <div><strong style="font-size: 15px;">Formation enregistrée</strong><p style="margin: 0; font-size:12px; color:var(--text-muted)">Accessible en replay à tout moment</p></div>
                <div class="radio-dot"></div>
            </div>
            <div class="type-card" data-value="Les deux formats" onclick="selectTeachingStyle(this)">
                <span style="font-size:20px">⚡</span>
                <div><strong style="font-size: 15px;">Les deux formats</strong><p style="margin: 0; font-size:12px; color:var(--text-muted)">Maximum de flexibilité</p></div>
                <div class="radio-dot"></div>
            </div>
            <input type="hidden" name="teaching_style" id="teaching-style-input">

            <div class="actions">
                <button type="button" class="btn btn-prev" onclick="goBack()">← Précédent</button>
                <button type="button" class="btn btn-next" onclick="goNext(4)">Continuer →</button>
            </div>
        </div>

        <!-- MENTOR STEP 4: Plan -->
        <div id="step-4" class="hidden">
            <h1>Choisissez votre formule</h1>
            <p class="subtitle">Commencez gratuitement et évoluez selon vos besoins.<br>Changez à tout moment.</p>
            
            <div class="plan-card" data-value="free" onclick="selectPlan(this)">
                <div class="plan-header">
                    <div class="plan-title"><span style="font-size: 20px;">♔</span> Gratuit</div>
                    <div class="plan-price">0€</div>
                </div>
                <ul class="feature-grid"><li>3 cours max</li><li>100 apprenants</li><li>1 session/mois</li><li>Communauté de base</li></ul>
            </div>

            <div class="plan-card pro" data-value="pro" onclick="selectPlan(this)">
                <div class="badge-rec">★ Recommandé</div>
                <div class="plan-header">
                    <div class="plan-title" style="color: #111827;"><span style="font-size: 20px; color: #4f46e5;">♔</span> Pro</div>
                    <div class="plan-price" style="color: #4f46e5;">29€<span>/mois</span></div>
                </div>
                <ul class="feature-grid"><li>Cours illimités</li><li>Apprenants illimités</li><li>Sessions live illimitées</li><li>Email marketing</li><li>Analytiques avancées</li><li>Mentor IA inclus</li></ul>
            </div>

            <div class="plan-card" data-value="team" onclick="selectPlan(this)">
                <div class="plan-header">
                    <div class="plan-title"><span style="font-size: 20px; color: #8B5CF6;">♔</span> Équipe</div>
                    <div class="plan-price" style="color: #8B5CF6;">99€<span>/mois</span></div>
                </div>
                <ul class="feature-grid"><li>Tout Plan Pro</li><li>Multi-éducateurs (5)</li><li>Tableau de bord équipe</li><li>Support prioritaire</li><li>API & intégrations</li></ul>
            </div>
            <input type="hidden" name="plan_type" id="plan-type-input" value="free">

            <div class="actions">
                <button type="button" class="btn btn-prev" onclick="goBack()">← Précédent</button>
                <button type="submit" class="btn btn-next">Créer mon espace éducateur</button>
            </div>
        </div>

    <?php else: ?>
        <!-- LEARNER STEP 2: Goals -->
        <div id="step-2" class="hidden">
            <h1>Vos objectifs d'apprentissage</h1>
            <p class="subtitle">On personnalise votre expérience selon votre profil et vos ambitions.</p>
            
            <label class="label">Objectif Principal</label>
            <div class="grid-2">
                <div class="selectable-card obj-card" data-value="Changer de carrière" onclick="selectLearnerGoal(this)">
                    <span class="card-icon">💼</span>
                    <div class="card-title">Changer de carrière</div>
                    <p class="card-desc">Se reconvertir dans un nouveau domaine</p>
                </div>
                <div class="selectable-card obj-card" data-value="Monter en compétences" onclick="selectLearnerGoal(this)">
                    <span class="card-icon">📈</span>
                    <div class="card-title">Monter en compétences</div>
                    <p class="card-desc">Progresser dans mon domaine actuel</p>
                </div>
                <div class="selectable-card obj-card" data-value="Par passion" onclick="selectLearnerGoal(this)">
                    <span class="card-icon">🖤</span>
                    <div class="card-title">Par passion</div>
                    <p class="card-desc">Apprendre par curiosité et plaisir</p>
                </div>
                <div class="selectable-card obj-card" data-value="Trouver un emploi" onclick="selectLearnerGoal(this)">
                    <span class="card-icon">🔍</span>
                    <div class="card-title">Trouver un emploi</div>
                    <p class="card-desc">Obtenir des certifications reconnues</p>
                </div>
            </div>
            <input type="hidden" name="main_goal" id="main-goal-input">

            <label class="label">Votre Niveau Actuel</label>
            <div class="grid-3">
                <div class="selectable-card lvl-card" data-value="Débutant" onclick="selectLearnerLevel(this)">
                    <div class="card-title">Débutant</div>
                    <p class="card-desc">Je commence à zéro</p>
                </div>
                <div class="selectable-card lvl-card" data-value="Intermédiaire" onclick="selectLearnerLevel(this)">
                    <div class="card-title">Intermédiaire</div>
                    <p class="card-desc">J'ai quelques bases</p>
                </div>
                <div class="selectable-card lvl-card" data-value="Avancé" onclick="selectLearnerLevel(this)">
                    <div class="card-title">Avancé</div>
                    <p class="card-desc">Je veux approfondir</p>
                </div>
            </div>
            <input type="hidden" name="current_level" id="current-level-input">

            <label class="label" for="weekly_availability">Disponibilité par semaine</label>
            <select id="weekly_availability" name="weekly_availability">
                <option value="">Sélectionnez une option...</option>
                <option value="1 à 3 heures">1 à 3 heures</option>
                <option value="3 à 5 heures">3 à 5 heures</option>
                <option value="Plus de 5 heures">Plus de 5 heures</option>
            </select>

            <div class="actions">
                <button type="button" class="btn btn-prev" onclick="goBack()">← Précédent</button>
                <button type="button" class="btn btn-next" onclick="goNext(3)">Continuer →</button>
            </div>
        </div>

        <!-- LEARNER STEP 3: Interests -->
        <div id="step-3" class="hidden">
            <h1>Vos centres d'intérêt</h1>
            <p class="subtitle">Choisissez les domaines qui vous passionnent pour des recommandations personnalisées.</p>
            
            <div class="tag-group" id="learner-interests">
                <div class="tag" data-value="Design">Design</div>
                <div class="tag" data-value="Développement">Développement</div>
                <div class="tag" data-value="Marketing">Marketing</div>
                <div class="tag" data-value="Business">Business</div>
                <div class="tag" data-value="Photographie">Photographie</div>
                <div class="tag" data-value="Musique">Musique</div>
                <div class="tag" data-value="Langues">Langues</div>
                <div class="tag" data-value="Finance">Finance</div>
                <div class="tag" data-value="Bien-être">Bien-être</div>
                <div class="tag" data-value="Sciences">Sciences</div>
                <div class="tag" data-value="Droit">Droit</div>
                <div class="tag" data-value="Cuisine">Cuisine</div>
            </div>
            <input type="hidden" name="interests[]" id="interests-input">

            <div class="summary-box">
                <div class="summary-title">Ce qui vous attend</div>
                <ul class="summary-list">
                    <li><span>🎓</span> Accès à votre tableau de bord personnel</li>
                    <li><span>📚</span> Formations recommandées selon vos intérêts</li>
                    <li><span>👥</span> Accès à la communauté d'apprenants</li>
                    <li><span>🏆</span> Certifications après chaque parcours</li>
                </ul>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-prev" onclick="goBack()">← Précédent</button>
                <button type="submit" class="btn btn-next">Commencer mon parcours</button>
            </div>
        </div>
    <?php endif; ?>

</form>
<div class="footer-text" id="step-indicator">Étape 1 sur <?= $isMentor ? '4' : '3' ?></div>

<script src="/assets/js/inscription_<?= $isMentor ? 'mentor' : 'apprenant' ?>.js"></script>
<script>
// Specialized handlers for the PHP-integrated form
function selectTeachingStyle(el) {
    document.querySelectorAll('.type-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('teaching-style-input').value = el.dataset.value;
}

function selectPlan(el) {
    document.querySelectorAll('.plan-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('plan-type-input').value = el.dataset.value;
}

function selectLearnerGoal(el) {
    document.querySelectorAll('.obj-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('main-goal-input').value = el.dataset.value;
}

function selectLearnerLevel(el) {
    document.querySelectorAll('.lvl-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('current-level-input').value = el.dataset.value;
}

// Multi-select tags
document.querySelectorAll('.tag-group .tag').forEach(tag => {
    tag.onclick = () => {
        tag.classList.toggle('selected');
        const container = tag.closest('.tag-group');
        const isMentor = container.id === 'mentor-categories';
        const inputId = isMentor ? 'categories-input' : 'interests-input';
        const selected = Array.from(container.querySelectorAll('.tag.selected')).map(t => t.dataset.value);
        
        // We need to handle multiple hidden inputs for array submission
        const form = document.getElementById('master-onboarding');
        // Clear existing
        form.querySelectorAll(`input[name="${isMentor ? 'categories' : 'interests'}[]"]`).forEach(i => i.remove());
        // Add new
        selected.forEach(val => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = isMentor ? 'categories[]' : 'interests[]';
            hidden.value = val;
            form.appendChild(hidden);
        });
    };
});
</script>

<?php
$content = ob_get_clean();
$title   = 'Créer un compte';
require __DIR__ . '/../layouts/auth.php';

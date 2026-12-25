<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/categories.php';
require_once __DIR__ . '/src/plantes.php';
require_once __DIR__ . '/src/dashboard.php';

$categories = getCategories($pdo);

$erreurs = [];
$valeurs = ['nom' => '', 'categorie_id' => '', 'prix_vente' => '', 'stock' => '', 'seuil_alerte' => ''];
$planteId = isset($_GET['modifier']) ? (int) $_GET['modifier'] : 0;

if ($planteId > 0) {
    $planteAModifier = getPlanteById($pdo, $planteId);
    if ($planteAModifier !== null) {
        $valeurs = [
                'nom' => $planteAModifier['nom'],
                'categorie_id' => (string) $planteAModifier['categorie_id'],
                'prix_vente' => (string) $planteAModifier['prix_vente'],
                'stock' => (string) $planteAModifier['stock'],
                'seuil_alerte' => (string) $planteAModifier['seuil_alerte'],
        ];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    $idSupprimer = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    if ($idSupprimer > 0 && planteEstCommandee($pdo, $idSupprimer)) {
        $_SESSION['message_erreur'] = 'Suppression refusée : cette plante a déjà été commandée.';
    } elseif ($idSupprimer > 0) {
        supprimerPlante($pdo, $idSupprimer);
        $_SESSION['message'] = 'Plante supprimée avec succès.';
    }

    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = [
            'nom' => trim($_POST['nom'] ?? ''),
            'categorie_id' => $_POST['categorie_id'] ?? '',
            'prix_vente' => trim($_POST['prix_vente'] ?? ''),
            'stock' => trim($_POST['stock'] ?? ''),
            'seuil_alerte' => trim($_POST['seuil_alerte'] ?? ''),
    ];

    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    }
    if ($valeurs['categorie_id'] === '') {
        $erreurs['categorie_id'] = 'La catégorie est obligatoire.';
    }
    if (!is_numeric($valeurs['prix_vente']) || (float) $valeurs['prix_vente'] <= 0) {
        $erreurs['prix_vente'] = 'Le prix doit être supérieur à 0.';
    }
    if (!is_numeric($valeurs['stock']) || (int) $valeurs['stock'] < 0) {
        $erreurs['stock'] = 'Le stock doit être supérieur ou égal à 0.';
    }
    if (!is_numeric($valeurs['seuil_alerte']) || (int) $valeurs['seuil_alerte'] < 0) {
        $erreurs['seuil_alerte'] = 'Le seuil doit être supérieur ou égal à 0.';
    }

    if ($erreurs === []) {
        $idPost = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($idPost > 0) {
            modifierPlante(
                    $pdo,
                    $idPost,
                    $valeurs['nom'],
                    (float) $valeurs['prix_vente'],
                    (int) $valeurs['stock'],
                    (int) $valeurs['seuil_alerte'],
                    (int) $valeurs['categorie_id']
            );
            $_SESSION['message'] = 'Plante modifiée avec succès.';
        } else {
            ajouterPlante(
                    $pdo,
                    $valeurs['nom'],
                    (float) $valeurs['prix_vente'],
                    (int) $valeurs['stock'],
                    (int) $valeurs['seuil_alerte'],
                    (int) $valeurs['categorie_id']
            );
            $_SESSION['message'] = 'Plante ajoutée avec succès.';
        }

        header('Location: index.php');
        exit;
    }
}

$recherche = trim($_GET['recherche'] ?? '');
$categorieId = isset($_GET['categorie_id']) && $_GET['categorie_id'] !== ''
        ? (int) $_GET['categorie_id']
        : null;

$plantes = getPlantes($pdo, $recherche, $categorieId);
$stats = getStatistiques($pdo);
$plantesCritiques = getPlantesCritiques($pdo);
?>

<?php require __DIR__ . '/includes/header.php'; ?>
<main id="top" class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 w-full flex-1 py-6 md:py-10 space-y-10">
    <!-- Fil d'Ariane -->
    <nav aria-label="Fil d'Ariane" class="text-xs md:text-sm text-[#005F9E]">
        <ol class="flex items-center gap-2 flex-wrap">
            <li><a href="#top" class="hover:text-[#008080] hover:underline">Accueil</a></li>
            <li aria-hidden="true" class="text-[#CFB53B] font-bold">&diams;</li>
            <li class="font-semibold text-[#008080]" aria-current="page">Gestion de Pépinière</li>
        </ol>
    </nav>

    <!-- message  -->
    <?php if (!empty($_SESSION['message'])): ?>
        <p class="rounded-xl border border-green-300 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
            <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['message_erreur'])): ?>
        <p class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
            <?= htmlspecialchars($_SESSION['message_erreur'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php unset($_SESSION['message_erreur']); ?>
    <?php endif; ?>
    <!-- TABLEAU DE BORD KPIs -->
    <section id="dashboard" aria-labelledby="dashboard-title" class="space-y-6">
        <div class="rounded-2xl border border-[#CFB53B]/60 bg-linear-to-br from-[#FFF8DF] to-[#FFFFF7] p-5 sm:p-8">
            <div>
                <h1 id="dashboard-title" class="font-['Cormorant_Garamond',serif] text-4xl font-bold leading-tight text-[#006b69] sm:text-5xl">
                    Tableau de bord
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-[#4e6160] sm:text-base">
                    Consultez le stock de la pépinière.
                </p>
                <nav class="mt-4 flex flex-wrap gap-2" aria-label="Raccourcis du tableau de bord">
                    <a
                            class="inline-flex min-h-11 items-center rounded-lg bg-[#006b69] px-4 text-sm font-semibold text-white hover:bg-[#005653] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#006b69]"
                            href="#catalogue"
                    >Voir l’inventaire</a>
                </nav>
            </div>

            <dl class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" aria-live="polite">
                <div class="rounded-2xl border border-[#E8DEB6] bg-[#FFFEFA] p-5 shadow-sm">
                    <dt class="text-sm font-semibold text-[#4e6160]">Références</dt>
                    <dd id="kpi-references" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]"><?= $stats['references'] ?></dd>
                </div>
                <div class="rounded-2xl border border-[#E8DEB6] bg-[#FFFEFA] p-5 shadow-sm">
                    <dt class="text-sm font-semibold text-[#4e6160]">Unités en stock</dt>
                    <dd id="kpi-quantity" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]"><?= $stats['unites'] ?></dd>
                </div>
                <div class="rounded-2xl border border-[#E8DEB6] bg-[#FFFEFA] p-5 shadow-sm">
                    <dt class="text-sm font-semibold text-[#4e6160]">Valeur de l’inventaire</dt>
                    <dd id="kpi-value" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]"><?= number_format($stats['valeur_stock'], 2, ',', ' ') ?> DH</dd>
                </div>
                <div class="rounded-2xl border border-[#E8DEB6] bg-[#FFFEFA] p-5 shadow-sm">
                    <dt class="text-sm font-semibold text-[#4e6160]">Recettes livrées</dt>
                    <dd id="kpi-recettes" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]"><?= number_format($stats['recettes'], 2, ',', ' ') ?> DH</dd>
                </div>
            </dl>
        </div>
    </section>
    <?php if (!empty($plantesCritiques)): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50/70 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-['Cormorant_Garamond',serif] text-2xl font-bold text-red-700">Stock critique</h2>
                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800 ring-1 ring-red-200">
              <?= count($plantesCritiques) ?> plantes à réapprovisionner
            </span>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($plantesCritiques as $planteCritique): ?>
                    <?php $pourcentage = $planteCritique['seuil_alerte'] > 0 ? min(100, (int) round($planteCritique['stock'] / $planteCritique['seuil_alerte'] * 100)) : 100; ?>
                    <article class="rounded-xl border border-red-100 bg-white/80 p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-semibold text-[#1A2626]"><?= htmlspecialchars($planteCritique['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-bold text-red-800">Critique</span>
                        </div>
                        <p class="mt-1 text-sm text-[#4e6160]">
                            Stock <strong class="text-red-700"><?= (int) $planteCritique['stock'] ?></strong>
                            / seuil <?= (int) $planteCritique['seuil_alerte'] ?>
                        </p>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-red-100" aria-hidden="true">
                            <div class="h-full rounded-full bg-red-500" style="width: <?= $pourcentage ?>%"></div>
                        </div>
                        <a href="index.php?modifier=<?= (int) $planteCritique['id'] ?>#formulaire-plante"
                           class="mt-3 inline-block text-sm font-semibold text-[#006b69] hover:underline">
                            Modifier le stock
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <!-- Séparateur Floral Art Nouveau -->
    <div class="flex items-center justify-center gap-4" aria-hidden="true">
        <span class="h-px flex-1 bg-linear-to-r from-transparent via-[#CFB53B] to-[#CFB53B]"></span>
        <svg class="w-9 h-9 text-[#CFB53B]" viewBox="0 0 36 36" fill="none">
            <path
                    d="M18 4C20.5 11 25 15.5 32 18C25 20.5 20.5 25 18 32C15.5 25 11 20.5 4 18C11 15.5 15.5 11 18 4Z"
                    fill="#FFFDD0"
                    stroke="currentColor"
                    stroke-width="1.5"
            />
            <circle cx="18" cy="18" r="3" fill="#008080" />
        </svg>
        <span class="h-px flex-1 bg-linear-to-r from-transparent via-[#CFB53B] to-[#CFB53B]"></span>
    </div>
    <!-- INVENTAIRE (RECHERCHE, FILTRES, TRI & CARTES) -->
    <section id="catalogue" aria-labelledby="catalogue-title" class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 border-b border-[#CFB53B]/70 pb-3">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#800020] font-semibold">Collection Botanique</p>
                <h2
                        id="catalogue-title"
                        class="font-['Cormorant_Garamond',serif] text-2xl md:text-3xl font-bold text-[#008080]"
                >
                    Inventaire des Plantes
                </h2>
                <p class="text-xs md:text-sm text-[#1A2626]/75 mt-0.5">
                    Recherchez par nom, filtrez par catégorie et surveillez les stocks critiques (stock &le; seuil d'alerte).
                </p>
            </div>
            <span
                    id="results-count"
                    class="text-xs md:text-sm font-semibold text-[#005F9E] bg-[#FFFDD0] border border-[#CFB53B]/80 px-3 py-1 rounded-full w-fit"
            >
            <?= count($plantes) ?> références
          </span>
        </div>
        <!-- Barre d'outils : Recherche + Filtre Catégorie + Tri -->
        <form method="get" action="index.php">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5 relative">
                    <label for="search-input" class="sr-only">Rechercher une plante</label>
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#008080]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                            />
                        </svg>
                    </div>
                    <input
                            type="search"
                            id="search-input"
                            name="recherche"
                            value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Rechercher par nom..."
                            class="nouveau-input w-full bg-[#FFFFF0] rounded-xl py-2.5 pl-10 pr-4 text-sm text-[#1A2626] placeholder-[#1A2626]/45"
                    />
                </div>
                <div class="md:col-span-4">
                    <label for="category-filter" class="sr-only">Filtrer par catégorie</label>
                    <select
                            id="category-filter"
                            name="categorie_id"
                            class="nouveau-input w-full bg-[#FFFFF0] rounded-xl py-2.5 px-3.5 text-sm text-[#1A2626]"
                    >
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option
                                    value="<?= (int) $categorie['id'] ?>"
                                    <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit" class="rounded-xl bg-[#006b69] px-5 py-2.5 text-sm font-semibold text-white">Rechercher</button>
                <a href="index.php" class="rounded-xl border border-[#CFB53B] px-5 py-2.5 text-sm font-semibold text-[#006b69]">Réinitialiser</a>
            </div>
        </form>
        <!-- Zone Empty State / Messages dynamiques -->
        <div id="plants-feedback" aria-live="polite" class="hidden ornate-frame bg-[#FFFDD0]/60 p-10 text-center">
            <p class="font-['Cormorant_Garamond',serif] font-bold text-2xl text-[#008080]">Aucune plante trouvée</p>
            <p class="text-sm text-[#1A2626]/75 mt-1">
                Essayez de modifier votre recherche ou de réinitialiser les filtres.
            </p>
        </div>
        <!-- Grille Responsive des Plantes -->
        <p id="plant-delete-feedback" role="status" class="hidden rounded-lg border px-4 py-3 text-sm font-medium"></p>
        <div id="plants-grid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($plantes as $plante): ?>
                <article class="rounded-2xl border border-[#CFB53B]/60 bg-[#FFFFF7] p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <h3 class="font-['Cormorant_Garamond',serif] text-2xl font-bold leading-tight text-[#006b69]">
                        <?= htmlspecialchars($plante['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p class="text-sm">
                        <?= htmlspecialchars($plante['categorie'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="mt-4 text-2xl font-bold text-[#1A2626]">
                        <?= number_format((float) $plante['prix_vente'], 2, ',', ' ') ?> DH
                    </p>

                    <p class="mt-2 inline-flex rounded-full bg-[#F3F5E7] px-3 py-1 text-sm font-semibold text-[#006b69]">Stock : <?= (int) $plante['stock'] ?></p>

                    <p class="mt-2 text-sm text-slate-600">Seuil d'alerte : <?= (int) $plante['seuil_alerte'] ?></p>

                    <?php if ((int) $plante['stock'] <= (int) $plante['seuil_alerte']): ?>
                        <span class="mt-2 inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800 ring-1 ring-red-200">
                Stock critique
            </span>
                    <?php endif; ?>

                    <div class="mt-4 flex gap-2">
                        <a href="index.php?modifier=<?= (int) $plante['id'] ?>#formulaire-plante" class="flex-1 rounded-lg border border-[#006b69] px-3 py-2 text-center text-sm font-semibold text-[#006b69] hover:bg-[#006b69] hover:text-white">Modifier</a>
                        <form method="post" action="index.php" class="flex-1"
                              onsubmit="return confirm('Supprimer cette plante ?');">
                            <input type="hidden" name="action" value="supprimer" />
                            <input type="hidden" name="id" value="<?= (int) $plante['id'] ?>" />
                            <button type="submit" class="w-full rounded-lg border border-[#800020] px-3 py-2 text-sm font-semibold text-[#800020] hover:bg-[#800020] hover:text-white">Supprimer</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>        </div>
    </section>
    <!-- FORMULAIRE CRUD ACCESSIBLE (AJOUT / MODIFICATION) -->
    <section id="formulaire-plante" aria-labelledby="form-title" class="overflow-hidden rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] shadow-sm">
        <div class="border-b border-[#DCCB8C] bg-[#F3F5E7] px-5 py-6 sm:px-8">
            <h2 id="form-title" class="font-['Cormorant_Garamond',serif] text-3xl font-bold leading-tight text-[#006b69] sm:text-4xl">Ajouter ou modifier une plante</h2>
            <p class="mt-2 text-sm text-[#4E6160]">Les champs marqués d'un astérisque (*) sont obligatoires.</p>
        </div>

        <form id="plant-form" method="post" action="index.php" class="p-5 sm:p-8">
            <input type="hidden" id="plant-id" name="id" value="<?= $planteId ?>" />
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="min-w-0">
                    <label for="plant-name" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Nom <span aria-hidden="true" class="text-[#800020]">*</span></label>
                    <input type="text" id="plant-name" name="nom" required placeholder="Ex. Menthe Verte"
                           value="<?= htmlspecialchars($valeurs['nom'], ENT_QUOTES, 'UTF-8') ?>"
                           class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69]" />
                    <?php if (!empty($erreurs['nom'])): ?>
                        <p class="mt-1.5 text-xs font-semibold text-[#800020]"><?= htmlspecialchars($erreurs['nom'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="min-w-0">
                    <label for="plant-category" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Catégorie <span aria-hidden="true" class="text-[#800020]">*</span></label>
                    <select id="plant-category" name="categorie_id" required class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69]">
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie['id'] ?>" <?= (int) $valeurs['categorie_id'] === (int) $categorie['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($erreurs['categorie_id'])): ?>
                        <p class="mt-1.5 text-xs font-semibold text-[#800020]"><?= htmlspecialchars($erreurs['categorie_id'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="min-w-0">
                    <label for="plant-price" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Prix de vente (DH) <span aria-hidden="true" class="text-[#800020]">*</span></label>
                    <input type="number" id="plant-price" name="prix_vente" min="0.01" step="0.01" required placeholder="Ex. 25.00"
                           value="<?= htmlspecialchars($valeurs['prix_vente'], ENT_QUOTES, 'UTF-8') ?>"
                           class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69]" />
                    <?php if (!empty($erreurs['prix_vente'])): ?>
                        <p class="mt-1.5 text-xs font-semibold text-[#800020]"><?= htmlspecialchars($erreurs['prix_vente'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="min-w-0">
                    <label for="plant-quantity" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Stock <span aria-hidden="true" class="text-[#800020]">*</span></label>
                    <input type="number" id="plant-quantity" name="stock" min="0" step="1" required placeholder="Ex. 10"
                           value="<?= htmlspecialchars($valeurs['stock'], ENT_QUOTES, 'UTF-8') ?>"
                           class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69]" />
                    <?php if (!empty($erreurs['stock'])): ?>
                        <p class="mt-1.5 text-xs font-semibold text-[#800020]"><?= htmlspecialchars($erreurs['stock'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>

                <div class="min-w-0">
                    <label for="plant-seuil" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Seuil d'alerte <span aria-hidden="true" class="text-[#800020]">*</span></label>
                    <input type="number" id="plant-seuil" name="seuil_alerte" min="0" step="1" required placeholder="Ex. 5"
                           value="<?= htmlspecialchars($valeurs['seuil_alerte'], ENT_QUOTES, 'UTF-8') ?>"
                           class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69]" />
                    <?php if (!empty($erreurs['seuil_alerte'])): ?>
                        <p class="mt-1.5 text-xs font-semibold text-[#800020]"><?= htmlspecialchars($erreurs['seuil_alerte'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-[#DCCB8C] pt-5 sm:flex-row sm:justify-end">
                <button type="button" id="cancel-edit-btn" class="hidden min-h-11 cursor-pointer rounded-lg border border-[#9AAEA1] bg-white px-5 py-2.5 text-sm font-semibold text-[#006b69] hover:bg-[#F3F5E7]">Annuler la modification</button>
                <button type="submit" id="submit-plant-btn" class="min-h-11 cursor-pointer rounded-lg bg-[#006b69] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#005653]">Enregistrer la plante</button>
            </div>
        </form>
    </section>

    <dialog
            id="plant-delete-dialog"
            aria-labelledby="plant-delete-title"
            aria-describedby="plant-delete-message"
            class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#CFB53B] bg-[#FFFFF0] p-5 text-[#1A2626] shadow-xl backdrop:bg-black/50"
    >
        <h2 id="plant-delete-title" class="text-xl font-bold text-[#800020]">Supprimer la plante</h2>
        <p id="plant-delete-message" class="mt-2 text-sm"></p>

        <form method="dialog" class="mt-5 flex flex-wrap justify-end gap-2">
            <button
                    type="submit"
                    value="cancel"
                    autofocus
                    class="rounded-lg border border-[#CFB53B] px-4 py-2 text-sm font-semibold"
            >
                Annuler
            </button>
            <button
                    type="submit"
                    value="confirm"
                    class="rounded-lg bg-[#800020] px-4 py-2 text-sm font-semibold text-white"
            >
                Supprimer
            </button>
        </form>
    </dialog>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

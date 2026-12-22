<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/categories.php';

$categories = getCategories($pdo);
require_once __DIR__ . '/src/plantes.php';

$plantes = getPlantes($pdo);

?>

<!doctype html>
<html lang="fr" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="FloraDesk — Gestion de pépinière, suivi d'inventaire et météo agricole en temps réel."
    />
    <title>FloraDesk — Gestion de Pépinière &amp; Météo Agricole</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./style.css" />

  </head>
  <body
    class="nouveau-canvas bg-[#FFFFF0] text-[#1A2626] font-['Plus_Jakarta_Sans',sans-serif] min-h-screen flex flex-col justify-between antialiased overflow-x-clip selection:bg-[#008080] selection:text-[#FFFFF0]"
  >
    <header class="bg-[#008080] text-[#FFFFF0] sticky top-0 z-50 border-b-2 border-[#CFB53B] shadow-md">
      <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 h-16 md:h-18 flex items-center justify-between">
        <!-- Emblème Floral & Logo FloraDesk -->
        <a
          href="#top"
          class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-[#CFB53B] rounded-lg"
          aria-label="FloraDesk - Accueil"
        >
          <div class="h-10 w-10 shrink-0 overflow-hidden rounded-full border-2 border-[#CFB53B] bg-[#FFFFF0]">
            <img src="./data/plant-placeholder.svg" alt="" class="block h-full w-full scale-150 object-contain" />
          </div>

          <div>
            <span
              class="font-['Cormorant_Garamond',serif] font-bold text-2xl tracking-wide text-[#FFFFF0] block leading-none"
            >
              FloraDesk
            </span>
            <span class="text-[11px] text-[#FFFDD0]/90 tracking-[0.16em] uppercase block mt-0.5">
              Pépinière &amp; Météo
            </span>
          </div>
        </a>
        <!-- Navigation Desktop & Tablette -->
        <nav class="hidden md:flex items-center gap-7 text-sm font-medium" aria-label="Navigation principale">
          <a href="#dashboard" class="text-[#FFFFF0] font-semibold border-b-2 border-[#CFB53B] pb-1 transition-colors">
            Tableau de bord
          </a>
          <a
            href="#catalogue"
            class="text-[#FFFDD0]/85 hover:text-[#FFFFF0] border-b-2 border-transparent hover:border-[#E0B0FF] pb-1 transition-colors"
          >
            Inventaire
          </a>
          <a
            href="#formulaire-plante"
            class="bg-[#FFFDD0] hover:bg-[#FFFFF0] text-[#008080] border border-[#CFB53B] px-4 py-2 rounded-tl-xl rounded-br-xl rounded-tr-sm rounded-bl-sm font-semibold shadow-xs transition-all"
          >
            + Ajouter une plante
          </a>
        </nav>
        <!-- Navigation mobile -->
        <details id="mobile-nav" class="md:hidden">
          <summary
            class="inline-flex items-center justify-center p-1.5 text-[#FFFFF0] border border-[#CFB53B]/70 rounded-lg cursor-pointer select-none focus:outline-none focus:ring-2 focus:ring-[#CFB53B]"
          >
            <span class="sr-only">Menu de navigation</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </summary>
          <nav
            aria-label="Navigation mobile"
            class="fixed inset-x-0 top-16 bg-[#006666] border-t border-[#CFB53B]/60 px-4 py-3 space-y-1.5 shadow-md"
          >
            <a
              href="#dashboard"
              class="block py-2 px-3 rounded-lg text-sm font-semibold bg-[#FFFFF0]/15 text-[#FFFFF0] border-l-2 border-[#CFB53B]"
            >
              Tableau de bord
            </a>
            <a
              href="#catalogue"
              class="block py-2 px-3 rounded-lg text-sm font-medium text-[#FFFDD0]/90 hover:text-[#FFFFF0] hover:bg-[#FFFFF0]/10"
            >
              Inventaire
            </a>
            <a
              href="#formulaire-plante"
              class="block py-2 px-3 rounded-lg text-sm font-semibold text-[#008080] bg-[#FFFDD0] border border-[#CFB53B] mt-2 text-center"
            >
              + Ajouter une plante
            </a>
          </nav>
        </details>
      </div>
    </header>
    <!-- CONTENU PRINCIPAL -->
    <main id="top" class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 w-full flex-1 py-6 md:py-10 space-y-10">
      <!-- Fil d'Ariane -->
      <nav aria-label="Fil d'Ariane" class="text-xs md:text-sm text-[#005F9E]">
        <ol class="flex items-center gap-2 flex-wrap">
          <li><a href="#top" class="hover:text-[#008080] hover:underline">Accueil</a></li>
          <li aria-hidden="true" class="text-[#CFB53B] font-bold">&diams;</li>
          <li class="font-semibold text-[#008080]" aria-current="page">Gestion de Pépinière</li>
        </ol>
      </nav>
      <!-- TABLEAU DE BORD KPIs + MÉTÉO AGRICOLE -->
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

    <dl class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3" aria-live="polite">
      <div class="rounded-xl border border-[#E8DEB6] bg-[#FFFEFA] p-4">
        <dt class="text-sm font-semibold text-[#4e6160]">Références</dt>
        <dd id="kpi-references" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]">—</dd>
      </div>
      <div class="rounded-xl border border-[#E8DEB6] bg-[#FFFEFA] p-4">
        <dt class="text-sm font-semibold text-[#4e6160]">Unités en stock</dt>
        <dd id="kpi-quantity" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]">—</dd>
      </div>
      <div class="rounded-xl border border-[#E8DEB6] bg-[#FFFEFA] p-4">
        <dt class="text-sm font-semibold text-[#4e6160]">Valeur de l’inventaire</dt>
        <dd id="kpi-value" class="mt-1 font-['Cormorant_Garamond',serif] text-4xl font-bold leading-none text-[#006b69]">—</dd>
      </div>
    </dl>
  </div>
</section>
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
              Recherchez par nom commun ou scientifique, filtrez par catégorie et surveillez les stocks critiques (&le;
              5).
            </p>
          </div>
          <span
            id="results-count"
            class="text-xs md:text-sm font-semibold text-[#005F9E] bg-[#FFFDD0] border border-[#CFB53B]/80 px-3 py-1 rounded-full w-fit"
          >
            120 références
          </span>
        </div>
        <!-- Barre d'outils : Recherche + Filtre Catégorie + Tri -->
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
              placeholder="Rechercher (ex. Menthe, Mentha spicata...)"
              class="nouveau-input w-full bg-[#FFFFF0] rounded-xl py-2.5 pl-10 pr-4 text-sm text-[#1A2626] placeholder-[#1A2626]/45"
            />
          </div>
          <div class="md:col-span-4">
            <label for="category-filter" class="sr-only">Filtrer par catégorie</label>
            <select
              id="category-filter"
              class="nouveau-input w-full bg-[#FFFFF0] rounded-xl py-2.5 px-3.5 text-sm text-[#1A2626]"
            >
              <option value="all">Toutes les catégories</option>
              <option value="Aromatique">Aromatique</option>
              <option value="Plante d'intérieur">Plante d'intérieur</option>
              <option value="Arbre fruitier">Arbre fruitier</option>
              <option value="Succulente">Succulente</option>
              <option value="Plante ornementale">Plante ornementale</option>
            </select>
          </div>
          <div class="md:col-span-3">
            <label for="sort-select" class="sr-only">Trier l'inventaire</label>
            <select
              id="sort-select"
              class="nouveau-input w-full bg-[#FFFFF0] rounded-xl py-2.5 px-3.5 text-sm text-[#1A2626]"
            >
              <option value="default">Tri : Par défaut</option>
              <option value="name-asc">Nom (A &rarr; Z)</option>
              <option value="name-desc">Nom (Z &rarr; A)</option>
              <option value="price-asc">Prix (croissant)</option>
              <option value="price-desc">Prix (décroissant)</option>
              <option value="quantity-asc">Stock (croissant)</option>
              <option value="quantity-desc">Stock (décroissant)</option>
            </select>
          </div>
        </div>
        <!-- Zone Empty State / Messages dynamiques -->
        <div id="plants-feedback" aria-live="polite" class="hidden ornate-frame bg-[#FFFDD0]/60 p-10 text-center">
          <p class="font-['Cormorant_Garamond',serif] font-bold text-2xl text-[#008080]">Aucune plante trouvée</p>
          <p class="text-sm text-[#1A2626]/75 mt-1">
            Essayez de modifier votre recherche ou de réinitialiser les filtres.
          </p>
        </div>
        <!-- Grille Responsive des Plantes -->
        <p id="plant-delete-feedback" role="status" class="hidden rounded-lg border px-4 py-3 text-sm font-medium"></p>
        <div id="plants-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<?php foreach ($plantes as $plante): ?>
    <article class="rounded-xl border border-[#CFB53B]/60 bg-[#FFFFF7] p-4">
        <h3 class="text-lg font-bold text-[#008080]">
            <?= htmlspecialchars($plante['nom'], ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <p class="text-sm">
            <?= htmlspecialchars($plante['categorie'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p class="mt-3 font-semibold">
            <?= number_format((float) $plante['prix_vente'], 2, ',', ' ') ?> DH
        </p>

        <p class="text-sm">Stock : <?= (int) $plante['stock'] ?></p>

        <?php if ((int) $plante['stock'] <= (int) $plante['seuil_alerte']): ?>
            <span class="mt-2 inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                Stock critique
            </span>
        <?php endif; ?>
    </article>
<?php endforeach; ?>        </div>
      </section>
      <!-- FORMULAIRE CRUD ACCESSIBLE (AJOUT / MODIFICATION) -->
     <section
  id="formulaire-plante"
  aria-labelledby="form-title"
  class="overflow-hidden rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] shadow-sm"
>
  <div class="border-b border-[#DCCB8C] bg-[#F3F5E7] px-5 py-6 sm:px-8">
    <h2
      id="form-title"
      class="font-['Cormorant_Garamond',serif] text-3xl font-bold leading-tight text-[#006b69] sm:text-4xl"
    >
      Ajouter ou modifier une plante
    </h2>
    <p class="mt-2 text-sm text-[#4E6160]">Les champs marqués d’un astérisque (*) sont obligatoires.</p>
  </div>

  <form id="plant-form" novalidate>
    <input type="hidden" id="plant-id" name="id" />

    <div class="grid gap-6 p-5 sm:p-8 lg:grid-cols-3 lg:gap-8">
      <div class="min-w-0 lg:col-span-2">
        <h3 class="text-base font-semibold text-[#1A2626]">Informations de la plante</h3>
        <div class="mt-4 grid gap-x-5 gap-y-4 sm:grid-cols-2">
          <div class="min-w-0">
            <label for="plant-name" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Nom commun <span aria-hidden="true" class="text-[#800020]">*</span>
            </label>
            <input
              type="text"
              id="plant-name"
              name="name"
              required
              placeholder="Ex. Menthe Verte"
              aria-invalid="false"
              aria-describedby="error-name"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            />
            <p id="error-name" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-scientific" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Nom scientifique
            </label>
            <input
              type="text"
              id="plant-scientific"
              name="scientificName"
              placeholder="Ex. Mentha spicata"
              aria-invalid="false"
              aria-describedby="error-scientific"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:italic placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            />
            <p id="error-scientific" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-category" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Catégorie <span aria-hidden="true" class="text-[#800020]">*</span>
            </label>
            <select
              id="plant-category"
              name="category"
              required
              aria-invalid="false"
              aria-describedby="error-category"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            >
              <option value="">Choisir une catégorie</option>
              <?php if (isset($categories)): ?>
                <?php foreach ($categories as $categorie): ?>
                  <?php $nom = htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8'); ?>
                  <option value="<?= $nom ?>"><?= $nom ?></option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="Aromatique">Aromatique</option>
                <option value="Plante d'intérieur">Plante d'intérieur</option>
                <option value="Arbre fruitier">Arbre fruitier</option>
                <option value="Succulente">Succulente</option>
                <option value="Plante ornementale">Plante ornementale</option>
              <?php endif; ?>
            </select>
            <p id="error-category" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-exposition" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Exposition <span aria-hidden="true" class="text-[#800020]">*</span>
            </label>
            <select
              id="plant-exposition"
              name="exposition"
              required
              aria-invalid="false"
              aria-describedby="error-exposition"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            >
              <option value="">Choisir l'exposition</option>
              <option value="Plein soleil">Plein soleil</option>
              <option value="Mi-ombre">Mi-ombre</option>
              <option value="Lumière indirecte">Lumière indirecte</option>
              <option value="Ombre">Ombre</option>
            </select>
            <p id="error-exposition" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-watering" class="mb-1.5 block text-sm font-medium text-[#1A2626]">Arrosage</label>
            <select
              id="plant-watering"
              name="watering"
              aria-invalid="false"
              aria-describedby="error-watering"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            >
              <option value="">Choisir la fréquence d’arrosage</option>
              <option value="Faible">Faible</option>
              <option value="Modéré">Modéré</option>
              <option value="Fréquent">Fréquent</option>
            </select>
            <p id="error-watering" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-image" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              URL de l’image <span class="font-normal text-[#4E6160]">(optionnel)</span>
            </label>
            <input
              type="url"
              id="plant-image"
              name="image"
              placeholder="https://images.unsplash.com/..."
              aria-invalid="false"
              aria-describedby="error-image"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            />
            <p id="error-image" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>
        </div>
      </div>

      <div class="min-w-0 self-start rounded-xl border border-[#DCCB8C] bg-[#FCF7E5] p-4 sm:p-5">
        <h3 class="text-base font-semibold text-[#1A2626]">Stock et prix</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
          <div class="min-w-0">
            <label for="plant-quantity" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Quantité en stock <span aria-hidden="true" class="text-[#800020]">*</span>
            </label>
            <input
              type="number"
              id="plant-quantity"
              name="quantity"
              min="0"
              step="1"
              required
              placeholder="Ex. 10"
              aria-invalid="false"
              aria-describedby="error-quantity"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            />
            <p id="error-quantity" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>

          <div class="min-w-0">
            <label for="plant-price" class="mb-1.5 block text-sm font-medium text-[#1A2626]">
              Prix unitaire (DH) <span aria-hidden="true" class="text-[#800020]">*</span>
            </label>
            <input
              type="number"
              id="plant-price"
              name="price"
              min="0.01"
              step="0.5"
              required
              placeholder="Ex. 25.00"
              aria-invalid="false"
              aria-describedby="error-price"
              class="min-h-11 w-full rounded-lg border border-[#AAB8AB] bg-white px-3 py-2.5 text-sm text-[#1A2626] placeholder:text-[#667370] focus:border-[#006b69] focus:outline-2 focus:outline-offset-1 focus:outline-[#006b69] aria-invalid:border-[#800020]"
            />
            <p id="error-price" class="mt-1.5 hidden text-xs font-semibold text-[#800020]" aria-live="polite"></p>
          </div>
        </div>
      </div>
    </div>

    <div class="border-t border-[#DCCB8C] bg-[#F9FAEF] px-5 py-4 sm:px-8">
      <div
        id="plant-save-feedback"
        class="mb-3 hidden rounded-lg border px-4 py-3 text-sm font-medium"
        role="status"
      ></div>
      <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
        <button
          type="button"
          id="cancel-edit-btn"
          class="hidden min-h-11 cursor-pointer rounded-lg border border-[#9AAEA1] bg-white px-5 py-2.5 text-sm font-semibold text-[#006b69] hover:bg-[#F3F5E7] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#006b69]"
        >
          Annuler la modification
        </button>
        <button
          type="submit"
          id="submit-plant-btn"
          class="min-h-11 cursor-pointer rounded-lg bg-[#006b69] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#005653] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#006b69]"
        >
          Enregistrer la plante
        </button>
      </div>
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
    <footer class="border-t-2 border-[#CFB53B] bg-[#008080] text-[#FFFFF0] mt-12 pt-8 pb-6 text-xs">
      <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
          <span class="w-3 h-3 rotate-45 bg-[#CFB53B] border border-[#FFFFF0] inline-block"></span>
          <span class="font-['Cormorant_Garamond',serif] font-bold text-lg text-[#FFFFF0] tracking-wide">
            FloraDesk
          </span>
          <span class="text-[#FFFDD0]/85">&mdash; Pépinière &amp; Météo Agricole</span>
        </div>
        <p class="text-[#FFFDD0]/85 text-center">Copyright &copy; 2026 &bull; FloraDesk .</p>
      </div>
    </footer>

    <script type="module" src="js/main.js"></script>
  </body>
</html>

<!doctype html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
            name="description"
            content="FloraDesk Admin — Gestion de la pépinière : inventaire, commandes et tableau de bord."
    />
    <title>FloraDesk Admin — Gestion de la pépinière</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
            href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/css/style.css" />

</head>
<body
        class="nouveau-canvas bg-[#FFFFF0] text-[#1A2626] font-['Plus_Jakarta_Sans',sans-serif] min-h-screen flex flex-col justify-between antialiased overflow-x-clip selection:bg-[#008080] selection:text-[#FFFFF0]"
>
<header class="bg-[#008080] text-[#FFFFF0] sticky top-0 z-50 border-b-2 border-[#CFB53B] shadow-md">
    <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 h-16 md:h-18 flex items-center justify-between">
        <!-- Emblème Floral & Logo FloraDesk -->
        <a
                href="index.php"
                class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-[#CFB53B] rounded-lg"
                aria-label="FloraDesk - Accueil"
        >
            <div class="h-10 w-10 shrink-0 overflow-hidden rounded-full border-2 border-[#CFB53B] bg-[#FFFFF0]">
                <span class="flex h-full w-full items-center justify-center font-['Cormorant_Garamond',serif] text-xl font-bold text-[#008080]">F</span>
            </div>

            <div>
            <span
                    class="font-['Cormorant_Garamond',serif] font-bold text-2xl tracking-wide text-[#FFFFF0] block leading-none"
            >
              FloraDesk
            </span>
                <span class="text-[11px] text-[#FFFDD0]/90 tracking-[0.16em] uppercase block mt-0.5">
              Admin · Pépinière
            </span>
            </div>
        </a>
        <!-- Navigation Desktop & Tablette -->
        <nav class="hidden md:flex items-center gap-7 text-sm font-medium" aria-label="Navigation principale">
            <a href="index.php#dashboard" class="text-[#FFFFF0] font-semibold border-b-2 border-[#CFB53B] pb-1 transition-colors">
                Tableau de bord
            </a>
            <a
                    href="index.php#catalogue"
                    class="text-[#FFFDD0]/85 hover:text-[#FFFFF0] border-b-2 border-transparent hover:border-[#E0B0FF] pb-1 transition-colors"
            >
                Inventaire
            </a>
            <a
                    href="commandes.php"
                    class="text-[#FFFDD0]/85 hover:text-[#FFFFF0] border-b-2 border-transparent hover:border-[#E0B0FF] pb-1 transition-colors"
            >
                Commandes
            </a>
            <a
                    href="index.php#formulaire-plante"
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
                        href="index.php#dashboard"
                        class="block py-2 px-3 rounded-lg text-sm font-semibold bg-[#FFFFF0]/15 text-[#FFFFF0] border-l-2 border-[#CFB53B]"
                >
                    Tableau de bord
                </a>
                <a
                        href="index.php#catalogue"
                        class="block py-2 px-3 rounded-lg text-sm font-medium text-[#FFFDD0]/90 hover:text-[#FFFFF0] hover:bg-[#FFFFF0]/10"
                >
                    Inventaire
                </a>
                <a
                        href="commandes.php"
                        class="block py-2 px-3 rounded-lg text-sm font-medium text-[#FFFDD0]/90 hover:text-[#FFFFF0] hover:bg-[#FFFFF0]/10"
                >
                    Commandes
                </a>
                <a
                        href="index.php#formulaire-plante"
                        class="block py-2 px-3 rounded-lg text-sm font-semibold text-[#008080] bg-[#FFFDD0] border border-[#CFB53B] mt-2 text-center"
                >
                    + Ajouter une plante
                </a>
            </nav>
        </details>
    </div>
</header>
<!-- CONTENU PRINCIPAL -->

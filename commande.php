<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/commandes.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$commande = $id > 0 ? getCommandeById($pdo, $id) : null;
$lignes = $commande !== null ? getLignesCommande($pdo, $id) : [];
$total = 0.0;
foreach ($lignes as $ligne) {
    $total += (float) $ligne['sous_total'];
}
?>
<?php require __DIR__ . '/includes/header.php'; ?>
<main id="top" class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 w-full flex-1 py-6 md:py-10 space-y-10">
    <?php if ($commande === null): ?>
        <section class="rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] p-8 shadow-sm">
            <h1 class="font-['Cormorant_Garamond',serif] text-3xl font-bold text-[#008080]">Commande introuvable</h1>
            <p class="text-sm text-[#1A2626]/75 mt-2">Cette commande n'existe pas.</p>
            <a href="commandes.php" class="mt-4 inline-block font-semibold text-[#006b69] hover:underline">Retour aux commandes</a>
        </section>
    <?php else: ?>
        <section aria-labelledby="commande-title" class="space-y-6">
            <div class="border-b border-[#CFB53B]/70 pb-3">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#800020] font-semibold">Détail de la commande</p>
                <h1 id="commande-title" class="font-['Cormorant_Garamond',serif] text-3xl md:text-4xl font-bold text-[#008080]">
                    Commande #<?= (int) $commande['id'] ?>
                </h1>
                <p class="text-sm text-[#1A2626]/75 mt-1">
                    <?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_commande'])), ENT_QUOTES, 'UTF-8') ?>
                    ·
                    <span class="inline-flex rounded-full bg-[#F3F5E7] px-3 py-1 text-xs font-semibold text-[#006b69]">
                <?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?>
              </span>
                </p>
            </div>

            <div class="rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] p-6 shadow-sm">
                <h2 class="font-semibold text-[#006b69]">Client</h2>
                <p class="mt-2 font-bold"><?= htmlspecialchars($commande['client'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-sm text-[#1A2626]/75"><?= htmlspecialchars($commande['ville'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-sm text-[#1A2626]/75"><?= htmlspecialchars($commande['telephone'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-sm text-[#1A2626]/75"><?= htmlspecialchars($commande['email'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] shadow-sm">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-[#F3F5E7] text-[#006b69]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Plante</th>
                        <th class="px-5 py-3 font-semibold text-right">Quantité</th>
                        <th class="px-5 py-3 font-semibold text-right">Prix unitaire</th>
                        <th class="px-5 py-3 font-semibold text-right">Sous-total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($lignes as $ligne): ?>
                        <tr class="border-t border-[#E8DEB6]">
                            <td class="px-5 py-3 font-semibold"><?= htmlspecialchars($ligne['plante'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-5 py-3 text-right"><?= (int) $ligne['quantite'] ?></td>
                            <td class="px-5 py-3 text-right"><?= number_format((float) $ligne['prix_unitaire'], 2, ',', ' ') ?> DH</td>
                            <td class="px-5 py-3 text-right font-bold"><?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?> DH</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                    <tr class="border-t border-[#DCCB8C] bg-[#F3F5E7]">
                        <td colspan="3" class="px-5 py-3 font-bold text-[#006b69]">Total</td>
                        <td class="px-5 py-3 text-right font-bold"><?= number_format($total, 2, ',', ' ') ?> DH</td>
                    </tr>
                    </tfoot>
                </table>
            </div>

            <a href="commandes.php" class="inline-block font-semibold text-[#006b69] hover:underline">Retour aux commandes</a>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

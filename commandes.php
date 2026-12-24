<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/commandes.php';

$commandes = getCommandes($pdo);
?>
<?php require __DIR__ . '/includes/header.php'; ?>
    <main id="top" class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12 w-full flex-1 py-6 md:py-10 space-y-10">
      <section aria-labelledby="commandes-title" class="space-y-6">
        <div class="border-b border-[#CFB53B]/70 pb-3">
          <p class="text-[11px] uppercase tracking-[0.2em] text-[#800020] font-semibold">Suivi des ventes</p>
          <h1 id="commandes-title" class="font-['Cormorant_Garamond',serif] text-3xl md:text-4xl font-bold text-[#008080]">
            Commandes
          </h1>
          <p class="text-sm text-[#1A2626]/75 mt-1">
            <?= count($commandes) ?> commandes, les plus récentes en premier.
          </p>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-[#DCCB8C] bg-[#FFFFF7] shadow-sm">
          <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-[#F3F5E7] text-[#006b69]">
              <tr>
                <th class="px-5 py-3 font-semibold">N°</th>
                <th class="px-5 py-3 font-semibold">Client</th>
                <th class="px-5 py-3 font-semibold">Date</th>
                <th class="px-5 py-3 font-semibold">Statut</th>
                <th class="px-5 py-3 font-semibold text-right">Total</th>
                <th class="px-5 py-3 font-semibold text-right">Détail</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($commandes as $commande): ?>
                <tr class="border-t border-[#E8DEB6]">
                  <td class="px-5 py-3 font-semibold">#<?= (int) $commande['id'] ?></td>
                  <td class="px-5 py-3"><?= htmlspecialchars($commande['client'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="px-5 py-3"><?= htmlspecialchars(date('d/m/Y', strtotime($commande['date_commande'])), ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="px-5 py-3">
                    <span class="inline-flex rounded-full bg-[#F3F5E7] px-3 py-1 text-xs font-semibold text-[#006b69]">
                      <?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  </td>
                  <td class="px-5 py-3 text-right font-bold">
                    <?= number_format((float) $commande['total'], 2, ',', ' ') ?> DH
                  </td>
                  <td class="px-5 py-3 text-right">
                    <a href="commande.php?id=<?= (int) $commande['id'] ?>" class="font-semibold text-[#006b69] hover:underline">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

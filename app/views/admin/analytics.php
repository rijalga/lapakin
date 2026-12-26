<?php
$pageTitle = 'Analitik BI & Market Basket (Apriori vs FP-Growth)';
$prep = $mba['preprocessing'] ?? [];
$comparisons = $mba['comparisons'] ?? [];
$topRules = $mba['top_rules_02'] ?? [];
$monthly = $mba['bi_summary']['monthly_trend'] ?? [];
$topProducts = $mba['bi_summary']['top_products'] ?? [];
$maxMonthlyRev = 1;
foreach ($monthly as $m) {
    if (($m['revenue'] ?? 0) > $maxMonthlyRev) $maxMonthlyRev = $m['revenue'];
}
?>

<div style="margin-bottom: 1.5rem;">
  <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 0.25rem;">
    Business Intelligence &amp; Market Basket Analytics
  </h1>
  <p style="color: #64748b; font-size: 0.92rem; margin: 0;">
    Komparasi algoritma <strong>Apriori vs FP-Growth</strong> untuk rekomendasi <em>bundling</em> produk UMKM dan visualisasi kinerja transaksi.
  </p>
</div>

<!-- KPI Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
  <div class="card" style="padding: 1.1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
    <div style="font-size: 0.78rem; color: #64748b; text-transform: uppercase; font-weight: 700;">Dataset Ritel Dianalisa</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 0.25rem;">
      <?= number_format($prep['clean_rows'] ?? 0) ?>
    </div>
    <div style="font-size: 0.8rem; color: #16a34a;">baris valid (dari <?= number_format($prep['raw_rows'] ?? 0) ?>)</div>
  </div>

  <div class="card" style="padding: 1.1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
    <div style="font-size: 0.78rem; color: #64748b; text-transform: uppercase; font-weight: 700;">Transaksi Unik (Keranjang)</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 0.25rem;">
      <?= number_format($prep['unique_transactions'] ?? 0) ?>
    </div>
    <div style="font-size: 0.8rem; color: #64748b;">rata-rata <?= e((string)($prep['avg_items_per_tx'] ?? 0)) ?> item/transaksi</div>
  </div>

  <div class="card" style="padding: 1.1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
    <div style="font-size: 0.78rem; color: #64748b; text-transform: uppercase; font-weight: 700;">Produk Unik &amp; Toko Lokal</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 0.25rem;">
      <?= number_format($prep['unique_products'] ?? 0) ?>
    </div>
    <div style="font-size: 0.8rem; color: #64748b;">Toko aktif lokal: <?= (int)($localBi['active_stores'] ?? 0) ?> toko</div>
  </div>

  <div class="card" style="padding: 1.1rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
    <div style="font-size: 0.78rem; color: #64748b; text-transform: uppercase; font-weight: 700;">Keunggulan FP-Growth</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #0369a1; margin-top: 0.25rem;">
      1.38&times; Lebih Cepat
    </div>
    <div style="font-size: 0.8rem; color: #64748b;">pada min_sup 1,5% (0 kandidat)</div>
  </div>
</div>

<!-- Table 1: Apriori vs FP-Growth Comparison -->
<div class="card" style="padding: 1.25rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 1.5rem;">
  <h2 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">
    Komparasi Kinerja Algoritma Apriori vs FP-Growth (Min. Confidence = 50%)
  </h2>
  <div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem;">
      <thead>
        <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; text-align: left;">
          <th style="padding: 8px;">Min. Support</th>
          <th style="padding: 8px;">Apriori (ms)</th>
          <th style="padding: 8px;">FP-Growth (ms)</th>
          <th style="padding: 8px;">Speedup</th>
          <th style="padding: 8px;">Kandidat Apriori</th>
          <th style="padding: 8px;">Frequent Itemsets</th>
          <th style="padding: 8px;">Association Rules</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($comparisons as $c): ?>
          <tr style="border-bottom: 1px solid #e2e8f0;">
            <td style="padding: 8px; font-weight: 700;"><?= e((string)$c['min_sup_pct']) ?>%</td>
            <td style="padding: 8px;"><?= number_format($c['apriori_ms'], 2) ?></td>
            <td style="padding: 8px; font-weight: 700; color: #0369a1;"><?= number_format($c['fpgrowth_ms'], 2) ?></td>
            <td style="padding: 8px;"><?= number_format($c['speedup'], 2) ?>&times;</td>
            <td style="padding: 8px;"><?= number_format($c['apriori_candidates']) ?></td>
            <td style="padding: 8px;"><?= number_format($c['frequent_itemsets']) ?></td>
            <td style="padding: 8px; font-weight: 700;"><?= number_format($c['rules_count']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Table 2: Top-10 Association Rules for Bundling Recommendations -->
<div class="card" style="padding: 1.25rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 1.5rem;">
  <h2 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">
    Top-10 Rekomendasi Paket Bundling Produk UMKM (Min. Support 2%, Min. Confidence 50%)
  </h2>
  <div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
      <thead>
        <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; text-align: left;">
          <th style="padding: 8px;">No</th>
          <th style="padding: 8px;">Jika Membeli (Antecedent)</th>
          <th style="padding: 8px;">Rekomendasi Bundling (Consequent)</th>
          <th style="padding: 8px;">Support</th>
          <th style="padding: 8px;">Confidence</th>
          <th style="padding: 8px;">Lift</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($topRules, 0, 10) as $i => $r): ?>
          <tr style="border-bottom: 1px solid #e2e8f0;">
            <td style="padding: 8px;"><?= $i + 1 ?></td>
            <td style="padding: 8px;"><?= e($r['antecedent']) ?></td>
            <td style="padding: 8px; font-weight: 600; color: #0f172a;"><?= e($r['consequent']) ?></td>
            <td style="padding: 8px;"><?= number_format($r['support'] * 100, 2) ?>%</td>
            <td style="padding: 8px; font-weight: 700; color: #15803d;"><?= number_format($r['confidence'] * 100, 1) ?>%</td>
            <td style="padding: 8px; font-weight: 700; color: #1d4ed8;"><?= number_format($r['lift'], 2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- BI Visual Analytics: Monthly Revenue Trend -->
<div class="card" style="padding: 1.25rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
  <h2 style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">
    Tren Pendapatan Bulanan Dataset Ritel (Visual Analytics BI)
  </h2>
  <div style="display: flex; align-items: flex-end; gap: 8px; height: 180px; padding-top: 12px; border-bottom: 1px solid #cbd5e1;">
    <?php foreach ($monthly as $m): ?>
      <?php $pct = max(6, (int)round(($m['revenue'] / $maxMonthlyRev) * 150)); ?>
      <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px;">
        <div title="<?= e($m['month']) ?>: <?= number_format($m['revenue'], 0) ?>"
             style="width: 100%; max-width: 44px; height: <?= $pct ?>px; background: #1e3a5f; border-radius: 4px 4px 0 0;"></div>
        <span style="font-size: 0.7rem; color: #475569;"><?= e(substr($m['month'], 2)) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>

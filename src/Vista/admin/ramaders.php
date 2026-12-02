<?php
require __DIR__ . '/../layouts/sidebar.php';

$cntPendent = 0;
if (isset($counts['PENDENT'])) {
    $cntPendent = (int) $counts['PENDENT'];
}

$cntActiu = 0;
if (isset($counts['ACTIU'])) {
    $cntActiu = (int) $counts['ACTIU'];
}

$cntRebutjat = 0;
if (isset($counts['REBUTJAT'])) {
    $cntRebutjat = (int) $counts['REBUTJAT'];
}

$currentTab = 'PENDENT';
if (isset($activeStatus)) {
    $currentTab = (string) $activeStatus;
}

$items = [];
if (isset($ranchers) && is_array($ranchers)) {
    $items = $ranchers;
}
?>

<div class="section-header">
    <div>
        <h1 class="section-title">Validació d'explotacions ramaderes</h1>
        <p class="section-subtitle">Verifica el codi REGA i el certificat sanitari oficial abans d'activar els productors.</p>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Sol·licituds pendents</div>
        <div class="kpi-value"><?php echo $cntPendent; ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Explotacions validades</div>
        <div class="kpi-value"><?php echo $cntActiu; ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Sol·licituds rebutjades</div>
        <div class="kpi-value"><?php echo $cntRebutjat; ?></div>
    </div>
</div>

<div class="tabs-bar">
    <a href="/admin/ramaders?estat=PENDENT" class="tab-link <?php if ($currentTab === 'PENDENT') { echo 'active'; } ?>">Pendents (<?php echo $cntPendent; ?>)</a>
    <a href="/admin/ramaders?estat=ACTIU" class="tab-link <?php if ($currentTab === 'ACTIU') { echo 'active'; } ?>">Validades (<?php echo $cntActiu; ?>)</a>
    <a href="/admin/ramaders?estat=REBUTJAT" class="tab-link <?php if ($currentTab === 'REBUTJAT') { echo 'active'; } ?>">Rebutjades (<?php echo $cntRebutjat; ?>)</a>
</div>

<?php if (empty($items)) { ?>
    <div class="card">
        <p class="text-muted">No hi ha explotacions en aquest estat actualment.</p>
    </div>
<?php } else { ?>
    <div class="table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Explotació</th>
                        <th>Titular i contacte</th>
                        <th>CIF / NIF</th>
                        <th>Comarca i REGA</th>
                        <th>Document sanitari</th>
                        <th>Estat / Acció</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $r) {
                        $nomExplotacio = '';
                        if (isset($r['nom_explotacio'])) {
                            $nomExplotacio = (string) $r['nom_explotacio'];
                        }
                        $nomTitular = '';
                        if (isset($r['nom'])) {
                            $nomTitular = (string) $r['nom'];
                        }
                        if (isset($r['cognoms'])) {
                            $nomTitular = trim($nomTitular . ' ' . (string) $r['cognoms']);
                        }
                        $email = '';
                        if (isset($r['email'])) {
                            $email = (string) $r['email'];
                        }
                        $telefon = 'No indicat';
                        if (isset($r['telefon']) && $r['telefon'] !== '') {
                            $telefon = (string) $r['telefon'];
                        }
                        $cifNif = '';
                        if (isset($r['cif_nif'])) {
                            $cifNif = (string) $r['cif_nif'];
                        }
                        $comarca = '';
                        if (isset($r['comarca'])) {
                            $comarca = (string) $r['comarca'];
                        }
                        $codiRega = '';
                        if (isset($r['codi_rega'])) {
                            $codiRega = (string) $r['codi_rega'];
                        }
                        $motiu = '';
                        if (isset($r['motiu_rebuig']) && $r['motiu_rebuig'] !== null) {
                            $motiu = (string) $r['motiu_rebuig'];
                        }
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($nomExplotacio, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td>
                                <div><?php echo htmlspecialchars($nomTitular, ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="text-muted" style="font-size: 12px;"><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8'); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($cifNif, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($comarca, ENT_QUOTES, 'UTF-8'); ?></div>
                                <span class="badge"><?php echo htmlspecialchars($codiRega, ENT_QUOTES, 'UTF-8'); ?></span>
                            </td>
                            <td>
                                <?php if (!empty($r['document_sanitari_url'])) { ?>
                                    <a href="<?php echo htmlspecialchars((string) $r['document_sanitari_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Veure PDF</a>
                                <?php } else { ?>
                                    <span class="text-muted">Sense document</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($currentTab === 'PENDENT') { ?>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <form method="POST" action="/admin/ramaders/validar">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="id_ramader" value="<?php echo htmlspecialchars((string) $r['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="accio" value="aprovar">
                                            <button type="submit" class="btn btn-primary btn-sm">Validar ramader</button>
                                        </form>

                                        <form method="POST" action="/admin/ramaders/validar" onsubmit="return confirm('Segur que vols rebutjar aquesta sol·licitud?');" class="actions-row">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="id_ramader" value="<?php echo htmlspecialchars((string) $r['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="accio" value="rebutjar">
                                            <input type="text" name="motiu_rebuig" class="form-control" placeholder="Motiu opcional" style="width: 150px; padding: 6px 8px; font-size: 12px;">
                                            <button type="submit" class="btn btn-danger btn-sm">Rebutjar</button>
                                        </form>
                                    </div>
                                <?php } elseif ($currentTab === 'ACTIU') { ?>
                                    <span class="badge badge-success">Actiu / Validat</span>
                                <?php } else { ?>
                                    <span class="badge badge-danger">Rebutjat</span>
                                    <?php if ($motiu !== '') { ?>
                                        <div class="text-muted mt-2" style="font-size: 12px;">Motiu - <?php echo htmlspecialchars($motiu, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php } ?>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>

<?php require __DIR__ . '/../layouts/sidebar_end.php'; ?>

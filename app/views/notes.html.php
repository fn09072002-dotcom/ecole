<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Saisie des notes — Groupe Scolaire Al Amal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F7F7F4; --card:#FFFFFF; --border:#E6E6E1; --border-soft:#EDEDE9;
    --ink:#151915; --ink-soft:#5B6560; --grey:#8A8F8A;
    --green:#2E6B4E; --green-dark:#20503A; --green-bg:#E7F3EB; --green-bg-strong:#DCEEE3;
    --amber:#B8860B; --red:#C24444; --red-bg:#FBECEC;
    --shadow: 0 1px 2px rgba(20,25,20,0.04), 0 8px 24px -12px rgba(20,25,20,0.10);
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{background:var(--bg);color:var(--ink);font-family:'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;-webkit-font-smoothing:antialiased;min-height:100vh;}
  .page{max-width:1360px;margin:0 auto;padding:0 40px 64px;}
  header.topbar{display:flex;align-items:center;justify-content:space-between;padding:22px 40px;border-bottom:1px solid var(--border);background:var(--bg);}
  .brand{font-size:13px;font-weight:800;letter-spacing:.09em;color:var(--ink-soft);}
  .top-right{display:flex;align-items:center;gap:18px;}
  .year-pill{display:flex;align-items:center;gap:7px;padding:7px 14px;border-radius:999px;background:var(--card);border:1px solid var(--border);font-size:13px;font-weight:600;color:var(--ink);}
  .dot{width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block;}
  .icon-btn{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--card);border:1px solid var(--border);color:var(--ink-soft);cursor:pointer;position:relative;}
  .icon-btn svg{width:17px;height:17px;}
  .icon-btn .badge-dot{position:absolute;top:6px;right:7px;width:6px;height:6px;border-radius:50%;background:var(--green);}
  .user{display:flex;align-items:center;gap:10px;cursor:pointer;}
  .avatar-user{width:38px;height:38px;border-radius:50%;background:var(--green-bg);color:var(--green-dark);font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;}
  .user-meta{line-height:1.25;} .user-name{font-size:13.5px;font-weight:700;color:var(--ink);} .user-role{font-size:12px;color:var(--grey);}
  .chev{color:var(--grey);margin-left:2px;}
  .hero{display:flex;align-items:flex-start;justify-content:space-between;padding:44px 0 30px;flex-wrap:wrap;gap:20px;}
  .eyebrow{font-size:12.5px;font-weight:800;letter-spacing:.14em;color:var(--green);margin-bottom:10px;}
  h1.title{font-family:'Baloo 2','Plus Jakarta Sans',sans-serif;font-size:46px;line-height:1;font-weight:800;margin:0 0 12px;color:var(--ink);letter-spacing:-0.01em;}
  .subtitle{font-size:15.5px;color:var(--ink-soft);max-width:520px;line-height:1.5;}
  .hero-actions{display:flex;gap:12px;flex-shrink:0;padding-top:6px;}
  .btn{display:flex;align-items:center;gap:8px;font-family:inherit;font-size:14px;font-weight:700;padding:13px 20px;border-radius:12px;cursor:pointer;border:1px solid transparent;transition:transform .12s ease, box-shadow .12s ease, background .15s ease;white-space:nowrap;}
  .btn:active{transform:translateY(1px) scale(.99);}
  .btn svg{width:16px;height:16px;flex-shrink:0;}
  .btn-ghost{background:var(--card);border-color:var(--border);color:var(--ink);}
  .btn-ghost:hover{border-color:#D3D3CC;}
  .btn-primary{background:var(--green-dark);color:#fff;box-shadow:var(--shadow);}
  .btn-primary:hover{background:#173D2B;}
  .btn-validate{background:var(--green);color:#fff;}
  .btn-validate:hover{background:var(--green-dark);}
  .filters-card{background:var(--card);border:1px solid var(--border);border-radius:18px;box-shadow:var(--shadow);padding:26px 28px;display:flex;align-items:flex-end;gap:22px;flex-wrap:wrap;}
  .field{display:flex;flex-direction:column;gap:9px;min-width:180px;flex:1 1 180px;}
  .field label{font-size:13.5px;font-weight:700;color:var(--ink);}
  .select-wrap{position:relative;}
  .select-wrap svg{position:absolute;right:14px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--grey);pointer-events:none;}
  select{appearance:none;-webkit-appearance:none;width:100%;font-family:inherit;font-size:15px;font-weight:600;color:var(--ink);background:var(--card);border:1px solid var(--border);border-radius:12px;padding:13px 38px 13px 15px;cursor:pointer;}
  select:focus-visible, .btn:focus-visible, .icon-btn:focus-visible, input:focus-visible{outline:2px solid var(--green);outline-offset:2px;}
  .validate-field{flex:0 0 auto;min-width:150px;}
  .validate-field label{visibility:hidden;}
  .btn-validate{width:100%;justify-content:center;padding:13px 18px;border-radius:12px;font-size:14px;}
  .divider{width:1px;align-self:stretch;background:var(--border);margin:0 2px;}
  .stat{display:flex;flex-direction:column;gap:6px;padding-bottom:2px;}
  .stat-label{font-size:13px;color:var(--ink-soft);font-weight:600;}
  .stat-value{font-size:30px;font-weight:800;color:var(--green);}
  .stat-value span{font-size:15px;font-weight:700;color:var(--grey);}
  .table-card{margin-top:26px;background:var(--card);border:1px solid var(--border);border-radius:18px;box-shadow:var(--shadow);overflow:hidden;}
  table{width:100%;border-collapse:collapse;}
  thead th{text-align:left;font-size:11.5px;font-weight:800;letter-spacing:.08em;color:var(--grey);text-transform:uppercase;padding:18px 22px;border-bottom:1px solid var(--border);background:#FCFCFB;}
  tbody td{padding:14px 22px;border-bottom:1px solid var(--border-soft);vertical-align:middle;}
  tbody tr:last-child td{border-bottom:none;}
  tbody tr{transition:background .15s ease;}
  tbody tr:hover{background:#FBFCFA;}
  .idx{color:var(--grey);font-weight:600;font-size:14px;width:26px;}
  .eleve-cell{display:flex;align-items:center;gap:12px;}
  .avatar{width:38px;height:38px;border-radius:50%;background:var(--green-bg);color:var(--green-dark);font-weight:800;font-size:12.5px;flex-shrink:0;display:flex;align-items:center;justify-content:center;}
  .eleve-name{font-weight:700;font-size:14.5px;color:var(--ink);}
  .eleve-id{font-size:12.5px;color:var(--grey);margin-top:1px;}
  .grade-input{width:64px;text-align:center;font-family:inherit;font-weight:700;font-size:14.5px;color:var(--ink);background:var(--card);border:1px solid var(--border);border-radius:9px;padding:9px 6px;}
  .grade-input.comp{background:var(--green-bg);border-color:#CFE7DA;}
  .grade-input:focus-visible{outline:2px solid var(--green);outline-offset:1px;}
  .grade-input.invalid{border-color:#D14343;background:#FDEDED;}
  .moyenne-val{font-weight:800;font-size:16px;color:var(--green);}
  .pill{display:inline-flex;align-items:center;gap:7px;background:var(--green-bg);color:var(--green-dark);font-size:13px;font-weight:700;padding:7px 13px;border-radius:999px;}
  .pill .pdot{width:6px;height:6px;border-radius:50%;background:var(--green);}
  .pill.low{background:#FBECEC;color:#A83232;} .pill.low .pdot{background:#C24444;}
  .pill.mid{background:#FBF3E4;color:#946A0E;} .pill.mid .pdot{background:#C7940E;}
  tfoot td{padding:16px 22px;font-size:13px;color:var(--grey);}
  .banner-erreur{margin:0 0 20px;background:var(--red-bg);color:#A83232;border:1px solid #F0C7C7;padding:16px 20px;border-radius:14px;font-weight:600;font-size:14px;}
  .empty-state{padding:48px 22px;text-align:center;color:var(--grey);font-size:14px;}
  .toast{position:fixed;left:50%;bottom:32px;transform:translate(-50%,20px);background:var(--green-dark);color:#fff;padding:14px 22px;border-radius:12px;font-size:14px;font-weight:600;display:flex;align-items:center;gap:10px;box-shadow:0 12px 28px -8px rgba(0,0,0,0.35);opacity:0;pointer-events:none;transition:opacity .25s ease, transform .25s ease;z-index:50;}
  .toast.show{opacity:1;transform:translate(-50%,0);}
  .toast svg{width:16px;height:16px;flex-shrink:0;}
  @media (max-width:900px){
    .page{padding:0 18px 48px;} header.topbar{padding:18px;} h1.title{font-size:34px;}
    .hero{padding:30px 0 22px;} .filters-card{padding:20px;} .divider{display:none;} .stat{flex:1 1 100%;}
    thead{display:none;} table, tbody, tr, td{display:block;width:100%;}
    tbody tr{padding:16px 20px;border-bottom:1px solid var(--border);} tbody td{padding:6px 0;border:none;}
    .eleve-cell{margin-bottom:8px;} .grade-input{width:72px;}
  }
  @media (prefers-reduced-motion: reduce){ *{transition:none !important;} }
</style>
</head>
<body>

<header class="topbar">
  <div class="brand">GROUPE SCOLAIRE AL AMAL</div>
  <div class="top-right">
    <div class="year-pill"><span class="dot"></span><?= htmlspecialchars($anneeActive['libelle'] ?? 'Aucune année active') ?></div>
    <button class="icon-btn" aria-label="Notifications">
      <span class="badge-dot"></span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    </button>
    <div class="user">
      <div class="avatar-user"><?= htmlspecialchars(strtoupper(substr($utilisateur['prenom'], 0, 1) . substr($utilisateur['nom'], 0, 1))) ?></div>
      <div class="user-meta">
        <div class="user-name"><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></div>
        <div class="user-role"><?= htmlspecialchars($utilisateur['role']) ?></div>
      </div>
      <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <a href="/logout" class="icon-btn" aria-label="Déconnexion" style="text-decoration:none;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</header>

<div class="page">

  <div class="hero">
    <div>
      <div class="eyebrow">PÉDAGOGIE</div>
      <h1 class="title">Saisie des notes</h1>
      <p class="subtitle">Une grille simple, rapide et contrôlée. Les moyennes sont recalculées instantanément.</p>
    </div>
    <div class="hero-actions">
      <button class="btn btn-ghost" id="importBtn" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Importer
      </button>
      <?php if ($matiereClasseId !== null && empty($erreur)): ?>
        <button class="btn btn-primary" type="submit" form="notesForm">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Enregistrer
        </button>
      <?php endif ?>
    </div>
  </div>

  <?php if (!empty($erreur)): ?>
    <div class="banner-erreur"><?= htmlspecialchars($erreur) ?></div>
  <?php endif ?>

  <!-- Filtres : GET, rechargent la page. Le bouton "Valider" soumet ce formulaire. -->
  <form method="GET" action="/" class="filters-card" id="filtersCard">
    <div class="field">
      <label for="classe_id">Classe</label>
      <div class="select-wrap">
        <select id="classe_id" name="classe_id">
          <option value="0">-- Choisir une classe --</option>
          <?php foreach ($classes as $classe): ?>
            <option value="<?= $classe['id'] ?>" <?= $classeId == $classe['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($classe['nom']) ?>
            </option>
          <?php endforeach ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field">
      <label for="matiere_id">Matière</label>
      <div class="select-wrap">
        <select id="matiere_id" name="matiere_id">
          <option value="0">-- Choisir une matière --</option>
          <?php foreach ($matieres as $matiere): ?>
            <option value="<?= $matiere['id'] ?>" <?= $matiereId == $matiere['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($matiere['nom']) ?>
            </option>
          <?php endforeach ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field">
      <label for="periode_id">Période</label>
      <div class="select-wrap">
        <select id="periode_id" name="periode_id">
          <option value="0">-- Choisir une période --</option>
          <?php foreach ($periodes as $periode): ?>
            <option value="<?= $periode['id'] ?>" <?= $periodeId == $periode['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($periode['nom']) ?>
            </option>
          <?php endforeach ?>
        </select>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <div class="field validate-field">
      <label for="validateBtn">Valider</label>
      <button class="btn btn-validate" id="validateBtn" type="submit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Valider
      </button>
    </div>

    <div class="divider"></div>

    <div class="stat">
      <div class="stat-label">Moyenne de classe</div>
      <div class="stat-value" id="classAvg"><?= number_format($moyenneClasse, 2) ?><span>/20</span></div>
    </div>
  </form>

  <?php if ($matiereClasseId !== null && empty($erreur)): ?>
  <form method="POST" action="/save" id="notesForm">
    <input type="hidden" name="classe_id" value="<?= $classeId ?>">
    <input type="hidden" name="matiere_classe_id" value="<?= $matiereClasseId ?>">
    <input type="hidden" name="periode_id" value="<?= $periodeId ?>">

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Élève</th>
            <th>Devoir 1 /20</th>
            <th>Devoir 2 /20</th>
            <th>Composition /20</th>
            <th>Moyenne</th>
            <th>Appréciation</th>
          </tr>
        </thead>
        <tbody id="tbody">
          <?php if (empty($eleves)): ?>
            <tr><td colspan="6" class="empty-state">Aucun élève inscrit dans cette classe.</td></tr>
          <?php else: ?>
            <?php foreach ($eleves as $i => $eleve):
                $moy = (float) $eleve['moyenne'];
                $appreciation = calculerAppreciation($moy);
                $pillCls = $moy >= 10 ? ($moy >= 12 ? '' : 'mid') : 'low';
                $initiales = strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1));
            ?>
              <tr data-row="<?= $i ?>">
                <td>
                  <div class="eleve-cell">
                    <div class="idx"><?= $i + 1 ?></div>
                    <div class="avatar"><?= $initiales ?></div>
                    <div>
                      <div class="eleve-name"><?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?></div>
                      <div class="eleve-id"><?= htmlspecialchars($eleve['matricule']) ?></div>
                    </div>
                  </div>
                </td>
                <td><input class="grade-input" type="number" min="0" max="20" step="0.25"
                        name="devoir1[<?= $eleve['inscription_id'] ?>]" value="<?= $eleve['devoir1'] ?>"
                        data-row="<?= $i ?>" data-field="devoir1"></td>
                <td><input class="grade-input" type="number" min="0" max="20" step="0.25"
                        name="devoir2[<?= $eleve['inscription_id'] ?>]" value="<?= $eleve['devoir2'] ?>"
                        data-row="<?= $i ?>" data-field="devoir2"></td>
                <td><input class="grade-input comp" type="number" min="0" max="20" step="0.25"
                        name="composition[<?= $eleve['inscription_id'] ?>]" value="<?= $eleve['composition'] ?>"
                        data-row="<?= $i ?>" data-field="composition"></td>
                <td><span class="moyenne-val" data-moy="<?= $i ?>"><?= number_format($moy, 2) ?></span></td>
                <td>
                  <span class="pill <?= $pillCls ?>" data-app="<?= $i ?>">
                    <span class="pdot"></span><span class="app-label"><?= $appreciation ?></span>
                  </span>
                </td>
              </tr>
            <?php endforeach ?>
          <?php endif ?>
        </tbody>
        <tfoot>
          <tr><td colspan="6">Navigation clavier disponible · valeurs limitées de 0 à 20</td></tr>
        </tfoot>
      </table>
    </div>
  </form>
  <?php endif ?>

</div>

<div class="toast" id="toast">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
  <span id="toastText">Enregistré</span>
</div>

<script>
(function(){
  const tbody = document.getElementById('tbody');
  const classAvgEl = document.getElementById('classAvg');
  const toast = document.getElementById('toast');
  const toastText = document.getElementById('toastText');

  function showToast(text){
    toastText.textContent = text;
    toast.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.classList.remove('show'), 2400);
  }

  function appreciationFor(avg){
    if (avg >= 16) return { label: 'Très bien', cls: '' };
    if (avg >= 14) return { label: 'Bien', cls: '' };
    if (avg >= 12) return { label: 'Assez bien', cls: '' };
    if (avg >= 10) return { label: 'Passable', cls: 'mid' };
    return { label: 'Insuffisant', cls: 'low' };
  }

  // Recalcul en direct (aperçu côté client) — la vraie valeur enregistrée
  // reste celle recalculée par PostgreSQL après soumission du formulaire.
  if (tbody) {
    tbody.addEventListener('input', (e) => {
      const t = e.target;
      if (!t.classList.contains('grade-input')) return;

      let val = parseFloat(t.value);
      if (isNaN(val)) val = null;
      t.classList.toggle('invalid', t.value !== '' && (parseFloat(t.value) < 0 || parseFloat(t.value) > 20));

      const row = t.closest('tr');
      const inputs = row.querySelectorAll('.grade-input');
      const vals = Array.from(inputs).map(i => parseFloat(i.value)).filter(v => !isNaN(v));
      const avg = vals.length ? vals.reduce((a,b) => a+b, 0) / vals.length : 0;

      const idx = t.dataset.row;
      row.querySelector(`[data-moy="${idx}"]`).textContent = avg.toFixed(2);

      const app = appreciationFor(avg);
      const pill = row.querySelector(`[data-app="${idx}"]`);
      pill.classList.remove('low', 'mid');
      if (app.cls) pill.classList.add(app.cls);
      pill.querySelector('.app-label').textContent = app.label;
    });

    // Navigation clavier entre champs de notes
    tbody.addEventListener('keydown', (e) => {
      if (!e.target.classList.contains('grade-input')) return;
      const inputs = Array.from(tbody.querySelectorAll('.grade-input'));
      const pos = inputs.indexOf(e.target);
      let next = -1;
      if (e.key === 'ArrowRight') next = pos + 1;
      if (e.key === 'ArrowLeft') next = pos - 1;
      if (e.key === 'ArrowDown') next = pos + 3;
      if (e.key === 'ArrowUp') next = pos - 3;
      if (next >= 0 && next < inputs.length){
        e.preventDefault();
        inputs[next].focus();
        inputs[next].select();
      }
    });
  }

  document.getElementById('importBtn').addEventListener('click', () => {
    showToast('Import de notes — fonctionnalité à venir');
  });

  <?php if (!empty($message)): ?>
    showToast(<?= json_encode($message) ?>);
  <?php endif ?>
})();
</script>

</body>
</html>
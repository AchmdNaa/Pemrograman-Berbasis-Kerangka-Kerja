"""Bangun database/data/referensi_skill.json dari ESCO v1.2.1 + O*NET 31.0.
Jalankan: python3 build_reference.py <folder_csv> <file_output>"""
import sys, json, pandas as pd
sys.path.insert(0, __file__.rsplit('/', 1)[0])
from mapping import SKILLS, JOBS, ESCO_EXACT, OCC_CLOSE
from curated import CUR

src, out = sys.argv[1], sys.argv[2]
sk = pd.read_csv(f"{src}/skills_en.csv"); oc = pd.read_csv(f"{src}/occupations_en.csv")
rel = pd.read_csv(f"{src}/occupationSkillRelations_en.csv"); sw = pd.read_csv(f"{src}/software_skills.csv")
od = pd.read_csv(f"{src}/occupation_data.csv"); jz = pd.read_csv(f"{src}/job_zones.csv")
tv = pd.read_csv(f"{src}/transversalSkillsCollection_en.csv")
uri = {r.preferredLabel: r.conceptUri for r in sk.itertuples()}
occ = {r.preferredLabel: r for r in oc.itertuples()}
transversal = set(tv.conceptUri)
L = lambda x: [] if x is None else ([x] if isinstance(x, str) else list(x))

# ---------- Skill ----------
skills = {}
for name, (cat, esco, onet) in SKILLS.items():
    labels = L(esco); w = sw[sw['Workplace Example'] == onet] if onet else sw.iloc[0:0]
    skills[name] = {
        'name': name, 'category': cat, 'type': 'soft' if cat == 'soft' else 'hard',
        'esco_label': labels[0] if labels else None, 'esco_uri': uri[labels[0]] if labels else None,
        'esco_transversal': bool(labels) and uri[labels[0]] in transversal,
        'esco_match': ('exact' if name in ESCO_EXACT else 'broader') if labels else 'none',
        'onet_example': onet, 'onet_occupations': int(w['O*NET-SOC Code'].nunique()),
        'onet_hot': bool((w['Hot Technology'] == 'Y').any()),
        'demand_score': int(w['O*NET-SOC Code'].nunique()),  # jumlah okupasi O*NET yang memakai teknologi ini
    }

# persentil permintaan global (0–100) agar skala tidak didominasi Excel
vals = sorted(v['demand_score'] for v in skills.values())
for v in skills.values():
    below = sum(1 for x in vals if x < v['demand_score']); same = vals.count(v['demand_score'])
    v['demand_pct'] = round(100 * (below + 0.5 * same) / len(vals)) if v['demand_score'] else 0

# ---------- Bukti relasi posisi–skill ----------
def evidence(job):
    e_label, socs = JOBS[job]; socs = L(socs)
    r = rel[rel.occupationUri == occ[e_label].conceptUri]; rr = dict(zip(r.skillUri, r.relationType))
    w = sw[sw['O*NET-SOC Code'].isin(socs)]
    ev = {}
    for name, (cat, esco, onet) in SKILLS.items():
        hits = [f"ESCO {rr[uri[l]]}: {l}" for l in L(esco) if uri.get(l) in rr]
        ww = w[w['Workplace Example'] == onet] if onet else w.iloc[0:0]
        score = 0
        if any('essential' in h for h in hits): score += 3
        elif hits: score += 1
        if len(ww):
            dem = (ww['In Demand'] == 'Y').any(); hot = (ww['Hot Technology'] == 'Y').any()
            hits.append(f"O*NET {'in-demand' if dem else ('hot' if hot else 'listed')}: {onet} ({', '.join(sorted(ww['O*NET-SOC Code'].unique()))})")
            score += 2 if dem else 1
        if hits: ev[name] = (score, hits)
    return ev

jobs = []; replaced = []
for job, (ess, opt) in CUR.items():
    e_label, socs = JOBS[job]; socs = L(socs); ev = evidence(job)
    final = []
    for typ, lst in (('essential', ess), ('optional', opt)):
        for n in lst:
            if n in ev:
                hits = ev[n][1]
                src = '+'.join(x for x in ('ESCO', 'O*NET') if any(h.startswith(x) for h in hits))
            elif skills[n]['type'] == 'soft':
                hits, src = [f"ESCO soft skill (transversal): {skills[n]['esco_label']}"], 'ESCO'
            else:
                hits, src = ['Kurasi tim (tidak ditemukan di ESCO/O*NET untuk okupasi ini)'], 'kurasi'
                replaced.append((job, n))
            final.append({'skill': n, 'type': typ, 'source': src, 'evidence': hits})
    o = occ[e_label]
    titles = od[od['O*NET-SOC Code'].isin(socs)]['Title'].tolist()
    zones = jz[jz['O*NET-SOC Code'].isin(socs)]['Job Zone'].tolist()
    jobs.append({'name': job, 'esco_match': 'close' if job in OCC_CLOSE else 'exact', 'esco_label': e_label, 'esco_uri': o.conceptUri, 'isco_code': str(o.iscoGroup),
                 'esco_code': o.code, 'onet_soc': socs, 'onet_titles': titles,
                 'job_zone': int(round(sum(zones) / len(zones))) if zones else None, 'skills': final})

# ---------- Prasyarat: keyakinan dari ko-okurensi okupasi O*NET (P(prasyarat | skill)) ----------
from curated_prereq import PREREQ
occ_of = {n: set(sw[sw['Workplace Example'] == s['onet_example']]['O*NET-SOC Code']) for n, s in skills.items() if s['onet_example']}
prereq = []
for s, ps in PREREQ.items():
    for p in ps:
        a, b = occ_of.get(s, set()), occ_of.get(p, set())
        conf = round(len(a & b) / len(a), 2) if a and b else None
        prereq.append({'skill': s, 'prerequisite': p, 'onet_cooccurrence': conf, 'source': 'O*NET' if conf is not None else 'kurasi'})

json.dump({'sources': {
    'esco': 'ESCO v1.2.1 (European Commission) — https://esco.ec.europa.eu — "This service uses the ESCO classification of the European Commission."',
    'onet': 'O*NET 31.0 Database, U.S. Department of Labor/ETA — CC BY 4.0 — https://www.onetcenter.org/database.html'},
    'skills': list(skills.values()), 'jobs': jobs, 'prerequisites': prereq,
    'transversal_skills': [{'label': r.preferredLabel, 'uri': r.conceptUri, 'group': r.broaderConceptPT} for r in tv.itertuples()]},
    open(out, 'w'), ensure_ascii=False, indent=1)
print('relasi kurasi:', replaced)
print('relasi total', sum(len(j['skills']) for j in jobs), 'berbukti data', sum(1 for j in jobs for f in j['skills'] if f['source'] != 'kurasi'))

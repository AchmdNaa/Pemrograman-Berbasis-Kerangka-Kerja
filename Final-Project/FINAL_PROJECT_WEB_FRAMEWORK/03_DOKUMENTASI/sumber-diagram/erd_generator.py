# Bangun ERD dari information_schema (MariaDB) → Graphviz DOT → PNG/SVG
import subprocess, collections, html, sys
def q(sql):
    out = subprocess.run(["mysql","-ujobconnect","-pjobconnect","-N","-B","information_schema","-e",sql],capture_output=True,text=True).stdout
    return [l.split("\t") for l in out.rstrip("\n").split("\n") if l]
SYS = {"cache","cache_locks","jobs","job_batches","failed_jobs","sessions","migrations","password_reset_tokens"}
cols = collections.OrderedDict()
for t,c,ty,k in q("select table_name,column_name,column_type,column_key from columns where table_schema='jobconnect' order by table_name,ordinal_position"):
    if t in SYS: continue
    cols.setdefault(t,[]).append((c,ty,k))
fks = q("select table_name,column_name,referenced_table_name from key_column_usage where table_schema='jobconnect' and referenced_table_name is not null")
uniq = {(t,c) for t,c in q("select s.table_name,s.column_name from statistics s where s.table_schema='jobconnect' and s.non_unique=0 and s.index_name<>'PRIMARY'")}
fkset = {(t,c) for t,c,_ in fks}
GROUP = {
 "master":   (["industries","cities","educations","job_categories","skills","skill_prerequisites","job_category_skill","courses","course_skill","certifications","certification_skill"], "#334155"),
 "akun":     (["users","companies","seeker_profiles","seeker_skill"], "#0f766e"),
 "lowongan": (["job_postings","job_posting_skill","applications"], "#4338ca"),
 "pendukung":(["application_status_histories","saved_jobs","user_notifications"], "#64748b"),
}
color = {t:c for ts,c in GROUP.values() for t in ts}
def short(ty):
    ty = ty.replace(" unsigned"," UNS")
    if ty.startswith("enum("):
        vals = ty[5:-1].replace("'","").split(",")
        ty = "ENUM(" + (",".join(vals) if len(",".join(vals))<=26 else vals[0]+"..")+")"
    return ty.upper()
skip = {"created_at","updated_at","remember_token","email_verified_at"}
L = ['digraph ERD {','graph [rankdir=LR, splines=true, nodesep=0.35, ranksep=1.6, fontname="Helvetica", pad=0.4, label=<<b>ERD JobConnect</b> — 18 tabel inti PRD + 3 tabel pendukung (tabel sistem Laravel tidak ditampilkan)>, labelloc=t, fontsize=22];',
     'node [shape=plain, fontname="Helvetica"]; edge [arrowhead=crow, arrowtail=tee, dir=both, color="#475569", penwidth=1.3];']
for t,cs in cols.items():
    rows = []
    hasts = any(c in ("created_at","updated_at") for c,_,_ in cs)
    for c,ty,k in cs:
        if c in skip: continue
        key = "PK" if k=="PRI" else ""
        if (t,c) in fkset: key = (key+",FK").strip(",")
        if (t,c) in uniq and "PK" not in key: key = (key+",UQ").strip(",")
        bg = ' bgcolor="#f0fdfa"' if "PK" in key else (' bgcolor="#eef2ff"' if "FK" in key else "")
        b1,b2 = ("<b>","</b>") if "PK" in key else ("","")
        rows.append(f'<tr><td align="left" port="{c}"{bg}>{b1}{html.escape(c)}{b2}</td><td align="left"{bg}><font color="#64748b" point-size="9">{html.escape(short(ty))}</font></td><td{bg}>{('<font color="#b45309" point-size="9"><b>'+key+'</b></font>') if key else ' '}</td></tr>')
    if hasts: rows.append('<tr><td align="left" colspan="3"><font color="#94a3b8" point-size="9">created_at, updated_at</font></td></tr>')
    L.append(f'"{t}" [label=<<table border="0" cellborder="1" cellspacing="0" cellpadding="3" color="#cbd5e1"><tr><td colspan="3" bgcolor="{color.get(t,"#0f172a")}"><font color="white"><b>{t}</b></font></td></tr>{"".join(rows)}</table>>];')
for t,c,rt in fks:
    if t in SYS: continue
    L.append(f'"{rt}":id:e -> "{t}":{c}:w;')
L.append("}")
open("erd.dot","w").write("\n".join(L))
print(len(cols),"tabel,",len(fks),"FK")

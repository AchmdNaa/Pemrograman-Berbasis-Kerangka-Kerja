# Data riil JobConnect (ESCO + O*NET)

`../referensi_esco_onet.json` dibaca oleh `MasterDataSeeder`. File ini dibangkitkan dari:

| Sumber | Versi | File yang dipakai | Lisensi |
|---|---|---|---|
| ESCO (European Commission) | v1.2.1 | `skills_en.csv`, `occupations_en.csv`, `occupationSkillRelations_en.csv`, `transversalSkillsCollection_en.csv` | Gratis dipakai ulang (Keputusan Komisi 2011/833/EU) dengan atribusi: *"This service uses the ESCO classification of the European Commission."* |
| O*NET (U.S. DOL/ETA) | 31.0 | `software_skills.csv`, `occupation_data.csv`, `job_zones.csv` | CC BY 4.0 |

Isi yang diambil:
- **Skill**: URI konsep ESCO, contoh teknologi O*NET, dan `demand_score`, yaitu jumlah okupasi O*NET yang menandai teknologi itu sebagai *Hot Technology* atau *In Demand*.
- **Kategori pekerjaan**: okupasi ESCO (URI, kode ISCO-08), kode O*NET-SOC, dan Job Zone.
- **Relasi posisi–skill (essential/optional)**: setiap relasi harus punya bukti dari ESCO `occupationSkillRelations` atau O*NET Software Skills. Relasi rancangan yang tidak punya bukti diganti dengan kandidat berbukti tertinggi. Soft skill memakai konsep transversal ESCO.
- **Prasyarat skill**: hasil kurasi tim. Kolom `onet_cooccurrence` = P(prasyarat | skill), dihitung dari okupasi O*NET yang memuat keduanya.

Data talenta, perusahaan, lowongan, dan lamaran tetap **sintetis**, tetapi memakai master data di atas sebagai acuan.

Bangun ulang (unduh dulu CSV ESCO dan O*NET ke satu folder):

    python3 build_reference.py /path/folder_csv ../referensi_esco_onet.json

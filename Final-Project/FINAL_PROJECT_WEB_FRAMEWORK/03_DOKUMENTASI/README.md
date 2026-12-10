# Dokumentasi Sistem JobConnect

| File | Isi |
|---|---|
| `UseCase.png` | Use case diagram Modul A + Modul B (4 aktor + generalisasi) |
| `ActivityDiagram.png` | Activity diagram melamar kerja hingga keputusan (swimlane) |
| `ActivityDiagram_Lowongan.png` | Activity diagram verifikasi perusahaan hingga publikasi lowongan |
| `Skema_Graph_Neo4j.png` | Skema knowledge graph: 10 label berhierarki, 14 relasi |
| `Dokumentasi_RSBP_Neo4j.md` | Dokumentasi Modul B: pemetaan MySQL → graph, sinkronisasi (B1), Q1–Q8 beserta penalaran & kueri Cypher, graph explorer (B10) |
| `Screenshot/` | Tangkapan layar aplikasi (desktop & ponsel) |
| `sumber-diagram/` | Sumber diagram: HTML (use case, activity), `erd.dot` + `erd_generator.py` (ERD dibangkitkan dari skema database), `graph.dot` |

Membangun ulang ERD dari database: `python3 sumber-diagram/erd_generator.py && dot -Tpng -Gdpi=100 erd.dot -o ../02_DATABASE/ERD.png`

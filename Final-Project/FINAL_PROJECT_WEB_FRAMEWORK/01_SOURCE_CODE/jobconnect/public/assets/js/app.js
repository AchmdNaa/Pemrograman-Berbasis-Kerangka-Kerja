// JobConnect — skrip kecil tanpa framework
document.addEventListener('DOMContentLoaded', () => {
    // Toggle sidebar di layar kecil
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    document.querySelectorAll('[data-toggle-sidebar]').forEach(btn => btn.addEventListener('click', () => {
        sidebar?.classList.toggle('show');
        backdrop?.classList.toggle('show');
    }));
    backdrop?.addEventListener('click', () => { sidebar.classList.remove('show'); backdrop.classList.remove('show'); });

    // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin?">
    document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', e => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    }));

    // Validasi sisi klien (Bootstrap) untuk form dengan class .needs-validation
    document.querySelectorAll('form.needs-validation').forEach(form => form.addEventListener('submit', e => {
        if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
        form.classList.add('was-validated');
    }));

    // Cegah submit ganda
    document.querySelectorAll('form[data-once]').forEach(form => form.addEventListener('submit', () => {
        form.querySelectorAll('button[type=submit]').forEach(b => { b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...'; });
    }));

    // Hitung karakter textarea: <textarea data-count="3000">
    document.querySelectorAll('textarea[data-count]').forEach(t => {
        const info = document.createElement('div');
        info.className = 'form-text text-end';
        t.after(info);
        const upd = () => info.textContent = `${t.value.length} / ${t.dataset.count} karakter`;
        t.addEventListener('input', upd); upd();
    });

    // Format ribuan untuk input gaji: <input data-rupiah>
    document.querySelectorAll('input[data-rupiah]').forEach(i => {
        const fmt = () => { const n = i.value.replace(/\D/g, ''); i.value = n ? Number(n).toLocaleString('id-ID') : ''; };
        i.addEventListener('input', fmt); fmt();
    });

    // Pratinjau nama file yang dipilih
    document.querySelectorAll('input[type=file][data-preview]').forEach(input => input.addEventListener('change', () => {
        const target = document.querySelector(input.dataset.preview);
        const f = input.files[0];
        if (!target || !f) return;
        if (f.type.startsWith('image/')) {
            target.innerHTML = `<img src="${URL.createObjectURL(f)}" alt="Pratinjau">`;
        } else {
            target.textContent = `${f.name} (${(f.size / 1024).toFixed(0)} KB)`;
        }
    }));

    // Tampilkan/sembunyikan elemen berdasarkan nilai select/radio: data-show-when="name=value"
    const toggles = document.querySelectorAll('[data-show-when]');
    const refresh = () => toggles.forEach(el => {
        const [name, values] = el.dataset.showWhen.split('=');
        const field = document.querySelector(`[name="${name}"]:checked`) || document.querySelector(`select[name="${name}"]`);
        const show = field && values.split('|').includes(field.value);
        el.classList.toggle('d-none', !show);
        el.querySelectorAll('input,select,textarea').forEach(x => { if (x.dataset.req !== undefined) x.required = show; });
    });
    document.addEventListener('change', refresh); refresh();
});

// ===== Visualisasi graph Modul B (vis-network) =====
window.JC_GROUP_STYLE = {
    Talenta: { color: '#0f172a', shape: 'dot', size: 22, font: '#0f172a' }, Asal: { color: '#0f172a', shape: 'dot', size: 22 },
    Lowongan: { color: '#4f46e5', shape: 'box' }, Pekerjaan: { color: '#0d9488', shape: 'box' },
    Skill: { color: '#16a34a', shape: 'dot', size: 14 }, SkillKurang: { color: '#dc2626', shape: 'dot', size: 14 },
    Kursus: { color: '#d97706', shape: 'diamond', size: 16 }, Sertifikasi: { color: '#9333ea', shape: 'star', size: 16 },
    Perusahaan: { color: '#0891b2', shape: 'box' }, Industri: { color: '#334155', shape: 'ellipse' },
    Kota: { color: '#64748b', shape: 'triangle', size: 14 }, Pendidikan: { color: '#a16207', shape: 'triangle', size: 14 },
};
window.renderGraphs = function () {
    if (!window.vis || !window.JC_GRAPHS) return;
    window.JC_GRAPHS.forEach(({ el, data }) => {
        const box = document.getElementById(el);
        if (!box || box.dataset.rendered) return;
        box.dataset.rendered = 1;
        const nodes = data.nodes.map(n => {
            const s = window.JC_GROUP_STYLE[n.group] || { color: '#64748b', shape: 'dot' };
            const box = ['box', 'ellipse'].includes(s.shape);
            return { id: n.id, label: n.label, shape: s.shape, size: s.size || 16, title: `${n.group}: ${n.label.replace('\n', ' ')}`,
                color: { background: box ? '#fff' : s.color, border: s.color, highlight: { background: s.color, border: s.color } },
                font: { color: box ? s.color : '#1e293b', size: 13, face: 'Segoe UI, system-ui, sans-serif', multi: false },
                borderWidth: box ? 2 : 1, margin: 8 };
        });
        const edges = data.edges.map(e => ({ ...e, font: { size: 10, color: '#64748b', strokeWidth: 3, align: 'middle' },
            color: { color: e.dashes ? '#fca5a5' : '#94a3b8', highlight: '#0d9488' }, smooth: { type: 'continuous' }, width: 1.3 }));
        new vis.Network(box, { nodes, edges }, {
            physics: { solver: 'forceAtlas2Based', forceAtlas2Based: { gravitationalConstant: -60, springLength: 110 }, stabilization: { iterations: 250 } },
            interaction: { hover: true, tooltipDelay: 120 }, layout: { improvedLayout: true },
        });
    });
};
document.addEventListener('DOMContentLoaded', () => window.renderGraphs());

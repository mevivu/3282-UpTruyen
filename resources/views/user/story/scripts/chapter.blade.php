<script>
    (function() {
        const content = document.getElementsByTagName('main')[0];

        // Danh sách font (label hiển thị, value áp dụng)
        const FONTS = [{
                label: 'Alegreya (serif)',
                value: "'Alegreya', serif"
            },
            {
                label: 'Inter (sans-serif)',
                value: "'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif"
            },
            {
                label: 'Montserrat (sans-serif)',
                value: "'Montserrat', 'Helvetica Neue', Arial, sans-serif"
            },
            {
                label: 'Nunito Sans (sans-serif)',
                value: "'Nunito Sans', 'Helvetica Neue', Arial, sans-serif"
            },
            {
                label: 'Open Sans (sans-serif)',
                value: "'Open Sans', 'Helvetica Neue', Arial, sans-serif"
            },
            {
                label: 'Roboto (sans-serif)',
                value: "'Roboto', 'Helvetica Neue', Arial, sans-serif"
            },
            {
                label: 'Palatino (serif)',
                value: "'Palatino Linotype', Palatino, 'Book Antiqua', serif"
            },
            {
                label: 'Georgia (serif)',
                value: "Georgia, 'Times New Roman', Times, serif"
            },
            {
                label: 'Times New Roman (serif)',
                value: "'Times New Roman', Times, serif"
            },
            {
                label: 'System UI',
                value: "system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif"
            }
        ];

        // Bảng ô màu
        const PALETTE = [
            '#ffffff', '#fafafa', '#f7f7f5', '#f5f6f7', '#f2f2ee',
            '#f7efe3', '#f4ecd8', '#efe3c6', '#e8dcc3',
            '#f3f5f7', '#e9eef3', '#e3e7ec', '#dfe3e8',
            '#d7dbdf', '#cfd4d9', '#c6cbd1',
            '#26282b', '#212325', '#1c1e21',
            '#151719', '#121316', '#0f1013',
            '#1f1c18', '#2a2420'
        ];

        // ===== Helpers màu sắc & style tag =====
        function hexToRgb(hex) {
            const m = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            if (!m) return null;
            return {
                r: parseInt(m[1], 16),
                g: parseInt(m[2], 16),
                b: parseInt(m[3], 16)
            };
        }

        function rgbToHex(r, g, b) {
            const toHex = v => v.toString(16).padStart(2, '0');
            return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
        }
        // Trộn 2 màu hex theo tỉ lệ w (0..1) nghiêng về c1
        function mixHex(c1, c2, w = 0.5) {
            const a = hexToRgb(c1),
                b = hexToRgb(c2);
            if (!a || !b) return c1;
            const r = Math.round(a.r * w + b.r * (1 - w));
            const g = Math.round(a.g * w + b.g * (1 - w));
            const b2 = Math.round(a.b * w + b.b * (1 - w));
            return rgbToHex(r, g, b2);
        }

        function ensureDynamicStyle() {
            let tag = document.getElementById('readerDynamic');
            if (!tag) {
                tag = document.createElement('style');
                tag.id = 'readerDynamic';
                document.head.appendChild(tag);
                // Viết rule 1 lần, màu sẽ lấy từ CSS variables
                tag.textContent = `
        .breadcrumb-item+.breadcrumb-item::before {
          color: var(--separator-color, #888) !important;
        }
        .breadcrumb-item.active {
          color: var(--text-color, #111) !important;
          font-style: italic;
        }
      `;
            }
            return tag;
        }

        ensureDynamicStyle();

        // ======= Render font options =======
        const fontSelect = document.getElementById('fontFamily');
        FONTS.forEach(f => {
            const opt = document.createElement('option');
            opt.value = f.value;
            opt.textContent = f.label;
            opt.style.fontFamily = f.value;
            fontSelect.appendChild(opt);
        });

        // ======= Render palette swatches =======
        const bgPalette = document.getElementById('bgPalette');
        const bgInput = document.getElementById('bgColor');

        function renderPalette(selected) {
            bgPalette.innerHTML = '';
            PALETTE.forEach(hex => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'swatch';
                b.style.backgroundColor = hex;
                b.setAttribute('aria-label', hex);
                if (hex.toLowerCase() === String(selected).toLowerCase()) b.classList.add('selected');
                b.addEventListener('click', () => {
                    bgInput.value = hex;
                    bgPalette.querySelectorAll('.swatch.selected').forEach(s => s.classList.remove(
                        'selected'));
                    b.classList.add('selected');
                    applySettings();
                });
                bgPalette.appendChild(b);
            });
        }

        function applySettings() {
            const bg = bgInput.value;
            const ff = fontSelect.value;
            const fs = document.getElementById('fontSize').value;
            const lh = document.getElementById('lineHeight').value;

            // nền + font body
            content.style.backgroundColor = bg;
            const isDark = isDarkHex(bg);
            const textColor = isDark ? '#eaeaea' : '#111111';
            content.style.color = textColor;
            content.style.fontFamily = ff;
            content.style.fontSize = `${parseInt(fs, 10)}px`;
            content.style.lineHeight = lh;

            // ==== TOKENS cho breadcrumb (và có thể tái dùng nơi khác) ====
            // màu muted/separator trộn giữa text và nền để dịu mắt
            const muted = mixHex(textColor, bg, isDark ? 0.55 : 0.6);
            const separator = mixHex(textColor, bg, isDark ? 0.5 : 0.45);

            content.style.setProperty('--text-color', textColor);
            content.style.setProperty('--muted-color', muted);
            content.style.setProperty('--separator-color', separator);

            // Lưu
            localStorage.setItem('readerSettings', JSON.stringify({
                bg,
                ff,
                fs,
                lh
            }));
        }

        function loadSettings() {
            try {
                const s = JSON.parse(localStorage.getItem('readerSettings'));
                const bg = (s && s.bg) || '#f1f3f5';
                const ff = (s && s.ff) || "'Palatino Linotype', Palatino, 'Book Antiqua', serif";
                const fs = (s && s.fs) || 18;
                const lh = (s && s.lh) || 1.8;

                // chọn font mặc định nếu chưa có trong list
                fontSelect.value = ff;
                if (fontSelect.value !== ff) fontSelect.selectedIndex = 0;

                document.getElementById('fontSize').value = fs;
                document.getElementById('lineHeight').value = lh;
                bgInput.value = bg;

                renderPalette(bg);
                applySettings();
            } catch (_) {
                renderPalette('#f1f3f5');
            }
        }

        function isDarkHex(hex) {
            const m = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            if (!m) return false;
            const r = parseInt(m[1], 16),
                g = parseInt(m[2], 16),
                b = parseInt(m[3], 16);
            // luminance
            return (0.2126 * r + 0.7152 * g + 0.0722 * b) < 140;
        }

        // Nút
        document.getElementById('applyBtn').addEventListener('click', applySettings);
        document.getElementById('resetBtn').addEventListener('click', () => {
            localStorage.removeItem('readerSettings');
            fontSelect.value = "'Palatino Linotype', Palatino, 'Book Antiqua', serif";
            document.getElementById('fontSize').value = 18;
            document.getElementById('lineHeight').value = 1.8;
            bgInput.value = '#f1f3f5';
            renderPalette('#f1f3f5');
            applySettings();
        });

        // Tự áp dụng khi thay đổi
        ['fontFamily', 'fontSize', 'lineHeight'].forEach(id => {
            document.getElementById(id).addEventListener('change', applySettings);
        });

        loadSettings();
    })();

    (function() {
        const area = document.getElementById('content');
        if (!area) return;

        // Chặn menu chuột phải trong #content
        area.addEventListener('contextmenu', e => e.preventDefault());

        // Chặn kéo để “kéo thả ảnh/đoạn text” ra ngoài
        area.addEventListener('dragstart', e => e.preventDefault());

        // Chặn sự kiện copy/cut/paste trong #content
        ['copy', 'cut', 'paste'].forEach(evt => {
            area.addEventListener(evt, e => e.preventDefault());
        });

        // Chặn các phím tắt phổ biến: Ctrl/Cmd + C, X, S, U, A (tùy bạn có muốn chặn A hay không)
        area.addEventListener('keydown', e => {
            const key = e.key.toLowerCase();
            const meta = e.ctrlKey || e.metaKey;

            // Bỏ qua nếu đang gõ trong input/textarea hoặc phần cho phép copy
            const t = e.target;
            const isEditable = t.closest('.allow-copy') || ['input', 'textarea'].includes(t.tagName
                .toLowerCase()) || t.isContentEditable;
            if (isEditable) return;

            if (meta && ['c', 'x', 's', 'u', 'a'].includes(key)) {
                e.preventDefault();
                e.stopPropagation();
            }
            // (tùy chọn) chặn F12/DevTools — không hiệu quả tuyệt đối nhưng hạn chế phần nào
            if (key === 'f12' || (meta && key === 'i' && e.shiftKey)) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
    })();
</script>

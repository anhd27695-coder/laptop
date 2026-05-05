<div
    id="nexttech-compare-overlay"
    class="fixed inset-0 z-[120] bg-black/50 hidden"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
>
    <div
        id="nexttech-compare-modal"
        class="absolute right-0 top-0 h-full w-full sm:w-[640px] bg-white dark:bg-slate-950 border-l border-gray-200 dark:border-slate-800 shadow-2xl"
    >
        <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01"/>
                    </svg>
                </span>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-slate-100">So sánh sản phẩm</h3>
                    <p id="nexttech-compare-subtitle" class="text-sm text-gray-600 dark:text-slate-300">Chọn tối đa 2 sản phẩm</p>
                </div>
            </div>
            <button type="button" class="p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800/60 transition-colors" onclick="window.nexttechCompare && window.nexttechCompare.close()">
                <svg class="w-5 h-5 text-gray-700 dark:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-4 h-[calc(100%-64px)] overflow-y-auto">
            <div id="nexttech-compare-empty" class="text-center py-10 text-gray-600 dark:text-slate-300 hidden">
                <svg class="w-14 h-14 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H4 9zm0 0l1 4m0-4h6m-6 0v4m6-4l1 4m0-4h5M15 9v10M7 9v10"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18"/>
                </svg>
                <p class="font-semibold">Chưa có sản phẩm để so sánh</p>
                <p class="text-sm">Chọn thêm sản phẩm từ trang sản phẩm để xem bảng so sánh.</p>
            </div>

            <div id="nexttech-compare-loading" class="flex items-center gap-3 py-10 justify-center hidden">
                <div class="w-8 h-8 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-gray-700 dark:text-slate-200 font-medium">Đang tải thông số...</p>
            </div>

            <div id="nexttech-compare-suggestions-wrap" class="hidden mb-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-slate-100">Gợi ý để so sánh</h4>
                    <span id="nexttech-compare-suggestions-source" class="text-xs text-gray-500 dark:text-slate-400"></span>
                </div>
                <div id="nexttech-compare-suggestions-list" class="flex gap-3 overflow-x-auto pb-2"></div>
            </div>

            <div id="nexttech-compare-table-wrap" class="hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-[720px] w-full text-sm border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-slate-900">
                                <th class="text-left px-3 py-3 font-semibold text-gray-700 dark:text-slate-200 border-b border-gray-100 dark:border-slate-800">
                                    Thông số
                                </th>
                                <th id="nexttech-compare-head-1" class="text-left px-3 py-3 font-semibold text-gray-700 dark:text-slate-200 border-b border-gray-100 dark:border-slate-800">
                                    Sản phẩm 1
                                </th>
                                <th id="nexttech-compare-head-2" class="text-left px-3 py-3 font-semibold text-gray-700 dark:text-slate-200 border-b border-gray-100 dark:border-slate-800">
                                    Sản phẩm 2
                                </th>
                            </tr>
                        </thead>
                        <tbody id="nexttech-compare-tbody"></tbody>
                    </table>
                </div>

                <div class="mt-4 flex items-center justify-between gap-4">
                    <p id="nexttech-compare-helper" class="text-xs text-gray-500 dark:text-slate-400">
                        Màu xanh: thông số tốt hơn, màu đỏ: thông số kém hơn.
                    </p>
                    <button type="button" id="nexttech-compare-clear-all" class="hidden btn-secondary text-xs px-4 py-2 border-blue-400 dark:border-blue-500">
                        Xóa tất cả
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes nexttechCompareFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes nexttechCompareFadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes nexttechCompareSlideIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes nexttechCompareHighlightPulse {
        0% { transform: scale(1); }
        35% { transform: scale(1.012); }
        100% { transform: scale(1); }
    }

    .nexttech-compare-fade-in {
        animation: nexttechCompareFadeIn 220ms ease-out both;
    }

    .nexttech-compare-fade-out {
        animation: nexttechCompareFadeOut 180ms ease-in both;
    }

    .nexttech-compare-slide-in {
        animation: nexttechCompareSlideIn 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
        will-change: transform, opacity;
    }

    .nexttech-compare-highlight-pulse {
        animation: nexttechCompareHighlightPulse 700ms ease-out both;
        will-change: transform;
    }

    @media (prefers-reduced-motion: reduce) {
        .nexttech-compare-fade-in,
        .nexttech-compare-fade-out,
        .nexttech-compare-slide-in,
        .nexttech-compare-highlight-pulse {
            animation: none !important;
        }
    }
</style>

<script>
    (function () {
        const COMPARE_KEY = 'nexttech_compare_ids';
        const MAX = 2;

        const storageOk = true;
        const toastFn = function (msg, type) {
            if (typeof window.showToast === 'function') {
                window.showToast(msg, type || 'info');
            }
        };

        const modalOverlay = document.getElementById('nexttech-compare-overlay');
        const modal = document.getElementById('nexttech-compare-modal');
        const emptyEl = document.getElementById('nexttech-compare-empty');
        const loadingEl = document.getElementById('nexttech-compare-loading');
        const tableWrapEl = document.getElementById('nexttech-compare-table-wrap');
        const tbodyEl = document.getElementById('nexttech-compare-tbody');
        const subtitleEl = document.getElementById('nexttech-compare-subtitle');
        const clearAllBtn = document.getElementById('nexttech-compare-clear-all');
        const suggestionsWrapEl = document.getElementById('nexttech-compare-suggestions-wrap');
        const suggestionsListEl = document.getElementById('nexttech-compare-suggestions-list');
        const suggestionsSourceEl = document.getElementById('nexttech-compare-suggestions-source');
        let lastComparedIds = [];

        const specRows = [
            { key: 'cpu', label: 'CPU', compareType: 'cpu' },
            { key: 'ram', label: 'RAM', compareType: 'ram' },
            { key: 'storage', label: 'Ổ cứng', compareType: 'storage' },
            { key: 'screen_size', label: 'Màn hình' },
            { key: 'graphics_card', label: 'Card đồ họa', compareType: 'gpu' },
            { key: 'operating_system', label: 'Hệ điều hành' },
            { key: 'color', label: 'Màu sắc' },
            { key: 'warranty', label: 'Bảo hành' },
            { key: 'price', label: 'Giá', compareType: 'price' },
        ];

        function safeParseIds() {
            try {
                const raw = localStorage.getItem(COMPARE_KEY);
                if (!raw) return [];
                const parsed = JSON.parse(raw);
                if (!Array.isArray(parsed)) return [];
                const ids = parsed.map((v) => parseInt(v)).filter((n) => Number.isFinite(n));
                return Array.from(new Set(ids)).slice(0, MAX);
            } catch (e) {
                return [];
            }
        }

        function setIds(ids) {
            const unique = Array.from(new Set(ids)).slice(0, MAX);
            try {
                localStorage.setItem(COMPARE_KEY, JSON.stringify(unique));
                // Optional: mirror to sessionStorage for same-tab persistence patterns
                sessionStorage.setItem(COMPARE_KEY, JSON.stringify(unique));
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('nexttech:compareChanged'));
        }

        function formatVnd(n) {
            if (n === null || n === undefined || n === '') return '—';
            const num = typeof n === 'number' ? n : parseFloat(n);
            if (!Number.isFinite(num)) return String(n || '—');
            return new Intl.NumberFormat('vi-VN').format(num) + '₫';
        }

        function norm(v) {
            if (v === null || v === undefined) return '';
            return String(v).trim().toLowerCase();
        }

        function extractNumber(value) {
            const m = String(value || '').replace(',', '.').match(/(\d+(\.\d+)?)/);
            return m ? parseFloat(m[1]) : null;
        }

        function parseCapacityToGb(value) {
            const text = norm(value);
            if (!text) return null;

            let score = 0;
            const tbMatches = text.match(/(\d+(\.\d+)?)\s*tb/g) || [];
            const gbMatches = text.match(/(\d+(\.\d+)?)\s*gb/g) || [];

            tbMatches.forEach((m) => {
                const n = extractNumber(m);
                if (n !== null) score += n * 1024;
            });
            gbMatches.forEach((m) => {
                const n = extractNumber(m);
                if (n !== null) score += n;
            });

            if (score > 0) return score;
            return extractNumber(text);
        }

        function scoreByKeywords(text, rules) {
            const t = norm(text);
            if (!t) return null;

            let maxScore = 0;
            rules.forEach((rule) => {
                if (rule.pattern.test(t)) {
                    maxScore = Math.max(maxScore, rule.score);
                }
            });
            return maxScore > 0 ? maxScore : null;
        }

        function scoreCpu(value) {
            const rules = [
                { pattern: /(core\s*i9|ultra\s*9|ryzen\s*9|apple\s*m3\s*max|apple\s*m3\s*pro)/i, score: 9 },
                { pattern: /(core\s*i7|ultra\s*7|ryzen\s*7|apple\s*m3|apple\s*m2\s*pro|apple\s*m2)/i, score: 7 },
                { pattern: /(core\s*i5|ultra\s*5|ryzen\s*5|apple\s*m1)/i, score: 5 },
                { pattern: /(core\s*i3|ryzen\s*3)/i, score: 3 },
                { pattern: /(pentium|celeron|athlon)/i, score: 1 },
            ];
            const keywordScore = scoreByKeywords(value, rules) || 0;
            const ghz = extractNumber(String(value || '').match(/(\d+(\.\d+)?)\s*ghz/i)?.[0] || '');
            const ghzScore = ghz ? ghz * 0.5 : 0;
            return keywordScore + ghzScore;
        }

        function scoreGpu(value) {
            const rules = [
                { pattern: /(rtx\s*4090|rtx\s*4080|rx\s*7900)/i, score: 10 },
                { pattern: /(rtx\s*4070|rtx\s*4060|rx\s*7800|rx\s*7700)/i, score: 8 },
                { pattern: /(rtx\s*4050|rtx\s*3070|rtx\s*3060|rx\s*7600)/i, score: 6 },
                { pattern: /(gtx\s*1660|gtx\s*1650|rtx\s*3050|arc\s*a750)/i, score: 4 },
                { pattern: /(iris\s*xe|radeon\s*graphics|intel\s*uhd|vega)/i, score: 2 },
            ];
            return scoreByKeywords(value, rules) || 0;
        }

        function scoreRam(value) {
            const baseGb = parseCapacityToGb(value) || 0;
            const text = norm(value);
            let ddrBonus = 0;
            if (/ddr5|lpddr5x|lpddr5/.test(text)) ddrBonus = 2;
            else if (/ddr4|lpddr4x|lpddr4/.test(text)) ddrBonus = 1;
            return baseGb + ddrBonus;
        }

        function scoreStorage(value) {
            const baseGb = parseCapacityToGb(value) || 0;
            const text = norm(value);
            let typeBonus = 0;
            if (/nvme|pcie\s*4|pcie\s*5|ssd/.test(text)) typeBonus = 2;
            else if (/hdd/.test(text)) typeBonus = 0.5;
            return baseGb + typeBonus;
        }

        function compareMetric(compareType, a, b) {
            const na = norm(a);
            const nb = norm(b);

            if (!na && !nb) return 0;
            if (!na && nb) return -1;
            if (na && !nb) return 1;

            if (na === nb) return 0;

            let scoreA = null;
            let scoreB = null;

            switch (compareType) {
                case 'price':
                    scoreA = parseFloat(a);
                    scoreB = parseFloat(b);
                    if (!Number.isFinite(scoreA) || !Number.isFinite(scoreB)) return 0;
                    return scoreA < scoreB ? 1 : -1;
                case 'ram':
                    scoreA = scoreRam(a);
                    scoreB = scoreRam(b);
                    break;
                case 'storage':
                    scoreA = scoreStorage(a);
                    scoreB = scoreStorage(b);
                    break;
                case 'cpu':
                    scoreA = scoreCpu(a);
                    scoreB = scoreCpu(b);
                    break;
                case 'gpu':
                    scoreA = scoreGpu(a);
                    scoreB = scoreGpu(b);
                    break;
                default:
                    return 0;
            }

            if (scoreA === scoreB) return 0;
            return scoreA > scoreB ? 1 : -1;
        }

        function smartHighlightClass(compareType, a, b) {
            if (!compareType) return { a: '', b: '' };

            const good = 'bg-green-50 dark:bg-green-900/20 text-green-800 dark:text-green-100';
            const bad = 'bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-100';

            const result = compareMetric(compareType, a, b);
            if (result === 0) return { a: '', b: '' };

            return result > 0 ? { a: good, b: bad } : { a: bad, b: good };
        }

        async function fetchSpecs(ids) {
            const query = encodeURIComponent(ids.join(','));
            const res = await fetch('/compare/specs?ids=' + query, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) throw new Error('Failed to fetch compare specs');
            const json = await res.json();
            return json.products || [];
        }

        async function fetchSuggestions(ids) {
            const query = encodeURIComponent(ids.join(','));
            const res = await fetch('/compare/suggestions?ids=' + query + '&limit=8', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) throw new Error('Failed to fetch compare suggestions');
            return await res.json();
        }

        function syncNavbarBadge() {
            const badgeEl = document.getElementById('nexttech-compare-badge');
            if (!badgeEl) return;
            const ids = safeParseIds();
            badgeEl.textContent = String(ids.length);
            badgeEl.classList.toggle('hidden', ids.length === 0);
        }

        function syncAllToggleButtons() {
            const ids = safeParseIds();
            const canAddMore = ids.length < MAX;
            document.querySelectorAll('[data-nexttech-compare-toggle]').forEach((btn) => {
                const id = parseInt(btn.getAttribute('data-nexttech-compare-toggle'));
                if (!Number.isFinite(id)) return;
                const active = ids.includes(id);
                btn.disabled = !active && !canAddMore;

                // Visual sync
                btn.classList.toggle('text-blue-600', active);
                btn.classList.toggle('bg-blue-50', active);
                btn.classList.toggle('border-blue-200', active);
                btn.classList.toggle('text-gray-600', !active);
                btn.classList.toggle('hover:text-blue-600', !active);
                btn.classList.toggle('border-gray-200', !active);
            });
        }

        let activeRenderToken = 0;
        async function render() {
            if (!tableWrapEl || !tbodyEl) return;

            const ids = safeParseIds();
            const prevIds = lastComparedIds.slice();
            syncNavbarBadge();
            syncAllToggleButtons();

            if (ids.length === 0) {
                emptyEl && emptyEl.classList.remove('hidden');
                loadingEl && loadingEl.classList.add('hidden');
                tableWrapEl && tableWrapEl.classList.add('hidden');
                suggestionsWrapEl && suggestionsWrapEl.classList.add('hidden');
                lastComparedIds = ids.slice();
                if (subtitleEl) subtitleEl.textContent = 'Chọn tối đa 2 sản phẩm';
                if (clearAllBtn) clearAllBtn.classList.add('hidden');
                return;
            }

            if (clearAllBtn) clearAllBtn.classList.toggle('hidden', ids.length === 0 || ids.length === 1);

            emptyEl && emptyEl.classList.add('hidden');
            loadingEl && loadingEl.classList.remove('hidden');
            tableWrapEl && tableWrapEl.classList.add('hidden');
            tbodyEl.innerHTML = '';

            const token = ++activeRenderToken;

            try {
                const products = await fetchSpecs(ids);
                if (token !== activeRenderToken) return;

                const p1 = products[0] || null;
                const p2 = products[1] || null;

                function productHeaderCell(p, idx) {
                    if (!p) {
                        return `
                            <div class="text-sm text-gray-500 dark:text-slate-400">
                                Chưa chọn
                            </div>
                        `;
                    }

                    const img = p.main_image ? `<img src="${p.main_image}" alt="${p.name || ''}" class="w-12 h-12 rounded-lg object-cover border border-gray-100">` : '';
                    const price = formatVnd(p.final_price);
                    return `
                        <div class="flex items-start gap-3">
                            ${img}
                            <div class="min-w-0 flex-1">
                                <div class="font-semibold text-gray-900 dark:text-slate-100 line-clamp-2">${p.name || ''}</div>
                                <div class="text-xs text-blue-700 dark:text-blue-200 font-semibold mt-1">${price}</div>
                                <div class="mt-2">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white/70 border border-gray-200 hover:bg-red-50 hover:border-red-200 text-red-700 dark:text-red-300 dark:bg-slate-900/40 transition-colors"
                                        onclick="window.nexttechCompare && window.nexttechCompare.removeById(${p.id})"
                                    >
                                        Xóa
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }

                const head1 = document.getElementById('nexttech-compare-head-1');
                const head2 = document.getElementById('nexttech-compare-head-2');
                if (head1) head1.innerHTML = productHeaderCell(p1, 1);
                if (head2) head2.innerHTML = productHeaderCell(p2, 2);

                let html = '';
                for (const row of specRows) {
                    const a = p1 ? (p1.specs ? p1.specs[row.key] : null) : null;
                    const b = p2 ? (p2.specs ? p2.specs[row.key] : null) : null;

                    const cellClass = smartHighlightClass(row.compareType, a, b);
                    const hasDiffAnimation = ids.length === 2 && (cellClass.a || cellClass.b);
                    const pulseClass = hasDiffAnimation ? 'nexttech-compare-highlight-pulse' : '';

                    let displayA = a;
                    let displayB = b;
                    if (row.key === 'price') {
                        displayA = formatVnd(a);
                        displayB = formatVnd(b);
                    } else {
                        displayA = (a === null || a === undefined || a === '') ? '—' : String(a);
                        displayB = (b === null || b === undefined || b === '') ? '—' : String(b);
                    }

                    html += `
                        <tr class="bg-white dark:bg-slate-950">
                            <td class="px-3 py-2 border-t border-gray-100 dark:border-slate-800 text-gray-700 dark:text-slate-200 font-medium">${row.label}</td>
                            <td class="px-3 py-2 border-t border-gray-100 dark:border-slate-800 text-right font-medium ${cellClass.a} ${pulseClass}">${displayA}</td>
                            <td class="px-3 py-2 border-t border-gray-100 dark:border-slate-800 text-right font-medium ${cellClass.b} ${pulseClass}">${displayB}</td>
                        </tr>
                    `;
                }

                tbodyEl.innerHTML = html;
                loadingEl && loadingEl.classList.add('hidden');
                tableWrapEl && tableWrapEl.classList.remove('hidden');
                tableWrapEl && tableWrapEl.classList.remove('nexttech-compare-fade-in', 'nexttech-compare-slide-in');

                const actionAdded = ids.length > prevIds.length;
                const actionRemoved = ids.length < prevIds.length;
                if (tableWrapEl) {
                    // Restart animation without layout thrash-heavy operations
                    void tableWrapEl.offsetWidth;
                    if (actionAdded) {
                        tableWrapEl.classList.add('nexttech-compare-slide-in');
                    } else if (actionRemoved) {
                        tableWrapEl.classList.add('nexttech-compare-fade-in');
                    }
                }

                // Show suggestions only when exactly 1 product is selected
                if (ids.length === 1) {
                    try {
                        const suggestionPayload = await fetchSuggestions(ids);
                        const suggestionItems = suggestionPayload.products || [];

                        if (suggestionItems.length > 0 && suggestionsWrapEl && suggestionsListEl) {
                            const sourceMap = {
                                same_category: 'Cùng danh mục',
                                price_range: 'Cùng tầm giá',
                                hybrid: 'Cùng danh mục / tầm giá',
                            };

                            if (suggestionsSourceEl) {
                                suggestionsSourceEl.textContent = sourceMap[suggestionPayload.source] || '';
                            }

                            suggestionsListEl.innerHTML = suggestionItems.map(function (item) {
                                const img = item.main_image
                                    ? `<img src="${item.main_image}" alt="${item.name || ''}" class="w-full h-24 object-cover rounded-lg border border-gray-100">`
                                    : `<div class="w-full h-24 rounded-lg bg-gray-100"></div>`;

                                return `
                                    <div class="min-w-[190px] max-w-[190px] bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl p-2">
                                        ${img}
                                        <div class="mt-2 text-xs text-blue-600 dark:text-blue-300 font-semibold">${item.brand || ''}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-slate-100 line-clamp-2 min-h-[40px]">${item.name || ''}</div>
                                        <div class="text-sm font-bold text-blue-700 dark:text-blue-200 mt-1">${formatVnd(item.final_price)}</div>
                                        <button
                                            type="button"
                                            class="mt-2 w-full text-xs px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white"
                                            onclick="window.nexttechCompare && window.nexttechCompare.addById(${item.id})"
                                        >
                                            So sánh
                                        </button>
                                    </div>
                                `;
                            }).join('');

                            suggestionsWrapEl.classList.remove('hidden');
                        } else {
                            suggestionsWrapEl && suggestionsWrapEl.classList.add('hidden');
                        }
                    } catch (e) {
                        suggestionsWrapEl && suggestionsWrapEl.classList.add('hidden');
                    }
                } else {
                    suggestionsWrapEl && suggestionsWrapEl.classList.add('hidden');
                }

                if (subtitleEl) subtitleEl.textContent = ids.length === 1 ? 'Chọn thêm 1 sản phẩm để so sánh' : 'So sánh trực tiếp 2 sản phẩm';
                lastComparedIds = ids.slice();
            } catch (e) {
                loadingEl && loadingEl.classList.add('hidden');
                emptyEl && emptyEl.classList.remove('hidden');
                suggestionsWrapEl && suggestionsWrapEl.classList.add('hidden');
                lastComparedIds = ids.slice();
                if (subtitleEl) subtitleEl.textContent = 'Không thể tải thông số';
            }
        }

        function open() {
            if (!modalOverlay || !modal) return;
            syncNavbarBadge();
            syncAllToggleButtons();

            modalOverlay.classList.remove('hidden');
            modalOverlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            render();
        }

        function close() {
            if (!modalOverlay) return;
            modalOverlay.classList.add('hidden');
            modalOverlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function addById(productId) {
            const id = parseInt(productId);
            if (!Number.isFinite(id)) return;

            const ids = safeParseIds();
            if (ids.includes(id)) {
                // Toggle off
                setIds(ids.filter((x) => x !== id));
                return;
            }

            if (ids.length >= MAX) {
                toastFn('Bạn chỉ có thể so sánh tối đa 2 sản phẩm.', 'warning');
                syncAllToggleButtons();
                return;
            }

            ids.push(id);
            setIds(ids);

            // Auto-open when user has chosen 2 products
            if (ids.length === MAX && modalOverlay && modalOverlay.classList.contains('hidden')) {
                open();
            } else if (modalOverlay && !modalOverlay.classList.contains('hidden')) {
                render();
            }

            toastFn(ids.length === 1 ? 'Đã thêm vào danh sách so sánh.' : 'Đã sẵn sàng so sánh 2 sản phẩm.', 'success');
        }

        function removeById(productId) {
            const id = parseInt(productId);
            if (!Number.isFinite(id)) return;

            const ids = safeParseIds();
            const nextIds = ids.filter((x) => x !== id);

            if (modalOverlay && !modalOverlay.classList.contains('hidden') && tableWrapEl && !tableWrapEl.classList.contains('hidden')) {
                tableWrapEl.classList.remove('nexttech-compare-fade-in', 'nexttech-compare-slide-in');
                void tableWrapEl.offsetWidth;
                tableWrapEl.classList.add('nexttech-compare-fade-out');

                setTimeout(function () {
                    tableWrapEl.classList.remove('nexttech-compare-fade-out');
                    setIds(nextIds);
                    render();
                }, 180);
                return;
            }

            setIds(nextIds);
            if (modalOverlay && !modalOverlay.classList.contains('hidden')) render();
        }

        function toggleById(productId) {
            const id = parseInt(productId);
            if (!Number.isFinite(id)) return;
            addById(id);
        }

        function isOpen() {
            return modalOverlay && !modalOverlay.classList.contains('hidden');
        }

        if (modalOverlay) {
            modalOverlay.addEventListener('click', function (e) {
                if (e.target === modalOverlay) close();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isOpen()) close();
        });

        window.nexttechCompare = {
            open,
            close,
            addById,
            removeById,
            toggleById,
            getIds: safeParseIds,
            render,
        };

        window.addEventListener('nexttech:compareChanged', function () {
            syncNavbarBadge();
            syncAllToggleButtons();
            if (isOpen()) render();
        });

        window.addEventListener('storage', function (e) {
            if (e.key !== COMPARE_KEY) return;
            syncNavbarBadge();
            syncAllToggleButtons();
            if (isOpen()) render();
        });

        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function () {
                setIds([]);
                render();
                close();
                toastFn('Đã xóa danh sách so sánh.', 'info');
            });
        }

        // Initial sync
        document.addEventListener('DOMContentLoaded', function () {
            syncNavbarBadge();
            syncAllToggleButtons();
        });
    })();
</script>


(() => {
    'use strict';

    const script = document.currentScript;
    const glossaryUrl = script?.dataset.glossaryUrl;
    const copyUrl = script?.dataset.copyUrl;
    const activeLanguage = () => document.documentElement.dataset.portalLanguage === 'bm' ? 'bm' : 'en';
    const textRecords = new WeakMap();
    const attributeRecords = new WeakMap();
    const translatableAttributes = ['placeholder', 'title', 'aria-label', 'alt', 'value'];
    const excludedSelector = 'script, style, noscript, svg, .language-switch, [data-no-translate], [contenteditable="true"]';
    const dateMonthNames = {
        bm: {
            january: 'Januari', jan: 'Jan', february: 'Februari', feb: 'Feb',
            march: 'Mac', mar: 'Mac', april: 'April', apr: 'Apr', may: 'Mei',
            june: 'Jun', jun: 'Jun', july: 'Julai', jul: 'Jul',
            august: 'Ogos', aug: 'Ogo', september: 'September', sep: 'Sep',
            october: 'Oktober', oct: 'Okt', november: 'November', nov: 'Nov',
            december: 'Disember', dec: 'Dis',
        },
        en: {
            januari: 'January', jan: 'Jan', februari: 'February', feb: 'Feb',
            mac: 'March', april: 'April', apr: 'Apr', mei: 'May',
            jun: 'Jun', julai: 'July', jul: 'Jul', ogos: 'August', ogo: 'Aug',
            september: 'September', sep: 'Sep', oktober: 'October', okt: 'Oct',
            november: 'November', nov: 'Nov', disember: 'December', dis: 'Dec',
        },
    };
    let dictionaries = null;
    let observer = null;

    const escapeRegExp = value => value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

    function buildDirection(entries, sourceKey, targetKey) {
        const map = new Map();
        for (const entry of entries) {
            const source = String(entry[sourceKey] ?? '').trim();
            const target = String(entry[targetKey] ?? '').trim();
            if (source && target && !map.has(source.toLocaleLowerCase())) map.set(source.toLocaleLowerCase(), target);
        }

        const alternatives = [...map.keys()].sort((a, b) => b.length - a.length).map(escapeRegExp);
        const matcher = alternatives.length
            ? new RegExp(`(^|[^\\p{L}\\p{N}])(${alternatives.join('|')})(?=$|[^\\p{L}\\p{N}])`, 'giu')
            : null;

        return value => {
            if (!matcher || !value) return value;
            matcher.lastIndex = 0;
            return value.replace(matcher, (whole, prefix, matched) => {
                const translated = map.get(matched.toLocaleLowerCase());
                if (!translated) return whole;
                if (matched === matched.toLocaleUpperCase()) return prefix + translated.toLocaleUpperCase();
                if (matched === matched.toLocaleLowerCase()) return prefix + translated.toLocaleLowerCase();
                return prefix + translated;
            });
        };
    }

    function localizeDateMonths(value, language) {
        const monthMap = dateMonthNames[language];
        const months = Object.keys(monthMap).sort((a, b) => b.length - a.length).map(escapeRegExp).join('|');
        const dateMonth = new RegExp(`(\\b\\d{1,2}\\s+)?(${months})(?=(?:\\s+\\d{1,2})?(?:,)?\\s+\\d{4}\\b)`, 'giu');

        return value.replace(dateMonth, (whole, dayPrefix = '', month) => {
            const translated = monthMap[month.toLocaleLowerCase()];
            if (!translated) return whole;
            const formatted = month[0] === month[0].toLocaleUpperCase()
                ? translated[0].toLocaleUpperCase() + translated.slice(1)
                : translated.toLocaleLowerCase();
            return dayPrefix + formatted;
        });
    }

    function localizeCounts(value, language) {
        const pattern = language === 'bm'
            ? /\b(\d+)\s+of\s+(\d+)\b/giu
            : /\b(\d+)\s+daripada\s+(\d+)\b/giu;
        return value.replace(pattern, (_, current, total) => language === 'bm'
            ? `${current} daripada ${total}`
            : `${current} of ${total}`);
    }

    function translateValue(value, language) {
        return localizeCounts(localizeDateMonths(dictionaries[language](value), language), language);
    }

    function translateTextNode(node, language) {
        if (!node.nodeValue || node.parentElement?.closest(excludedSelector)) return;
        let record = textRecords.get(node);
        if (!record) {
            record = { original: node.nodeValue, rendered: node.nodeValue };
            textRecords.set(node, record);
        } else if (node.nodeValue !== record.rendered) {
            // The page itself updated this node after our previous pass.
            record.original = node.nodeValue;
        }

        const rendered = translateValue(record.original, language);
        record.rendered = rendered;
        if (node.nodeValue !== rendered) node.nodeValue = rendered;
    }

    function translateAttributes(element, language) {
        if (!(element instanceof Element) || element.matches(excludedSelector)) return;
        let records = attributeRecords.get(element);
        if (!records) {
            records = new Map();
            attributeRecords.set(element, records);
        }

        for (const name of translatableAttributes) {
            if (!element.hasAttribute(name)) continue;
            // Form values carry filter keys or user-entered data, so changing
            // them can break submissions. Only translate visible input buttons.
            if (name === 'value' && !(element instanceof HTMLInputElement && ['button', 'submit', 'reset'].includes(element.type))) continue;
            const value = element.getAttribute(name);
            let record = records.get(name);
            if (!record) {
                record = { original: value, rendered: value };
                records.set(name, record);
            } else if (value !== record.rendered) {
                record.original = value;
            }

            const rendered = translateValue(record.original, language);
            record.rendered = rendered;
            if (value !== rendered) element.setAttribute(name, rendered);
        }
    }

    function translateTree(root, language) {
        if (!root || !dictionaries) return;
        if (root.nodeType === Node.TEXT_NODE) {
            translateTextNode(root, language);
            return;
        }
        if (root.nodeType !== Node.ELEMENT_NODE && root !== document) return;
        if (root instanceof Element && root.matches(excludedSelector)) return;

        if (root instanceof Element) translateAttributes(root, language);
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                return node.parentElement?.closest(excludedSelector) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT;
            },
        });
        let node;
        while ((node = walker.nextNode())) translateTextNode(node, language);
        if (root instanceof Element) root.querySelectorAll('*').forEach(element => translateAttributes(element, language));
    }

    function updateLanguageControls(language) {
        document.documentElement.dataset.portalLanguage = language;
        document.documentElement.lang = language === 'bm' ? 'ms' : 'en';
        document.querySelectorAll('[data-portal-language]').forEach(link => {
            const selected = link.dataset.portalLanguage === language;
            link.classList.toggle('is-current', selected);
            if (selected) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    }

    function startObserver() {
        if (observer || !document.body) return;
        observer = new MutationObserver(mutations => {
            const language = activeLanguage();
            for (const mutation of mutations) {
                if (mutation.type === 'characterData') {
                    translateTextNode(mutation.target, language);
                } else if (mutation.type === 'attributes') {
                    translateAttributes(mutation.target, language);
                } else {
                    mutation.addedNodes.forEach(node => translateTree(node, language));
                }
            }
        });
        observer.observe(document.body, {
            subtree: true,
            childList: true,
            characterData: true,
            attributes: true,
            attributeFilter: translatableAttributes,
        });
    }

    function translateDocument(language) {
        updateLanguageControls(language);
        translateTree(document.body, language);

        const title = document.querySelector('head > title');
        if (title) translateTextNode(title.firstChild || title.appendChild(document.createTextNode('')), language);
        document.querySelectorAll('meta[name="description"]').forEach(meta => translateAttributes(meta, language));
        startObserver();
    }

    async function initialize() {
        updateLanguageControls(activeLanguage());
        document.querySelectorAll('[data-portal-language]').forEach(link => {
            link.addEventListener('click', () => {
                try { localStorage.setItem('portal-language', link.dataset.portalLanguage); } catch (_) {}
            });
        });

        try {
            const response = await fetch(glossaryUrl, { credentials: 'same-origin', cache: 'force-cache' });
            if (!response.ok) throw new Error(`Glossary request failed (${response.status})`);
            const entries = await response.json();
            // Keep the workbook glossary as the source of truth, then add translations
            // for fixed portal copy that is not part of the workbook.
            if (copyUrl) {
                try {
                    const copyResponse = await fetch(copyUrl, { credentials: 'same-origin', cache: 'force-cache' });
                    if (copyResponse.ok) entries.push(...await copyResponse.json());
                } catch (error) {
                    console.warn('Supplemental portal translations could not be loaded.', error);
                }
            }
            dictionaries = {
                bm: buildDirection(entries, 'en', 'ms'),
                en: buildDirection(entries, 'ms', 'en'),
            };
            translateDocument(activeLanguage());
        } catch (error) {
            // Keep the original portal content usable if the glossary asset cannot load.
            console.error('Portal language glossary could not be loaded.', error);
        }
    }

    initialize();
})();

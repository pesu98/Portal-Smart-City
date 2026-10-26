(() => {
    const root = document.querySelector('.db-page');
    if (!root || root.dataset.dashboardInitialized) return;
    root.dataset.dashboardInitialized = 'true';

    // Existing sample dataset and calculations are unchanged.
    const rows = [
        ['governance','Governance',14,7,5,1,1,84,4], ['economy','Economy',11,5,4,1,1,70,3],
        ['living','Living',12,6,4,1,1,68,3], ['people','People',10,4,4,2,0,66,2],
        ['mobility','Mobility',13,7,4,1,1,74,4], ['environment','Environment',13,6,5,2,0,71,4],
        ['infrastructure','Infrastructure',12,7,5,0,0,69,4]
    ].map(([key,name,total,achieved,progress,notstarted,pending,rate,initiatives]) => ({key,name,total,achieved,progress,notstarted,pending,rate,initiatives}));
    const years = [2022,2023,2024,2025,2026], factors = [.5,.667,.806,.889,1];
    const fields = ['achieved','progress','notstarted','pending'];
    const labels = ['Achieved','In Progress','Not Started','Data Pending'];
    const colors = ['#0ca56f','#246ae2','#9bc7de','#e6b647'];
    const icons = {governance:'landmark',economy:'chart-line',living:'house',people:'users',mobility:'bicycle',environment:'leaf',infrastructure:'network-wired'};
    const year = root.querySelector('#db-year'), domain = root.querySelector('#db-domain'), status = root.querySelector('#db-status');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const find = id => root.querySelector('#db-' + id);
    const countStates = new Map();
    let countFrame = 0;
    function tick(now) {
        let running = false;
        countStates.forEach((state, el) => {
            if (!state.active) return;
            const t = Math.min(1, (now - state.start) / 950);
            el.textContent = Math.round(state.from + (state.target - state.from) * (1 - (1 - t) ** 3)) + state.suffix;
            state.active = t < 1;
            running ||= state.active;
        });
        countFrame = running ? requestAnimationFrame(tick) : 0;
    }
    function animateCount(el, state, from) {
        state.from = from;
        state.start = performance.now();
        state.active = true;
        el.textContent = from + state.suffix;
        if (!countFrame) countFrame = requestAnimationFrame(tick);
    }
    function set(id, value) {
        const el = find(id);
        if (!el.hasAttribute('data-db-count')) { el.textContent = value; return; }
        const previous = countStates.get(el);
        const from = parseFloat(el.textContent) || 0;
        const state = {target:parseFloat(value), suffix:String(value).endsWith('%') ? '%' : '', seen:previous?.seen || false, active:false};
        countStates.set(el, state);
        const bounds = el.getBoundingClientRect();
        if (!reduced.matches && state.seen && bounds.top < innerHeight && bounds.bottom > 0 && from !== state.target) animateCount(el, state, from);
        else el.textContent = value;
    }
    function snapshot(row, y) {
        const factor = factors[years.indexOf(y)], achieved = Math.round(row.achieved * factor), progress = Math.round(row.progress * factor);
        return {...row, achieved, progress, notstarted:row.total-achieved-progress-row.pending, rate:Math.round(row.rate*factor)};
    }
    function totals(list) { return fields.reduce((sum,key) => { sum[key] = list.reduce((n,r) => n+r[key],0); return sum; }, {}); }
    function weighted(list) { return Math.round(list.reduce((a,r) => a+r.rate*r.total,0) / list.reduce((a,r) => a+r.total,0)); }
    function filterBy(control, value) { control.value = value; control.dispatchEvent(new Event('change', {bubbles:true})); }
    function icon(key) { const el = document.createElement('i'); el.className = 'fa-solid fa-' + icons[key]; el.setAttribute('aria-hidden','true'); return el; }
    function deltaText(change, y, unit = '') {
        return y === 2022 ? 'Baseline year' : (change === 0 ? 'No change' : (change > 0 ? '+' : '') + change + unit) + ' vs ' + (y-1);
    }
    function legend(id, counts) {
        const list = find(id), interactive = id === 'status-legend';
        list.replaceChildren();
        fields.forEach((key,i) => {
            const li = document.createElement('li'), dot = document.createElement('i'), name = document.createElement('span'), value = document.createElement('strong');
            dot.style.background = colors[i]; dot.setAttribute('aria-hidden','true'); name.textContent = labels[i]; value.textContent = counts[key];
            if (interactive) {
                const button = document.createElement('button'); button.type = 'button'; button.className = 'db-status-filter';
                button.dataset.status = key; button.setAttribute('aria-pressed', String(status.value === key));
                button.setAttribute('aria-label', `${labels[i]}: ${counts[key]} indicators. Toggle status filter.`);
                button.append(dot,name,value); li.append(button);
            } else li.append(dot,name,value);
            list.append(li);
        });
    }
    find('status-legend').addEventListener('click', event => {
        const button = event.target.closest('[data-status]');
        if (!button) return;
        const key = button.dataset.status;
        filterBy(status, status.value === key ? 'all' : key);
        find('status-legend').querySelector(`[data-status="${key}"]`).focus({preventScroll:true});
    });
    function bars(id, list, value, max, suffix = '') {
        const container = find(id);
        container.replaceChildren();
        list.forEach(row => {
            const wrap = document.createElement('div'); wrap.className = 'db-bar-row domain-' + row.key;
            const label = document.createElement('span'), track = document.createElement('div'), fill = document.createElement('div'), number = document.createElement('strong');
            label.className = 'db-bar-label'; label.append(icon(row.key), document.createTextNode((id === 'domain-bars' ? 'Smart ' : '') + row.name));
            track.className = 'db-bar-track'; fill.className = 'db-bar-fill';
            const n = value(row); fill.style.width = (max ? n/max*100 : 0) + '%'; number.textContent = n+suffix;
            if (id === 'indicator-bars') {
                wrap.style.setProperty('--column-height', (max ? n/max*100 : 0) + '%');
                wrap.style.setProperty('--column-offset', (max ? n/max*180 : 0) + 'px');
                label.textContent = {governance:'GOV',economy:'ECO',living:'LIV',people:'PPL',mobility:'MOB',environment:'ENV',infrastructure:'INF'}[row.key];
                label.title = 'Smart ' + row.name;
                wrap.setAttribute('aria-label', 'Smart ' + row.name + ': ' + n + ' indicators');
            }
            track.setAttribute('aria-hidden','true'); track.append(fill); wrap.append(label,track,number);
            if (id === 'domain-bars') {
                const delta = document.createElement('small'), y = Number(year.value);
                const previous = y === 2022 ? row.rate : snapshot(rows.find(r => r.key === row.key), y-1).rate;
                delta.className = 'db-domain-delta'; delta.textContent = deltaText(row.rate-previous,y,' pp'); wrap.append(delta);
                const badge = document.createElement('span');
                const level = row.rate >= 80 ? 'strong' : row.rate >= 70 ? 'moderate' : 'attention';
                badge.className = 'db-domain-status db-domain-status-' + level;
                badge.textContent = {strong:'Strong',moderate:'Moderate',attention:'Needs Attention'}[level];
                wrap.append(badge);
            }
            container.append(wrap);
        });
    }
    const svgNS = 'http://www.w3.org/2000/svg';
    function svgEl(tag, attrs, text) {
        const el = document.createElementNS(svgNS, tag);
        Object.entries(attrs).forEach(([k,v]) => el.setAttribute(k,v));
        if (text !== undefined) el.textContent = text;
        return el;
    }
    function trend(selected, y) {
        const svg = find('trend'); svg.replaceChildren();
        const values = years.filter(n => n <= y).map(n => weighted(selected.map(r => snapshot(r,n))));
        const defs = svgEl('defs',{}), gradient = svgEl('linearGradient',{id:'db-trend-shade',x1:0,y1:0,x2:0,y2:1});
        gradient.append(svgEl('stop',{offset:'0%','stop-color':'#0baeb4','stop-opacity':'.2'}),svgEl('stop',{offset:'100%','stop-color':'#0baeb4','stop-opacity':'.01'})); defs.append(gradient); svg.append(defs);
        [0,25,50,75,100].forEach(n => {
            const py = 205-n*1.7;
            svg.append(svgEl('line',{x1:55,y1:py,x2:855,y2:py,stroke:'#dceaf3','stroke-dasharray':'3 7'}),svgEl('text',{x:12,y:py+4},n+'%'));
        });
        const points = values.map((value,i) => [55+i*200,205-value*1.7]);
        const path = points.map(([x,py],i) => (i ? 'L' : 'M')+x+' '+py).join(' ');
        if (points.length > 1) svg.append(
            svgEl('path',{d:path+` L${points.at(-1)[0]} 205 L55 205 Z`,fill:'url(#db-trend-shade)',class:'db-trend-area'}),
            svgEl('path',{id:'db-chart-line',d:path,fill:'none',stroke:'#0baeb4','stroke-width':4,class:'db-trend-path',pathLength:1})
        );
        points.forEach(([x,py],i) => {
            const label = `${years[i]}: ${values[i]}% overall progress`;
            const group = svgEl('g',{class:'db-trend-milestone',tabindex:0,role:'img','aria-label':label});
            group.append(svgEl('title',{},label),svgEl('circle',{cx:x,cy:py,r:12,class:'db-milestone-halo'}),svgEl('circle',{cx:x,cy:py,r:5,fill:'white',stroke:'#2472d5','stroke-width':3}),svgEl('text',{x,y:py-20,'text-anchor':'middle',class:'db-point-label'},values[i]+'%'));
            if (i === points.length - 1) {
                group.classList.add('db-milestone-latest');
                const pill = svgEl('rect',{x:x-30,y:py-39,width:60,height:25,rx:12,fill:'#133e72'});
                group.insertBefore(pill,group.lastChild);
                group.lastChild.setAttribute('y',py-22);
            }
            group.addEventListener('mouseenter',() => set('trend-inspect',label)); group.addEventListener('focus',() => set('trend-inspect',label)); svg.append(group);
        });
        years.forEach((n,i) => svg.append(svgEl('text',{x:55+i*200,y:238,'text-anchor':'middle',opacity:n>y?.45:1},n)));
        const desc = values.map((v,i) => years[i]+': '+v+'%').join(', ');
        svg.setAttribute('aria-label','Sample progress. '+desc); set('trend-description',desc);
        set('trend-delta',y === 2022 ? '2022 baseline' : '+'+(values.at(-1)-values[0])+' pp since 2022');
        set('trend-inspect','Hover or focus a milestone to see its value.');
    }

    const positions = [[50,8],[82,24],[87,62],[69,88],[31,88],[13,62],[18,24]];
    rows.forEach((row,i) => {
        const node = document.createElement('button'); node.type = 'button'; node.className = 'db-pulse-node domain-'+row.key; node.dataset.domain = row.key;
        node.style.setProperty('--node-x',positions[i][0]+'%'); node.style.setProperty('--node-y',positions[i][1]+'%');
        const name = document.createElement('span'), rate = document.createElement('strong'); name.textContent = 'Smart ' + row.name; rate.className = 'db-node-rate';
        node.append(icon(row.key),name,rate); node.addEventListener('click',() => filterBy(domain, domain.value === row.key ? 'all' : row.key)); find('pulse-nodes').append(node);
    });
    function pulse(y, overall) {
        find('pulse-nodes').querySelectorAll('button').forEach((node,i) => {
            const row = snapshot(rows[i],y), active = domain.value === row.key;
            node.querySelector('strong').textContent = row.rate+'%'; node.setAttribute('aria-pressed',String(active));
            node.setAttribute('aria-label',`Smart ${row.name}, ${row.rate}% progress in ${y}. ${active ? 'Show all domains' : 'Filter by this domain'}.`);
            node.classList.toggle('db-node-muted',domain.value !== 'all' && !active);
        });
        set('pulse-value',overall+'%'); set('pulse-scope',y+' / '+domain.options[domain.selectedIndex].text);
    }
    function initiativeMix(total, ongoing, completed, planned) {
        const stack = find('project-stack'); stack.replaceChildren();
        [['planned',planned],['ongoing',ongoing],['completed',completed]].forEach(([key,n]) => {
            const share = total ? Math.round(n/total*100) : 0;
            set('initiative-'+key+'-share',share+'% of initiatives');
            const segment = document.createElement('span'); segment.className = 'db-project-'+key; segment.style.width = (total ? n/total*100 : 0)+'%';
            segment.textContent = {planned:'Planned',ongoing:'Ongoing',completed:'Completed'}[key] + ' \u00b7 ' + n;
            stack.append(segment);
        });
        stack.setAttribute('aria-label',`${ongoing} ongoing, ${completed} completed, ${planned} planned initiatives`);
    }
    function render() {
        const y = Number(year.value), selected = rows.filter(r => domain.value === 'all' || domain.value === r.key);
        const list = selected.map(r => snapshot(r,y)), allCounts = totals(list), counts = {...allCounts};
        fields.forEach(key => { if (status.value !== 'all' && status.value !== key) counts[key] = 0; });
        const total = Object.values(counts).reduce((a,b) => a+b,0), overall = weighted(list);
        set('total',total); set('achieved',counts.achieved); set('progress',counts.progress); set('overall',overall+'%'); set('gauge-value',overall+'%'); set('overall-title',overall+'% overall progress'); set('reference-year',y);
        find('gauge').style.setProperty('--progress',overall); find('gauge').setAttribute('aria-label',overall+'% overall progress');
        legend('overall-legend',allCounts); legend('status-legend',counts); set('donut-total',total);
        let sum = 0;
        const stops = fields.map((key,i) => { const start = sum; sum += total ? counts[key]/total*100 : 0; return colors[i]+' '+start+'% '+sum+'%'; });
        find('donut').style.background = total ? 'conic-gradient('+stops.join(',')+')' : '#e5eef5';
        find('donut').setAttribute('aria-label',fields.map((key,i) => labels[i]+': '+counts[key]).join(', '));
        bars('domain-bars',list,r => r.rate,100,'%');
        bars('indicator-bars',list,r => status.value === 'all' ? r.total : r[status.value],Math.max(...list.map(r => r.total)));
        const initiatives = list.reduce((n,r) => n+r.initiatives,0), completed = Math.round(initiatives*.25*factors[years.indexOf(y)]), planned = Math.round(initiatives*(.167+(1-factors[years.indexOf(y)])*.25));
        const ongoing = initiatives-completed-planned;
        set('initiative-total',initiatives); set('initiative-completed',completed); set('initiative-planned',planned); set('initiative-ongoing',ongoing);
        bars('initiative-bars',list,r => r.initiatives,4); initiativeMix(initiatives,ongoing,completed,planned);
        const best = [...list].sort((a,b) => b.rate-a.rate)[0]; set('best','Smart '+best.name);
        const improved = [...selected].sort((a,b) => (snapshot(b,y).rate-snapshot(b,2022).rate)-(snapshot(a,y).rate-snapshot(a,2022).rate))[0];
        set('improved',y === 2022 ? 'Baseline year' : 'Smart '+improved.name); set('domain-count',list.length+' Smart Domain'+(list.length === 1 ? '' : 's'));
        set('filter-summary',`${y}, ${domain.options[domain.selectedIndex].text}, ${status.options[status.selectedIndex].text}: ${total} sample indicators; ${overall}% overall progress.`);
        trend(selected,y);

        // Presentation-only comparisons use the same year/domain snapshots.
        const previous = selected.map(r => snapshot(r,Math.max(2022,y-1))), previousCounts = totals(previous);
        fields.forEach(key => { if (status.value !== 'all' && status.value !== key) previousCounts[key] = 0; });
        set('total-delta',deltaText(total-Object.values(previousCounts).reduce((a,b) => a+b,0),y));
        set('achieved-delta',deltaText(counts.achieved-previousCounts.achieved,y)); set('progress-delta',deltaText(counts.progress-previousCounts.progress,y));
        set('overall-delta',deltaText(overall-weighted(previous),y,' pp'));
        set('best-detail',best.rate+'% progress in '+y);
        set('improved-detail',y === 2022 ? 'Comparison starts from this year' : '+'+(snapshot(improved,y).rate-snapshot(improved,2022).rate)+' percentage points since 2022');
        const attention = [...list].sort((a,b) => a.rate-b.rate)[0], scopeTotal = list.reduce((n,r) => n+r.total,0);
        set('attention','Smart '+attention.name); set('attention-detail',attention.rate+'% - lowest progress in this selection');
        set('coverage',Math.round((scopeTotal-allCounts.pending)/scopeTotal*100)+'%'); set('coverage-detail',(scopeTotal-allCounts.pending)+' of '+scopeTotal+' indicators without Data Pending status');
        pulse(y,overall);
    }
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('db-visible'); observer.unobserve(entry.target);
        }), {threshold:.08});
        root.querySelectorAll('[data-db-reveal]').forEach((el,i) => { el.style.setProperty('--db-delay',el.classList.contains('db-kpi') ? (i%4)*65+'ms' : '0ms'); observer.observe(el); });
        root.classList.add('db-motion');
        const counterObserver = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const state = countStates.get(entry.target);
            if (!state) return;
            state.seen = true; counterObserver.unobserve(entry.target);
            if (!reduced.matches) animateCount(entry.target,state,0);
        }), {threshold:.5});
        root.querySelectorAll('[data-db-count]').forEach(el => counterObserver.observe(el));
    }
    [year,domain,status].forEach(el => el.addEventListener('change',render));
    root.querySelector('.db-filters').addEventListener('submit',event => event.preventDefault());
    root.querySelector('.db-filters').addEventListener('reset',() => setTimeout(render,0));
    reduced.addEventListener('change',() => { cancelAnimationFrame(countFrame); countFrame = 0; render(); });
    render();
})();

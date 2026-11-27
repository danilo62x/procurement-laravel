import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import ApexCharts from 'apexcharts';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (requestsPage(), quoteMapPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);
window.ApexCharts = ApexCharts;

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // o persist do zustand embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state, version = 0) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version }));
  } catch (_) {}
}

const PR = window.PR || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);

// ===========================================================================
// Imagens — porte de procurement/react src/data/mock.ts
// Nunca use picsum.photos: a URL é determinística por semente, então o mesmo
// fornecedor mostra sempre a mesma foto.
// ===========================================================================
const IMG = {
  work: [
    '1497366216548-37526070297c',
    '1497366811353-6870744d04b2',
    '1542744173-8e7e53415bb0',
    '1568992687947-868a62a9f521',
    '1521737711867-e3b97375f902',
    '1504384308090-c894fdcc538d',
    '1560264280-88b68371db39',
    '1486312338219-ce68d2c6f44d',
    '1521791136064-7986c2920216',
    '1560472354-b33ff0c44a43',
    '1516321318423-f06f85e504b3',
    '1600880292203-757bb62b4baf',
  ],
  city: ['1477959858617-67f85cf4f1df', '1496568816309-51d7c20e3b21', '1480714378408-67cf0d13bc1b'],
  people: [
    '1500648767791-00dcc994a43e',
    '1494790108377-be9c29b29330',
    '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80',
    '1633332755192-727a05c4013d',
    '1573496359142-b8d87734a5a2',
  ],
};

function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

function imgCategory(seed) {
  const s = String(seed).toLowerCase();
  if (/avatar|people|person|profile|staff|team|membro|equipe|depoimento|contato/.test(s)) return 'people';
  if (/city|cidade|hero|galpao|patio|fachada|sede/.test(s)) return 'city';
  return 'work';
}

function unsplash(id, w, h) {
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

/** URL determinística por semente — capas de fornecedor e avatares da equipe. */
export function prImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  return unsplash(ids[imgHash('pr-' + String(seed)) % ids.length], w, h);
}
window.prImage = prImage;

// ===========================================================================
// Consultas derivadas — porte 1:1 de procurement/react src/data/query.ts
//
// Nada aqui guarda número derivado: valor da requisição, total do mapa
// comparativo, saldo a receber de um pedido, nota do fornecedor e
// comprometido do centro de custo são sempre calculados a partir dos
// registros — lançar um recebimento ou escolher um vencedor muda os números
// na mesma hora, sem recarregar a página.
// ===========================================================================
const MS_DAY = 86400000;

/** Quem assina, do menor para o maior. `solicitante` nunca aprova. */
const APPROVAL_LADDER = ['comprador', 'gerente', 'diretor'];

const PRQ = {
  APPROVAL_LADDER,
  TERMS: PR.terms || [],

  // ---- Lookups ----
  itemById(list, id) {
    return list.find((i) => i.id === id);
  },
  memberById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((m) => m.id === id);
  },
  supplierById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((s) => s.id === id);
  },
  supplierBySlug(list, slug) {
    return list.find((s) => s.slug === slug || String(s.id) === String(slug));
  },
  costCenterById(list, id) {
    return list.find((c) => c.id === id);
  },
  categoryById(list, id) {
    return list.find((c) => c.id === id);
  },
  requestById(list, id) {
    return list.find((r) => r.id === id);
  },
  quoteById(list, id) {
    return list.find((q) => q.id === id);
  },
  quoteBySlug(list, slug) {
    return list.find((q) => q.slug === slug || String(q.id) === String(slug));
  },
  orderById(list, id) {
    return list.find((o) => o.id === id);
  },

  slugify(text) {
    return String(text)
      .toLowerCase()
      .normalize('NFD')
      .replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
      .slice(0, 60);
  },

  // ---- Datas ----
  /** Dias inteiros entre hoje e a data dada — negativo quando já passou. */
  daysUntil(iso, now = new Date()) {
    const target = new Date(iso);
    target.setHours(0, 0, 0, 0);
    const today = new Date(now);
    today.setHours(0, 0, 0, 0);
    return Math.round((target.getTime() - today.getTime()) / MS_DAY);
  },
  daysSince(iso, now = new Date()) {
    return -PRQ.daysUntil(iso, now);
  },

  // ---- Alçada de aprovação ----
  /** Níveis que precisam assinar uma requisição deste valor. */
  requiredRoles(value, members) {
    const out = [];
    for (const role of APPROVAL_LADDER) {
      out.push(role);
      const cap = Math.max(0, ...members.filter((m) => m.role === role).map((m) => m.limit));
      if (cap >= value) break;
    }
    return out;
  },
  /** Valor estimado da requisição pelo preço de referência dos itens. */
  requestValue(req, items) {
    return req.lines.reduce((sum, l) => sum + (PRQ.itemById(items, l.itemId)?.refPrice ?? 0) * l.qty, 0);
  },
  /** Situação completa da alçada — quem assinou, quem falta e por quê. */
  approvalState(req, members, items) {
    const value = PRQ.requestValue(req, items);
    const roles = PRQ.requiredRoles(value, members);

    const rejection = req.approvals.find((a) => !a.ok);
    const approvedRoles = [];
    for (const a of req.approvals) {
      if (!a.ok) continue;
      const role = PRQ.memberById(members, a.memberId)?.role;
      if (role && roles.includes(role) && !approvedRoles.includes(role)) approvedRoles.push(role);
    }

    const nextRole = roles.find((r) => !approvedRoles.includes(r)) ?? null;
    const nextApprovers = nextRole ? members.filter((m) => m.role === nextRole) : [];

    return {
      value,
      requiredRoles: roles,
      approvedRoles,
      nextRole,
      nextApprovers,
      done: nextRole === null && !rejection,
      rejected: Boolean(rejection),
      rejectedBy: rejection ? (PRQ.memberById(members, rejection.memberId) ?? null) : null,
    };
  },
  /** O membro pode assinar agora? Só o nível da vez assina. */
  canApprove(member, state) {
    return !state.rejected && state.nextRole === member.role;
  },

  // ---- Mapa comparativo ----
  bidOf(bids, supplierId, itemId) {
    return bids.find((b) => b.supplierId === supplierId && b.itemId === itemId);
  },
  /**
   * A matriz item x fornecedor da cotação. Junta os convidados com quem
   * mandou proposta pelo portal público, marca o menor preço de cada linha e
   * só compara totais entre propostas que cobriram todas as linhas.
   */
  comparisonMap(quote) {
    const supplierIds = [...new Set([...quote.supplierIds, ...quote.bids.map((b) => b.supplierId)])];

    const rows = quote.lines.map((line) => {
      const cells = {};
      let bestSupplierId = null;
      let bestUnitPrice = null;

      supplierIds.forEach((sid) => {
        const bid = PRQ.bidOf(quote.bids, sid, line.itemId);
        cells[sid] = bid;
        if (bid && (bestUnitPrice === null || bid.unitPrice < bestUnitPrice)) {
          bestUnitPrice = bid.unitPrice;
          bestSupplierId = sid;
        }
      });

      return { itemId: line.itemId, qty: line.qty, cells, bestSupplierId, bestUnitPrice };
    });

    const columns = supplierIds.map((sid) => {
      const mine = quote.bids.filter((b) => b.supplierId === sid);
      const covered = quote.lines.filter((l) => mine.some((b) => b.itemId === l.itemId)).length;
      const total = quote.lines.reduce((sum, l) => {
        const bid = PRQ.bidOf(mine, sid, l.itemId);
        return bid ? sum + bid.unitPrice * l.qty : sum;
      }, 0);
      const leadDays = mine.length ? Math.max(...mine.map((b) => b.leadDays)) : 0;
      return {
        supplierId: sid,
        covered,
        total: Math.round(total * 100) / 100,
        complete: covered === quote.lines.length && quote.lines.length > 0,
        leadDays,
        terms: mine[0]?.terms ?? '',
        cheapest: false,
      };
    });

    const completes = columns.filter((c) => c.complete);
    const cheapestTotal = completes.length ? Math.min(...completes.map((c) => c.total)) : null;
    const highestTotal = completes.length ? Math.max(...completes.map((c) => c.total)) : null;
    const cheapestSupplierId = completes.find((c) => c.total === cheapestTotal)?.supplierId ?? null;
    columns.forEach((c) => {
      c.cheapest = c.complete && c.supplierId === cheapestSupplierId;
    });

    const chosen = quote.winnerId !== null ? columns.find((c) => c.supplierId === quote.winnerId) : undefined;
    const chosenTotal = chosen ? chosen.total : null;
    const baseline = chosenTotal ?? cheapestTotal;
    const savings = highestTotal !== null && baseline !== null ? Math.max(0, highestTotal - baseline) : 0;

    return { rows, columns, cheapestTotal, highestTotal, cheapestSupplierId, chosenTotal, savings };
  },
  /** Quantos fornecedores já responderam a cotação. */
  respondedCount(quote) {
    return new Set(quote.bids.map((b) => b.supplierId)).size;
  },
  /** Um fornecedor suspenso não entra em cotação nova. */
  inviteBlock(supplier, quote) {
    if (supplier.status === 'suspenso') return 'suspenso';
    if (quote.supplierIds.includes(supplier.id)) return 'ja-convidado';
    if (!supplier.categories.includes(quote.categoryId)) return 'categoria';
    return null;
  },

  // ---- Pedidos e recebimento ----
  orderTotal(order) {
    return order.lines.reduce((sum, l) => sum + l.qty * l.unitPrice, 0);
  },
  /** Soma os recebimentos por item e devolve o saldo em aberto de cada linha. */
  orderProgress(order, now = new Date()) {
    const rows = order.lines.map((l) => {
      const received = order.receipts.filter((r) => r.itemId === l.itemId).reduce((s, r) => s + r.qty, 0);
      return {
        itemId: l.itemId,
        ordered: l.qty,
        received: Math.min(received, l.qty),
        pending: Math.max(0, l.qty - received),
        unitPrice: l.unitPrice,
      };
    });

    const ordered = rows.reduce((s, r) => s + r.ordered, 0);
    const received = rows.reduce((s, r) => s + r.received, 0);
    const complete = rows.length > 0 && rows.every((r) => r.pending === 0);
    const daysLeft = PRQ.daysUntil(order.dueAt, now);

    return {
      rows,
      ordered,
      received,
      ratio: ordered > 0 ? received / ordered : 0,
      complete,
      daysLeft,
      late: !complete && daysLeft < 0 && order.status !== 'cancelado',
      total: PRQ.orderTotal(order),
    };
  },
  /** A situação real do pedido — `parcial`/`recebido`/`atrasado` nunca são gravados. */
  effectiveOrderStatus(order, now = new Date()) {
    if (order.status === 'cancelado') return 'cancelado';
    const p = PRQ.orderProgress(order, now);
    if (p.complete) return 'recebido';
    if (p.daysLeft < 0) return 'atrasado';
    return p.received > 0 ? 'parcial' : 'emitido';
  },
  lateOrders(orders, now = new Date()) {
    return orders
      .filter((o) => PRQ.effectiveOrderStatus(o, now) === 'atrasado')
      .sort((a, b) => PRQ.daysUntil(a.dueAt, now) - PRQ.daysUntil(b.dueAt, now));
  },

  // ---- Fornecedor ----
  /** Nota do fornecedor: média das avaliações dos pedidos recebidos. */
  supplierRating(supplierId, orders, now = new Date()) {
    const rated = orders.filter(
      (o) => o.supplierId === supplierId && o.rating !== null && PRQ.effectiveOrderStatus(o, now) === 'recebido'
    );
    if (!rated.length) return null;
    const sum = rated.reduce((s, o) => s + (o.rating ?? 0), 0);
    return Math.round((sum / rated.length) * 10) / 10;
  },
  supplierRatedCount(supplierId, orders, now = new Date()) {
    return orders.filter(
      (o) => o.supplierId === supplierId && o.rating !== null && PRQ.effectiveOrderStatus(o, now) === 'recebido'
    ).length;
  },
  /** Quanto já foi comprado deste fornecedor (pedidos não cancelados). */
  supplierVolume(supplierId, orders) {
    return orders
      .filter((o) => o.supplierId === supplierId && o.status !== 'cancelado')
      .reduce((s, o) => s + PRQ.orderTotal(o), 0);
  },
  /** Documentos vencidos do cadastro. */
  expiredDocs(supplier, now = new Date()) {
    return supplier.docs.filter((d) => PRQ.daysUntil(d.until, now) < 0).map((d) => d.key);
  },

  // ---- Orçamento do centro de custo ----
  orderCostCenter(order, quotes, requests) {
    const quote = PRQ.quoteById(quotes, order.quoteId);
    if (!quote) return null;
    const req = quote.requestIds.map((id) => PRQ.requestById(requests, id)).find(Boolean);
    return req ? req.costCenterId : null;
  },
  /**
   * Comprometido do centro de custo: requisições aprovadas ou em cotação (que
   * ainda não viraram pedido) mais os pedidos emitidos.
   */
  budgetState(costCenter, requests, orders, quotes, items) {
    const requested = requests
      .filter((r) => r.costCenterId === costCenter.id && (r.status === 'aprovada' || r.status === 'em-cotacao'))
      .reduce((s, r) => s + PRQ.requestValue(r, items), 0);

    const ordered = orders
      .filter((o) => o.status !== 'cancelado' && PRQ.orderCostCenter(o, quotes, requests) === costCenter.id)
      .reduce((s, o) => s + PRQ.orderTotal(o), 0);

    const committed = requested + ordered;
    const ratio = costCenter.budget > 0 ? committed / costCenter.budget : 0;

    return {
      costCenterId: costCenter.id,
      budget: costCenter.budget,
      requested,
      ordered,
      committed,
      available: costCenter.budget - committed,
      ratio,
      over: committed > costCenter.budget,
    };
  },
  budgetStates(costCenters, requests, orders, quotes, items) {
    return costCenters.map((c) => PRQ.budgetState(c, requests, orders, quotes, items));
  },

  // ---- Indicadores ----
  openRequests(requests) {
    return requests.filter((r) => r.status === 'aguardando-aprovacao' || r.status === 'aprovada');
  },
  awaitingApproval(requests) {
    return requests.filter((r) => r.status === 'aguardando-aprovacao');
  },
  openQuotes(quotes) {
    return quotes.filter((q) => q.status === 'aberta');
  },
  /** Cotações abertas ao mercado e ainda dentro do prazo — o portal público. */
  publicOpportunities(quotes, now = new Date()) {
    return quotes
      .filter((q) => q.publicCall && q.status === 'aberta' && PRQ.daysUntil(q.closesAt, now) >= 0)
      .sort((a, b) => PRQ.daysUntil(a.closesAt, now) - PRQ.daysUntil(b.closesAt, now));
  },
  /** Economia das cotações encerradas dentro da janela (em dias). */
  savingsInWindow(quotes, days, now = new Date()) {
    const from = new Date(now);
    from.setDate(from.getDate() - days);
    const fromMs = from.getTime();
    return quotes
      .filter((q) => q.status === 'encerrada' && new Date(q.closesAt).getTime() >= fromMs)
      .reduce((s, q) => s + PRQ.comparisonMap(q).savings, 0);
  },
  /** Prazo médio de compra: da abertura da requisição à emissão do pedido. */
  avgPurchaseDays(orders, quotes, requests) {
    const first = new Map();
    orders.forEach((o) => {
      if (o.status === 'cancelado') return;
      const current = first.get(o.quoteId);
      if (!current || new Date(o.issuedAt) < new Date(current)) first.set(o.quoteId, o.issuedAt);
    });

    const spans = [];
    first.forEach((issuedAt, quoteId) => {
      const quote = PRQ.quoteById(quotes, quoteId);
      if (!quote) return;
      const req = quote.requestIds.map((id) => PRQ.requestById(requests, id)).find(Boolean);
      if (!req) return;
      const span = PRQ.daysUntil(issuedAt, new Date(req.createdAt));
      if (span >= 0) spans.push(span);
    });
    if (!spans.length) return 0;
    return Math.round(spans.reduce((a, b) => a + b, 0) / spans.length);
  },
  /** Gasto por categoria dos pedidos emitidos (não cancelados). */
  spendByCategory(orders, items, categories) {
    const totals = new Map();
    orders.forEach((o) => {
      if (o.status === 'cancelado') return;
      o.lines.forEach((l) => {
        const cat = PRQ.itemById(items, l.itemId)?.categoryId;
        if (!cat) return;
        totals.set(cat, (totals.get(cat) ?? 0) + l.qty * l.unitPrice);
      });
    });
    return categories
      .map((c) => ({
        categoryId: c.id,
        label: c.name,
        color: c.color,
        value: Math.round((totals.get(c.id) ?? 0) * 100) / 100,
      }))
      .filter((c) => c.value > 0)
      .sort((a, b) => b.value - a.value);
  },
  /** Itens de uma requisição com nome, unidade e valor de referência resolvidos. */
  resolveLines(lines, items) {
    return lines.map((l) => {
      const item = PRQ.itemById(items, l.itemId);
      const refPrice = item?.refPrice ?? 0;
      return { itemId: l.itemId, item, qty: l.qty, note: l.note ?? '', refPrice, total: refPrice * l.qty };
    });
  },
};
window.PRQ = PRQ;

/** Formatadores expostos para as fábricas de página (fora do escopo do Alpine). */
window.prFormat = {
  currency: (v) => formatCurrency(v ?? 0, i18n.lang),
  number: (v) => formatNumber(v ?? 0, i18n.lang),
  compact: (v) => formatCompact(v ?? 0, i18n.lang),
  date: (iso) => (iso ? formatDate(iso, i18n.lang) : '—'),
  datetime: (iso) => (iso ? formatDateTime(iso, i18n.lang) : '—'),
  time: (iso) => (iso ? formatTime(iso, i18n.lang) : '—'),
};

// ─── Magics de i18n e formatação ────────────────────────────────────────────
// Cada magic toca o `ui.lang` reativo para que x-text/x-bind rodem de novo
// quando o idioma muda (deixa a interface inteira reativa à troca de idioma).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};

Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value ?? 0, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value ?? 0, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value ?? 0, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return iso ? formatDate(iso, i18n.lang) : '—';
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return iso ? formatDateTime(iso, i18n.lang) : '—';
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return iso ? formatTime(iso, i18n.lang) : '—';
});
/** Consultas derivadas de forma reativa ao idioma (rótulos traduzidos). */
Alpine.magic('q', () => PRQ);

// ─── UI store — chave: pr-ui ────────────────────────────────────────────────
let toastId = 0;
const savedUi = load('pr-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.applyTheme();
      save('pr-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — chave: pr-auth (demo compras@suprir.com / demo123) ───────
Alpine.store('auth', {
  user: load('pr-auth', { user: null }).user ?? null,

  init() {
    // A sessão do Laravel é a fonte da verdade: entrou pelo /login, o store
    // acompanha; saiu, o store esvazia.
    this.user = PR.user ?? null;
    Alpine.effect(() => {
      this.user;
      save('pr-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
  get initials() {
    if (!this.user) return '?';
    return this.user.name
      .split(' ')
      .slice(0, 2)
      .map((w) => (w[0] || '').toUpperCase())
      .join('');
  },
});

// ─── Cart store — chave: pr-cart (requisição em digitação) ─────────────────
function defaultNeededBy() {
  const d = new Date();
  d.setHours(9, 0, 0, 0);
  d.setDate(d.getDate() + 21);
  return d.toISOString().slice(0, 10);
}

const savedCart = load('pr-cart', null);
Alpine.store('cart', {
  lines: savedCart?.lines ? clone(savedCart.lines) : [],
  costCenterId: savedCart?.costCenterId ?? 1,
  neededBy: savedCart?.neededBy ?? defaultNeededBy(),
  justification: savedCart?.justification ?? '',

  init() {
    Alpine.effect(() => {
      this.lines.length;
      JSON.stringify(this.lines);
      this.costCenterId;
      this.neededBy;
      this.justification;
      save('pr-cart', {
        lines: this.lines,
        costCenterId: this.costCenterId,
        neededBy: this.neededBy,
        justification: this.justification,
      });
    });
  },
  add(itemId, qty = 1) {
    const found = this.lines.find((l) => l.itemId === itemId);
    if (found) {
      this.lines = this.lines.map((l) => (l.itemId === itemId ? { ...l, qty: l.qty + qty } : l));
      return;
    }
    this.lines = [...this.lines, { itemId, qty, note: '' }];
  },
  setQty(itemId, qty) {
    if (qty <= 0) {
      this.remove(itemId);
      return;
    }
    this.lines = this.lines.map((l) => (l.itemId === itemId ? { ...l, qty } : l));
  },
  setNote(itemId, note) {
    this.lines = this.lines.map((l) => (l.itemId === itemId ? { ...l, note } : l));
  },
  remove(itemId) {
    this.lines = this.lines.filter((l) => l.itemId !== itemId);
  },
  clear() {
    this.lines = [];
    this.justification = '';
    this.neededBy = defaultNeededBy();
  },
  setCostCenter(id) {
    this.costCenterId = id;
  },
  setNeededBy(iso) {
    this.neededBy = iso;
  },
  setJustification(text) {
    this.justification = text;
  },
  qtyOf(itemId) {
    return this.lines.find((l) => l.itemId === itemId)?.qty ?? 0;
  },
});

// ─── Procure store — chave: pr-data ─────────────────────────────────────────
// Espelha procurement/react src/stores/procure.ts: requisições, cotações,
// propostas, pedidos e fornecedores, com as mesmas ações e as mesmas recusas
// (alçada insuficiente, fornecedor suspenso, vencedor sem justificativa).
function seedProcure() {
  return {
    requests: clone(PR.requests || []),
    quotes: clone(PR.quotes || []),
    orders: clone(PR.orders || []),
    suppliers: clone(PR.suppliers || []),
    members: clone(PR.members || []),
    items: clone(PR.items || []),
    costCenters: clone(PR.costCenters || []),
    categories: clone(PR.categories || []),
    company: clone(PR.company || {}),
    actingMemberId: PR.currentMemberId ?? 1,
  };
}

const savedProcure = load('pr-data', null);

Alpine.store('pr', {
  ...(savedProcure && savedProcure.requests ? savedProcure : seedProcure()),

  init() {
    Alpine.effect(() => {
      this.requests.length;
      this.quotes.length;
      this.orders.length;
      this.suppliers.length;
      this.members.length;
      JSON.stringify(this.company);
      this.actingMemberId;
      save(
        'pr-data',
        {
          requests: this.requests,
          quotes: this.quotes,
          orders: this.orders,
          suppliers: this.suppliers,
          members: this.members,
          items: this.items,
          costCenters: this.costCenters,
          categories: this.categories,
          company: this.company,
          actingMemberId: this.actingMemberId,
        },
        1
      );
    });
  },

  // ---- Requisições ----
  addRequest(data) {
    const id = nextId(this.requests);
    const req = {
      id,
      code: `RC-2026-${String(id).padStart(4, '0')}`,
      requesterId: data.requesterId,
      costCenterId: data.costCenterId,
      createdAt: new Date().toISOString(),
      neededBy: data.neededBy,
      justification: data.justification,
      lines: data.lines.map((l) => ({ ...l })),
      status: data.submit ? 'aguardando-aprovacao' : 'rascunho',
      approvals: [],
    };
    this.requests = [req, ...this.requests];
    return req;
  },
  updateRequest(id, patch) {
    this.requests = this.requests.map((r) => (r.id === id ? { ...r, ...patch } : r));
  },
  removeRequest(id) {
    this.requests = this.requests.filter((r) => r.id !== id);
  },
  submitRequest(id) {
    const req = PRQ.requestById(this.requests, id);
    if (!req) return { ok: false, reason: 'notFound' };
    if (req.status !== 'rascunho') return { ok: false, reason: 'estado' };
    if (!req.lines.length) return { ok: false, reason: 'vazio' };
    this.updateRequest(id, { status: 'aguardando-aprovacao' });
    return { ok: true, id };
  },
  /**
   * Assina em nome de um membro. Só o nível da vez assina; se o teto dele não
   * cobre o valor, a requisição sobe para o próximo nível em vez de aprovar.
   */
  approveRequest(id, memberId, note) {
    const req = PRQ.requestById(this.requests, id);
    if (!req) return { ok: false, reason: 'notFound' };
    if (req.status !== 'aguardando-aprovacao') return { ok: false, reason: 'estado' };

    const member = this.members.find((m) => m.id === memberId);
    if (!member) return { ok: false, reason: 'notFound' };

    const before = PRQ.approvalState(req, this.members, this.items);
    if (before.nextRole !== member.role) {
      return { ok: false, reason: 'alcada', role: before.nextRole };
    }

    const approvals = [...req.approvals, { memberId, at: new Date().toISOString(), ok: true, note }];
    const after = PRQ.approvalState({ ...req, approvals }, this.members, this.items);
    const status = after.done ? 'aprovada' : 'aguardando-aprovacao';
    this.requests = this.requests.map((r) => (r.id === id ? { ...r, approvals, status } : r));
    return { ok: true, id };
  },
  rejectRequest(id, memberId, note) {
    const req = PRQ.requestById(this.requests, id);
    if (!req) return { ok: false, reason: 'notFound' };
    if (req.status !== 'aguardando-aprovacao') return { ok: false, reason: 'estado' };

    const member = this.members.find((m) => m.id === memberId);
    if (!member) return { ok: false, reason: 'notFound' };

    const before = PRQ.approvalState(req, this.members, this.items);
    if (before.nextRole !== member.role) {
      return { ok: false, reason: 'alcada', role: before.nextRole };
    }

    const approvals = [...req.approvals, { memberId, at: new Date().toISOString(), ok: false, note }];
    this.requests = this.requests.map((r) => (r.id === id ? { ...r, approvals, status: 'recusada' } : r));
    return { ok: true, id };
  },

  // ---- Cotações ----
  openQuote(data) {
    if (!data.requestIds.length) return { ok: false, reason: 'vazio' };

    const requests = data.requestIds.map((id) => PRQ.requestById(this.requests, id)).filter(Boolean);
    if (!requests.length) return { ok: false, reason: 'notFound' };
    if (requests.some((r) => r.status !== 'aprovada')) return { ok: false, reason: 'estado' };

    const suspended = data.supplierIds.map((id) => PRQ.supplierById(this.suppliers, id)).find((s) => s?.status === 'suspenso');
    if (suspended) return { ok: false, reason: 'suspenso', supplier: suspended.name };

    const id = nextId(this.quotes);
    const now = new Date();
    const closes = new Date(now);
    closes.setDate(closes.getDate() + Math.max(1, data.days));

    const merged = new Map();
    requests.forEach((r) => r.lines.forEach((l) => merged.set(l.itemId, (merged.get(l.itemId) ?? 0) + l.qty)));

    const quote = {
      id,
      code: `CT-2026-${String(id).padStart(4, '0')}`,
      slug: `${PRQ.slugify(data.title) || 'cotacao'}-${id}`,
      title: data.title,
      categoryId: data.categoryId,
      requestIds: [...data.requestIds],
      lines: [...merged.entries()].map(([itemId, qty]) => ({ itemId, qty })),
      supplierIds: [...data.supplierIds],
      bids: [],
      openedAt: now.toISOString(),
      closesAt: closes.toISOString(),
      status: 'aberta',
      winnerId: null,
      winnerNote: '',
      publicCall: true,
    };

    this.quotes = [quote, ...this.quotes];
    this.requests = this.requests.map((r) => (data.requestIds.includes(r.id) ? { ...r, status: 'em-cotacao' } : r));
    return { ok: true, id, slug: quote.slug };
  },
  inviteSupplier(quoteId, supplierId) {
    const quote = PRQ.quoteById(this.quotes, quoteId);
    const supplier = PRQ.supplierById(this.suppliers, supplierId);
    if (!quote || !supplier) return { ok: false, reason: 'notFound' };
    if (quote.status !== 'aberta') return { ok: false, reason: 'estado' };

    const block = PRQ.inviteBlock(supplier, quote);
    if (block) return { ok: false, reason: block, supplier: supplier.name };

    this.quotes = this.quotes.map((q) => (q.id === quoteId ? { ...q, supplierIds: [...q.supplierIds, supplierId] } : q));
    return { ok: true, id: quoteId };
  },
  uninviteSupplier(quoteId, supplierId) {
    this.quotes = this.quotes.map((q) =>
      q.id === quoteId
        ? {
            ...q,
            supplierIds: q.supplierIds.filter((id) => id !== supplierId),
            bids: q.bids.filter((b) => b.supplierId !== supplierId),
          }
        : q
    );
  },
  /** Proposta pelo portal do fornecedor — entra na cotação e no mapa. */
  submitBid(quoteId, data) {
    const quote = PRQ.quoteById(this.quotes, quoteId);
    const supplier = PRQ.supplierById(this.suppliers, data.supplierId);
    if (!quote || !supplier) return { ok: false, reason: 'notFound' };
    if (quote.status !== 'aberta') return { ok: false, reason: 'estado' };
    if (supplier.status === 'suspenso') return { ok: false, reason: 'suspenso', supplier: supplier.name };

    const priced = data.prices.filter((p) => p.unitPrice > 0);
    if (!priced.length) return { ok: false, reason: 'vazio' };

    const at = new Date().toISOString();
    const fresh = priced.map((p) => ({
      supplierId: data.supplierId,
      itemId: p.itemId,
      unitPrice: Math.round(p.unitPrice * 100) / 100,
      leadDays: data.leadDays,
      terms: data.terms,
      at,
    }));

    this.quotes = this.quotes.map((q) =>
      q.id === quoteId
        ? {
            ...q,
            bids: [...q.bids.filter((b) => b.supplierId !== data.supplierId), ...fresh],
            supplierIds: q.supplierIds.includes(data.supplierId) ? q.supplierIds : [...q.supplierIds, data.supplierId],
          }
        : q
    );
    return { ok: true, id: quoteId };
  },
  /**
   * Escolher o vencedor. A justificativa só é cobrada quando o escolhido não
   * é o de menor total entre as propostas completas.
   */
  chooseWinner(quoteId, supplierId, note) {
    const quote = PRQ.quoteById(this.quotes, quoteId);
    if (!quote) return { ok: false, reason: 'notFound' };
    if (quote.status === 'cancelada') return { ok: false, reason: 'estado' };

    const map = PRQ.comparisonMap(quote);
    const column = map.columns.find((c) => c.supplierId === supplierId);
    if (!column || column.covered === 0) return { ok: false, reason: 'semProposta' };

    const cheapest = map.cheapestSupplierId;
    const isCheapest = cheapest !== null && cheapest === supplierId;
    if (!isCheapest && !note.trim()) {
      return { ok: false, reason: 'justificativa', cheapestId: cheapest };
    }

    this.quotes = this.quotes.map((q) =>
      q.id === quoteId ? { ...q, winnerId: supplierId, winnerNote: note.trim(), status: 'encerrada' } : q
    );
    return { ok: true, id: quoteId };
  },
  cancelQuote(quoteId) {
    const quote = PRQ.quoteById(this.quotes, quoteId);
    if (!quote) return { ok: false, reason: 'notFound' };
    this.quotes = this.quotes.map((q) => (q.id === quoteId ? { ...q, status: 'cancelada' } : q));
    this.requests = this.requests.map((r) =>
      quote.requestIds.includes(r.id) && r.status === 'em-cotacao' ? { ...r, status: 'aprovada' } : r
    );
    return { ok: true, id: quoteId };
  },

  // ---- Pedidos ----
  issueOrder(quoteId) {
    const quote = PRQ.quoteById(this.quotes, quoteId);
    if (!quote) return { ok: false, reason: 'notFound' };
    if (quote.winnerId === null) return { ok: false, reason: 'semProposta' };

    const winner = quote.winnerId;
    const lines = quote.lines
      .map((l) => {
        const bid = quote.bids.find((b) => b.supplierId === winner && b.itemId === l.itemId);
        return bid ? { itemId: l.itemId, qty: l.qty, unitPrice: bid.unitPrice } : null;
      })
      .filter((l) => l !== null);
    if (!lines.length) return { ok: false, reason: 'semProposta' };

    const lead = Math.max(...quote.bids.filter((b) => b.supplierId === winner).map((b) => b.leadDays));
    const id = nextId(this.orders);
    const issuedAt = new Date();
    const dueAt = new Date(issuedAt);
    dueAt.setDate(dueAt.getDate() + lead);

    const order = {
      id,
      code: `PC-2026-${String(id).padStart(4, '0')}`,
      quoteId,
      supplierId: winner,
      lines,
      issuedAt: issuedAt.toISOString(),
      dueAt: dueAt.toISOString(),
      status: 'emitido',
      receipts: [],
      rating: null,
    };

    this.orders = [order, ...this.orders];
    this.requests = this.requests.map((r) => (quote.requestIds.includes(r.id) ? { ...r, status: 'atendida' } : r));
    return { ok: true, id };
  },
  /** Recebimento parcial: soma nos `receipts` e recusa acima do saldo. */
  receiveOrder(orderId, entries) {
    const order = this.orders.find((o) => o.id === orderId);
    if (!order) return { ok: false, reason: 'notFound' };
    if (order.status === 'cancelado') return { ok: false, reason: 'estado' };

    const wanted = entries.filter((e) => e.qty > 0);
    if (!wanted.length) return { ok: false, reason: 'vazio' };

    const progress = PRQ.orderProgress(order);
    for (const e of wanted) {
      const row = progress.rows.find((r) => r.itemId === e.itemId);
      if (!row) return { ok: false, reason: 'notFound' };
      if (e.qty > row.pending) {
        return { ok: false, reason: 'quantidade', itemId: e.itemId, pending: row.pending, given: e.qty };
      }
    }

    const at = new Date().toISOString();
    const receipts = [...order.receipts, ...wanted.map((e) => ({ itemId: e.itemId, qty: e.qty, at }))];
    this.orders = this.orders.map((o) => (o.id === orderId ? { ...o, receipts } : o));
    return { ok: true, id: orderId };
  },
  rateOrder(orderId, rating) {
    const order = this.orders.find((o) => o.id === orderId);
    if (!order) return { ok: false, reason: 'notFound' };
    if (!PRQ.orderProgress(order).complete) return { ok: false, reason: 'estado' };
    const value = Math.min(5, Math.max(1, Math.round(rating)));
    this.orders = this.orders.map((o) => (o.id === orderId ? { ...o, rating: value } : o));
    return { ok: true, id: orderId };
  },
  cancelOrder(orderId) {
    this.orders = this.orders.map((o) => (o.id === orderId ? { ...o, status: 'cancelado' } : o));
  },

  // ---- Fornecedores ----
  addSupplier(data) {
    const id = nextId(this.suppliers);
    const slug = `${PRQ.slugify(data.name) || 'fornecedor'}-${id}`;
    const supplier = {
      id,
      slug,
      name: data.name,
      cnpj: data.cnpj,
      categories: [...data.categories],
      status: 'pendente',
      since: new Date().toISOString(),
      rating: null,
      contact: {
        name: data.contactName,
        email: data.email,
        phone: data.phone,
        city: data.city,
        state: data.state,
      },
      docs: [],
      seeds: [`${slug}-1`, `${slug}-2`, `${slug}-3`],
    };
    this.suppliers = [supplier, ...this.suppliers];
    return supplier;
  },
  updateSupplier(id, patch) {
    this.suppliers = this.suppliers.map((s) => (s.id === id ? { ...s, ...patch } : s));
  },
  setSupplierStatus(id, status) {
    this.suppliers = this.suppliers.map((s) => (s.id === id ? { ...s, status } : s));
  },

  // ---- Configuração ----
  updateCompany(patch) {
    this.company = { ...this.company, ...patch };
  },
  updateCostCenter(id, patch) {
    this.costCenters = this.costCenters.map((c) => (c.id === id ? { ...c, ...patch } : c));
  },
  setMemberLimit(id, limit) {
    this.members = this.members.map((m) => (m.id === id ? { ...m, limit: Math.max(0, limit) } : m));
  },
  setActingMember(id) {
    this.actingMemberId = id;
  },
  reset() {
    Object.assign(this, seedProcure());
  },

  // ---- Atalhos derivados usados pelas telas ----
  get data() {
    return {
      requests: this.requests,
      quotes: this.quotes,
      orders: this.orders,
      suppliers: this.suppliers,
      members: this.members,
      items: this.items,
      costCenters: this.costCenters,
      categories: this.categories,
    };
  },
  get lateOrders() {
    return PRQ.lateOrders(this.orders);
  },
  get awaitingApproval() {
    return PRQ.awaitingApproval(this.requests);
  },
  get openQuotes() {
    return PRQ.openQuotes(this.quotes);
  },
});

Alpine.start();

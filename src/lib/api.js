// CMS frontend <-> PHP + MySQL backend (backend-php/).
// VITE_API_URL ka dhig "/api" (Vite proxy -> php -S 127.0.0.1:8000). Haddii aan la dejin, app-ku wuxuu galaa demo mode.

const apiUrl = import.meta.env.VITE_API_URL?.trim().replace(/\/+$/, '');
export const LIVE = Boolean(apiUrl);

const TOKEN_KEY = 'cms_auth_token';
const USER_KEY = 'cms_auth_user';
const listeners = new Set();

function readSession() {
  const token = localStorage.getItem(TOKEN_KEY);
  if (!token) return null;
  try { return { access_token: token, user: JSON.parse(localStorage.getItem(USER_KEY) || 'null') }; }
  catch { return { access_token: token, user: null }; }
}

function setSession(token, user) {
  if (token) {
    localStorage.setItem(TOKEN_KEY, token);
    localStorage.setItem(USER_KEY, JSON.stringify(user || null));
  } else {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
  }
  const session = readSession();
  listeners.forEach(fn => fn(token ? 'SIGNED_IN' : 'SIGNED_OUT', session));
}

async function request(path, { method = 'GET', body = null, companyId = null } = {}) {
  const headers = { Accept: 'application/json' };
  const session = readSession();
  if (session) headers.Authorization = `Bearer ${session.access_token}`;
  if (companyId) headers['X-Company-Id'] = companyId;
  if (body !== null) headers['Content-Type'] = 'application/json';
  let res;
  try {
    res = await fetch(`${apiUrl}/${path.replace(/^\/+/, '')}`, { method, headers, body: body !== null ? JSON.stringify(body) : undefined });
  } catch {
    throw new Error('Server-ka PHP lama gaari karo. Ma shidan yahay? (php -S 127.0.0.1:8000 backend-php/index.php)');
  }
  const data = await res.json().catch(() => ({}));
  if (res.status === 401 && session) setSession(null);
  if (!res.ok) throw new Error(data.error || `Request failed (${res.status}).`);
  return data;
}

// Same shape as the auth calls App.jsx already uses.
export const auth = {
  async getSession() { return { data: { session: readSession() }, error: null }; },
  onAuthStateChange(fn) {
    listeners.add(fn);
    return { data: { subscription: { unsubscribe: () => listeners.delete(fn) } } };
  },
  async signUp({ email, password, options }) {
    try {
      const d = await request('auth/register', { method: 'POST', body: { email, password, full_name: options?.data?.full_name || '' } });
      setSession(d.token, d.user);
      return { data: { user: d.user, session: readSession() }, error: null };
    } catch (error) { return { data: { user: null, session: null }, error }; }
  },
  async signInWithPassword({ email, password }) {
    try {
      const d = await request('auth/login', { method: 'POST', body: { email, password } });
      setSession(d.token, d.user);
      return { data: { user: d.user, session: readSession() }, error: null };
    } catch (error) { return { data: { user: null, session: null }, error }; }
  },
  async signOut() {
    try { await request('auth/logout', { method: 'POST', body: {} }); } catch { /* token may already be gone */ }
    setSession(null);
    return { error: null };
  }
};

export async function api(path, { method = 'GET', body = null, companyId = null } = {}) {
  if (!LIVE) throw new Error('Backend-ka lama dejin. Ku dar VITE_API_URL=/api faylka .env.local.');
  return request(path, { method: method.toUpperCase(), body, companyId });
}

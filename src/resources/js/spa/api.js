const API = '/api/v1';

export const TOKEN_KEY = 'petai_token';

export function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

export function setToken(token) {
    if (token) {
        localStorage.setItem(TOKEN_KEY, token);
    } else {
        localStorage.removeItem(TOKEN_KEY);
    }
}

/**
 * @param {string} path
 * @param {RequestInit & { json?: object }} opts
 */
export async function apiFetch(path, opts = {}) {
    const headers = {
        Accept: 'application/json',
        ...opts.headers,
    };
    const token = getToken();
    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }
    let body = opts.body;
    if (opts.json !== undefined) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(opts.json);
    }
    const res = await fetch(`${API}${path}`, { ...opts, headers, body });
    const text = await res.text();
    let data = null;
    if (text) {
        try {
            data = JSON.parse(text);
        } catch {
            data = text;
        }
    }
    if (res.status === 401) {
        setToken(null);
        window.dispatchEvent(new CustomEvent('petai:auth'));
    }
    if (!res.ok) {
        const err = new Error(
            typeof data?.message === 'string' ? data.message : 'İstek başarısız oldu.',
        );
        err.status = res.status;
        err.body = data;
        throw err;
    }
    return data;
}

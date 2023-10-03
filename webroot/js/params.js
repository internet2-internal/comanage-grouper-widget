export function getQueryParams() {
    return new URLSearchParams(window.location.search);
}

export function getQueryParam(name = '', list = false) {
    const params = getQueryParams();
    return params.has(name) ? list ? params.getAll(name) : params.get(name) : null;
}

export function hasQueryParam(name) {
    const params = getQueryParams();
    return params.has(name);
}

export function setQueryParam(name, value, remove = false) {
    const params = getQueryParams();
    if (!value && remove) {
        params.delete(name);
    } else {
        params.set(name, value);
    }
    const p = params.toString().length > 0 ? `?${params.toString()}` : ''
    window.history.replaceState({}, "", decodeURIComponent(`${window.location.pathname}${p}`));
}
// Base URL injectée par WordPress via wp_localize_script
const BASE = window.darsniConfig?.apiUrl ?? '/wp-json/darsni/v1'
const NONCE = window.darsniConfig?.nonce ?? ''

const headers = () => ({
  'Content-Type': 'application/json',
  'X-WP-Nonce': NONCE
})

export const api = {
  getCours: (params = {}) => {
    const q = new URLSearchParams(params).toString()
    return fetch(`${BASE}/cours${q ? '?' + q : ''}`, { headers: headers() }).then(r => r.json())
  },
  getCoursById: (id) => fetch(`${BASE}/cours/${id}`, { headers: headers() }).then(r => r.json()),
  getExercices: (cours_id) => fetch(`${BASE}/exercices?cours_id=${cours_id}`, { headers: headers() }).then(r => r.json()),
  getAnnales: (params = {}) => {
    const q = new URLSearchParams(params).toString()
    return fetch(`${BASE}/annales${q ? '?' + q : ''}`, { headers: headers() }).then(r => r.json())
  },
  askSouwel: (question) => fetch(`${BASE}/ask`, {
    method: 'POST',
    headers: headers(),
    body: JSON.stringify({ question })
  }).then(r => r.json())
}
const AUTH_FLAG_KEY = 'isAuthenticated'

let authenticated = false

export function setAuthenticated(value: boolean) {
  authenticated = value
  if (value) {
    localStorage.setItem(AUTH_FLAG_KEY, '1')
  } else {
    localStorage.removeItem(AUTH_FLAG_KEY)
  }
}

export function isAuthenticated() {
  return authenticated || !!localStorage.getItem(AUTH_FLAG_KEY)
}

export function clearAuthState() {
  setAuthenticated(false)
}

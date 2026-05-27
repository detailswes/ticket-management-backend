import api from '@/api/config/axios.js'
import { API_ENDPOINTS } from '@/constants/apiEndpoints.js'
import { clearAuthState, setAuthenticated, isAuthenticated } from '@/services/authState.js'

let sessionCheckPromise: Promise<boolean> | null = null

export class AuthService {
  async login(username: string, secret: string) {
    await api.post(API_ENDPOINTS.GENERATE_TOKEN, { name: username, secret })
    setAuthenticated(true)
    sessionCheckPromise = null
    return true
  }

  markAuthenticated() {
    setAuthenticated(true)
  }

  getToken(): string | null {
    return isAuthenticated() ? 'cookie' : null
  }

  async checkSession(): Promise<boolean> {
    if (isAuthenticated()) {
      return true
    }

    if (sessionCheckPromise) {
      return sessionCheckPromise
    }

    sessionCheckPromise = (async () => {
      try {
        await api.get(API_ENDPOINTS.ME)
        setAuthenticated(true)
        return true
      } catch {
        clearAuthState()
        return false
      } finally {
        sessionCheckPromise = null
      }
    })()

    return sessionCheckPromise
  }

  async logout() {
    try {
      await api.post(API_ENDPOINTS.LOGOUT)
    } finally {
      clearAuthState()
      sessionCheckPromise = null
    }
  }
}

export const authService = new AuthService()

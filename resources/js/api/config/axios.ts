import axios from 'axios'
import { clearAuthState } from '@/services/authState.js'

const baseURL = import.meta.env.VITE_API_BASE_URL as string

const api = axios.create({
  baseURL: baseURL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: true,
})

api.interceptors.request.use(
  (config) => config,
  (error) => Promise.reject(error),
)

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      clearAuthState()
    }
    return Promise.reject(error)
  },
)

export default api

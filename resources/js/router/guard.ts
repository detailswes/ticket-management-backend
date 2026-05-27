import { authService } from '@/services/authService.js'
import type { NavigationGuardNext, RouteLocationNormalized } from 'vue-router'

export async function authGuard(
  to: RouteLocationNormalized,
  _from: RouteLocationNormalized,
  next: NavigationGuardNext,
) {
  const requiresAuth = to.matched.some((record) => record.meta.requiresAuth)

  if (!requiresAuth) {
    next()
    return
  }

  if (authService.getToken()) {
    next()
    return
  }

  // Already unauthenticated — allow through so the page can show the login dialog
  if (to.query.auth === 'required') {
    next()
    return
  }

  const sessionValid = await authService.checkSession()
  if (sessionValid) {
    next()
    return
  }

  next({
    path: to.path,
    query: { ...to.query, auth: 'required' },
    replace: true,
  })
}

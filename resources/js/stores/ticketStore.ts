import { authService } from '@/services/authService.js'
import { ticketService, type Ticket } from '@/services/ticketService.js'
import { defineStore } from 'pinia'
import { ref } from 'vue'
import { AxiosError } from 'axios'

export const useTicketStore = defineStore('tickets', () => {
  const tickets = ref<Ticket[]>([])
  const currentTicket = ref<Ticket>({
    id: undefined,
    title: '',
    description: '',
    status: 'Open',
  })
  const loading = ref(false)
  const error = ref<string | null>(null)
  const authToken = ref(authService.getToken() || '')
  const statuses = ref(['Open', 'In Progress', 'Closed'])

  const currentPage = ref(1)
  const lastPage = ref(1)
  const perPage = ref(10)
  const total = ref(0)

  async function login(username: string, secret: string) {
    loading.value = true
    try {
      await authService.login(username, secret)
      authToken.value = 'cookie'
      return true
    } catch (err) {
      error.value = 'Authentication failed'
      if (err instanceof AxiosError && err.response?.status === 401) {
        await authService.logout()
        authToken.value = ''
      }
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchTickets(page = 1) {
    loading.value = true
    error.value = null
    try {
      const result = await ticketService.getAllTickets(page, perPage.value)
      tickets.value = result.data
      currentPage.value = result.meta.current_page
      lastPage.value = result.meta.last_page
      total.value = result.meta.total
      authService.markAuthenticated()
      authToken.value = 'cookie'
    } catch (err) {
      error.value = 'Error loading tickets'
      if (err instanceof AxiosError && err.response?.status === 401) {
        await authService.logout()
        authToken.value = ''
      }
      throw err
    } finally {
      loading.value = false
    }
  }

  async function loadPage(page: number) {
    if (page < 1 || page > lastPage.value) {
      return
    }
    await fetchTickets(page)
  }

  async function saveTicket(ticket: Ticket) {
    loading.value = true
    error.value = null
    try {
      if (ticket.id) {
        const updated = await ticketService.updateTicket(ticket.id, ticket)
        const index = tickets.value.findIndex((t) => t.id === ticket.id)
        if (index !== -1 && updated.data) {
          tickets.value[index] = updated.data
        }
      } else {
        const created = await ticketService.createTicket(ticket)
        if (created.data) {
          await fetchTickets(1)
        }
      }
      return true
    } catch (err) {
      error.value = 'Error saving ticket'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function deleteTicket(id: number | string) {
    loading.value = true
    error.value = null
    try {
      await ticketService.deleteTicket(id)
      const nextPage = tickets.value.length === 1 && currentPage.value > 1
        ? currentPage.value - 1
        : currentPage.value
      await fetchTickets(nextPage)
      return true
    } catch (err) {
      error.value = 'Error deleting ticket'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    await authService.logout()
    authToken.value = ''
    tickets.value = []
    currentPage.value = 1
    lastPage.value = 1
    total.value = 0
  }

  function setCurrentTicket(ticket: Partial<Ticket> | null) {
    if (ticket === null) {
      resetCurrentTicket()
    } else {
      currentTicket.value = {
        title: ticket.title || '',
        description: ticket.description || '',
        status: ticket.status || 'Open',
        ...(ticket.id ? { id: ticket.id } : {}),
      }
    }
  }

  function resetCurrentTicket() {
    currentTicket.value = {
      title: '',
      description: '',
      status: 'Open',
    }
  }

  return {
    tickets,
    currentTicket,
    loading,
    error,
    authToken,
    statuses,
    currentPage,
    lastPage,
    perPage,
    total,
    login,
    fetchTickets,
    loadPage,
    saveTicket,
    deleteTicket,
    logout,
    setCurrentTicket,
    resetCurrentTicket,
  }
})
